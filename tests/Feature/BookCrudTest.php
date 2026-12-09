<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Role;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createOfficer(): User
    {
        $role = Role::firstOrCreate(['name' => 'petugas']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_user_can_create_book_and_stock_available_matches_total(): void
    {
        $user = $this->createOfficer();
        $category = Category::factory()->create();
        $shelf = Shelf::factory()->create();

        $response = $this->actingAs($user)->post(route('books.store'), [
            'category_id' => $category->id,
            'shelf_id' => $shelf->id,
            'code' => 'BK-001',
            'isbn' => '9786020332956',
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'publisher' => 'Prentice Hall',
            'publication_year' => 2008,
            'stock_total' => 10,
        ]);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', [
            'code' => 'BK-001',
            'title' => 'Clean Code',
            'category_id' => $category->id,
            'shelf_id' => $shelf->id,
            'stock_total' => 10,
            'stock_available' => 10,
        ]);
    }

    public function test_user_can_update_book_and_recalculate_available_stock(): void
    {
        $user = $this->createOfficer();
        $book = Book::factory()->create([
            'stock_total' => 10,
            'stock_available' => 7,
        ]);

        $response = $this->actingAs($user)->put(route('books.update', $book), [
            'category_id' => $book->category_id,
            'shelf_id' => $book->shelf_id,
            'code' => $book->code,
            'isbn' => $book->isbn,
            'title' => 'Updated Title',
            'author' => $book->author,
            'publisher' => $book->publisher,
            'publication_year' => $book->publication_year,
            'stock_total' => 12,
        ]);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Updated Title',
            'stock_total' => 12,
            'stock_available' => 9,
        ]);
    }

    public function test_user_cannot_reduce_stock_total_below_borrowed_count(): void
    {
        $user = $this->createOfficer();
        $book = Book::factory()->create([
            'stock_total' => 10,
            'stock_available' => 6,
        ]);

        $response = $this->actingAs($user)->put(route('books.update', $book), [
            'category_id' => $book->category_id,
            'shelf_id' => $book->shelf_id,
            'code' => $book->code,
            'title' => $book->title,
            'author' => $book->author,
            'stock_total' => 3,
        ]);

        $response->assertSessionHasErrors('stock_total');
    }

    public function test_user_can_delete_book(): void
    {
        $user = $this->createOfficer();
        $book = Book::factory()->create([
            'stock_total' => 5,
            'stock_available' => 5,
        ]);

        $response = $this->actingAs($user)->delete(route('books.destroy', $book));

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }
}
