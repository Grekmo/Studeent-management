@extends('layout')
@section('content')
    <div class="container mt-4 text-center">
        <h1>Welcome to the Student Management System</h1>
        <p>Manage your educational resources with ease.</p>

        <div class="row mt-5">
            <!-- Accessible to everyone -->
            <div class="col-md-6 mb-3">
                <a href="{{ url('/courses') }}" class="btn btn-primary w-100 py-3">View Courses</a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ url('/batches') }}" class="btn btn-primary w-100 py-3">View Batches</a>
            </div>

            @auth
                <!-- Only visible for logged-in users -->
                <div class="col-md-4 mb-3">
                    <a href="{{ url('/students') }}" class="btn btn-success w-100 py-3">Manage Students</a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="{{ url('/teachers') }}" class="btn btn-success w-100 py-3">Manage Teachers</a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="{{ url('/enrollments') }}" class="btn btn-success w-100 py-3">Manage Enrollments</a>
                </div>
            @endauth
        </div>
    </div>     
@endsection
