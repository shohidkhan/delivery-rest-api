@extends('backend.app')
@section('title', 'Assign order edit')
@section('page-content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary"> List of products </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Assign order edit</li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 offset-3">
                    <div class="card">
                        <h3 class="card-title mt-3 ms-3">Order Assign to  delivery boy</h3>
                        <div class="card-body">
                            <form action="{{ route('admin.assign.order.update', $data->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="delivery_boy_id">Delivery Boy</label>
                                    <select name="user_id" class="form-control" required>
                                        <option value="">Select Delivery Boy</option>
                                        @foreach($deliveryBoys as $boy)
                                            <option value="{{ $boy->id }}" {{ $boy->id == $data->user_id ? 'selected' : '' }}>{{ $boy->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mt-4">
                                    <label for="order_id">Pending Orders</label>
                                    <select name="order_id" class="form-control" required>
                                        <option value="">Select Order</option>
                                        @foreach($pendingOrders as $order)
                                            <option value="{{ $order->id }}" {{ $order->id == $data->order_id ? 'selected' : '' }}>#orderId {{ $order->id }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button class="btn btn-primary mt-4">Assign Order</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
