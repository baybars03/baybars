<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Giris Yap</h1>
            <p class="text-gray-500 mt-2">Hesabiniza giris yapin</p>
        </div>

        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <?= \App\Core\View::e($error) ?>
            </div>
        <?php endif; ?>

        <?php $errors = \App\Core\View::errors(); ?>

        <form method="POST" action="/giris">
            <?= \App\Core\View::csrf() ?>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" class="input-field" placeholder="ornek@email.com" required>
                <?php if (isset($errors['email'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?= \App\Core\View::e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Sifre</label>
                <input type="password" id="password" name="password" class="input-field" placeholder="Sifrenizi girin" required>
                <?php if (isset($errors['password'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?= \App\Core\View::e($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-primary w-full">Giris Yap</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Hesabiniz yok mu? <a href="/kayit" class="text-primary-600 hover:text-primary-700 font-medium">Kayit Ol</a>
        </p>
    </div>
</div>
