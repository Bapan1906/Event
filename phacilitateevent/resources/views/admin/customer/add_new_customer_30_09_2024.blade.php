@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Add Customer </h1>

        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Customer</a></li>
                <li class="breadcrumb-item active"><a href="{{ url('connect/user/customer-list')}}">Add</a></li>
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
                        <!-- <form action="{{ route('customer.save') }}" id="custForm" method="post" enctype="multipart/       form-data" id="basic-form" class="p-3 card">
                            @csrf

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="only_name">Full Name </label>
                                            <input type="text" name="only_name" id="only_name" class="form-control" value="{{ old('only_name') }}">
                                            <div class="text-danger" id="name_message" style="margin-top:5px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="phone_no">Phone No <span style="color:#FF0000;"> *</span></label>
                                            <input type="text" class="form-control" id="phone_no" name="phone_no" value="{{ old('phone_no')}}" maxlength="10">
                                            <div class="text-danger" id="phone_message" style="margin-top:5px;"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <div style = "margin-left: 4px;margin-bottom: 2px;">

                                                <label>Email <span style="color:#FF0000;"> *</span></label>
                                                
                                            </div>
                                            <input type="text" class="form-control" id="email" name="email" value="{{old('email')}}">
                                                <div class="text-danger" id="email_message" style="margin-top:5px;"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <div style = "margin-left: 4px;margin-bottom: 2px;">

                                                <label>Document Type <span style="color:#FF0000;"> *</span></label>
                                        
                                            </div>
                                            <select name="document_type" id="document_type" class="form-control">
                                                <option value="">Select One</option>

                                                <option value="aadhaar">Aadhaar Card</option>

                                                <option value="voter">Voter Card</option>

                                                <option value="passport">Passport</option>

                                                <option value="pan">Pan Card</option>
                                            </select>
                                                <div class="text-danger" id="document_type_message" style="margin-top:5px;"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="document_id">Document ID <span style="color:#FF0000;"> *</span></label>
                                            <input type="text" class="form-control" id="document_id" name="document_id" value="{{ old('document_id') }}" maxlength="12">
                                            <div class="text-danger" id="document_type_id_message" style="margin-top: 5px;"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="document_url">Document URL <span style="color:#FF0000;"> *(Image size must be less than 2 MB)</span></label>
                                            <input type="file" class="form-control" id="document_url" name="document_url" accept="image/*">
                                            <div class="text-danger" id="document_url_message" style="margin-top: 5px;"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <div style = "margin-left: 4px;margin-bottom: 2px;">

                                                <label>Address <span style="color:#FF0000;"> *</span> </label>
                                                
                                            </div>
                                            <textarea class="form-control" name="address" id="address">{{ old('address')}}</textarea>
                                            <div class="text-danger" id="address_message" style="margin-top: 5px;"></div>

                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                             Add select for choosing the relationship -->
                        <!-- <div style="margin-left: 4px; margin-bottom: 2px;">
                                                <label>Choose Relationship <span style="color:#FF0000;"> *</span></label>
                                            </div>
                                            <select class="form-control" id="gurdian_type" name="gurdian_type">
                                                <option value="">Select One</option>
                                                <option value="S/O">S/o</option>

                                                <option value="D/O">D/o</option>

                                                <option value="W/O">W/o</option>
                                            </select>
                                            <div class="text-danger" id="relation_message" style="margin-top: 5px;"></div>
                                        </div>
                                    </div> -->

                        <!-- <div class="col-md-6">
                                        <div class="form-group mb-3">
                                             Add single input for gurdian name -->
                        <!-- <div style="margin-left: 4px; margin-bottom: 2px;">
                                                <label>Gurdian Name <span style="color:#FF0000;"> *</span></label>
                                            </div>
                                            <input type="text" class="form-control" id="gurdian_name" name="gurdian_name" value="{{ old('gurdian_name') }}">
                                            <div class="text-danger" id="gName_message" style="margin-top: 5px;"></div>
                                        </div>
                                    </div>  -->

                        <!-- <div class="col-md-6">
                            
                                        <div class="form-group mb-3">
                                             Add Occupation -->
                        <!-- <div style="margin-left: 4px; margin-bottom: 2px;">
                                                <label>Occupation <span style="color:#FF0000;"> *</span></label>
                                            </div>
                                            <input type="text" class="form-control" id="occupation" name="occupation" value="{{ old('occupation') }}">
                                            <div class="text-danger" id="occupation_message" style="margin-top: 5px;"></div>
                                        </div>
                                    </div> -->

                        <!-- <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            
                                            <div style="margin-left: 4px; margin-bottom: 2px;">
                                                <label>Religion <span style="color:#FF0000;"> *</span></label>
                                            </div>
                                            <select class="form-control" id="by_faith" name="by_faith">
                                                <option value="">Select Religion</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Muslim">Muslim</option>
                                                <option value="Christian">Christian</option>
                                                <option value="Sikh">Sikh</option>
                                                <option value="Jain">Jain</option>
                                                <option value="Other">Other</option>
                                                Add more options as needed -->
                        <!-- </select>
                                            <div class="text-danger" id="religion_message" style="margin-top: 5px;"></div>
                                        </div>
                                    </div> -->

                        <!-- <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            Add Nationality -->
                        <!-- <div style="margin-left: 4px; margin-bottom: 2px;">
                                                <label>Nationality <span style="color:#FF0000;"> *</span></label>
                                            </div>
                                            <input type="text" class="form-control" id="nationality" name="nationality" value="{{ old('nationality') }}">
                                            <div class="text-danger" id="nationality_message" style="margin-top: 5px;"></div>
                                        </div>
                                    </div>  -->
                        <!-- 
                                    <div class="col-md-6">
                                        <div class="form-group mb-3"> -->
                        <!-- Add Date of Birth (dob) -->
                        <!-- <div style="margin-left: 4px; margin-bottom: 2px;">
                                                <label>Date of Birth <span style="color:#FF0000;"> *</span></label>
                                            </div>
                                            <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob') }}">

                                            <div class="text-danger" id="dob_message" style="margin-top: 5px;"></div>
                                        </div>
                                        
                                    </div>
                                </div>

                                <div style = "display: flex;
                                    justify-content: center;
                                    margin-top: 14px;" id="button1" onClick="return check();">
                                    <button type="submit" value = "submit" style = "border: 0px;
                                    padding: 10px; width: 120px;" class="btn btn-primary">Submit</button>
                                </div>

                            </form>  -->
                        <form action="{{ route('customer.save') }}" id="custForm" method="post"
                            enctype="multipart/form-data" class="p-3 card">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="only_name">Full Name <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="only_name" id="only_name" class="form-control"
                                            value="{{ old('only_name') }}">
                                        <div class="text-danger" id="name_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="only_name">Institute <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" name="institute" id="institute" class="form-control"
                                            value="{{ old('institute') }}">
                                        <div class="text-danger" id="institute_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="only_name">State <span style="color:#FF0000;"> *</span></label>
                                        <select class="form-control" name="state">
                                            <option value="">Select State</option>
                                            @foreach($states as $state)
                                                <option value="{{ $state->id }}">{{ $state->state_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="text-danger" id="state_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="only_name">Member </label>
                                        <select class="form-control" name="member">
                                            <option value="">Select One</option>
                                            
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                            
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="phone_no">Phone No <span style="color:#FF0000;"> *</span></label>
                                        <input type="text" class="form-control" id="phone_no" name="phone_no"
                                            value="{{ old('phone_no')}}" maxlength="10">
                                        <div class="text-danger" id="phone_message" style="margin-top:5px;"></div>
                                    </div>
                                </div>
                            

                                
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Email <span style="color:#FF0000;"> *</span></label>
                                            <input type="text" class="form-control" id="email" name="email"
                                                value="{{old('email')}}">
                                            <div class="text-danger" id="email_message" style="margin-top:5px;"></div>
                                        </div>
                                    </div>

                                    
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Category <span style="color:#FF0000;"> *</span> </label>
                                            <select class="form-control" name="category">
                                                <option value="">Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="category_message" style="margin-top:5px;"></div>
                                        </div>
                                    </div>
                                 

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany">Accompany </label>
                                            <select class="form-control" name="accompany">
                                                <option value="">Select One</option>
                                                
                                                    <option value="yes">Yes</option>
                                                    <option value="no">No</option>
                                                
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany_name">Accompany Name </label>

                                            <input type="text" class="form-control" id="accompany_name" name="accompany_name"
                                                value="{{old('accompany_name')}}">
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany_name">Amount </label>

                                            <input type="number" class="form-control" id="amount" name="amount" value="{{old('amount')}}">
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany_name">Mode </label>

                                            <select class="form-control" name="pay_mode">
                                                <option value="">Select One</option>
                                                
                                                    <option value="cash">Cash</option>
                                                    <option value="bank_transfer">Bank Transfer</option>
                                                    <option value="upi">UPI</option>
                                                
                                            </select>
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="accompany_name">Ref No </label>

                                            <input type="number" class="form-control" name="ref_no" value="{{old('ref_no')}}">
                                                
                                            
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Address <span style="color:#FF0000;"> *</span> </label>
                                            <textarea class="form-control" name="address"
                                                id="address">{{ old('address')}}</textarea>
                                            <div class="text-danger" id="address_message" style="margin-top:5px;"></div>
                                        </div>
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

    </div>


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

        $('#search').click(function () {
            $('#name').text($('#only_name').val());
        });
    });

    function check() {
        var only_name = $("#only_name").val();
        var phone_no = $("#phone_no").val();
        var email = $("#email").val();
        var address = $("#address").val();

        var re = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/im;
        var testEmail = /^[A-Z0-9._%+-]+@([A-Z0-9-]+\.)+[A-Z]{2,4}$/i;

        if (only_name == '') {
            $("#name_message").text("Please Enter Name");
            $("#only_name").focus();
            return false;
        } else {
            $("#name_message").text(""); // Clear any previous messages
        }

        if (phone_no == '') {
            $("#phone_message").text("Please Enter Phone Number");
            $("#phone_no").focus();
            return false;
        } else if (!re.test(phone_no)) {
            $("#phone_message").text("Invalid Phone Number");
            $("#phone_no").focus();
            return false;
        } else {
            $("#phone_message").text(""); // Clear any previous messages
        }

        if (email == '') {
            $("#email_message").text("Please Enter Email");
            $("#email").focus();
            return false;
        } else if (!testEmail.test(email)) {
            $("#email_message").text("Invalid Email");
            $("#email").focus();
            return false;
        } else {
            $("#email_message").text(""); // Clear any previous messages
        }

        if (address == '') {
            $("#address_message").text("Please Enter Address");
            $("#address").focus();
            return false;
        } else {
            $("#address_message").text(""); // Clear any previous messages
        }

        return true;
    }
</script>

<!-- <script>

    $(document).ready(function () {


        $("#showclose").on('click', function () {
            window.location.reload();
            $("#disp_new").show();
            $("#disp_old").hide();
            $('#custForm')[0].reset();
        });

        $('#search').click(function () {
            $('#name').text($('#full_name').val());
        });


    });


    function check() {
        //alert("llll");
        var only_name = $("#only_name").val();
        var phone_no = $("#phone_no").val();
        var email = $("#email").val();
        var document_type = $("#document_type").val();
        var document_id = $("#document_id").val();
        var document_url = $("#document_url").val();
        var address = $("#address").val();
        var relation = $("#gurdian_type").val();
        var gName = $("#gurdian_name").val();
        var occupation = $("#occupation").val();
        var by_faith = $("#by_faith").val();
        var nationality = $("#nationality").val();
        var dob = $("#dob").val();

        var re = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/im;

        var testEmail = /^[A-Z0-9._%+-]+@([A-Z0-9-]+\.)+[A-Z]{2,4}$/i;

        if (only_name == '') {
            //alert("Please Enter Name");
            $("#name_message").text("Please Enter Name");
            $("#only_name").focus();
            return false;
        }
        else if (phone_no == '') {
            //alert("Please enter phone no");
            $("#phone_message").text("Please enter Phone no");
            $("#phone_no").focus();
            return false;
        }
        else if (!re.test(phone_no)) {
            $("#phone_message").text("Invalid Phone no");
            $("#phone_no").focus();
            return false;
        }
        else if (email == '') {
            //alert("Please Enter Email");
            $("#email_message").text("Please Enter Email");
            $("#email").focus();
            return false;
        }
        else if (!testEmail.test(email)) {
            //alert("Invalid Email");
            $("#email_message").text("Invalid Email");
            $("#email").focus();
            return false;
        }
        else if (document_type == '') {
            //alert("Please select Document Type");
            $("#document_type_message").text("Please select Document Type");
            $("#document_type").focus();
            return false;
        }
        else if (document_id == '') {
            //alert("Please Enter Document Type ID");
            $("#document_type_id_message").text("Please Enter Document Type ID");
            $("#document_id").focus();
            return false;
        }
        else if (document_url == '') {
            //alert("Please select an Image");
            $("#document_url_message").text("Please select an Image");
            $("#document_url").focus();
            return false;
        }
        else if (address == '') {
            $("#address_message").text("Please insert Address");
            $("#address").focus();
            return false;
        }
        else if (relation == '') {
            $("#relation_message").text("Please Select Relation");
            $("#relation").focus();
            return false;
        }
        else if (gName == '') {
            $("#gName_message").text("Please enter Gurdian name");
            $("#gName").focus();
            return false;
        }
        else if (occupation == '') {
            $("#occupation_message").text("Please enter Occupation");
            $("#occupation").focus();
            return false;
        }
        else if (by_faith == '') {
            $("#religion_message").text("Please select religion");
            $("#by_faith").focus();
            return false;
        }
        else if (nationality == '') {
            $("#nationality_message").text("Please insert Nationality");
            $("#nationality").focus();
            return false;
        }
        else if (dob == '') {
            $("#dob_message").text("Please select date of birth");
            $("#dob").focus();
            return false;
        }
        else {
            return true;
        }
    }



</script> -->



<!-- ======= Footer ======= -->
@include('includes.admin.footer')
 




