@extends('admin::layouts.master')
@section('content');
<style>
.ck-editor__editable {
    min-height: 300px;
}
</style>
<main>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:;"> Edit Profile </a></li>
                        <li class="breadcrumb-item active">Edit Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-11 col-11">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Edit detail</h3>
                        </div>
                        <form id="adminProfileForm" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="detail_sec">
                                    <div class="row">
                              
                              
                                        <div class="col-md-4 mb-3">
                                            <label for="name" class="form-label">Change Password:</label>
                                            <input type="password" class="form-control" name="password" id="password">
                                            <span class="text-danger error-password"></span>
                                        </div>
                                   
                                      
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                   <button type="button" id="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                          <div id="successMessage" class="alert alert-success d-none">Data added successfully!</div>
                    </div>
                </div>
         
            </div>
        </div>
    </section>
</div>
</main>
 
 
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#submit').on('click', function(e) {
            e.preventDefault();
          
            let formData = new FormData($('#adminProfileForm')[0]);
 
            $('.error-name').text('');
            $('.error-email').text('');
            $('.error-password').text('');
            $('.error-instagram').text('');
            $('.error-tiktok').text('');
            
            $('#successMessage').addClass('d-none');
 
            $.ajax({
                url: "{{ url('admin/admin-profile') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#successMessage').removeClass('d-none').text(response.message);
                        // $('#blogForm')[0].reset();
                        window.location.href = "{{  url('admin/admin-profile') }}";
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        if (errors.name) {
                            $('.error-name').text(errors.name[0]);
                        }
                        if (errors.email) {
                            $('.error-email').text(errors.email[0]);
                        }
                        if (errors.password) {
                            $('.error-password').text(errors.password[0]);
                        }
                        if (errors.instagram) {
                            $('.error-instagram').text(errors.instagram[0]);
                        }
                        if (errors.tiktok) {
                            $('.error-tiktok').text(errors.tiktok[0]);
                        }
                    }
                }
            });
        });
    });
</script>
@endsection