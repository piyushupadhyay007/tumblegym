@extends('layouts.app')
@section('title', 'Packages')
@section('content')

    <!-- Packages Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('packages.index') }}" class="btn btn-primary"><i class="fas fa-chevron-left"></i> Back to
            Packages</a>
    </div>

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>{{ $package->name }}</h4>
        </div>

        <div class="packages-table-card">
            <form action="{{ route('packages.update', ['package' => $package]) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')
                <!-- Basic Information -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <div class="form-card">

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="client_id" class="form-label">Select package type</label>
                                <select name="package_type_id" id="package_type_id"
                                    class="form-control @error('package_type_id') is-invalid @enderror" required>
                                    <option value="">Choose a package type...</option>
                                    @foreach ($packagestype as $packagetype)
                                        <option value="{{ $packagetype->id }}"
                                            {{ $package->package_type_id == $packagetype->id ? 'selected' : '' }}>
                                            {{ $packagetype->name }}</option>
                                    @endforeach
                                </select>
                                @error('package_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="fullName">Name *</label>
                                <input type="text" class="form-control" id="name" placeholder="Enter Name"
                                    name="name" value="{{ $package->name }}" required
                                    @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="fullName">Duration</label>
                                <input type="number" class="form-control" id="duration" placeholder="Enter Duration"
                                    name="duration" value="{{ $package->duration }}" min="0"
                                    @error('duration') border-red-500 @enderror">
                                @error('duration')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="fullName">Session</label>
                                <input type="number" class="form-control" id="session" placeholder="Enter Session"
                                    name="session" value="{{ $package->session }}" min="0"
                                    @error('session') border-red-500 @enderror">
                                @error('session')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="fullName">Start date *</label>
                                <input type="date" class="form-control" id="start_date" placeholder="Enter Start Date"
                                    name="start_date" value="{{ $package->start_date }}" required min="0"
                                    @error('start_date') border-red-500 @enderror">
                                @error('start_date')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="fullName">End date *</label>
                                <input type="date" class="form-control" id="end_date" placeholder="Enter End Date"
                                    name="end_date" value="{{ $package->end_date }}" required min="0"
                                    @error('end_date') border-red-500 @enderror">
                                @error('end_date')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="fullName">Fees *</label>
                                <input type="number" class="form-control" id="fees" placeholder="Enter Fees"
                                    name="fees" value="{{ $package->fees }}" required min="0"
                                    @error('fees') border-red-500 @enderror">
                                @error('fees')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form Action Buttons -->
                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">Update package</button>
                        <a href="{{ route('packages.index', ['package' => $package->package]) }}"
                            class="btn btn-danger ml-4">
                            Cancel
                        </a>
                    </div>
            </form>
        </div>

    @endsection


    <style>
        .form-card {
            background-color: #161b22;
            border-radius: 10px;
            padding: 30px;
            border: 1px solid #30363d;
            position: relative;
        }

        .profile-pic-container {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .profile-pic {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            background-color: #21262d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #444c56;
            border: 2px solid #30363d;
        }

        .edit-icon {
            position: absolute;
            bottom: 0;
            right: 0;
            background-color: #388bfd;
            color: #fff;
            border-radius: 50%;
            padding: 8px;
            font-size: 14px;
            border: 2px solid #161b22;
            cursor: pointer;
        }

        .upload-section {
            background-color: #21262d;
            border: 1px dashed #444c56;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .upload-section i {
            font-size: 3rem;
            color: #444c56;
        }

        .upload-section p {
            color: #8b949e;
            margin-top: 10px;
        }

        .form-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(2, 1fr);
        }

        .form-group label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #c9d1d9;
            margin-bottom: 5px;
        }

        .form-control,
        .form-select {
            background-color: #0d1117;
            border: 1px solid #30363d;
            color: #e6edf3;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .form-control::placeholder {
            color: #8b949e;
        }

        .form-buttons {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .form-buttons .btn {
            border-radius: 8px;
            font-weight: 600;
        }

        .form-buttons .btn-primary {
            background-color: #388bfd;
            border-color: #388bfd;
        }

        .main-form-section {
            background-color: #161b22;
            border-radius: 10px;
            padding: 30px;
            border: 1px solid #30363d;
        }

        .section-header {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .work-details-card {
            background-color: #161b22;
            border-radius: 10px;
            padding: 30px;
            border: 1px solid #30363d;
            margin-top: 20px;
        }

        .work-details-card h5 {
            font-weight: 600;
            margin-bottom: 20px;
        }

        .shift-timings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 15px;
            align-items: flex-end;
        }

        .shift-timings-grid .add-shift-btn {
            width: 100%;
        }
    </style>
