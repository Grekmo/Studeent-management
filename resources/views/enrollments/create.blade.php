@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Enrollments </div>
  <div class="card-body">
      
      <form action="{{ url('enrollments') }}" method="post">
        {!! csrf_field() !!}
        <label>Enrollment Num</label></br>
        <input type="text" name="enroll_no" id="enroll_no" class="form-control"></br>
        <label>Batche Name</label></br>
        <select name="batche_id" class="form-select" required>
          @foreach($batches as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
          @endforeach
        </select></br>
        <label>Student Name</label></br></br>
        @foreach($students as $id => $name)
          <div class="form-check">
              <input type="checkbox" name="student_ids[]" value="{{ $id }}" class="form-check-input">
              <label class="form-check-label">{{ $name }}</label>
          </div>
        @endforeach
        </br>
        <label>Join Date</label></br>
        <input type="date" name="join_date" id="join_date" class="form-control"></br>
        <label>Fee</label></br>
        <input type="number" name="fee" id="fee" class="form-control"></br>
        <input type="submit" value="Save" class="btn btn-success"></br>
    </form>
   
  </div>
</div>
 
@stop