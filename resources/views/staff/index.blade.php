@extends('layouts.app')
@section('title', 'Staff')
@section('content')

    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('staff.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Staff
        </a>
    </div>

    <!-- Metric Cards -->
    <div class="metric-cards-container">
        <div class="metric-card">
            <div class="title">Total Staff</div>
            <div class="value"><?php echo count($staff); ?></div>
            <div class="change positive"><i class="fas fa-caret-up"></i> +2 last month</div>
        </div>
        <div class="metric-card">
            <div class="title">Active Staff</div>
            <div class="value"><?php echo count($staff); ?></div>
            <div class="change positive"><i class="fas fa-caret-up"></i> +2 last month</div>
        </div>
        <div class="metric-card">
            <div class="title">Staff turnover</div>
            <div class="value"><?php echo count($staff); ?></div>
            <div class="change positive"><i class="fas fa-caret-up"></i> +2 last month</div>
        </div>
        <div class="metric-card">
            <div class="title">New hires</div>
            <div class="value"><?php echo count($staff); ?></div>
            <div class="change positive"><i class="fas fa-caret-up"></i> +2 last month</div>
        </div>
    </div>

    <!-- Members Table Section -->
    <div class="members-table-card">
        <div class="table-header">
            <h5>All Staff</h5>
            <div class="table-actions">
                <form method="GET" action="{{ route('staff.index') }}" class="d-flex flex-wrap gap-4 items-end">
                    <div class="search-box">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Search by name, email or phone">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    <button type="submit" class="filter-btn"><i class="fas fa-filter"></i> Search</button>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="members-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Last Activity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $member)
                        <tr>
                            <td data-label="Name" class="member-name-cell">
                                <div class="member-info">
                                    @if ($member->profile_image)
                                        <img src=""
                                            onerror="this.src='https://placehold.co/40x40/161b22/e6edf3?text=Error'"
                                            alt="Profile Picture">
                                    @endif

                                    <div>
                                        <div class="member-name">{{ $member->name }}</div>
                                        <div class="member-email">{{ $member->email }}</div>
                                        @if ($member->phone)
                                            <div class="text-sm text-gray-400">{{ $member->phone }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="Membership Type"> {{ $member->role }}</td>
                            <td data-label="Last Activity">
                                {{ $member->last_activity ? $member->last_activity->diffForHumans() : 'Never' }}</td>
                            <td data-label="Status"><span class="status-badge active">{{ $member->status }}</span></td>
                            <td data-label="Action"><a href="{{ route('staff.show', $member) }}" class="action-btn">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                <i class="fas fa-user fa-3x mb-3"></i>
                                <p class="text-lg font-medium">No members found</p>
                                <p class="text-sm">Get started by adding your first member.</p>
                                <a href="{{ route('staff.create') }}"
                                    class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-medium">
                                    Add Member
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    <!-- Pagination -->
    @if ($staff->count() > 0)
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-end gap-3 p-3 bg-dark text-light rounded shadow-sm">

            <!-- Items Per Page Dropdown -->
            <div class="d-flex align-items-center mb-2 mb-sm-0">
                <label for="perPage" class="me-2 small">Items per page:</label>
                <form method="GET" action="{{ route('staff.index') }}">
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
                {{ $staff->firstItem() }} - {{ $staff->lastItem() }} of {{ $staff->total() }}
            </div>

            <!-- Pagination Controls -->
            <div class="d-flex align-items-center mt-2 mt-sm-0">
                @if ($staff->onFirstPage())
                    <span class="px-2 text-secondary">‹Prev</span>
                @else
                    <a href="{{ $staff->previousPageUrl() }}" class="px-2 text-light text-decoration-none">‹</a>
                @endif

                @if ($staff->hasMorePages())
                    <a href="{{ $staff->nextPageUrl() }}" class="px-2 text-light text-decoration-none">›Next</a>
                @else
                    <span class="px-2 text-secondary">›</span>
                @endif
            </div>

        </div>
        @endif
    </div>
    <script>
        window.addEventListener("beforeunload", function() {
            localStorage.setItem("scrollPos", window.scrollY);
        });

        window.addEventListener("load", function() {
            if (localStorage.getItem("scrollPos") !== null) {
                window.scrollTo(0, localStorage.getItem("scrollPos"));
                localStorage.removeItem("scrollPos");
            }
        });
    </script>

@endsection
