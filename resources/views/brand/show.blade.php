@extends('layouts.app1')

@section('content')
<div class="container-fluid mt-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <h4 class="mb-0">Brand Details</h4>
                    <a href="{{ url('brand') }}" class="btn btn-danger btn-sm">Back</a>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label><strong>Name:</strong></label>
                        <p>{{ $brand->name }}</p>
                    </div>

                    <div class="mb-3">
                        <label><strong>Brand Image:</strong></label>
                        <p>
                            @if ($brand->image)
                                <img src="{{ asset('uploads/brands/' . $brand->image) }}" alt="Brand Image" width="150">
                            @else
                                <span class="text-muted">No image available</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <label><strong>Status:</strong></label>
                        <p>
                            @if ($brand->status == 1)
                                <span class="badge bg-success">Visible</span>
                            @else
                                <span class="badge bg-secondary">Hidden</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
