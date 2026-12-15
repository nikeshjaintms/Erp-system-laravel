@extends('layouts.admin')

@section('title', 'Edit Client - ' . $client->name)
@section('page_title', 'Edit Client Profile')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $client->name }}</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card-erp">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square text-primary"></i>
                        <span class="fw-semibold">Edit Client: {{ $client->name }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if($client->client_code)
                            <span class="badge bg-secondary-subtle text-dark border border-secondary-subtle font-monospace">
                                {{ $client->client_code }}
                            </span>
                        @endif
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">
                            ID #{{ $client->id }}
                        </span>
                    </div>
                </div>
                <form action="{{ route('admin.clients.update', $client) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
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
                                <label class="form-label small fw-semibold">Client Code <span class="text-danger">*</span></label>
                                <input type="text" name="client_code" class="form-control font-monospace text-uppercase @error('client_code') is-invalid @enderror" placeholder="e.g. CL-0001" value="{{ old('client_code', $client->client_code) }}" maxlength="50" required>
                                @error('client_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-8">
                                <label class="form-label small fw-semibold">Client / Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $client->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $client->email) }}">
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
                                           value="{{ old('phone', $client->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text text-muted">Enter exactly 10 digits without spaces or country code (+91).</div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold">GST Number</label>
                                <input type="text" name="gst_number" class="form-control font-monospace @error('gst_number') is-invalid @enderror" value="{{ old('gst_number', $client->gst_number) }}">
                                @error('gst_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Site / Delivery Address</label>
                                <textarea name="site_address" class="form-control @error('site_address') is-invalid @enderror" rows="2">{{ old('site_address', $client->site_address) }}</textarea>
                                @error('site_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Permanent / Registered Office Address</label>
                                <textarea name="permanent_address" class="form-control @error('permanent_address') is-invalid @enderror" rows="2">{{ old('permanent_address', $client->permanent_address) }}</textarea>
                                @error('permanent_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-3 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary-erp d-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle"></i>
                            <span>Update Client</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
