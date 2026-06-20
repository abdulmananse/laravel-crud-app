@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h1>Create New Student</h1>
        {{ html()->form('POST', route('students.store'))->open() }}

        @include('students.form')
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Create Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </div>

        {{ html()->form()->close() }}
    </div>
</div>
@endsection