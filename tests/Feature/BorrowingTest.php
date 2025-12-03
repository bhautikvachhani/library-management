<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'user', 'guard_name' => 'web']);
    }

    public function test_user_can_borrow_book()
    {
        $userRole = Role::where('name', 'user')->first();
        $user = User::factory()->create(['role_id' => $userRole->id]);
        $book = Book::factory()->create(['available_copies' => 3]);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/api/books/{$book->id}/borrow");

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'id', 'user_id', 'book_id', 'borrowed_at', 'due_date'
                ]);

        $this->assertDatabaseHas('borrowings', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'borrowed'
        ]);
    }

    public function test_user_cannot_borrow_unavailable_book()
    {
        $userRole = Role::where('name', 'user')->first();
        $user = User::factory()->create(['role_id' => $userRole->id]);
        $book = Book::factory()->create(['available_copies' => 0]);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/api/books/{$book->id}/borrow");

        $response->assertStatus(400)
                ->assertJson(['message' => 'Book is not available']);
    }

    public function test_user_can_return_book()
    {
        $userRole = Role::where('name', 'user')->first();
        $user = User::factory()->create(['role_id' => $userRole->id]);
        $book = Book::factory()->create(['available_copies' => 2]);
        $borrowing = Borrowing::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'borrowed'
        ]);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/api/borrowings/{$borrowing->id}/return");

        $response->assertStatus(200);

        $this->assertDatabaseHas('borrowings', [
            'id' => $borrowing->id,
            'status' => 'returned'
        ]);
    }

    public function test_user_can_view_borrowing_history()
    {
        $userRole = Role::where('name', 'user')->first();
        $user = User::factory()->create(['role_id' => $userRole->id]);
        $book = Book::factory()->create();
        Borrowing::factory()->count(3)->create(['user_id' => $user->id]);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/my-borrowings');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => ['id', 'book', 'borrowed_at', 'status']
                    ]
                ]);
    }
}