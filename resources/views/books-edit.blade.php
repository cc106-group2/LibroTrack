@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Book</h3>
                </div>
                <div class="card-body">
                    <form action="/books/{{ $book->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
                        </div>
                        <div class="form-group">
                            <label>Author</label>
                            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" name="category" class="form-control" value="{{ $book->category }}">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option {{ $book->status == 'Available' ? 'selected' : '' }}>Available</option>
                                <option {{ $book->status == 'Borrowed' ? 'selected' : '' }}>Borrowed</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning">Update Book</button>
                        <a href="/books" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection