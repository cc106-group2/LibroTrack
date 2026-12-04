<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ \App\Models\Book::count() }}</h3>
                    <p>Total Books</p>
                </div>
                <div class="icon"><i class="fas fa-book"></i></div>
                <a href="/books" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ \App\Models\Book::where('status', 'Available')->count() }}</h3>
                    <p>Available Books</p>
                </div>
                <div class="icon"><i class="fas fa-book-open"></i></div>
                <a href="/books" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ \App\Models\Book::where('status', 'Borrowed')->count() }}</h3>
                    <p>Borrowed Books</p>
                </div>
                <div class="icon"><i class="fas fa-handshake"></i></div>
                <a href="/books" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ \App\Models\Book::distinct('category')->count('category') }}</h3>
                    <p>Categories</p>
                </div>
                <div class="icon"><i class="fas fa-list"></i></div>
                <a href="/books" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Latest Books</h3></div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach(\App\Models\Book::latest()->take(5)->get() as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->category }}</td>
                                <td><span class="badge badge-success">{{ $book->status }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>