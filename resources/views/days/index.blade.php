@extends('layouts.app')
@section('title', 'Days')
@section('content')

    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('days.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add day
        </a>
    </div>

    <!-- Members Table Section -->
    <div class="members-table-card">
        <div class="table-header">
            <h5>All day</h5>
            <div class="table-actions">
                <form method="GET" action="{{ route('days.index') }}" class="d-flex flex-wrap gap-4 items-end">
                    <div class="search-box">
                        <input type="text" placeholder="Search day...">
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
                        <th>Days</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($days as $day)
                        <tr>
                            <td data-label="Name" class="member-name-cell">
                                <div class="member-info">
                                    <div>
                                        <div class="member-name">{{ $day->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Action">
                                <div class="action-icons">
                                    <a href="{{ route('days.edit', $day) }}" title="Edit day">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('days.destroy', $day) }}"
                                        style="display: inline-block;"
                                        onsubmit="return confirm('Are you sure you want to delete this day?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: inherit;"
                                            title="Delete day">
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
                                <p class="text-lg font-medium">No day found</p>
                                <p class="text-sm">Get started by adding your first day.</p>
                                <a href="{{ route('days.create') }}"
                                    class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-medium">
                                    Add day
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($days->hasPages())
            <div class="pagination-container">
                {{ $days->links() }}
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
