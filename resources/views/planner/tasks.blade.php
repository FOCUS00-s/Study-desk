@extends('layouts.planner')
@section('content')
<?php
$visibleTasks = array_values(array_filter($tasks, static function (array $task) use ($status, $subject, $search, $todayKey, $soonKey): bool {
    if (!matchesStatus($task, $status, $todayKey, $soonKey) || ($subject !== '' && $task['subject'] !== $subject)) {
        return false;
    }

    return $search === '' || preg_match('/' . preg_quote($search, '/') . '/iu', $task['title'] . ' ' . $task['notes']) === 1;
}));
?>
<form class="panel filters" method="get">
    <input type="hidden" name="page" value="tasks">
    <div class="filter-search">
        <label for="search">Поиск</label>
        <div class="search-input">
            <?= icon('search', 19) ?>
            <input type="search" name="q" id="search" value="<?= e($search) ?>" maxlength="90" placeholder="Название или заметка">
        </div>
    </div>
    <div>
        <label for="status">Статус</label>
        <select name="status" id="status">
            <?php foreach (STATUSES as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $key === $status ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="subject-filter">Предмет</label>
        <select name="subject" id="subject-filter">
            <option value="">Все предметы</option>
            <?php foreach (SUBJECTS as $key => [$label]): ?>
                <option value="<?= e($key) ?>" <?= $key === $subject ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="button button--primary" type="submit">Найти</button>
</form>

<section class="panel tasks-panel" aria-labelledby="results-heading">
    <div class="panel-heading">
        <h2 id="results-heading"><?= e(taskCountLabel(count($visibleTasks))) ?></h2>
        <?php if ($status !== 'all' || $subject !== '' || $search !== ''): ?>
            <a href="<?= e(deckUrl('tasks')) ?>" class="text-link">Сбросить фильтры</a>
        <?php endif; ?>
    </div>
    <?php if ($visibleTasks): ?>
        <?php taskRows($visibleTasks, 'tasks', $currentUrl, $todayKey, notes: true); ?>
    <?php elseif ($tasks): ?>
        <?php emptyState('search', 'Совпадений нет', 'Измени запрос или сбрось фильтры.'); ?>
    <?php else: ?>
        <?php emptyState('tasks', 'Задач пока нет', 'Добавь первое задание и укажи дедлайн.'); ?>
    <?php endif; ?>
</section>

@endsection
