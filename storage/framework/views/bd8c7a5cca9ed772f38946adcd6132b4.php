<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('description', 'Portal berita dan informasi terpercaya dari Limbangan, Garut, Jawa Barat. Baca berita terkini seputar Limbangan.'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8 lg:py-12">

    
    <?php if($breakingNews): ?>
    <section class="mb-14" id="hero-section">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">
            
            <a href="<?php echo e(route('detail', $breakingNews->slug)); ?>" class="lg:col-span-3 group relative rounded-2xl overflow-hidden shadow-xl h-72 md:h-96 lg:h-[28rem] block img-zoom" id="hero-main">
                <?php if($breakingNews->thumbnail): ?>
                    <img src="<?php echo e(asset('storage/' . $breakingNews->thumbnail)); ?>" alt="<?php echo e($breakingNews->title); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-slate-700 via-dark-blue to-primary-blue"></div>
                <?php endif; ?>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 md:p-8">
                    <span class="badge-red mb-3 inline-flex">
                        <svg class="w-3 h-3 mr-1.5 animate-pulse" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4"/></svg>
                        Berita Utama
                    </span>
                    <h1 class="text-2xl md:text-3xl lg:text-4xl font-display font-bold text-white mb-3 leading-tight group-hover:text-blue-200 transition-colors duration-300">
                        <?php echo e($breakingNews->title); ?>

                    </h1>
                    <p class="text-slate-300 text-sm md:text-base line-clamp-2 mb-3 max-w-2xl">
                        <?php echo e(Str::limit(strip_tags($breakingNews->content), 120)); ?>

                    </p>
                    <div class="flex items-center gap-4 text-xs text-slate-400">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <?php echo e($breakingNews->user->name ?? 'Redaksi'); ?>

                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <?php echo e($breakingNews->created_at->diffForHumans()); ?>

                        </span>
                    </div>
                </div>
            </a>

            
            <div class="lg:col-span-2 grid grid-cols-2 lg:grid-cols-1 gap-5">
                <?php $__currentLoopData = $latestPosts->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $sidePost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('detail', $sidePost->slug)); ?>" class="group relative rounded-2xl overflow-hidden shadow-lg h-44 md:h-48 lg:h-[13.25rem] block img-zoom" id="hero-side-<?php echo e($idx); ?>">
                    <?php if($sidePost->thumbnail): ?>
                        <img src="<?php echo e(asset('storage/' . $sidePost->thumbnail)); ?>" alt="<?php echo e($sidePost->title); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-primary-blue to-dark-blue"></div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 md:p-5">
                        <span class="badge-primary text-[10px] mb-2 inline-flex bg-white/20 text-white"><?php echo e($sidePost->category->name ?? 'Umum'); ?></span>
                        <h3 class="text-sm md:text-base font-bold text-white line-clamp-2 group-hover:text-blue-200 transition-colors duration-300 leading-snug">
                            <?php echo e($sidePost->title); ?>

                        </h3>
                    </div>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-10">

        
        <div class="lg:col-span-2 space-y-14">

            
            <section id="latest-news">
                <div class="section-heading">
                    <div class="accent-bar"></div>
                    <h2>Berita Terbaru</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <?php $__empty_1 = true; $__currentLoopData = $latestPosts->skip(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('detail', $post->slug)); ?>" class="card-article group block" id="post-<?php echo e($post->id); ?>">
                            <div class="relative h-48 img-zoom">
                                <?php if($post->thumbnail): ?>
                                    <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center">
                                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                    </div>
                                <?php endif; ?>
                                <div class="absolute top-3 left-3">
                                    <span class="badge-primary text-[10px]"><?php echo e($post->category->name ?? 'Umum'); ?></span>
                                </div>
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold text-dark-blue group-hover:text-primary-blue transition-colors duration-200 line-clamp-2 mb-2 leading-snug">
                                    <?php echo e($post->title); ?>

                                </h3>
                                <p class="text-sm text-slate-500 line-clamp-2 mb-4"><?php echo e(Str::limit(strip_tags($post->content), 90)); ?></p>
                                <div class="flex items-center justify-between text-xs text-slate-400">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <?php echo e($post->created_at->format('d M Y')); ?>

                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        <?php echo e($post->views); ?>

                                    </span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-2 text-center py-16 bg-white rounded-2xl border border-slate-100">
                            <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            <p class="text-slate-500 font-medium">Belum ada berita terbaru</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $categoryPosts = $category->posts()->where('status', 'published')->latest()->limit(4)->get(); ?>
                <?php if($categoryPosts->count() > 0): ?>
                <section class="animate-fade-in" id="section-<?php echo e($category->slug); ?>">
                    <div class="flex items-center justify-between mb-6">
                        <div class="section-heading mb-0">
                            <div class="accent-bar"></div>
                            <h2>
                                <a href="<?php echo e(route('category', $category->slug)); ?>" class="hover:text-primary-blue transition-colors duration-200">
                                    <?php echo e($category->name); ?>

                                </a>
                            </h2>
                        </div>
                        <a href="<?php echo e(route('category', $category->slug)); ?>" class="text-primary-blue hover:text-blue-700 text-sm font-semibold flex items-center gap-1 group/link transition-colors">
                            Lihat Semua
                            <svg class="w-4 h-4 group-hover/link:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>

                    
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-5">
                        <?php $__currentLoopData = $categoryPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($i === 0): ?>
                            <a href="<?php echo e(route('detail', $post->slug)); ?>" class="sm:col-span-6 card-article group block">
                                <div class="relative h-48 img-zoom">
                                    <?php if($post->thumbnail): ?>
                                        <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center">
                                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="p-5">
                                    <h3 class="font-bold text-dark-blue group-hover:text-primary-blue transition-colors line-clamp-2 mb-2"><?php echo e($post->title); ?></h3>
                                    <p class="text-sm text-slate-500 line-clamp-2 mb-3"><?php echo e(Str::limit(strip_tags($post->content), 80)); ?></p>
                                    <span class="text-xs text-slate-400"><?php echo e($post->created_at->format('d M Y')); ?></span>
                                </div>
                            </a>
                            <?php else: ?>
                                <?php if($i === 1): ?>
                                <div class="sm:col-span-6 space-y-4">
                                <?php endif; ?>
                                    <a href="<?php echo e(route('detail', $post->slug)); ?>" class="flex gap-4 group bg-white rounded-xl border border-slate-100 p-3 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                                        <div class="w-24 h-20 rounded-lg overflow-hidden flex-shrink-0 img-zoom">
                                            <?php if($post->thumbnail): ?>
                                                <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <div class="w-full h-full bg-gradient-to-br from-slate-200 to-slate-300"></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-bold text-sm text-dark-blue group-hover:text-primary-blue transition-colors line-clamp-2 mb-1 leading-snug"><?php echo e($post->title); ?></h4>
                                            <span class="text-xs text-slate-400"><?php echo e($post->created_at->format('d M Y')); ?></span>
                                        </div>
                                    </a>
                                <?php if($i === $categoryPosts->count() - 1 || $i === 3): ?>
                                </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <aside class="lg:col-span-1 space-y-6">
            <div class="lg:sticky lg:top-24 space-y-6">

                
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6" id="widget-popular">
                    <h3 class="font-display font-bold text-lg text-dark-blue mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Berita Populer
                    </h3>
                    <div class="space-y-4 popular-counter">
                        <?php $__empty_1 = true; $__currentLoopData = $popularPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(route('detail', $post->slug)); ?>" class="popular-item flex gap-3 group items-start">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-semibold text-slate-700 group-hover:text-primary-blue transition-colors line-clamp-2 leading-snug mb-1"><?php echo e($post->title); ?></h4>
                                    <div class="flex items-center gap-2 text-xs text-slate-400">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        <?php echo e(number_format($post->views)); ?>

                                    </div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-slate-400 text-sm">Belum ada berita populer</p>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6" id="widget-categories">
                    <h3 class="font-display font-bold text-lg text-dark-blue mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Kategori
                    </h3>
                    <div class="space-y-1.5">
                        <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(route('category', $cat->slug)); ?>" class="flex items-center justify-between px-4 py-2.5 text-sm text-slate-600 hover:bg-blue-50 hover:text-primary-blue rounded-xl transition-all duration-200 font-medium group" id="cat-link-<?php echo e($cat->slug); ?>">
                                <span><?php echo e($cat->name); ?></span>
                                <span class="bg-slate-100 group-hover:bg-primary-blue/10 text-slate-500 group-hover:text-primary-blue text-xs px-2 py-0.5 rounded-full font-semibold transition-colors">
                                    <?php echo e($cat->posts()->where('status', 'published')->count()); ?>

                                </span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-slate-400 text-sm">Belum ada kategori</p>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="bg-gradient-to-br from-primary-blue via-blue-600 to-dark-blue text-white rounded-2xl shadow-lg shadow-blue-500/20 p-6 relative overflow-hidden" id="widget-cta">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-8 translate-x-8"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-6 -translate-x-6"></div>
                    <div class="relative">
                        <svg class="w-10 h-10 text-blue-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        <h3 class="font-display font-bold text-lg mb-2">Jadilah Kontributor</h3>
                        <p class="text-sm text-blue-200 mb-5 leading-relaxed">Bagikan cerita dan pengalaman Anda tentang Limbangan kepada masyarakat luas.</p>
                        <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center gap-2 bg-white text-primary-blue px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-blue-50 transition-colors shadow-lg">
                            Daftar Sekarang
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>

            </div>
        </aside>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Data Wendi\PROJECT\limbanganid\resources\views/frontend/home.blade.php ENDPATH**/ ?>