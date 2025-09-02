@extends('layouts.app')
@section('title', 'Sales report')
@section('content')

    <style>
        .form-control {
            widows: 50% !important;
        }
    </style>
    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
    </div>
<div class="members-table-card mt-4">
            <form action="{{ route('export.enrollment') }}" method="GET" class="form-card">
                @csrf
                <h3 class="text-lg font-semibold mb-4 text-blue-400">Generate Sales Report</h3>

                <div class="form-grid align-items-end"
                    style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 20px;">

                    <!-- Start Date -->
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" required>
                        @error('start_date')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- End Date -->
                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" required>
                        @error('end_date')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Download Button -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-file-excel"></i> Download
                        </button>
                    </div>
                </div>
            </form>
        </div>
    <!-- Members Table Section -->
    <div class="members-table-card">
        <div class="table-header">
            <h5></h5>
            <div class="table-actions">
                <form method="GET" action="{{ route('balance_report') }}" class="d-flex flex-wrap gap-4 items-end">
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
                        <th></th>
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
