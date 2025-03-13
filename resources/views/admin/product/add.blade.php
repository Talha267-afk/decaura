@extends('admin.layout.layout')
@section('title', 'Add Products')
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
                                    <form id="addProduct">
                                        @csrf
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input type="text"  name="name" class="form-control" placeholder="Enter Product Name" />
                                        </div>

                                        <label>Category</label>
                                        <select name="category_id" class="form-control select2 mb-3">
                                            <option disabled selected>Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->category }}</option>
                                            @endforeach
                                        </select>

                                        <div class="form-group">
                                            <label>Sale</label>
                                            <div>
                                                <input name="sale" type="number" class="form-control"
                                                    placeholder="Enter Sale Percentage" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Delivery Days</label>
                                            <div>
                                                <input name="days" type="text" class="form-control"
                                                    placeholder="Enter estimated delivery days" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Image 1</label>
                                            <div>
                                                <input name="image_1" type="file" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Image 2</label>
                                            <div>
                                                <input name="image_2" type="file" class="form-control" />
                                            </div>
                                        </div>

                                </div>
                                <div class="col-lg-6 ">
                                    <label>Availaiblity</label>
                                    <select name="availaiblity" class="form-control select2 mb-3">
                                        <option selected disabled>Select Availaiblity</option>
                                        <option>Instock</option>
                                        <option>Outstock</option>
                                    </select>
                                    <label>Size</label>
                                    <select name="size[]" class="form-control select2 mb-3" id="size" multiple>
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->size }}">{{ $size->size }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-group">
                                        <label>Price</label>
                                        <div>
                                            <input name="price" type="integer" class="form-control" placeholder="Enter Product Price"  autofocus/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Review Stars</label>
                                        <div>
                                            <input name="stars" type="number" class="form-control" step="0.5" min="0.5"
                                                max="5" placeholder="Enter Review Stars" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Image 3</label>
                                        <div>
                                            <input name="image_3" type="file" class="form-control" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Image 4</label>
                                        <div>
                                            <input name="image_4" type="file" class="form-control" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <label>New Arrival</label>
                                    <select name="new_arrival" class="form-control select2 mb-3">
                                        <option selected disabled>Select</option>

                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>Best Seller</label>
                                    <select name="best_seller" class="form-control select2 mb-3">
                                        <option selected disabled>Select</option>

                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>On Sale</label>
                                    <select name="on_sale" class="form-control select2 mb-3">
                                        <option selected disabled>Select</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <div>
                                            <textarea name="description" class="form-control" rows="4"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end row -->
                        </div>
                        <div>
                            <button type="submit" class="mb-3 btn btn-secondary waves-effect waves-light float-right">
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
<script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.1.0/dist/js/multi-select-tag.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.polyfills.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>


    <script>
        $('#addProduct').on("submit", function(e) {
            e.preventDefault();
            const formData = new FormData($(this)[0]);
            ajaxCall('{{ route('admin.product.store') }}', formData, function(response) {
                if (response.success) {
                    redirectTo('{{ route('admin.product.list') }}');
                }
            }, $(this).find('button[type="submit"]'));
        });
    </script>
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
@endsection
