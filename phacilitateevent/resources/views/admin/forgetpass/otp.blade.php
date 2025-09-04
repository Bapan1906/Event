



<head>

  <meta charset="utf-8">

  <meta content="width=device-width, initial-scale=1.0" name="viewport">



  <title>Pages / Login - SRL</title>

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
                    <h5 class="card-title text-center pb-0 fs-4">Enter OTP</h5>

                    <p class="text-center small">An OTP is sent to {{ session('email') }} </p>

                  </div>



                  @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                   
                    <p>OTP: {{ session('otp') }}</p>

                    <form method="POST" action="{{ route('forgot-password.verify.otp') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="otp" class="col-md-4 col-form-label text-md-right">{{ __('OTP') }}</label>

                            <div class="col-md-6">
                                <input id="otp" type="text" class="form-control @error('otp') is-invalid @enderror" name="otp" required autofocus>

                                @error('otp')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Submit OTP') }}
                                </button>
                            </div>
                        </div>
                    </form>



                </div>

              </div>





            </div>

          </div>

        </div>



      </section>



    </div>

  </main>  -->
  
  <!-- End #main -->

  <!-- new version update -->
  <main class="loginpage-bg">
    <div
      class="
        container
        d-flex
        justify-content-center
        align-items-center
        min-vh-100
      "
    >

      <div class="row border p-3 bg-white shadow box-area">

        <div class="col-md-6 d-none d-md-block left-box">

          <img
            class="w-100"
            src="{{asset('assets2/img/send-otp.JPG')}}"
            alt=""
          />

        </div>

        <div class="col-md-6 right-box">

          <div class="row align-items-center">

            <div class="header-text mb-2">

              <a
                href="index.html"
                class="logo d-flex align-items-center w-auto"
              >
              <img src="{{asset('assets2/img/logo.png')}}" style="max-width:80px" alt="">
              </a>

              <h2 class="fs-4">Enter OTP</h2>

              <p class="small">An OTP is sent to {{ session('email') }} </p>

              @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
              @endif
                   
              <p>OTP: {{ session('otp') }}</p>

            </div>

            <form method="POST" action="{{ route('forgot-password.verify.otp') }}">
              @csrf

              <div class="form-group row">
                <label for="otp" class="col-md-2 col-form-label text-md-right">{{ __('OTP') }}</label>

                <div class="col-md-8 mb-2">
                  <input
                    id="otp"
                    type="text"
                    class="form-control @error('otp') is-invalid @enderror"
                    name="otp"
                    required
                    autofocus
                  />

                  @error('otp')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                  @enderror

                </div>
              </div>

              <div class="form-group row mb-0">
                <div class="col-md-6 offset-md-2">
                  <button type="submit" class="btn btn-primary">
                   {{ __('Submit OTP') }}
                  </button>
                </div>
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

