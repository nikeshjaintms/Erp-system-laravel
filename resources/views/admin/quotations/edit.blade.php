@extends('layouts.admin')

@section('title', 'Edit Quotation #' . $quotation->quotation_no)
@section('page_title', 'Edit Quotation #' . $quotation->quotation_no)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.quotations.index') }}">Quotations</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit {{ $quotation->quotation_no }}</li>
@endsection

@section('content')
<form action="{{ route('admin.quotations.update', $quotation) }}" method="POST" id="quotationForm" novalidate>
    @csrf
    @method('PUT')
    @include('admin.quotations.partials.form', ['quotation' => $quotation])
</form>
@endsection
