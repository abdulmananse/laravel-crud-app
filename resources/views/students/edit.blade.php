@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h1>Edit Student</h1>
        {!! html()->modelForm($student, 'PUT', route('students.update', $student->id))->open() !!}

            @include('students.form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        
        {!! html()->form()->close() !!}
    </div>
</div>
@endsection