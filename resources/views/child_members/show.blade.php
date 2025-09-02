@extends('layouts.app')

@section('title', 'Child Member Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">
                            <i class="fas fa-child me-2"></i>{{ $child_member->full_name }}
                        </h3>
                        <div class="btn-group">
                            <a href="{{ route('child_members.edit', $child_member) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <a href="{{ route('members.child_members.index', ['member' => $child_member->parentMember]) }}"
                                class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to List
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            {{-- Child Information --}}
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-child me-2"></i>Child Information
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($child_member->profile_image)
                                            <div class="text-center mb-3">
                                                <img src="{{ Storage::url($child_member->profile_image) }}"
                                                    alt="{{ $child_member->first_name }} {{ $child_member->last_name }}"
                                                    class="rounded-circle mb-2" width="120" height="120"
                                                    style="object-fit: cover;">
                                            </div>
                                        @endif

                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold">Full Name:</td>
                                                <td>{{ $child_member->full_name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Age:</td>
                                                <td>{{ $child_member->age }} years old</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Date of Birth:</td>
                                                <td>{{ date('F d, Y', strtotime($child_member->date_of_birth)) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Gender:</td>
                                                <td>{{ ucfirst($child_member->gender) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">School:</td>
                                                <td>{{ $child_member->school }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Grade:</td>
                                                <td>{{ $child_member->grade }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Member Since:</td>
                                                <td>{{ $child_member->created_at->format('F d, Y') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- Guardian Information --}}
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-user-shield me-2"></i>Guardian Information
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($child_member->guardian_photo)
                                            <div class="text-center mb-3">
                                                <img src="{{ Storage::url($child_member->guardian_photo) }}"
                                                    alt="{{ $child_member->guardian_first_name }}"
                                                    class="rounded-circle mb-2" width="120" height="120"
                                                    style="object-fit: cover;">
                                            </div>
                                        @endif

                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold">Full Name:</td>
                                                <td>{{ $child_member->guardian_first_name }}
                                                    {{ $child_member->guardian_last_name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Relationship:</td>
                                                <td>{{ ucfirst($child_member->relationship) }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Phone Number:</td>
                                                <td>
                                                    <a href="tel:{{ $child_member->phone_number }}"
                                                        class="text-decoration-none">
                                                        <i class="fas fa-phone me-1"></i>{{ $child_member->phone_number }}
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Emergency Contact:</td>
                                                <td>
                                                    <a href="tel:{{ $child_member->emergency_contact }}"
                                                        class="text-decoration-none text-danger">
                                                        <i
                                                            class="fas fa-exclamation-triangle me-1"></i>{{ $child_member->emergency_contact }}
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Email:</td>
                                                <td>
                                                    <a href="mailto:{{ $child_member->email }}"
                                                        class="text-decoration-none">
                                                        <i class="fas fa-envelope me-1"></i>{{ $child_member->email }}
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Address:</td>
                                                <td>{{ $child_member->address }}</td>
                                            </tr>
                                            @if ($child_member->id_proof)
                                                <tr>
                                                    <td class="fw-bold">ID Proof:</td>
                                                    <td>
                                                        <a href="{{ Storage::url($child_member->id_proof) }}" target="_blank"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-file-alt me-1"></i>View Document
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endif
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
