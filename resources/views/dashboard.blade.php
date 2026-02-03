@extends('layouts.app')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">

            @session('success')
                <div class="alert alert-success" role="alert">
                    {{ $value }}
                </div>
            @endsession

            @session('error')
                <div class="alert alert-danger" role="alert">
                    {{ $value }}
                </div>
            @endsession

            <h1 class="display-5 fw-bold">Hi, {{ auth()->user()->name }}</h1>
            <p class="col-md-8 fs-4">Welcome to dashboard.<br /></p>
        </div>
    </div>
@endsection
