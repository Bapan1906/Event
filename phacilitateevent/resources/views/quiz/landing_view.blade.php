@include('quiz_layout.header_view')

  <style>
    .preloader {
    position: fixed;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    z-index: 999;
    background-color:#fff; 
  }

    .preloader .th-btn {
      padding: 15px 20px;
      border-radius: 0;
      font-size: 16px;
    }


  .preloader-inner {
    text-align: center;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    line-height: 1;

    
  }

  .preloader-inner img{
    display: block;
      margin: 0 auto 30px auto;
  }

  .loader {
    display: inline-block;
    width: 25px;
    height: 25px;
    position: relative;
    border-radius: 40% 40% 40% 40% / 40% 40% 40% 40%;
    color: #ccc;
    animation: loaderfill 1s ease-in infinite alternate;
  }

  .loader::before,
    .loader::after {
      content: '';
      position: absolute;
      height: 100%;
      width: 100%;
      border-radius: 40% 40% 40% 40% / 40% 40% 40% 40%;
      left: 48px;
      top: 0;
      animation: loaderfill 0.9s ease-in infinite alternate;
      transform: rotate(45deg);
    }

    .loader::after {
      left: auto;
      right: 48px;
      animation-duration: 1.1s;
    }

  @keyframes loaderfill {
    0% {
      box-shadow: 0 0 0 2px inset
    }

    100% {
      box-shadow: 0 0 0 10px inset
    }
  }
  </style>

  <!-- banner -->

  <section id="banner">
    <div class="container banner-content ">
      <div class="content-text bg">
        <h2 >Development Conference Day
          <br>
          <span class="content-text-span">2025 </span>
        </h2>
        
      </div>
    </div>
  </section>

 

  <!-- About -->
  <section id="about">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 ">
          <div class="about">
            <img src="{{ asset('assets/images/about-1.jpg') }}" class="about-img" alt="">
          </div>
        </div>

        <div class="col-lg-6 ">
          <div class="about2">
            <div class="about-text">
              <h2>An event for</h2>
              <h1>Designers, Web
                <br>
                developers & Design
              </h1>

              <p class="">We’re inviting the top creatives in the tech industry from all over the world to come learn,
                grow, scrape their knees, try new things, to be vulnerable, and to have epic adventures

                Grow, scrape their knees, try new things, to be vulnerable, and to have epic adventures together, this
                time both</p>

            </div>
            <!-- <div class="row business">
              <div class="col-md-4 business-trust ">
                <h1 class="trust-h1">20</h1>
                <h2 class="trust-h2">Speakers</h2>
              </div>
              <div class="col-md-4  business-trust ">
                  <h1 class="trust-h1">1954</h1>
                <h2 class="trust-h2"> Attendence</h2>
              
              </div>
              <div class="col-md-4  business-trust">
                  <h1 class="trust-h1">7</h1>
                <h2 class="trust-h2">Workshops</h2>
              
              </div>
            </div> -->

            </div>
          </div>

        </div>
      </div>
  </section>


  <!-- gallery -->
  <section id="gallery">
    <div class="container gallery-back">
      <div class="gallery">
        <h2>Photo Gallery</h2>
        <h1>
          Have A Look On</h1>
      </div>

      <div class="full-img" id="fullimgbox">
        <img src="{{ asset('assets/images/gallery-1.jpg') }}" id="fullimg" alt="">
        <span onclick="closefullimg()">x</span>
      </div>


      <div class="img-gallery">
        <div class="overly">
          <img src="{{ asset('assets/images/gallery-1.jpg') }}" onclick="openfullimg(this.src)" alt="">
          <div class="gallery-content cursor-pointer"
            onclick="openfullimg(this.closest('.overly').querySelector('img').src)">
            <span>+</span>
            <p>Development Conferance 2022</p>
          </div>
        </div>


        <div class="overly">
          <img src="{{ asset('assets/images/gallery-2.jpg') }}" onclick="openfullimg(this.src)" alt="">

          <div class="gallery-content " id="galleryContent"
            onclick="openfullimg(this.closest('.overly').querySelector('img').src)">
            <span>+</span>
            <p>Development Conferance 2022</p>
          </div>
        </div>

        <div class="overly">
          <img src="{{ asset('assets/images/gallery-3.jpg') }}" onclick="openfullimg(this.src)" alt="">

          <div class="gallery-content" id="galleryContent"
            onclick="openfullimg(this.closest('.overly').querySelector('img').src)">
            <span>+</span>
            <p>Development Conferance 2022</p>
          </div>
        </div>

        <div class="overly">
          <img src="{{ asset('assets/images/gallery-4.jpg') }}" onclick="openfullimg(this.src)" alt="">

          <div class="gallery-content " id="galleryContent"
            onclick="openfullimg(this.closest('.overly').querySelector('img').src)">
            <span>+</span>
            <p>Development Conferance 2022</p>
          </div>
        </div>

        <div class="overly">
          <img src="{{ asset('assets/images/gallery-5.jpg') }}" onclick="openfullimg(this.src)" alt="">

          <div class="gallery-content " id="galleryContent"
            onclick="openfullimg(this.closest('.overly').querySelector('img').src)">
            <span>+</span>
            <p>Development Conferance 2022</p>
          </div>
        </div>

        <div class="overly">
          <img src="{{ asset('assets/images/gallery-6.jpg') }}" onclick="openfullimg(this.src)" alt="">

          <div class="gallery-content " id="galleryContent"
            onclick="openfullimg(this.closest('.overly').querySelector('img').src)">
            <span>+</span>
            <p>Development Conferance 2022</p>
          </div>
        </div>

      </div>
    </div>
  </section>



  <!-- Contact us -->
  <section id="contact">
    <div class="container align-items-center contact_us">

      <div class="cont">
        <h2>Contact Us</h2>
        <h1>Send Us A Message</h1>
      </div>
      <form action="" class="contact-form">
        <div class="row">

          <div class="col-md-6 ">
            <input type="text" placeholder="Full Name" class="contact">
          </div>

          <div class="col-md-6">
            <input type="text" placeholder="Your E-mail" class="contact">
          </div>

          <div class="col-md-6">
            <input type="text" placeholder="Your Number" class="contact">
          </div>

          <div class="col-md-6">
            <input type="text" placeholder="Subject" class="contact">
          </div>

          <div class="col-md-12 ">
            <textarea name="" placeholder="Write a massage" class="contact" id=""></textarea>
          </div>
        </div>        

        <div class="contact-btn  ">
          <button type="submit" value="submit" class="btns ">Submit</button>
        </div>
        
      </form>
    </div>
  </section>



   <!-- <section id="signin">
    <div class="container signup" >
      <din class="row">

        <div class="col-4 signup-btn">
           <button  type="submit" value="submit" class=" btn1">
            <a href="registration_event.html">Sing Up</a></button>
        </div>

          <div class="col-4 signup-btn">
           <button type="submit" value="submit" class=" btn1">
            <a href="{{ route('customer.login') }}">Log In</a></button>
        </div>

          <div class="col-4 signup-btn">
           <button type="submit" value="submit" class=" btn1"><a href="#">Support</a></button>
        </div>

      </din>
    </div>
  </section> -->

  <!-- Footer section -->
  @include('quiz_layout.footer_view')
  
  <script>

    jQuery(document).ready(function ($) {

      console.log($)


      $('.fa-bars').click(function () {
        $(this).hide();
        $('.fa-xmark').show();

      });

      // $('.fa-xmark').click(function () {
      //   $(this).hide();
      //   $('.fa-bars').show();

      // });
      $(".humburger").click(function () {
        $(".nav-menu").slideToggle()
      });



      $('.trust-h1').counterUp({
        delay: 10,
        time: 1000
      });

    });
  </script>

  <script>
         /*-- Preloader --*/

        $(window).on("load", function () {
            $(".preloader").fadeOut();
        });

        if ($(".preloader").length > 0) {
            $(".preloaderCls").each(function () {
                $(this).on("click", function (e) {
                    e.preventDefault();
                    $(".preloader").css("display", "none");
                });
            });
        }
  </script>

