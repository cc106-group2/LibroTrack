<?php
namespace App\Livewire;
use Livewire\Component;
use App\Models\Book;
use App\Models\Member as MemberModel;
use App\Models\Borrowing as BorrowingModel;

class Reports extends Component
{
    public function render()
    {
        return view('livewire.reports', [
            'totalBooks' => Book::count(),
            'totalMembers' => MemberModel::count(),
            'totalBorrowed' => BorrowingModel::where('status','borrowed')->count(),
            'totalReturned' => BorrowingModel::where('status','returned')->count(),
            'totalOverdue' => BorrowingModel::where('status','borrowed')->where('due_date','<', now()->toDateString())->count(),
            'recent' => BorrowingModel::with(['book','member'])->latest()->take(10)->get(),
        ]);
    }
}