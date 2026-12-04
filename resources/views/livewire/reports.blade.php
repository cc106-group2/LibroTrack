<div class="container-fluid">
    <div class="row">
        <div class="col-md-2"><div class="small-box bg-info"><div class="inner"><h3>{{ $totalBooks }}</h3><p>Total Books</p></div></div></div>
        <div class="col-md-2"><div class="small-box bg-success"><div class="inner"><h3>{{ $totalMembers }}</h3><p>Total Members</p></div></div></div>
        <div class="col-md-2"><div class="small-box bg-warning"><div class="inner"><h3>{{ $totalBorrowed }}</h3><p>Borrowed</p></div></div></div>
        <div class="col-md-3"><div class="small-box bg-primary"><div class="inner"><h3>{{ $totalReturned }}</h3><p>Returned</p></div></div></div>
        <div class="col-md-3"><div class="small-box bg-danger"><div class="inner"><h3>{{ $totalOverdue }}</h3><p>Overdue</p></div></div></div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title">Recent Borrowings</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Book</th><th>Member</th><th>Borrow Date</th><th>Due Date</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($recent as $r)
                    <tr><td>{{ $r->book->title ?? '-' }}</td><td>{{ $r->member->name ?? '-' }}</td><td>{{ $r->borrowed_date }}</td><td>{{ $r->due_date }}</td><td><span style="background:{{ $r->status=='borrowed' ? '#ffc107' : '#28a745' }}; color:{{ $r->status=='borrowed' ? '#000' : '#fff' }}; padding:3px 10px; border-radius:10px; font-weight:bold;">{{ $r->status }}</span></td>
                    @empty
                    <tr><td colspan="5" class="text-center">No records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>