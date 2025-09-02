@extends('layouts.app')

@section('title', 'Edit Child Member')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0">
                            <i class="fas fa-edit me-2"></i>Edit Child Member: {{ $child_member->first_name }}
                            {{ $child_member->last_name }}
                        </h3>
                    </div>

                    <div class="card-body">
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('child_members.update', $child_member) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- Child Information Section --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-child me-2"></i>Child Information
                                    </h5>
                                </div>

                                @if ($child_member->profile_image)
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Current Photo</label>
                                        <div>
                                            <img src="{{ Storage::url($child_member->profile_image) }}"
                                                alt="{{ $child_member->first_name }}" class="rounded" width="100"
                                                height="100" style="object-fit: cover;">
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name *</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="first_name" name="first_name"
                                        value="{{ old('first_name', $child_member->first_name) }}" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="last_name" name="last_name"
                                        value="{{ old('last_name', $child_member->last_name) }}" required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="age" class="form-label">Age *</label>
                                    <input type="number" class="form-control @error('age') is-invalid @enderror"
                                        id="age" name="age" value="{{ old('age', $child_member->age) }}"
                                        min="1" max="18" required>
                                    @error('age')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="date_of_birth" class="form-label">Date of Birth *</label>
                                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                                        id="date_of_birth" name="date_of_birth"
                                        value="{{ old('date_of_birth', date('Y-m-d', strtotime($child_member->date_of_birth))) }}"
                                        required>
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="gender" class="form-label">Gender *</label>
                                    <select class="form-select @error('gender') is-invalid @enderror" id="gender"
                                        name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="male"
                                            {{ old('gender', $child_member->gender) == 'male' ? 'selected' : '' }}>Male
                                        </option>
                                        <option value="female"
                                            {{ old('gender', $child_member->gender) == 'female' ? 'selected' : '' }}>Female
                                        </option>
                                        <option value="other"
                                            {{ old('gender', $child_member->gender) == 'other' ? 'selected' : '' }}>Other
                                        </option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="school" class="form-label">School *</label>
                                    <input type="text" class="form-control @error('school') is-invalid @enderror"
                                        id="school" name="school" value="{{ old('school', $child_member->school) }}"
                                        required>
                                    @error('school')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="grade" class="form-label">Grade *</label>
                                    <select class="form-select @error('grade') is-invalid @enderror" id="grade"
                                        name="grade" required>
                                        <option value="">Select Grade</option>
                                        <option value="Pre-K"
                                            {{ old('grade', $child_member->grade) == 'Pre-K' ? 'selected' : '' }}>Pre-K
                                        </option>
                                        <option value="Kindergarten"
                                            {{ old('grade', $child_member->grade) == 'Kindergarten' ? 'selected' : '' }}>
                                            Kindergarten</option>
                                        @for ($i = 1; $i <= 12; $i++)
                                            @php
                                                $gradeText =
                                                    $i .
                                                    ($i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th'))) .
                                                    ' Grade';
                                            @endphp
                                            <option value="{{ $gradeText }}"
                                                {{ old('grade', $child_member->grade) == $gradeText ? 'selected' : '' }}>
                                                {{ $gradeText }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('grade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="photo" class="form-label">Update Child Photo</label>
                                    <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                        id="photo" name="profile_image" accept="image/*">
                                    <div class="form-text">Leave empty to keep current photo. Max file size: 2MB.</div>
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Guardian Information Section --}}

                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3">
                                        <i class="fas fa-user-shield me-2"></i>Parent/Guardian Information
                                    </h5>
                                </div>

                                @if ($child_member->guardian_photo)
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Current Guardian Photo</label>
                                        <div>
                                            <img src="{{ Storage::url($child_member->guardian_photo) }}"
                                                alt="{{ $child_member->first_name }}" class="rounded" width="100"
                                                height="100" style="object-fit: cover;">
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-6 mb-3">
                                    <label for="guardian_first_name" class="form-label">First Name *</label>
                                    <input type="text"
                                        class="form-control @error('guardian_first_name') is-invalid @enderror"
                                        id="guardian_first_name" name="guardian_first_name"
                                        value="{{ old('guardian_first_name', $child_member->guardian_first_name ?? '') }}"
                                        required>
                                    @error('guardian_first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="guardian_last_name" class="form-label">Last Name *</label>
                                    <input type="text"
                                        class="form-control @error('guardian_last_name') is-invalid @enderror"
                                        id="guardian_last_name" name="guardian_last_name"
                                        value="{{ old('guardian_last_name', $child_member->guardian_last_name ?? '') }}"
                                        required>
                                    @error('guardian_last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="relationship" class="form-label">Relationship with Child *</label>
                                    <select class="form-select @error('relationship') is-invalid @enderror"
                                        id="relationship" name="relationship" required>
                                        <option value="">Select Relationship</option>
                                        <option value="father"
                                            {{ old('relationship', $child_member->relationship ?? '') == 'father' ? 'selected' : '' }}>
                                            Father</option>
                                        <option value="mother"
                                            {{ old('relationship', $child_member->relationship ?? '') == 'mother' ? 'selected' : '' }}>
                                            Mother</option>
                                        <option value="guardian"
                                            {{ old('relationship', $child_member->relationship ?? '') == 'guardian' ? 'selected' : '' }}>
                                            Guardian</option>
                                        <option value="grandparent"
                                            {{ old('relationship', $child_member->relationship ?? '') == 'grandparent' ? 'selected' : '' }}>
                                            Grandparent</option>
                                        <option value="other"
                                            {{ old('relationship', $child_member->relationship ?? '') == 'other' ? 'selected' : '' }}>
                                            Other</option>
                                    </select>
                                    @error('relationship')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="phone_number" class="form-label">Phone Number *</label>
                                    <input type="tel"
                                        class="form-control @error('phone_number') is-invalid @enderror"
                                        id="phone_number" name="phone_number"
                                        value="{{ old('phone_number', $child_member->phone_number ?? '') }}" required>
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="emergency_contact" class="form-label">Emergency Contact Number *</label>
                                    <input type="tel"
                                        class="form-control @error('emergency_contact') is-invalid @enderror"
                                        id="emergency_contact" name="emergency_contact"
                                        value="{{ old('emergency_contact', $child_member->emergency_contact ?? '') }}"
                                        required>
                                    @error('emergency_contact')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email"
                                        value="{{ old('email', $child_member->email ?? '') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="address" class="form-label">Address *</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3"
                                        required>{{ old('address', $child_member->address ?? '') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="guardian_photo" class="form-label">Update Guardian Photo</label>
                                    <input type="file"
                                        class="form-control @error('guardian_photo') is-invalid @enderror"
                                        id="guardian_photo" name="guardian_photo" accept="image/*">
                                    <div class="form-text">Leave empty to keep current photo. Max file size: 2MB.</div>
                                    @error('guardian_photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_proof" class="form-label">Update ID Proof Document</label>
                                    <input type="file" class="form-control @error('id_proof') is-invalid @enderror"
                                        id="id_proof" name="id_proof" accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="form-text">Leave empty to keep current document. Max file size: 5MB.</div>
                                    @error('id_proof')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if ($child_member && $child_member->id_proof)
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                Current document:
                                                <a href="{{ Storage::url($child_member->id_proof) }}" target="_blank"
                                                    class="text-primary">
                                                    <i class="fas fa-file-alt me-1"></i>View Document
                                                </a>
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i>Update Child Member
                                        </button>
                                        <a href="{{ route('members.child_members.index', ['member' => $child_member->parentMember]) }}"
                                            class="btn btn-secondary">
                                            <i class="fas fa-arrow-left me-1"></i>Back to List
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-calculate age from date of birth
        document.getElementById('date_of_birth').addEventListener('change', function() {
            const dob = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - dob.getFullYear();
            const monthDiff = today.getMonth() - dob.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                age--;
            }

            document.getElementById('age').value = age;
        });
    </script>
@endsection
