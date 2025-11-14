@extends('layouts.app1')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm border-1">
                    <div
                        class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center bg-primary text-white">
                        <h4 class="mb-2 mb-md-0">Brand List</h4>
                        <a href="{{ url('brand/create') }}" class="btn btn-light btn-sm mt-2 mt-md-0">
                            <i class="bi bi-plus-circle"></i> Add Brand
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th>ID</th>
                                        <th>Brand Name</th>
                                        <th>Brand Image</th>
                                        {{-- <th>Status</th> --}}
                                        <th style="min-width: 220px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($brands as $brand)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $brand->name }}</td>
                                            <td class="text-center">
                                                @if ($brand->image)
                                                    <img src="{{ asset($brand->image) }}" alt="Brand Image" width="70"
                                                        height="70">
                                                @else
                                                    <span>No Image</span>
                                                @endif
                                            </td>
                                            {{-- <td class="text-center">
                                                <span class="badge bg-{{ $brand->status == 1 ? 'success' : 'secondary' }}">
                                                    {{ $brand->status == 1 ? 'Visible' : 'Hidden' }}
                                                </span>
                                            </td> --}}
                                            <td>
                                                <div
                                                    class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                                                    <a href="{{ route('brand.show', $brand->id) }}"
                                                        class="btn btn-info btn-sm">Show</a>
                                                    <a href="{{ route('brand.edit', $brand->id) }}"
                                                        class="btn btn-warning btn-sm">Edit</a>
                                                    <form action="{{ route('brand.destroy', $brand->id) }}" method="POST"
                                                        onsubmit="return confirm('Are you sure?')" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No brands found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
