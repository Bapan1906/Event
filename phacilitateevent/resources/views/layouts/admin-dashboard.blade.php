@php


    $dashboardType = Session::get('dashboardType');
@endphp
    <!DOCTYPE html>
<html lang="en-US">
<head>
    @include('includes.header')
    @yield('style')
</head>
<body class="pace-done" onload="noBack();" onpageshow="if (event.persisted) noBack();" onunload="">
@if($dashboardType == 'app')
    @include('includes.sidebar')
@else
    @include('includes.sidebar')
@endif
<section class="dashboard-body dashboard-shrink">
    <div class="pace pace-inactive">
        <div class="pace-progress" data-progress-text="100%" data-progress="99" style="transform: translate3d(100%, 0px, 0px);">
            <div class="pace-progress-inner"></div>
        </div>
        <div class="pace-activity"></div>
    </div>
    <div class="header-toprow">
        <h1 class="page-title">
        <!-- <button class="formobbuttn" id="nav-toggle">
				<img src="{{ asset('images/toggle.png') }}"/>
			</button> -->
            <div class="formobbuttn">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span></span><span></span><span></span><span></span>
                </button>

            <!-- <img src="{{ asset('images/small-logo.jpg') }}"/> -->
            </div>
            <!-- <i class="fa icon-dashboard"></i> -->
            <div class="pagemainHeading">
                @isset($pageHeader)
                    {{ $pageHeader }}
                @endisset
            </div>
        </h1>
        <div class="header-right-component">
            <ul>
                <!-- for-web -->
                <!-- <li class="hdr-srch">
                    <form>
                        <i class="fa fa-search"></i>
                        <input type="search" name="" placeholder="Search here...">
                    </form>
                </li> -->
                <!-- for-mob -->
                <li class="hdr-srch-mob">
                    <!-- <form>
                        <a class="button3">
                            <i class="fa fa-search"></i>
                        </a>
                        <div class="inputsearch content2">
                            <input type="search" name="" placeholder="Search here...">
                        </div>
                    </form> -->
                </li>
                <li class="hdr-dashboard-switch">
                    <a href="#">
                        Switch Dashboard
                    </a>
                </li>
                <li class="hdr-notification">
                    <a href="javascript:void(0);" class="button1">
                        <i class="fa fa-bell-o"></i>
                        <span class="notifi-count"></span>
                    </a>
                    <div class="notificationbox content">
                        <ul id="about_txt_scroll" class="mCustomScrollbar">
                           
                        </ul>
                    </div>
                </li>
            <!-- <li class="hdr-settings fullscreenicon">
                <button onclick="openFullscreen();" class="closescreenbtn">
                        <img src="{{ asset('images/full-screenicon.png') }}"/>
                    </button>
                    <button onclick="closeFullscreen()" class="fullscreenbtn">
                        <img src="{{ asset('images/reduce-screenicon.png') }}"/>
                    </button>
                </li> -->
                <li class="hdr-settings"><a href="#"><i class="fa icon-settings"></i></a>
                </li>
                <li class="hdr-user-upload">
                    <span class="user-title">Hello, {{ "SRL" }}</span>
                    <span class="user-pic">
						<a id="profile-image" class="button2" href="javascript:void(0);">
							<img src="">
						</a>
					</span>

                    <div class="profile-setting content1">
                        <ul>
                      
                            <li>
                                <a href="javascript:void(0);" onclick="$('#myModalChangePassword').show();">
                                    <i class="fa fa-pencil"></i> Change Password
                                </a>
                            </li>
                            <li><a href="#"><i class="fa fa-sign-out"></i> Logout</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
@include('includes.message')
@include('includes.err-msg')
@yield('content')

<!-- ===================== Beautician approve or decline Modal Popup Start ===================== -->
    <div class="notification-modal-popup" id="myModalBeauticianApprove">
        <div class="noti-popup-box">
            <button class="noti-close-btn" onclick="$('#myModalBeauticianApprove').hide();">X</button>
            <div class="noti-pop-hdn">
                <h2>NEWLY JOINED MOBILE SERVICE PROVIDER</h2>
            </div>
            <div class="noti-pop-body">
                <figure><img src="{{ asset('images/no-user-image.png') }}" alt=""></figure>
                <article>
                    <h3 class="noti-title">Diana Penty <span>Mobile Service Provider</span></h3>
                    <ul class="noti-pop-contact-dtl">
                        <li><i class="fa fa-phone"></i> <span>0934 4590671</span></li>
                        <li><i class="fa fa-envelope-o"></i> <span><a href="mailto:diannapenty19@gmail.com">diannapenty19@gmail.com</a></span>
                        </li>
                        <li><i class="fa fa-map-marker"></i> <span>3 Brothers Place, CB1 8BN, Cambridge, UK</span></li>
                    </ul>
                    <div class="noti-pop-btn">
                        <ul>
                            <li>
                                <button class="cancel-btn" data-dismiss="modal">Decline</button>
                            </li>
                            <li>
                                <button class="submit-btn" type="submit">Approve Account</button>
                            </li>
                        </ul>
                    </div>
                </article>
            </div>
        </div>
    </div>
    <!-- ===================== Beautician approve or decline Modal Popup End ===================== -->

    <!-- ===================== Admin Profile Update Modal Popup Start ===================== -->
    <div class="notification-modal-popup" id="myModalProfileUpdate">
        <div class="noti-popup-box">
            <button class="noti-close-btn" onclick="$('#myModalProfileUpdate').hide();">X</button>
            <div class="noti-pop-hdn">
                <h2>Edit Profile</h2>
            </div>
            <div class="noti-pop-body create-category-form mCustomScrollbar" style="max-height: 400px;">
                <div id="edit-profile-div"></div>
            </div>
        </div>
    </div>
    <!-- ===================== Admin Profile Update Modal Popup End ===================== -->

    <!-- ===================== Admin Profile Update Modal Popup Start ===================== -->
    <div class="notification-modal-popup" id="myModalChangePassword">
        <div class="noti-popup-box">
            <button class="noti-close-btn" onclick="$('#myModalChangePassword').hide();">X</button>
            <div class="noti-pop-hdn">
                <h2>Change Password</h2>
            </div>
            <div class="noti-pop-body">
                <div class="create-form">
                    <form method="POST" action="#">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>New Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>Password Confirmation</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="category-submit">
                            <ul>
                                <li>
                                    <button type="button" class="cancel-btn" onclick="$('#myModalChangePassword').hide();">
                                        Cancel
                                    </button>
                                </li>
                                <li>
                                    <button type="submit" class="submit-btn">Submit</button>
                                </li>
                                </li>
                            </ul>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- ===================== Admin Profile Update Modal Popup End ===================== -->


    <footer class="btm-main-footer">
        <div class="footer-row">
            <div class="footer-contact-details">
                <ul>
                    <li><i class="fa fa-phone"></i>01223 750331</li>
                    <li><i class="fa fa-envelope"></i>info@instabeauty.co.uk</li>
                </ul>
            </div>
            <div class="copyright-txt">
                @include('includes.footer-text')
            </div>
        </div>
    </footer>
</section>
@include('includes.footer')
<div id="loader-overlay" class="loading hidden">
    <img src="{{ asset('images/loader-animations.gif') }}" alt="Loading...">
</div>
<script type="text/javascript">
    window.history.forward();

    function noBack() {
        window.history.forward();
    }

    $('form').submit(function (event) {
        event.preventDefault();
        let form = $(this);
        form.parsley().validate();
        if (form.parsley().isValid()) {
            $('#loader-overlay').removeClass('hidden');
            $(this).unbind('submit').submit();
        }
    });
    $(function () {
        $("textarea[maxlength]").bind('input propertychange', function () {
            let maxLength = $(this).attr('maxlength');
            if ($(this).val().length > maxLength) {
                $(this).val($(this).val().substring(0, maxLength));
            }
        });
    });

    // Google Map API

    function initAutocomplete() {
        // Create the search box and link it to the UI element.
        let input = document.getElementById('address');
        let searchBox = new google.maps.places.SearchBox(input);

        // Listen for the event fired when the user selects a prediction and retrieve
        // more details for that place.
        searchBox.addListener('places_changed', function () {
            let places = searchBox.getPlaces();
            if (places.length == 0) {
                return;
            }
            places.forEach(function (place) {
                if (!place.geometry) {
                    console.log("Returned place contains no geometry");
                    return;
                }
                let latitude = place.geometry.location.lat();
                let longitude = place.geometry.location.lng();
                document.getElementById('latitude').value = latitude;
                document.getElementById('longitude').value = longitude;
                getLocationDetails(latitude, longitude);
            });
        });
    }

    function getLocationDetails(latitude, longitude, currentLocation = false) {
        let myLatLng = {
            lat: Number(latitude),
            lng: Number(longitude)
        };
        $.get(`https://maps.googleapis.com/maps/api/geocode/json?address=${myLatLng.lat},${myLatLng.lng}&key={!! env('GOOGLE_MAP_API_KEY') !!}`, data => {
            if (data.results.length > 0) {
                place = data.results[0];
                if (currentLocation) {
                    $('#address').val(place.formatted_address);
                }
                // Get Country
                let filtered_array = place.address_components.filter(function (address_component) {
                    return address_component.types.includes("country");
                });
                let country = filtered_array.length ? filtered_array[0].long_name : "";
                // Get State
                filtered_array = place.address_components.filter(function (address_component) {
                    return address_component.types.includes("administrative_area_level_1");
                });
                let state = filtered_array.length ? filtered_array[0].long_name : "";
                // Get City
                filtered_array = place.address_components.filter(function (address_component) {
                    return address_component.types.includes("administrative_area_level_2");
                });
                let city = filtered_array.length ? filtered_array[0].long_name : "";
                // Get Postal Code
                filtered_array = place.address_components.filter(function (address_component) {
                    return address_component.types.includes("postal_code");
                });
                let postal_code = filtered_array.length ? filtered_array[0].long_name : "";
                $('#country').val(country);
                $('#state').val(state);
                $('#city').val(city);
                $('#postal_code').val(postal_code);
            }
        });
    }

    // End Of Google Map API
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={!! env('GOOGLE_MAP_API_KEY') !!}&libraries=places&callback=initAutocomplete" async defer></script>
@yield('script')
</body>
</html>
