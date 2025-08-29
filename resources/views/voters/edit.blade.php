@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Voter</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form id="edit-voter-form" action="{{ route('voters.update', $voter->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="row">
            @foreach (['first_name','last_name','dob','mobile','email','address','taluk','district','state'] as $field)
                <div class="col-md-6 mb-3">
                    <label>{{ ucfirst(str_replace('_', ' ', $field)) }}</label>
                    @if ($field == 'address')
                        <textarea name="{{ $field }}" class="form-control" required>{{ old($field, $voter->$field) }}</textarea>
                    @elseif ($field == 'dob')
                        <input type="date" name="dob" class="form-control" value="{{ $voter->dob }}" required>
                    @else
                        <input type="{{ $field == 'email' ? 'email' : 'text' }}" name="{{ $field }}" class="form-control" value="{{ old($field, $voter->$field) }}" required>
                    @endif
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-success">Update Voter</button>
    </form>

    <!-- Success or error message will appear here -->
    <div id="response-message" style="display:none;"></div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Handle form submission via AJAX
        $('#edit-voter-form').on('submit', function(e) {
            e.preventDefault();  // Prevent the form from submitting the normal way

            $.ajax({
                url: $(this).attr('action'), // The URL of the form
                method: 'POST',
                data: $(this).serialize(), // Serialize the form data
                success: function(response) {
                    // Show success message
                    $('#response-message').html('<div class="alert alert-success">Voter updated successfully!</div>').show();

                    // Optionally, redirect or clear the form (if needed)
                    // window.location.href = '{{ route('voters.index') }}'; // Redirect to index
                },
                error: function(xhr) {
                    // Show error message
                    var errors = xhr.responseJSON.errors;
                    var errorMessage = '<div class="alert alert-danger"><ul>';
                    for (var field in errors) {
                        errors[field].forEach(function(error) {
                            errorMessage += '<li>' + error + '</li>';
                        });
                    }
                    errorMessage += '</ul></div>';
                    $('#response-message').html(errorMessage).show();
                }
            });
        });
    });
</script>
@endsection
