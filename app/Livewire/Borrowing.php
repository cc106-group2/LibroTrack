<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Borrowing as Borrowingmodel;
use App\Models\Book;
use App\Models\Member;
class Borrowing extends Component
{
    public $book_id, $member_id, $borrowed_date, $due_date;
    public $search = '';

    public function mount()
    {
        $this->borrowed_date = now()->format('Y-m-d');
        $this->due_date = now()->addDays(7)->format('Y-m-d');
    }

    public function borrow()
    {
        $this->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'borrowed_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrowed_date',
        ]);

        BorrowingModel::create([
            'book_id' => $this->book_id,
            'member_id' => $this->member_id,
            'borrowed_date' => $this->borrowed_date,
            'due_date' => $this->due_date,
            'status' => 'borrowed',
        ]);

        $book = Book::find($this->book_id);
        $book->update(['status' => 'Borrowed']);

        $this->reset(['book_id', 'member_id']);
        $this->mount();
        session()->flash('success', 'Book borrowed successfully!');
    }

    public function returnBook($id)
    {
        $borrowing = BorrowingModel::findOrFail($id);
        $borrowing->update([
            'status' => 'returned',
            'returned_date' => now()->format('Y-m-d'),
        ]);

        $borrowing->book->update(['status' => 'Available']);
        session()->flash('success', 'Book returned!');
    }

    public function render()
    {
        return view('livewire.borrowing', [
            'borrowings' => BorrowingModel::with(['book', 'member'])
                ->latest()->get(),
            'books' => Book::where('status', 'Available')->get(),
            'members' => Member::all(),
        ]);
    }
}