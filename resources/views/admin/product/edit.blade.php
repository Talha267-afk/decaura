@extends('admin.layout.layout')
@section('title', 'Edit Products')
@section('body')
@section('custom-css')
<link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />

<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

@endsection
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Decaura</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Products</a></li>
                                    <li class="breadcrumb-item active">Add</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Add Products</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="card-box">
                            <div class="row">
                                <div class="col-lg-6 ">
                                    <form id="editProduct">
                                        @csrf
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input type="text"  value="{{$editProduct->name}}" name="name" class="form-control" placeholder="Enter Product Name" />
                                        </div>
                                        <label>Category</label>
                                        <select name="category_id" class="form-control select2 mb-3">
                                            <option selected>Select Category</option>
                                            @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ $category->id == $editProduct->category_id  ? 'selected' : '' }}>{{ $category->category }}</option>
                                            @endforeach
                                        </select>
                                        <div class="form-group">
                                            <label>Sale</label>
                                            <div>
                                                <input name="sale" value="{{$editProduct->sale}}" type="text" class="form-control"
                                                    placeholder="Enter Sale Percentage" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Delivery Days</label>
                                            <div>
                                                <input name="days" value="{{$editProduct->days}}" type="text" class="form-control"
                                                    placeholder="Enter estimated delivery days" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Image 1</label>
                                            <div>
                                                <input name="image_1" value="{{$editProduct->image_1}}" type="file" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Image 2</label>
                                            <div>
                                                <input name="image_2" value="{{$editProduct->image_2}}" type="file" class="form-control" />
                                            </div>
                                        </div>

                                </div>
                                <div class="col-lg-6 ">
                                    <label>Availaiblity</label>
                                    <select value="{{$editProduct->availaiblity}}" name="availaiblity" class="form-control select2 mb-3">
                                        <option selected>{{$editProduct->availaiblity}}</option>
                                        <option>Instock</option>
                                        <option>Outstock</option>
                                    </select>

                                    <label>Size</label>
                                    @php
    $selectedSizes = json_decode($editProduct->size ?? '[]', true);
@endphp

<select name="size[]" class="form-control select2 mb-3" id="size" multiple>
    @foreach ($sizes as $size)
        <option value="{{ $size->size }}"
            @if (in_array($size->size, $selectedSizes)) selected @endif>
            {{ $size->size }}
        </option>
    @endforeach
</select>


                                    <div class="form-group">
                                        <label>Price</label>
                                        <div>
                                            <input name="price" value="{{ $editProduct->price }}" type="integer" class="form-control" placeholder="Enter Product Price"  autofocus/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Review Stars</label>
                                        <div>
                                            <input value="{{$editProduct->stars}}" name="stars" type="number" class="form-control" step="0.5" min="0.5"
                                                max="5" placeholder="Enter Review Stars" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Image 3</label>
                                        <div>
                                            <input value="{{$editProduct->image_3}}" name="image_3" type="file" class="form-control" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Image 4</label>
                                        <div>
                                            <input value="{{$editProduct->image_4}}" name="image_4" type="file" class="form-control" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row">
                                <div class="col-lg-4">
                                    <label>New Arrival</label>
                                    <select value="{{$editProduct->new_arrival}}" name="new_arrival" class="form-control select2 mb-3">
                                        @if($editProduct->new_arrival == 1)
                                        <option value="1" selected>Yes</option>
                                        @elseif ($editProduct->new_arrival == 0)
                                        <option value="0" selected>No</option>
                                        @endif
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label>Best Seller</label>
                                    <select value="{{$editProduct->best_seller}}" name="best_seller" class="form-control select2 mb-3">
                                            @if($editProduct->best_seller == 1)
                                            <option value="1" selected>Yes</option>
                                            @elseif ($editProduct->best_seller == 0)
                                            <option value="0" selected>No</option>
                                            @endif
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                </div>
                                <div class="col-lg-4">
                                    <label>On Sale</label>
                                    <select value="{{$editProduct->on_sale}}" name="on_sale" class="form-control select2 mb-3">
                                        @if($editProduct->on_sale == 1)
                                        <option value="1" selected>Yes</option>
                                        @elseif ($editProduct->on_sale == 0)
                                        <option value="0" selected>No</option>
                                        @endif
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <div>
                                            <textarea name="description" class="form-control" rows="4">{{$editProduct->description}}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-secondary waves-effect waves-light float-right">
                                Save
                            </button>
                        </div>
                        </form>
                        <!-- end card-box -->
                    </div>
                    <!-- end col-->

                </div>
                <!-- end row -->

            </div>
            <!-- end container-fluid -->

        </div>
    </div>
@endsection
@section('custom-js')
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.polyfills.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#size').select2({
            placeholder: "Select sizes",
            allowClear: true
        });
    });

            var input = document.querySelector('input[name=price]');
    new Tagify(input)
        </script>
    <script>
        $('#editProduct').on("submit", function(e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.product.update' , $editProduct->id) }}', formData, function(response) {

                if (response.success) {
                        redirectTo('{{route('admin.product.list') }}');
                    }
            }, $(this).find('button[type="submit"]'));
        });
    </script>
@endsection
