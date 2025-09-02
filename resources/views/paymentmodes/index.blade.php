@extends('layouts.app')
@section('title', 'Payment Mode')
@section('content')

    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('paymentmodes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add payment mode
        </a>
    </div>

    <!-- Members Table Section -->
    <div class="members-table-card">
        <div class="table-header">
            <h5>All payment mode</h5>
            <div class="table-actions">
                <form method="GET" action="{{ route('paymentmodes.index') }}" class="d-flex flex-wrap gap-4 items-end">
                    <div class="search-box">
                        <input type="text" placeholder="Search paymentmode...">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    <button class="filter-btn"><i class="fas fa-filter"></i> Filter</button>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="members-table">
                <thead>
                    <tr>
                        <th>Payment mode</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paymentmodes as $paymentmode)
                        <tr>
                            <td data-label="Name" class="member-name-cell">
                                <div class="member-info">
                                    <div>
                                        <div class="member-name">{{ $paymentmode->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Action">
                                <div class="action-icons">
                                    <a href="{{ route('paymentmodes.edit', ['paymentmode' => $paymentmode]) }}" title="Edit payment mode">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('paymentmodes.destroy', ['paymentmode' => $paymentmode]) }}"
                                        style="display: inline-block;"
                                        onsubmit="return confirm('Are you sure you want to delete this payment mode?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: inherit;"
                                            title="Delete paymen tmode">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                <i class="fas fa-file-invoice fa-3x mb-3"></i>
                                <p class="text-lg font-medium">No payment mode found</p>
                                <p class="text-sm">Get started by adding your first payment mode.</p>
                                <a href="{{ route('paymentmodes.create') }}"
                                    class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-medium">
                                    Add paymentmode
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($paymentmodes->hasPages())
            <div class="pagination-container">
                {{ $paymentmodes->links() }}
            </div>
        @endif
        <!-- Pagination -->
        <div class="pagination-container" style="display:none">
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-custom">
                    <li class="page-item"><a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">...</a></li>
                    <li class="page-item"><a class="page-link" href="#">9</a></li>
                    <li class="page-item"><a class="page-link" href="#">10</a></li>
                    <li class="page-item"><a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

@endsection
