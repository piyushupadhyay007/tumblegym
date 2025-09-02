@extends('layouts.app')
@section('title', 'Franchise & Staff Birthdays')
@section('content')
    <style>
        .table-bg {
            --bs-table-bg: #161b22;
            
        }
    </style>
    <!-- Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
    </div>

    <!-- Tabs for Franchise and Staff -->
    <ul class="nav nav-tabs" id="birthdayTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="franchise-tab" data-bs-toggle="tab" href="#franchise" role="tab"
                aria-controls="franchise" aria-selected="true">
                <i class="fas fa-store"></i> Franchises
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="staff-tab" data-bs-toggle="tab" href="#staff" role="tab" aria-controls="staff"
                aria-selected="false">
                <i class="fas fa-users"></i> Staff
            </a>
        </li>
    </ul>

    <div class="tab-content mt-4" id="birthdayTabsContent">
        <!-- Franchise Birthdays Tab -->
        <div class="tab-pane fade show active" id="franchise" role="tabpanel" aria-labelledby="franchise-tab">
            <div class="members-table-card">
                <div class="table-header">
                    <h5>Franchise Birthdays</h5>
                    <div class="table-actions">
                        <form method="GET" action="{{ route('birthday.index') }}"
                            class="d-flex flex-wrap gap-4 items-end">
                            <div class="search-box">
                                <input type="text" placeholder="Search franchise members...">
                                <i class="fas fa-search search-icon"></i>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="franchiseTable" class="members-table table table-bordered table-bg">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Birthday</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Franchise Birthdays --}}
                            @foreach ($staffBirthdays as $birthday)
                                <tr>
                                    <td>{{ $birthday->name }}</td>
                                    <td>{{ $birthday->email }}</td>
                                    <td>{{ $birthday->address }}</td>
                                    <td>{{ $birthday->date_of_birth }}</td>
                                    <td> <i class="fas fa-eye"></i>
                                        {{-- <a href="{{ route('birthday.show', $birthday->id) }}" title="View"  @disabled(true)>
                                           
                                        </a> --}}
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Staff Birthdays Tab -->
        <div class="tab-pane fade" id="staff" role="tabpanel" aria-labelledby="staff-tab">
            <div class="members-table-card">
                <div class="table-header">
                    <h5>Staff Birthdays</h5>
                    <div class="table-actions">
                        <form method="GET" action="{{ route('birthday.index') }}"
                            class="d-flex flex-wrap gap-4 items-end">
                            <div class="search-box">
                                <input type="text" placeholder="Search staff...">
                                <i class="fas fa-search search-icon"></i>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="staffTable" class="members-table table table-bordered table-bg">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Designation</th>
                                <th>Birthday</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Staff Birthdays --}}
                            @foreach ($staffBirthdays as $birthday)
                                <tr>
                                    <td>{{ $birthday->name }}</td>
                                    <td>{{ $birthday->email }}</td>
                                    <td>{{ $birthday->address }}</td>
                                    <td>{{ $birthday->date_of_birth }}</td>
                                    <td> <i class="fas fa-eye"></i>
                                        {{-- <a href="{{ route('birthday.show', $birthday->id) }}" title="View" @disabled(true)>
                                           
                                        </a> --}}
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTables
            $('#franchiseTable').DataTable({
                responsive: true,
                pageLength: 10
            });

            $('#staffTable').DataTable({
                responsive: true,
                pageLength: 10
            });
        });
    </script>
@endpush
