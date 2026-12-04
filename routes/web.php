<?php

use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware(['auth'])->group(function () {
    // Enter your routes here:

    Route::livewire('/', 'home')->name('home');
    Route::get('/books', function () {
    $books = \App\Models\Book::all();
    return view('books', compact('books'));
})->name('books');
    Route::get('/books/create', function () {
        return view('books-create');
    });

       Route::post('/books', function () {
        \App\Models\Book::create(request()->validate([
            'title' => 'required',
            'author' => 'required',
            'category' => 'nullable',
            'status' => 'nullable',
        ]));
        return redirect('/books');
    })->name('books.store');

    Route::get('/books/{book}/edit', function (\App\Models\Book $book) {
        return view('books-edit', compact('book'));
    })->name('books.edit');

    Route::put('/books/{book}', function (\App\Models\Book $book) {
        $book->update(request()->validate([
            'title' => 'required',
            'author' => 'required',
            'category' => 'nullable',
            'status' => 'nullable',
        ]));
        return redirect('/books');
    })->name('books.update');
});
    Route::get('/books/{book}', function (\App\Models\Book $book) {
        return view('books-show', compact('book'));
    })->name('books.show');
Route::livewire('/borrowing', 'borrowing')->name('borrowing');
Route::livewire('/members', 'members')->name('members');
Route::livewire('/overdue', 'overdue')->name('overdue');
Route::livewire('/reports', 'reports')->name('reports');
