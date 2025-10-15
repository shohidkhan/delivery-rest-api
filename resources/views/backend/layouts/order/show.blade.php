@extends('backend.app')
@section('title', 'Order Details')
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

                    <li class="breadcrumb-item text-muted">  Order Details </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid my-5">
            <div class="card order-card p-4">
                <div class="d-flex justify-content-between mb-3">
                <h4>Order #{{ $data->order_number }}</h4>
                <span class="text-muted">{{ $data->created_at->format('d M Y') }}</span>
                </div>

                <div class="row mb-4">
                <div class="col-md-10">
                    <h6>Customer Info</h6>
                    <p class="mb-1">{{ $data->user->name }}</p>
                    <p class="mb-1">{{ $data->user->email }}</p>
                    <p class="mb-0">{{ $data->user->phone_number }}</p>
                </div>
                <div class="col-md-2">
                    <h6>Shipping Info</h6>
                    <p class="mb-1">Shipping Address: {{$data->address->street . ', ' . $data->address->city . ', ' . $data->address->state . ', ' . $data->address->country }}</p>
                </div>
                </div>

                <h6 class="mb-3">Items</h6>
                <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>Item</th>
                        <th>Name</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th class="text-end">Total</th>
                    </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->items as $item)
                            <tr>
                                <td><img src="{{ asset($item->product->photo) }}" class="item-img" style="width: 50px;" alt="Item 1"></td>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ $item->product->price }}</td>
                                <td class="text-end">${{ $item->product->price * $item->quantity }}</td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
                </div>

                <div class="order-summary text-end">
                {{-- <p>Subtotal: <strong>$45.00</strong></p>
                <p>Shipping: <strong>$5.00</strong></p> --}}
                <h5>Total: <strong>${{ $data->total_amount }}</strong></h5>
                </div>
            </div>
        </div>
    </section>
@endsection
