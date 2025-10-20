@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Edit Page</div>
  <div class="card-body">
      
      <form action="{{ url('enrollments/' .$enrollments->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")
        <input type="hidden" name="id" id="id" value="{{$enrollments->id}}" id="id" />
        <label>Enrollment Num</label></br>
        <input type="text" name="enroll_no" id="enroll_no" value="{{$enrollments->enroll_no}}" class="form-control"></br>
        <label>Batche Name</label></br>
        <select name="batche_id" class="form-select" required>
          @foreach($batches as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
          @endforeach
        </select></br>
        <label>Student Name</label></br>
        @foreach($students as $id => $name)
          <div class="form-check">
              <input type="checkbox" name="student_ids[]" value="{{ $id }}" class="form-check-input" {{ in_array($id, $selectedStudents) ? 'checked' : '' }}>
              <label class="form-check-label">{{ $name }}</label>
          </div>
        @endforeach
        <label>Join Date</label></br>
        <input type="date" name="join_date" id="join_date" value="{{$enrollments->join_date}}" class="form-control"></br>
        <label>Fee</label></br>
        <input type="text" name="fee" id="fee" value="{{$enrollments->fee}}" class="form-control"></br>
        <input type="submit" value="Update" class="btn btn-success"></br>
    </form>
   
  </div>
</div>
 
@stop