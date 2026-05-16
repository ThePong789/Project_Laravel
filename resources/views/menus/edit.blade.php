@extends('layouts.app')
@section('content')
    <div class="container-xxl">
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Banner</h4>
                    </div>
                    <div class="card-body pt-0">
                        <form method="POST" action="{{ route('menus.update', $row->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-2">
                                <label for="title" class="form-label">Title</label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text"
                                    name="title" value="{{  $row->title ?? old('title') }}" required>
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="sub_title" class="form-label">Sub Title</label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text"
                                    name="sub_title" placeholder="Enter Username" value="{{ $row->sub_title ?? old('sub_title') }}" required>

                            </div>

                            <div class="mb-2">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="" cols="30" rows="2">{{$row->description ?? old('description')}}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
            URL.revokeObjectURL(output.src);
        }
    };
</script>
