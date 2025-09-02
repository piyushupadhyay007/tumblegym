@extends('layouts.app')
@section('title', 'Packages')
@section('content')

    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('packages.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add package
        </a>
    </div>

    <!-- Members Table Section -->
    <div class="members-table-card">
        <div class="table-header">
            <h5>All packages</h5>
            <div class="table-actions">
                <form method="GET" action="{{ route('packages.index') }}"
                    class="d-flex flex-wrap gap-4 items-end">
                    <div class="search-box">
                        <input type="text" placeholder="Search packages..." name="search">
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
                        <th>Duration</th>
                        <th>Session</th>
                        <th>Start date</th>
                        <th>End date</th>
                        <th>Fees</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $package)
                        <tr>
                            <td data-label="Name" class="member-name-cell">
                                <div class="member-info">
                                    <div>
                                        <div class="member-name">{{ $package->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Status">{{ $package->duration }}</td>
                            <td data-label="Status">{{ $package->session }}</td>
                            <td data-label="Status">{{ $package->start_date }}</td>
                            <td data-label="Status">{{ $package->end_date }}</td>
                            <td data-label="Status">{{ $package->fees }}</td>
                            <td data-label="Action">
                                <div class="action-icons">
                                    <a href="{{ route('packages.edit', ['package' => $package]) }}" title="Edit package">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('packages.destroy', ['package' => $package]) }}"
                                        style="display: inline-block;"
                                        onsubmit="return confirm('Are you sure you want to delete this package?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: inherit;"
                                            title="Delete Package">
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
                                <p class="text-lg font-medium">No packages found</p>
                                <p class="text-sm">Get started by adding your first package.</p>
                                <a href="{{ route('packages.create') }}"
                                    class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-medium">
                                    Add package
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
       
    @if ($packages->count() > 0)
        <div
            class="d-flex flex-column flex-sm-row align-items-center justify-content-end gap-3 p-3 bg-dark text-light rounded shadow-sm">

            <!-- Items Per Page Dropdown -->
            <div class="d-flex align-items-center mb-2 mb-sm-0">
                <label for="perPage" class="me-2 small">Items per page:</label>
                <form method="GET" action="{{ route('packages.index') }}">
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
                {{ $packages->firstItem() }} - {{ $packages->lastItem() }} of {{ $packages->total() }}
            </div>

            <!-- Pagination Controls -->
            <div class="d-flex align-items-center mt-2 mt-sm-0">
                @if ($packages->onFirstPage())
                    <span class="px-2 text-secondary">‹Prev</span>
                @else
                    <a href="{{ $packages->previousPageUrl() }}" class="px-2 text-light text-decoration-none">‹</a>
                @endif

                @if ($packages->hasMorePages())
                    <a href="{{ $packages->nextPageUrl() }}" class="px-2 text-light text-decoration-none">›Next</a>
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
