@extends('layouts/app1')
@section('content')


    <div class="container-fluid ">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4> show Category detail
                                                <a href="{{ url('category') }}" class="btn btn-danger float-end">Back</a>
                                            </h4>
                                        </div>
                                        <div class="card-body">

                                            <div class="mb-3">
                                                <label>Name</label>
                                                <p>
                                                    {{ $category->name }}
                                                </p>

                                                <div class="mb-3">
                                                    <label>Description</label>
                                                    <p>
                                                        {{ $category->description }}
                                                    </p>



                                                    <div class="mb-3">
                                                        <label>Status</label><br>
                                                        </br>
                                                        <p>
                                                            {{ $category->status == 1 ? 'checked' : '' }}
                                                        </p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endsection
