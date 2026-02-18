@extends('layouts.app')

@section('title', 'Change Password - ACFI')

@section('content')
<div class="change-password-container">
    <div class="change-password-card">
        <div class="card-header">
            <h2><i class="fas fa-key me-2"></i>Change Password</h2>
            <p>Update your password to keep your account secure</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('student.password.update') }}" class="password-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">
                    <i class="fas fa-lock me-2"></i>Current Password
                </label>
                <div class="input-wrapper">
                    <input type="password" 
                           id="current_password" 
                           name="current_password" 
                           class="form-control @error('current_password') is-invalid @enderror" 
                           placeholder="Enter your current password"
                           required>
                    <button type="button" class="password-toggle" onclick="togglePassword('current_password', this)">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                @error('current_password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password">
                    <i class="fas fa-key me-2"></i>New Password
                </label>
                <div class="input-wrapper">
                    <input type="password" 
                           id="new_password" 
                           name="new_password" 
                           class="form-control @error('new_password') is-invalid @enderror" 
                           placeholder="Enter new password"
                           required>
                    <button type="button" class="password-toggle" onclick="togglePassword('new_password', this)">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                <div class="password-hint">
                    <i class="fas fa-info-circle me-1"></i>Minimum 8 characters
                </div>
                @error('new_password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">
                    <i class="fas fa-check-circle me-2"></i>Confirm New Password
                </label>
                <div class="input-wrapper">
                    <input type="password" 
                           id="new_password_confirmation" 
                           name="new_password_confirmation" 
                           class="form-control" 
                           placeholder="Re-enter new password"
                           required>
                    <button type="button" class="password-toggle" onclick="togglePassword('new_password_confirmation', this)">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="password-requirements">
                <h5>Password Requirements:</h5>
                <ul>
                    <li><i class="fas fa-circle"></i> At least 8 characters long</li>
                    <li><i class="fas fa-circle"></i> Should be different from current password</li>
                    <li><i class="fas fa-circle"></i> Use a mix of letters and numbers</li>
                </ul>
            </div>

            <div class="form-actions">
                <a href="{{ route('student.dashboard') }}" class="btn-cancel">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save me-2"></i>Update Password
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .change-password-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
    }

    .change-password-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(255, 20, 147, 0.15);
        border: 2px solid #FFE4F0;
    }

    .card-header {
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        padding: 30px;
        color: white;
        text-align: center;
    }

    .card-header h2 {
        margin: 0 0 10px 0;
        font-size: 28px;
        font-weight: 700;
    }

    .card-header p {
        margin: 0;
        font-size: 16px;
        opacity: 0.9;
    }

    .password-form {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        color: #333;
        font-weight: 600;
        font-size: 14px;
    }

    .form-group label i {
        color: #FF1493;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .form-control {
        width: 100%;
        padding: 15px 50px 15px 15px;
        border: 2px solid #FFE4F0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #FF1493;
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.15);
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        background: transparent;
        border: none;
        color: #FF69B4;
        cursor: pointer;
        font-size: 18px;
        padding: 8px;
        transition: color 0.3s ease;
    }

    .password-toggle:hover {
        color: #FF1493;
    }

    .error-message {
        display: block;
        margin-top: 5px;
        color: #dc3545;
        font-size: 13px;
    }

    .password-hint {
        margin-top: 8px;
        color: #666;
        font-size: 12px;
        display: flex;
        align-items: center;
    }

    .password-hint i {
        color: #FF69B4;
    }

    .password-requirements {
        background: #FFF9FC;
        border: 2px solid #FFE4F0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .password-requirements h5 {
        color: #FF1493;
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 15px 0;
    }

    .password-requirements ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .password-requirements li {
        color: #666;
        font-size: 13px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .password-requirements li i {
        font-size: 8px;
        color: #FF69B4;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        border-top: 2px solid #FFE4F0;
        padding-top: 25px;
    }

    .btn-submit {
        padding: 12px 30px;
        background: linear-gradient(135deg, #FF69B4, #FF1493);
        border: none;
        border-radius: 50px;
        color: white;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 20, 147, 0.3);
    }

    .btn-cancel {
        padding: 12px 30px;
        background: white;
        border: 2px solid #FFE4F0;
        border-radius: 50px;
        color: #666;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #f8f9fa;
        color: #FF1493;
        border-color: #FF1493;
    }

    .alert {
        margin: 20px 30px;
        padding: 15px;
        border-radius: 12px;
    }

    .alert-success {
        background: #E8F5E9;
        border: 1px solid #A5D6A7;
        color: #2E7D32;
    }

    .alert-danger {
        background: #FFE4E9;
        border: 1px solid #FFB6C1;
        color: #FF1493;
    }

    @media (max-width: 768px) {
        .form-actions {
            flex-direction: column;
        }

        .btn-submit,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    function togglePassword(inputId, button) {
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