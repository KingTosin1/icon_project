<x-app-layout>
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1">Withdrawals Management</h1>
                        <p class="text-muted mb-0">Process vendor and rider withdrawal requests</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Withdrawals Table -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Role</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Requested At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($withdrawals ?? [] as $withdrawal)
                                        <tr>
                                            <td>{{ $withdrawal->id }}</td>
                                            <td>{{ $withdrawal->user->name }}</td>
                                            <td>
                                                <span class="badge bg-{{ $withdrawal->role === 'vendor' ? 'primary' : 'info' }}">
                                                    {{ ucfirst($withdrawal->role) }}
                                                </span>
                                            </td>
                                            <td>₦{{ number_format($withdrawal->amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $withdrawal->status === 'processed' ? 'success' : ($withdrawal->status === 'pending' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($withdrawal->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $withdrawal->created_at->format('M d, Y H:i') }}</td>
                                            <td>
                                                @if($withdrawal->status === 'pending')
                                                    <form method="POST" action="{{ route('admin.withdrawals.process', $withdrawal->id) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success">
                                                            <i class="fas fa-check me-1"></i>Process
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">Processed</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-money-bill-wave text-muted mb-2" style="font-size: 2rem;"></i>
                                                <p class="text-muted mb-0">No withdrawal requests found</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        @if(isset($withdrawals) && $withdrawals->hasPages())
            <div class="row mt-4">
                <div class="col-12">
                    {{ $withdrawals->links() }}
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
