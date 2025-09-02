@extends('layouts.app')
@section('title', $franchise->name)
@section('content')

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <h4>@yield('title')</h4>
        <a href="{{ route('franchise.index') }}" class="btn btn-primary">
            <i class="fas fa-list"></i> All Franchises
        </a>
    </div>

    <div class="members-table-card bg-dark text-white p-4 rounded">
        <form action="{{ route('franchise.update', ['franchise' => $franchise]) }}" method="POST"
            enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            <!-- Owner Details Section -->
            <div class="form-section mb-5">
                <h5 class="section-header d-flex align-items-center"><i class="fas fa-user me-2"></i> Owner Details</h5>
                <div class="row g-4">
                    <div class="col-md-3 d-flex flex-column align-items-center">
                        <div class="profile-pic-container mb-3 position-relative">
                            <div class="profile-pic rounded-circle bg-secondary d-flex justify-content-center align-items-center"
                                style="width: 100px; height: 100px;">
                                <i class="fas fa-user-circle text-muted {{ empty($franchise->profile_image) ? '' : 'd-none' }}"
                                    style="font-size: 3rem;"></i>
                                <img src="{{ Storage::url($franchise->profile_image) }}" alt=""
                                    class="{{ !empty($franchise->profile_image) ? '' : 'd-none' }}" width="100"
                                    height="100" class="rounded-circle">
                            </div>
                            <span
                                class="edit-icon position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2"
                                style="cursor: pointer;"><i class="fas fa-pencil-alt"></i></span>
                            <input type="file" name="profile_image" accept="image/*" class="d-none">
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fullName" class="form-label">Full Name*</label>
                                    <input type="text" name="name" id="fullName" placeholder="Enter Full Name"
                                        value="{{ $franchise->name }}" required
                                        class="form-control @error('name') is-invalid @enderror">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ownerEmail" class="form-label">Email*</label>
                                    <input type="email" name="email" value="{{ $franchise->email }}" id="ownerEmail"
                                        placeholder="Enter Email" required
                                        class="form-control @error('email') is-invalid @enderror">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone No.*</label>
                                    <input type="tel" name="phone" value="{{ $franchise->phone }}" id="phone"
                                        placeholder="Enter Phone No." required
                                        class="form-control @error('phone') is-invalid @enderror">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                           <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_of_birth" class="form-label">Date Of Birth*</label>
                                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                                        id="date_of_birth" name="date_of_birth" value="{{ $franchise->date_of_birth }}">
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>-->
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-4">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="psssword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="psssword" name="password" placeholder="Enter psssword.">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="ownerAddress" class="form-label">Address*</label>
                            <textarea name="address" id="ownerAddress" rows="3" placeholder="Enter Address" required
                                class="form-control @error('owner_address') is-invalid @enderror">{{ $franchise->address }}</textarea>
                            @error('owner_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label">Documents*</label>
                            <button type="button" class="btn btn-primary add-document-btn">Add Document</button>
                        </div>
                        <div id="document-upload-section">
                            <div class="upload-section mb-3 border border-dashed border-secondary rounded p-4 text-center">
                                <i class="fas fa-cloud-upload-alt text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mt-2">Certifications / Documents Upload</p>
                                <input type="file" name="documents" accept="image/*" class="form-control d-block">
                                @error('f_document.*')
                                    <div class="text-danger text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Franchise Details Section -->
            <div class="form-section mb-5">
                <h5 class="section-header d-flex align-items-center"><i class="fas fa-store me-2"></i> Franchise Details
                </h5>
                <div class="row g-4">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="franchiseAddress" class="form-label">Franchise Address*</label>
                            <textarea name="f_address" id="franchiseAddress" rows="3" placeholder="Enter Address" required
                                class="form-control @error('f_address') is-invalid @enderror">{{ $franchise->f_address }}</textarea>
                            @error('f_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="registrationDate" class="form-label">Date of Registration*</label>
                            <input type="date" name="date_of_registration" id="registrationDate"
                                value="{{ $franchise->date_of_registration }}" required
                                class="form-control @error('date_of_registration') is-invalid @enderror">
                            @error('date_of_registration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="openingDate" class="form-label">Opening Date (Optional)</label>
                            <input type="date" name="opening_date" id="openingDate"
                                value="{{ $franchise->opening_date }}"
                                class="form-control @error('opening_date') is-invalid @enderror">
                            @error('opening_date')
                                <p class="text-danger text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Working Hours</label>
                            <div class="input-group">
                                <input type="time" name="working_hour_from"
                                    value="{{ $franchise->working_hour_from }}"
                                    class="form-control @error('working_hour_from') is-invalid @enderror">
                                <span class="input-group-text bg-transparent text-white">to</span>
                                <input type="time" name="working_hour_to" value="{{ $franchise->working_hour_to }}"
                                    class="form-control @error('working_hour_to') is-invalid @enderror">
                                @error('working_hour_from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @error('working_hour_to')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="status" class="form-label">Status*</label>
                            <select name="status" id="status" required
                                class="form-select @error('status') is-invalid @enderror">
                                <option value="">Select Status</option>
                                <option value="ACTIVE" {{ $franchise->status == 'ACTIVE' ? 'selected' : '' }}>Active
                                </option>
                                <option value="INACTIVE" {{ $franchise->status == 'INACTIVE' ? 'selected' : '' }}>Inactive
                                </option>
                                <option value="PENDING" {{ $franchise->status == 'PENDING' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="EXPIRED" {{ $franchise->status == 'EXPIRED' ? 'selected' : '' }}>Expired
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-end space-x-4 mt-5">
                <a href="{{ route('franchise.index') }}" class="btn btn-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Franchise</button>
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
