@extends('layouts.app')
@section('title', 'Edit Staff')
@section('content')

    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('staff.index') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Staff
        </a>
    </div>
    <div class="members-table-card">{{$errors}}
        <form action="{{ route('staff.update', ['staff' => $staff]) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="password" value="12345">
            <!-- Basic Information -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4 text-blue-400">Basic Information</h3>
                <div class="row g-4">
                    <div class="col-md-3 d-flex flex-column align-items-center">
                        <div class="profile-pic-container mb-3 position-relative">
                            <div class="profile-pic rounded-circle bg-secondary d-flex justify-content-center align-items-center"
                                style="width: 100px; height: 100px;">
                                <i class="fas fa-user-circle text-muted {{ empty($staff->avatar) ? '' : 'd-none' }}"
                                    style="font-size: 3rem;"></i>
                                <img src="{{ Storage::url($staff->avatar) }}" alt=""
                                    class="{{ !empty($staff->avatar) ? '' : 'd-none' }}" width="100" height="100"
                                    class="rounded-circle">
                            </div>
                            <span
                                class="edit-icon position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2"
                                style="cursor: pointer;"><i class="fas fa-pencil-alt"></i></span>
                            <input type="file" name="avatar" accept="image/*" class="d-none">
                        </div>
                    </div>

                    <div class="form-card">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="firstName">Full Name*</label>
                                <input type="text" class="form-control @error('name') border-red-500 @enderror"
                                    id="fullName" placeholder="Enter Full Name" name="name"
                                    value="{{ old('name', $staff->name) }}" required>
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address*</label>
                                <input type="email" class="form-control @error('email') border-red-500 @enderror"
                                    id="email" placeholder="Enter Email" name="email"
                                    value="{{ old('email', $staff->email) }}" required>
                                @error('email')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone No.*</label>
                                <input type="tel" name="phone" id="phone" placeholder="Enter Phone No."
                                    value="{{ old('phone', $staff->phone) }}"
                                    class="form-control @error('phone') border-red-500 @enderror">
                                @error('phone')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password">Password*</label>
                                <input type="password" name="password" id="password" placeholder="Enter Password"
                                    value="{{ old('password') }}"
                                    class="form-control @error('password') border-red-500 @enderror">
                                @error('password')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-4">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date_of_birth">Date Of Birth*</label>
                            <input type="date" name="date_of_birth" id="date_of_birth"
                                value="{{ old('date_of_birth', $staff->date_of_birth) }}"
                                class="form-control @error('date_of_birth') border-red-500 @enderror">
                            @error('date_of_birth')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select name="gender" id="gender"
                                class="form-select @error('gender') border-red-500 @enderror">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', $staff->gender) == 'male' ? 'selected' : '' }}>Male
                                </option>
                                <option value="female" {{ old('gender', $staff->gender) == 'female' ? 'selected' : '' }}>
                                    Female</option>
                                <option value="other" {{ old('gender', $staff->gender) == 'other' ? 'selected' : '' }}>
                                    Other</option>
                            </select>
                            @error('gender')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="emergencyContact">Emergency Contact No.</label>
                            <input type="tel" id="emergencyContact" placeholder="Enter Phone No."
                                name="emergency_contact_phone"
                                value="{{ old('emergency_contact_phone', $staff->emergency_contact_phone) }}"
                                class="form-control @error('emergency_contact_phone') border-red-500 @enderror">
                            @error('emergency_contact_phone')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="upload-section text-center">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Certifications / Documents Upload</p>
                            <input type="file" name="documents" accept="image/*"
                                class="@error('documents') border-red-500 @enderror">
                            @error('documents')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @if ($staff && $staff->documents)
                                <p>
                                    <small class="text-muted">
                                        Current document:
                                        <a href="{{ Storage::url($staff->documents) }}" target="_blank"
                                            class="text-primary">
                                            View Document
                                        </a>
                                    </small>
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group h-100">
                            <label for="address">Address*</label>
                            <textarea name="address" rows="3" id="address" placeholder="Enter Address"
                                class="form-control h-100 @error('address') border-red-500 @enderror">{{ old('address', $staff->address) }}</textarea>
                            @error('address')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>

            <!-- Work Details Section -->
            <div class="work-details-card">
                <h5 class="section-header"><i class="fas fa-briefcase me-2"></i> Work Details</h5>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="role">Role*</label>
                            <select name="role" required id="role"
                                class="form-select @error('membership_type') border-red-500 @enderror">
                                <option value="">Select Role</option>
                                <option value="admin" {{ old('role', $staff->role) == 'admin' ? 'selected' : '' }}>Admin
                                </option>
                                <option value="user" {{ old('role', $staff->role) == 'user' ? 'selected' : '' }}>User
                                </option>
                                <option value="trainer" {{ old('role', $staff->role) == 'trainer' ? 'selected' : '' }}>
                                    Trainer</option>
                                <option value="staff" {{ old('role', $staff->role) == 'staff' ? 'selected' : '' }}>Staff
                                </option>
                                <option value="executive"
                                    {{ old('role', $staff->role) == 'executive' ? 'selected' : '' }}>
                                    Executive
                                </option>
                                <option value="center manager"
                                    {{ old('role', $staff->role) == 'center manager' ? 'selected' : '' }}>
                                    Center Manager</option>
                            </select>
                            @error('membership_type')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="joining_date">Joining Date*</label>
                            <input type="date" id="joining_date"name="joining_date"
                                value="{{ old('joining_date', date('Y-m-d', strtotime($staff->joining_date))) }}" required
                                class="form-control @error('joining_date') border-red-500 @enderror">
                            @error('joining_date')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Shift Timings</label>
                            <div class="shift-timings-grid">
                                <input type="time" class="form-control" value="{{ $staff->shift_start ?? '09:00' }}">
                                <input type="time" class="form-control" value="{{ $staff->shift_end ?? '17:00' }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="experience">Years of Experience</label>
                            <input type="text" name="year_of_exp" id="year_of_exp"
                                placeholder="Enter Years of Experience"
                                value="{{ old('year_of_exp', $staff->year_of_exp) }}"
                                class="form-control @error('membership_end_date') border-red-500 @enderror">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="accessLevel">Access Level</label>
                            <select class="form-select" id="accessLevel" name="access_level">
                                <option selected>View Only</option>
                                <option value="editor"
                                    {{ old('access_level', $staff->access_level) == 'editor' ? 'selected' : '' }}>Editor
                                </option>
                                <option value="admin"
                                    {{ old('access_level', $staff->access_level) == 'admin' ? 'selected' : '' }}>Admin
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="specialization">Specialization</label>
                            <input type="text" name="specialization" id="specialization" placeholder="Specialization"
                                value="{{ old('specialization', $staff->specialization) }}"
                                class="form-control @error('membership_end_date') border-red-500 @enderror">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="notes">"Any additional notes about the member..."</label>
                            <textarea name="notes" id="notes" rows="3" placeholder="Any additional notes about the member..."
                                class="form-control @error('notes') border-red-500 @enderror">{{ old('notes', $staff->notes) }}</textarea>
                            @error('notes')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('staff.index') }}" class="btn btn-danger">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update Staff
                    </button>
                </div>

            </div>
        </form>
        <script>
            $('.edit-icon').click(function() {
                $('[name="avatar"]').trigger('click');
            });
            $('[name="avatar"]').change(function() {
                file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        $(".profile-pic").find('img').removeClass('d-none')
                            .attr("src", event.target.result);
                        $('.profile-pic').find('i').addClass('d-none')
                    };
                    reader.readAsDataURL(file);
                }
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
