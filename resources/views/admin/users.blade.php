<x-app-layout>
    <div class="container-fluid py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1 text-white">User Management</h1>
                        <p class="text-white-50 mb-0">Manage all users, vendors, customers, and riders</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-1"></i>Create User
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
                            <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Filter Tabs -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body p-0">
                        <ul class="nav nav-tabs nav-fill" id="userTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ !request('role') ? 'active' : '' }}" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                                    <i class="fas fa-users me-2"></i>All Users
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ request('role') === 'admin' ? 'active' : '' }}" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab">
                                    <i class="fas fa-crown me-2"></i>Admins
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ request('role') === 'vendor' ? 'active' : '' }}" id="vendor-tab" data-bs-toggle="tab" data-bs-target="#vendor" type="button" role="tab">
                                    <i class="fas fa-store me-2"></i>Vendors
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ request('role') === 'customer' ? 'active' : '' }}" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer" type="button" role="tab">
                                    <i class="fas fa-user-friends me-2"></i>Customers
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ request('role') === 'rider' ? 'active' : '' }}" id="rider-tab" data-bs-toggle="tab" data-bs-target="#rider" type="button" role="tab">
                                    <i class="fas fa-motorcycle me-2"></i>Riders
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-primary text-white" style="background: linear-gradient(45deg, #007bff, #0056b3);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-users me-2"></i>
                            @if(request('role'))
                                {{ ucfirst(request('role')) }}s
                            @else
                                All Users
                            @endif
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-hashtag text-muted me-1"></i>ID</th>
                                        <th><i class="fas fa-user text-muted me-1"></i>Name</th>
                                        <th><i class="fas fa-envelope text-muted me-1"></i>Email</th>
                                        <th><i class="fas fa-user-tag text-muted me-1"></i>Role</th>
                                        <th><i class="fas fa-info-circle text-muted me-1"></i>Status</th>
                                        <th><i class="fas fa-calendar text-muted me-1"></i>Joined</th>
                                        <th><i class="fas fa-cogs text-muted me-1"></i>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $user)
                                        <tr class="align-middle">
                                            <td class="fw-bold">#{{ $user->id }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($user->profile_picture)
                                                        <img src="{{ $user->profile_picture }}" alt="Profile" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                                    @else
                                                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3 text-white" style="width: 40px; height: 40px; font-size: 1rem;">
                                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="fw-semibold">{{ $user->name }}</div>
                                                        @if($user->phone)
                                                            <small class="text-muted">{{ $user->phone }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'vendor' ? 'success' : ($user->role === 'rider' ? 'warning' : 'info')) }} px-3 py-2">
                                                    <i class="fas fa-{{ $user->role === 'admin' ? 'crown' : ($user->role === 'vendor' ? 'store' : ($user->role === 'rider' ? 'motorcycle' : 'user')) }} me-1"></i>
                                                    {{ ucfirst($user->role) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($user->role === 'vendor' && $user->vendor)
                                                    <span class="badge bg-{{ $user->vendor->status === 'approved' ? 'success' : ($user->vendor->status === 'pending' ? 'warning' : 'danger') }} px-3 py-2">
                                                        <i class="fas fa-circle me-1" style="font-size: 0.6em;"></i>{{ ucfirst($user->vendor->status) }}
                                                    </span>
                                                @elseif($user->role === 'rider' && $user->rider)
                                                    <span class="badge bg-{{ $user->rider->status === 'approved' ? 'success' : ($user->rider->status === 'pending' ? 'warning' : 'danger') }} px-3 py-2">
                                                        <i class="fas fa-circle me-1" style="font-size: 0.6em;"></i>{{ ucfirst($user->rider->status) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-success px-3 py-2">
                                                        <i class="fas fa-check-circle me-1"></i>Active
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @if($user->role === 'vendor' && $user->vendor && $user->vendor->status === 'pending')
                                                        <form method="POST" action="{{ route('admin.approve.vendor', $user->vendor->id) }}" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-success btn-sm" title="Approve Vendor">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @elseif($user->role === 'rider' && $user->rider && $user->rider->status === 'pending')
                                                        <form method="POST" action="{{ route('admin.approve.rider', $user->rider->id) }}" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-success btn-sm" title="Approve Rider">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-primary btn-sm" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm" title="Edit User">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @if($user->role !== 'admin')
                                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete User">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <i class="fas fa-users text-muted mb-3" style="font-size: 3rem;"></i>
                                                <h6 class="text-muted mb-1">No Users Found</h6>
                                                <p class="text-muted small mb-0">Users will appear here once registered</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($users->hasPages())
                        <div class="card-footer bg-light">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- User Details Modal -->
        <div class="modal fade" id="userDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-gradient-primary text-white">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-user me-2"></i>User Details
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="userDetailsContent">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab navigation with URL parameters
        document.querySelectorAll('#userTabs .nav-link').forEach(tab => {
            tab.addEventListener('click', function() {
                const role = this.id.replace('-tab', '');
                const url = new URL(window.location);
                if (role === 'all') {
                    url.searchParams.delete('role');
                } else {
                    url.searchParams.set('role', role);
                }
                window.location.href = url.toString();
            });
        });


    </script>
</x-app-layout>
