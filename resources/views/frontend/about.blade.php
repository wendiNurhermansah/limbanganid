@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    {{-- Header --}}
    <div class="bg-gradient-to-br from-dark-blue via-slate-800 to-primary-blue text-white py-16 md:py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-pattern opacity-20"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-blue/30 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl"></div>
        
        <div class="container mx-auto px-4 relative text-center">
            <span class="badge-white mb-6 inline-flex">Mengenal Lebih Dekat</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mb-6 text-white">Tentang Limbangan.id</h1>
            <p class="text-lg md:text-xl text-blue-100 max-w-2xl mx-auto leading-relaxed">
                Suara dari Jantung Limbangan. Kami hadir untuk menceritakan kisah, fakta, dan informasi terpercaya bagi masyarakat.
            </p>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="container mx-auto px-4 py-16 lg:py-24 max-w-5xl">
        
        {{-- Intro --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-24">
            <div class="space-y-6">
                <div class="section-heading mb-0">
                    <div class="accent-bar"></div>
                    <h2 class="text-3xl">Siapa Kami?</h2>
                </div>
                <p class="text-slate-600 text-lg leading-relaxed">
                    <strong class="text-dark-blue">Limbangan.id</strong> adalah portal berita digital independen yang didedikasikan sepenuhnya untuk masyarakat Kecamatan Limbangan, Kabupaten Garut, dan sekitarnya.
                </p>
                <p class="text-slate-600 leading-relaxed">
                    Berawal dari kepedulian terhadap minimnya informasi lokal yang akurat, kami berkomitmen untuk menjadi jembatan informasi antara masyarakat, pemerintah, dan berbagai elemen penting lainnya di wilayah Limbangan.
                </p>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-tr from-primary-blue to-accent-blue rounded-3xl rotate-3 scale-105 opacity-20"></div>
                <div class="bg-white p-2 rounded-3xl shadow-xl relative z-10">
                    <div class="bg-slate-100 rounded-2xl h-80 flex items-center justify-center overflow-hidden">
                        {{-- Placeholder for a real image of the team or office --}}
                        <svg class="w-24 h-24 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Visi Misi --}}
        <div class="bg-slate-50 rounded-3xl p-8 md:p-12 mb-24 border border-slate-100">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-display font-bold text-dark-blue mb-4">Visi & Misi</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Kompas yang memandu setiap langkah jurnalistik kami dalam melayani masyarakat Limbangan.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="absolute top-0 right-0 p-6 opacity-5 group-hover:opacity-10 transition-opacity">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"></path></svg>
                    </div>
                    <div class="w-14 h-14 bg-blue-50 text-primary-blue rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-dark-blue mb-4">Visi</h3>
                    <p class="text-slate-600 leading-relaxed text-lg italic">"Menjadi media massa digital terdepan, terpercaya, dan paling menginspirasi dalam menyajikan informasi berkualitas bagi masyarakat Limbangan dan sekitarnya."</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="absolute top-0 right-0 p-6 opacity-5 group-hover:opacity-10 transition-opacity">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2S22 6.477 22 12S17.523 22 12 22ZM11 11V17H13V11H11ZM11 7V9H13V7H11Z"></path></svg>
                    </div>
                    <div class="w-14 h-14 bg-blue-50 text-primary-blue rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-dark-blue mb-4">Misi</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3 text-slate-600">
                            <svg class="w-6 h-6 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Menyediakan informasi terkini, akurat, dan berimbang.</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-600">
                            <svg class="w-6 h-6 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Memberikan platform yang menyuarakan aspirasi masyarakat.</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-600">
                            <svg class="w-6 h-6 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Mendukung transparansi dan akuntabilitas publik.</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-600">
                            <svg class="w-6 h-6 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Mempromosikan nilai-nilai positif, budaya, dan potensi daerah.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Team --}}
        <div>
            <div class="text-center mb-12">
                <h2 class="text-3xl font-display font-bold text-dark-blue mb-4">Tim Redaksi</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Orang-orang di balik layar yang bekerja keras menghadirkan berita terbaik untuk Anda setiap harinya.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                {{-- Team Member 1 --}}
                <div class="bg-white rounded-2xl border border-slate-100 p-6 text-center hover:-translate-y-2 transition-transform duration-300 shadow-sm hover:shadow-xl">
                    <div class="w-28 h-28 mx-auto rounded-full bg-slate-200 mb-6 overflow-hidden border-4 border-white shadow-lg">
                        <img src="https://ui-avatars.com/api/?name=Kepala+Redaksi&background=2563EB&color=fff&size=200" alt="Kepala Redaksi" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold text-dark-blue mb-1">Ahmad Fulan</h3>
                    <p class="text-primary-blue font-medium text-sm mb-4">Pemimpin Redaksi</p>
                    <div class="flex items-center justify-center gap-3">
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-blue-500 hover:bg-blue-50 transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-sky-500 hover:bg-sky-50 transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                    </div>
                </div>
                
                {{-- Team Member 2 --}}
                <div class="bg-white rounded-2xl border border-slate-100 p-6 text-center hover:-translate-y-2 transition-transform duration-300 shadow-sm hover:shadow-xl">
                    <div class="w-28 h-28 mx-auto rounded-full bg-slate-200 mb-6 overflow-hidden border-4 border-white shadow-lg">
                        <img src="https://ui-avatars.com/api/?name=Redaktur&background=0F172A&color=fff&size=200" alt="Redaktur" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold text-dark-blue mb-1">Budi Santoso</h3>
                    <p class="text-primary-blue font-medium text-sm mb-4">Redaktur Pelaksana</p>
                    <div class="flex items-center justify-center gap-3">
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-blue-500 hover:bg-blue-50 transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    </div>
                </div>

                {{-- Team Member 3 --}}
                <div class="bg-white rounded-2xl border border-slate-100 p-6 text-center hover:-translate-y-2 transition-transform duration-300 shadow-sm hover:shadow-xl">
                    <div class="w-28 h-28 mx-auto rounded-full bg-slate-200 mb-6 overflow-hidden border-4 border-white shadow-lg">
                        <img src="https://ui-avatars.com/api/?name=Wartawan&background=64748B&color=fff&size=200" alt="Wartawan" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold text-dark-blue mb-1">Siti Aminah</h3>
                    <p class="text-primary-blue font-medium text-sm mb-4">Wartawan Senior</p>
                    <div class="flex items-center justify-center gap-3">
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-sky-500 hover:bg-sky-50 transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-pink-500 hover:bg-pink-50 transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
@endsection
