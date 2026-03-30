<div class="max-w-4xl mx-auto">
    <a href="/koclar" class="text-sm text-gray-500 hover:text-gray-700 mb-4 inline-block">&larr; Koclara Don</a>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Coach Info -->
        <div class="lg:col-span-2">
            <div class="card">
                <div class="flex items-start space-x-4 mb-6">
                    <div class="w-20 h-20 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center font-bold text-2xl flex-shrink-0">
                        <?= strtoupper(substr($coach['name'] ?? 'K', 0, 1)) ?>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900"><?= \App\Core\View::e($coach['name'] ?? '') ?></h1>
                        <p class="text-gray-500"><?= \App\Core\View::e($coach['expertise'] ?? '') ?></p>
                        <div class="flex items-center space-x-4 mt-2">
                            <div class="flex items-center text-yellow-500">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="ml-1 font-medium"><?= number_format($coach['rating'] ?? 0, 1) ?></span>
                            </div>
                            <span class="text-gray-400"><?= $coach['total_sessions'] ?? 0 ?> seans</span>
                            <span class="text-lg font-bold text-primary-600"><?= number_format($coach['hourly_rate'] ?? 0) ?> TL/saat</span>
                        </div>
                    </div>
                </div>

                <div class="prose prose-sm max-w-none">
                    <h3 class="text-lg font-semibold text-gray-900">Hakkinda</h3>
                    <p class="text-gray-600"><?= nl2br(\App\Core\View::e($coach['bio'] ?? 'Henuz biyografi eklenmemis.')) ?></p>
                </div>
            </div>
        </div>

        <!-- Booking -->
        <div>
            <div class="card">
                <h3 class="font-semibold text-gray-900 mb-4">Randevu Al</h3>

                <?php if (\App\Core\Auth::isStudent()): ?>
                    <?php if (empty($available_slots)): ?>
                        <p class="text-sm text-gray-500">Su an musait zaman dilimi bulunmuyor.</p>
                    <?php else: ?>
                        <form method="POST" action="/randevu/olustur">
                            <?= \App\Core\View::csrf() ?>
                            <input type="hidden" name="coach_id" value="<?= $coach['id'] ?>">

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tarih ve Saat</label>
                                <select name="scheduled_at" class="input-field" required>
                                    <option value="">Secin...</option>
                                    <?php foreach ($available_slots as $date => $slots): ?>
                                        <optgroup label="<?= \App\Core\View::formatDate($date, 'd.m.Y (l)') ?>">
                                            <?php foreach ($slots as $slot): ?>
                                                <option value="<?= $slot['datetime'] ?>"><?= $slot['time'] ?></option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Not (opsiyonel)</label>
                                <textarea name="notes" class="input-field" rows="3" placeholder="Kocunuza iletmek istediginiz not..."></textarea>
                            </div>

                            <button type="submit" class="btn-primary w-full">Randevu Olustur</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-sm text-gray-500">Randevu almak icin ogrenci olarak giris yapmaniz gerekir.</p>
                <?php endif; ?>
            </div>

            <?php if (\App\Core\Auth::isStudent()): ?>
                <div class="card mt-4">
                    <a href="/mesajlar/<?= $coach['id'] ?>" class="btn-secondary w-full">Mesaj Gonder</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
