@extends('layouts.app')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <div class="row justify-content-center">
                <div class="col-md-10 mb-3">
                    <h2>Services</h2>
                </div>
                <div class="col-md-2">
                    <div class="float-right">
                        <a href="{{ route('service.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Add new
                            service</a>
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
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">#</th>
                                <th>Service Name</th>
                                <th>Service Location</th>
                                <th width="10%">
                                    <center>Description</center>
                                </th>
                                <th width="18%">
                                    <center>Action</center>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($services as $service)
                                <tr>
                                    <th>{{ $service->id }}</th>
                                    <td>{{ $service->name }}</td>
                                    <td>{{ $service->location }}</td>
                                    <td>
                                        {{ $service->description }}
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a href="{{ route('service.show', $service->id) }}"
                                                class="btn btn-sm btn-primary">
                                                Show
                                            </a>

                                            <a href="{{ route('service.edit', $service->id) }}"
                                                class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('service.destroy', $service->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this record?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <center>No data found</center>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
