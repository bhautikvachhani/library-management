<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'user', 'guard_name' => 'web']);
    }

    public function test_can_list_books()
    {
        Book::factory()->count(3)->create();

        $response = $this->getJson('/api/books');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => ['id', 'title', 'author', 'isbn']
                    ]
                ]);
    }

    public function test_can_view_book_details()
    {
        $book = Book::factory()->create();

        $response = $this->getJson("/api/books/{$book->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'id' => $book->id,
                    'title' => $book->title,
                ]);
    }

    public function test_admin_can_create_book()
    {
        $adminRole = Role::where('name', 'admin')->first();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $token = $admin->createToken('test-token')->plainTextToken;

        $bookData = [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'isbn' => '978-0-123456-78-9',
            'description' => 'A test book',
            'total_copies' => 5,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/books', $bookData);

        $response->assertStatus(201)
                ->assertJson([
                    'title' => 'Test Book',
                    'author' => 'Test Author',
                ]);
    }

    public function test_regular_user_cannot_create_book()
    {
        $userRole = Role::where('name', 'user')->first();
        $user = User::factory()->create(['role_id' => $userRole->id]);
        $token = $user->createToken('test-token')->plainTextToken;

        $bookData = [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'isbn' => '978-0-123456-78-9',
            'total_copies' => 5,
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/books', $bookData);

        $response->assertStatus(403);
    }
}