@php
    use Carbon\Carbon;

    $startTimeFormatted = old('start_time') 
        ? old('start_time') 
        : (isset($shift->start_time) ? Carbon::parse($shift->start_time)->format('H:i') : '');

    $endTimeFormatted = old('end_time') 
        ? old('end_time') 
        : (isset($shift->end_time) ? Carbon::parse($shift->end_time)->format('H:i') : '');
@endphp
@extends('backend.app')
@section('title', 'Edit Shift')
@section('page-content')
<div class="toolbar" id="kt_toolbar">
    <div class="flex-wrap container-fluid d-flex flex-stack flex-sm-nowrap">
        <div class="flex-wrap d-flex flex-column align-items-start justify-content-center me-2">
            <h1 class="text-dark fw-bold fs-2">@yield('title')</h1>
            <ul class="breadcrumb fw-semibold fs-base" style="padding-left: 5px;">
                <li class="breadcrumb-item text-muted">
                    <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a>
                </li>
                <li class="breadcrumb-item text-muted">@yield('title')</li>
            </ul>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-body mb-4">
                <form method="POST" action="{{ route('admin.shifts.update', ['id' => $shift->id]) }}">
                    @csrf
                    <div class="input-style-1">
                        <label for="name">Shift Name:</label>
                        <input type="text" id="name" name="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $shift->name) }}" placeholder="Enter Shift Name" />
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="input-style-1 mt-3">
                        <label for="start_time">Start Time:</label>
                        <input type="time" id="start_time" name="start_time" 
                            class="form-control @error('start_time') is-invalid @enderror" 
                            value="{{ $startTimeFormatted }}" />
                        @error('start_time')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="input-style-1 mt-3">
                        <label for="end_time">End Time:</label>
                        <input type="time" id="end_time" name="end_time" 
                            class="form-control @error('end_time') is-invalid @enderror" 
                            value="{{ $endTimeFormatted }}" />
                        @error('end_time')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Update</button>
                        <a href="{{ route('admin.shifts.index') }}" class="btn btn-danger btn-lg ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
