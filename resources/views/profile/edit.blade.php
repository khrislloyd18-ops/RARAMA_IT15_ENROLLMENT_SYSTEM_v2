@extends('layouts.app')

@section('title', 'Edit Profile - ACFI')

@section('content')
<div class="profile-container">
    <!-- Header -->
    <div class="profile-header">
        <div class="header-content">
            <h2 class="profile-title">
                <i class="fas fa-user-circle" style="margin-right: 10px;"></i>
                My Profile
            </h2>
            <p class="profile-subtitle">Manage your account information and settings</p>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="profile-grid">
        <!-- Profile Information Card -->
        <div class="profile-card">
            <div class="card-header">
                <h3>
                    <i class="fas fa-id-card"></i>
                    Personal Information
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <!-- Name (from users table) -->
                    <div class="form-group mb-3">
                        <label class="form-label">Full Name</label>
                        <div class="input-group-custom">
                            <span class="input-icon"><i class="fas fa-user"></i></span>
                            <input type="text" 
                                   class="form-control-custom @error('name') is-invalid @enderror" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
                                   required>
                        </div>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- First Name (from students table) -->
                    <div class="form-group mb-3">
                        <label class="form-label">First Name</label>
                        <div class="input-group-custom">
                            <span class="input-icon"><i class="fas fa-user"></i></span>
                            <input type="text" 
                                   class="form-control-custom @error('first_name') is-invalid @enderror" 
                                   name="first_name" 
                                   value="{{ old('first_name', $student->first_name ?? '') }}" 
                                   required>
                        </div>
                        @error('first_name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Last Name (from students table) -->
                    <div class="form-group mb-3">
                        <label class="form-label">Last Name</label>
                        <div class="input-group-custom">
                            <span class="input-icon"><i class="fas fa-user"></i></span>
                            <input type="text" 
                                   class="form-control-custom @error('last_name') is-invalid @enderror" 
                                   name="last_name" 
                                   value="{{ old('last_name', $student->last_name ?? '') }}" 
                                   required>
                        </div>
                        @error('last_name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-group-custom">
                            <span class="input-icon"><i class="fas fa-envelope"></i></span>
                            <input type="email" 
                                   class="form-control-custom @error('email') is-invalid @enderror" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}" 
                                   required>
                        </div>
                        <small class="text-muted">Changing email will update both your login and student record.</small>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Student Number (Read-only or editable based on your needs) -->
                    <div class="form-group mb-3">
                        <label class="form-label">Student Number</label>
                        <div class="input-group-custom">
                            <span class="input-icon"><i class="fas fa-id-card"></i></span>
                            <input type="text" 
                                   class="form-control-custom @error('student_number') is-invalid @enderror" 
                                   name="student_number" 
                                   value="{{ old('student_number', $student->student_number ?? '') }}" 
                                   readonly
                                   style="background-color: #f5f5f5;">
                        </div>
                        <small class="text-muted">Student number cannot be changed.</small>
                        @error('student_number')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-save">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </form>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="profile-card">
            <div class="card-header">
                <h3>
                    <i class="fas fa-lock"></i>
                    Change Password
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div class="form-group mb-3">
                        <label class="form-label">Current Password</label>
                        <div class="input-group-custom password-wrapper">
                            <span class="input-icon"><i class="fas fa-lock"></i></span>
                            <input type="password" 
                                   class="form-control-custom @error('current_password') is-invalid @enderror" 
                                   name="current_password" 
                                   id="current_password"
                                   placeholder="Enter current password"
                                   required>
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('current_password', this)">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div class="form-group mb-3">
                        <label class="form-label">New Password</label>
                        <div class="input-group-custom password-wrapper">
                            <span class="input-icon"><i class="fas fa-lock"></i></span>
                            <input type="password" 
                                   class="form-control-custom @error('new_password') is-invalid @enderror" 
                                   name="new_password" 
                                   id="new_password"
                                   placeholder="Enter new password"
                                   required>
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('new_password', this)">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted">Minimum 8 characters</small>
                        @error('new_password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirm New Password -->
                    <div class="form-group mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-group-custom password-wrapper">
                            <span class="input-icon"><i class="fas fa-lock"></i></span>
                            <input type="password" 
                                   class="form-control-custom" 
                                   name="new_password_confirmation" 
                                   id="new_password_confirmation"
                                   placeholder="Confirm new password"
                                   required>
                            <button type="button" class="password-toggle" onclick="togglePasswordVisibility('new_password_confirmation', this)">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-save">
                        <i class="fas fa-key me-2"></i>Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .profile-container {
        padding: 20px 0;
    }

    .profile-header {
        margin-bottom: 30px;
    }

    .profile-title {
        font-size: 32px;
        font-weight: 700;
        color: #FF1493;
        margin-bottom: 5px;
    }

    .profile-subtitle {
        color: #666;
        font-size: 14px;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .profile-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        border: 2px solid #FFE4F0;
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        border-color: #FF1493;
        box-shadow: 0 10px 30px rgba(255, 20, 147, 0.15);
    }

    .card-header {
        padding: 20px;
        background: #FFF9FC;
        border-bottom: 2px solid #FFE4F0;
    }

    .card-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: #FF1493;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-body {
        padding: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: #212529;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .input-group-custom {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 15px;
        color: #FF69B4;
        font-size: 16px;
        z-index: 1;
    }

    .form-control-custom {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border: 2px solid #FFE4F0;
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
        color: #212529;
    }

    .form-control-custom:focus {
        outline: none;
        border-color: #FF1493;
        background: white;
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.15);
    }

    .form-control-custom[readonly] {
        background-color: #f5f5f5;
        cursor: not-allowed;
    }

    .password-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        background: transparent;
        border: none;
        color: #FF69B4;
        cursor: pointer;
        padding: 8px;
        font-size: 16px;
        z-index: 2;
    }

    .password-toggle:hover {
        color: #FF1493;
    }

    .btn-save {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 20, 147, 0.35);
    }

    .invalid-feedback {
        color: #FF1493;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .text-muted {
        color: #999;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .alert-success {
        background: #E8F5E9;
        border: 1px solid #A5D6A7;
        color: #2E7D32;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    function togglePasswordVisibility(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection