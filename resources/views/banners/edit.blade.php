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
                    <form method="POST" action="{{ route('banners.update', $row->id) }}"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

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
                            <label class="form-label">Name</label>
                            <input class="form-control @error('name') is-invalid @enderror"
                                   type="text" name="name"
                                   value="{{ $row->name ?? old('name') }}" required>
                            @error('name')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="2">{{ $row->description ?? old('description') }}</textarea>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" name="image" onchange="loadFile(event)">
                            <img id="output" class="mt-2" width="100"
                                 src="{{ $row->image ? asset($row->image) : '' }}" />
                            @error('image')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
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
        output.onload = function() { URL.revokeObjectURL(output.src); }
    };
</script>
