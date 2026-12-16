<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeded_products_display_their_product_illustrations(): void
    {
        Storage::fake('r2');
        (new ProductSeeder)->run();
        $product = Product::where('name', 'Áo thun oversize trắng')->firstOrFail();

        $response = $this->get(route('products.show', $product));

        $response->assertSee($product->image_url, false)
            ->assertDontSee(asset('storage/'.$product->image), false)
            ->assertSee('alt="Áo thun oversize trắng"', false);
    }

    public function test_seeding_preserves_a_product_image_uploaded_by_an_admin(): void
    {
        Product::factory()->create([
            'name' => 'Áo thun oversize trắng',
            'image' => 'products/admin-upload.webp',
        ]);

        (new ProductSeeder)->run();

        $this->assertDatabaseHas('products', [
            'name' => 'Áo thun oversize trắng',
            'image' => 'products/admin-upload.webp',
        ]);
    }

    public function test_lists_product_stock_and_links_to_the_product_detail_page(): void
    {
        $product = Product::factory()->create(['stock' => 99]);
        ProductVariant::factory()->for($product)->create(['color' => 'Blue', 'size' => 'M', 'stock' => 3]);
        ProductVariant::factory()->for($product)->create(['color' => 'Green', 'size' => 'L', 'stock' => 2]);
        ProductVariant::factory()->for($product)->create(['color' => 'Red', 'size' => 'XL', 'stock' => 0]);

        $response = $this->get(route('home'));

        $response->assertSeeText('Mặc chất.')
            ->assertSeeText('Tất cả sản phẩm')
            ->assertSee('id="san-pham"', false)
            ->assertSee(route('products.show', $product), false)
            ->assertSeeText('Xem nhanh')
            ->assertSeeText('Còn lại: 5')
            ->assertDontSeeText('Còn lại: 99')
            ->assertDontSee('name="variant_id"', false);
    }

    public function test_shows_the_product_detail_page_when_the_product_has_no_variants(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route('products.show', $product));

        $response->assertSeeText('Sản phẩm chưa có màu và size.')
            ->assertDontSee('id="add-to-cart"', false);
    }

    public function test_shows_a_clickable_product_image_gallery_on_the_detail_page(): void
    {
        Storage::fake('r2');
        $product = Product::factory()->create([
            'image' => 'products/cover.jpg',
        ]);
        $galleryImage = ProductImage::factory()
            ->for($product)
            ->create(['path' => 'products/side-view.jpg']);

        $response = $this->get(route('products.show', $product));

        $response->assertSee('data-product-gallery', false)
            ->assertSee(Storage::disk('r2')->url('products/cover.jpg'), false)
            ->assertSee(Storage::disk('r2')->url($galleryImage->path), false)
            ->assertSee('data-gallery-thumbnail', false)
            ->assertSee('galleryMainImage.src = thumbnail.dataset.imageUrl', false);
    }

    public function test_product_detail_does_not_offer_favorites(): void
    {
        $product = Product::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get(route('products.show', $product))
            ->assertDontSeeText('Yêu thích')
            ->assertDontSeeText('Thêm vào yêu thích');
    }

    public function test_wishlist_routes_are_no_longer_available(): void
    {
        $product = Product::factory()->create();

        $this->get('/yeu-thich')->assertNotFound();
        $this->post('/san-pham/'.$product->id.'/yeu-thich')->assertNotFound();
    }

    public function test_renders_color_size_selection_and_safe_variant_data_on_the_product_detail_page(): void
    {
        $product = Product::factory()->create();
        ProductVariant::factory()
            ->for($product)
            ->create(['color' => 'Blue', 'size' => 'M', 'stock' => 3]);
        ProductVariant::factory()
            ->for($product)
            ->create(['color' => 'Blue', 'size' => 'L', 'stock' => 0]);
        ProductVariant::factory()
            ->for($product)
            ->create(['color' => 'Red', 'size' => 'M', 'stock' => 2]);

        $response = $this->get(route('products.show', $product));

        $response->assertSee('id="variant-id"', false)
            ->assertSee('id="colors"', false)
            ->assertSee('id="sizes"', false)
            ->assertSee('id="quantity"', false)
            ->assertSee('data-color="Blue"', false)
            ->assertSee('data-color="Red"', false)
            ->assertSee('data-size="L"', false)
            ->assertSee('JSON.parse', false)
            ->assertSee('variant.stock > 0', false)
            ->assertSee('quantityInput.max = selectedVariant.stock', false);
    }

    public function test_escapes_variant_color_and_size_in_the_selection(): void
    {
        $variant = ProductVariant::factory()
            ->create(['color' => '<script>alert(1)</script>', 'size' => '<b>M</b>']);

        $response = $this->get(route('products.show', $variant->product));

        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;b&gt;M&lt;/b&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<b>M</b>', false);
    }

    public function test_catalog_filters_by_availability_and_price_and_sorts_by_price(): void
    {
        $cheap = Product::factory()->create(['name' => 'Áo rẻ', 'price' => 100000]);
        ProductVariant::factory()->for($cheap)->create(['stock' => 5]);
        $expensive = Product::factory()->create(['name' => 'Áo đắt', 'price' => 500000]);
        ProductVariant::factory()->for($expensive)->create(['stock' => 0]);

        $response = $this->get(route('home', [
            'availability' => 'in',
            'min_price' => 90000,
            'max_price' => 150000,
            'sort' => 'price_asc',
        ]));

        $response->assertSeeText('Áo rẻ')
            ->assertDontSeeText('Áo đắt');
    }

    public function test_product_listing_filters_by_color_and_size(): void
    {
        $matchingProduct = Product::factory()->create(['name' => 'Áo xanh size M']);
        ProductVariant::factory()->for($matchingProduct)->create([
            'color' => 'Xanh',
            'size' => 'M',
        ]);
        $otherProduct = Product::factory()->create(['name' => 'Áo đỏ size L']);
        ProductVariant::factory()->for($otherProduct)->create([
            'color' => 'Đỏ',
            'size' => 'L',
        ]);

        $this->get(route('products', ['color' => 'Xanh', 'size' => 'M']))
            ->assertSeeText($matchingProduct->name)
            ->assertDontSeeText($otherProduct->name)
            ->assertSeeText('Tất cả sản phẩm');
    }

    public function test_product_search_returns_matching_products(): void
    {
        $matchingProduct = Product::factory()->create(['name' => 'Áo thun trắng']);
        $otherProduct = Product::factory()->create(['name' => 'Quần jean xanh']);

        $this->get(route('products', ['keyword' => 'Áo thun']))
            ->assertOk()
            ->assertSeeText($matchingProduct->name)
            ->assertDontSeeText($otherProduct->name);
    }

    public function test_product_search_shows_an_empty_state_when_no_product_matches(): void
    {
        Product::factory()->create(['name' => 'Áo thun trắng']);

        $this->get(route('products', ['keyword' => 'Sản phẩm không tồn tại']))
            ->assertOk()
            ->assertSeeText('Chưa tìm thấy sản phẩm phù hợp')
            ->assertSeeText('Thử thay đổi bộ lọc hoặc xem toàn bộ sản phẩm.');
    }

    public function test_showing_a_product_tracks_recently_viewed_products_in_session(): void
    {
        $first = Product::factory()->create(['name' => 'Sản phẩm đầu']);
        $second = Product::factory()->create(['name' => 'Sản phẩm vừa xem']);

        $this->get(route('products.show', $first))->assertOk();
        $this->get(route('products.show', $second))
            ->assertOk()
            ->assertSeeText('Sản phẩm bạn đã xem')
            ->assertSeeText('Sản phẩm đầu');

        $this->assertSame([$second->id, $first->id], session('recently_viewed'));
    }
}
