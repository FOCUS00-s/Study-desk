<?php

declare(strict_types=1);

const SUBJECTS = [
    'informatics' => ['Информатика', 'mint'],
    'math' => ['Математика', 'lavender'],
    'project' => ['Учебный проект', 'sand'],
    'english' => ['Английский', 'blue'],
    'design' => ['Дизайн', 'pink'],
    'other' => ['Другое', 'gray'],
];

const PRIORITIES = [
    'high' => 'Срочно',
    'normal' => 'Обычная',
    'low' => 'Низкая',
];

const STATUSES = [
    'all' => 'Все задачи',
    'active' => 'В работе',
    'soon' => 'Ближайшие 3 дня',
    'overdue' => 'Просроченные',
    'done' => 'Выполнено',
];

const MONTHS = [
    1 => 'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
    'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь',
];

const MONTHS_DATE = [
    1 => 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
    'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря',
];

const WEEKDAYS = [
    1 => 'Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье',
];

function deckUrl(string $page = 'overview', array $parameters = []): string
{
    if ($page === 'task') {
        $id = $parameters['id'] ?? '';
        unset($parameters['id']);
        return $id === '' ? route('tasks.create', $parameters) : route('tasks.edit', ['task' => $id] + $parameters);
    }
    return route(match ($page) {
        'tasks' => 'tasks.index',
        'calendar' => 'calendar',
        'focus' => 'focus',
        default => 'dashboard',
    }, $parameters);
}

function dayKey(DateTimeImmutable $date): string
{
    return $date->format('Y-m-d');
}

function parseDay(string $value): ?DateTimeImmutable
{
    if (!preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $value, $parts)) {
        return null;
    }

    if (!checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
        return null;
    }

    return DateTimeImmutable::createFromFormat('!Y-m-d', $value) ?: null;
}

function shortDate(DateTimeImmutable $date): string
{
    return $date->format('j') . ' ' . MONTHS_DATE[(int) $date->format('n')];
}

function fullDate(DateTimeImmutable $date): string
{
    return WEEKDAYS[(int) $date->format('N')] . ', ' . shortDate($date);
}

function monthLabel(DateTimeImmutable $month): string
{
    return MONTHS[(int) $month->format('n')] . ' ' . $month->format('Y');
}

function sortedTasks(array $tasks): array
{
    $rank = ['high' => 0, 'normal' => 1, 'low' => 2];
    usort($tasks, static fn (array $a, array $b): int =>
        [$a['done'], $a['due'], $rank[$a['priority']], $a['title']]
        <=> [$b['done'], $b['due'], $rank[$b['priority']], $b['title']]
    );
    return $tasks;
}

function matchesStatus(array $task, string $status, string $today, string $soon): bool
{
    return match ($status) {
        'active' => !$task['done'],
        'done' => $task['done'],
        'soon' => !$task['done'] && $task['due'] >= $today && $task['due'] <= $soon,
        'overdue' => !$task['done'] && $task['due'] < $today,
        default => true,
    };
}

function taskCountLabel(int $count): string
{
    if ($count % 100 >= 11 && $count % 100 <= 14) {
        return "{$count} задач";
    }

    return match ($count % 10) {
        1 => "{$count} задача",
        2, 3, 4 => "{$count} задачи",
        default => "{$count} задач",
    };
}


function icon(string $name, int $size = 20): string
{
    $paths = [
        'logo' => '<path d="m3 8 9-5 9 5-9 5-9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>',
        'overview' => '<rect x="3" y="3" width="7" height="7" rx="1.3"/><rect x="14" y="3" width="7" height="7" rx="1.3"/><rect x="3" y="14" width="7" height="7" rx="1.3"/><rect x="14" y="14" width="7" height="7" rx="1.3"/>',
        'tasks' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2m6 2V2M9 10l1.5 1.5L14 8m-5 8h6"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-13 5h2m4 0h2m-8 3h2"/>',
        'focus' => '<circle cx="12" cy="13" r="8"/><path d="M9 2h6m-3 6v5l3 2m4-9 2 2"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'arrow' => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'back' => '<path d="M20 12H5m6-6-6 6 6 6"/>',
        'left' => '<path d="m15 18-6-6 6-6"/>',
        'right' => '<path d="m9 18 6-6-6-6"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="6"/><path d="m15 15 4 4"/>',
        'edit' => '<path d="m13.5 6.5 4 4M4 20l4.5-1 11-11a2.8 2.8 0 0 0-4-4l-11 11L4 20Z"/>',
        'trash' => '<path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        'reset' => '<path d="M4 11a8 8 0 1 1 2 7m-2-7V5m0 6h6"/>',
        'play' => '<path d="m9 5 11 7-11 7V5Z" fill="currentColor" stroke="none"/>',
        'pause' => '<path d="M9 5v14m6-14v14" stroke-width="2.8"/>',
        'flag' => '<path d="M5 21V4m0 1c5-5 9 5 15 0v10c-6 5-10-5-15 0"/>',
        'alert' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v5m0 3h.01"/>',
    ];
    return '<svg width="' . $size . '" height="' . $size
        . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"'
        . ' stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
}

function csrfField(): void
{
    ?>
    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
    <?php
}

function taskRows(array $tasks, string $page, string $currentUrl, string $todayKey, string $day = '', bool $notes = false): void
{
    ?>
    <ul class="task-list">
        <?php foreach ($tasks as $task):
            [$subject, $color] = SUBJECTS[$task['subject']];
            $isOverdue = !$task['done'] && $task['due'] < $todayKey;
            $isToday = !$task['done'] && $task['due'] === $todayKey;
            $due = parseDay($task['due']);
            $edit = deckUrl('task', array_filter(['id' => $task['id'], 'from' => $page, 'day' => $day]));
            $checkLabel = ($task['done'] ? 'Вернуть в работу' : 'Отметить выполненной') . ' — ' . $task['title'];
            ?>
            <li class="task-row<?= $task['done'] ? ' task-row--done' : '' ?>">
                <form method="post" action="<?= e(route('tasks.complete', $task['id'])) ?>">
                    <?php csrfField(); ?>
                    <input type="hidden" name="action" value="complete">
                    <input type="hidden" name="id" value="<?= e($task['id']) ?>">
                    <input type="hidden" name="done" value="<?= $task['done'] ? '0' : '1' ?>">
                    <button type="submit" class="check-button" aria-label="<?= e($checkLabel) ?>" title="<?= e($checkLabel) ?>">
                        <?= icon('check', 15) ?>
                    </button>
                </form>
                <div class="task-copy">
                    <a class="task-title" href="<?= e($edit) ?>"><?= e($task['title']) ?></a>
                    <div class="task-meta">
                        <span class="subject subject--<?= e($color) ?>"><?= e($subject) ?></span>
                        <time class="<?= $isOverdue ? 'due-overdue' : ($isToday ? 'due-today' : '') ?>"
                              datetime="<?= e($task['due']) ?>">
                            <?= $isOverdue ? 'Просрочено · ' : '' ?><?= e($isToday ? 'Сегодня' : shortDate($due)) ?>
                        </time>
                    </div>
                    <?php if ($notes && $task['notes'] !== ''): ?>
                        <p class="task-note"><?= nl2br(e($task['notes'])) ?></p>
                    <?php endif; ?>
                </div>
                <?php if (!$task['done'] && $task['priority'] === 'high'): ?>
                    <span class="urgency"><?= icon('flag', 13) ?>Срочно</span>
                <?php elseif ($notes): ?>
                    <a class="icon-button row-edit" href="<?= e($edit) ?>" aria-label="<?= e('Редактировать — ' . $task['title']) ?>">
                        <?= icon('edit', 17) ?>
                    </a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php
}

function monthGrid(DateTimeImmutable $month, DateTimeImmutable $today, DateTimeImmutable $selected, array $dueCounts, bool $expanded = false): void
{
    $offset = (int) $month->format('N') - 1;
    $days = (int) $month->format('t');
    $cells = (int) ceil(($offset + $days) / 7) * 7;
    $todayKey = dayKey($today);
    $selectedKey = dayKey($selected);
    ?>
    <div class="calendar-grid<?= $expanded ? ' calendar-grid--expanded' : '' ?>" aria-label="<?= e(monthLabel($month)) ?>">
        <?php foreach (['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'] as $weekday): ?>
            <span class="calendar-weekday"><?= e($weekday) ?></span>
        <?php endforeach; ?>
        <?php for ($cell = 0; $cell < $cells; $cell++):
            $date = $month->modify(sprintf('%+d days', $cell - $offset));
            $key = dayKey($date);
            $outside = $date->format('m') !== $month->format('m');
            $count = $dueCounts[$key] ?? 0;
            $class = 'calendar-day' . ($outside ? ' calendar-day--outside' : '')
                . ($key === $todayKey ? ' calendar-day--today' : '')
                . ($key === $selectedKey && $expanded ? ' calendar-day--selected' : '');
            $label = fullDate($date) . ($count ? ', ' . taskCountLabel($count) : '');
            ?>
            <a class="<?= e($class) ?>" href="<?= e(deckUrl('calendar', ['day' => $key])) ?>"
               aria-label="<?= e($label) ?>" <?= $key === $todayKey ? 'aria-current="date"' : '' ?>>
                <span class="calendar-number"><?= e($date->format('j')) ?></span>
                <?php if ($count): ?>
                    <span class="calendar-marker" aria-hidden="true">
                        <?= $expanded ? e(taskCountLabel($count)) : '' ?>
                    </span>
                <?php endif; ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php
}

function emptyState(string $iconName, string $title, string $message): void
{
    ?>
    <div class="empty-state">
        <span class="empty-icon"><?= icon($iconName, 25) ?></span>
        <strong><?= e($title) ?></strong>
        <p><?= e($message) ?></p>
    </div>
    <?php
}

function fieldError(array $formErrors, string $field): void
{
    if (isset($formErrors[$field])) {
        ?>
        <span class="field-error" id="error-<?= e($field) ?>"><?= e($formErrors[$field]) ?></span>
        <?php
    }
}

function fieldErrorAttributes(array $formErrors, string $field): string
{
    return isset($formErrors[$field]) ? 'aria-invalid="true" aria-describedby="error-' . e($field) . '"' : '';
}
