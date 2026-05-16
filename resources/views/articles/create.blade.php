@extends('layouts.app')
@section('content')
    <div class="container-xxl">
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Create Article</h4>
                            </div><!--end col-->
                        </div> <!--end row-->
                    </div><!--end card-header-->
                    <div class="card-body pt-0">
                        <form id="form-validation-2" class="form" method="POST" action="{{ route('articles.store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="mb-2">
                                <label for="menu_id" class="form-label">Menus</label>
                                <select name="menu_id" id="menu_id" class="form-select" required>
                                    <option value="" disabled selected>Select Menu</option>
                                    @foreach ($menu as $key => $menu)
                                        <option value="{{ $key }}">{{ $menu }}</option>
                                    @endforeach
                                </select>
                                @error('menu_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>

                            <div class="mb-2">
                                <label for="title" class="form-label">Title</label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text"
                                    name="title" placeholder="Enter Username" value="{{ old('title') }}" required>
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="sub_title" class="form-label">Sub Title</label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text"
                                    name="sub_title" placeholder="Enter Username" value="{{ old('sub_title') }}" required>

                            </div>

                            <div class="mb-2">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" name="content" id="" cols="30" rows="2"></textarea>
                            </div>
                            <div class="mb-2">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="" cols="30" rows="2"></textarea>
                            </div>
                             <div class="mb-2">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control" name="image"
                                    onchange="loadFile(event)"></input>
                                <img id="output" class="mt-2" width="100" />
                                @error('image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Save</button>
                        </form><!--end form-->
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!--end col-->
        </div><!--end row-->

    </div>
@endsection
<script>
    var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
            URL.revokeObjectURL(output.src)
        }
    };
</script>
