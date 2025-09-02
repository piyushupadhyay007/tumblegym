@extends('layouts.app')

@section('title', 'Invoice Dashboard - TumbleGym CRM')

@section('content')
    <div class="container-fluid dashboard-container">
        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- All Invoices Section -->
        <div class="page-header">
            <h3>Invoice</h3>
            <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Invoice
            </a>
        </div>
        <div class="members-table-card">
            <div class="table-header">
                <h4>All Invoices ({{ $invoices->total() }} total)</h4>
                <div class="search-filter table-actions">
                    <form method="GET" action="{{ route('invoices.index') }}" class="d-flex">
                        <div class="search-box">
                            <input type="text" name="search" placeholder="Search by invoice number or client name..."
                                value="{{ request('search') }}">
                            <i class="fas fa-search search-icon"></i>
                        </div>
                        <div class="search-box">
                            <select name="status" class="">
                                <option value="">All Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue
                                </option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled
                                </option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-secondary filter-btn">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary filter-btn">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="members-table">
                    <thead>
                        <tr>
                            <th>INVOICE NO.</th>
                            <th>CLIENT</th>
                            <th>ISSUE DATE</th>
                            <th>DUE DATE</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                            <tr>
                                <td>
                                    <strong>{{ $invoice->invoice_number }}</strong>
                                </td>
                                <td>
                                    <div class="profile-info">
                                        <img src="{{ $invoice->member->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($invoice->member->name ?? '') . '&background=random' }}"
                                            alt="{{ $invoice->member->name ?? '' }}">
                                        <div class="name-email">
                                            <span class="name">{{ $invoice->member->name ?? 'N/A' }}</span>
                                            <span class="email">{{ $invoice->member->email ?? '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') : '-' }}</td>
                                <td>{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y') : '-' }}</td>
                                <td>
                                    <strong>₹{{ number_format($invoice->paid_amount, 2) }}</strong>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $invoice->status }}">
                                        {{ strtoupper($invoice->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-icons">
                                        <a href="{{ route('invoices.show', $invoice) }}" title="View Invoice">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('invoices.edit', $invoice) }}" title="Edit Invoice">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('invoices.destroy', $invoice) }}"
                                            style="display: inline-block;"
                                            onsubmit="return confirm('Are you sure you want to delete this invoice?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: none; border: none; color: inherit;"
                                                title="Delete Invoice">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <!-- Quick Status Update -->
                                        <div class="dropdown" style="display: inline-block;">
                                            <i class="fas fa-ellipsis-v" data-bs-toggle="dropdown" aria-expanded="false"
                                                style="cursor: pointer;" title="More Actions"></i>
                                            <ul class="dropdown-menu">
                                                @if ($invoice->status !== 'paid')
                                                    <li>
                                                        <form method="POST" action="{{ route('invoices.updateStatus', $invoice) }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="paid">
                                                            <button type="submit" class="dropdown-item">Mark as
                                                                Paid</button>
                                                        </form>
                                                    </li>
                                                @endif
                                                @if ($invoice->status !== 'sent')
                                                    <li>
                                                        <form method="POST" action="{{ route('invoices.updateStatus', $invoice) }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="sent">
                                                            <button type="submit" class="dropdown-item">Mark as
                                                                Sent</button>
                                                        </form>
                                                    </li>
                                                @endif
                                                @if ($invoice->status !== 'cancelled')
                                                    <li>
                                                        <form method="POST" action="{{ route('invoices.updateStatus', $invoice) }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" class="dropdown-item">Cancel
                                                                Invoice</button>
                                                        </form>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-file-invoice fa-3x mb-3"></i>
                                        <p>No invoices found</p>
                                        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Create Your First Invoice
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


             <!-- Pagination -->
    @if ($invoices->count() > 0)
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-end gap-3 p-3 bg-dark text-light rounded shadow-sm">

            <!-- Items Per Page Dropdown -->
            <div class="d-flex align-items-center mb-2 mb-sm-0">
                <label for="perPage" class="me-2 small">Items per page:</label>
                <form method="GET" action="{{ route('invoices.index') }}">
                    <select id="perPage" name="per_page" onchange="this.form.submit()"
                        class="form-select form-select-sm bg-secondary text-light border-0">
                        <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </form>
            </div>

            <!-- Showing X–Y of Z -->
            <div class="small">
                {{ $invoices->firstItem() }} - {{ $invoices->lastItem() }} of {{ $invoices->total() }}
            </div>

            <!-- Pagination Controls -->
            <div class="d-flex align-items-center mt-2 mt-sm-0">
                @if ($invoices->onFirstPage())
                    <span class="px-2 text-secondary">‹</span>
                @else
                    <a href="{{ $invoices->previousPageUrl() }}" class="px-2 text-light text-decoration-none">‹</a>
                @endif

                @if ($invoices->hasMorePages())
                    <a href="{{ $invoices->nextPageUrl() }}" class="px-2 text-light text-decoration-none">›</a>
                @else
                    <span class="px-2 text-secondary">›</span>
                @endif
            </div>

        </div>
        @endif

        </div>

        <!-- Summary Stats -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['total_invoices'] ?? 0 }}</div>
                    <div class="stat-label">Total Invoices</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">₹{{ number_format($stats['total_amount'] ?? 0, 2) }}</div>
                    <div class="stat-label">Total Amount</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['paid_invoices'] ?? 0 }}</div>
                    <div class="stat-label">Paid Invoices</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['pending_invoices'] ?? 0 }}</div>
                    <div class="stat-label">Pending Invoices</div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Additional styles for invoice status badges */
        .status-draft {
            background-color: rgba(108, 117, 125, 0.2);
            color: #6c757d;
        }

        .status-sent {
            background-color: rgba(13, 202, 240, 0.2);
            color: #0dcaf0;
        }

        .status-paid {
            background-color: rgba(25, 135, 84, 0.2);
            color: #198754;
        }

        .status-overdue {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }

        .status-cancelled {
            background-color: rgba(108, 117, 125, 0.2);
            color: #6c757d;
        }

        /* Stats cards */
        .stat-card {
            background-color: #161b22;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #30363d;
            margin-bottom: 20px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #388bfd;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #8b949e;
            text-transform: uppercase;
        }

        /* Action icons spacing */
        .action-icons i {
            margin: 0 8px;
            cursor: pointer;
            color: #c9d1d9;
            transition: color 0.2s ease;
            font-size: 1.1rem;
        }

        .action-icons i:hover {
            color: #388bfd;
        }

        /* Dropdown menu dark theme */
        .dropdown-menu {
            background-color: #161b22;
            border: 1px solid #30363d;
        }

        .dropdown-item {
            color: #c9d1d9;
        }

        .dropdown-item:hover {
            background-color: #21262d;
            color: #388bfd;
        }

        /* Search form improvements */
        .search-filter .form-control {
            min-width: 200px;
        }

        .search-filter .d-flex {
            flex-wrap: wrap;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .search-filter .d-flex {
                flex-direction: column;
            }

            .search-filter .form-control {
                min-width: auto;
                width: 100%;
            }

            .invoices-header {
                flex-direction: column;
                gap: 15px;
            }

            .invoices-sub-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
@endsection
