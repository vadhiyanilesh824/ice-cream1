@extends('layouts.app1')
@section('content')
    <div class="container-fluid mt-3">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                        <h4 class="mb-0">Create Category</h4>
                        <a href="{{ url('category') }}" class="btn btn-danger btn-sm">Back</a>
                    </div>
                    <div class="card-body">
                         <form action="{{ route('category.store') }}" method="post">
                            @csrf

                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" />
                                @error('name')
                                    <span class="text-danger">{{ $message }}
                                    @enderror
                            </div>

                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" rows="3" class="form-control"></textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }}
                                    @enderror

                            </div>

                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endsection
