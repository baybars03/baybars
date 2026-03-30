<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Koc Bul</h1>

    <!-- Filters -->
    <div class="card mb-6">
        <form method="GET" action="/koclar" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Uzmanlik</label>
                <input type="text" name="expertise" class="input-field" placeholder="Orn: Matematik, Fizik" value="<?= \App\Core\View::e($filters['expertise'] ?? '') ?>">
            </div>
            <div class="w-32">
                <label class="block text-sm font-medium text-gray-700 mb-1">Min Fiyat</label>
                <input type="number" name="min_price" class="input-field" placeholder="0" value="<?= \App\Core\View::e($filters['min_price'] ?? '') ?>">
            </div>
            <div class="w-32">
                <label class="block text-sm font-medium text-gray-700 mb-1">Max Fiyat</label>
                <input type="number" name="max_price" class="input-field" placeholder="1000" value="<?= \App\Core\View::e($filters['max_price'] ?? '') ?>">
            </div>
            <div class="w-40">
                <label class="block text-sm font-medium text-gray-700 mb-1">Siralama</label>
                <select name="sort" class="input-field">
                    <option value="rating" <?= ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>Puan</option>
                    <option value="price_low" <?= ($filters['sort'] ?? '') === 'price_low' ? 'selected' : '' ?>>Fiyat (Dusuk)</option>
                    <option value="price_high" <?= ($filters['sort'] ?? '') === 'price_high' ? 'selected' : '' ?>>Fiyat (Yuksek)</option>
                    <option value="sessions" <?= ($filters['sort'] ?? '') === 'sessions' ? 'selected' : '' ?>>Deneyim</option>
                </select>
            </div>
            <button type="submit" class="btn-primary">Filtrele</button>
        </form>
    </div>

    <?php if (empty($coaches)): ?>
        <div class="card text-center py-12">
            <p class="text-gray-500">Arama kriterlerinize uygun koc bulunamadi.</p>
        </div>
    <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($coaches as $coach): ?>
                <a href="/koclar/<?= $coach['id'] ?>" class="card hover:shadow-md transition-shadow">
                    <div class="flex items-start space-x-4">
                        <div class="w-14 h-14 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center font-bold text-lg flex-shrink-0">
                            <?= strtoupper(substr($coach['name'] ?? 'K', 0, 1)) ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900"><?= \App\Core\View::e($coach['name'] ?? '') ?></h3>
                            <p class="text-sm text-gray-500 truncate"><?= \App\Core\View::e($coach['expertise'] ?? '') ?></p>

                            <div class="flex items-center space-x-3 mt-2">
                                <div class="flex items-center text-yellow-500">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-700 ml-1"><?= number_format($coach['rating'] ?? 0, 1) ?></span>
                                </div>
                                <span class="text-sm text-gray-400"><?= $coach['total_sessions'] ?? 0 ?> seans</span>
                            </div>

                            <p class="text-lg font-bold text-primary-600 mt-2"><?= number_format($coach['hourly_rate'] ?? 0) ?> TL/saat</p>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
