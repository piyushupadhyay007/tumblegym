@extends('layouts.app')
@section('title', 'Change Password')
@section('content')

   <div class="page-header">
        <h4>@yield('title')</h4>
    </div>

      <div class="members-table-card">
        <div class="table-header">
            <h5>Change Password</h5>
        </div>
        <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <div class="mb-3">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input id="current_password" type="password" class="form-control" name="current_password" required>
                    @error('current_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input id="new_password" type="password" class="form-control" name="new_password" required>
                    @error('new_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                    <input id="new_password_confirmation" type="password" class="form-control"
                        name="new_password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Update Password
                </button>
            </form>

    </div>

@endsection
