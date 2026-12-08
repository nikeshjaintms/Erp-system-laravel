@extends('layouts.admin')

@section('title', 'Users Management')
@section('page_title', 'Users Management')

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Administration</a></li>
<li class="breadcrumb-item active" aria-current="page">Users</li>
@endsection

@section('actions')
<a href="{{ route('admin.users.export') }}" class="btn btn-outline-erp btn-sm d-flex align-items-center gap-2">
    <i class="bi bi-cloud-arrow-down"></i>
    <span>Export Users</span>
</a>
<button type="button" class="btn btn-primary-erp btn-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#createUserModal">
    <i class="bi bi-person-plus"></i>
    <span>Add New User</span>
</button>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Filter & Search Toolbar -->
<div class="card-erp mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.users') }}" class="row g-2 align-items-center" novalidate>
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-transparent text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Account Statuses</option>
                    @foreach(($statuses ?? []) as $status)
                        <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                            {{ ucfirst($status->label()) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4 text-end d-flex justify-content-end gap-2">
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-1"></i> Clear</a>
                @endif
                <button type="submit" class="btn btn-outline-erp"><i class="bi bi-filter me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Users Directory Table -->
<div class="card-erp">
    <div class="card-header">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-people text-primary"></i>
            <span>Users Directory</span>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
            {{ $users->total() }} {{ Str::plural('User', $users->total()) }} Listed
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-erp align-middle">
            <thead>
                <tr>
                    <th style="width: 70px;">S.No</th>
                    <th>User</th>
                    <th>Email Address</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Account Status</th>
                    <th class="text-end" style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <span class="font-monospace fw-semibold text-secondary">{{ $users->firstItem() + $loop->index }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="user-avatar-badge rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center border border-primary-subtle" style="width: 40px; height: 40px; font-size: 0.85rem; flex-shrink: 0;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="fw-bold">{{ $user->name }}</div>
                                <div class="small text-muted"><i class="bi bi-shield-check me-1"></i>{{ $user->roles->first()?->name ?? 'Standard User' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $user->email }}</div>
                        <div class="small text-muted">
                            <i class="bi bi-calendar3 me-1"></i>Joined {{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $user->phone ?? '—' }}</div>
                        <div class="small text-muted"><i class="bi bi-telephone me-1"></i>Contact</div>
                    </td>
                    <td>
                        @forelse($user->roles as $role)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1">{{ $role->name }}</span>
                        @empty
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-1">User</span>
                        @endforelse
                    </td>
                    <td>
                        @if($user->status && $user->status->value === 'active')
                            <span class="badge-erp success"><span class="badge-erp-dot"></span> Active</span>
                        @elseif($user->status && $user->status->value === 'inactive')
                            <span class="badge-erp warning"><span class="badge-erp-dot"></span> Inactive</span>
                        @elseif($user->status && $user->status->value === 'suspended')
                            <span class="badge-erp danger"><span class="badge-erp-dot"></span> Suspended</span>
                        @else
                            <span class="badge-erp success"><span class="badge-erp-dot"></span> Active</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex align-items-center justify-content-end gap-1">
                            <button type="button" 
                                    class="btn btn-sm btn-icon btn-outline-secondary edit-user-btn" 
                                    title="Edit User"
                                    data-id="{{ $user->id }}"
                                    data-name="{{ $user->name }}"
                                    data-email="{{ $user->email }}"
                                    data-phone="{{ $user->phone }}"
                                    data-status="{{ $user->status?->value ?? 'active' }}"
                                    data-role="{{ $user->roles->first()?->name ?? '' }}"
                                    data-action="{{ route('admin.users.update', $user) }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            @if(auth()->id() !== $user->id)
                                <button type="button" 
                                        class="btn btn-sm btn-icon btn-outline-danger delete-user-btn" 
                                        title="Delete User"
                                        data-name="{{ $user->name }}"
                                        data-action="{{ route('admin.users.destroy', $user) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            @else
                                <span class="badge bg-secondary-subtle text-muted" title="Active current session">You</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 d-block mb-2 text-secondary"></i>
                        <p class="mb-0 fw-semibold">No users found matching your search.</p>
                        <small>Try adjusting your search filters above.</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="card-footer bg-transparent border-top p-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <span class="small text-muted">Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries</span>
        <div>{{ $users->links('pagination::bootstrap-5') }}</div>
    </div>
    @endif
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-erp shadow-lg">
            <form action="{{ route('admin.users.store') }}" method="POST" id="createUserForm" novalidate>
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="createUserModalLabel">
                        <i class="bi bi-person-plus text-primary me-2"></i>Add New User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="create_name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. John Doe" value="{{ old('name') }}">
                        <div class="invalid-feedback" id="create_name_feedback">
                            @error('name') {{ $message }} @else Full name is required. @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="create_email" class="form-control @error('email') is-invalid @enderror" placeholder="e.g. user@example.com" value="{{ old('email') }}">
                        <div class="invalid-feedback" id="create_email_feedback">
                            @error('email') {{ $message }} @else Please enter a valid email address. @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="create_phone" class="form-control @error('phone') is-invalid @enderror" placeholder="10-digit mobile number" maxlength="10" inputmode="numeric" oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10);" value="{{ old('phone') }}">
                        <div class="invalid-feedback" id="create_phone_feedback">
                            @error('phone') {{ $message }} @else Phone number is required (10 digits). @enderror
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                            <select name="role" id="create_role" class="form-select @error('role') is-invalid @enderror">
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="create_role_feedback">
                                @error('role') {{ $message }} @else Role is required. Please select a role. @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Account Status <span class="text-danger">*</span></label>
                            <select name="status" id="create_status" class="form-select @error('status') is-invalid @enderror">
                                @foreach($statuses as $status)
                                    <option value="{{ $status->value }}" {{ old('status', 'active') === $status->value ? 'selected' : '' }}>
                                        {{ ucfirst($status->label()) }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="create_status_feedback">
                                @error('status') {{ $message }} @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="create_password" class="form-control @error('password') is-invalid @enderror" placeholder="Min 8 characters">
                            <div class="invalid-feedback" id="create_password_feedback">
                                @error('password') {{ $message }} @else Password is required (min 8 characters). @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="create_password_confirmation" class="form-control" placeholder="Re-type password">
                            <div class="invalid-feedback" id="create_password_confirmation_feedback">
                                Password confirmation does not match.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-erp">
                        <i class="bi bi-check-lg me-1"></i>Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-erp shadow-lg">
            <form id="editUserForm" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="editUserModalLabel">
                        <i class="bi bi-pencil-square text-primary me-2"></i>Edit User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" class="form-control" placeholder="e.g. John Doe">
                        <div class="invalid-feedback" id="edit_name_feedback">Full name is required.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="edit_email" class="form-control" placeholder="e.g. user@example.com">
                        <div class="invalid-feedback" id="edit_email_feedback">Please enter a valid email address.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="edit_phone" class="form-control" placeholder="10-digit mobile number" maxlength="10" inputmode="numeric" oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10);">
                        <div class="invalid-feedback" id="edit_phone_feedback">Phone number is required (10 digits).</div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                            <select name="role" id="edit_role" class="form-select">
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="edit_role_feedback">Role is required. Please select a role.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Account Status <span class="text-danger">*</span></label>
                            <select name="status" id="edit_status" class="form-select">
                                @foreach($statuses as $status)
                                    <option value="{{ $status->value }}">{{ ucfirst($status->label()) }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="edit_status_feedback">Account status is required.</div>
                        </div>
                    </div>
                    <div class="border-top pt-3 mt-3">
                        <span class="small text-muted fw-bold d-block mb-2">Change Password (Leave blank to keep unchanged)</span>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small">New Password</label>
                                <input type="password" name="password" id="edit_password" class="form-control form-control-sm" placeholder="Min 8 characters">
                                <div class="invalid-feedback" id="edit_password_feedback">Password must be at least 8 characters long.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="edit_password_confirmation" class="form-control form-control-sm" placeholder="Re-type password">
                                <div class="invalid-feedback" id="edit_password_confirmation_feedback">Password confirmation does not match.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-erp">
                        <i class="bi bi-save me-1"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete User Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content modal-content-erp shadow-lg">
            <form id="deleteUserForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4 pt-0">
                    <div class="avatar-lg bg-danger-subtle text-danger rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-exclamation-triangle fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Delete User</h5>
                    <p class="text-muted small mb-0">Are you sure you want to remove user <strong id="delete_user_name" class="text-danger"></strong>? This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-0 justify-content-center pb-4">
                    <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-3">
                        <i class="bi bi-trash me-1"></i>Delete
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
    // Helper to setup client-side validation without native browser HTML5 tooltips
    function setupFormValidation(formId, isEdit) {
        const form = document.getElementById(formId);
        if (!form) return;

        function setError(input, feedbackId, message) {
            input.classList.add('is-invalid');
            const feedback = document.getElementById(feedbackId);
            if (feedback) {
                feedback.textContent = message;
                feedback.style.display = 'block';
            }
        }

        function clearError(input, feedbackId) {
            input.classList.remove('is-invalid');
            const feedback = document.getElementById(feedbackId);
            if (feedback) {
                feedback.style.display = '';
            }
        }

        // Clear error on input / change
        form.querySelectorAll('.form-control, .form-select').forEach(input => {
            input.addEventListener('input', function () {
                this.classList.remove('is-invalid');
                const feedback = this.parentElement.querySelector('.invalid-feedback');
                if (feedback) feedback.style.display = '';
            });
            input.addEventListener('change', function () {
                this.classList.remove('is-invalid');
                const feedback = this.parentElement.querySelector('.invalid-feedback');
                if (feedback) feedback.style.display = '';
            });
        });

        form.addEventListener('submit', function (e) {
            let isValid = true;
            let firstInvalid = null;

            const prefix = isEdit ? 'edit_' : 'create_';
            const nameInput = document.getElementById(prefix + 'name');
            const emailInput = document.getElementById(prefix + 'email');
            const phoneInput = document.getElementById(prefix + 'phone');
            const roleInput = document.getElementById(prefix + 'role');
            const statusInput = document.getElementById(prefix + 'status');
            const passwordInput = document.getElementById(prefix + 'password');
            const passwordConfirmInput = document.getElementById(prefix + 'password_confirmation');

            // Name validation
            if (nameInput) {
                if (!nameInput.value.trim()) {
                    setError(nameInput, prefix + 'name_feedback', 'Full name is required.');
                    isValid = false;
                    if (!firstInvalid) firstInvalid = nameInput;
                } else {
                    clearError(nameInput, prefix + 'name_feedback');
                }
            }

            // Email validation
            if (emailInput) {
                const emailVal = emailInput.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailVal) {
                    setError(emailInput, prefix + 'email_feedback', 'Email address is required.');
                    isValid = false;
                    if (!firstInvalid) firstInvalid = emailInput;
                } else if (!emailRegex.test(emailVal)) {
                    setError(emailInput, prefix + 'email_feedback', 'Please enter a valid email address.');
                    isValid = false;
                    if (!firstInvalid) firstInvalid = emailInput;
                } else {
                    clearError(emailInput, prefix + 'email_feedback');
                }
            }

            // Phone validation (strictly 10 digits)
            if (phoneInput) {
                const phoneVal = phoneInput.value.replace(/\D/g, '');
                if (!phoneVal) {
                    setError(phoneInput, prefix + 'phone_feedback', 'Phone number is required.');
                    isValid = false;
                    if (!firstInvalid) firstInvalid = phoneInput;
                } else if (phoneVal.length !== 10) {
                    setError(phoneInput, prefix + 'phone_feedback', 'Phone number must be exactly 10 digits.');
                    isValid = false;
                    if (!firstInvalid) firstInvalid = phoneInput;
                } else {
                    clearError(phoneInput, prefix + 'phone_feedback');
                }
            }

            // Role validation
            if (roleInput) {
                if (!roleInput.value.trim()) {
                    setError(roleInput, prefix + 'role_feedback', 'Role is required. Please select a role.');
                    isValid = false;
                    if (!firstInvalid) firstInvalid = roleInput;
                } else {
                    clearError(roleInput, prefix + 'role_feedback');
                }
            }

            // Status validation
            if (statusInput) {
                if (!statusInput.value) {
                    setError(statusInput, prefix + 'status_feedback', 'Account status is required.');
                    isValid = false;
                    if (!firstInvalid) firstInvalid = statusInput;
                } else {
                    clearError(statusInput, prefix + 'status_feedback');
                }
            }

            // Password validation
            if (passwordInput) {
                const passVal = passwordInput.value;
                const confirmVal = passwordConfirmInput ? passwordConfirmInput.value : '';

                if (!isEdit) {
                    if (!passVal) {
                        setError(passwordInput, prefix + 'password_feedback', 'Password is required.');
                        isValid = false;
                        if (!firstInvalid) firstInvalid = passwordInput;
                    } else if (passVal.length < 8) {
                        setError(passwordInput, prefix + 'password_feedback', 'Password must be at least 8 characters long.');
                        isValid = false;
                        if (!firstInvalid) firstInvalid = passwordInput;
                    } else {
                        clearError(passwordInput, prefix + 'password_feedback');
                    }

                    if (!confirmVal) {
                        setError(passwordConfirmInput, prefix + 'password_confirmation_feedback', 'Please confirm the password.');
                        isValid = false;
                        if (!firstInvalid) firstInvalid = passwordConfirmInput;
                    } else if (confirmVal !== passVal) {
                        setError(passwordConfirmInput, prefix + 'password_confirmation_feedback', 'Passwords do not match.');
                        isValid = false;
                        if (!firstInvalid) firstInvalid = passwordConfirmInput;
                    } else {
                        clearError(passwordConfirmInput, prefix + 'password_confirmation_feedback');
                    }
                } else {
                    if (passVal) {
                        if (passVal.length < 8) {
                            setError(passwordInput, prefix + 'password_feedback', 'Password must be at least 8 characters long.');
                            isValid = false;
                            if (!firstInvalid) firstInvalid = passwordInput;
                        } else {
                            clearError(passwordInput, prefix + 'password_feedback');
                        }

                        if (confirmVal !== passVal) {
                            setError(passwordConfirmInput, prefix + 'password_confirmation_feedback', 'Passwords do not match.');
                            isValid = false;
                            if (!firstInvalid) firstInvalid = passwordConfirmInput;
                        } else {
                            clearError(passwordConfirmInput, prefix + 'password_confirmation_feedback');
                        }
                    } else {
                        clearError(passwordInput, prefix + 'password_feedback');
                        if (passwordConfirmInput) clearError(passwordConfirmInput, prefix + 'password_confirmation_feedback');
                    }
                }
            }

            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();
                if (firstInvalid) {
                    firstInvalid.focus();
                }
            }
        });
    }

    setupFormValidation('createUserForm', false);
    setupFormValidation('editUserForm', true);

    // Edit User Modal population
    const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    document.querySelectorAll('.edit-user-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const form = document.getElementById('editUserForm');
            form.action = this.dataset.action;
            document.getElementById('edit_name').value = this.dataset.name || '';
            document.getElementById('edit_email').value = this.dataset.email || '';
            document.getElementById('edit_phone').value = (this.dataset.phone || '').replace(/\D/g, '').slice(0, 10);
            document.getElementById('edit_status').value = this.dataset.status || 'active';
            document.getElementById('edit_role').value = this.dataset.role || '';
            document.getElementById('edit_password').value = '';
            document.getElementById('edit_password_confirmation').value = '';

            // Reset validation states
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.invalid-feedback').forEach(el => el.style.display = '');

            editModal.show();
        });
    });

    // Delete User Modal setup
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    document.querySelectorAll('.delete-user-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const form = document.getElementById('deleteUserForm');
            form.action = this.dataset.action;
            document.getElementById('delete_user_name').textContent = this.dataset.name || 'this user';
            deleteModal.show();
        });
    });

    // Automatically re-open create modal if server validation returned errors
    @if($errors->any() && !old('_method'))
        const createModal = new bootstrap.Modal(document.getElementById('createUserModal'));
        createModal.show();
    @endif
});
</script>
@endpush
