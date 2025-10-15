@extends('backend.app')
@section('title', 'Edit Category')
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
                <ul class="breadcrumb fw-semibold fs-base my-1">>

                    <li class="breadcrumb-item text-muted">  Edit product </li>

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
                <div class="col-md-12">

                    <div class="card">
                        <h1 class="mt-3 ms-3 card-title">Edit product</h1>
                        <div class="card-body">
                            {{-- {{ $data }} --}}
                            <form action="{{ route('admin.product.update',$data->id)}}" method="POST" enctype="multipart/form-data">
                                    @method('PUT')
                                    @csrf

                                     <div class="row">
                                     <div class="col-lg-6">
                                        <label for="name" class="form-label">Name</label>
                                        <input name="name" id="name" value="{{ old('name',$data->name) }}"  id="description"  class="form-control @error('name') is-invalid @enderror"
                                            placeholder="Enter name">
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class=" form-group col-lg-6">
                                        <label for="sub_category">Category</label>
                                        <select name="sub_category_id" id="sub_category" class="form-control">
                                            <option value="">Select Category</option>
                                            @foreach ($subcategories as $category)
                                                <option value="{{ $category->id }}" {{ old('sub_category_id',$data->sub_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>

                                        @error('sub_category_id')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                     <div class="col-lg-4 mt-4">
                                        <label for="price" class="form-label">Price</label>
                                        <input name="price" id="price" value="{{ old('price',$data->price) }}"  id="description"  class="form-control @error('price') is-invalid @enderror"
                                            placeholder="Enter price">
                                        @error('price')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                     <div class="col-lg-4 mt-4">
                                        <label for="size" class="form-label">size</label>
                                        <input name="size" id="size" value="{{ old('size',$data->size) }}"  id="description"  class="form-control @error('size') is-invalid @enderror"
                                            placeholder="Enter size">
                                        @error('size')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                     <div class="col-lg-4 mt-4">
                                        <label for="measurement_unit" class="form-label">Measurement Unit</label>
                                        <input name="measurement_unit" id="measurement_unit" value="{{ old('measurement_unit',$data->measurement_unit) }}"  id="description"  class="form-control @error('measurement_unit') is-invalid @enderror"
                                            placeholder="Enter measurement unit">
                                        @error('measurement_unit')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                   </div>

                                    <div class="mt-4">
                                        <label for="description" class="form-label">description</label>
                                        <textarea name="description" id="description" id="description"  class="form-control @error('description') is-invalid @enderror"
                                            placeholder="Enter description" rows="5">{{ old('description',$data->description) }}</textarea>
                                        @error('description')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mt-4">
                                        <div class="form-group">
                                            <label for="photo">Photo:</label>
                                            <input type="file" class="dropify @error('photo') is-invalid @enderror" name="photo"
                                                    id="photo"
                                                    data-default-file="@isset($data){{ asset($data->photo) }}@endisset" />
                                        </div>
                                        @error('photo')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mt-4">
                                        <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                        <a href="{{ route('admin.product.index') }}" class="btn btn-danger btn-lg">Back</a>
                                    </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
