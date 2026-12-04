<div class="container-fluid">
    @if(session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Add Member</h3></div>
        <form wire:submit.prevent="save">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label>Name</label>
                        <input type="text" wire:model="name" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="col-md-4">
                        <label>Email</label>
                        <input type="email" wire:model="email" class="form-control" placeholder="email@example.com" required>
                    </div>
                    <div class="col-md-4">
                        <label>Contact</label>
                        <input type="text" wire:model="contact" class="form-control" placeholder="09xx-xxx-xxxx">
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Add Member</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Members List</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Name</th><th>Email</th><th>Contact</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse($members as $m)
                    <tr>
                        <td>{{ $m->name }}</td>
                        <td>{{ $m->email }}</td>
                        <td>{{ $m->contact }}</td>
                        <td><button wire:click="delete({{ $m->id }})" wire:confirm="Delete this member?" class="btn btn-sm btn-danger">Delete</button></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No members yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>