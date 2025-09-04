@extends('layouts.layout')
@section('content')

    <div>
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
    </div>

    <section class="banner__prt">
        <div class="embed-responsive embed-responsive-16by9">
            <video playsinline="" autoplay="" loop="" muted="" id="video1" controls="false"
                poster="{{ asset('storage/uploads/banner/' . @$banner->banner_image) }}">
                <source src="{{ asset('storage/uploads/banner/' . @$banner->banner_image) }}" type="video/mp4" />
            </video>
        </div>

        <!-- <img src="{{ asset('storage/uploads/banner/' . @$banner->banner_image) }}" alt="banner" /> -->

        <div class="banner_cont">
            <h1>
                {!! @$banner->title !!}
            </h1>

           

        </div>
    </section>
   

    <section class="intro__top">
        <div class="position-relative">
            
            <div class="position-absolute position-none top0 w100 h100">
                <div class="container h100">
                    <article class="cont h100 ml-auto">
                        <h3>
                            Welcome to SRL
                        </h3>                   

                    </article>
                </div>
            </div>
        </div>
       


    </section>
    
    
   
@stop



