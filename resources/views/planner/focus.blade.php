@extends('layouts.planner')
@section('content')
<div class="focus-layout">
    <section class="panel timer-panel" data-pomodoro data-storage-key="studydeck-timer-{{ auth()->id() }}" aria-labelledby="timer-heading">
        <h2 id="timer-heading">Таймер Pomodoro</h2>
        <div class="timer-modes" role="group" aria-label="Режим таймера">
            <button type="button" data-mode="focus" aria-pressed="true">Фокус · 25 мин</button>
            <button type="button" data-mode="break" aria-pressed="false">Перерыв · 5 мин</button>
        </div>
        <div class="clock" data-clock>
            <div class="clock-face">
                <span class="clock-label" data-clock-label>Фокус</span>
                <span class="clock-time" role="timer" data-clock-time>25:00</span>
            </div>
        </div>
        <div class="timer-actions">
            <button type="button" class="button button--primary" data-start>
                <span data-play><?= icon('play', 18) ?></span>
                <span data-pause hidden><?= icon('pause', 18) ?></span>
                <span data-start-label>Начать</span>
            </button>
            <button type="button" class="icon-button timer-reset" data-reset aria-label="Сбросить таймер" title="Сбросить таймер">
                <?= icon('reset', 20) ?>
            </button>
        </div>
        <p class="timer-message" role="status" data-timer-message></p>
        <noscript><p class="timer-message">Для работы таймера включи JavaScript.</p></noscript>
    </section>

    <section class="panel focus-tasks" aria-labelledby="focus-tasks-heading">
        <div class="panel-heading">
            <h2 id="focus-tasks-heading">Задачи в работе</h2>
        </div>
        <?php if ($activeTasks): ?>
            <ul class="focus-list">
                <?php foreach (array_slice($activeTasks, 0, 4) as $task): ?>
                    <li>
                        <a href="<?= e(deckUrl('task', ['id' => $task['id'], 'from' => 'focus'])) ?>">
                            <span class="focus-task-icon"><?= icon('tasks', 17) ?></span>
                            <span><?= e($task['title']) ?></span>
                            <?= icon('right', 16) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php emptyState('check-circle', 'Все задачи выполнены', 'Запусти перерыв или добавь новое задание.'); ?>
        <?php endif; ?>
        <a class="text-link focus-link" href="<?= e(deckUrl('tasks', ['status' => 'active'])) ?>">Все задачи в работе <?= icon('arrow', 16) ?></a>
    </section>
</div>

@endsection
