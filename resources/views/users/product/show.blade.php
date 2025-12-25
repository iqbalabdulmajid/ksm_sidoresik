@extends('users.layouts.app')

@section('styles')
    <style>
        .product-card-link {
            text-decoration: none;
            color: inherit;
        }

        .product-card {
            background-color: #f8f9fa;
            border-radius: 0.25rem;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all .3s ease-in-out;
        }

        .product-card:hover {
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15);
            transform: translateY(-5px);
        }

        .product-card-img {
            width: 100%;
            height: 225px;
            object-fit: cover;
            border-top-left-radius: 0.25rem;
            border-top-right-radius: 0.25rem;
        }

        .product-card-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .product-card-title {
            margin-bottom: 0.5rem;
            font-size: 1.25rem;
        }

        .product-card-price {
            color: #06A3DA;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0;
        }

        /* CSS for star ratings and reviews */
        .star-rating .fa-star {
            color: #ffc107;
        }

        .review-item {
            border-bottom: 1px solid #eee;
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .review-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .review-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #06A3DA;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .btn-marketplace img {
            height: 24px;
            margin-right: 8px;
        }

        .merchant-info {
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-top: 2rem;
        }
    </style>
@endsection

@section('content')
    {{-- Header & Breadcrumb --}}
    <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
        <div class="row py-5">
            <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                <h1 class="display-4 text-white animated zoomIn">Detail Produk</h1>
                <a href="{{ route('home') }}" class="h5 text-white">Home</a>
                <i class="far fa-circle text-white px-2"></i>
                <a href="{{ route('product') }}" class="h5 text-white">Produk</a>
                <i class="far fa-circle text-white px-2"></i>
                <a href="#" class="h5 text-white">{{ $product->name }}</a>
            </div>
        </div>
    </div>

    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="mb-4">
                        <img class="img-fluid w-100 rounded" src="{{ asset('storage/' . $product->image) }}"
                            alt="Gambar Produk {{ $product->name }}">
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="bg-light rounded p-4">
                        <h1 class="mb-3">{{ $product->name }}</h1>
                        <h2 class="text-primary mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>

                        {{-- Dynamic Rating Summary --}}
                        <div class="d-flex mb-3">
                            @php
                                $averageRating = $product->reviews->avg('rating');
                                $fullStars = floor($averageRating);
                                $halfStar = $averageRating - $fullStars >= 0.5;
                                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                            @endphp
                            <div class="star-rating me-2">
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <i class="fa fa-star"></i>
                                @endfor
                                @if ($halfStar)
                                    <i class="fa fa-star-half-alt"></i>
                                @endif
                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <i class="far fa-star"></i>
                                @endfor
                            </div>
                            <span>({{ $product->reviews->count() }} Ulasan)</span>
                        </div>


                        <div class="mb-4">
                            <strong>Kategori:</strong>
                            @forelse($product->categories as $category)
                                <span class="badge bg-primary">{{ $category->name }}</span>
                            @empty
                                <span class="text-muted">Tidak ada kategori</span>
                            @endforelse
                        </div>

                        <h5 class="mb-3">Pesan Produk Ini:</h5>
                        <div class="d-grid gap-2 mt-3">
                            {{-- Tombol-tombol ini sekarang akan membuka modal --}}
                            @if ($product->owner->whatsapp_number)
                                <button class="btn btn-success btn-lg order-btn" data-platform="WhatsApp"
                                    data-link="https://wa.me/{{ $product->owner->whatsapp_number }}?text=Halo,%20saya%20tertarik%20dengan%20produk%20{{ urlencode($product->name) }}">Pesan
                                    via WhatsApp</button>
                            @endif
                            @if ($product->link_shopee)
                                <button class="btn btn-lg order-btn" style="background-color: #EE4D2D; color: white;"
                                    data-platform="Shopee" data-link="{{ $product->link_shopee }}">Beli di Shopee</button>
                            @endif
                            @if ($product->link_tokopedia)
                                <button class="btn btn-lg order-btn" style="background-color: #03AC0E; color: white;"
                                    data-platform="Tokopedia" data-link="{{ $product->link_tokopedia }}">Beli di
                                    Tokopedia</button>
                            @endif
                            @if ($product->link_fb_marketplace)
                                <button class="btn btn-lg order-btn" style="background-color: #3B5998; color: white;"
                                    data-platform="Facebook Marketplace"
                                    data-link="{{ $product->link_fb_marketplace }}">Beli di Facebook
                                    Marketplace</button>
                            @endif
                            @if ($product->link_tanihub)
                                <button class="btn btn-lg order-btn" style="background-color: #4CAF50; color: white;"
                                    data-platform="Tanihub" data-link="{{ $product->link_tanihub }}">Beli di
                                    Tanihub</button>
                            @endif
                            <button class="btn btn-primary btn-lg order-btn" data-platform="Manual" data-link="#">Beli
                                Langsung (Upload Bukti Bayar)</button>
                        </div>
                    </div>

                    <!-- Order Modal -->
                    <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="orderModalLabel">Konfirmasi Pesanan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="platform" id="platformInput">
                                    <div class="modal-body">
                                        <p>Silakan isi data di bawah ini untuk melanjutkan. Merchant akan segera menghubungi
                                            Anda.</p>
                                        <div class="mb-3">
                                            <label for="customer_name" class="form-label">Nama Lengkap</label>
                                            <input type="text" name="customer_name" class="form-control"
                                                value="{{ auth()->user()->name ?? '' }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="customer_phone" class="form-label">Nomor Telepon/WA</label>
                                            <input type="text" name="customer_phone" class="form-control"
                                                value="{{ auth()->user()->whatsapp_number ?? '' }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="quantity" class="form-label">Jumlah</label>
                                            <input type="number" name="quantity" class="form-control" value="1"
                                                min="1" required>
                                        </div>
                                        <div class="mb-3" id="paymentProofSection" style="display: none;">
                                            <label for="payment_proof" class="form-label">Upload Bukti Pembayaran</label>
                                            <input type="file" name="payment_proof" class="form-control">

                                            {{-- Mengambil info bank dari pengaturan global --}}
                                            @if (isset($settings['bank_name']) && !empty($settings['bank_name']))
                                                <div class="form-text mt-2">
                                                    Silakan transfer ke rekening
                                                    <strong>{{ $settings['bank_name'] }}</strong>
                                                    dengan nomor <strong>{{ $settings['account_number'] }}</strong>
                                                    a.n. <strong>{{ $settings['account_holder_name'] }}</strong>
                                                    dan unggah bukti di sini.
                                                </div>
                                            @else
                                                <div class="form-text text-danger mt-2">Informasi rekening belum diatur.
                                                </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary"
                                                id="submitOrderBtn">Lanjutkan</button>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Section Info Merchant --}}
                    @if ($product->owner && $product->owner->merchant)
                        <div class="merchant-info mt-5 p-4 bg-light rounded">
                            <div class="d-flex align-items-center mb-3">
                                <h4 class="mb-0 me-2">{{ $product->owner->merchant->nama_toko }}</h4>
                                {{-- Asumsi ada kolom is_verified di tabel merchants --}}
                                @if ($product->owner->merchant->is_verified)
                                    {{-- Menggunakan icon Font Awesome untuk badge --}}
                                    <i class="fas fa-badge-check text-primary" title="Toko Terverifikasi"></i>
                                @endif
                            </div>
                            <p class="text-muted">
                                {{ $product->owner->merchant->deskripsi_toko ?? 'Belum ada deskripsi.' }}
                            </p>
                            <a href="{{ route('merchant.show', $product->owner->merchant->slug) }}"
                                class="btn btn-outline-primary">Lihat Semua Produk Toko Ini <i
                                    class="fas fa-chevron-right ms-2"></i></a>
                        </div>
                    @endif
                </div>

                <hr class="my-5">

                <div class="row g-5 mt-4">
                    <div class="col-12">
                        <h2 class="mb-4">Ulasan & Rating</h2>

                        {{-- Review Submission Form --}}
                        @auth
                            <div class="add-review bg-light p-4 rounded mb-5">
                                <h4 class="mb-4">Tulis Ulasan Anda</h4>
                                <form action="{{ route('reviews.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="rating" class="form-label">Rating Anda</label>
                                            <select id="rating" name="rating" class="form-select" required>
                                                <option value="">Pilih Bintang...</option>
                                                <option value="5">★★★★★ (Luar Biasa)</option>
                                                <option value="4">★★★★☆ (Bagus)</option>
                                                <option value="3">★★★☆☆ (Cukup)</option>
                                                <option value="2">★★☆☆☆ (Kurang)</option>
                                                <option value="1">★☆☆☆☆ (Buruk)</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label for="comment" class="form-label">Komentar Anda</label>
                                            <textarea class="form-control" name="comment" id="comment" rows="4"
                                                placeholder="Bagikan pengalaman Anda tentang produk ini..." required></textarea>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        @else
                            <div class="alert alert-info" role="alert">
                                <a href="{{ route('login') }}">Login</a> untuk memberikan ulasan.
                            </div>
                        @endauth

                        <div class="review-list">
                            @forelse ($product->reviews as $review)
                                <div class="review-item d-flex">
                                    <div class="review-avatar me-3">{{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="mb-1">{{ $review->user->name }}</h5>
                                            <small>{{ $review->created_at->format('d M Y') }}</small>
                                        </div>
                                        <div class="star-rating mb-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="{{ $i <= $review->rating ? 'fa fa-star' : 'far fa-star' }}"></i>
                                            @endfor
                                        </div>
                                        <p>{{ $review->comment }}</p>
                                    </div>
                                </div>
                            @empty
                                <p>Jadilah yang pertama memberikan ulasan untuk produk ini.</p>
                            @endforelse
                        </div>

                        {{-- Daftar Ulasan yang Sudah Ada --}}
                        <div class="review-list">
                            {{-- Contoh Ulasan 1 (Nanti akan diganti dengan data dinamis) --}}
                            <div class="review-item d-flex">
                                <div class="review-avatar me-3">B</div>
                                <div class="w-100">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-1">Budi Santoso</h5>
                                        <small>10 Agustus 2025</small>
                                    </div>
                                    <div class="star-rating mb-2">
                                        <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                            class="fa fa-star"></i><i class="fa fa-star"></i>
                                    </div>
                                    <p>Produknya bagus sekali! Tanaman saya jadi lebih subur setelah pakai pupuk ini.
                                        Pengiriman juga cepat. Sangat direkomendasikan!</p>
                                </div>
                            </div>
                            {{-- Contoh Ulasan 2 --}}
                            <div class="review-item d-flex">
                                <div class="review-avatar me-3" style="background-color: #dc3545;">S</div>
                                <div class="w-100">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-1">Siti Aminah</h5>
                                        <small>08 Agustus 2025</small>
                                    </div>
                                    <div class="star-rating mb-2">
                                        <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                            class="fa fa-star"></i><i class="far fa-star"></i>
                                    </div>
                                    <p>Kualitasnya oke, tapi kemasannya sedikit sobek saat diterima. Mungkin bisa diperbaiki
                                        lagi untuk packingnya. Selebihnya memuaskan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" style="background-color: #f8f9fa;">
            <div class="container">
                <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                    <h2 class="mb-0">Produk Serupa</h2>
                </div>
                <div class="row g-4">
                    @forelse($similarProducts as $similar)
                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('product.show', $similar->id) }}" class="product-card-link">
                                <div class="product-card">
                                    <img class="product-card-img" src="{{ asset('storage/' . $similar->image) }}"
                                        alt="{{ $similar->name }}">
                                    <div class="product-card-body">
                                        <h5 class="product-card-title">{{ $similar->name }}</h5>
                                        <h4 class="product-card-price">Rp
                                            {{ number_format($similar->price, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p class="text-muted">Tidak ada produk serupa.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endsection
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const orderModal = new bootstrap.Modal(document.getElementById('orderModal'));
                const platformInput = document.getElementById('platformInput');
                const paymentProofSection = document.getElementById('paymentProofSection');
                const submitOrderBtn = document.getElementById('submitOrderBtn');
                let redirectLink = '#';

                document.querySelectorAll('.order-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        const platform = this.dataset.platform;
                        redirectLink = this.dataset.link;

                        platformInput.value = platform;
                        document.getElementById('orderModalLabel').innerText =
                            'Konfirmasi Pesanan via ' + platform;

                        if (platform === 'Manual') {
                            paymentProofSection.style.display = 'block';
                            submitOrderBtn.innerText = 'Kirim Pesanan';
                        } else {
                            paymentProofSection.style.display = 'none';
                            submitOrderBtn.innerText = 'Lanjutkan ke ' + platform;
                        }
                        orderModal.show();
                    });
                });

                document.querySelector('#orderModal form').addEventListener('submit', function(e) {
                    if (platformInput.value !== 'Manual') {
                        e.preventDefault();
                        const form = e.target;

                        fetch(form.action, {
                            method: 'POST',
                            body: new FormData(form),
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                                'Accept': 'application/json',
                            }
                        }).then(response => {
                            if (response.ok) {
                                window.open(redirectLink, '_blank');
                                orderModal.hide();
                            } else {
                                alert('Terjadi kesalahan. Silakan coba lagi.');
                            }
                        }).catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan. Silakan coba lagi.');
                        });
                    }
                });
            });
        </script>
    @endpush
