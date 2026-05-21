<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - Limbangan.id</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-600 relative overflow-x-hidden min-h-screen flex flex-col">
    
    
    <div class="fixed inset-0 bg-pattern opacity-30 z-0 pointer-events-none"></div>
    <div class="fixed -top-40 -right-40 w-96 h-96 bg-primary-blue/20 rounded-full blur-3xl z-0 pointer-events-none"></div>
    <div class="fixed -bottom-40 -left-40 w-96 h-96 bg-accent-blue/20 rounded-full blur-3xl z-0 pointer-events-none"></div>
    
    <div class="flex-grow flex items-center justify-center p-4 sm:p-6 lg:p-8 relative z-10">
        <div class="w-full max-w-[28rem] animate-fade-in my-8">
        
        <div class="text-center mb-8">
            <a href="<?php echo e(route('home')); ?>" class="inline-flex flex-col items-center gap-2 group">
                <div class="w-14 h-14 bg-gradient-to-br from-primary-blue to-accent-blue rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:shadow-blue-500/50 group-hover:-translate-y-1 transition-all duration-300">
                    <span class="text-white font-bold text-3xl font-display">L</span>
                </div>
                <div class="mt-2">
                    <span class="font-display font-bold text-3xl text-dark-blue">Limbangan</span><span class="font-display font-bold text-3xl text-primary-blue">.id</span>
                </div>
                <p class="text-slate-500 text-sm mt-1">Portal Berita Terpercaya</p>
            </a>
        </div>

        
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/50 p-8 md:p-10">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
        
        
        <div class="text-center mt-8">
            <p class="text-slate-400 text-xs">&copy; <?php echo e(date('Y')); ?> Limbangan.id. Hak cipta dilindungi.</p>
        </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\Data Wendi\PROJECT\limbanganid\resources\views/layouts/auth.blade.php ENDPATH**/ ?>