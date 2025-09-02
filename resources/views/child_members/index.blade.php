@extends('layouts.app')

@section('title', 'Child Members')

@section('content')

    <div class="container-fluid">
        <!-- Back Button and Page Title -->
        <div class="page-header-links mb-4">
            <a href="{{ route('members.index') }}" class="btn btn-primary"><i class="fas fa-chevron-left"></i> Back to
                Members</a>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Add Member</h4>
            <div class="type-selector">
                <a href="{{ route('members.create') }}" class="btn btn-primary">
                    <i class="fas fa-user"></i> Adult
                </a>
                <button class="btn btn-dark active"><i class="fas fa-child"></i> Child</button>

            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">
                                <i class="fas fa-child me-2"></i>Child Members
                            </h3>
                            <a href="{{ route('members.child_members.create', ['member' => $member]) }}"
                                class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Add Child Member
                            </a>
                        </div>

                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if ($childMembers->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Photo</th>
                                                <th>Name</th>
                                                <th>Age</th>
                                                <th>Grade</th>
                                                <th>School</th>
                                                <th>Guardian</th>
                                                <th>Contact</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($childMembers as $child)
                                                <tr>
                                                    <td>
                                                        <img src="{{ Storage::url($child->profile_image) }}"
                                                            alt="{{ $child->first_name }} {{ $child->last_name }}"
                                                            class="rounded-circle" width="50" height="50"
                                                            style="object-fit: cover;">
                                                    </td>
                                                    <td>
                                                        <strong>{{ $child->full_name }}</strong><br>
                                                        <small class="text-muted">
                                                            {{ ucfirst($child->gender) }} • DOB:
                                                            {{ $child->date_of_birth }}
                                                        </small>
                                                    </td>
                                                    <td>2 years</td>
                                                    <td>{{ $child->grade }}</td>
                                                    <td>{{ $child->school }}</td>
                                                    <td>
                                                        {{ $child->guardian_first_name }} {{ $child->guardian_last_name }}
                                                    </td>
                                                    <td>
                                                        {{ $child->phone_number }}
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('child_members.show', ['child_member' => $child]) }}"
                                                                class="btn btn-sm btn-info" title="View">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('child_members.show', ['child_member' => $child]) }}"
                                                                class="btn btn-sm btn-warning" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <form
                                                                action="{{ route('child_members.destroy', ['child_member' => $child]) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    title="Delete"
                                                                    onclick="return confirm('Are you sure you want to delete this child member?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="text-muted">
                                        Showing {{ $childMembers->firstItem() }} to {{ $childMembers->lastItem() }}
                                        of {{ $childMembers->total() }} results
                                    </div>
                                    {{ $childMembers->links() }}
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-child fa-4x text-muted mb-3"></i>
                                    <h4 class="text-muted">No child members found</h4>
                                    <p class="text-muted">Start by adding your first child member.</p>
                                    <a href="{{ route('members.child_members.create', ['member' => $member]) }}"
                                        class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>Add Child Member
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
