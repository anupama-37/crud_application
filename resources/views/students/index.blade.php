@extends('students.layout')
@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h2>Laravel CRUD</h2>
                </div>
                <div class="card-body">
                    <a href="{{ url('/student/create') }}" class="btn btn-success">Add New</a>
                    <br/><br/>
                    <table class="table">
                        <thead>
                            <tr><th>#</th><th>Name</th><th>Address</th><th>Mobile</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->address }}</td>
                                <td>{{ $student->mobile }}</td>
                                <td>
                                    <a href="{{ url('/student/' . $student->id) }}" class="btn btn-info">View</a>
                                    <a href="{{ url('/student/' . $student->id . '/edit') }}" class="btn btn-primary">Edit</a>
                                    <form method="POST" action="{{ url('/student/' . $student->id) }}" style="display:inline;">
                                        @csrf @method("DELETE")
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Confirm delete?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
