@extends('backend.layouts.master')
@section('title',"Show Profile");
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
                            <form action="" method="POST" enctype="multipart/form-data">
                                @csrf


                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        value="{{ old('name', $friendUser->name) }}" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control"
                                        value="{{ old('email', $friendUser->email) }}" readonly>
                                </div>





                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <div class="row g-4">
                <div class="col-12">
                    <div class="border-0 shadow-sm card">
                        <div class="card-body">
                            <h5>Mutual Friends</h5>
                            @if(!empty($mutualFriends))
                            <ul class="list-group">
                                @foreach($mutualFriends as $mutual)
                                <li class="list-group-item d-flex align-items-center">
                                    <img src="{{ asset('storage/' . $mutual->profile_image) }}" alt="profile" width="40"
                                        class="rounded-circle me-2">
                                    {{ $mutual->name }}
                                </li>
                                @endforeach
                            </ul>
                            @else
                            <p>No mutual friends found.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection