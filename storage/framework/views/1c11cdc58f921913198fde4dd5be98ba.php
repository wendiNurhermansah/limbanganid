<?php $__env->startSection('title', 'Masuk'); ?>

<?php $__env->startSection('content'); ?>
    <div class="text-center mb-8">
        <h1 class="text-2xl font-display font-bold text-dark-blue mb-2">Selamat Datang Kembali!</h1>
        <p class="text-slate-500 text-sm">Silakan masuk ke akun Anda untuk melanjutkan.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <span class="font-semibold block mb-1">Gagal Masuk</span>
                <ul class="list-disc list-inside space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
        <?php echo csrf_field(); ?>

        <div class="space-y-1.5">
            <label class="block text-sm font-semibold text-slate-700">Alamat Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                </div>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" 
                       class="input-modern pl-11 <?php echo e($errors->has('email') ? 'border-red-400 focus:ring-red-300' : ''); ?>" 
                       placeholder="nama@email.com" required autofocus>
            </div>
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                
                
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <input type="password" name="password" 
                       class="input-modern pl-11 <?php echo e($errors->has('password') ? 'border-red-400 focus:ring-red-300' : ''); ?>" 
                       placeholder="••••••••" required>
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="block text-sm font-semibold text-slate-700">Verifikasi Keamanan</label>
            <div class="flex gap-3">
                <div class="bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 flex items-center justify-center font-bold text-dark-blue flex-shrink-0 min-w-[80px]">
                    <?php echo e($num1 ?? 0); ?> + <?php echo e($num2 ?? 0); ?> = 
                </div>
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <input type="number" name="captcha" 
                           class="input-modern pl-11 w-full <?php echo e($errors->has('captcha') ? 'border-red-400 focus:ring-red-300' : ''); ?>" 
                           placeholder="Hasilnya?" required>
                </div>
            </div>
        </div>

        <div class="flex items-center pt-1">
            <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-primary-blue border-slate-300 rounded focus:ring-primary-blue/30 transition-colors">
            <label for="remember" class="ml-2 text-sm text-slate-600 font-medium cursor-pointer">Ingat saya</label>
        </div>

        <button type="submit" class="w-full btn-primary py-3 flex items-center justify-center gap-2 mt-2 shadow-blue-500/25 shadow-lg">
            Masuk ke Akun
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </button>
    </form>

    <div class="mt-8 text-center">
        <p class="text-sm text-slate-500">
            Belum punya akun? 
            <a href="<?php echo e(route('register')); ?>" class="text-primary-blue hover:text-blue-700 font-bold transition-colors">Daftar Sekarang</a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Data Wendi\PROJECT\limbanganid\resources\views/auth/login.blade.php ENDPATH**/ ?>