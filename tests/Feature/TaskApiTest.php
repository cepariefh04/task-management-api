<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    protected $token = 'secret-token-123';
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_login_with_valid_credentials()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'token' => 'secret-token-123',
            ]);
    }

    public function test_login_with_invalid_credentials()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Invalid credentials',
            ]);
    }

    public function test_get_tasks_without_token()
    {
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthorized',
            ]);
    }

    public function test_get_tasks_with_valid_token()
    {
        Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending',
            'user_id' => $this->user->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data',
                'pagination',
            ]);
    }

    public function test_create_task_with_valid_data()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/tasks', [
            'title' => 'New Task',
            'description' => 'Task Description',
            'status' => 'pending',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Task created successfully',
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'New Task',
        ]);
    }

    public function test_create_task_without_title()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/tasks', [
            'description' => 'Task Description',
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'message' => 'Validation failed',
            ]);
    }

    public function test_create_task_with_invalid_status()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/tasks', [
            'title' => 'New Task',
            'status' => 'invalid_status',
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'message' => 'Validation failed',
            ]);
    }

    public function test_get_single_task()
    {
        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending',
            'user_id' => $this->user->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/tasks/' . $task->id);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Task retrieved successfully',
            ]);
    }

    public function test_get_nonexistent_task()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/tasks/9999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Task not found',
            ]);
    }

    public function test_update_task()
    {
        $task = Task::create([
            'title' => 'Old Title',
            'description' => 'Old Description',
            'status' => 'pending',
            'user_id' => $this->user->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->putJson('/api/tasks/' . $task->id, [
            'title' => 'Updated Title',
            'status' => 'done',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Task updated successfully',
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title',
            'status' => 'done',
        ]);
    }

    public function test_update_nonexistent_task()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->putJson('/api/tasks/9999', [
            'title' => 'Updated Title',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Task not found',
            ]);
    }

    public function test_delete_task()
    {
        $task = Task::create([
            'title' => 'Task to Delete',
            'description' => 'Description',
            'status' => 'pending',
            'user_id' => $this->user->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->deleteJson('/api/tasks/' . $task->id);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Task deleted successfully',
            ]);

        $this->assertSoftDeleted('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_delete_nonexistent_task()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->deleteJson('/api/tasks/9999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Task not found',
            ]);
    }
}
