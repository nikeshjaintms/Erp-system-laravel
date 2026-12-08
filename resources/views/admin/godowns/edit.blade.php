@extends('layouts.admin')

@section('title', 'Edit Godown - ' . $godown->name)
@section('page_title', 'Edit Godown')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.godowns.index') }}">Godown Master</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit {{ $godown->name }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-8">
        <div class="card-erp">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square text-primary"></i>
                <span class="fw-semibold">Edit Godown Facility Details</span>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.godowns.update', $godown) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Please check errors:</h6>
                            <ul class="mb-0 small ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-12 col-md-8">
                            <label class="form-label small fw-semibold">Godown Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" placeholder="e.g. SUMIT SHUTTERING STORE(GJ)" value="{{ old('name', $godown->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold">Godown Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control form-control-sm font-monospace text-uppercase @error('code') is-invalid @enderror" placeholder="e.g. SSS-GJ" value="{{ old('code', $godown->code) }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold">City / Region</label>
                            <input type="text" name="city" class="form-control form-control-sm @error('city') is-invalid @enderror" placeholder="e.g. Ahmedabad" value="{{ old('city', $godown->city) }}">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold">In-Charge / Manager Name</label>
                            <input type="text" name="incharge_name" class="form-control form-control-sm @error('incharge_name') is-invalid @enderror" placeholder="Manager Name" value="{{ old('incharge_name', $godown->incharge_name) }}">
                            @error('incharge_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold">Contact Number</label>
                            <input type="text" name="contact_number" class="form-control form-control-sm font-monospace @error('contact_number') is-invalid @enderror" placeholder="10 Digit Phone" value="{{ old('contact_number', $godown->contact_number) }}">
                            @error('contact_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Physical Yard / Storage Address</label>
                            <textarea name="address" class="form-control form-control-sm @error('address') is-invalid @enderror" rows="3" placeholder="Complete address of the godown yard...">{{ old('address', $godown->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Internal Notes / Instructions</label>
                            <textarea name="notes" class="form-control form-control-sm @error('notes') is-invalid @enderror" rows="2" placeholder="Material handling capacity, gate clearance instructions, etc.">{{ old('notes', $godown->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveCheck" {{ old('is_active', $godown->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="isActiveCheck">
                                    Active Facility (Available for Stock Dispatches &amp; Ledger Movements)
                                </label>
                            </div>
                        </div>

                        <div class="col-12 border-top pt-3 mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.godowns.index') }}" class="btn btn-sm btn-outline-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-sm btn-primary-erp px-4">
                                <i class="bi bi-check2-circle me-1"></i> Update Godown
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
