@extends('layouts.app')

@section('content')
<div class="container text-center">
    <h1>404 - Page Not Found</h1>
    <p>Sorry, we couldn't find the page you were looking for.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Return Home</a>
</div>
@endsection
