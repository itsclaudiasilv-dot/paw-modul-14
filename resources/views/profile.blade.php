@extends('layouts.app')

@section('content')
    <div class="container-sm my-5">
        <div class="row justify-content-center">
            <div class="p-5 bg-light rounded-3 border col-md-8 col-lg-6">
                <div class="mb-3 text-center">
                    <i class="bi-person-circle fs-1"></i>
                    <h4 class="mt-2">My Profile</h4>
                </div>
                <hr>
                <div class="mb-3">
                    <label class="form-label fw-bold">Name</label>
                    <div class="form-control bg-white">{{ Auth::user()->name }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <div class="form-control bg-white">{{ Auth::user()->email }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
