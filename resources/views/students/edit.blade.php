@extends('students.layout')
@section('content')

<div class="card">
    <div class="card-header">Edit Student</div>
    <div class="card-body">
        <form action="{{ url('student/' . $student->id) }}" method="post">
            @csrf @method("PATCH")
            <label>Name</label></br>
            <input type="text" name="name" value="{{ $student->name }}" class="form-control"></br>
            <label>Address</label></br>
            <input type="text" name="address" value="{{ $student->address }}" class="form-control"></br>
            <label>Mobile</label></br>
            <input type="text" name="mobile" value="{{ $student->mobile }}" class="form-control"></br>
            <input type="submit" value="Update" class="btn btn-success"></br>
        </form>
    </div>
</div>

@stop
