@extends('layouts.app')
@section('content')
    <div class="px-5 py-3 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <div class="row justify-content">
                <div class="col-md-11 mb-3">
                    <h2>Edit Service</h2>
                </div>
                <div class="col-md-1">
                    <div class="float-end">
                        <a href="{{ route('service.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
                <br>
                <div class="col-md-12">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-error" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form action="{{ route('service.update', ['service' => $service->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="name">Name:</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ $service->name }}">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="location">Location:</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                id="location" name="location" value="{{ $service->location }}">
                            @error('location')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="description">Description:</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description"
                                rows="5">{{ $service->description }}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-warning float-end">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    @endsection
