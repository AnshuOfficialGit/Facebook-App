@extends('backend.layouts.guest')
@section('content')
<div class="row justify-content-center w-100">
    <div class="col-md-8 col-lg-6 col-xxl-3">
        <div class="mb-0 card">
            <div class="card-body">
                <a href="#" class="py-3 text-center text-nowrap logo-img d-block w-100">
                    <h4>Facebook App</h4>
                </a>
                <form action="{{ route('authenticate') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email"
                            placeholder="Enter your email!!">
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password"
                            placeholder="Enter your password!!">
                    </div>
                    <button type="submit" class="py-8 mb-4 btn btn-primary w-100 fs-4 rounded-2">Sign
                        In</button>
                    <div class="d-flex align-items-center justify-content-center">
                        <a class="btn btn-outline-primary fw-bold ms-2" href="{{ url('auth/facebook') }}"><i
                                class="fa-brands fa-facebook-f"></i> Login with
                            Facebook</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection