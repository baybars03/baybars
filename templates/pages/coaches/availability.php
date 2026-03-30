<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Musaitlik Takvimi</h1>

    <?php
    $days = [1 => 'Pazartesi', 2 => 'Sali', 3 => 'Carsamba', 4 => 'Persembe', 5 => 'Cuma', 6 => 'Cumartesi', 7 => 'Pazar'];
    $existingSlots = [];
    foreach ($availability as $slot) {
        $existingSlots[$slot['day_of_week']][] = $slot;
    }
    ?>

    <div class="card">
        <form method="POST" action="/musaitlik">
            <?= \App\Core\View::csrf() ?>

            <div id="slots-container" class="space-y-4">
                <?php $slotIndex = 0; ?>
                <?php foreach ($days as $dayNum => $dayName): ?>
                    <div class="border-b border-gray-100 pb-4 last:border-0">
                        <h3 class="font-medium text-gray-900 mb-2"><?= $dayName ?></h3>
                        <div class="space-y-2" id="day-<?= $dayNum ?>-slots">
                            <?php if (isset($existingSlots[$dayNum])): ?>
                                <?php foreach ($existingSlots[$dayNum] as $slot): ?>
                                    <div class="flex items-center space-x-2 slot-row">
                                        <input type="hidden" name="slots[<?= $slotIndex ?>][day_of_week]" value="<?= $dayNum ?>">
                                        <input type="time" name="slots[<?= $slotIndex ?>][start_time]" class="input-field w-36" value="<?= $slot['start_time'] ?>">
                                        <span class="text-gray-400">-</span>
                                        <input type="time" name="slots[<?= $slotIndex ?>][end_time]" class="input-field w-36" value="<?= $slot['end_time'] ?>">
                                        <button type="button" onclick="this.closest('.slot-row').remove()" class="text-red-500 hover:text-red-700">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <?php $slotIndex++; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <button type="button" onclick="addSlot(<?= $dayNum ?>)" class="mt-2 text-sm text-primary-600 hover:text-primary-700">+ Saat Ekle</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn-primary w-full mt-6">Kaydet</button>
        </form>
    </div>
</div>

<script>
let globalSlotIndex = <?= $slotIndex ?>;
function addSlot(dayNum) {
    const container = document.getElementById('day-' + dayNum + '-slots');
    const row = document.createElement('div');
    row.className = 'flex items-center space-x-2 slot-row';
    row.innerHTML = `
        <input type="hidden" name="slots[${globalSlotIndex}][day_of_week]" value="${dayNum}">
        <input type="time" name="slots[${globalSlotIndex}][start_time]" class="input-field w-36" value="09:00">
        <span class="text-gray-400">-</span>
        <input type="time" name="slots[${globalSlotIndex}][end_time]" class="input-field w-36" value="17:00">
        <button type="button" onclick="this.closest('.slot-row').remove()" class="text-red-500 hover:text-red-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    `;
    container.appendChild(row);
    globalSlotIndex++;
}
</script>
