<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Hosgeldin, <?= \App\Core\View::e($user['name'] ?? '') ?>!</h1>

    <!-- Quick Actions -->
    <div class="grid md:grid-cols-3 gap-4 mb-8">
        <a href="/ai-koc" class="card hover:shadow-md transition-shadow group">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center group-hover:bg-primary-200 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">AI Koc ile Sohbet</h3>
                    <p class="text-sm text-gray-500">Yapay zeka destekli kocluk</p>
                </div>
            </div>
        </a>

        <a href="/ders-plani" class="card hover:shadow-md transition-shadow group">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-accent-100 text-accent-600 rounded-xl flex items-center justify-center group-hover:bg-accent-200 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Ders Planim</h3>
                    <p class="text-sm text-gray-500">Calisma programini goruntule</p>
                </div>
            </div>
        </a>

        <a href="/koclar" class="card hover:shadow-md transition-shadow group">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Koc Bul</h3>
                    <p class="text-sm text-gray-500">Uzman koclarla calis</p>
                </div>
            </div>
        </a>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Upcoming Appointments -->
        <div class="card">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Yaklasan Randevular</h2>
            <?php if (empty($upcoming_appointments)): ?>
                <p class="text-gray-500 text-sm">Henuz randevunuz bulunmuyor.</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($upcoming_appointments as $apt): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900"><?= \App\Core\View::e($apt['other_name'] ?? '') ?></p>
                                <p class="text-sm text-gray-500"><?= \App\Core\View::formatDate($apt['scheduled_at']) ?></p>
                            </div>
                            <span class="badge-<?= $apt['status'] === 'onaylandi' ? 'success' : 'warning' ?>">
                                <?= \App\Core\View::e(ucfirst($apt['status'])) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Study Plans -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Ders Planlarim</h2>
                <a href="/ders-plani" class="text-sm text-primary-600 hover:text-primary-700">Tumu</a>
            </div>
            <?php if (empty($study_plans)): ?>
                <p class="text-gray-500 text-sm">Henuz ders planiniz yok. AI ile olusturun!</p>
                <a href="/ders-plani/olustur" class="btn-primary mt-3 text-sm">Plan Olustur</a>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach (array_slice($study_plans, 0, 3) as $plan): ?>
                        <a href="/ders-plani/<?= $plan['id'] ?>" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="flex items-center justify-between">
                                <p class="font-medium text-gray-900"><?= \App\Core\View::e($plan['title']) ?></p>
                                <?php if ($plan['ai_generated']): ?>
                                    <span class="badge-info">AI</span>
                                <?php endif; ?>
                            </div>
                            <?php if ($plan['total_tasks'] > 0): ?>
                                <div class="mt-2">
                                    <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                                        <span><?= $plan['completed_tasks'] ?>/<?= $plan['total_tasks'] ?> gorev</span>
                                        <span><?= round(($plan['completed_tasks'] / $plan['total_tasks']) * 100) ?>%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                                        <div class="bg-accent-500 h-1.5 rounded-full" style="width: <?= round(($plan['completed_tasks'] / $plan['total_tasks']) * 100) ?>%"></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
