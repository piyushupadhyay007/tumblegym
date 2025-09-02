@extends('layouts.app')
@section('title', 'Collection report')
@section('content')

    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
    </div>

    <!-- Members Table Section -->
    <div class="members-table-card">
        <div class="table-header">
            <h5></h5>
            <div class="table-actions">
                <form method="GET" action="{{ route('collection_report') }}" class="d-flex flex-wrap gap-4 items-end">
                    <div class="search-box">
                        <input type="text" placeholder="Search report...">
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
                        <th></th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-file-invoice fa-3x mb-3"></i>
                            <p class="text-lg font-medium">No Data found</p>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        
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
