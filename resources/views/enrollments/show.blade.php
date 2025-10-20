@extends('layout')
@section('content')
 
 
<div class="card">
  <div class="card-header">Enrollment Page</div>
  <div class="card-body">
   
 
        <div class="card-body">
        <h5 class="card-title">Enrolment Num : {{ $enrollments->enroll_no }}</h5>
        <p class="card-text">Batche : {{ $enrollments->batche->name }}</p>
        <p class="card-text">Student : </p>
        <ul>
          @foreach($enrollments->students as $student)
            <li>{{ $student->name }}</li>
          @endforeach
        </ul>
        <p class="card-text">Join Date : {{ $enrollments->join_date }}</p>
        <p class="card-text">Fee : {{ $enrollments->fee() }}</p>
  </div>
       
    </hr>
  
  </div>
</div>
@endsection