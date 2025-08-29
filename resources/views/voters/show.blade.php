@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Voter Details</h2>

    <ul class="list-group">
        <li class="list-group-item"><strong>Name:</strong> {{ $voter->first_name }} {{ $voter->last_name }}</li>
        <li class="list-group-item"><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse($voter->dob)->format('m/d/Y') }}</li>
        <li class="list-group-item"><strong>Email:</strong> {{ $voter->email }}</li>
        <li class="list-group-item"><strong>Mobile:</strong> {{ $voter->mobile }}</li>
        <li class="list-group-item"><strong>Address:</strong> {{ $voter->address }}</li>
        <li class="list-group-item"><strong>Taluk:</strong> {{ $voter->taluk }}</li>
        <li class="list-group-item"><strong>District:</strong> {{ $voter->district }}</li>
        <li class="list-group-item"><strong>State:</strong> {{ $voter->state }}</li>
        <li class="list-group-item"><strong>UUID:</strong> {{ $voter->id }}</li>
    </ul>

    <a href="{{ route('voters.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
