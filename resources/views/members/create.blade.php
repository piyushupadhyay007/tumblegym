@extends('layouts.app')
@section('title', 'Members')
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

        .child-section {
            border: 1px solid #30363d;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            background-color: #161b22;
        }

        .remove-child-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            float: right;
        }
    </style>
    <!-- Members Page Header -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="page-header">
        <h4>@yield('title')</h4>
        <a href="{{ route('members.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Member
        </a>
    </div>
    <div class="container-fluid">
        <!-- Back Button and Page Title -->
        <div class="page-header-links mb-4">
            <a href="{{ route('members.index') }}" class="btn btn-primary"><i class="fas fa-chevron-left"></i> Back to
                Members</a>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Add Member</h4>
            <div class="type-selector">
                <button class="btn btn-dark active"><i class="fas fa-user"></i> Add Member Details</button>
            </div>
        </div>
        <div class="members-table-card">
            <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6"
                novalidate>
                @csrf
                <!-- Basic Information -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4 text-blue-400">Basic Information</h3>
                    <div class="form-card">
                        <div class="form-grid">
                            <div class="profile-pic-container mb-3 position-relative">
                                <div class="profile-pic rounded-circle bg-secondary d-flex justify-content-center align-items-center"
                                    style="width: 100px; height: 100px;">
                                    <i class="fas fa-user-circle text-muted" style="font-size: 3rem;"></i>
                                    <img src="" alt="" class="d-none" width="100" height="100"
                                        class="rounded-circle">
                                </div>
                                <span
                                    class="edit-icon position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2"
                                    style="cursor: pointer;"><i class="fas fa-pencil-alt"></i></span>
                                <input type="file" name="profile_image" accept="image/*" class="d-none">
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" class="form-control" id="name" placeholder="Enter Full Name"
                                    name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="Enter Email" value="{{ old('email') }}" required>
                                @error('email')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" id="phone"
                                    placeholder="Enter Phone No." value="{{ old('phone') }}" required>
                                @error('phone')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="dob">Date of Birth</label>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                                    class="form-control" id="dob">
                                @error('date_of_birth')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select class="form-select" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female
                                    </option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="emergency_contact_name">Emergency Contact Name </label>
                                <input type="text" class="form-control" id="lastName" required
                                    placeholder="Enter Emergency Contact Name" name="emergency_contact_phone"
                                    value="{{ old('emergency_contact_phone') }}">
                                @error('emergency_contact_phone')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="emergency_contact_phone">Emergency Contact Number</label>
                                <input type="tel" name="emergency_contact_phone" class="form-control" id="phone"
                                    required placeholder="Enter Emergency Phone No."
                                    value="{{ old('emergency_contact_phone') }}">
                                @error('emergency_contact_phone')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group form-group-full-width">
                                <label for="address">Address</label>
                                <textarea name="address" rows="3" class="form-control" id="address" placeholder="Enter Address" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <h3 class="text-lg font-semibold mb-4 text-green-400">Membership Information</h3>
                            <br>
                            <div class="form-group">
                                <label for="membership_type">Membership Type *</label>
                                <select class="form-select" id="membership_type" name="membership_type" required>
                                    <option value="">Select Membership Type</option>
                                    <option value="Trial" {{ old('membership_type') == 'Trial' ? 'selected' : '' }}>Trial
                                    </option>
                                    <option value="Basic" {{ old('membership_type') == 'Basic' ? 'selected' : '' }}>Basic
                                    </option>
                                    <option value="Standard" {{ old('membership_type') == 'Standard' ? 'selected' : '' }}>
                                        Standard</option>
                                    <option value="Premium" {{ old('membership_type') == 'Premium' ? 'selected' : '' }}>
                                        Premium</option>
                                </select>
                                @error('membership_type')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="status">Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="ACTIVE" {{ old('status') == 'ACTIVE' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="INACTIVE" {{ old('status') == 'INACTIVE' ? 'selected' : '' }}>Inactive
                                    </option>
                                    <option value="PENDING" {{ old('status') == 'PENDING' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="EXPIRED" {{ old('status') == 'EXPIRED' ? 'selected' : '' }}>Expired
                                    </option>
                                </select>
                                @error('status')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="membership_start_date">Membership Start Date *</label>
                                <input type="date" name="membership_start_date"
                                    value="{{ old('membership_start_date', date('Y-m-d')) }}" required
                                    class="form-control" id="membership_start_date">
                                @error('membership_start_date')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="membership_end_date">Membership End Date *</label>
                                <input type="date" name="membership_end_date" id="membership_end_date" required
                                    value="{{ old('membership_end_date') }}" required class="form-control">
                                @error('membership_end_date')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            {{-- <div class="form-group">
                                <label for="membership_fee">Registration Fee</label>
                                <span>₹</span>
                                <input type="number" name="membership_fee" value="{{ old('membership_fee', '0') }}"
                                    min="0" step="0.01" required class="form-control" id="membership_fee"
                                    placeholder="Membership Fee">
                                @error('membership_fee')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div> --}}
                            <div class="form-group form-group-full-width">
                                <label for="notes">Notes</label>
                                <textarea name="notes" rows="3" class="form-control" id="notes" placeholder="Additional Notes" required
                                    placeholder="Any additional notes about the member...">{{ old('notes') }}</textarea>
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
                    <!-- Child Members Section -->
                    <div class="form-card mt-4">
                        <h3>Child Members</h3>
                        <div id="child-members-container">
                        </div>
                        <button type="button" class="btn btn-success" id="add-child-btn"><i class="fas fa-plus"></i>
                            Add Child</button>
                    </div>
                    <!-- Form Action Buttons -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">Add Member</button>
                        <a href="{{ route('members.index') }}" class="btn btn-danger">
                            Cancel
                        </a>
                    </div>
            </form>
        </div>
        <script>
            let childIndex = 0;

            function createChildSection(index) {
                const container = document.createElement('div');
                container.classList.add('child-section');
                container.setAttribute('data-index', index);
                container.innerHTML = `
            <button type="button" class="remove-child-btn">Remove</button>
            <h5>Child ${index + 1}</h5>
            <div class="form-grid">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="children[${index}][first_name]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="children[${index}][last_name]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Age *</label>
                    <input type="number" name="children[${index}][age]" class="form-control" min="0" required>
                </div>
                <div class="form-group">
                    <label>Date of Birth *</label>
                    <input type="date" name="children[${index}][date_of_birth]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Gender *</label>
                    <select name="children[${index}][gender]" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="children[${index}][status]" class="form-select" required>
                        <option value="">Select Status</option>
                        <option value="ACTIVE">Active</option>
                        <option value="INACTIVE">Inactive</option>
                        <option value="PENDING">Pending</option>
                        <option value="EXPIRED">Expired</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Profile Image</label>
                    <input type="file" name="children[${index}][profile_image]" class="form-control" accept="image/*">
                </div>
            </div>
        `;

                // Add event listener here instead of inline onclick
                container.querySelector('.remove-child-btn').addEventListener('click', function() {
                    removeChild(this);
                });

                return container;
            }

            function removeChild(button) {
                const childSection = button.closest('.child-section');
                if (childSection) {
                    childSection.remove();
                    console.log("Child section removed");
                } else {
                    console.error("Child section not found!");
                }
            }

            document.getElementById("add-child-btn").addEventListener("click", function() {
                const container = document.getElementById("child-members-container");
                container.appendChild(createChildSection(childIndex));
                childIndex++;
            });
        </script>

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
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const form = document.querySelector("form");
                const inputs = form.querySelectorAll("input, select, textarea");

                function showError(input, message) {
                    input.classList.add("is-invalid");
                    input.classList.remove("is-valid");
                    let errorEl = input.nextElementSibling;
                    if (!errorEl || !errorEl.classList.contains("invalid-feedback")) {
                        errorEl = document.createElement("div");
                        errorEl.className = "invalid-feedback";
                        input.parentNode.appendChild(errorEl);
                    }
                    errorEl.textContent = message;
                }

                function showSuccess(input) {
                    input.classList.remove("is-invalid");
                    input.classList.add("is-valid");
                    let errorEl = input.nextElementSibling;
                    if (errorEl && errorEl.classList.contains("invalid-feedback")) {
                        errorEl.remove();
                    }
                }

                function validateInput(input) {
                    let value = input.value.trim();
                    let id = input.id;
                    if (input.hasAttribute("required") && value === "") {
                        let label = input.previousElementSibling?.innerText || "This field";
                        showError(input, `${label} is required.`);
                        return false;
                    }
                    // Full Name
                    if (id === "name" && value.length < 3) {
                        showError(input, "Full name must be at least 3 characters.");
                        return false;
                    }
                    // Email
                    if (id === "email") {
                        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!regex.test(value)) {
                            showError(input, "Please enter a valid email address.");
                            return false;
                        }
                    }
                    // Phone
                    if (id === "phone" && value !== "") {
                        let regex = /^[0-9]{10}$/;
                        if (!regex.test(value)) {
                            showError(input, "Phone number must be 10 digits.");
                            return false;
                        }
                    }
                    // Gender
                    if (id === "gender" && value === "") {
                        showError(input, "Please select gender.");
                        return false;
                    }
                    // Membership Type
                    if (id === "membership_type" && value === "") {
                        showError(input, "Please select membership type.");
                        return false;
                    }
                    // Status
                    if (id === "status" && value === "") {
                        showError(input, "Please select status.");
                        return false;
                    }
                    // Membership Dates
                    if (id === "membership_start_date" || id === "membership_end_date") {
                        let start = document.getElementById("membership_start_date").value;
                        let end = document.getElementById("membership_end_date").value;
                        if (start && end && new Date(end) <= new Date(start)) {
                            showError(document.getElementById("membership_end_date"),
                                "End date must be after start date.");
                            return false;
                        }
                    }
                    // Fee
                    // if (id === "membership_fee" && (isNaN(value) || value < 0)) {
                    //     showError(input, "Fee must be a positive number.");
                    //     return false;
                    // }
                    // File Validation
                    if (input.type === "file" && input.files.length > 0) {
                        let allowed = ["image/jpeg", "image/png", "application/pdf"];
                        if (!allowed.includes(input.files[0].type)) {
                            showError(input, "Only JPG, PNG or PDF allowed.");
                            return false;
                        }
                    }
                    showSuccess(input);
                    return true;
                }
                // Real-time validation
                inputs.forEach((input) => {
                    input.addEventListener("input", () => validateInput(input));
                    input.addEventListener("change", () => validateInput(input));
                });
                // Submit validation
                form.addEventListener("submit", function(e) {
                    let valid = true;
                    inputs.forEach((input) => {
                        if (!validateInput(input)) valid = false;
                    });
                    if (!valid) {
                        e.preventDefault();
                        alert("Please complete all required fields before submitting.");
                    }
                });
            });
        </script>
    @endsection
