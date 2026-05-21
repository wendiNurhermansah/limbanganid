<?php $__env->startSection('title', 'Dasbor Utama'); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="relative overflow-hidden bg-gradient-to-r from-dark-blue via-blue-900 to-indigo-950 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-blue-950/20 mb-8 border border-white/5 group">
        <div class="absolute top-0 right-0 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl -mr-20 -mt-20 group-hover:bg-blue-500/15 transition-all duration-700"></div>
        <div class="absolute bottom-0 left-1/3 w-60 h-60 bg-indigo-500/10 rounded-full blur-3xl -ml-20 -mb-20"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-blue-200 border border-white/10 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sistem Berjalan Aktif
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold font-display tracking-tight">Selamat Datang Kembali, <?php echo e(auth()->user()->name); ?>!</h1>
                <p class="text-blue-200/80 text-sm sm:text-base mt-2 max-w-xl">
                    Pantau kinerja portal berita Limbangan.id hari ini. Anda memiliki kendali penuh atas berita, kategori, komentar, dan kontributor.
                </p>
            </div>
            <div class="flex-shrink-0 flex gap-3">
                <a href="<?php echo e(route('admin.posts.create')); ?>" 
                   class="inline-flex items-center gap-2 bg-white text-dark-blue hover:bg-blue-50 font-bold px-5 py-3 rounded-xl shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tulis Berita
                </a>
                <a href="<?php echo e(route('home')); ?>" target="_blank" 
                   class="inline-flex items-center gap-2 bg-white/10 text-white hover:bg-white/20 border border-white/10 font-semibold px-5 py-3 rounded-xl transition-all duration-300 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Kunjungi Portal
                </a>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full opacity-60 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Berita</p>
                    <h3 class="text-3xl font-display font-extrabold text-slate-800 leading-none"><?php echo e(number_format($totalPosts)); ?></h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-primary-blue rounded-xl flex items-center justify-center shadow-inner group-hover:bg-primary-blue group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                </div>
            </div>
            <div class="mt-5 flex items-center text-xs font-semibold text-emerald-600 bg-emerald-50/70 px-2.5 py-1.5 rounded-lg w-fit border border-emerald-100">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                Berita Aktif & Publik
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
            <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-50 rounded-bl-full opacity-60 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Kategori</p>
                    <h3 class="text-3xl font-display font-extrabold text-slate-800 leading-none"><?php echo e(number_format($totalCategories)); ?></h3>
                </div>
                <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center shadow-inner group-hover:bg-indigo-500 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                </div>
            </div>
            <div class="mt-5 flex items-center text-xs font-semibold text-indigo-600 bg-indigo-50/70 px-2.5 py-1.5 rounded-lg w-fit border border-indigo-100">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                Pengelompokan Berita
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
            <div class="absolute top-0 right-0 w-24 h-24 bg-purple-50 rounded-bl-full opacity-60 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Pengguna</p>
                    <h3 class="text-3xl font-display font-extrabold text-slate-800 leading-none"><?php echo e(number_format($totalUsers)); ?></h3>
                </div>
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center shadow-inner group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
            <div class="mt-5 flex items-center text-xs font-semibold text-purple-600 bg-purple-50/70 px-2.5 py-1.5 rounded-lg w-fit border border-purple-100">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Tim Kontributor & Staf
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
            <div class="absolute top-0 right-0 w-24 h-24 bg-pink-50 rounded-bl-full opacity-60 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Komentar</p>
                    <h3 class="text-3xl font-display font-extrabold text-slate-800 leading-none"><?php echo e(number_format($totalComments)); ?></h3>
                </div>
                <div class="w-12 h-12 bg-pink-50 text-pink-500 rounded-xl flex items-center justify-center shadow-inner group-hover:bg-pink-500 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                </div>
            </div>
            <div class="mt-5 flex items-center text-xs font-semibold text-pink-600 bg-pink-50/70 px-2.5 py-1.5 rounded-lg w-fit border border-pink-100">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                Interaksi Publik
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        
        <div class="lg:col-span-2 flex flex-col gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col h-full overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-dark-blue flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-blue animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Berita Terbaru
                    </h2>
                    <a href="<?php echo e(route('admin.posts.index')); ?>" class="inline-flex items-center gap-1 text-xs font-bold text-primary-blue hover:text-blue-700 transition-colors">
                        Lihat Semua
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                <div class="divide-y divide-slate-100 flex-1">
                    <?php $__empty_1 = true; $__currentLoopData = $recentPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50/50 transition-colors group">
                            
                            <?php if($post->thumbnail): ?>
                                <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="" class="w-14 h-14 rounded-xl object-cover flex-shrink-0 border border-slate-100 shadow-sm">
                            <?php else: ?>
                                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 text-primary-blue flex items-center justify-center flex-shrink-0 shadow-inner">
                                    <svg class="w-6 h-6 text-primary-blue/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                </div>
                            <?php endif; ?>
                            
                            
                            <div class="min-w-0 flex-1">
                                <span class="inline-flex px-2 py-0.5 rounded bg-indigo-50 text-indigo-600 font-semibold text-[10px] uppercase mb-1.5 border border-indigo-100/50">
                                    <?php echo e($post->category->name); ?>

                                </span>
                                <h4 class="font-semibold text-slate-800 text-sm leading-snug group-hover:text-primary-blue transition-colors line-clamp-1" title="<?php echo e($post->title); ?>">
                                    <?php echo e($post->title); ?>

                                </h4>
                                <div class="flex items-center gap-3 mt-1 text-xs text-slate-400">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <?php echo e($post->user->name); ?>

                                    </span>
                                    <span>•</span>
                                    <span><?php echo e($post->created_at->diffForHumans()); ?></span>
                                </div>
                            </div>
                            
                            
                            <div class="flex items-center gap-3">
                                <?php if($post->status == 'published'): ?>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                        Draf
                                    </span>
                                <?php endif; ?>
                                
                                <a href="<?php echo e(route('admin.posts.edit', $post)); ?>" 
                                   class="p-2 text-slate-400 hover:text-primary-blue hover:bg-blue-50 rounded-xl transition-all duration-200"
                                   title="Ubah Berita">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-8 text-center text-slate-400">Belum ada berita dipublikasikan</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="flex flex-col gap-6">
            
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Akses Cepat</h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="<?php echo e(route('admin.posts.create')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-blue-50/50 hover:bg-blue-50 border border-blue-100/50 text-center transition-all duration-200 group">
                        <div class="w-10 h-10 rounded-xl bg-primary-blue text-white flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-700">Tulis Berita</span>
                    </a>
                    
                    <a href="<?php echo e(route('admin.categories.index')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-indigo-50/50 hover:bg-indigo-50 border border-indigo-100/50 text-center transition-all duration-200 group">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500 text-white flex items-center justify-center shadow-md shadow-indigo-500/20 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-700">Kategori</span>
                    </a>

                    <a href="<?php echo e(route('admin.comments.index')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-pink-50/50 hover:bg-pink-50 border border-pink-100/50 text-center transition-all duration-200 group">
                        <div class="w-10 h-10 rounded-xl bg-pink-500 text-white flex items-center justify-center shadow-md shadow-pink-500/20 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-700">Komentar</span>
                    </a>

                    <a href="<?php echo e(route('admin.users.index')); ?>" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-purple-50/50 hover:bg-purple-50 border border-purple-100/50 text-center transition-all duration-200 group">
                        <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center shadow-md shadow-purple-500/20 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-700">Pengguna</span>
                    </a>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-dark-blue flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Berita Populer
                    </h2>
                </div>
                
                <div class="px-6 py-4 flex flex-col gap-4">
                    <?php $__empty_1 = true; $__currentLoopData = $popularPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center gap-3 group">
                            
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold flex-shrink-0
                                <?php if($index == 0): ?> bg-amber-500 text-white shadow-sm shadow-amber-500/20
                                <?php elseif($index == 1): ?> bg-slate-300 text-slate-800
                                <?php elseif($index == 2): ?> bg-amber-700 text-white
                                <?php else: ?> bg-slate-100 text-slate-500 <?php endif; ?>">
                                <?php echo e($index + 1); ?>

                            </div>
                            
                            
                            <div class="min-w-0 flex-1">
                                <h4 class="font-semibold text-slate-700 text-xs leading-snug group-hover:text-primary-blue transition-colors line-clamp-1" title="<?php echo e($post->title); ?>">
                                    <?php echo e($post->title); ?>

                                </h4>
                                <p class="text-[10px] text-slate-400 mt-0.5"><?php echo e($post->category->name); ?></p>
                            </div>
                            
                            
                            <div class="flex items-center gap-1 text-slate-500 text-xs font-bold bg-slate-50 px-2 py-1 rounded-lg border border-slate-100">
                                <span><?php echo e(number_format($post->views)); ?></span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-4 text-xs text-slate-400">Belum ada berita populer</div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Data Wendi\PROJECT\limbanganid\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>