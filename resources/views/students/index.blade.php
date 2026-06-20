@extends('layouts.app')

@section('title', 'Students List')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add New Student</a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>Email</th>
                    <th>Teacher</th>
                    <th>Hobbies</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->father_name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->teacher ? $student->teacher->name : 'N/A' }}</td>
                    <td>
                        @if($student->hobbies->isNotEmpty())
                            {{ $student->hobbies->pluck('name')->join(', ') }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td><a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection