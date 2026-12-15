@extends('layouts.admin')

@section('title', 'Add New Client - Clients & CRM')
@section('page_title', 'Register New Client')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
    <li class="breadcrumb-item active" aria-current="page">New Client</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card-erp">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-person-plus text-primary"></i>
                    <span class="fw-semibold">Client Profile & Business Information</span>
                </div>
                <form action="{{ route('admin.clients.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="card-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Please check input errors:</h6>
                                <ul class="mb-0 small ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Client Code</label>
                                <input type="text" name="client_code" class="form-control font-monospace text-uppercase @error('client_code') is-invalid @enderror" placeholder="e.g. CL-0001" value="{{ old('client_code', $suggestedCode ?? '') }}" maxlength="50">
                                @error('client_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-muted">Auto-generated if left blank.</div>
                            </div>

                            <div class="col-12 col-md-8">
                                <label class="form-label small fw-semibold">Client / Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Reliance Projects Ltd" value="{{ old('name') }}" autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="client@example.com" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-muted">Enter a valid email address (e.g. contact@company.com).</div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Phone Number (10 Digits) <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-telephone"></i></span>
                                    <input type="tel" 
                                           name="phone" 
                                           id="clientPhone" 
                                           maxlength="10" 
                                           inputmode="numeric" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" 
                                           class="form-control font-monospace border-start-0 @error('phone') is-invalid @enderror" 
                                           placeholder="9876543210" 
                                           value="{{ old('phone') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text text-muted">Enter exactly 10 digits without spaces or country code (+91).</div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">GST Number</label>
                                <input type="text" name="gst_number" class="form-control font-monospace @error('gst_number') is-invalid @enderror" placeholder="27AAAAA0000A1Z5" value="{{ old('gst_number') }}">
                                @error('gst_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Site / Delivery Address</label>
                                <textarea name="site_address" class="form-control @error('site_address') is-invalid @enderror" rows="2" placeholder="Plant, construction site, or warehouse delivery address...">{{ old('site_address') }}</textarea>
                                @error('site_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Permanent / Registered Office Address</label>
                                <textarea name="permanent_address" class="form-control @error('permanent_address') is-invalid @enderror" rows="2" placeholder="Official billing / registered company office address...">{{ old('permanent_address') }}</textarea>
                                @error('permanent_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-3 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Back to Directory
                        </a>
                        <button type="submit" class="btn btn-primary-erp d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle"></i>
                            <span>Save Client</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
