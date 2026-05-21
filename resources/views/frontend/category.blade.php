@extends('layouts.app')

@section('title', 'Kategori - ' . $category->name)
@section('description', ($category->description ?? 'Berita kategori ' . $category->name . ' di Limbangan.id'))

@section('content')
    {{-- Breadcrumb --}}
    <div class="border-b border-slate-100 bg-white">
        <div class="container mx-auto px-4 py-3.5">
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="separator">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
                <span class="text-primary-blue font-semibold">{{ $category->name }}</span>
            </nav>
        </div>
    </div>

    {{-- Category Header --}}
    <div class="bg-gradient-to-br from-dark-blue via-slate-800 to-primary-blue text-white py-14 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-pattern opacity-20"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-blue/20 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl"></div>
        <div class="container mx-auto px-4 relative">
            <div class="max-w-2xl">
                <div class="mb-4">
                    <span class="badge-white">
                        <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Kategori
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl font-display font-bold mb-4 text-white">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="text-lg text-blue-200 leading-relaxed">{{ $category->description }}</p>
                @endif
                <div class="mt-6 flex items-center gap-4 text-sm text-blue-300">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        {{ $posts->total() }} artikel
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="container mx-auto px-4 py-10 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-10">

            {{-- Main --}}
            <div class="lg:col-span-2">
                <div class="space-y-5">
                    @forelse($posts as $post)
                        <a href="{{ route('detail', $post->slug) }}" class="card-article group flex flex-col sm:flex-row gap-0 sm:gap-0 block" id="cat-post-{{ $post->id }}">
                            <div class="sm:w-56 h-48 sm:h-auto flex-shrink-0 img-zoom">
                                @if($post->thumbnail)
                                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center min-h-[10rem]">
                                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="badge-primary text-[10px] mb-2 inline-flex">{{ $category->name }}</span>
                                    <h3 class="text-lg font-bold text-dark-blue group-hover:text-primary-blue transition-colors line-clamp-2 mb-2 leading-snug">{{ $post->title }}</h3>
                                    <p class="text-slate-500 text-sm line-clamp-2 mb-3">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4 text-xs text-slate-400">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ $post->created_at->format('d M Y') }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            {{ $post->views }}
                                        </span>
                                    </div>
                                    <span class="text-primary-blue text-sm font-semibold flex items-center gap-1 group-hover:gap-2 transition-all">
                                        Baca
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-20 bg-white rounded-2xl border border-slate-100">
                            <svg class="w-20 h-20 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <p class="text-slate-500 font-semibold text-lg mb-2">Belum ada berita di kategori ini</p>
                            <p class="text-slate-400 text-sm mb-6">Kembali ke halaman utama untuk melihat berita terbaru</p>
                            <a href="{{ route('home') }}" class="btn-primary inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Kembali ke Beranda
                            </a>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($posts->hasPages())
                <div class="mt-10 flex justify-center">
                    {{ $posts->links() }}
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-6">
                <div class="lg:sticky lg:top-24 space-y-6">

                    {{-- Categories --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                        <h3 class="font-display font-bold text-lg text-dark-blue mb-5 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                            Kategori Lainnya
                        </h3>
                        <div class="space-y-1.5">
                            @foreach($categories as $cat)
                                <a href="{{ route('category', $cat->slug) }}"
                                   class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ $cat->id == $category->id ? 'bg-primary-blue text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-blue-50 hover:text-primary-blue' }}">
                                    {{ $cat->name }}
                                    @if($cat->id == $category->id)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="bg-gradient-to-br from-primary-blue via-blue-600 to-dark-blue text-white rounded-2xl shadow-lg shadow-blue-500/20 p-6 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-28 h-28 bg-white/10 rounded-full -translate-y-6 translate-x-6"></div>
                        <div class="relative">
                            <h3 class="font-display font-bold text-lg mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                Statistik
                            </h3>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl text-center">
                                    <div class="text-2xl font-bold">{{ $posts->total() }}</div>
                                    <div class="text-xs text-blue-200 mt-1">Artikel</div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl text-center">
                                    <div class="text-2xl font-bold">{{ count($categories) }}</div>
                                    <div class="text-xs text-blue-200 mt-1">Kategori</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CTA --}}
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-primary-blue/10 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </div>
                            <h3 class="font-bold text-slate-700">Jadilah Penulis</h3>
                        </div>
                        <p class="text-sm text-slate-500 mb-4">Bagikan cerita dan pengalaman Anda kepada masyarakat Limbangan.</p>
                        <a href="{{ route('register') }}" class="btn-primary w-full text-center text-sm block">
                            Daftar Sekarang
                        </a>
                    </div>

                </div>
            </aside>
        </div>
    </div>
@endsection
