<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="{{ asset('icon') }}/logo.png" rel='shortcut icon'>

    <!-- Styles -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/css/bootstrap.css">
    <script type="text/javascript" src="{{ asset('assets') }}/js/jquery-3.2.1.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets') }}/js/bootstrap.js"></script> 
    <script type="text/javascript" src="{{ asset('assets') }}/js/bootstrap.js"></script> 
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/login.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
     <!-- Fonts -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/style.css">
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('{{ asset('icon/bg.svg')}}'); background-size: cover; margin: 0;
        padding: 0; background-repeat: no-repeat;  height: 450px; background-position: center; width: 450;">

        @if (session('error'))
                    <div class="alert alert-danger">
                        <b>Opps!</b> {{ session('error') }}
                    </div>
                @endif
                
<section class="vh-100">
  <div class="container-fluid h-custom">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-md-9 col-lg-6 col-xl-5">
            <img src="{{ asset('icon') }}/icon_login.png" class="img-fluid" alt="Sample image">
      </div>

      <!-- Welcome -->
      <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
       <form action="{{ route('login.action') }}" method="POST">
          @csrf

          <div class="d-flex flex-column align-items-center justify-content-center justify-content-lg-start">
             <img src="{{ asset('icon') }}/logo.png" width="100" height="100" class="img-fluid" alt="Sample image">
             <img src="{{ asset('icon') }}/welcome.svg" width="280" height="auto" class="img-fluid" alt="Sample image">
          </div>

          <div class="divider d-flex align-items-center my-3">
          </div>

          <!-- Username input -->
         <div class="form-outline mb-2 position-relative">
    <label class="form-label" for="form3Example3">Username</label>
    <div class="d-flex align-items-center">
        <span class="input-icon position-absolute top-50 end-0 me-2 translate-middle-y-50" style="top: 50%; margin-top: 2px;">
            <img src="{{ asset('icon') }}/user.svg" width="25" height="25">
        </span>
        <input type="text" name="username" id="form3Example3" class="form-control form-control-login fs-6" placeholder="Masukkan Username" required/>
    </div>
</div>

          <!-- Email input -->
         <div class="form-outline mb-2 position-relative">
    <label class="form-label" for="form3Example3">Email address</label>
    <div class="d-flex align-items-center">
        <span class="input-icon position-absolute top-50 end-0 me-2 translate-middle-y-50" style="top: 50%; margin-top: 2px;">
            <img src="{{ asset('icon') }}/email.svg" width="23" height="23" style="margin-right: 3px;">
        </span>
        <input type="email" name="email" id="form3Example3" class="form-control form-control-login fs-6" placeholder="Masukkan Email" required/>
    </div>
</div>

          <!-- Password input -->
         <div class="form-outline mb-2 position-relative">
    <label class="form-label" for="form3Example3">Password</label>
    <div class="d-flex align-items-center">
        <span class="input-icon position-absolute top-50 end-0 me-2 translate-middle-y-50" style="top: 50%; margin-top: 2px;">
            <img src="{{ asset('icon') }}/lock.svg" width="23" height="23" style="margin-right: 3px;">
        </span>
        <input type="password" name="password" id="form3Example3" class="form-control form-control-login fs-6" placeholder="Masukkan Password" required />
    </div>
</div>


          <div class="d-flex justify-content-between align-items-center">
            <!-- Checkbox -->
            <div class="form-check mb-0">
              <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3" />
              <label class="form-check-label" for="form2Example3">
                Remember me
              </label>
            </div>
          </div>

          <div class="mt-2 pt-2">
            <button type="submit" class="btn btn-primary btn-lg"
              style="padding-left: 2.5rem; padding-right: 2.5rem;">Login</button>
          </div>

        </form>
      </div>
    </div>
  </div>
</section>
</body>
</html>