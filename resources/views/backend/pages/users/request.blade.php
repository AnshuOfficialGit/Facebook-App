@extends('backend.layouts.master')
@section('title',"Requests");
@section('content')
<div class="row">
    <div class="col-12">
        @include('message')
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center">
                    <div>
                        <h4 class="card-title">Friend Reuqest</h4>
                    </div>
                </div>
                <div class="mt-4 table-responsive">
                    <table class="table mb-0 align-middle text-nowrap varient-table fs-3" id="users-table">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">
                                    Username
                                </th>
                                <th scope="col" class="px-0 text-muted">Email</th>
                                <th scope="col" class="px-0 text-muted">Joined At</th>
                                <th scope="col" class="px-0 text-muted text-end">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($requests))
                            @foreach ($requests as $request)
                            <tr>
                                <td class="px-0">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('assets/images/profile/user-3.jpg') }}"
                                            class="rounded-circle" width="40" alt="flexy" />
                                        <div class="ms-3">
                                            <h6 class="mb-0 fw-bolder">{{ $request->users->name??'' }}</h6>
                                            <span class="text-muted">Facebook User</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-0">{{ $request->users->email }}</td>
                                <td class="px-0">{{ date('d M Y',strtotime($request->users->created_at)) }}</td>
                                <td class="px-0 text-dark fw-medium text-end">
                                    <a href="{{ route('accpet.request',$request->id) }}"
                                        class="btn btn-outline-primary">
                                        <i class="fa-solid fa-check"></i> Confirm
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
