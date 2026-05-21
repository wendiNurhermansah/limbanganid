@extends('layouts.app')

@section('title', 'Pencarian - ' . ($query ?? ''))

@section('content')
    {{-- Search Header --}}
    <div class="bg-slate-50 border-b border-slate-200 py-12 lg:py-16">
        <div class="container mx-auto px-4 max-w-4xl text-center">
            <h1 class="text-3xl lg:text-4xl font-display font-bold text-dark-blue mb-6">Hasil Pencarian</h1>
            
            <form action="{{ route('search') }}" method="GET" class="relative max-w-2xl mx-auto shadow-lg shadow-slate-200/50 rounded-2xl">
                <svg class="w-6 h-6 absolute left-4 top-1/2 -translate-y-1/2 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="q" value="{{ $query }}" placeholder="Cari berita..." class="w-full px-14 py-4 bg-white border-none rounded-2xl text-slate-700 text-lg focus:ring-4 focus:ring-primary-blue/20 transition-shadow" required>
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-primary-blue text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-blue-700 transition-colors">Cari</button>
            </form>
            
            @if($query)
                <p class="text-slate-500 mt-6 font-medium">Menampilkan hasil untuk: <strong class="text-dark-blue">"{{ $query }}"</strong></p>
            @endif
        </div>
    </div>

    {{-- Search Results --}}
    <div class="container mx-auto px-4 py-12 lg:py-16 max-w-5xl">
        <div class="space-y-6">
            @forelse($posts as $post)
                <div class="card-article group bg-white rounded-2xl p-5 md:p-6 flex flex-col md:flex-row gap-6">
                    <a href="{{ route('detail', $post->slug) }}" class="md:w-64 h-48 flex-shrink-0 rounded-xl overflow-hidden img-zoom block">
                        @if($post->thumbnail)
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center">
                                <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            </div>
                        @endif
                    </a>
                    
                    <div class="flex-1 flex flex-col justify-center">
                        <div class="mb-3">
                            <span class="badge-primary text-[10px]">{{ $post->category->name }}</span>
                        </div>
                        <a href="{{ route('detail', $post->slug) }}" class="block">
                            <h2 class="text-xl md:text-2xl font-bold text-dark-blue group-hover:text-primary-blue transition-colors mb-3 leading-tight">{{ $post->title }}</h2>
                            <p class="text-slate-600 line-clamp-2 mb-4">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                        </a>
                        
                        <div class="flex items-center gap-4 text-sm text-slate-400 mt-auto">
                            <span class="flex items-center gap-1.5 font-medium text-slate-600">
                                <div class="w-6 h-6 bg-slate-200 rounded-full flex items-center justify-center text-xs font-bold text-slate-500">{{ strtoupper(substr($post->user->name, 0, 1)) }}</div>
                                {{ $post->user->name }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $post->created_at->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
                    <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-dark-blue mb-2">Tidak ada hasil ditemukan</h2>
                    <p class="text-slate-500 mb-8 max-w-md mx-auto">Kami tidak dapat menemukan berita yang cocok dengan kata kunci pencarian Anda. Coba gunakan kata kunci yang berbeda.</p>
                    <a href="{{ route('home') }}" class="btn-primary inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Beranda
                    </a>
                </div>
            @endforelse

            @if($posts->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
