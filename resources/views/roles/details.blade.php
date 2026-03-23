
    <div class="modal-dialog modal-dialog-centered  modal-dialog-scrollable " style="max-width: 600px">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title fs-16px">{{ $role_info->name }}</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="showRoleData">
                <div class="card mb-3">
                    <div class="card-body">
                        <form id="updateRoleForm">
                            <!-- <input type="hidden" name="_token" id="csrf" value="{{Session::token()}}"> -->
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label">Role Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="roleName" value="{{ $role_info->name }}">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label">Permissions <span class="text-danger">*</span></label>

                                        <div class="form-group mb-4">
                                            <div class="row col-xl-12 m-1">
                                                @foreach ($permissions as $permission)
                                                <div class="form-check col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                    <input class="form-check-input" type="checkbox" value="{{ $permission->id }}" name="rolePermission[]" id="permissionOnRole{{ $permission->id }}" {{ in_array($permission->id, $role_info->permissions->pluck('id')->toArray())
                                                    ? 'checked' : '' }}>
                                                    <label class="form-check-label{{ in_array($permission->id, $role_info->permissions->pluck('id')->toArray()) ? ' text-primary' : '' }}" for="permissionOnRole{{ $permission->id }}">
            Can - {{ ucwords(str_replace('-', ' ', $permission->name)) }}
        </label>
                                                </div>
                                                @endforeach

                                            </div>
                                        </div>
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
            @canany(['edit-roles','update-roles'])
            <div class="modal-footer float-end">
                <a href="#" data-bs-dismiss="modal" class="btn btn-danger w-100px">Cancel</a>
                <button type="button" class="btn btn-success" onclick="return update_selected_role({{ $role_info->id }});"> Save & Publish</button>
            </div>
            @endcanany
        </div>
    </div>
