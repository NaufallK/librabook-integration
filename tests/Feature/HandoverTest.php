<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandoverTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['name' => $roleName]);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function createApprovedLoan(User $member, Book $book, int $quantity = 1): Loan
    {
        $loan = Loan::create([
            'loan_number' => 'LN-'.uniqid(),
            'user_id' => $member->id,
            'loan_date' => today(),
            'due_date' => today()->addDays(7),
            'status' => 'disetujui',
        ]);

        $loan->details()->create([
            'book_id' => $book->id,
            'quantity' => $quantity,
        ]);

        return $loan;
    }

    public function test_officer_can_handover_approved_loan_without_second_stock_decrement(): void
    {
        $officer = $this->createUserWithRole('petugas');
        $member = $this->createUserWithRole('anggota');
        $book = Book::factory()->create([
            'stock_total' => 5,
            'stock_available' => 4,
        ]);
        $loan = $this->createApprovedLoan($member, $book);

        $response = $this->actingAs($officer)->post(route('handovers.store', $loan), [
            'notes' => 'Kondisi buku baik',
        ]);

        $response->assertRedirect(route('handovers.index'));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'stock_available' => 4,
        ]);
        $this->assertDatabaseHas('loans', [
            'id' => $loan->id,
            'status' => 'dipinjam',
        ]);
        $this->assertDatabaseHas('handovers', [
            'loan_id' => $loan->id,
            'officer_id' => $officer->id,
            'notes' => 'Kondisi buku baik',
        ]);
    }

    public function test_handover_fails_if_loan_status_is_not_approved(): void
    {
        $officer = $this->createUserWithRole('petugas');
        $member = $this->createUserWithRole('anggota');
        $book = Book::factory()->create([
            'stock_total' => 5,
            'stock_available' => 5,
        ]);
        $loan = $this->createApprovedLoan($member, $book);
        $loan->update(['status' => 'diajukan']);

        $response = $this->actingAs($officer)->post(route('handovers.store', $loan));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'stock_available' => 5,
        ]);
        $this->assertDatabaseCount('handovers', 0);
    }

    public function test_handover_rejects_a_second_record_for_same_loan(): void
    {
        $officer = $this->createUserWithRole('petugas');
        $member = $this->createUserWithRole('anggota');
        $book = Book::factory()->create([
            'stock_total' => 5,
            'stock_available' => 4,
        ]);
        $loan = $this->createApprovedLoan($member, $book);

        $this->actingAs($officer)->post(route('handovers.store', $loan));
        $response = $this->actingAs($officer)->post(route('handovers.store', $loan));

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('handovers', 1);
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'stock_available' => 4,
        ]);
    }
}
