@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Book Details</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr><th>Title</th><td>{{ $book->title }}</td></tr>
                        <tr><th>Author</th><td>{{ $book->author }}</td></tr>
                        <tr><th>Category</th><td>{{ $book->category }}</td></tr>
                        <tr><th>Status</th><td><span class="badge badge-success">{{ $book->status }}</span></td></tr>
                    </table>
                    <a href="/books/{{ $book->id }}/edit" class="btn btn-warning">Edit</a>
                    <a href="/books" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection