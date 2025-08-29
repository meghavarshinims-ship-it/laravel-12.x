@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Voters</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('voters.create') }}" class="btn btn-primary mb-3">+ Register New Voter</a>

    <div id="voter-table">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>UUID</th>
                    <th>Name</th>
                    <th>DOB</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>District</th>
                    <th>State</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($voters as $voter)
                    <tr>
                        <td>{{ $voter->id }}</td>
                        <td>{{ $voter->first_name }} {{ $voter->last_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($voter->dob)->format('m/d/Y') }}</td>
                        <td>{{ $voter->mobile }}</td>
                        <td>{{ $voter->email }}</td>
                        <td>{{ $voter->district }}</td>
                        <td>{{ $voter->state }}</td>
                        <td>
                            <a href="{{ route('voters.show', $voter->id) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('voters.edit', $voter->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('voters.destroy', $voter->id) }}" method="POST" style="display:inline-block;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this voter?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">No voters found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="pagination-links">
        {{ $voters->links() }}
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // AJAX form submission
    function loadVoters(page = 1) {
        $.ajax({
            url: '{{ route('voters.index') }}?page=' + page, // Send the page number in the request
            method: 'GET',
            success: function (response) {
                // Update the table and pagination links dynamically
                $('#voter-table').html(response.voters);
                $('#pagination-links').html(response.pagination);
            },
            error: function (xhr) {
                // Handle errors
                alert('Error loading voters data.');
            }
        });
    }

    // Load the first page of voters when the page loads
    $(document).ready(function () {
        loadVoters();
    });

    // Attach a click event to handle pagination link clicks
    $(document).on('click', '.pagination a', function (e) {
        e.preventDefault();
        var page = $(this).attr('href').split('page=')[1]; // Get the page number from the URL
        loadVoters(page); // Load the voters for the selected page
    });
</script>
@endsection
