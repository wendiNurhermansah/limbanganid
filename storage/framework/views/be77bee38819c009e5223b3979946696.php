<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - Admin Limbangan.id</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-slate-50 font-sans text-slate-700 antialiased" x-data="{ sidebarOpen: false, deleteModalOpen: false, deleteFormToSubmit: null, deleteMessage: '' }">

    
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden transition-opacity" 
         @click="sidebarOpen = false" x-transition.opacity></div>

    
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-dark-blue to-slate-900 text-white transform transition-transform duration-300 lg:translate-x-0 flex flex-col h-screen overflow-y-auto border-r border-slate-700/50 shadow-2xl">
        
        
        <div class="flex items-center justify-center h-20 border-b border-white/10 flex-shrink-0">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-blue to-accent-blue rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <span class="text-white font-bold text-xl font-display">L</span>
                </div>
                <div class="leading-tight">
                    <span class="font-display font-bold text-xl tracking-wide text-white">Limbangan<span class="text-primary-blue">.id</span></span>
                    <span class="block text-[10px] text-blue-300 font-medium tracking-widest uppercase">Admin Panel</span>
                </div>
            </a>
        </div>

        
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-4">Menu Utama</p>
            
            <a href="<?php echo e(route('admin.dashboard')); ?>" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-primary-blue/20 text-blue-400 font-semibold shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white'); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dasbor
            </a>

            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-6">Manajemen Konten</p>
            
            <a href="<?php echo e(route('admin.posts.index')); ?>" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.posts.*') ? 'bg-primary-blue/20 text-blue-400 font-semibold shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white'); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                Berita
            </a>
            
            <a href="<?php echo e(route('admin.categories.index')); ?>" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.categories.*') ? 'bg-primary-blue/20 text-blue-400 font-semibold shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white'); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Kategori
            </a>
            
            <a href="<?php echo e(route('admin.comments.index')); ?>" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.comments.*') ? 'bg-primary-blue/20 text-blue-400 font-semibold shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white'); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                Komentar
            </a>

            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-6">Sistem</p>
            
            <a href="<?php echo e(route('admin.users.index')); ?>" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.users.*') ? 'bg-primary-blue/20 text-blue-400 font-semibold shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white'); ?>">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Pengguna
            </a>
            
            <a href="<?php echo e(route('home')); ?>" target="_blank"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 text-slate-300 hover:bg-white/5 hover:text-white mt-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                Lihat Portal Berita
            </a>
        </nav>

        
        <div class="p-4 border-t border-white/10 bg-black/10">
            <div class="flex items-center gap-3 px-3 py-2">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary-blue to-accent-blue flex items-center justify-center text-white font-bold flex-shrink-0 shadow-inner">
                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                    <p class="text-xs text-blue-300 truncate"><?php echo e(ucfirst(auth()->user()->role)); ?></p>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>" title="Keluar">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="p-2 text-slate-400 hover:text-red-400 hover:bg-red-400/10 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    
    <div class="flex-1 flex flex-col min-w-0 lg:pl-72 min-h-screen transition-all duration-300">
        
        
        <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-md border-b border-slate-200/60 shadow-sm">
            <div class="px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-500 hover:text-primary-blue focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                    </button>
                    <h1 class="text-xl font-bold text-dark-blue hidden sm:block"><?php echo $__env->yieldContent('title'); ?></h1>
                </div>

                
                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-slate-500 hidden sm:block"><?php echo e(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?></span>
                </div>
            </div>
        </header>

        
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">
                
                <?php if(session('success')): ?>
                    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl mb-6 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-medium flex-1"><?php echo e(session('success')); ?></span>
                        <button @click="show = false" class="text-emerald-500 hover:text-emerald-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl mb-6 shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-medium flex-1"><?php echo e(session('error')); ?></span>
                        <button @click="show = false" class="text-red-500 hover:text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                <?php endif; ?>

                
                <div class="sm:hidden mb-6">
                    <h1 class="text-2xl font-bold text-dark-blue"><?php echo $__env->yieldContent('title'); ?></h1>
                </div>

                
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
        
        
        <footer class="mt-auto py-4 px-6 text-center text-sm text-slate-400 bg-white/50 border-t border-slate-200">
            &copy; <?php echo e(date('Y')); ?> Limbangan.id Admin Panel. Dibangun dengan penuh semangat.
        </footer>
    </div>

    
    <div x-show="deleteModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="deleteModalOpen = false"></div>
        
        
        <div class="bg-white rounded-3xl max-w-md w-full p-6 relative z-10 shadow-2xl border border-slate-100 transform transition-all"
             x-show="deleteModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            
            
            <div class="flex flex-col items-center text-center">
                <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mb-4 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-dark-blue font-display">Konfirmasi Hapus</h3>
                <p class="text-slate-500 text-sm mt-2 leading-relaxed" x-text="deleteMessage"></p>
            </div>
            
            
            <div class="flex gap-3 mt-6">
                <button type="button" 
                        @click="deleteModalOpen = false" 
                        class="flex-1 inline-flex items-center justify-center font-semibold py-3 px-5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors text-sm">
                    Batal
                </button>
                <button type="button" 
                        @click="if(deleteFormToSubmit) deleteFormToSubmit.submit(); deleteModalOpen = false" 
                        class="flex-1 inline-flex items-center justify-center font-semibold py-3 px-5 rounded-xl bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 transition-all text-sm">
                    Hapus Data
                </button>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\Data Wendi\PROJECT\limbanganid\resources\views/layouts/admin.blade.php ENDPATH**/ ?>