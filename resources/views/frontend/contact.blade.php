@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
    {{-- Header --}}
    <div class="bg-gradient-to-br from-dark-blue via-slate-800 to-primary-blue text-white py-16 md:py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-pattern opacity-20"></div>
        <div class="absolute top-0 left-0 w-96 h-96 bg-primary-blue/30 rounded-full -translate-y-1/2 -translate-x-1/3 blur-3xl"></div>
        
        <div class="container mx-auto px-4 relative text-center">
            <span class="badge-white mb-6 inline-flex">Layanan Pembaca</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mb-6 text-white">Hubungi Redaksi</h1>
            <p class="text-lg md:text-xl text-blue-100 max-w-2xl mx-auto leading-relaxed">
                Punya berita menarik, masukan, atau tawaran kerja sama? Tim kami siap mendengarkan Anda kapan saja.
            </p>
        </div>
    </div>

    {{-- Contact Content --}}
    <div class="container mx-auto px-4 py-16 lg:py-24 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
            
            {{-- Contact Info & Map --}}
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <h2 class="text-3xl font-display font-bold text-dark-blue mb-6">Informasi Kontak</h2>
                    <p class="text-slate-500 mb-8 leading-relaxed">Anda dapat mengunjungi kantor redaksi kami pada jam kerja atau menghubungi kami melalui saluran digital berikut.</p>
                </div>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-50 text-primary-blue rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-dark-blue mb-1">Alamat Redaksi</h3>
                            <p class="text-slate-600 leading-relaxed">Jl. Raya Limbangan No. 123,<br>Kecamatan Bl. Limbangan, Kabupaten Garut,<br>Jawa Barat 44186</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-dark-blue mb-1">Telepon & WhatsApp</h3>
                            <a href="https://wa.me/6281234567890" class="text-slate-600 hover:text-emerald-600 transition-colors block mb-1">+62 812-3456-7890 (WA Redaksi)</a>
                            <a href="tel:+62262123456" class="text-slate-600 hover:text-emerald-600 transition-colors block">+62 262-123456 (Telepon Kantor)</a>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-dark-blue mb-1">Email</h3>
                            <a href="mailto:redaksi@limbangan.id" class="text-slate-600 hover:text-purple-600 transition-colors block mb-1">redaksi@limbangan.id</a>
                            <a href="mailto:iklan@limbangan.id" class="text-slate-600 hover:text-purple-600 transition-colors block">iklan@limbangan.id (Kerja Sama)</a>
                        </div>
                    </div>
                </div>

                {{-- Map Embed (Mock) --}}
                <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm h-64 mt-8 relative group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Map Location" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-dark-blue/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="bg-white text-dark-blue px-4 py-2 rounded-lg font-bold flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            Buka di Google Maps
                        </span>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/40 p-8 md:p-12 relative overflow-hidden">
                    {{-- Decorative circle --}}
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary-blue/5 rounded-bl-full"></div>
                    
                    <h2 class="text-2xl md:text-3xl font-display font-bold text-dark-blue mb-2 relative z-10">Kirim Pesan</h2>
                    <p class="text-slate-500 mb-8 relative z-10">Isi formulir di bawah ini dan kami akan membalas secepat mungkin.</p>

                    @if(session('success'))
                        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl mb-8 relative z-10">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}" class="space-y-6 relative z-10">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="name" class="input-modern" placeholder="Cth: Jajang Nurjaman" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" class="input-modern" placeholder="Cth: jajang@example.com" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Subjek <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="subject" class="input-modern appearance-none cursor-pointer" required>
                                    <option value="" disabled selected>Pilih keperluan Anda...</option>
                                    <option value="Informasi Berita">Memberikan Informasi Berita</option>
                                    <option value="Kerja Sama / Iklan">Kerja Sama & Pemasangan Iklan</option>
                                    <option value="Saran & Kritik">Saran & Kritik untuk Redaksi</option>
                                    <option value="Lainnya">Keperluan Lainnya</option>
                                </select>
                                <svg class="w-5 h-5 absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Pesan Anda <span class="text-red-500">*</span></label>
                            <textarea name="message" rows="5" class="input-modern resize-none" placeholder="Tuliskan pesan Anda secara detail..." required></textarea>
                        </div>

                        <button type="submit" class="btn-primary w-full py-4 text-lg">
                            <span class="flex items-center justify-center gap-2">
                                Kirim Pesan Sekarang
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </span>
                        </button>
                        
                        <p class="text-xs text-center text-slate-400 mt-4">Kami sangat menghargai privasi Anda. Data Anda aman bersama kami.</p>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
