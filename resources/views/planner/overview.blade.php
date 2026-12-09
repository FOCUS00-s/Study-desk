@extends('layouts.planner')
@section('content')
<section class="hero" aria-labelledby="hero-heading">
    <div class="hero-content">
        <h2 id="hero-heading">Учёба под<br>контролем<span>.</span></h2>
        <p>Задания, дедлайны и время для фокуса.</p>
        <a class="button button--lime" href="<?= e(deckUrl('task', ['from' => 'overview'])) ?>">
            <?= icon('plus', 19) ?>Добавить задачу
        </a>
    </div>
</section>

<div class="stats" aria-label="Сводка по задачам">
    <?php foreach ([
        ['tasks', 'green', 'В работе', count($activeTasks), 'active'],
        ['calendar', 'orange', 'Дедлайны за 3 дня', $soonCount, 'soon'],
        ['check-circle', 'purple', 'Выполнено', $doneCount, 'done'],
    ] as [$symbol, $color, $label, $count, $filter]): ?>
        <a class="stat-card" href="<?= e(deckUrl('tasks', ['status' => $filter])) ?>">
            <span class="stat-icon stat-icon--<?= e($color) ?>"><?= icon($symbol, 22) ?></span>
            <span class="stat-copy">
                <span class="stat-label"><?= e($label) ?></span>
                <strong><?= e($count) ?></strong>
            </span>
            <span class="stat-arrow"><?= icon('right', 17) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="dashboard-grid">
    <section class="panel overview-tasks" aria-labelledby="upcoming-heading">
        <div class="panel-heading">
            <h2 id="upcoming-heading">Ближайшие задачи</h2>
            <a class="text-link" href="<?= e(deckUrl('tasks')) ?>">Все задачи <?= icon('arrow', 16) ?></a>
        </div>
        <?php if ($activeTasks): ?>
            <?php taskRows(array_slice($activeTasks, 0, 4), 'overview', $currentUrl, $todayKey); ?>
        <?php else: ?>
            <?php emptyState('check-circle', 'Все задачи выполнены', 'Добавь задачу, когда появится новый дедлайн.'); ?>
        <?php endif; ?>
    </section>

    <section class="panel overview-calendar" aria-labelledby="calendar-heading">
        <div class="panel-heading">
            <h2 id="calendar-heading">Календарь</h2>
            <a class="icon-button" href="<?= e(deckUrl('calendar')) ?>" aria-label="Открыть календарь">
                <?= icon('arrow', 17) ?>
            </a>
        </div>
        <?php $currentMonth = $today->modify('first day of this month'); ?>
        <p class="mini-month"><?= e(monthLabel($currentMonth)) ?></p>
        <?php monthGrid($currentMonth, $today, $today, $dueCounts); ?>
        <p class="calendar-legend"><span></span>Есть дедлайн</p>
    </section>
</div>

@endsection
