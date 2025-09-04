<!DOCTYPE html>
<html lang="en-US">  
<head>
<meta charset="UTF-8">
<title>Instabeauty Aesthetics</title>
<meta name="keywords" content=""/>
<meta name="description" content=""/>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="images/favicon.png">

<script type="text/javascript" async="" src=" https://www.google-analytics.com/analytics.js "></script>
<script type="text/javascript" async="" src=" https://www.googletagmanager.com/gtag/js?id=G-07L30K2LCB&amp;l=dataLayer&amp;cx=c "></script>
<script type="text/javascript" async="" src=" https://www.googletagmanager.com/gtag/js?id=UA-107639238-1&amp;l=dataLayer&amp;cx=c "></script>
<script type="text/javascript" async="" src=" https://www.googletagmanager.com/gtag/js?id=G-5LEP838Z3Y&amp;l=dataLayer&amp;cx=c "></script>

@php
$currenturl = url()->full();

@endphp

<link rel="canonical" href="{{$currenturl}}"> 
<meta property="og:url" content="{{$currenturl}}"> 
<meta property="og:title" content="{{@$meta_home[0]->meta_title}}" />
<meta property="og:description" content="{{@$meta_home[0]->meta_description}}" />
<meta name="twitter:description" content="{{@$meta_home[0]->meta_description}}" />
<meta name="twitter:title" content="{{@$meta_home[0]->meta_title}}" />

<!-- WEBSITE VERIFICATION CODE -->
 <meta name="msvalidate.01" content="G-KNZT96RZ5N">
<meta name="google-site-verification" content="">

<script async="" src=" https://www.googletagmanager.com/gtag/js?id=UA-176609428-1 "></script>
<script>window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-107639238-1');</script>
<script>window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-107639238-1');</script>

<script async="" src=" https://www.googletagmanager.com/gtag/js?id=UA-176609428-1 "></script>
<script>window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-107639238-1');</script>



<!-- ALL META TAG -->
    <meta name="language" content="english">
    <meta name="author" content="Instabeauty Aesthetics 01223 750331,  https://instabeauty.co.uk/ ">
    <meta name="robots" content="noodp"/>
    <meta property="og:locale" content="en_GB" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Instabeauty Aesthetics 01223 750331" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@instabeautyuk" />
    <meta name="twitter:creator" content="@instabeautyuk" />
    <meta property="fb:app_id" content="347422539389348">
    <meta name="copyright" content="© 2021 instabeauty.co.uk">
    <meta name="twitter:image" content="{{asset('assets/images/Banner-image-android.jpg') }}">
    <meta property="og:image" content="{{asset('assets/images/Banner-image-android.jpg') }}">


<title>{{ucfirst( @$meta_home[0]->meta_title )}} </title>
<meta name="description" content='{{@$meta_home[0]->meta_description}}' />
<meta name="keywords" content='{{@$meta_home[0]->meta_keyword}}' />

    <!-- <meta charset="UTF-8">
    <meta content="IE=edge" http-equiv="X-UA-Compatible">
    <meta content="width=device-width, initial-scale=1" name="viewport"> -->
    <!-- <title>Instabeauty</title> -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('assets/images/favicon.png') }}">

    <!-- font css -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/font-awesome.min.css') }}">
    <!-- custom css -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css') }}">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
 <![endif]-->

    <!-- MAIN JS -->
    <script src="{{asset('assets/js/jquery.min.js') }}" type="text/javascript"></script>

</head>


<body>
    @include('includes.frontend.header')

    @yield('content')

    @include('includes.frontend.footer')

    <!-- JS Plugins -->

    <!-- custom js -->
    <script src="{{asset('assets/js/main.js') }}" type="text/javascript"></script>

    @stack('scripts')

</body>

</html>


