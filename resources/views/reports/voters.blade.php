@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Voters Report</h1>

    <form method="GET" action="{{ route('reports.voters') }}" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <select name="district" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Select District --</option>
                    @foreach($districts as $district)
                        <option value="{{ $district }}" {{ request('district') == $district ? 'selected' : '' }}>
                            {{ $district }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="state" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Select State --</option>
                    @foreach($states as $state)
                        <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>
                            {{ $state }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <a href="{{ route('reports.voters.export', request()->only(['district', 'state'])) }}" class="btn btn-success">
                    Export to Excel
                </a>
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>DOB</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Address</th>
                <th>Taluk</th>
                <th>District</th>
                <th>State</th>
                <th>Registered At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($voters as $voter)
                <tr>
                    <td>{{ $voter->first_name }}</td>
                    <td>{{ $voter->last_name }}</td>
                    <td>{{ $voter->dob }}</td> <!-- ✅ Fixed: dob is a string, already formatted -->
                    <td>{{ $voter->mobile }}</td>
                    <td>{{ $voter->email }}</td>
                    <td>{{ $voter->address }}</td>
                    <td>{{ $voter->taluk }}</td>
                    <td>{{ $voter->district }}</td>
                    <td>{{ $voter->state }}</td>
                    <td>{{ $voter->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $voters->withQueryString()->links() }}
</div>
@endsection
