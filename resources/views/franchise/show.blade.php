@extends('layouts.app')

@section('title', 'Franchise Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-child me-2"></i>{{ $franchise->name }}
                    </h3>
                    <div class="btn-group">
                        <a href="{{route('franchise.edit',['franchise' => $franchise])}}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('franchise.index') }}" class="btn btn-secondary">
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
                                        <i class="fas fa-child me-2"></i>Franchise Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($franchise->profile_image)
                                        <div class="text-center mb-3">
                                            <img src="{{ $franchise->profile_image }}"
                                                 alt="{{ $franchise->name }}"
                                                 class="rounded-circle mb-2"
                                                 width="120" height="120" style="object-fit: cover;">
                                        </div>
                                    @endif

                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold">Full Name:</td>
                                            <td>{{ $franchise->name }}</td>
                                        </tr>
                                          <tr>
                                            <td class="fw-bold">Email:</td>
                                            <td>{{ $franchise->email }}</td>
                                        </tr>
                                          <tr>
                                            <td class="fw-bold">Phone:</td>
                                            <td>{{ $franchise->phone }}</td>
                                        </tr>

                                       <!-- <tr>
                                            <td class="fw-bold">Date of Birth:</td>
                                            <td>{{ $franchise->date_of_birth }}</td>
                                        </tr>-->

                                        <tr>
                                            <td class="fw-bold">Emergency Contact no:</td>
                                            <td>{{ $franchise->emergency_contact_phone }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gender:</td>
                                            <td>{{ ucfirst($franchise->gender) }}</td>
                                        </tr>

                                          <tr>
                                            <td class="fw-bold">Address:</td>
                                            <td>{{ $franchise->address }}</td>
                                        </tr>

                                        <tr>
                                            <td class="fw-bold">Member Since:</td>
                                            <td>{{ $franchise->created_at }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>




                        </div>
                    </div>

                     <div class="card-body">
                    <div class="row">
               <div class="col-md-12 mb-4">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-child me-2"></i>Franchise Detail
                                    </h5>
                                </div>
                                <div class="card-body">


                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold">Address:</td>
                                            <td>{{ $franchise->f_address }}</td>
                                        </tr>
                                          <tr>
                                            <td class="fw-bold">Date of Registration:</td>
                                            <td>{{ $franchise->date_of_registration }}</td>
                                        </tr>
                                          <tr>
                                            <td class="fw-bold">Opening Date:</td>
                                            <td>{{ $franchise->opening_date }}</td>
                                        </tr>

                                        <tr>
                                            <td class="fw-bold">Working Hour:</td>
                                            <td>{{ $franchise->working_hour_from }} - {{ $franchise->working_hour_to }}</td>
                                        </tr>


                                    </table>
                                </div>
                            </div>
                        </div>
                </div>
</div>
            </div>
        </div>
    </div>
</div>
@endsection
