@extends('admins.layouts.app')
@section('title', 'Edit Produk')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10 ms-1">Edit Produk</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Produk</a></li>
                        <li class="breadcrumb-item" aria-current="page">Edit</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
                        @csrf
                        @method('PUT')
                         <div class="row">
                            {{-- Kolom Kiri: Info Utama --}}
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Produk</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ old('name', $product->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Deskripsi</label>
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description" rows="5" required>{{ old('description', $product->description) }}</textarea>
                                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Kolom Kanan: Harga, Gambar, Kategori --}}
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Harga (IDR)</label>
                                    <input type="text" name="price" class="form-control @error('price') is-invalid @enderror" id="price" value="{{ old('price', number_format($product->price, 0, ',', '.')) }}" required>
                                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="image" class="form-label">Ganti Gambar Produk (Opsional)</label>
                                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="image">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded mt-2" style="max-height: 100px;">
                                    @endif
                                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="categories" class="form-label">Kategori</label>
                                    <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                                        @foreach($categories as $category)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category->id }}" id="category-{{ $category->id }}"
                                                    @if(in_array($category->id, $product->categories->pluck('id')->toArray())) checked @endif
                                                >
                                                <label class="form-check-label" for="category-{{ $category->id }}">{{ $category->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h5>Link Marketplace (Opsional)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="link_shopee" class="form-label">Link Shopee</label>
                                <input type="url" name="link_shopee" class="form-control @error('link_shopee') is-invalid @enderror" id="link_shopee" value="{{ old('link_shopee', $product->link_shopee) }}" placeholder="https://shopee.co.id/...">
                                @error('link_shopee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="link_tokopedia" class="form-label">Link Tokopedia</label>
                                <input type="url" name="link_tokopedia" class="form-control @error('link_tokopedia') is-invalid @enderror" id="link_tokopedia" value="{{ old('link_tokopedia', $product->link_tokopedia) }}" placeholder="https://www.tokopedia.com/...">
                                @error('link_tokopedia')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="link_fb_marketplace" class="form-label">Link FB Marketplace</label>
                                <input type="url" name="link_fb_marketplace" class="form-control @error('link_fb_marketplace') is-invalid @enderror" id="link_fb_marketplace" value="{{ old('link_fb_marketplace', $product->link_fb_marketplace) }}" placeholder="https://www.facebook.com/marketplace/...">
                                @error('link_fb_marketplace')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                             <div class="col-md-6 mb-3">
                                <label for="link_tanihub" class="form-label">Link TaniHub</label>
                                <input type="url" name="link_tanihub" class="form-control @error('link_tanihub') is-invalid @enderror" id="link_tanihub" value="{{ old('link_tanihub', $product->link_tanihub) }}" placeholder="https://tanihub.com/...">
                                @error('link_tanihub')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Update Produk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const priceInput = document.getElementById('price');
        const productForm = document.getElementById('productForm');

        function formatRupiah(angka) {
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return rupiah;
        }

        priceInput.addEventListener('keyup', function(e) {
            this.value = formatRupiah(this.value);
        });

        productForm.addEventListener('submit', function(e) {
            priceInput.value = priceInput.value.replace(/\./g, '');
        });
    });
</script>
@endpush
