@extends('layouts.app')
@section('content')
    <div class="container-xxl">
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Edit Settings</h4>
                            </div><!--end col-->
                        </div> <!--end row-->
                    </div><!--end card-header-->
                    <div class="card-body pt-0">
                        <form id="form-validation-2" class="form" method="POST"
                            action="{{ route('settings.update', $row->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <label for="title" class="form-label">Title</label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text"
                                    name="title" placeholder="Enter Username" value="{{ $row->title ?? old('title') }}" required>
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="email" class="form-label">Email</label>
                                <input class="form-control @error('email') is-invalid @enderror" type="email"
                                    name="email" placeholder="Enter Email" value="{{ $row->email ?? old('email') }}" required>
                            </div>
                            <div class="mb-2">
                                <label for="phone" class="form-label">Phone</label>
                                <input class="form-control @error('phone') is-invalid @enderror" type="text"
                                    name="phone" placeholder="Enter Phone" value="{{ $row->phone ?? old('phone') }}" required>
                            </div>
                            <div class="mb-2">
                                <label for="telegram" class="form-label">Telegram</label>
                                <input class="form-control @error('telegram') is-invalid @enderror" type="text"
                                    name="telegram" placeholder="Enter Telegram" value="{{ $row->telegram ?? old('telegram') }}" required>
                            </div>
                            <div class="mb-2">
                                <label for="facebook" class="form-label">Facebook</label>
                                <input class="form-control @error('facebook') is-invalid @enderror" type="text"
                                    name="facebook" placeholder="Enter Facebook" value="{{ $row->facebook ?? old('facebook') }}" required>
                            </div>
                            <div class="mb-2">
                                <label for="instagram" class="form-label">Instagram</label>
                                <input class="form-control @error('instagram') is-invalid @enderror" type="text"
                                    name="instagram" placeholder="Enter Instagram" value="{{ $row->instagram ?? old('instagram') }}" required>
                            </div>
                            <div class="mb-2">
                                <label for="youtube" class="form-label">Youtube</label>
                                <input class="form-control @error('youtube') is-invalid @enderror" type="text"
                                    name="youtube" placeholder="Enter Youtube" value="{{ $row->youtube ?? old('youtube') }}" required>
                            </div>
                            <div class="mb-2">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="" cols="30" rows="2">{{$row->description ?? old('description') }}</textarea>
                            </div>
                             <div class="mb-2">
                                <label for="logo" class="form-label">Logo</label>
                                <input type="file" class="form-control" name="logo"
                                    onchange="loadFile(event)"></input>
                                <img id="output" class="mt-2" width="100" src="{{asset($row->logo)}}" />
                                @error('logo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-primary">Update</button>
                        </form><!--end form-->
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!--end col-->
        </div><!--end row-->

    </div>
@endsection
