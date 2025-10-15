@extends('backend.app')
@section('title', 'Warehouse Settings')
@section('page-content')

<div class="toolbar" id="kt_toolbar">
    <div class="flex-wrap container-fluid d-flex flex-stack flex-sm-nowrap">
        <div class="flex-wrap d-flex flex-column align-items-start justify-content-center me-2">
            <h1 class="text-dark fw-bold fs-2">
                @yield('title') <small class="text-muted fs-6 fw-normal ms-1"></small>
            </h1>
            <ul class="breadcrumb fw-semibold fs-base" style="padding: 0 0 0 5px;">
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
            <div class="mb-4 card-style">
                <div class="card card-body">
                    <form method="POST" action="{{ route('admin.settings.warehouse.update') }}">
                        @csrf
                        <div class="row">
                            <div class="mt-3 col-md-6">
                                <div class="input-style-1">
                                    <label for="name">Warehouse Name:</label>
                                    <input type="text" id="name" name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $warehouse->name ?? '') }}"
                                           placeholder="Enter warehouse name" />
                                    @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-3 col-md-3">
                                <div class="input-style-1">
                                    <label for="latitude">Latitude:</label>
                                    <input type="text" id="latitude" name="latitude"
                                           class="form-control @error('latitude') is-invalid @enderror"
                                           value="{{ old('latitude', $warehouse->latitude ?? '') }}"
                                           placeholder="Click on map" readonly />
                                    @error('latitude')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-3 col-md-3">
                                <div class="input-style-1">
                                    <label for="longitude">Longitude:</label>
                                    <input type="text" id="longitude" name="longitude"
                                           class="form-control @error('longitude') is-invalid @enderror"
                                           value="{{ old('longitude', $warehouse->longitude ?? '') }}"
                                           placeholder="Click on map" readonly />
                                    @error('longitude')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="input-style-1">
                                    <label for="base_charge">Base Delivery Charge:</label>
                                    <input type="number" step="0.01" id="base_charge" name="base_charge"
                                           class="form-control @error('base_charge') is-invalid @enderror"
                                           value="{{ old('base_charge', $warehouse->base_charge ?? '') }}"
                                           placeholder="e.g. 50" />
                                    @error('base_charge')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-style-1">
                                    <label for="per_km_rate">Per KM Rate:</label>
                                    <input type="number" step="0.01" id="per_km_rate" name="per_km_rate"
                                           class="form-control @error('per_km_rate') is-invalid @enderror"
                                           value="{{ old('per_km_rate', $warehouse->per_km_rate ?? '') }}"
                                           placeholder="e.g. 10" />
                                    @error('per_km_rate')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label>Pick Location on Map:</label>
                            <div id="map" style="height: 400px; border: 1px solid #ccc;"></div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">Save</button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-lg">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Google Maps Script --}}
<script>
function initMap() {
    let lat = parseFloat(document.getElementById('latitude').value) || 23.8103;
    let lng = parseFloat(document.getElementById('longitude').value) || 90.4125;

    let map = new google.maps.Map(document.getElementById("map"), {
        center: { lat: lat, lng: lng },
        zoom: 12
    });

    let marker = new google.maps.Marker({
        position: { lat: lat, lng: lng },
        map,
        draggable: true
    });

    marker.addListener('dragend', function(e) {
        document.getElementById('latitude').value = e.latLng.lat();
        document.getElementById('longitude').value = e.latLng.lng();
    });

    map.addListener('click', function(e) {
        marker.setPosition(e.latLng);
        document.getElementById('latitude').value = e.latLng.lat();
        document.getElementById('longitude').value = e.latLng.lng();
    });
}
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBp3XnoSN2LpKsNi6Y3qROX2vqX_reZ4PY&callback=initMap" async defer></script>
@endsection
