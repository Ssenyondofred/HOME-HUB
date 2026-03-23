<div class="cards m-3">
<div class="card-bodys">
    <form id="updateUserForm">
        <!-- <input type="hidden" name="_token" id="csrf" value="{{Session::token()}}"> -->
        <div class="row">

        <div class="col-xl-3 text-center">
        <div class="m-3">
<div class="profile-img mt-0">
                                    @php
    $imagePath = 'storage/users/' . $user_info->display_image;
    $defaultImage = 'storage/users/default.png';
    $imageUrl = asset($imagePath);
    $defaultImageUrl = asset($defaultImage);
@endphp
<img src="{{ file_exists(public_path($imagePath)) ? $imageUrl : $defaultImageUrl }}" alt="User Image" style="border-radius: 50%; border: 1px black solid; height:100px; width:100px;">

                                    </div>
</div>
        </div>

            <div class="col-xl-3">
                <div class="mb-3">
                    <label class="form-label">Title Name <span class="text-danger">*</span></label>

                    <select class="selectpicker form-control select3" name="user_title"  style="width:100%;">
                        <option value="" selected disabled> Pick From List </option>
                    @foreach ($titles as $title)
                    <option value="{{ $title->id }}" {{ $title->id == $user_info->title_id ? 'selected' : '' }}>{{ ucwords($title->name) }}</option>
                                                            @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-primary" name="first_name" placeholder="" value="{{ $user_info->first_name }}">
                </div>
            </div>

            <div class="col-xl-3">
                <div class="mb-3">
                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-primary" name="last_name" placeholder="" value="{{ $user_info->last_name }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-primary" name="phone_number" placeholder="" value="{{ $user_info->phone }}">
                </div>

            </div>

            <div class="col-xl-3">
            <div class="mb-3">
                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-primary" name="gender" placeholder="" value="{{ $user_info->gender }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="date" class="form-control datepickercomponent2 text-primary" value="{{ $user_info->date_of_birth }}" id="datepicker-components" placeholder="dd/mm/yyyy" name="date_of_birth">
                        <label class="input-group-text" for="datepicker-components"><i class="fa fa-calendar"></i></label>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
            <div class="mb-3">
                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control text-primary" name="email" placeholder="" value="{{ $user_info->email }}">
                </div>

                
            </div>

            <div class="col-xl-6">
                <div class="mb-3">
                    <label class="form-label">User Profile/Role <span class="text-danger">*</span></label>
                    <select class="selectpicker form-control select3" name="user_role" style="width:100%;">
                        <option value="" selected disabled> Pick From List </option>
                                        @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ $role->id == $user_info->roles->first()->id ? 'selected' : '' }}>
                            {{ ucwords($role->name) }}
                        </option>
                        @endforeach

                        </select>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="mb-3">
                    <label class="form-label">Address Line <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-primary" name="address_line" placeholder="" value="{{ $user_info->address_line }}">
                </div>
            </div>

            <div class="col-xl-6">
                <div class="mb-3">
                    <label class="form-label">Tag Line <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-primary" name="tag_line" placeholder="" value="{{ $user_info->tag_line }}">
                </div>
            </div>


            <div class="col-xl-12">
                <div class="mb-3">
                <button type="button" class="btn btn-primary col-6 float-end"  onclick="return update_selected_user({{ $user_info->id }});"> Update & Publish</button>
                </div>
            </div>


        </div>
    </form>
</div>

 </div>

