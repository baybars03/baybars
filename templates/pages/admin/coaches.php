<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Koc Yonetimi</h1>

    <!-- Pending Coaches -->
    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Onay Bekleyen Koclar</h2>
        <?php if (empty($pending_coaches)): ?>
            <div class="card">
                <p class="text-gray-500 text-sm">Onay bekleyen koc bulunmuyor.</p>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($pending_coaches as $coach): ?>
                    <div class="card">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-semibold text-gray-900"><?= \App\Core\View::e($coach['name']) ?></h3>
                                <p class="text-sm text-gray-500"><?= \App\Core\View::e($coach['email']) ?></p>
                                <p class="text-sm text-gray-500 mt-1">Uzmanlik: <?= \App\Core\View::e($coach['expertise'] ?? 'Belirtilmemis') ?></p>
                                <p class="text-sm text-gray-500">Ucret: <?= number_format($coach['hourly_rate'] ?? 0) ?> TL/saat</p>
                            </div>
                            <div class="flex space-x-2">
                                <form method="POST" action="/admin/koc-onayla/<?= $coach['user_id'] ?>">
                                    <?= \App\Core\View::csrf() ?>
                                    <button type="submit" class="btn-accent text-sm">Onayla</button>
                                </form>
                                <form method="POST" action="/admin/koc-reddet/<?= $coach['user_id'] ?>">
                                    <?= \App\Core\View::csrf() ?>
                                    <button type="submit" class="btn-danger text-sm">Reddet</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Approved Coaches -->
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Onayli Koclar</h2>
    <?php if (empty($approved_coaches)): ?>
        <div class="card">
            <p class="text-gray-500 text-sm">Onayli koc bulunmuyor.</p>
        </div>
    <?php else: ?>
        <div class="card overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Ad</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Uzmanlik</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Ucret</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Puan</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Seans</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($approved_coaches as $coach): ?>
                        <tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium"><?= \App\Core\View::e($coach['name'] ?? '') ?></td>
                            <td class="py-3 px-4"><?= \App\Core\View::e($coach['expertise'] ?? '') ?></td>
                            <td class="py-3 px-4"><?= number_format($coach['hourly_rate'] ?? 0) ?> TL</td>
                            <td class="py-3 px-4"><?= number_format($coach['rating'] ?? 0, 1) ?></td>
                            <td class="py-3 px-4"><?= $coach['total_sessions'] ?? 0 ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
