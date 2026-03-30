<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="/ders-plani" class="text-sm text-gray-500 hover:text-gray-700 mb-2 inline-block">&larr; Tum Planlar</a>
            <h1 class="text-2xl font-bold text-gray-900"><?= \App\Core\View::e($plan['title']) ?></h1>
            <p class="text-sm text-gray-500 mt-1">
                <?= \App\Core\View::formatDate($plan['start_date'], 'd.m.Y') ?> - <?= \App\Core\View::formatDate($plan['end_date'], 'd.m.Y') ?>
                <?php if ($plan['ai_generated']): ?>
                    <span class="badge-info ml-2">AI ile olusturuldu</span>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <!-- Progress -->
    <?php
    $totalTasks = count($plan['tasks'] ?? []);
    $completedTasks = count(array_filter($plan['tasks'] ?? [], fn($t) => $t['is_completed']));
    $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
    ?>
    <div class="card mb-6">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-gray-700">Ilerleme</span>
            <span class="text-sm font-bold text-accent-600"><?= $progress ?>%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-3">
            <div class="bg-accent-500 h-3 rounded-full transition-all" style="width: <?= $progress ?>%"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2"><?= $completedTasks ?>/<?= $totalTasks ?> gorev tamamlandi</p>
    </div>

    <!-- Tasks -->
    <div class="card">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Gorevler</h2>

        <?php if (empty($plan['tasks'])): ?>
            <p class="text-gray-500 text-sm">Bu planda henuz gorev bulunmuyor.</p>
        <?php else: ?>
            <div class="space-y-2">
                <?php foreach ($plan['tasks'] as $task): ?>
                    <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group"
                         id="task-<?= $task['id'] ?>">
                        <button onclick="toggleTask(<?= $task['id'] ?>)"
                                class="flex-shrink-0 w-6 h-6 rounded-full border-2 flex items-center justify-center transition-colors
                                       <?= $task['is_completed'] ? 'bg-accent-500 border-accent-500' : 'border-gray-300 hover:border-accent-400' ?>">
                            <?php if ($task['is_completed']): ?>
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            <?php endif; ?>
                        </button>
                        <div class="flex-1">
                            <p class="text-sm font-medium <?= $task['is_completed'] ? 'text-gray-400 line-through' : 'text-gray-900' ?>">
                                <?= \App\Core\View::e($task['title']) ?>
                            </p>
                            <?php if (!empty($task['description'])): ?>
                                <p class="text-xs text-gray-500 mt-0.5"><?= \App\Core\View::e($task['description']) ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if ($task['due_date']): ?>
                            <span class="text-xs text-gray-400"><?= \App\Core\View::formatDate($task['due_date'], 'd.m') ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleTask(taskId) {
    fetch('/ders-plani/gorev-tamamla', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'task_id=' + taskId
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
