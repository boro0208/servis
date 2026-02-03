@extends('layouts.app')
@section('content')
    <div class="px-5 py-3 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <div class="row justify-content">
                <div class="col-md-11 mb-3">
                    <h2>Edit Offer</h2>
                </div>
                <div class="col-md-1">
                    <div class="float-end">
                        <a href="{{ route('service.show', $serviceOffer->service_id) }}" class="btn btn-primary">Back</a>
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
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form action="{{ route('service.offer.update', $serviceOffer->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="service_id"
                            value="{{ $serviceOffer->id }}"class="form-control @error('service_id') is-invalid @enderror">
                        @error('service_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror

                        <div class="form-group mb-3">
                            <label for="name">Name:</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ $serviceOffer->name }}">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="duration">Duration:</label>
                            <input type="number" class="form-control @error('duration') is-invalid @enderror"
                                id="duration" name="duration" value="{{ $serviceOffer->duration }}">
                            @error('duration')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-warning mt-3 float-end">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
