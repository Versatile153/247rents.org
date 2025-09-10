@if ($users->isNotEmpty())
    <div class="grid-container">
        <div class="grid-header">
            <div>Surname</div>
            <div>Email</div>
            <div>Status</div>
            <div>Created At</div>
            <div>Actions</div>
        </div>
        <div class="grid-body">
            @foreach ($users as $user)
                <div class="grid-row">
                    <div data-label="Surname">{{ $user->surname ?? $user->name }}</div>
                    <div data-label="Email">{{ $user->email }}</div>
                    <div data-label="Status">{{ $user->active ? 'Active' : 'Inactive' }}</div>
                    <div data-label="Created At">{{ \Carbon\Carbon::parse($user->created_at)->format('M j, Y, g:i A') }}</div>
                    <div data-label="Actions" class="flex flex-col sm:flex-row gap-2">
                        <button class="btn btn-danger w-full sm:w-auto text-[clamp(0.75rem,2vw,0.85rem)]" 
                                onclick="confirmDelete({{ $user->id }})" 
                                aria-label="Delete user {{ $user->surname ?? $user->name }}"
                                @if($user->id === auth()->id()) disabled @endif>
                            <i class="fas fa-trash mr-1"></i> Delete
                        </button>
                        <button class="btn {{ $user->active ? 'btn-warning' : 'btn-success' }} w-full sm:w-auto text-[clamp(0.75rem,2vw,0.85rem)]" 
                                onclick="toggleStatus({{ $user->id }}, {{ $user->active ? 'false' : 'true' }})" 
                                aria-label="{{ $user->active ? 'Deactivate' : 'Activate' }} user {{ $user->surname ?? $user->name }}"
                                @if($user->id === auth()->id()) disabled @endif>
                            <i class="fas {{ $user->active ? 'fa-user-slash' : 'fa-user-check' }} mr-1"></i> 
                            {{ $user->active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="pagination mt-3 sm:mt-4">
        {{ $users->appends(['search' => request('search')])->links() }}
    </div>
@else
    <p class="text-gray-600 text-[clamp(0.85rem,2.5vw,0.95rem)] text-center">No users found.</p>
@endif