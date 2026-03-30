<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Randevularim</h1>

    <?php if (empty($appointments)): ?>
        <div class="card text-center py-12">
            <p class="text-gray-500">Henuz randevunuz bulunmuyor.</p>
            <?php if (\App\Core\Auth::isStudent()): ?>
                <a href="/koclar" class="btn-primary mt-4 inline-block">Koc Bul</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($appointments as $apt): ?>
                <div class="card">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center font-bold">
                                <?= strtoupper(substr($apt['coach_name'] ?? $apt['student_name'] ?? 'R', 0, 1)) ?>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">
                                    <?= \App\Core\View::e($apt['coach_name'] ?? $apt['student_name'] ?? '') ?>
                                </p>
                                <p class="text-sm text-gray-500"><?= \App\Core\View::formatDate($apt['scheduled_at']) ?></p>
                                <p class="text-xs text-gray-400"><?= $apt['duration_minutes'] ?> dakika</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <?php
                            $statusColors = [
                                'beklemede' => 'warning',
                                'onaylandi' => 'success',
                                'tamamlandi' => 'info',
                                'iptal' => 'danger',
                            ];
                            $statusColor = $statusColors[$apt['status']] ?? 'info';
                            ?>
                            <span class="badge-<?= $statusColor ?>"><?= \App\Core\View::e(ucfirst($apt['status'])) ?></span>

                            <?php if ($apt['status'] === 'beklemede' && \App\Core\Auth::isCoach()): ?>
                                <form method="POST" action="/randevu/durum" class="inline">
                                    <?= \App\Core\View::csrf() ?>
                                    <input type="hidden" name="appointment_id" value="<?= $apt['id'] ?>">
                                    <input type="hidden" name="status" value="onaylandi">
                                    <button type="submit" class="btn-accent text-xs px-3 py-1">Onayla</button>
                                </form>
                            <?php endif; ?>

                            <?php if ($apt['status'] === 'onaylandi'): ?>
                                <a href="/randevu/video/<?= $apt['id'] ?>" class="btn-primary text-xs px-3 py-1">Video Gorusme</a>
                            <?php endif; ?>

                            <?php if (in_array($apt['status'], ['beklemede', 'onaylandi'])): ?>
                                <form method="POST" action="/randevu/durum" class="inline">
                                    <?= \App\Core\View::csrf() ?>
                                    <input type="hidden" name="appointment_id" value="<?= $apt['id'] ?>">
                                    <input type="hidden" name="status" value="iptal">
                                    <button type="submit" class="btn-danger text-xs px-3 py-1" onclick="return confirm('Randevuyu iptal etmek istediginize emin misiniz?')">Iptal</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($apt['notes'])): ?>
                        <p class="text-sm text-gray-500 mt-3 pt-3 border-t border-gray-100">
                            <strong>Not:</strong> <?= \App\Core\View::e($apt['notes']) ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
