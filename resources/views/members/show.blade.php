@extends('layouts.app')

@section('title', 'Child Member Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">
                            <i class="fas fa-child me-2"></i>{{ $member->name }}
                        </h3>
                        <div class="btn-group">
                            <a href="{{route('members.edit',['member' => $member])}}" class="btn btn-warning">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <a href="{{ route('members.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to List
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-child me-2"></i>Member Information
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($member->profile_image)
                                            <div class="text-center mb-3">
                                                <img src="{{ Storage::url($member->profile_image) }}" alt="{{ $member->name }}"
                                                    class="rounded-circle mb-2" width="120" height="120"
                                                    style="object-fit: cover;">
                                            </div>
                                        @endif

                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold">Full Name:</td>
                                                <td>{{ $member->name }}</td>
                                            </tr>

                                            <tr>
                                                <td class="fw-bold">Date of Birth:</td>
                                                <td>{{ $member->date_of_birth?->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Gender:</td>
                                                <td>{{ ucfirst($member->gender) }}</td>
                                            </tr>

                                            <tr>
                                                <td class="fw-bold">Member Since:</td>
                                                <td>{{ $member->created_at?->format('F d, Y') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-child me-2"></i>Membership Plan
                                        </h5>
                                    </div>
                                    <div class="card-body">


                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold">Membership Type:</td>
                                                <td>{{ $member->membership_type }}</td>
                                            </tr>

                                            <tr>
                                                <td class="fw-bold">Membership Start Date:</td>
                                                <td>{{ $member->membership_start_date->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Membership End Date:</td>
                                                <td>{{ $member->membership_end_date->format('F d, Y') }}</td>
                                            </tr>

                                            <tr>
                                                <td class="fw-bold">Membership Fee:</td>
                                                <td>{{ $member->membership_fee }}</td>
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
