@extends('layouts.app')
@section('title', 'Franchise')
@section('content')

    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('franchise.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Franchise
        </a>
    </div>

    <!-- Metric Cards -->
    <div class="metric-cards-container">
        <div class="metric-card">
            <div class="title">Total Franchises</div>
            <div class="value"><?php echo count($franchises); ?></div>
            {{-- <div class="change positive"><i class="fas fa-caret-up"></i> +2 last month</div> --}}
        </div>
        <div class="metric-card">
            <div class="title">Total Member Growth</div>
            <div class="value"><?php echo count($franchises); ?></div>
            {{-- <div class="change positive"><i class="fas fa-caret-up"></i> +2 last month</div> --}}
        </div>
        <div class="metric-card">
            <div class="title">Staff </div>
            <div class="value"><?php echo count($franchises); ?></div>
            {{-- <div class="change positive"><i class="fas fa-caret-up"></i> +2 last month</div> --}}
        </div>

    </div>

    <!-- Members Table Section -->
    <div class="members-table-card">
        <div class="table-header">
            <h5>All Franchise</h5>
            <div class="table-actions">
                <form method="GET" action="{{ route('franchise.index') }}" class="d-flex flex-wrap gap-4 items-end">
                    <div class="search-box">
                        <input type="text" placeholder="Search members..." name="search">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    <button type="submit" class="filter-btn"><i class="fas fa-filter"></i> Filter</button>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="members-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Staff</th>
                        <th>Opening</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($franchises as $franchise)
                        <tr>
                            <td data-label="Name" class="member-name-cell">
                                <div class="member-info">

                                    <div>
                                        <div class="member-name">{{ $franchise->name }}</div>

                                    </div>
                                </div>
                            </td>
                            <td data-label="Membership Type"> {{ $franchise->email }}</td>
                            <td data-label="Membership Type"> {{ $franchise->address }}</td>
                            <td data-label="Last Activity">{{ $franchise->user->count() }}</td>
                            <td data-label="Status"><span class="status-badge active">{{ $franchise->opening_date }}</span>
                            </td>
                            <td data-label="Action">
                                <div class="action-icons">
                                    <a href="{{ route('franchise.show', $franchise) }}" title="View Franchise">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('franchise.edit', $franchise) }}" title="Edit Franchise">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('franchise.destroy', $franchise) }}"
                                        style="display: inline-block;"
                                        onsubmit="return confirm('Are you sure you want to delete this franchise?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: inherit;"
                                            title="Delete Franchise">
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
                                <p class="text-lg font-medium">No members found</p>
                                <p class="text-sm">Get started by adding your first member.</p>
                                <a href="{{ route('franchise.create') }}"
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
    @if ($franchises->count() > 0)
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-end gap-3 p-3 bg-dark text-light rounded shadow-sm">

            <!-- Items Per Page Dropdown -->
            <div class="d-flex align-items-center mb-2 mb-sm-0">
                <label for="perPage" class="me-2 small">Items per page:</label>
                <form method="GET" action="{{ route('franchise.index') }}">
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
                {{ $franchises->firstItem() }} - {{ $franchises->lastItem() }} of {{ $franchises->total() }}
            </div>

            <!-- Pagination Controls -->
            <div class="d-flex align-items-center mt-2 mt-sm-0">
                @if ($franchises->onFirstPage())
                    <span class="px-2 text-secondary">‹Prev</span>
                @else
                    <a href="{{ $franchises->previousPageUrl() }}" class="px-2 text-light text-decoration-none">‹</a>
                @endif

                @if ($franchises->hasMorePages())
                    <a href="{{ $franchises->nextPageUrl() }}" class="px-2 text-light text-decoration-none">›Next</a>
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
