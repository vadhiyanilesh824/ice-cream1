@extends('layouts.app1')
@section('title', 'Category')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card shadow-sm border-1">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center bg-primary text-white">
                    <h4 class="mb-2 mb-md-0">Categories List</h4>
                    <a href="{{ url('category/create') }}" class="btn btn-light btn-sm mt-2 mt-md-0">
                        <i class="bi bi-plus-circle"></i> Add Category
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light text-center">                                  <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th style="min-width: 150px;">Action</th>
                                </tr>
                            </thead>
                             <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->description }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('category.show', $category->id) }}" class="btn btn-info btn-sm">Show</a>
                                            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('category.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No categories found.</td>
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
