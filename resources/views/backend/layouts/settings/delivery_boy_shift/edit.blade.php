@php
use \Carbon\Carbon;
@endphp
@extends('backend.app')
@section('title', 'Edit Delivery Boy Shift Assignment')
@section('page-content')
<!-- Toolbar and Breadcrumbs -->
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

<!-- Form -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-body mb-4">
                <form method="POST" action="{{ route('admin.delivery_boy_shift.update', $deliveryBoyShift->id) }}">
                    @csrf
                    @method('POST')

                    <!-- Delivery Boy -->
                    <div class="input-style-1">
                        <label for="delivery_boy_id">Delivery Boy:</label>
                        <select id="delivery_boy_id" name="delivery_boy_id" 
                                class="form-control @error('delivery_boy_id') is-invalid @enderror">
                            <option value="">-- Select Delivery Boy --</option>
                            @foreach($deliveryBoys as $boy)
                                <option value="{{ $boy->id }}" 
                                    {{ (old('delivery_boy_id') ?? $deliveryBoyShift->delivery_boy_id) == $boy->id ? 'selected' : '' }}>
                                    {{ $boy->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('delivery_boy_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Shift -->
                    <div class="input-style-1 mt-3">
                        <label for="shift_id">Shift:</label>
                        <select id="shift_id" name="shift_id" 
                                class="form-control @error('shift_id') is-invalid @enderror">
                            <option value="">-- Select Shift --</option>
                            @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}" 
                                    {{ (old('shift_id') ?? $deliveryBoyShift->shift_id) == $shift->id ? 'selected' : '' }}>
                                    {{ $shift->name }} ({{ Carbon::parse($shift->start_time)->format('H:i') }} - {{ Carbon::parse($shift->end_time)->format('H:i') }})
                                </option>
                            @endforeach
                        </select>
                        @error('shift_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Update</button>
                        <a href="{{ route('admin.delivery_boy_shift.index') }}" class="btn btn-danger btn-lg ms-2">Cancel</a>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
