<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-danger"><h3 class="card-title">Overdue Books</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Book</th><th>Member</th><th>Borrow Date</th><th>Due Date</th><th>Days Late</th></tr></thead>
                <tbody>
                    @forelse($overdues as $o)
                    <tr>
                        <td>{{ $o->book->title ?? '-' }}</td>
                        <td>{{ $o->member->name ?? '-' }}</td>
                        <td>{{ $o->borrowed_date }}</td>
                        <td>{{ $o->due_date }}</td>
                        <td class="text-danger font-weight-bold">{{ \Carbon\Carbon::parse($o->due_date)->diffInDays(now()) }} days</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No overdue books. Good!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>