<!DOCTYPE html>

<html lang="en">

<head>


@php
    $siteSettings = DB::table('site_settings')->where('id', 1)->first();
@endphp


  <meta charset="utf-8">

  <meta content="width=device-width, initial-scale=1.0" name="viewport">



  <title>Login - {{$siteSettings->sitename}}</title>

  <meta content="" name="description">

  <meta content="" name="keywords">



  <!-- Favicons -->

  <link href="{{asset('assets2/img/favicon.png')}}" rel="icon">

  <link href="{{asset('assets2/img/apple-touch-icon.png')}}" rel="apple-touch-icon">



  <!-- Google Fonts -->

  <link href="https://fonts.gstatic.com" rel="preconnect">

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">



  <!-- Vendor CSS Files -->

  <link href="{{asset('assets2/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

  <link href="{{asset('assets2/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">

  <link href="{{asset('assets2/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">

  <link href="{{asset('assets2/vendor/quill/quill.snow.css')}}" rel="stylesheet">

  <link href="{{asset('assets2/vendor/quill/quill.bubble.css')}}" rel="stylesheet">

  <link href="{{asset('assets2/vendor/remixicon/remixicon.css')}}" rel="stylesheet">

  <link href="{{asset('assets2/vendor/simple-datatables/style.css')}}" rel="stylesheet">



  <!-- Template Main CSS File -->

  <link href="{{asset('assets2/css/style.css')}}" rel="stylesheet">



  <!-- =======================================================

  * Template Name: NiceAdmin

  * Updated: May 30 2023 with Bootstrap v5.3.0

  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/

  * Author: BootstrapMade.com

  * License: https://bootstrapmade.com/license/

  ======================================================== -->

</head>



<body>



  <!-- <main class="loginpage">

    <div class="container">



      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">

        <div class="container">

          <div class="row justify-content-center">

            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">



              <div class="d-flex justify-content-center py-4">

                

              </div>



              <div class="card mb-3">



                <div class="card-body">



                  <div class="pt-4 pb-2">
                    <a href="index.html" class="logo d-flex align-items-center w-auto">

                            SRL

                            </a>
                    <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>

                    <p class="text-center small">Enter your username & password to login</p>

                  </div>



                  <form class="row g-3 needs-validation" method="POST" action="{{route('admin.login.post')}}">

                  {{ csrf_field() }}

                    <div class="col-12">

                      <label for="yourUsername" class="form-label">Username</label>

                      <div class="input-group has-validation">

                        <span class="input-group-text" id="inputGroupPrepend">@</span>

                        <input type="text" name="email" class="form-control m-0" id="yourUsername" required>

                        <div class="invalid-feedback">Please enter your username.</div>

                      </div>

                    </div>



                    <div class="col-12">

                      <label for="yourPassword" class="form-label">Password</label>

                      <input type="password" name="password" class="form-control" id="yourPassword" required>

                      <div class="invalid-feedback">Please enter your password!</div>

                    </div>



                    <div class="col-12">

                      <div class="form-check">

                        <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">

                        <label class="form-check-label" for="rememberMe">Remember me</label>

                      </div>

                    </div>

                    <div class="col-12">

                      <button class="btn btn-primary w-100" type="submit">Login</button>

                    </div>

                  </form>
                  <a style="color: blue;"class="nav-link" href="{{ route('forgot-password') }}">{{ __('Forgot Password?') }}</a>



                </div>

              </div>





            </div>

          </div>

        </div>



      </section>



    </div>

  </main> -->
  
  <!-- End #main -->

  <main class="loginpage-bg">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
      <div class="row border p-3 bg-white shadow box-area w-100">
        <div class="col-md-6 d-none d-md-block left-box">
          <img
            class="w-100"
            src="{{asset('assets2/img/left-box-img.png')}}"
            alt=""
          />
        </div>

        <div class="col-md-6 right-box">
          <div class="row align-items-center">
            <div class="header-text mb-4">
              <a
                href="index.html"
                class="logo d-flex align-items-center w-auto"
              >
                <img src="{{asset('assets2/img/logo.png')}}" style="max-width:80px" alt="">
              </a>
              <h2>Login to Your Account</h2>
              <p>Enter your username &amp; password to login</p>
            </div>
            

            <form class="needs-validation" method="POST" action="{{route('admin.login.post')}}">

            {{ csrf_field() }}

              <div class="input-group mb-3 has-validation">
               <input type="email" class="form-control form-control-lg bg-light fs-6" placeholder="Username" name="email" id="yourUsername" required />

               <div class="invalid-feedback">Please enter your username.</div>

              </div>

              <div class="input-group mb-1">

                <input
                  type="password" 
                  name="password"
                  class="form-control   form-control-lg bg-light fs-6"
                  placeholder="Password"
                  id="yourPassword" required
                />

                <div class="invalid-feedback">Please enter your password!</div>

              </div>

              <div class="input-group mb-5 d-flex justify-content-between">
                
              <div class="form-check">

                <input
                  class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe"
                />

                <label for="rememberMe" class="form-check-label text-secondary"
                  ><small>Remember Me</small></label
                >

              </div>

              <div class="forgot">

                <small><a href="{{ route('forgot-password') }}">{{ __('Forgot Password?') }}</a></small>

              </div>

              </div>


              <div class="input-group mb-3">

                <button class="btn btn-lg btn-primary w-100 fs-6 type="submit"">Login</button>

              </div>

            </form>

          </div>

        </div>

      </div>

    </div>

  </main>



  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>



  <!-- Vendor JS Files -->

  <script src="{{asset('assets2/vendor/apexcharts/apexcharts.min.js')}}"></script>

  <script src="{{asset('assets2/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

  <script src="{{asset('assets2/vendor/chart.js/chart.umd.js')}}"></script>

  <script src="{{asset('assets2/vendor/echarts/echarts.min.js')}}"></script>

  <script src="{{asset('assets2/vendor/quill/quill.min.js')}}"></script>

  <script src="{{asset('assets2/vendor/simple-datatables/simple-datatables.js')}}"></script>

  <script src="{{asset('assets2/vendor/tinymce/tinymce.min.js')}}"></script>

  <script src="{{asset('assets2/vendor/php-email-form/validate.js')}}"></script>



  <!-- Template Main JS File -->

  <script src="{{asset('assets2/js/main.js')}}"></script>



</body>



</html>