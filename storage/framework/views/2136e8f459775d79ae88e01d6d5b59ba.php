<?php $__env->startSection('title', $post->title); ?>
<?php $__env->startSection('description', Str::limit(strip_tags($post->content), 155)); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="border-b border-slate-100 bg-white">
        <div class="container mx-auto px-4 py-3.5">
            <nav class="breadcrumb" id="breadcrumb">
                <a href="<?php echo e(route('home')); ?>">Beranda</a>
                <span class="separator">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
                <a href="<?php echo e(route('category', $post->category->slug)); ?>"><?php echo e($post->category->name); ?></a>
                <span class="separator">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
                <span class="text-slate-400 truncate max-w-[200px]"><?php echo e(Str::limit($post->title, 40)); ?></span>
            </nav>
        </div>
    </div>

    
    <div class="bg-gradient-to-br from-slate-50 via-light-blue to-white py-10 md:py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl">
                <div class="mb-4">
                    <a href="<?php echo e(route('category', $post->category->slug)); ?>" class="badge-primary hover:bg-primary-blue hover:text-white transition-colors" id="article-category-badge">
                        <?php echo e($post->category->name); ?>

                    </a>
                </div>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-display font-bold text-dark-blue mb-6 leading-tight" id="article-title">
                    <?php echo e($post->title); ?>

                </h1>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-slate-500">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-primary-blue to-accent-blue rounded-full flex items-center justify-center">
                            <span class="text-white text-xs font-bold"><?php echo e(strtoupper(substr($post->user->name, 0, 1))); ?></span>
                        </div>
                        <span class="font-semibold text-slate-700"><?php echo e($post->user->name); ?></span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <?php echo e($post->created_at->locale('id')->isoFormat('D MMMM Y')); ?>

                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <?php echo e(number_format($post->views)); ?> dibaca
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php echo e(ceil(str_word_count(strip_tags($post->content)) / 200)); ?> menit baca
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="container mx-auto px-4 py-10 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">

            
            <article class="lg:col-span-2" id="article-content">
                <?php if($post->thumbnail): ?>
                    <div class="rounded-2xl overflow-hidden shadow-xl mb-10">
                        <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-auto">
                    </div>
                <?php endif; ?>

                <div class="article-content">
                    <?php echo $post->content; ?>

                </div>

                
                <div class="mt-12 pt-8 border-t border-slate-200" id="share-section">
                    <h3 class="font-display font-bold text-lg text-dark-blue mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                        Bagikan Berita Ini
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(route('detail', $post->slug))); ?>"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1877F2] text-white rounded-xl text-sm font-semibold hover:opacity-90 hover:-translate-y-0.5 transition-all duration-200" id="share-facebook">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(route('detail', $post->slug))); ?>&text=<?php echo e(urlencode($post->title)); ?>"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-dark-blue text-white rounded-xl text-sm font-semibold hover:opacity-90 hover:-translate-y-0.5 transition-all duration-200" id="share-twitter">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            Twitter
                        </a>
                        <a href="https://wa.me/?text=<?php echo e(urlencode($post->title . ' - ' . route('detail', $post->slug))); ?>"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#25D366] text-white rounded-xl text-sm font-semibold hover:opacity-90 hover:-translate-y-0.5 transition-all duration-200" id="share-whatsapp">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            WhatsApp
                        </a>
                        <button onclick="navigator.clipboard.writeText(window.location.href).then(() => { this.innerHTML = '<svg class=\'w-4 h-4\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M5 13l4 4L19 7\'></path></svg> Tersalin!'; setTimeout(() => { this.innerHTML = '<svg class=\'w-4 h-4\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1\'></path></svg> Salin Link'; }, 2000) })"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-200 hover:-translate-y-0.5 transition-all duration-200" id="share-copy">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                            Salin Link
                        </button>
                    </div>
                </div>

                
                <section class="mt-12" id="comments-section">
                    <h2 class="font-display font-bold text-2xl text-dark-blue mb-8 flex items-center gap-3">
                        <svg class="w-6 h-6 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Komentar
                        <span class="text-sm font-normal text-slate-400">(<?php echo e($approvedComments->count()); ?>)</span>
                    </h2>

                    
                    <?php if(session('success')): ?>
                        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl mb-6" role="alert">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-medium"><?php echo e(session('success')); ?></span>
                        </div>
                    <?php endif; ?>

                    
                    <div class="bg-slate-50 rounded-2xl p-6 md:p-8 mb-8 border border-slate-100" id="comment-form">
                        <h3 class="font-bold text-slate-700 mb-5 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Tulis Komentar
                        </h3>
                        <form method="POST" action="<?php echo e(route('comment.store')); ?>">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="post_id" value="<?php echo e($post->id); ?>">

                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-600 mb-2">Nama Anda</label>
                                <input type="text" name="name" placeholder="Masukkan nama lengkap"
                                       class="input-modern <?php echo e($errors->has('name') ? 'border-red-400 focus:ring-red-300' : ''); ?>"
                                       value="<?php echo e(old('name')); ?>" required id="comment-name">
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-red-500 text-xs mt-1 block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-5">
                                <label class="block text-sm font-semibold text-slate-600 mb-2">Komentar</label>
                                <textarea name="comment" placeholder="Bagikan pendapat atau pertanyaan Anda..." rows="4"
                                          class="input-modern <?php echo e($errors->has('comment') ? 'border-red-400 focus:ring-red-300' : ''); ?>" required id="comment-body"><?php echo e(old('comment')); ?></textarea>
                                <?php $__errorArgs = ['comment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-red-500 text-xs mt-1 block"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <?php $__errorArgs = ['post_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-red-500 text-xs block mb-4"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <button type="submit" class="btn-primary" id="btn-submit-comment">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                    Kirim Komentar
                                </span>
                            </button>
                        </form>
                    </div>

                    
                    <div class="space-y-4">
                        <?php $__empty_1 = true; $__currentLoopData = $approvedComments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="bg-white rounded-2xl p-5 md:p-6 border border-slate-100 hover:shadow-md transition-shadow duration-200">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-primary-blue to-accent-blue rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-white text-sm font-bold"><?php echo e(strtoupper(substr($comment->name, 0, 1))); ?></span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-4 mb-2">
                                            <h4 class="font-bold text-slate-800"><?php echo e($comment->name); ?></h4>
                                            <span class="text-xs text-slate-400 flex-shrink-0"><?php echo e($comment->created_at->diffForHumans()); ?></span>
                                        </div>
                                        <p class="text-slate-600 leading-relaxed text-sm"><?php echo e($comment->comment); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-center py-12 bg-slate-50 rounded-2xl border border-slate-100">
                                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                <p class="text-slate-500 font-medium mb-1">Belum ada komentar</p>
                                <p class="text-slate-400 text-sm">Jadilah yang pertama berkomentar!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </article>

            
            <aside class="lg:col-span-1 space-y-6">
                <div class="lg:sticky lg:top-24 space-y-6">

                    
                    <?php if($relatedPosts->count() > 0): ?>
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6" id="widget-related">
                        <h3 class="font-display font-bold text-lg text-dark-blue mb-5 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            Berita Terkait
                        </h3>
                        <div class="space-y-4">
                            <?php $__currentLoopData = $relatedPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('detail', $related->slug)); ?>" class="block group p-3 -mx-3 rounded-xl hover:bg-blue-50/50 transition-colors duration-200">
                                    <h4 class="font-semibold text-sm text-slate-700 group-hover:text-primary-blue transition-colors line-clamp-2 mb-1.5 leading-snug"><?php echo e($related->title); ?></h4>
                                    <div class="flex items-center gap-3 text-xs text-slate-400">
                                        <span><?php echo e($related->created_at->format('d M Y')); ?></span>
                                        <span>•</span>
                                        <span><?php echo e(number_format($related->views)); ?> views</span>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    
                    <div class="bg-gradient-to-br from-primary-blue via-blue-600 to-dark-blue text-white rounded-2xl shadow-lg shadow-blue-500/20 p-6 relative overflow-hidden" id="widget-category-detail">
                        <div class="absolute top-0 right-0 w-28 h-28 bg-white/10 rounded-full -translate-y-6 translate-x-6"></div>
                        <div class="relative">
                            <h3 class="font-display font-bold text-lg mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                <?php echo e($post->category->name); ?>

                            </h3>
                            <?php if($post->category->description): ?>
                                <p class="text-sm text-blue-200 mb-5 leading-relaxed"><?php echo e($post->category->description); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo e(route('category', $post->category->slug)); ?>" class="inline-flex items-center gap-2 bg-white text-primary-blue px-4 py-2 rounded-xl font-bold text-sm hover:bg-blue-50 transition-colors">
                                Lihat Semua Berita
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>

                    
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6" id="widget-newsletter">
                        <h3 class="font-display font-bold text-lg text-dark-blue mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Berlangganan
                        </h3>
                        <p class="text-sm text-slate-500 mb-4">Dapatkan berita terbaru langsung ke email Anda.</p>
                        <form class="space-y-3" x-data="{ subscribed: false }" @submit.prevent="subscribed = true">
                            <input type="email" placeholder="Alamat email Anda" class="input-modern text-sm" required id="newsletter-email">
                            <button type="submit" class="btn-primary w-full text-sm" id="btn-subscribe" x-show="!subscribed">
                                Berlangganan
                            </button>
                            <div x-show="subscribed" x-cloak class="text-center py-2 text-emerald-600 font-semibold text-sm flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Terima kasih!
                            </div>
                        </form>
                    </div>

                </div>
            </aside>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Data Wendi\PROJECT\limbanganid\resources\views/frontend/detail.blade.php ENDPATH**/ ?>