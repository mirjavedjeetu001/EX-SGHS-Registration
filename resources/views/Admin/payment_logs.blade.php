@extends('Admin.master')
@section('content')
<style>
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        padding: 20px;
        color: white;
        margin-bottom: 20px;
    }
    .stats-card.success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    .stats-card.failed {
        background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    }
    .stats-card.amount {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .stats-card h3 {
        font-size: 2rem;
        margin-bottom: 5px;
    }
    .stats-card p {
        margin: 0;
        opacity: 0.9;
    }
    .badge-success-custom {
        background-color: #28a745;
        color: white;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
    }
    .badge-failed-custom {
        background-color: #dc3545;
        color: white;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
    }
    .badge-pending-custom {
        background-color: #ffc107;
        color: #333;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
    }
    .filter-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .table-responsive {
        overflow-x: auto;
    }
    .btn-export {
        background: #17a2b8;
        color: white;
        border: none;
    }
    .btn-export:hover {
        background: #138496;
        color: white;
    }
    .gateway-response {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        cursor: pointer;
    }
    .modal-body pre {
        background: #f5f5f5;
        padding: 15px;
        border-radius: 5px;
        overflow-x: auto;
        max-height: 400px;
    }
</style>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="fas fa-history"></i> Payment Logs</h2>
            <p class="text-muted">Track all payment attempts for membership, events, and donations</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <h3>{{ number_format($stats['total']) }}</h3>
                <p><i class="fas fa-list"></i> Total Transactions</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card success">
                <h3>{{ number_format($stats['success']) }}</h3>
                <p><i class="fas fa-check-circle"></i> Successful</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card failed">
                <h3>{{ number_format($stats['failed']) }}</h3>
                <p><i class="fas fa-times-circle"></i> Failed</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card amount">
                <h3>৳{{ number_format($stats['total_amount'], 2) }}</h3>
                <p><i class="fas fa-money-bill"></i> Total Collected</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-section">
        <form method="GET" action="{{ route('admin.payment_logs') }}">
            <div class="row">
                <div class="col-md-2">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Type</label>
                    <select name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="membership" {{ request('type') == 'membership' ? 'selected' : '' }}>Membership</option>
                        <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>Event</option>
                        <option value="donation" {{ request('type') == 'donation' ? 'selected' : '' }}>Donation</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ request('phone') }}" placeholder="Search phone">
                </div>
                <div class="col-md-2">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-2">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
                        <a href="{{ route('admin.payment_logs') }}" class="btn btn-secondary"><i class="fas fa-redo"></i></a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Export Button -->
    <div class="mb-3">
        <a href="{{ route('admin.payment_logs.export', request()->query()) }}" class="btn btn-export">
            <i class="fas fa-download"></i> Export to CSV
        </a>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Order ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Batch</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>SP Message</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $log->order_id ?? 'N/A' }}</td>
                            <td>{{ $log->full_name ?? 'N/A' }}</td>
                            <td>{{ $log->phone_number ?? 'N/A' }}</td>
                            <td>{{ $log->batch ?? 'N/A' }}</td>
                            <td>৳{{ number_format($log->amount ?? 0, 2) }}</td>
                            <td>
                                <span class="badge badge-info">{{ ucfirst($log->payment_type) }}</span>
                            </td>
                            <td>
                                @if($log->payment_status == 'success')
                                    <span class="badge-success-custom">Success</span>
                                @elseif($log->payment_status == 'failed')
                                    <span class="badge-failed-custom">Failed</span>
                                @else
                                    <span class="badge-pending-custom">Pending</span>
                                @endif
                            </td>
                            <td>{{ $log->sp_message ?? 'N/A' }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#detailModal{{ $log->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Detail Modal -->
                        <div class="modal fade" id="detailModal{{ $log->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Payment Details - #{{ $log->id }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Customer Info</h6>
                                                <table class="table table-sm">
                                                    <tr><th>Name:</th><td>{{ $log->full_name ?? 'N/A' }}</td></tr>
                                                    <tr><th>Phone:</th><td>{{ $log->phone_number ?? 'N/A' }}</td></tr>
                                                    <tr><th>Email:</th><td>{{ $log->email ?? 'N/A' }}</td></tr>
                                                    <tr><th>Batch:</th><td>{{ $log->batch ?? 'N/A' }}</td></tr>
                                                    <tr><th>Student ID:</th><td>{{ $log->student_id ?? 'N/A' }}</td></tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Payment Info</h6>
                                                <table class="table table-sm">
                                                    <tr><th>Order ID:</th><td>{{ $log->order_id ?? 'N/A' }}</td></tr>
                                                    <tr><th>Transaction ID:</th><td>{{ $log->transaction_id ?? 'N/A' }}</td></tr>
                                                    <tr><th>Amount:</th><td>৳{{ number_format($log->amount ?? 0, 2) }}</td></tr>
                                                    <tr><th>Type:</th><td>{{ ucfirst($log->payment_type) }}</td></tr>
                                                    <tr><th>Method:</th><td>{{ $log->payment_method ?? 'N/A' }}</td></tr>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <h6>Gateway Response</h6>
                                                <table class="table table-sm">
                                                    <tr><th>SP Code:</th><td>{{ $log->sp_code ?? 'N/A' }}</td></tr>
                                                    <tr><th>SP Message:</th><td>{{ $log->sp_message ?? 'N/A' }}</td></tr>
                                                    <tr><th>Bank Status:</th><td>{{ $log->bank_status ?? 'N/A' }}</td></tr>
                                                    <tr><th>Card Type:</th><td>{{ $log->card_type ?? 'N/A' }}</td></tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Other Info</h6>
                                                <table class="table table-sm">
                                                    <tr><th>IP Address:</th><td>{{ $log->ip_address ?? 'N/A' }}</td></tr>
                                                    <tr><th>Created:</th><td>{{ $log->created_at->format('d M Y H:i:s') }}</td></tr>
                                                </table>
                                            </div>
                                        </div>
                                        @if($log->gateway_response)
                                        <div class="mt-3">
                                            <h6>Raw Gateway Response</h6>
                                            <pre>{{ json_encode(json_decode($log->gateway_response), JSON_PRETTY_PRINT) }}</pre>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No payment logs found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
