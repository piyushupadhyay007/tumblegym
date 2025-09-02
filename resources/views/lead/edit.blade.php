@extends('layouts.app')
@section('title', 'Edit Lead')
@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Page Header -->
    <div class="page-header">
        <h4>Edit Lead</h4>
        <a href="{{ route('lead.index') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="members-table-card">
        <form action="{{ route('lead.update', $lead->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4 text-blue-400">Basic Information</h3>
                <div class="row g-4">
                    <div class="col-md-3 d-flex flex-column align-items-center">
                        <div class="profile-pic-container mb-3 position-relative">
                            <div class="profile-pic rounded-circle bg-secondary d-flex justify-content-center align-items-center"
                                style="width: 100px; height: 100px;">
                                @if ($lead->avatar)
                                    <img src="{{ asset('storage/' . $lead->avatar) }}" alt="Avatar" width="100" height="100"
                                        class="rounded-circle">
                                @else
                                    <i class="fas fa-user-circle text-muted" style="font-size: 3rem;"></i>
                                @endif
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
                                <label for="fullName">Lead Name*</label>
                                <input type="text" class="form-control @error('name') border-red-500 @enderror"
                                    id="fullName" placeholder="Enter Full Name" name="name"
                                    value="{{ old('name', $lead->name) }}" required>
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address*</label>
                                <input type="email" class="form-control @error('email') border-red-500 @enderror"
                                    id="email" placeholder="Enter Email" name="email"
                                    value="{{ old('email', $lead->email) }}" required>
                                @error('email')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone No.</label>
                                <input type="tel" name="phone" id="phone" placeholder="Enter Phone No."
                                    value="{{ old('phone', $lead->phone) }}"
                                    class="form-control @error('phone') border-red-500 @enderror">
                                @error('phone')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-4">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date_of_birth">Date Of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth"
                                value="{{ old('date_of_birth', $lead->date_of_birth) }}"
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
                                <option value="male" {{ old('gender', $lead->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $lead->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $lead->gender) == 'other' ? 'selected' : '' }}>Other</option>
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
                                value="{{ old('emergency_contact_phone', $lead->emergency_contact_phone) }}"
                                class="form-control @error('emergency_contact_phone') border-red-500 @enderror">
                            @error('emergency_contact_phone')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group h-100">
                            <label for="address">Address</label>
                            <textarea name="address" rows="3" id="address" placeholder="Enter Address"
                                class="form-control h-100 @error('address') border-red-500 @enderror">{{ old('address', $lead->address) }}</textarea>
                            @error('address')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Work Details Section -->
            <div class="work-details-card">
                <h5 class="section-header"><i class="fas fa-briefcase me-2"></i> Details</h5>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status"
                                class="form-select @error('status') border-red-500 @enderror">
                                <option value="">Select Status</option>
                                <option value="New" {{ old('status', $lead->status) == 'New' ? 'selected' : '' }}>New</option>
                                <option value="followUp" {{ old('status', $lead->status) == 'followUp' ? 'selected' : '' }}>Follow-up</option>
                                <option value="closed" {{ old('status', $lead->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                <option value="Accepted" {{ old('status', $lead->status) == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="Rejected" {{ old('status', $lead->status) == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            @error('status')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="receive_date">Enquiry Received Date</label>
                            <input type="date" id="receive_date" name="receive_date"
                                value="{{ old('receive_date', $lead->receive_date) }}"
                                class="form-control @error('receive_date') border-red-500 @enderror">
                            @error('receive_date')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="child_name">Child Name</label>
                            <input type="text" name="child_name" id="child_name" placeholder="Child Name"
                                value="{{ old('child_name', $lead->child_name) }}"
                                class="form-control @error('child_name') border-red-500 @enderror">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="client_id">Client</label>
                            <select name="member_id" id="client_id"
                                class="form-control @error('member_id') is-invalid @enderror">
                                <option value="">Choose a client...</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}"
                                        {{ old('member_id', $lead->member_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }} - {{ $client->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="lead_src">Lead Source</label>
                            <select name="lead_src" id="lead_src"
                                class="form-control @error('lead_src') is-invalid @enderror">
                                <option value="">Choose a Lead Source...</option>
                                <option value="website" {{ old('lead_src', $lead->lead_src) == 'website' ? 'selected' : '' }}>Website</option>
                                <option value="app" {{ old('lead_src', $lead->lead_src) == 'app' ? 'selected' : '' }}>App</option>
                                <option value="justdial" {{ old('lead_src', $lead->lead_src) == 'justdial' ? 'selected' : '' }}>Justdial</option>
                                <option value="marketing" {{ old('lead_src', $lead->lead_src) == 'marketing' ? 'selected' : '' }}>Marketing(Social media)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label for="notes">Any additional notes ...</label>
                            <textarea name="notes" id="notes" rows="3" placeholder="Any additional notes ..."
                                class="form-control @error('notes') border-red-500 @enderror">{{ old('notes', $lead->notes) }}</textarea>
                            @error('notes')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('lead.index') }}" class="btn btn-danger">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update Lead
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