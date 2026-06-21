@extends('admin.layout')

@section('title', 'Profile Settings')

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="fas fa-user-circle"></i> Profile Settings</h1>
</div>

<div class="form-card" style="max-width: 600px;">
    @if(session('success'))
        <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="post" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label" for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" class="form-control" value="{{ old('fullname', $fullname) }}" placeholder="Enter your full name">
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" class="form-control" value="{{ $email }}" disabled style="background-color: #e9ecef;">
            <small style="color: #6c757d;">Email cannot be changed.</small>
        </div>

        <div class="form-group">
            <label class="form-label" for="profile_picture">Profile Picture</label>
            @if(isset($avatarUrl) && $avatarUrl)
                <div style="margin-bottom: 10px;">
                    <img src="{{ $avatarUrl }}" alt="Current Profile" style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">
                </div>
            @endif
            <input type="file" id="profile_picture" name="profile_picture" class="form-control" accept="image/*">
        </div>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #dee2e6;">
        <h3 style="margin-bottom: 15px; font-size: 1.1rem; color: #495057;">Change Password</h3>

        <div class="form-group">
            <label class="form-label" for="current_password">Current Password</label>
            <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Enter current password">
        </div>

        <div class="form-group">
            <label class="form-label" for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Enter new password" minlength="6">
        </div>

        <div class="form-group">
            <label class="form-label" for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm new password" minlength="6">
        </div>

        <div class="page-actions" style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
        </div>
    </form>
</div>
@endsection
