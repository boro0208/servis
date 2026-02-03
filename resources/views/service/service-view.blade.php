@extends('layouts.app')
@section('content')
    <div class="px-5 py-3 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <div class="row justify-content">
                <div class="col-md-11 mb-3">
                    <h2>Service details</h2>
                </div>
                <div class="col-md-1">
                    <div class="float-end">
                        <a href="{{ route('service.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
                <br>
                <div class="col-md-12">
                    <br><br>
                    <div class="title">
                        <strong>Name: </strong> {{ $service->name }}
                    </div>
                    <br>
                    <div class="location">
                        <strong>Location: </strong> {{ $service->location }}
                    </div>
                    <br>
                    <div class="description">
                        <strong>Description: </strong> {{ $service->description }}
                    </div>
                    <br>
                </div>
            </div>
        </div>

        <hr class="my-4">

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

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Service offers</h5>

                <a href="{{ route('service.offer.create', $service->id) }}" class="btn btn-sm btn-success">
                    + Add offer
                </a>
            </div>

            <div class="card-body p-0">
                @if ($service->serviceOffers->count())
                    <table class="table table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Duration (min)</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($service->serviceOffers as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->duration }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('service.offer.edit', [$item->id, $item->service_id]) }}"
                                                class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('service.offer.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this record?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="p-4 text-center text-muted">
                        No services added yet.
                    </div>
                @endif
            </div>
        </div>

    </div>
@endsection
