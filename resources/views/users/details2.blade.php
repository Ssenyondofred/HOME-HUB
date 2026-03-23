<div class="modal-dialog modal-dialog-centered  modal-dialog-scrollable modal-lg ">
    <div class="modal-content">
        <div class="modal-header py-2">
            <h5 class="modal-title fs-16px">{{ $user_info->first_name.' '.$user_info->last_name }}</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="showUserData">
            <div class="card mb-3">
                <div class="card-body p-0">

                    <div class="profile">

                        <div class="profile-container">
                            <!-- side bar -->
                          
                            <!-- end of side bard -->
                            <!-- BEGIN CONTAINER    -->
                            <div class="profile-content">
                                <ul class="profile-tab nav nav-tabs nav-tabs-v2">

                                    <li class="nav-item">
                                        <a href="#user-profile" class="nav-link active" data-bs-toggle="tab">
                                            <div class="nav-field">Profile</div>
                                        </a>
                                    </li>

                                    @canany(['edit-users','update-users'])
                                            <li class="nav-item">
                                                <a href="#user-picture" class="nav-link" data-bs-toggle="tab">
                                                    <div class="nav-field">Change Picture</div>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#user-password" class="nav-link" data-bs-toggle="tab">
                                                    <div class="nav-field">Password Reset</div>
                                                </a>
                                            </li>
                                    @endcanany

                                   
                                </ul>
                                <!-- start conintanier -->
                                <div class="profile-content-container">

                                    <div class="tab-content p-0">
                                        <!-- profle tab -->
                                        <div class="tab-pane fade show active" id="user-profile">
                                            @include('users/sections/profile')
                                        </div>
                                        @canany(['edit-users','update-users'])
                                            <div class="tab-pane fade" id="user-picture">
                                               @include('users/sections/picture')
                                            </div>
                                            <div class="tab-pane fade" id="user-password">
                                                @include('users/sections/reset')
                                            </div>
                                        @endcanany

                                    </div>

                                </div>
                                <!-- end container -->
                            </div>


                            <!--  end of container-->
                        </div>

                    </div>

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
</div>