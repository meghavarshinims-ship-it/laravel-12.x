@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Register a Voter</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following errors:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Updated form action to use POST request to store route -->
    <form id="voter-form" action="{{ route('voters.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Date of Birth</label>
                <input type="date" name="dob" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control" required></textarea>
            </div>

            <div class="col-md-4 mb-3">
                <label>Taluk</label>
                <input type="text" name="taluk" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>District</label>
                <input type="text" name="district" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>State</label>
                <input type="text" name="state" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Register Voter</button>
    </form>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // AJAX form submission
    $('#voter-form').on('submit', function (e) {
        e.preventDefault(); // Prevent the default form submission

        $.ajax({
            url: '{{ route('voters.store') }}', // The route to send the data
            method: 'POST',
            data: $(this).serialize(), // Serialize the form data
            success: function (response) {
                // Handle the response (success)
                alert('Voter registered successfully');
                window.location.href = '{{ route('voters.index') }}'; // Redirect to the index page
            },
            error: function (xhr) {
                // Handle the error
                alert('Error: ' + xhr.responseJSON.message); // Display the error message
            }
        });
    });
</script>
@endsection
