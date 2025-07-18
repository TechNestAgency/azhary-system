@extends('layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Error</h4>
                </div>
                <div class="card-body">
                    <p>{{ $message ?? 'An error occurred.' }}</p>
                    <a href="{{ route('students.index') }}" class="btn btn-primary">Back to Students</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 