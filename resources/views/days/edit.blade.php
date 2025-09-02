@extends('layouts.app')
@section('title', $day->name)
@section('content')
    <style>
        .select2 {
            color: black;
        }
    </style>
    <!-- Days Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('days.index') }}" class="btn btn-primary"><i class="fas fa-chevron-left"></i> Back to
            Days</a>
    </div>

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Edit Days</h4>
        </div>

        <div class="packages-table-card">
            <form action="{{ route('days.update', ['day' => $day]) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')
                <!-- Basic Information -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <div class="form-card">

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="fullName">Name *</label>
                                <select name="name[]" id="name" multiple
                                    class="form-control select2 @error('name') is-invalid @enderror" required>
                                    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayname)
                                        <option value="{{ $dayname }}"
                                            {{ in_array($dayname, explode(',', $day->name)) ? 'selected' : '' }}>
                                            {{ $dayname }}</option>
                                    @endforeach
                                </select>
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form Action Buttons -->
                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">Update Days</button>
                        <a href="{{ route('days.index') }}" class="btn btn-danger ml-4">
                            Cancel
                        </a>
                    </div>
            </form>
        </div>
        <script>
            $(".select2").select2({
                theme: "classic"
            });
        </script>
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
