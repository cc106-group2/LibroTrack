<?php
namespace App\Livewire;
use Livewire\Component;
use App\Models\Borrowing as BorrowingModel;

class Overdue extends Component
{
    public function render()
    {
        return view('livewire.overdue', [
            'overdues' => BorrowingModel::with(['book','member'])
                ->where('status', 'borrowed')
                ->where('due_date', '<', now()->toDateString())
                ->latest()->get(),
        ]);
    }
}