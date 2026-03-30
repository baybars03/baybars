<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Ders Planlarim</h1>
        <div class="flex space-x-3">
            <button onclick="generateAIPlan()" class="btn-accent text-sm">AI ile Olustur</button>
            <a href="/ders-plani/olustur" class="btn-primary text-sm">Manuel Olustur</a>
        </div>
    </div>

    <?php if (empty($plans)): ?>
        <div class="card text-center py-12">
            <div class="w-16 h-16 bg-accent-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Henuz ders planiniz yok</h3>
            <p class="text-gray-500 mb-4">AI ile otomatik veya manuel bir ders plani olusturun.</p>
        </div>
    <?php else: ?>
        <div class="grid md:grid-cols-2 gap-4">
            <?php foreach ($plans as $plan): ?>
                <a href="/ders-plani/<?= $plan['id'] ?>" class="card hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="font-semibold text-gray-900"><?= \App\Core\View::e($plan['title']) ?></h3>
                        <?php if ($plan['ai_generated']): ?>
                            <span class="badge-info">AI</span>
                        <?php endif; ?>
                    </div>

                    <p class="text-sm text-gray-500 mb-3">
                        <?= \App\Core\View::formatDate($plan['start_date'], 'd.m.Y') ?> - <?= \App\Core\View::formatDate($plan['end_date'], 'd.m.Y') ?>
                    </p>

                    <?php if ($plan['total_tasks'] > 0): ?>
                        <div>
                            <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                                <span><?= $plan['completed_tasks'] ?>/<?= $plan['total_tasks'] ?> gorev tamamlandi</span>
                                <span><?= round(($plan['completed_tasks'] / $plan['total_tasks']) * 100) ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-accent-500 h-2 rounded-full transition-all" style="width: <?= round(($plan['completed_tasks'] / $plan['total_tasks']) * 100) ?>%"></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-xs text-gray-400">Gorev eklenmemis</p>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function generateAIPlan() {
    if (!confirm('AI ile otomatik ders plani olusturulsun mu?')) return;

    fetch('/ders-plani/ai-olustur', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: '_csrf_token=' + encodeURIComponent(document.querySelector('meta[name="csrf-token"]')?.content || '')
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.redirect;
        } else {
            alert(data.error || 'Bir hata olustu.');
        }
    })
    .catch(() => alert('Baglanti hatasi.'));
}
</script>
