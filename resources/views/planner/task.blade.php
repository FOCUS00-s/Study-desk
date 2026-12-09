@extends('layouts.planner')
@section('content')
<div class="form-layout">
    <section class="panel editor" aria-label="Форма задачи">
        <?php if ($formErrors): ?>
            <p class="notice notice--error" role="alert"><?= icon('alert', 19) ?>Проверь выделенные поля.</p>
        <?php endif; ?>
        <form method="post" action="<?= e($currentUrl) ?>" class="task-form">
            <?php csrfField(); ?>
            <input type="hidden" name="action" value="save">
            <div class="field">
                <label for="title">Название</label>
                <input id="title" name="title" type="text" maxlength="90" required value="<?= e($taskFields['title']) ?>"
                       placeholder="Например, сдать лабораторную по PHP" <?= fieldErrorAttributes($formErrors, 'title') ?>>
                <?php fieldError($formErrors, 'title'); ?>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="subject">Предмет</label>
                    <select name="subject" id="subject" required <?= fieldErrorAttributes($formErrors, 'subject') ?>>
                        <?php foreach (SUBJECTS as $key => [$label]): ?>
                            <option value="<?= e($key) ?>" <?= $key === $taskFields['subject'] ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php fieldError($formErrors, 'subject'); ?>
                </div>
                <div class="field">
                    <label for="due">Дедлайн</label>
                    <input id="due" name="due" type="date" required value="<?= e($taskFields['due']) ?>"
                           <?= fieldErrorAttributes($formErrors, 'due') ?>>
                    <?php fieldError($formErrors, 'due'); ?>
                </div>
            </div>
            <div class="field">
                <label for="priority">Приоритет</label>
                <select name="priority" id="priority" required <?= fieldErrorAttributes($formErrors, 'priority') ?>>
                    <?php foreach (PRIORITIES as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $key === $taskFields['priority'] ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php fieldError($formErrors, 'priority'); ?>
            </div>
            <div class="field">
                <label for="notes">Заметка <span>необязательно</span></label>
                <textarea name="notes" id="notes" maxlength="600" rows="4"
                          placeholder="Материалы, требования или следующий шаг" <?= fieldErrorAttributes($formErrors, 'notes') ?>><?= e($taskFields['notes']) ?></textarea>
                <?php fieldError($formErrors, 'notes'); ?>
            </div>
            <div class="form-actions">
                <button class="button button--primary" type="submit">
                    <?= icon($taskId === '' ? 'plus' : 'check', 19) ?><?= $taskId === '' ? 'Создать задачу' : 'Сохранить' ?>
                </button>
                <a class="button button--subtle" href="<?= e($backUrl) ?>">Отмена</a>
            </div>
        </form>
        <?php if ($taskId !== ''): ?>
            <form class="delete-form" method="post" action="<?= e(route('tasks.destroy', $taskId)) ?>" data-confirm="Удалить эту задачу?">
                <?php csrfField(); ?>
                <input type="hidden" name="action" value="delete">
                <button class="button button--danger" type="submit"><?= icon('trash', 17) ?>Удалить задачу</button>
            </form>
        <?php endif; ?>
    </section>
</div>

@endsection
