@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Home</h1>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Voters</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalVoters }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Voters Registered Today</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $todayRegistered }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">Attend Count</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $attendCount }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
