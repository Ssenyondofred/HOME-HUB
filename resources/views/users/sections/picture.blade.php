<div id="jQueryFileUpload" class=" m-3">
    <h4>Upload Profile Picture</h4>
  <br>
    <form id="uploadUserImageForm"  name="uploadUserImageForm" method="POST" enctype="multipart/form-data">
        <div class="cards">
            <div class="card-body pb-2">
                <div class="fileupload-buttonbar mb-2">
                    <div class="d-block d-lg-flex align-items-center">
                        <span class="btn btn-primary fileinput-button me-2 mb-1">
                            <i class="fa fa-fw fa-plus"></i>
                               <span>Upload Picture</span>
                                               <input type="file" name="files" id="userImageInput" accept="image/jpeg, image/png" onchange="readProfileImageForUser(this);">
                                                    </span>
                                                    <button type="button" class="btn btn-success me-2 mb-1 start" onClick="uploadUserImage({{ $user_info->id }})">
                            <i class="fa fa-fw fa-upload"></i>
                            <span>Start upload</span>
                            </button>
                                                    <button type="reset" class="btn btn-danger me-2 mb-1 cancel" onclick="resetUserImageForm();">
                            <i class="fa fa-fw fa-ban"></i>
                            <span>Cancel upload</span>
                            </button>
                                
                    </div>
                </div>
                <div id="error-msg"></div>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-card mb-0 fs-13px">
                    <thead>
                        <tr class="fs-12px">
                            <th class="pt-2 pb-2 w-25">PREVIEW</th>
                            <th class="pt-2 pb-2 w-25">FILENAME</th>
                            <th class="pt-2 pb-2 w-25">FILE TYPE</th>
                            <th class="pt-2 pb-2 w-25">SIZE</th>
                        </tr>
                    </thead>
                    <tbody class="files">
                        <tr id="noImageUploaded" >
                            <td class="text-center p-3"  colspan="4">
                                 <div class="text-inverse text-opacity-30 mb-2"><i class="fa fa-file-archive fa-3x"></i></div>
                                 <span>  No file uploaded</span>
                            </td>
                        </tr>
                        <tr style="display:none;" id="selectedUserImageDive">
                            <td class="p-3">
                                <img id="selectedUserImage"  src="app/icons/repo.png" alt="Selected Image" style="max-width: 100px; max-height: 100px; border-radius:5px; ">
                            </td>
                            <td id="userImageFileName" style="font-weight:bold; vertical-align: middle;"></td>

                            <td id="userImageFileSize"  style="font-weight:bold; vertical-align: middle;"></td>
                            <td id="userImageStatus" style="font-weight:bold; vertical-align: middle;"></td>
                        </tr>
                    </tbody>
                </table>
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


