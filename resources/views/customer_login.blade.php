
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Protam Quoter</title>
    <link rel="icon" href="{{ asset('admin_assets/images/image.png')}}" type="image/png" sizes="16x16">
    <link rel="stylesheet" href="{{ asset('admin_assets/css/custom.css')}}" />
    <link rel="stylesheet" href="{{ asset('admin_assets/css/style.css')}}" />
    <link rel="stylesheet" href="{{ asset('admin_assets/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<style>
.login-box{width: 80%;}
.login-box .card .card-header {border: none !important;}
.card-header.text-center img { width: 100%;height: auto;object-fit:none;}
button.btn.btn-dark.btn-block{background: #3a4290;border: none;}
span.fas.fa-envelope { color: #3a4290;}span.fas.fa-lock {color: #3a4290;}
.adminouterdiv {padding: 20px 10px 20px 10px;background: ##99c4ef0a;;box-shadow: 0px 3px 0px 0px #454eab00;border-radius: 20px;}  
img.logoicon {
    width: 50%;
    height: auto;
    padding-bottom: 30px;
    margin-left: 140px;
}body.hold-transition.login-page {
    background: #fff;
}
.card-body {padding: 140px 30px 0px 30px;}.card {border-radius: 20px;}
h2.admin-heding {
    font-size: 35px;
    font-weight: 600;
    font-family: sans-serif;
    color: #3a4290;
    padding-bottom: 20px;
}
</style>
</head>
<body class="hold-transition login-page">
    <!--<h2 class="admin-heding">Customer Login</h2>-->
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="adminouterdiv">
                <div class="container-fluid">
                    <div class="row d-flex">
                        <div class="col-md-6">
                            <div class="card-header text-center p-0 h-100">
                                <img src="https://work.mobidudes.in/OM/Protam/public/admin_assets/images/adminsideimg.png" 
                                    class="img-fluid w-100 h-100 object-fit-cover"
                                    style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            
                            <div class="card-body">
                                <img class="logoicon" src="{{ asset('admin_assets/images/protamlogo.png')}}"/> 
                                @if ($errors->any())
                                <div id="error-alert" class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                                @if (session('error_message'))
                                <div id="error-alert" class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error_message') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                @endif
                                <form method="POST">
                                    @csrf
                                    <div class="input-group mb-3">
                                        <input type="text" name="username" class="form-control" placeholder="Enter Username">
                                        <div class="input-group-append">
                                            <div class="input-group-text"> <span class="fas fa-user"></span> </div>
                                        </div>
                                    </div>
                                    @error('username') 
                                    <div class="alert alert-danger"> {{ $message }}</div>
                                    @enderror
                                    <div class="input-group mb-3">
                                        <input type="password" name="password" class="form-control" placeholder="Enter Password">
                                        <div class="input-group-append">
                                            <div class="input-group-text"> <span class="fas fa-lock"></span> </div>
                                        </div>
                                    </div>
                                    @error('password')
                                    <div class="alert alert-danger"> {{ $message }}</div>
                                    @enderror
                                    <div class="form-group">
                                        <button type="submit" value="submit" class="btn btn-dark btn-block">Sign In</button> 
                                    </div>
                                    <h6 class="forgot_sec text-center">
                                        <!-- <a href="forgot.php"> Forgot Password? </a>  -->
                                    </h6>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <script src="assets/js/bootstrap.bundle.min.js"></script>
   <script>
    window.onload = function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        }
    };
</script> 
</body>
</html>
 