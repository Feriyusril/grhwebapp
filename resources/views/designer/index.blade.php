@extends('layouts.app')

@section('title', 'Designer Kaos - GRH Apparel')
@section('description', 'Desain kaos custom dengan tools profesional. Real-time pricing, preview langsung, dan teknologi DTF printing terbaik.')

@push('styles')
<style>
    .product-card:hover .product-overlay {
        opacity: 1;
    }
    
    .product-overlay {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-brand-light to-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-bold font-display mb-6">
            <span class="text-brand-red">Designer</span> Kaos
        </h1>
        <p class="text-xl md:text-2xl font-jp mb-8 text-gray-600 max-w-3xl mx-auto">
            Wujudkan kreativitas Anda dengan tools desain profesional. 
            Fabric.js canvas, real-time pricing, dan preview langsung.
        </p>
        
        <!-- Features Grid -->
        <div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto mb-12">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="w-12 h-12 bg-brand-red rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                    </svg>
                </div>
                <h3 class="font-bold font-jp mb-2">Tools Lengkap</h3>
                <p class="text-sm text-gray-600">Text, shapes, upload gambar, layers, dan banyak lagi</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="w-12 h-12 bg-brand-red rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <h3 class="font-bold font-jp mb-2">Real-time Pricing</h3>
                <p class="text-sm text-gray-600">Harga update otomatis sesuai ukuran dan kompleksitas desain</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="w-12 h-12 bg-brand-red rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="font-bold font-jp mb-2">Preview Mockup</h3>
                <p class="text-sm text-gray-600">Lihat hasil desain pada mockup kaos secara real-time</p>
            </div>
        </div>
    </div>
</section>

<!-- Product Selection -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold font-jp mb-4">Pilih Kaos untuk Didesain</h2>
            <p class="text-xl text-gray-600">Semua produk di bawah ini siap untuk di-custom dengan teknologi DTF printing</p>
        </div>
        
        @if($customizableProducts->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($customizableProducts as $product)
                <div class="product-card card card-minimal hover:shadow-xl transition-all duration-300 relative overflow-hidden group">
                    <figure class="aspect-square overflow-hidden relative">
                        @if($product->images->count() > 0)
                            <img src="{{ $product->images->first()->image_path }}" 
                                 alt="{{ $product->images->first()->alt_text }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                        
                        <!-- Overlay -->
                        <div class="product-overlay absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                            <div class="text-center text-white">
                                <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                                <p class="font-semibold">Mulai Desain</p>
                            </div>
                        </div>
                        
                        <!-- DTF Ready Badge -->
                        @if($product->tags && in_array('DTF Ready', $product->tags))
                            <div class="absolute top-4 left-4">
                                <span class="badge bg-brand-red text-white border-0 font-semibold">DTF Ready</span>
                            </div>
                        @endif
                    </figure>
                    
                    <div class="card-body p-6">
                        <h3 class="card-title text-xl font-jp mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 mb-4">{{ $product->short_description }}</p>
                        
                        <!-- Price Range -->
                        @if($product->variants->count() > 0)
                            @php
                                $minPrice = $product->variants->min('base_price');
                                $maxPrice = $product->variants->max('base_price');
                            @endphp
                            <div class="mb-4">
                                <span class="text-lg font-bold text-brand-red">
                                    @if($minPrice == $maxPrice)
                                        Rp {{ number_format($minPrice, 0, ',', '.') }}
                                    @else
                                        Rp {{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }}
                                    @endif
                                </span>
                                <span class="text-sm text-gray-500 ml-2">+ biaya printing</span>
                            </div>
                        @endif
                        
                        <!-- Available Colors -->
                        @if($product->variants->count() > 0)
                            <div class="mb-4">
                                <p class="text-sm text-gray-600 mb-2">Warna tersedia:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($product->variants->pluck('color')->unique()->take(5) as $color)
                                        <span class="badge badge-outline badge-sm">{{ $color }}</span>
                                    @endforeach
                                    @if($product->variants->pluck('color')->unique()->count() > 5)
                                        <span class="badge badge-outline badge-sm">+{{ $product->variants->pluck('color')->unique()->count() - 5 }} lagi</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        <!-- Action Buttons -->
                        <div class="card-actions justify-between items-center">
                            <a href="{{ route('products.show', $product->slug) }}" 
                               class="btn btn-sm btn-outline btn-outline-minimal">
                                Detail Produk
                            </a>
                            
                            @if($product->variants->count() > 0)
                                <!-- Dropdown untuk pilih varian -->
                                <div class="dropdown dropdown-end">
                                    <div tabindex="0" role="button" class="btn btn-sm btn-primary bg-brand-red border-brand-red hover:bg-red-600">
                                        Mulai Desain
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                    <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow bg-base-100 rounded-box w-64 max-h-64 overflow-y-auto">
                                        <li class="menu-title">
                                            <span>Pilih Warna & Ukuran</span>
                                        </li>
                                        @foreach($product->variants->groupBy('color') as $color => $variants)
                                            <li class="menu-title">
                                                <span class="text-brand-red">{{ $color }}</span>
                                            </li>
                                            @foreach($variants as $variant)
                                                <li>
                                                    <a href="{{ route('designer.create', $variant->id) }}" 
                                                       class="flex justify-between">
                                                        <span>{{ $variant->size }}</span>
                                                        <span class="text-brand-red font-semibold">
                                                            Rp {{ number_format($variant->base_price, 0, ',', '.') }}
                                                        </span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                <h3 class="text-2xl font-bold font-jp mb-4">Belum Ada Produk</h3>
                <p class="text-gray-600 mb-6">Produk yang dapat di-custom belum tersedia saat ini.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary bg-brand-red border-brand-red hover:bg-red-600">
                    Lihat Semua Produk
                </a>
            </div>
        @endif
    </div>
</section>

<!-- How It Works -->
<section class="py-20 bg-brand-light">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold font-jp mb-4">Cara Kerja Designer</h2>
            <p class="text-xl text-gray-600">Proses desain yang mudah dan intuitif</p>
        </div>
        
        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-brand-red text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">
                    1
                </div>
                <h3 class="text-xl font-bold font-jp mb-3">Pilih Kaos</h3>
                <p class="text-gray-600">Pilih produk kaos dan varian warna serta ukuran yang diinginkan</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-brand-red text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">
                    2
                </div>
                <h3 class="text-xl font-bold font-jp mb-3">Desain</h3>
                <p class="text-gray-600">Gunakan tools lengkap untuk membuat desain impian Anda</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-brand-red text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">
                    3
                </div>
                <h3 class="text-xl font-bold font-jp mb-3">Preview</h3>
                <p class="text-gray-600">Lihat hasil desain pada mockup kaos dan cek harga real-time</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-brand-red text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">
                    4
                </div>
                <h3 class="text-xl font-bold font-jp mb-3">Order</h3>
                <p class="text-gray-600">Tambahkan ke keranjang dan lakukan checkout untuk memesan</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-brand-dark text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl md:text-5xl font-bold font-display mb-6">
            Mulai Berkreasi <span class="text-brand-red">Sekarang</span>
        </h2>
        <p class="text-xl font-jp mb-8 max-w-2xl mx-auto opacity-90">
            Tools profesional, hasil berkualitas tinggi, dan proses yang mudah. 
            Wujudkan ide kreatif Anda hari ini!
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @if($customizableProducts->count() > 0)
                <a href="#" onclick="document.querySelector('.product-card').scrollIntoView({behavior: 'smooth'})" 
                   class="btn btn-lg bg-brand-red border-brand-red hover:bg-red-600 text-white font-jp">
                    Pilih Kaos & Mulai Desain
                </a>
            @endif
            <a href="{{ route('products.index') }}" class="btn btn-lg btn-outline border-white text-white hover:bg-white hover:text-brand-dark font-jp">
                Lihat Semua Produk
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Smooth scroll animation for product cards
    document.addEventListener('DOMContentLoaded', function() {
        const productCards = document.querySelectorAll('.product-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        productCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    });
</script>
@endpush
