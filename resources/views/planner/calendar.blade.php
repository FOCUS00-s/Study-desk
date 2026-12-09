@extends('layouts.planner')
@section('content')
<?php
$dayTasks = array_values(array_filter($tasks, static fn (array $task): bool => $task['due'] === $selectedKey));
$previousMonth = $month->modify('-1 month')->format('Y-m');
$nextMonth = $month->modify('+1 month')->format('Y-m');
?>
<div class="calendar-layout">
    <section class="panel full-calendar" aria-labelledby="month-heading">
        <div class="panel-heading">
            <h2 id="month-heading"><?= e(monthLabel($month)) ?></h2>
            <div class="calendar-actions">
                <a class="button button--subtle button--small" href="<?= e(deckUrl('calendar', ['day' => $todayKey])) ?>">Сегодня</a>
                <a class="icon-button" href="<?= e(deckUrl('calendar', ['month' => $previousMonth])) ?>"
                   aria-label="Предыдущий месяц"><?= icon('left', 18) ?></a>
                <a class="icon-button" href="<?= e(deckUrl('calendar', ['month' => $nextMonth])) ?>"
                   aria-label="Следующий месяц"><?= icon('right', 18) ?></a>
            </div>
        </div>
        <?php monthGrid($month, $today, $selectedDay, $dueCounts, expanded: true); ?>
    </section>

    <section class="panel day-panel" aria-labelledby="day-heading">
        <div class="panel-heading">
            <div>
                <p class="panel-kicker">Задачи на день</p>
                <h2 id="day-heading"><?= e(shortDate($selectedDay)) ?></h2>
            </div>
            <a class="icon-button" href="<?= e(deckUrl('task', ['from' => 'calendar', 'day' => $selectedKey])) ?>"
               aria-label="Добавить задачу на выбранную дату"><?= icon('plus', 20) ?></a>
        </div>
        <?php if ($dayTasks): ?>
            <?php taskRows($dayTasks, 'calendar', $currentUrl, $todayKey, $selectedKey); ?>
        <?php else: ?>
            <?php emptyState('calendar', 'Задач на этот день нет', 'Выбери другую дату или добавь задачу.'); ?>
        <?php endif; ?>
    </section>
</div>

@endsection
