@extends('layouts.app')

@section('title', 'Child Member Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">
                            <i class="fas fa-child me-2"></i>{{ $staff->name }}
                        </h3>
                        <div class="btn-group">
                            <a href="{{route('staff.edit',['staff' => $staff])}}" class="btn btn-warning">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <a href="{{ route('staff.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to List
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-12 mb-4">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-child me-2"></i>Staff Information
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($staff->photo)
                                            <div class="text-center mb-3">
                                                <img src="{{ $staff->profile_image }}" alt="{{ $staff->name }}"
                                                    class="rounded-circle mb-2" width="120" height="120"
                                                    style="object-fit: cover;">
                                            </div>
                                        @endif

                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold">Full Name:</td>
                                                <td>{{ $staff->name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Email:</td>
                                                <td>{{ $staff->email }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Phone:</td>
                                                <td>{{ $staff->phone }}</td>
                                            </tr>

                                            <tr>
                                                <td class="fw-bold">Date of Birth:</td>
                                                <td>{{ $staff->date_of_birth }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Gender:</td>
                                                <td>{{ ucfirst($staff->gender) }}</td>
                                            </tr>

                                            <tr>
                                                <td class="fw-bold">Member Since:</td>
                                                <td>{{ $staff->created_at }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>




                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-child me-2"></i>Attendence Log
                                </h5>
                            </div>
                            <div class="table-responsive">
                                <table class="members-table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Checkin Time</th>
                                            <th>Checkout Time</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        <div class="card h-100">

                                            <div class="card-body text-center">
                                                <i class="fas fa-user-times fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">No data available</p>

                                            </div>
                                        </div>



                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
