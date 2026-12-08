@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card mb-4">
            <div class="card-header">My Profile</div>
            <div class="card-body">
                <p class="mb-2"><strong>Name:</strong> {{ Auth::user()->name }}</p>
                <p class="mb-0"><strong>Email:</strong> {{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    @include('default')
@endsection
