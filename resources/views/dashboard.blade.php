@extends('layouts.app')

@section('content')
    <div class="row">
        @if (Auth::user()->role === 'admin')
            <div class="col mb-3 mb-sm-0">
                <div class="card" style="width: 20rem;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Users</h5>
                        <p class="card-text">{{ $userCount }}</p>
                    </div>
                </div>
            </div>
        @endif
        <div class="col">
            <div class="card" style="width: 20rem;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Tasks</h5>
                    <p class="card-text">{{ $taskCount }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
