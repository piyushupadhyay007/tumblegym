@extends('layouts.app')
@section('title', 'Edit Member - ' . $member->name)
@section('content')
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
    <!-- Members Page Header -->
    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('members.index') }}" class="btn btn-primary">
            Back to Members
        </a>
    </div>

    <div class="container-fluid">
        <!-- Back Button and Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Edit Member</h4>
            <div class="type-selector">
                <a href="{{ route('members.child_members.index',['member' => $member]) }}" class="btn btn-primary">
                    <i class="fas fa-child"></i> Child
                </a>
            </div>
        </div>
        <div class="members-table-card">
            <form action="{{ route('members.update', ['member' => $member]) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')
                <!-- Basic Information -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4 text-blue-400">Basic Information</h3>
                    <div class="form-card">
                        <div class="form-grid">
                            <div class="profile-pic-container mb-3 position-relative">
                                <div class="profile-pic rounded-circle bg-secondary d-flex justify-content-center align-items-center"
                                    style="width: 100px; height: 100px;">
                                    <i class="fas fa-user-circle text-muted {{ empty($member->profile_image) ? '' : 'd-none' }}"
                                        style="font-size: 3rem;"></i>
                                    <img src="{{ Storage::url($member->profile_image) }}" alt=""
                                        class="{{ !empty($member->profile_image) ? '' : 'd-none' }}" width="100"
                                        height="100" class="rounded-circle">
                                </div>
                                <span
                                    class="edit-icon position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2"
                                    style="cursor: pointer;"><i class="fas fa-pencil-alt"></i></span>
                                <input type="file" name="profile_image" accept="image/*" class="d-none">
                            </div>
                        </div>



                        <div class="form-grid">
                            <div class="form-group">
                                <label for="fullName">Full Name *</label>
                                <input type="text" class="form-control" id="lastName" placeholder="Enter Full Name"
                                    name="name" value="{{ $member->name }}" required
                                    @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="Enter Email" value="{{ $member->email }}" required
                                    @error('email') border-red-500 @enderror">
                                @error('email')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" id="phone"
                                    placeholder="Enter Phone No." value="{{ $member->phone }}"
                                    @error('phone') border-red-500 @enderror">
                                @error('phone')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="form-group">
                                <label for="dob">Date of Birth</label>
                                <input type="date" name="date_of_birth"
                                    value="{{ date('Y-m-d', strtotime($member->date_of_birth)) }}" class="form-control"
                                    id="dob" @error('date_of_birth') border-red-500 @enderror">
                                @error('date_of_birth')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select class="form-select" id="gender" name="gender"
                                    @error('gender') border-red-500 @enderror">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ $member->gender == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ $member->gender == 'female' ? 'selected' : '' }}>Female
                                    </option>
                                    <option value="other" {{ $member->gender == 'other' ? 'selected' : '' }}>Other
                                    </option>
                                </select>
                                @error('gender')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="form-group">
                                <label for="emergency_contact_name">Emergency Contact Name </label>
                                <input type="text" class="form-control" id="lastName"
                                    placeholder="Enter Emergency Contact Name" name="emergency_contact_phone"
                                    value="{{ $member->emergency_contact_phone }}"
                                    @error('emergency_contact_phone') border-red-500 @enderror">
                                @error('emergency_contact_phone')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="emergency_contact_phone">Emergency Contact Number</label>
                                <input type="tel" name="emergency_contact_phone" class="form-control" id="phone"
                                    placeholder="Enter Emergency Phone No." value="{{ $member->emergency_contact_phone }}"
                                    @error('emergency_contact_phone') border-red-500 @enderror">
                                @error('emergency_contact_phone')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="form-group form-group-full-width">
                                <label for="address">Address</label>
                                <textarea name="address" rows="3" class="form-control" id="address" placeholder="Enter Address"
                                    @error('address') border-red-500 @enderror">{{ $member->address }}</textarea>
                                @error('address')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <h3 class="text-lg font-semibold mb-4 text-green-400">Membership Information</h3>
                            <br>
                            <div class="form-group">
                                <label for="membership_type">Membership Type *</label>
                                <select class="form-select" id="membership_type" name="membership_type" required
                                    @error('membership_type') border-red-500 @enderror">
                                    <option value="">Select Membership Type</option>
                                    <option value="Trial" {{ $member->membership_type == 'Trial' ? 'selected' : '' }}>
                                        Trial
                                    </option>
                                    <option value="Basic" {{ $member->membership_type == 'Basic' ? 'selected' : '' }}>
                                        Basic
                                    </option>
                                    <option value="Standard"
                                        {{ $member->membership_type == 'Standard' ? 'selected' : '' }}>
                                        Standard</option>
                                    <option value="Premium" {{ $member->membership_type == 'Premium' ? 'selected' : '' }}>
                                        Premium</option>
                                </select>
                                @error('membership_type')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Status *</label>
                                <select class="form-select" id="status" name="status" required
                                    @error('status') border-red-500 @enderror">
                                    <option value="">Select Status</option>
                                    <option value="ACTIVE" {{ $member->status == 'ACTIVE' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="INACTIVE" {{ $member->status == 'INACTIVE' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                    <option value="PENDING" {{ $member->status == 'PENDING' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="EXPIRED" {{ $member->status == 'EXPIRED' ? 'selected' : '' }}>Expired
                                    </option>
                                </select>
                                @error('status')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="membership_start_date">Membership Start Date *</label>
                                <input type="date" name="membership_start_date"
                                    value="{{ date('Y-m-d', strtotime($member->membership_start_date)) }}" required
                                    class="form-control" id="membership_start_date"
                                    @error('membership_start_date') border-red-500 @enderror">
                                @error('membership_start_date')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="membership_end_date">Membership End Date *</label>
                                <input type="date" name="membership_end_date" id="membership_end_date"
                                    value="{{ date('Y-m-d', strtotime($member->membership_end_date)) }}" required
                                    class="form-control" @error('membership_end_date') border-red-500 @enderror">
                                @error('membership_end_date')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="membership_fee">Membership Fee</label>
                                <span>₹</span>
                                <input type="number" name="membership_fee" value="{{ $member->membership_fee }}"
                                    min="0" step="0.01" required class="form-control" id="membership_fee"
                                    placeholder="Membership Fee" @error('membership_fee') border-red-500 @enderror">
                                @error('membership_fee')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group form-group-full-width">
                                <label for="notes">Notes</label>
                                <textarea name="notes" rows="3" class="form-control" id="notes" placeholder="Additional Notes"
                                    placeholder="Any additional notes about the member..." @error('notes') border-red-500 @enderror">{{ $member->notes }}</textarea>
                                @error('notes')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group form-group-full-width">
                                <label for="notes">ID Proof Document</label>
                                <input type="file" name="document" id="" class="form-control">
                                @error('notes')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>


                        </div>
                    </div>

                    <!-- Form Action Buttons -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">Update Member</button>
                        <a href="{{ route('members.show', ['member' => $member]) }}" class="btn btn-danger">
                            Cancel
                        </a>
                    </div>
            </form>
        </div>
        <script>
            $('.edit-icon').click(function() {
                $('[name="profile_image"]').trigger('click');
            });
            $('[name="profile_image"]').change(function() {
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
