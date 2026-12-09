<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="StudyDeck — планер студента с задачами, календарём и таймером Pomodoro.">
    <meta name="theme-color" content="#f5f7f2">
    <title><?= e($pageTitles[$page]) ?> — StudyDeck</title>
    <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/style.css">
    <script src="/assets/app.js" defer></script>
</head>
<body>
<a class="skip-link" href="#main">К содержанию</a>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="<?= e(deckUrl()) ?>">
            <span class="brand-icon"><?= icon('logo', 22) ?></span>
            <span>
                <strong>StudyDeck</strong>
                <small>Планер студента</small>
            </span>
        </a>

        <nav class="navigation" aria-label="Разделы планера">
            <?php $navPage = $page === 'task' ? $returnPage : $page; ?>
            <?php foreach (['overview', 'tasks', 'calendar', 'focus'] as $item): ?>
                <a class="nav-link<?= $item === $navPage ? ' nav-link--active' : '' ?>"
                   href="<?= e(deckUrl($item)) ?>" <?= $item === $page ? 'aria-current="page"' : '' ?>>
                    <?= icon($item, 19) ?>
                    <span><?= e($pageTitles[$item]) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="account-menu">
            <span class="account-label">Жеке кабинет</span>
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ auth()->user()->email }}</small>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="button button--subtle" type="submit">Шығу</button></form>
        </div>
        <div class="weekly">
            <span class="weekly-icon"><?= icon('flag', 18) ?></span>
            <p>План на 7 дней</p>
            <div class="weekly-progress">
                <progress value="<?= e($weekDone) ?>" max="<?= e(max(1, $weekCount)) ?>"
                          aria-label="Выполнение плана на 7 дней"></progress>
                <span><?= e($weekDone) ?> / <?= e($weekCount) ?></span>
            </div>
        </div>
    </aside>

    <main class="workspace" id="main" tabindex="-1">
        <header class="topbar">
            <h1><?= e($pageTitles[$page]) ?></h1>
            <?php if ($page === 'overview' || $page === 'focus'): ?>
                <time class="date-tag" datetime="<?= e($todayKey) ?>">
                    <?= icon('calendar', 17) ?><?= e(fullDate($today)) ?>
                </time>
            <?php elseif ($page === 'tasks' || $page === 'calendar'): ?>
                <?php $addParameters = ['from' => $page] + ($page === 'calendar' ? ['day' => $selectedKey] : []); ?>
                <a class="button button--primary" href="<?= e(deckUrl('task', $addParameters)) ?>">
                    <?= icon('plus', 19) ?>Добавить задачу
                </a>
            <?php endif; ?>
        </header>

        <?php if ($flash !== null): ?>
            <div class="notice notice--<?= e($flash['type']) ?>" role="status">
                <?= icon($flash['type'] === 'success' ? 'check-circle' : 'alert', 19) ?>
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        @yield('content')
    </main>
</div>
</body>
</html>
