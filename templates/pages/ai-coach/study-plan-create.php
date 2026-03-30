<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Yeni Ders Plani</h1>

    <div class="card">
        <form method="POST" action="/ders-plani/olustur">
            <?= \App\Core\View::csrf() ?>

            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Plan Basligi</label>
                <input type="text" id="title" name="title" class="input-field" placeholder="Orn: Haftalik Matematik Plani" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Baslangic</label>
                    <input type="date" id="start_date" name="start_date" class="input-field" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Bitis</label>
                    <input type="date" id="end_date" name="end_date" class="input-field" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Gorevler</label>
                <div id="tasks-container" class="space-y-3">
                    <div class="task-row flex items-start space-x-2">
                        <input type="text" name="tasks[0][title]" class="input-field flex-1" placeholder="Gorev basligi">
                        <input type="date" name="tasks[0][due_date]" class="input-field w-40">
                        <button type="button" onclick="this.closest('.task-row').remove()" class="text-red-500 hover:text-red-700 mt-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <button type="button" onclick="addTask()" class="mt-3 text-sm text-primary-600 hover:text-primary-700 font-medium">
                    + Gorev Ekle
                </button>
            </div>

            <button type="submit" class="btn-primary w-full">Plan Olustur</button>
        </form>
    </div>
</div>

<script>
let taskIndex = 1;
function addTask() {
    const container = document.getElementById('tasks-container');
    const row = document.createElement('div');
    row.className = 'task-row flex items-start space-x-2';
    row.innerHTML = `
        <input type="text" name="tasks[${taskIndex}][title]" class="input-field flex-1" placeholder="Gorev basligi">
        <input type="date" name="tasks[${taskIndex}][due_date]" class="input-field w-40">
        <button type="button" onclick="this.closest('.task-row').remove()" class="text-red-500 hover:text-red-700 mt-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </button>
    `;
    container.appendChild(row);
    taskIndex++;
}
</script>
