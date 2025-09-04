<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Purpleevent : User Login</title>

    {{-- Favicon and Icons --}}
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('assets/images/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('assets/images/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/images/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/images/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/images/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('assets/images/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('assets/images/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('assets/images/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/images/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    <link rel="manifest" href="{{ asset('assets/images/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('assets/images/ms-icon-144x144.png') }}">
    <meta name="theme-color" content="#ffffff">

    {{-- CSS Files --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
</head>

<body>
    <div class="d-flex align-items-center registration-box">
        <div class="registration_event">

            <div class="d-lg-flex">
                <div class="event-details">
                    <div class="thumb">
                        <img src="{{ asset('assets/images/event-thumb.jpg') }}" alt="" class="w-100">
                    </div>
                    <h2 class="event_title">Event Title</h2>
                    <p class="event_descriptions">Curabitur et condimentum dui. Integer suscipit posuere eros nec pellentesque. Integer tincidunt sed augue tristique posuere.</p>
                    <h6 class="event_venue"><i class="fa-solid fa-signs-post"></i> Lorem Ipsum is therefore always free from repetition</h6>
                    <h6 class="event_date"><i class="fa-solid fa-calendar-days"></i> 29th May 2025</h6>
                </div>
                
                <div class="event_form">
                    <div class="logos m-auto mb-4">
                        <a href="{{ url('landing') }}"><img src="{{ asset('assets/images/landing_logo.png') }}" alt="Logo" class="w-100"></a>
                    </div>

                    <h3 class="text-center mb-4">User Login</h3>
                    <form action="{{ route('customer.login.process') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="email">Email Address <span style="color:#FF0000;">*</span></label>
                            <input type="email" class="form-control" name="email" id="email" required />
                        </div>

                        <div class="form-group mb-3">
                            <label for="password">Password <span style="color:#FF0000;">*</span></label>
                            <input type="password" class="form-control" name="password" id="password" required />
                        </div>

                        {{-- 
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>   
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember"> Remember Me</label>
                            </div>
                            <div>
                                <a href="{{ url('forgot-password') }}" class="text-primary">Forgot Password?</a>
                            </div>
                        </div> 
                        --}}

                        <div class="d-flex justify-content-center mt-4">
                            <button type="submit" class="btn btn-primary" style="border: 0px; padding: 10px; width: 120px;">Login</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small>Don't have an account? <a href="{{ url('registration_event') }}" class="text-primary">Register</a></small>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- JS Files --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
</body>

</html>
