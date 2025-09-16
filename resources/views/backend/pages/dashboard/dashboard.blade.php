@extends('backend.layouts.master')
@section('title',"Dashboard");
@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-md-flex align-items-center">
            <div>
                <h4 class="card-title">Dashboard</h4>
            </div>
        </div>
        <div class="mt-4">
            <div class="row g-4">

                <!-- Card 1: Total Users -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="border-0 shadow-sm card">
                        <div class="text-center card-body">
                            <h5 class="card-title">Total Users</h5>
                            <p class="card-text display-6">{{ $users??0 }}</p>
                            <i class="fa-solid fa-users fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Friends -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="border-0 shadow-sm card">
                        <div class="text-center card-body">
                            <h5 class="card-title">Friends</h5>
                            <p class="card-text display-6">{{ $friends??0 }}</p>
                            <i class="fa-solid fa-user-friends fa-2x text-success"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Requests Sent -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="border-0 shadow-sm card">
                        <div class="text-center card-body">
                            <h5 class="card-title">Requests Sent</h5>
                            <p class="card-text display-6">{{ $requests??0 }}</p>
                            <i class="fa-solid fa-paper-plane fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection