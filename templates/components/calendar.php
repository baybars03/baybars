<?php
// Simple calendar component for appointment display
// Usage: \App\Core\View::partial('components/calendar', ['events' => $appointments]);
$events = $events ?? [];
$currentMonth = date('Y-m');
$daysInMonth = (int) date('t');
$firstDay = (int) date('N', strtotime(date('Y-m-01')));
?>
<div class="bg-white rounded-xl border border-gray-100 p-4">
    <h3 class="text-lg font-semibold text-gray-900 mb-4 text-center"><?= date('F Y') ?></h3>

    <div class="grid grid-cols-7 gap-1 text-center text-xs font-medium text-gray-500 mb-2">
        <div>Pzt</div><div>Sal</div><div>Car</div><div>Per</div><div>Cum</div><div>Cmt</div><div>Paz</div>
    </div>

    <div class="grid grid-cols-7 gap-1">
        <?php for ($i = 1; $i < $firstDay; $i++): ?>
            <div></div>
        <?php endfor; ?>

        <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
            <?php
            $date = date('Y-m-') . str_pad($day, 2, '0', STR_PAD_LEFT);
            $isToday = $date === date('Y-m-d');
            $hasEvent = false;
            foreach ($events as $event) {
                if (isset($event['scheduled_at']) && date('Y-m-d', strtotime($event['scheduled_at'])) === $date) {
                    $hasEvent = true;
                    break;
                }
            }
            ?>
            <div class="text-center py-1 text-sm rounded-lg
                        <?= $isToday ? 'bg-primary-600 text-white font-bold' : '' ?>
                        <?= $hasEvent && !$isToday ? 'bg-accent-100 text-accent-700 font-medium' : '' ?>
                        <?= !$isToday && !$hasEvent ? 'text-gray-700 hover:bg-gray-50' : '' ?>">
                <?= $day ?>
            </div>
        <?php endfor; ?>
    </div>
</div>
