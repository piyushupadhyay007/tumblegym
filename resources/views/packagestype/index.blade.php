@extends('layouts.app')
@section('title', 'Packages type')
@section('content')

    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('packagetype.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add package type
        </a>
    </div>

    <!-- Members Table Section -->
    <div class="members-table-card">
        <div class="table-header">
            <h5>All package type</h5>
            <div class="table-actions">
                <form method="GET" action="{{ route('packagetype.index') }}" class="d-flex flex-wrap gap-4 items-end">
                    <div class="search-box">
                        <input type="text" placeholder="Search package type...">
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
                        <th>Name</th>
                        <th>Packages</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packagestype as $package)
                        <tr>
                            <td data-label="Name" class="member-name-cell">
                                <div class="member-info">
                                    <div>
                                        <div class="member-name">{{ $package->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Status">{{ $package->packages->count() }}</td>
                            <td data-label="Action">
                                <div class="action-icons">
                                    <a href="{{ route('packagetype.edit', $package->id) }}" title="Edit package">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('packagetype.destroy', $package) }}"
                                        style="display: inline-block;"
                                        onsubmit="return confirm('Are you sure you want to delete this package?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: inherit;"
                                            title="Delete Package type">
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
                                <p class="text-lg font-medium">No package type found</p>
                                <p class="text-sm">Get started by adding your first package.</p>
                                <a href="{{ route('packagetype.create') }}"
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
        @if ($packagestype->hasPages())
            <div class="pagination-container">
                {{ $packagestype->links('pagination::bootstrap-4')}}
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
