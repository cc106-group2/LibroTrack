<div class="container-fluid">
    @if(session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Borrow a Book</h3></div>
        <form wire:submit.prevent="borrow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label>Book (Available only)</label>
                        <select wire:model="book_id" class="form-control" required>
                            <option value="">-- Select Book --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}">{{ $book->title }} - {{ $book->author }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Member</label>
                        <select wire:model="member_id" class="form-control" required>
                            <option value="">-- Select Member --</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Borrowed Date</label>
                        <input type="date" wire:model="borrowed_date" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Due Date</label>
                        <input type="date" wire:model="due_date" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Borrow Book</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Borrowing Records</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Book</th><th>Member</th><th>Borrowed</th><th>Due</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr>
                        <td>{{ $b->book->title ?? 'Deleted' }}</td>
                        <td>{{ $b->member->name ?? 'Deleted' }}</td>
                        <td>{{ $b->borrowed_date }}</td>
                        <td>{{ $b->due_date }}</td>
                        <td>
                            @if($b->status == 'borrowed')
                                <span class="badge badge-warning">Borrowed</span>
                            @else
                                <span class="badge badge-success">Returned</span>
                            @endif
                        </td>
                        <td>
                            @if($b->status == 'borrowed')
                                <button wire:click="returnBook({{ $b->id }})" class="btn btn-sm btn-success">Return</button>
                            @else
                                {{ $b->returned_date }}
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">No borrowing records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>