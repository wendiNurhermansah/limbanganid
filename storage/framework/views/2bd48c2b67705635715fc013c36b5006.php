

<?php $__env->startSection('title', 'Kategori - ' . $category->name); ?>

<?php $__env->startSection('content'); ?>
    <!-- Breadcrumb -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-3 text-sm text-gray-text">
            <a href="<?php echo e(route('home')); ?>" class="text-primary-blue hover:text-dark-blue">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-primary-blue font-bold"><?php echo e($category->name); ?></span>
        </div>
    </div>

    <!-- Category Header -->
    <div class="bg-gradient-to-r from-primary-blue to-dark-blue text-white py-12 mb-8">
        <div class="container mx-auto px-4">
            <div class="mb-4">
                <span class="text-3xl">📰</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-3"><?php echo e($category->name); ?></h1>
            <?php if($category->description): ?>
                <p class="text-lg opacity-90"><?php echo e($category->description); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="md:col-span-2">
                <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="card-article mb-6 overflow-hidden bg-white rounded-lg shadow hover:shadow-xl transition">
                        <div class="flex gap-4 h-40">
                            <?php if($post->thumbnail): ?>
                                <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-40 h-40 object-cover">
                            <?php else: ?>
                                <div class="w-40 h-40 bg-gradient-to-br from-light-blue to-primary-blue flex items-center justify-center">
                                    <span class="text-4xl">📰</span>
                                </div>
                            <?php endif; ?>
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="inline-block bg-primary-blue text-white px-2 py-1 rounded text-xs font-bold mb-2">
                                        <?php echo e($category->name); ?>

                                    </span>
                                    <h3 class="text-lg font-bold mb-2 line-clamp-2 text-dark-blue hover:text-primary-blue"><?php echo e($post->title); ?></h3>
                                    <p class="text-gray-text text-sm mb-3 line-clamp-2"><?php echo e(substr($post->content, 0, 100)); ?>...</p>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="flex gap-3 text-xs text-gray-text">
                                        <span>📅 <?php echo e($post->created_at->format('d M Y')); ?></span>
                                        <span>👁️ <?php echo e($post->views); ?></span>
                                    </div>
                                    <a href="<?php echo e(route('detail', $post->slug)); ?>" class="text-primary-blue hover:text-dark-blue font-bold text-sm hover:underline">
                                        Baca →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="bg-light-blue rounded-lg p-12 text-center">
                        <div class="text-6xl mb-4">📭</div>
                        <p class="text-gray-text text-lg font-bold mb-2">Belum ada berita di kategori ini</p>
                        <p class="text-gray-text mb-6">Kembali ke halaman utama untuk melihat berita terbaru</p>
                        <a href="<?php echo e(route('home')); ?>" class="inline-block bg-primary-blue text-white px-6 py-2 rounded font-bold hover:bg-dark-blue transition">
                            Kembali ke Beranda
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Pagination -->
                <div class="mt-8 flex justify-center">
                    <?php echo e($posts->links()); ?>

                </div>
            </div>

            <!-- Sidebar -->
            <aside class="space-y-6">
                <!-- Categories Widget -->
                <section class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-bold text-dark-blue mb-6 pb-3 border-b-2 border-primary-blue">📂 Kategori Lainnya</h3>
                    <div class="space-y-2">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('category', $cat->slug)); ?>" 
                               class="block px-4 py-3 rounded font-bold transition <?php echo e($cat->id == $category->id ? 'bg-primary-blue text-white' : 'bg-light-blue text-dark-blue hover:bg-primary-blue hover:text-white'); ?>">
                                <?php echo e($cat->name); ?>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>

                <!-- Category Stats -->
                <section class="bg-gradient-to-br from-primary-blue to-dark-blue text-white rounded-lg shadow-lg p-6">
                    <h3 class="font-bold text-lg mb-4">📊 Statistik</h3>
                    <div class="space-y-3">
                        <div class="bg-white bg-opacity-10 p-3 rounded">
                            <div class="text-3xl font-bold"><?php echo e($posts->total()); ?></div>
                            <div class="text-sm opacity-90">Total Artikel</div>
                        </div>
                        <div class="bg-white bg-opacity-10 p-3 rounded">
                            <div class="text-3xl font-bold"><?php echo e(count($categories)); ?></div>
                            <div class="text-sm opacity-90">Total Kategori</div>
                        </div>
                    </div>
                </section>

                <!-- Featured CTA -->
                <section class="bg-light-blue rounded-lg p-6 border-l-4 border-primary-blue">
                    <h3 class="font-bold text-primary-blue mb-3 text-lg">✍️ Jadilah Penulis</h3>
                    <p class="text-sm text-gray-text mb-4">Bagikan cerita dan pengalaman Anda kepada masyarakat Limbangan.</p>
                    <a href="<?php echo e(route('register')); ?>" class="block text-center bg-primary-blue text-white px-4 py-2 rounded font-bold hover:bg-dark-blue transition">
                        Daftar Sekarang
                    </a>
                </section>
            </aside>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Data Wendi\PROJECT\limbanganid\resources\views/frontend/category.blade.php ENDPATH**/ ?>