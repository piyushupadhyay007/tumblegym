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
                        <a href="{{ route('lead.edit', $member->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('lead.index') }}" class="btn btn-secondary">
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
                                        <i class="fas fa-child me-2"></i>Child Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($member->profile_image)
                                        <div class="text-center mb-3">
                                            <img src="{{ $member->profile_image }}"
                                                 alt="{{ $member->name }}"
                                                 class="rounded-circle mb-2"
                                                 width="120" height="120" style="object-fit: cover;">
                                        </div>
                                    @endif

                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold">Full Name:</td>
                                            <td>{{ $member->child_name }}</td>
                                        </tr>
                                          <tr>
                                            <td class="fw-bold">Age:</td>
                                            <td>7 yr</td>
                                        </tr>
                                          <tr>
                                            <td class="fw-bold">Grade:</td>
                                            <td>3rd</td>
                                        </tr>
                                       
                                        <tr>
                                            <td class="fw-bold">Date of Birth:</td>
                                            <td>{{ $member->date_of_birth }}</td>
                                        </tr>
                                          
                                        <tr>
                                            <td class="fw-bold">School:</td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gender:</td>
                                            <td>{{ ucfirst($member->gender) }}</td>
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
                                        <i class="fas fa-child me-2"></i>Guardian Detail
                                    </h5>
                                </div>
                                <div class="card-body">
                                 

                                    <table class="table table-borderless">
                                         <tr>
                                            <td class="fw-bold">Name:</td>
                                            <td>{{ $member->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Email:</td>
                                            <td>{{ $member->email }}</td>
                                        </tr>
                                          <tr>
                                            <td class="fw-bold">Phone:</td>
                                            <td>{{ $member->phone }}</td>
                                        </tr>
                                          <tr>
                                            <td class="fw-bold">Emergency Contact no:</td>
                                            <td>{{ $member->opening_date }}</td>
                                        </tr>
                                       
                                        <tr>
                                            <td class="fw-bold">Address:</td>
                                            <td>{{ $member->address }}</td>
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
