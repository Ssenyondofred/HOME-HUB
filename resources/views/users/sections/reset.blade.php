<div id="jQueryFileUpload" class=" m-3">
    <h4>Password Reset System</h4>
    <br>
    <form id="sendPasswordResetLinkForm"  name="sendPasswordResetLinkForm" method="POST" enctype="multipart/form-data">
        <div class="cards">
            <div class="card-bodys pb-2">
                <div class="alert alert-infos text-center">
                    <span>{{ env('APP_NAME')}} Offers a resilient password reset mechanism for users. For Security issues, the  system cannot allow you provide a direct password for the user {{ strtoupper($user_info->first_name.' '.$user_info->last_name) }}. Therefore, when the reset password button is clicked, system shall send a password reset link with a life time of 60 seconds to <a href="#" class="ms-auto text-primary text-decoration-none text-opacity-50">{{ $user_info->email }}</a></span>
                   <hr>
                    <button class="btn btn-primary" value="{{ $user_info->email }}" onclick="return send_password_reset_link(this.value)" type="button">Send Password Reset Link</button>
                </div>
            </div>
            <div class="table-responsive text-nowrap">
               
            </div>
            <div class="card-arrow">
                <div class="card-arrow-top-left"></div>
                <div class="card-arrow-top-right"></div>
                <div class="card-arrow-bottom-left"></div>
                <div class="card-arrow-bottom-right"></div>
            </div>
        </div>
    </form>
</div>


