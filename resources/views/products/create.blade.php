@extends('layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
    <section class="admin-dashboard-page admin-product-create-page">
        <header class="admin-page-heading">
            <div>
                <span class="eyebrow">Quản lý kho hàng</span>
                <h1>Thêm sản phẩm</h1>
                <p class="admin-page-heading__description">Bổ sung thông tin sản phẩm để đăng bán trong cửa hàng.</p>
            </div>
            <a class="admin-secondary-button" href="{{ route('admin.products.index') }}">← Quay lại danh sách</a>
        </header>

        @include('partials.admin-nav')

        <form class="admin-product-form" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <section class="admin-product-form__section" aria-labelledby="product-details-title">
                <div class="admin-product-form__section-heading">
                    <span class="admin-product-form__step">01</span>
                    <div>
                        <h2 id="product-details-title">Thông tin sản phẩm</h2>
                        <p>Tên gọi, mô tả và giá bán hiển thị với khách hàng.</p>
                    </div>
                </div>

                <div class="admin-product-form__fields">
                    <div class="admin-product-form__field admin-product-form__field--full">
                        <label for="name">Tên sản phẩm <span aria-hidden="true">*</span></label>
                        <input
                            class="@error('name') is-invalid @enderror"
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            maxlength="255"
                            placeholder="Ví dụ: Áo sơ mi linen"
                            required
                            autofocus
                        >
                        @error('name')
                            <p class="admin-product-form__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-product-form__field admin-product-form__field--full">
                        <label for="description">Mô tả sản phẩm</label>
                        <textarea
                            class="@error('description') is-invalid @enderror"
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="Chia sẻ chất liệu, kiểu dáng và điểm nổi bật của sản phẩm..."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="admin-product-form__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-product-form__field">
                        <label for="price">Giá bán <span aria-hidden="true">*</span></label>
                        <div class="admin-product-form__input-suffix">
                            <input
                                class="@error('price') is-invalid @enderror"
                                type="number"
                                id="price"
                                name="price"
                                min="0"
                                step="any"
                                value="{{ old('price') }}"
                                placeholder="0"
                                required
                            >
                            <span>VNĐ</span>
                        </div>
                        @error('price')
                            <p class="admin-product-form__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-product-form__field">
                        <label for="category_id">Danh mục</label>
                        <select
                            class="@error('category_id') is-invalid @enderror"
                            id="category_id"
                            name="category_id"
                        >
                            <option value="">-- Chọn danh mục --</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="admin-product-form__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-product-form__field">
                        <label for="stock">Số lượng tồn kho <span aria-hidden="true">*</span></label>
                        <input
                            class="@error('stock') is-invalid @enderror"
                            type="number"
                            id="stock"
                            name="stock"
                            min="0"
                            step="1"
                            value="{{ old('stock') }}"
                            placeholder="0"
                            required
                        >
                        @error('stock')
                            <p class="admin-product-form__error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="admin-product-form__section">
                @include('products.partials.variant-fields', ['variantRows' => $variantRows, 'showStep' => true])
            </div>

            <section class="admin-product-form__section" aria-labelledby="product-images-title">
                <div class="admin-product-form__section-heading">
                    <span class="admin-product-form__step">03</span>
                    <div>
                        <h2 id="product-images-title">Hình ảnh sản phẩm</h2>
                        <p>Ảnh rõ nét giúp khách hàng dễ dàng hình dung sản phẩm.</p>
                    </div>
                </div>

                <div class="admin-product-form__fields">
                    <div class="admin-product-form__field">
                        <label for="image">Ảnh đại diện</label>
                        <input
                            class="admin-product-form__file @error('image') is-invalid @enderror"
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <p class="admin-product-form__hint">JPG, PNG hoặc WebP; tối đa 10 MB.</p>
                        @error('image')
                            <p class="admin-product-form__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-product-form__field">
                        <label for="images">Ảnh mẫu khác</label>
                        <input
                            class="admin-product-form__file @error('images') is-invalid @enderror"
                            type="file"
                            id="images"
                            name="images[]"
                            accept=".jpg,.jpeg,.png,.webp"
                            multiple
                        >
                        <p class="admin-product-form__hint">Có thể chọn nhiều ảnh, tối đa 10 ảnh cho mỗi sản phẩm.</p>
                        @foreach ($errors->getMessages() as $field => $messages)
                            @if ($field === 'images' || str_starts_with($field, 'images.'))
                                @foreach ($messages as $message)
                                    <p class="admin-product-form__error">{{ $message }}</p>
                                @endforeach
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>

            <div class="admin-product-form__actions">
                <p><span aria-hidden="true">*</span> Thông tin bắt buộc</p>
                <div>
                    <a class="admin-secondary-button" href="{{ route('admin.products.index') }}">Hủy</a>
                    <button class="admin-primary-button" type="submit">Lưu sản phẩm</button>
                </div>
            </div>
        </form>
    </section>
@endsection
