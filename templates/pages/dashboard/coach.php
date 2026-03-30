<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Hosgeldin, <?= \App\Core\View::e($user['name'] ?? '') ?>!</h1>

    <?php if ($coach_profile && !$coach_profile['is_approved']): ?>
        <div class="mb-6 bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
            Profiliniz henuz onaylanmamistir. Admin onayindan sonra ogrenciler sizi gorebilecek.
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="grid md:grid-cols-4 gap-4 mb-8">
        <div class="card">
            <p class="text-sm text-gray-500">Toplam Seans</p>
            <p class="text-2xl font-bold text-gray-900"><?= $coach_profile['total_sessions'] ?? 0 ?></p>
        </div>
        <div class="card">
            <p class="text-sm text-gray-500">Puan</p>
            <p class="text-2xl font-bold text-gray-900"><?= number_format($coach_profile['rating'] ?? 0, 1) ?>/5</p>
        </div>
        <div class="card">
            <p class="text-sm text-gray-500">Saat Ucreti</p>
            <p class="text-2xl font-bold text-gray-900"><?= number_format($coach_profile['hourly_rate'] ?? 0) ?> TL</p>
        </div>
        <div class="card">
            <p class="text-sm text-gray-500">Okunmamis Mesaj</p>
            <p class="text-2xl font-bold text-gray-900"><?= $unread_messages ?? 0 ?></p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid md:grid-cols-3 gap-4 mb-8">
        <a href="/musaitlik" class="card hover:shadow-md transition-shadow">
            <h3 class="font-semibold text-gray-900 mb-1">Musaitlik Ayarla</h3>
            <p class="text-sm text-gray-500">Haftalik musaitlik takviminizi duzenleyin</p>
        </a>
        <a href="/randevular" class="card hover:shadow-md transition-shadow">
            <h3 class="font-semibold text-gray-900 mb-1">Randevular</h3>
            <p class="text-sm text-gray-500">Randevu taleplerinizi yonetin</p>
        </a>
        <a href="/mesajlar" class="card hover:shadow-md transition-shadow">
            <h3 class="font-semibold text-gray-900 mb-1">Mesajlar</h3>
            <p class="text-sm text-gray-500">Ogrencilerinizle iletisim kurun</p>
        </a>
    </div>

    <!-- Upcoming Appointments -->
    <div class="card">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Yaklasan Randevular</h2>
        <?php if (empty($upcoming_appointments)): ?>
            <p class="text-gray-500 text-sm">Yaklasan randevunuz bulunmuyor.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($upcoming_appointments as $apt): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900"><?= \App\Core\View::e($apt['other_name'] ?? '') ?></p>
                            <p class="text-sm text-gray-500"><?= \App\Core\View::formatDate($apt['scheduled_at']) ?></p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="badge-<?= $apt['status'] === 'onaylandi' ? 'success' : 'warning' ?>">
                                <?= \App\Core\View::e(ucfirst($apt['status'])) ?>
                            </span>
                            <?php if ($apt['status'] === 'onaylandi'): ?>
                                <a href="/randevu/video/<?= $apt['id'] ?>" class="btn-primary text-xs px-3 py-1">Video</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
