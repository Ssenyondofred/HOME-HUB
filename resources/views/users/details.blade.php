
<div class="modal-dialog modal-dialog-centered  modal-dialog-scrollable modal-lg ">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title fs-16px">{{ $user_info->first_name.' '.$user_info->last_name }}</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="showUserData">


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
            @canany(['edit-users','update-users'])
            <div class="modal-footer">
                <a href="#" data-bs-dismiss="modal" class="btn btn-outline-default w-100px">Cancel</a>
                <button type="button" class="btn btn-outline-theme" onclick="return update_selected_role({{ $user_info->id }});"> Save & Publish</button>
            </div>
            @endcanany
        </div>
    </div>

  
