@extends('backend.layouts.master')
@section('title',"People you may know");
@section('content')
<div class="row">

    <div class="col-12">
        @include('message')
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center">
                    <div>
                        <h4 class="card-title">People you may know</h4>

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

                            @if(!empty($users))
                            @foreach ($users as $user)
                            <tr>
                                <td class="px-0">
                                    <a href="{{route('show.profile',$user->id)}}">
                                        <div class="d-flex align-items-center">

                                            <img src="{{ asset('assets/images/profile/user-3.jpg') }}"
                                                class="rounded-circle" width="40" alt="flexy" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder">{{ $user->name??'' }}</h6>
                                                <span class="text-muted">Facebook User</span>
                                            </div>

                                        </div>
                                    </a>
                                </td>
                                <td class="px-0">{{ $user->email }}</td>
                                <td class="px-0">{{ date('d M Y',strtotime($user->created_at)) }}</td>
                                <td class="px-0 text-dark fw-medium text-end">

                                    @if (in_array($user->id, $sentRequests))
                                    <span class="badge bg-info"> Request
                                        Sent</span>
                                    @else
                                    <a href="{{ route('add.friend', $user->id) }}" class="btn btn-primary"><i
                                            class="fa-solid fa-user-plus"></i> Add
                                        Friend</a>
                                    @endif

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
