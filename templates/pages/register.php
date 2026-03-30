<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Kayit Ol</h1>
            <p class="text-gray-500 mt-2">Ucretsiz hesap olusturun</p>
        </div>

        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <?= \App\Core\View::e($error) ?>
            </div>
        <?php endif; ?>

        <?php $errors = \App\Core\View::errors(); ?>

        <form method="POST" action="/kayit">
            <?= \App\Core\View::csrf() ?>

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Ad Soyad</label>
                <input type="text" id="name" name="name" class="input-field" value="<?= \App\Core\View::old('name') ?>" required>
                <?php if (isset($errors['name'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?= \App\Core\View::e($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" class="input-field" value="<?= \App\Core\View::old('email') ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?= \App\Core\View::e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center justify-center p-3 border-2 rounded-lg cursor-pointer transition-colors peer-checked:border-primary-500 hover:border-primary-300">
                        <input type="radio" name="role" value="ogrenci" class="peer sr-only" <?= \App\Core\View::old('role') === 'ogrenci' || \App\Core\View::old('role') === '' ? 'checked' : '' ?>>
                        <div class="text-center peer-checked:text-primary-600">
                            <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="text-sm font-medium">Ogrenci</span>
                        </div>
                    </label>
                    <label class="flex items-center justify-center p-3 border-2 rounded-lg cursor-pointer transition-colors hover:border-primary-300">
                        <input type="radio" name="role" value="koc" class="peer sr-only" <?= \App\Core\View::old('role') === 'koc' ? 'checked' : '' ?>>
                        <div class="text-center peer-checked:text-primary-600">
                            <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="text-sm font-medium">Koc</span>
                        </div>
                    </label>
                </div>
                <?php if (isset($errors['role'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?= \App\Core\View::e($errors['role']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Sifre</label>
                <input type="password" id="password" name="password" class="input-field" placeholder="En az 6 karakter" required>
                <?php if (isset($errors['password'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?= \App\Core\View::e($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label for="password_confirm" class="block text-sm font-medium text-gray-700 mb-1">Sifre Tekrar</label>
                <input type="password" id="password_confirm" name="password_confirm" class="input-field" required>
            </div>

            <button type="submit" class="btn-primary w-full">Kayit Ol</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Zaten hesabiniz var mi? <a href="/giris" class="text-primary-600 hover:text-primary-700 font-medium">Giris Yap</a>
        </p>
    </div>
</div>
