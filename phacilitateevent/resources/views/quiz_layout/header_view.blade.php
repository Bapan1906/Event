<meta name="csrf-token" content="{{ csrf_token() }}">

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Purpleevent : Quiz App </title>

    <!-- ad-3 -->
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script> -->
    <!-- Add counterup if needed -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script> -->
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/media.css') }}">

    
</head>

<body>
    <nav class="navbar navbar-expand-md">
        <div class="container">
            <div class="landing-logo">
                <a href="{{ route('quiz.landing') }}">
                    <img src="{{ asset('assets/images/landing_logo.png') }}" class="logo-img" alt="Logo">
                </a>
            </div>

           <!-- Desktop Menu -->
        <div class="nav-menu ">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="{{ route('quiz.landing') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

                  @if(session()->has('customer_id'))
                        <!-- Logged In: Show Logout -->
                        <li class="nav-item">
                            <form method="POST" action="{{ route('customer.logout') }}">
                                @csrf
                                <button type="submit" class="btn-link nav-link btn1-menu" >
                                    Log Out
                                </button>
                            </form>
                        </li>
                    @else
                        <!-- Not Logged In: Show Sign Up and Log In -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('customer.login') }}">Sign Up</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('customer.login') }}">Log In</a>
                        </li>
                    @endif
            </ul>
        </div>

        <button class="navbar-toggler menu-toggle" type="button">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Mobile Menu -->
        <div class="mobile-menu">
            <div class="mobile-menu-header d-flex justify-content-between">
                <div class="mobile-logo">
                    <img src="{{ asset('assets/images/landing_logo.png') }}" alt="" width="180px">
                </div>
                <button type="button" class="menu-close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <ul>
                <li class="nav-item"><a class="nav-link" href="{{ url('/landing') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>


                    @if(session()->has('customer_id'))
                        <!-- Mobile Menu: Logged In -->
                        <li class="nav-item">
                            <form method="POST" action="{{ route('customer.logout') }}">
                                @csrf
                                <button type="submit" class=" nav-link btn1-menu">
                                    Log Out
                                </button>
                            </form>
                        </li>
                    @else
                        <!-- Mobile Menu: Not Logged In -->
                        <li class="nav-item">
                            
                                <a class=" nav-link btn1-menu" href="{{ route('customer.login') }}">Sign Up</a>
                            
                        </li>
                        <li class="nav-item">
                            
                                <a class=" nav-link btn1-menu" href="{{ route('customer.login') }}">Log In</a>
                            
                        </li>
                    @endif
                
                
                            
                     

            </ul>
        </div>
    </nav>
