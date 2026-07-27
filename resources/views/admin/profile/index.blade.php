@extends('layouts.admin')

@section('title', 'Admin Profile Settings')
@section('page_title', 'My Profile & Account Settings')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
    <!-- Profile Info Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fa-solid fa-user-gear"></i> Personal Account Details</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group" style="text-align: center; margin-bottom: 24px;">
                    @if($user->avatar)
                        <img src="{{ $user->avatar }}" alt="Avatar" style="width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary);">
                    @else
                        <div style="width: 90px; height: 90px; border-radius: 50%; background: var(--dark-bg); color: var(--primary); display: inline-flex; align-items: center; justify-content: center; font-size: 2.2rem; font-weight: bold; border: 3px solid var(--primary);">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div style="margin-top: 12px;">
                        <label style="cursor: pointer; font-size: 0.85rem; color: var(--primary); font-weight: 600;">
                            <i class="fa-solid fa-camera"></i> Change Avatar Photo
                            <input type="file" name="avatar_file" class="form-control" accept="image/*" style="display: none;" onchange="this.form.submit()">
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210">
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Profile Details</button>
            </form>
        </div>
    </div>

    <!-- Password Change Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fa-solid fa-key"></i> Security & Password Change</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.password') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Minimum 6 characters">
                </div>

                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Re-type new password">
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-lock"></i> Change Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
