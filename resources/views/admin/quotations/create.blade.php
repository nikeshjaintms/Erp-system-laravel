@extends('layouts.admin')

@section('title', 'Create Quotation - Shuttering Quotation')
@section('page_title', 'Create Quotation')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Operations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.quotations.index') }}">Quotations</a></li>
    <li class="breadcrumb-item active" aria-current="page">New Quotation</li>
@endsection

@section('content')
<form action="{{ route('admin.quotations.store') }}" method="POST" id="quotationForm" novalidate>
    @csrf
    @include('admin.quotations.partials.form')
</form>
@endsection
