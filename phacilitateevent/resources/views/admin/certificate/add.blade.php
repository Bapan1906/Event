@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Add Certificate</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Certificate</a></li>
                <li class="breadcrumb-item active"><a href="{{ url('connect/user/certificate-list')}}">Add</a></li>
            </ol>
        </nav>
    </div>
    <div class="col-md-12">
        <div class="flash-message">
            @if ($errors->any())
                <ul class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div>
        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('certificate.save') }}" id="custForm" method="post"
                            enctype="multipart/form-data" class="p-3 card">
                            @csrf
                            <div class="row">
                                 @php $sessionEventId = session('event_id'); @endphp

                                @if(!$sessionEventId || $sessionEventId <= 0)
                                    {{-- Show event dropdown if event_id not set or 0 --}}
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="event_id">Event <span style="color:#FF0000;">*</span></label>
                                            <select name="event_id" id="event_id" class="form-control">
                                                <option value="">Select One</option>
                                                @foreach($events as $event)
                                                    <option value="{{ $event->event_id }}">{{ $event->event_name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="event_message" style="margin-top:5px;"></div>
                                        </div>
                                    </div>
                                @else
                                    {{-- Hidden field + optional event name display --}}
                                    <input type="hidden" name="event_id" value="{{ $sessionEventId }}">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="event_display">Event</label>
                                            <input type="text" class="form-control" value="{{ $events->firstWhere('event_id', $sessionEventId)->event_name ?? 'Selected Event' }}" readonly>
                                        </div>
                                    </div>
                                @endif


                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name">Name <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
                                        <div class="text-danger" id="name_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="Title">Header Title <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="title" id="title" class="form-control"
                                            value="{{ old('title') }}">
                                        <div class="text-danger" id="title_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="Signature Name">Signature Name <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="signature_name" id="signature_name" class="form-control"
                                            value="{{ old('signature_name') }}">
                                        <div class="text-danger" id="signature_name_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="Signature Position">Signature Position<span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="signature_position" id="signature_position" class="form-control"
                                            value="{{ old('signature_position') }}">
                                        <div class="text-danger" id="signature_position_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="Body Header">Body Header<span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="body_header" id="body_header" class="form-control"
                                            value="{{ old('body_header') }}">
                                        <div class="text-danger" id="body_header_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                               

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label> Body <span style="color:#FF0000;"> *</span></label>
                                        <textarea class="form-control" name="body"
                                            id="body">{{ old('body')}}</textarea>
                                        <div class="text-danger" id="body_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label> Event Address <span style="color:#FF0000;"> *</span></label>
                                        <textarea class="form-control" name="address"
                                            id="address">{{ old('address')}}</textarea>
                                        <div class="text-danger" id="address_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="certificate_image">Certificate Image <span style="color:#FF0000;">*</span></label>
                                        <input type="file" name="certificate_image" id="certificate_image" class="form-control" accept="image/*">
                                        <div class="text-danger" id="certificate_image_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>


                               
                            </div>

                            <div class="d-flex justify-content-center mt-3" id="button1" onClick="return check();">
                                <button type="submit" value="submit" class="btn btn-primary"
                                    style="border: 0px; padding: 10px; width: 120px;">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
    $(document).ready(function () {
        $("#showclose").on('click', function () {
            window.location.reload();
            $("#disp_new").show();
            $("#disp_old").hide();
            $('#custForm')[0].reset();
        });

        $('#search').on('click', function () {
            $('#name').text($('#name').val());
        });
    });

    function check() {
        var event_id = $("#event_id").val();
        var name = $("#name").val();
        var title = $("#title").val();
        var signature_name = $("#signature_name").val();
        var signature_position = $("#signature_position").val();
        var body_header = $("#body_header").val();
       
        var body = $("#body").val();
        var address = $("#address").val();

        var re = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/im;
        var testEmail = /^[A-Z0-9._%+-]+@([A-Z0-9-]+\.)+[A-Z]{2,4}$/i;

        @if(!$sessionEventId || $sessionEventId <= 0)
        if (event_id == '') {
            $("#event_message").text("Please Select Event");
            $("#event_id").focus();
            return false;
        } else {
            $("#event_message").text("");
        }
        @endif
        
        if (name == '') {
            $("#name_message").text("Please Enter Name");
            $("#name").focus();
            return false;
        } else {
            $("#name_message").text("");
        }

        if (title == '') {
            $("#title_message").text("Please Enter Header Title");
            $("#title").focus();
            return false;
        } else {
            $("#title_message").text("");
        }

        if (signature_name == '') {
            $("#signature_name_message").text("Please Enter Signature Name");
            $("#signature_name").focus();
            return false;
        } else {
            $("#signature_name_message").text("");
        }

        if (signature_position == '') {
            $("#signature_position_message").text("Please Enter Signature Position");
            $("#signature_position").focus();
            return false;
        } else {
            $("#signature_position_message").text("");
        }

        if (body_header == '') {
            $("#body_header_message").text("Please Enter Body Header");
            $("#body_header").focus();
            return false;
        } else {
            $("#body_header_message").text("");
        }

        

        
        if (body == '') {
            $("#body_message").text("Please Enter Body");
            $("#body").focus();
            return false;
        } else {
            $("#body_message").text("");
        }

        if (address == '') {
            $("#address_message").text("Please Enter Address");
            $("#address").focus();
            return false;
        } else {
            $("#address_message").text("");
        }

        return true;
    }
</script>





<!-- ======= Footer ======= -->
@include('includes.admin.footer')
 




