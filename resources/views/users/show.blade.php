@extends('layouts.base') @section('page','New User Account') @section('content')
@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
<div class="row">
    <h1 class="page-header">
    {{ $user_info->first_name}} - Profile
    </h1>
    <div class="col-xl-12 col-lg-12">
        <div class="card mb-3">

            <div class="card-body">
            <form id="updateUserForm">
                <!-- <input type="hidden" name="_token" id="csrf" value="{{Session::token()}}"> -->
                    <div class="row">

                      <div class="col-xl-6">
                           <div class="mb-3">
                                <label class="form-label">Title Name <span class="text-danger">*</span></label>
                               
                                <select class="selectpicker form-control select2" name="user_title">
                                    <option value="" selected> Pick From List </option>
                                @foreach ($titles as $title)
                                <option value="{{ $title->id }}" {{ $title->id == $user_info->title_id ? 'selected' : '' }}>{{ ucwords($title->name) }}</option>
                                                                        @endforeach
                                </select>
                                
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-primary"  name="first_name" placeholder="" value="{{ $user_info->first_name }}">
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-primary"  name="last_name" placeholder="" value="{{ $user_info->last_name }}">
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-primary"  name="phone_number" placeholder="" value="{{ $user_info->phone }}">
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control text-primary"  name="email" placeholder="" value="{{ $user_info->email }}">
                            </div>
                        </div>


                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <div class="input-group">
                                <input type="text" class="form-control datepicker-component text-primary" value="{{ $user_info->date_of_birth }}" id="datepicker-components" placeholder="dd/mm/yyyy" name="date_of_birth">
                                <label class="input-group-text" for="datepicker-components"><i class="fa fa-calendar"></i></label>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-primary"  name="gender" placeholder="" value="{{ $user_info->gender }}">
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">User Profile/Role <span class="text-danger">*</span></label>
                                <select class="selectpicker form-control select2" name="user_role">
                                <option value="" selected> Pick From List </option>
                    @foreach ($roles as $role)
    <option value="{{ $role->id }}" {{ $role->id == $user_info->roles->first()->id ? 'selected' : '' }}>
        {{ ucwords($role->name) }}
    </option>
@endforeach

                                </select>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            <div class="card-arrow">
                <div class="card-arrow-top-left"></div>
                <div class="card-arrow-top-right"></div>
                <div class="card-arrow-bottom-left"></div>
                <div class="card-arrow-bottom-right"></div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Get the CSRF token value from the meta tag
    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    $('#btnCreateUserForm').click(function(e) {
        e.preventDefault(); // Prevent the default form submission

        // Show a confirmation dialog using SweetAlert
        Swal.fire({
            icon: 'warning',
            title: 'Confirmation',
            text: 'Are you sure you want to create this role?',
            showCancelButton: true,
            confirmButtonText: 'Yes, Save',
            confirmButtonColor: '#3085d6',
            cancelButtonText: 'Cancel',
        }).then(function(result) {
            if (result.isConfirmed) {

                // User confirmed, proceed with the form submission
                var formData = $('#createNewUserForm').serialize();
                // Append the CSRF token to the form data
                formData += '&_token=' + csrfToken;
                // Send an AJAX request to the server
                $.ajax({
                    url: "{{ route('users.store') }}",
                    method: 'POST',
                    data: formData,
                    beforeSend: function(){
                         $("#createNewUserForm :input").prop("disabled", true);
                         $('#btnCreateUserForm').html("Processing..");
                    },
                    success: function(response) {
                        $('#btnCreateUserForm').html('Confirm & Save');
                        $("#createNewUserForm :input").prop("disabled", false);
                     
                        if ( response.message.indexOf("User Created Successfully") != -1) {
                            showSweetAlert2('success', 'Created', response.message);
                            $('#createNewUserForm')[0].reset();
                           // $("#student_user_add_form")[0].reset();
                        }else{
                            showSweetAlert2('success', 'Created', response.message);
                        }

                    },
                    error: function(xhr, status, error) {
                        $('#btnCreateUserForm').html('Confirm & Save');
                        $("#createNewUserForm :input").prop("disabled", false);

                        var errorResponse = JSON.parse(xhr.responseText); // Parse the JSON error response
                        if (errorResponse.error === 'Phone Number Already Exists') {
                            // Handle the error when the role already exists
                            showSweetAlert2("error", "Phone Number Already Exists");
                        } else {
                            var errorMessage = '';
                            // Loop through the error messages and format them
                            for (var key in errorResponse.errors) {
                                errorMessage += errorResponse.errors[key][0] + '\n';
                            }
                            // Display the formatted error message using SweetAlert2
                            showSweetAlert2("error", "Error", errorMessage.trim());
                        }

                        console.log(xhr.responseText);


                    }
                });
            }
        });
    });
</script>




@endpush