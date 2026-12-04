<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Book;

class Home extends Component
{
    public function render()
    {
        return view('livewire.home', [
            'totalBooks' => Book::count(),
            'availableBooks' => Book::where('status', 'Available')->count(),
            'borrowedBooks' => Book::where('status', 'Borrowed')->count(),
            'latestBooks' => Book::latest()->take(5)->get(),
        ]);
    }
}