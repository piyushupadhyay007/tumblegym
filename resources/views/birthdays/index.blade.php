@extends('layouts.app')
@section('title', 'Franchise & Child Birthdays')
@section('content')
    <style>
        /* Table Background */
        .table-bg {
            --bs-table-bg: #1e2228;
            --bs-table-striped-bg: #2a2e37;
            --bs-table-hover-bg: #2a2e37;
            color: #ffffff;
            border-color: #333;
        }

        /* Page Header */
        .page-header h4 {
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }

        /* Tabs Styling */
        .nav-tabs .nav-link {
            color: #555;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link.active {
            color: #fff;
            background-color: #007bff;
            border-color: #007bff #007bff #fff;
        }

        /* Card Styling */
        .members-table-card {
            background-color: #1f232b;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .table-header h5 {
            margin: 0;
            color: #fff;
        }

        /* Table Styling */
        table.members-table th {
            background-color: #2c2f38;
            color: #ddd;
            text-transform: uppercase;
            font-weight: 600;
            border-bottom: 2px solid #444;
        }

        table.members-table td {
            vertical-align: middle;
            text-transform: uppercase; /* All data in uppercase */
        }

        table.members-table tbody tr:hover {
            background-color: #2a2e37;
            transition: background-color 0.2s ease;
        }

        /* Empty State */
        .text-center {
            color: #aaa;
            font-style: italic;
        }
    </style>

    <!-- Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
    </div>

    <!-- Tabs for Franchise and Child -->
    <ul class="nav nav-tabs" id="birthdayTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="franchise-tab" data-bs-toggle="tab" href="#franchise" role="tab"
                aria-controls="franchise" aria-selected="true">
                <i class="fas fa-store"></i> Franchise
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="child-tab" data-bs-toggle="tab" href="#child" role="tab"
                aria-controls="child" aria-selected="false">
                <i class="fas fa-child"></i> Child Members
            </a>
        </li>
    </ul>

    <div class="tab-content mt-4" id="birthdayTabsContent">
        <!-- Franchise Birthdays Tab -->
        <div class="tab-pane fade show active" id="franchise" role="tabpanel" aria-labelledby="franchise-tab">
            <div class="members-table-card">
                <div class="table-header">
                    <h5>Franchise Birthdays</h5>
                </div>

                <div class="table-responsive">
                    <table id="franchiseTable" class="members-table table table-bordered table-bg table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Birthday</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($userBirthdays as $user)
                                <tr>
                                    <td>{{ strtoupper($user->name) }}</td>
                                    <td>{{ strtoupper($user->email) }}</td>
                                    <td>{{ strtoupper($user->address) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($user->date_of_birth)->format('d-m-Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No franchise birthdays today.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Child Birthdays Tab -->
        <div class="tab-pane fade" id="child" role="tabpanel" aria-labelledby="child-tab">
            <div class="members-table-card">
                <div class="table-header">
                    <h5>Child Member Birthdays</h5>
                </div>

                <div class="table-responsive">
                    <table id="childTable" class="members-table table table-bordered table-bg table-striped table-hover">
                        <thead>
                            <tr>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Age</th>
                                <th>Date of Birth</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($childBirthdays as $child)
                                <tr>
                                    <td>{{ strtoupper($child->first_name) }}</td>
                                    <td>{{ strtoupper($child->last_name) }}</td>
                                    <td>{{ strtoupper($child->age) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($child->date_of_birth)->format('d-m-Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No child birthdays today.</td>
                                </tr>
                            @endforelse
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
            $('#franchiseTable').DataTable({
                responsive: true,
                pageLength: 10,
                language: {
                    emptyTable: "No franchise birthdays available"
                }
            });

            $('#childTable').DataTable({
                responsive: true,
                pageLength: 10,
                language: {
                    emptyTable: "No child birthdays available"
                }
            });
        });
    </script>
@endpush
