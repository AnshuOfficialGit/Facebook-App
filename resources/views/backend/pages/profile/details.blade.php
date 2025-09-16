@extends('backend.layouts.master')
@section('title',"Profile");
@section('content')
<div class="row">
    <div class="col-12">
        @include('message')
        <div class="d-md-flex align-items-center">
            <div>
                <h4 class="card-title">Profile</h4>
            </div>
        </div>

        <div class="mt-4">
            <div class="row g-4">
                <div class="col-12">
                    <div class="border-0 shadow-sm card">
                        <div class="card-body">
                            <form action="{{ route('users.profile.update') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf


                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        value="{{ old('name', $user->name) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control"
                                        value="{{ old('email', $user->email) }}" readonly>
                                </div>



                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary">Update Profile</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
@endsection