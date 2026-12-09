<?php
namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PlannerTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $email = 'student@example.test'): User
    {
        return User::create(['name' => 'Студент', 'email' => $email, 'password' => 'StudyDeck123']);
    }

    private function fields(): array
    {
        return ['title' => 'Laravel жобасын қорғау', 'subject' => 'project', 'due' => '2026-11-25', 'priority' => 'high', 'notes' => 'MySQL байланысын тексеру'];
    }

    public function test_forms_reject_requests_without_a_csrf_token(): void
    {
        $this->app['env'] = 'local';
        $this->post('/login', ['email' => 'test@example.test', 'password' => 'incorrect'])->assertStatus(419);
        $this->assertGuest();
    }

    public function test_malformed_email_and_overlong_unicode_password_are_rejected(): void
    {
        $this->post('/login', ['email' => ['invalid'], 'password' => 'StudyDeck123'])->assertSessionHasErrors('email');
        $password = str_repeat('ә', 40);
        $this->post('/register', ['name' => 'Студент', 'email' => 'unicode@example.test', 'password' => $password, 'password_confirmation' => $password])->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_guests_are_redirected_from_private_pages_and_task_mutations(): void
    {
        foreach (['/dashboard', '/tasks', '/tasks/create', '/calendar', '/focus'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
        $this->post('/tasks', $this->fields())->assertRedirect(route('login'));
        $this->assertDatabaseCount('tasks', 0);
        $this->get('/register')->assertOk()->assertSee('Тіркелу');
        $this->get('/login')->assertOk()->assertSee('Кіру');
    }

    public function test_registration_validates_confirmation_and_stores_a_hashed_password(): void
    {
        $data = ['name' => 'Айдана', 'email' => 'AIDANA@example.test', 'password' => 'StudyDeck123', 'password_confirmation' => 'different'];
        $this->post('/register', $data)->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
        $data['password_confirmation'] = 'StudyDeck123';
        $this->post('/register', $data)->assertRedirect(route('dashboard'));
        $user = User::firstOrFail();
        $this->assertSame('aidana@example.test', $user->email);
        $this->assertNotSame('StudyDeck123', $user->password);
        $this->assertTrue(Hash::check('StudyDeck123', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk()->assertSee('Айдана')->assertSee('Все задачи выполнены');
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->post('/register', $data)->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_rejects_wrong_password_and_logout_closes_access(): void
    {
        $user = $this->account();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => 'STUDENT@example.test', 'password' => 'StudyDeck123', 'remember' => '1'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get('/tasks')->assertOk();
        $this->post('/logout')->assertRedirect(route('login'));
        $this->get('/tasks')->assertRedirect(route('login'));
    }

    public function test_tasks_validate_and_support_edit_complete_reopen_and_delete(): void
    {
        $user = $this->account();
        $this->actingAs($user);
        $data = $this->fields();
        $this->post('/tasks', $data + ['user_id' => 999, 'done' => true])->assertRedirect(route('tasks.index'));
        $task = Task::firstOrFail();
        $this->assertSame($user->id, $task->user_id);
        $this->assertFalse($task->done);
        $this->get('/tasks/'.$task->id.'/edit')->assertOk()->assertSee($data['title']);
        $this->post('/tasks', array_replace($data, ['due' => '2026-02-31']))->assertSessionHasErrors('due');
        $this->assertDatabaseCount('tasks', 1);
        $this->post('/tasks/'.$task->id, array_replace($data, ['title' => 'Есепті аяқтау']))->assertRedirect();
        $this->assertSame('Есепті аяқтау', $task->fresh()->title);
        $this->post('/tasks/'.$task->id.'/complete', ['done' => 1])->assertRedirect();
        $this->post('/tasks/'.$task->id.'/complete', ['done' => 1])->assertRedirect();
        $this->assertTrue($task->fresh()->done);
        $this->get('/tasks?status=done')->assertOk()->assertSee('Есепті аяқтау');
        $this->post('/tasks/'.$task->id.'/complete', ['done' => 0])->assertRedirect();
        $this->assertFalse($task->fresh()->done);
        $this->post('/tasks/'.$task->id.'/delete')->assertRedirect();
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_another_account_cannot_view_edit_complete_or_delete_a_task(): void
    {
        $owner = $this->account('owner@example.test');
        $other = $this->account('other@example.test');
        $task = $owner->tasks()->create($this->fields());
        $this->actingAs($other);
        $this->get('/tasks')->assertOk()->assertDontSee($task->title);
        $this->get('/calendar?day=2026-11-25')->assertOk()->assertDontSee($task->title);
        $this->get('/tasks/'.$task->id.'/edit')->assertNotFound();
        $this->post('/tasks/'.$task->id, $this->fields())->assertNotFound();
        $this->post('/tasks/'.$task->id.'/complete', ['done' => 1])->assertNotFound();
        $this->post('/tasks/'.$task->id.'/delete')->assertNotFound();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'done' => false]);
    }

    public function test_filters_calendar_and_escaping_work_for_private_tasks(): void
    {
        $user = $this->account();
        $this->actingAs($user);
        $user->tasks()->create(array_replace($this->fields(), ['title' => '<script>alert(1)</script>']));
        $user->tasks()->create(array_replace($this->fields(), ['title' => 'Ағылшын тапсырмасы', 'subject' => 'english']));
        $this->get('/tasks?q=script&subject=project')->assertOk()->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('Ағылшын тапсырмасы');
        $this->get('/calendar?day=2026-11-25')->assertOk()->assertSee('Ағылшын тапсырмасы');
        $this->get('/focus')->assertOk()->assertSee('25:00');
        $this->get('/dashboard')->assertOk();
    }
}
