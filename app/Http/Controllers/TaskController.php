<?php
namespace App\Http\Controllers;
use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(TaskRequest $request): RedirectResponse
    {
        $request->user()->tasks()->create($request->validated());
        return redirect()->route('tasks.index')->with('flash', ['message' => 'Тапсырма қосылды.', 'type' => 'success']);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $this->owned($request, $task);
        $task->update($request->validated());
        return redirect()->route('tasks.index')->with('flash', ['message' => 'Өзгерістер сақталды.', 'type' => 'success']);
    }

    public function complete(Request $request, Task $task): RedirectResponse
    {
        $this->owned($request, $task);
        $data = $request->validate(['done' => ['required', 'boolean']]);
        $task->update(['done' => $data['done']]);
        return redirect()->route('tasks.index')->with('flash', ['message' => 'Тапсырма күйі өзгертілді.', 'type' => 'success']);
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->owned($request, $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('flash', ['message' => 'Тапсырма жойылды.', 'type' => 'success']);
    }

    private function owned(Request $request, Task $task): void
    {
        abort_unless($task->user_id === $request->user()->id, 404);
    }
}
