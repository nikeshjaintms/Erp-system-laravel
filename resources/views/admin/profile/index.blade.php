@extends('layouts.admin')

@section('title', 'My Profile')
@section('page_title', 'My Profile')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">My Profile</li>
@endsection

@section('actions')
    <button type="submit" form="myProfileForm" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-check-lg"></i>
        <span>Save Changes</span>
    </button>
@endsection

@section('content')
    @php
        $roleName = $user->roles->first()?->name ?? 'User';
        $initials = strtoupper(substr($user->name, 0, 2));
        $statusValue = $user->status?->value ?? 'active';
    @endphp

    <div class="row g-4">
        <!-- Profile Overview Card -->
        <div class="col-12 col-lg-4">
            <div class="card-erp h-100">
                <div class="card-body p-4">
                    <div class="text-center pb-4 border-bottom mb-4">
                        <div class="rounded-circle bg-primary text-white fw-bold d-inline-flex align-items-center justify-content-center shadow-sm mb-3"
                             style="width: 76px; height: 76px; font-size: 1.5rem;">
                            {{ $initials }}
                        </div>
                        <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                                {{ $roleName }}
                            </span>
                            @if($statusValue === 'active')
                                <span class="badge-erp success"><span class="badge-erp-dot"></span> Active</span>
                            @elseif($statusValue === 'inactive')
                                <span class="badge-erp warning"><span class="badge-erp-dot"></span> Inactive</span>
                            @else
                                <span class="badge-erp danger"><span class="badge-erp-dot"></span> Suspended</span>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <span class="p-2 rounded-3 bg-primary-subtle text-primary">
                                <i class="bi bi-person"></i>
                            </span>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="small text-muted">Full Name</div>
                                <div class="fw-semibold text-truncate">{{ $user->name }}</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="p-2 rounded-3 bg-primary-subtle text-primary">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="small text-muted">Email Address</div>
                                <div class="fw-semibold text-truncate">{{ $user->email }}</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="p-2 rounded-3 bg-primary-subtle text-primary">
                                <i class="bi bi-telephone"></i>
                            </span>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="small text-muted">Phone Number</div>
                                <div class="fw-semibold text-truncate">{{ $user->phone ?: 'Not provided' }}</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="p-2 rounded-3 bg-primary-subtle text-primary">
                                <i class="bi bi-key"></i>
                            </span>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="small text-muted">Password</div>
                                <div class="fw-semibold font-monospace">••••••••</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Encrypted for security</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form Card -->
        <div class="col-12 col-lg-8">
            <div class="card-erp">
                <div class="card-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-lines-fill text-primary"></i>
                        <span>Profile Details &amp; Password</span>
                    </div>
                </div>

                <form id="myProfileForm" action="{{ route('admin.profile.update') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="card-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h6 class="alert-heading fw-bold mb-1">
                                    <i class="bi bi-exclamation-octagon-fill me-1"></i> Please check input errors:
                                </h6>
                                <ul class="mb-0 small ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="profile_name" class="form-label small fw-semibold">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text text-muted"><i class="bi bi-person"></i></span>
                                    <input type="text"
                                           id="profile_name"
                                           name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}"
                                           placeholder="Enter your full name"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="profile_email" class="form-label small fw-semibold">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text text-muted"><i class="bi bi-envelope"></i></span>
                                    <input type="email"
                                           id="profile_email"
                                           name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}"
                                           placeholder="name@company.com"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="profile_phone" class="form-label small fw-semibold">
                                    Phone Number
                                </label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text text-muted"><i class="bi bi-telephone"></i></span>
                                    <input type="tel"
                                           id="profile_phone"
                                           name="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $user->phone) }}"
                                           placeholder="e.g. +1 (555) 019-2834 or 9876543210">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 border-secondary-subtle">

                        <div class="mb-3">
                            <h6 class="fw-bold mb-1">
                                <i class="bi bi-shield-lock text-primary me-1"></i> Change Password
                            </h6>
                            <p class="text-muted small mb-0">Leave password fields blank to keep your current password unchanged.</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="current_password" class="form-label small fw-semibold">Current Password</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text text-muted"><i class="bi bi-lock"></i></span>
                                    <input type="password"
                                           id="current_password"
                                           name="current_password"
                                           class="form-control @error('current_password') is-invalid @enderror"
                                           placeholder="Enter current password"
                                           autocomplete="current-password">
                                    <button type="button" class="btn btn-outline-secondary toggle-password-btn" data-target="current_password" aria-label="Toggle current password visibility">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="new_password" class="form-label small fw-semibold">New Password</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text text-muted"><i class="bi bi-key"></i></span>
                                    <input type="password"
                                           id="new_password"
                                           name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Min 8 characters"
                                           autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary toggle-password-btn" data-target="new_password" aria-label="Toggle new password visibility">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text text-muted"><i class="bi bi-key-fill"></i></span>
                                    <input type="password"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           class="form-control"
                                           placeholder="Re-enter new password"
                                           autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary toggle-password-btn" data-target="password_confirmation" aria-label="Toggle confirm password visibility">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent p-3 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary-erp d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle"></i>
                            <span>Save Changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = button.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = button.querySelector('i');

            if (!input) {
                return;
            }

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            if (icon) {
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
            }
        });
    });
});
</script>
@endpush
