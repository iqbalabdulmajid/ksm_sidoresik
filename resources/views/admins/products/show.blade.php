@extends('admins.layouts.app')
@section('title', 'Detail Produk')
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10 ms-1">Detail Produk</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Produk</a></li>
                        <li class="breadcrumb-item" aria-current="page">Detail</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Informasi: {{ $product->name }}</h5>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded">
                            @else
                                <div class="border rounded bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <span class="text-muted">Tidak ada gambar</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h3>{{ $product->name }}</h3>
                            <h4 class="text-primary mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
                            <div class="mb-3">
                                <strong>Kategori:</strong>
                                @forelse($product->categories as $category)
                                    <span class="badge bg-light-primary">{{ $category->name }}</span>
                                @empty
                                    <span class="text-muted">Tidak ada kategori</span>
                                @endforelse
                            </div>
                            <hr>
                            <h5>Deskripsi</h5>
                            <div style="white-space: pre-wrap;">{{ $product->description }}</div>
                            <hr>
                            @if($product->link_shopee || $product->link_tokopedia || $product->link_fb_marketplace || $product->link_tanihub)
                                <h5>Link Marketplace</h5>
                                <ul>
                                    @if($product->link_shopee) <li><a href="{{ $product->link_shopee }}" target="_blank">Shopee</a></li> @endif
                                    @if($product->link_tokopedia) <li><a href="{{ $product->link_tokopedia }}" target="_blank">Tokopedia</a></li> @endif
                                    @if($product->link_fb_marketplace) <li><a href="{{ $product->link_fb_marketplace }}" target="_blank">Facebook Marketplace</a></li> @endif
                                    @if($product->link_tanihub) <li><a href="{{ $product->link_tanihub }}" target="_blank">TaniHub</a></li> @endif
                                </ul>
                                <hr>
                            @endif
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">Edit Produk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
