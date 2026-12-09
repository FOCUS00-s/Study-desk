<?php
namespace App\Http\Controllers;
use App\Models\Task;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlannerController extends Controller
{
    public function show(Request $request): View
    {
        $page = match ($request->route()->getName()) {
            'tasks.index' => 'tasks', 'calendar' => 'calendar', 'focus' => 'focus', default => 'overview',
        };
        return view('planner.'.$page, $this->data($request, $page));
    }

    public function create(Request $request): View
    {
        return view('planner.task', $this->data($request, 'task'));
    }

    public function edit(Request $request, Task $task): View
    {
        abort_unless($task->user_id === $request->user()->id, 404);
        return view('planner.task', $this->data($request, 'task', $task));
    }

    private function data(Request $request, string $page, ?Task $editing = null): array
    {
        $today = new DateTimeImmutable('today');
        $todayKey = dayKey($today);
        $soonKey = dayKey($today->modify('+2 days'));
        $requestedDay = parseDay($request->string('day')->toString());
        $month = (parseDay($request->string('month')->toString().'-01') ?? $requestedDay ?? $today)
            ->modify('first day of this month');
        $selectedDay = $requestedDay ?? $today;
        if ($selectedDay->format('Y-m') !== $month->format('Y-m')) {
            $selectedDay = $month;
        }
        $selectedKey = dayKey($selectedDay);
        $status = $request->string('status')->toString();
        $status = isset(STATUSES[$status]) ? $status : 'all';
        $subject = $request->string('subject')->toString();
        $subject = isset(SUBJECTS[$subject]) ? $subject : '';
        $search = mb_substr(trim($request->string('q')->toString()), 0, 90);
        $tasks = sortedTasks($request->user()->tasks()->get()->map->plannerData()->all());
        $activeTasks = array_values(array_filter($tasks, fn ($task) => !$task['done']));
        $dueCounts = array_count_values(array_column($activeTasks, 'due'));
        $doneCount = count($tasks) - count($activeTasks);
        $soonCount = count(array_filter($tasks, fn ($task) => matchesStatus($task, 'soon', $todayKey, $soonKey)));
        $weekEnd = dayKey($today->modify('+6 days'));
        $weekTasks = array_filter($tasks, fn ($task) => $task['due'] >= $todayKey && $task['due'] <= $weekEnd);
        $weekCount = count($weekTasks);
        $weekDone = count(array_filter($weekTasks, fn ($task) => $task['done']));
        $returnPage = $request->string('from')->toString();
        $returnPage = in_array($returnPage, ['overview', 'tasks', 'calendar', 'focus'], true) ? $returnPage : 'tasks';
        $returnDay = $returnPage === 'calendar' ? ($requestedDay ? dayKey($requestedDay) : '') : '';
        $backUrl = deckUrl($returnPage, $returnDay ? ['day' => $returnDay] : []);
        $taskId = $editing ? (string) $editing->id : '';
        $taskFields = $editing?->plannerData() ?? [
            'title' => '', 'subject' => 'informatics', 'due' => $returnDay ?: $todayKey,
            'priority' => 'normal', 'notes' => '',
        ];
        foreach (['title', 'subject', 'due', 'priority', 'notes'] as $field) {
            $taskFields[$field] = old($field, $taskFields[$field]);
        }
        $formErrors = $request->session()->get('errors')?->getBag('default')->messages() ?? [];
        $formErrors = array_map(fn ($messages) => $messages[0], $formErrors);
        $currentUrl = $page === 'task'
            ? ($editing ? route('tasks.update', $editing) : route('tasks.store'))
            : $request->fullUrl();
        $pageTitles = [
            'overview' => 'Обзор', 'tasks' => 'Задачи', 'calendar' => 'Календарь', 'focus' => 'Фокус',
            'task' => $editing ? 'Редактирование задачи' : 'Новая задача',
        ];
        $flash = session('flash');
        return compact(
            'page', 'pageTitles', 'today', 'todayKey', 'soonKey', 'month', 'selectedDay', 'selectedKey',
            'status', 'subject', 'search', 'tasks', 'activeTasks', 'dueCounts', 'doneCount', 'soonCount',
            'weekCount', 'weekDone', 'returnPage', 'returnDay', 'backUrl', 'taskId', 'taskFields',
            'formErrors', 'currentUrl', 'flash'
        );
    }
}
