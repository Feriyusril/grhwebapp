@extends('layouts.app')

@section('title', 'GRH Apparel - Custom T-Shirt Design & DTF Printing')
@section('description', 'Desain kaos custom dengan teknologi DTF printing terbaik. Real-time pricing, kualitas premium, pengiriman cepat ke seluruh Indonesia.')

@section('content')
<!-- Hero Section -->
<section class="hero min-h-[70vh] bg-gradient-to-br from-brand-light to-white">
    <div class="hero-content text-center">
        <div class="max-w-4xl">
            <h1 class="text-5xl md:text-7xl font-bold font-display mb-6">
                Design Your <span class="text-brand-red">Tee</span>
            </h1>
            <p class="text-xl md:text-2xl font-jp mb-8 text-gray-600">
                Wujudkan kreativitas Anda dengan teknologi DTF printing terdepan.<br>
                <span class="text-brand-red font-semibold">Real-time pricing</span> dan kualitas premium.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('designer.index') }}" class="btn btn-lg btn-primary bg-brand-red border-brand-red hover:bg-red-600 text-white font-jp">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                    </svg>
                    Mulai Desain
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-lg btn-outline btn-outline-minimal font-jp">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Lihat Katalog
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold font-jp mb-4">Mengapa Pilih GRH Apparel?</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Teknologi terdepan, kualitas premium, dan layanan terbaik untuk kebutuhan kaos custom Anda.
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center fade-in">
                <div class="w-16 h-16 bg-brand-red rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold font-jp mb-4">Designer Profesional</h3>
                <p class="text-gray-600">
                    Tools desain lengkap dengan Fabric.js, real-time preview, dan kalkulasi harga otomatis.
                </p>
            </div>
            
            <div class="text-center fade-in">
                <div class="w-16 h-16 bg-brand-red rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold font-jp mb-4">DTF Technology</h3>
                <p class="text-gray-600">
                    Teknologi Direct-to-Film terbaru untuk hasil cetak yang tajam, tahan lama, dan berkualitas tinggi.
                </p>
            </div>
            
            <div class="text-center fade-in">
                <div class="w-16 h-16 bg-brand-red rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold font-jp mb-4">Real-time Pricing</h3>
                <p class="text-gray-600">
                    Harga transparan dan akurat berdasarkan ukuran desain, kompleksitas, dan opsi finishing.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="py-20 bg-brand-light">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold font-jp mb-4">Produk Unggulan</h2>
            <p class="text-xl text-gray-600">Kaos berkualitas tinggi siap untuk di-custom sesuai keinginan Anda</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            <div class="card card-minimal fade-in">
                <figure class="aspect-square overflow-hidden">
                    @if($product->images->count() > 0)
                        <img src="{{ $product->images->first()->image_path }}" 
                             alt="{{ $product->images->first()->alt_text }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </figure>
                <div class="card-body p-4">
                    <h3 class="card-title text-lg font-jp">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-600 mb-2">{{ $product->short_description }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-brand-red">
                            Rp {{ number_format($product->base_price, 0, ',', '.') }}
                        </span>
                        @if($product->tags)
                            <div class="flex flex-wrap gap-1">
                                @foreach(array_slice($product->tags, 0, 2) as $tag)
                                    <span class="badge badge-sm badge-outline">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="card-actions justify-end mt-4">
                        <a href="{{ route('products.show', $product->slug) }}" 
                           class="btn btn-sm btn-primary bg-brand-red border-brand-red hover:bg-red-600">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="btn btn-lg btn-outline-minimal">
                Lihat Semua Produk
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Categories -->
@if($categories->count() > 0)
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold font-jp mb-4">Kategori Produk</h2>
            <p class="text-xl text-gray-600">Pilih kategori yang sesuai dengan kebutuhan Anda</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('products.category', $category->slug) }}" 
               class="card card-minimal hover:shadow-lg transition-all duration-300 group">
                <div class="card-body p-6 text-center">
                    <div class="w-16 h-16 bg-brand-red rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold font-jp mb-2">{{ $category->name }}</h3>
                    <p class="text-gray-600 text-sm">{{ $category->description }}</p>
                    <div class="mt-4">
                        <span class="text-brand-red font-medium group-hover:underline">
                            Lihat Produk →
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-20 bg-brand-dark text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl md:text-5xl font-bold font-display mb-6">
            Siap Membuat Kaos <span class="text-brand-red">Impian</span> Anda?
        </h2>
        <p class="text-xl font-jp mb-8 max-w-2xl mx-auto opacity-90">
            Mulai desain sekarang dengan tools profesional kami. 
            Gratis, mudah, dan hasil berkualitas tinggi.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('designer.index') }}" class="btn btn-lg bg-brand-red border-brand-red hover:bg-red-600 text-white font-jp">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                </svg>
                Mulai Desain Gratis
            </a>
            <a href="{{ route('contact') }}" class="btn btn-lg btn-outline border-white text-white hover:bg-white hover:text-brand-dark font-jp">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                Konsultasi
            </a>
        </div>
    </div>
</section>

<!-- Trust Indicators -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 text-center">
            <div class="fade-in">
                <div class="text-3xl font-bold text-brand-red mb-2">1000+</div>
                <div class="text-gray-600 font-jp">Desain Terjual</div>
            </div>
            <div class="fade-in">
                <div class="text-3xl font-bold text-brand-red mb-2">500+</div>
                <div class="text-gray-600 font-jp">Pelanggan Puas</div>
            </div>
            <div class="fade-in">
                <div class="text-3xl font-bold text-brand-red mb-2">24 Jam</div>
                <div class="text-gray-600 font-jp">Proses Produksi</div>
            </div>
            <div class="fade-in">
                <div class="text-3xl font-bold text-brand-red mb-2">99%</div>
                <div class="text-gray-600 font-jp">Tingkat Kepuasan</div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
</script>
@endpush
