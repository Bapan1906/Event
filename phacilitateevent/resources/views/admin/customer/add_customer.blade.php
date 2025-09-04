@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Buyer Process | Step -1 | Register Customer</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item"><a href="javascript:void(0);">Customer</a></li>
          <li class="breadcrumb-item active"><a href="{{ url('connect/user/customer-list')}}">List</a></li>
        </ol>
      </nav>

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

      <form action="{{ route('customer.add') }}" id="custForm" method="post" enctype="multipart/form-data" id="basic-form" class="p-3 card">
        @csrf

        <input type="hidden" name="cust_id" id="cust_id">

        
            <div class="row">
                <div class="col-lg-10">
                    <div class="form-group">
                        <h5 class="pagetitle" style="color:#012970;">Search Existing Customer by Name, Phone, Document ID</h5>
                        <div class="input-group">
                            <input type="text" name="full_name" id="full_name" placeholder="" autocomplete="off" class="form-control input-lg"/>
                                        
                        </div>
                        <span id="error_msg" style="display:none; color: #FF0000;">Please select name</span>
                        <br />
                        <span id="name"></span>

                        <div id="disp" style="font-style: italic; color:navy;"></div>
                    </div>
                </div>
                <div class="col-lg-2" style="margin-top:40px;">
                    <a href="javascript:void(0);" id="showclose" style="display:none;"><i class="fa fa-times" aria-hidden="true"></i></a>
                </div>
            </div>

            <div id="disp_old" style="display:none;"></div>

            <!-- <div id="disp_new" style="display:block;">

                <div class="text-danger" style="font-weight: bold;  margin-bottom: 15px;" >OR</div>

                <h5 class="pagetitle" style="color:#012970; margin-bottom: 10px;">Add New Customer</h5>

                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="only_name">Full Name </label>
                            <input type="text" name="only_name" id="only_name" class="form-control" value="@if($full_name!=''){{ $full_name}}@else{{ old('only_name') }}@endif">
                            <div class="text-danger" id="name_message" style="margin-top:5px;"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone_no">Phone No <span style="color:#FF0000;"> *</span></label>
                            <input type="text" class="form-control" id="phone_no" name="phone_no" value="@if($phone_no!=''){{ $phone_no}}@else{{ old('phone_no')}}@endif" maxlength="10">
                            <div class="text-danger" id="phone_message" style="margin-top:5px;"></div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group" style = "margin-top : 7px">
                            <div style = "margin-left: 4px;margin-bottom: 2px;">

                            <label>Email <span style="color:#FF0000;"> *</span></label>
                        
                            </div>
                            <input type="text" class="form-control" id="email" name="email" value="@if($email!=''){{trim($email) }}@else{{old('email')}}@endif">
                                <div class="text-danger" id="email_message" style="margin-top:5px;"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" style = "margin-top : 7px">
                            <div style = "margin-left: 4px;margin-bottom: 2px;">

                                <label>Document Type <span style="color:#FF0000;"> *</span></label>
                        
                            </div>
                            <select name="document_type" id="document_type" class="form-control">
                                <option value="">Select One</option>

                                <option value="aadhaar" @if($document_type=='aadhaar') selected @endif>Aadhaar Card</option>

                                <option value="voter" @if($document_type=='voter') selected @endif>Voter Card</option>

                                <option value="passport" @if($document_type=='passport')selected @endif>Passport</option>

                                <option value="pan" @if($document_type=='pan')selected @endif>Pan Card</option>
                            </select>
                            <div class="text-danger" id="document_type_message" style="margin-top:5px;"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" style="margin-top: 7px;">
                            <label for="document_id">Document ID <span style="color:#FF0000;"> *</span></label>
                            <input type="text" class="form-control" id="document_id" name="document_id" value="@if($document_id!=''){{ $document_id }}@else{{ old('document_id') }}@endif">
                            <div class="text-danger" id="document_type_id_message" style="margin-top: 5px;"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" style="margin-top: 7px;">
                            <label for="document_url">Document URL <span style="color:#FF0000;"> *(Image size must be less than 2 MB)</span></label>
                            <input type="file" class="form-control" id="document_url" name="document_url" accept="image/*">
                            <div class="text-danger" id="document_url_message" style="margin-top: 5px;"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" style = "margin-top : 7px">
                            <div style = "margin-left: 4px;margin-bottom: 2px;">

                                <label>Address <span style="color:#FF0000;"> *</span> </label>
                            
                            </div>
                            <textarea class="form-control" name="address" id="address">@if($address!=''){{ $address }}@else{{ old('address')}}@endif</textarea>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" style="margin-top: 7px">
                            
                            <div style="margin-left: 4px; margin-bottom: 2px;">
                                <label>Choose Relationship <span style="color:#FF0000;"> *</span></label>
                            </div>
                            <select class="form-control" id="gurdian_type" name="gurdian_type">
                                <option value="">Select One</option>
                                <option value="S/O" @if($gurdian_type =='S/O') selected @endif>S/o</option>

                                <option value="D/O" @if($gurdian_type=='D/O') selected @endif>D/o</option>

                                <option value="W/O" @if($gurdian_type=='W/O') selected @endif>W/o</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" style="margin-top: 7px">
                            
                            <div style="margin-left: 4px; margin-bottom: 2px;">
                                <label>Gurdian Name <span style="color:#FF0000;"> *</span></label>
                            </div>
                            <input type="text" class="form-control" id="gurdian_name" name="gurdian_name" value="@if($gurdian_name !=''){{ $gurdian_name }}@else{{ old('gurdian_name') }} @endif">
                        </div>
                    </div>

                    <div class="col-md-6">
                   
                        <div class="form-group" style="margin-top: 7px">
                            
                            <div style="margin-left: 4px; margin-bottom: 2px;">
                                <label>Occupation <span style="color:#FF0000;"> *</span></label>
                            </div>
                            <input type="text" class="form-control" id="occupation" name="occupation" value="@if($occupation !=''){{ $occupation }}@else{{ old('occupation') }}@endif">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" style="margin-top: 7px">
                            
                            <div style="margin-left: 4px; margin-bottom: 2px;">
                                <label>Religion <span style="color:#FF0000;"> *</span></label>
                            </div>
                            <select class="form-control" id="by_faith" name="by_faith">
                                <option value="" disabled selected>Select Religion</option>
                                <option value="Hindu" @if($by_faith == 'Hindu') selected @endif>Hindu</option>
                                <option value="Muslim" @if($by_faith == 'Muslim') selected @endif>Muslim</option>
                                <option value="Christian" @if($by_faith == 'Christian') selected @endif>Christian</option>
                                <option value="Sikh" @if($by_faith == 'Sikh') selected @endif>Sikh</option>
                                <option value="Jain" @if($by_faith == 'Jain') selected @endif>Jain</option>
                                <option value="Other" @if($by_faith == 'Other') selected @endif>Other</option>
                                
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group" style="margin-top: 7px">
                            
                            <div style="margin-left: 4px; margin-bottom: 2px;">
                                <label>Nationality <span style="color:#FF0000;"> *</span></label>
                            </div>
                            <input type="text" class="form-control" id="nationality" name="nationality" value="@if($nationality !=''){{ $nationality }}@else{{ old('nationality') }}@endif">
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 7px">
                        
                        <div style="margin-left: 4px; margin-bottom: 2px;">
                            <label>Date of Birth <span style="color:#FF0000;"> *</span></label>
                        </div>
                        <input type="date" class="form-control" id="dob" name="dob" value="@if($newDob!=''){{ $newDob }}@else{{ old('dob') }}@endif">
                    </div>
                </div>

                <div id="dummyMessage" style="display:none; margin-top: 30px; font-style: italic; font-weight:bold;">Thanks for submitting</div>

                <div style = "display: flex;
                    justify-content: center;
                    margin-top: 14px;" id="button1" onClick="return check();">
                    <button type="submit" value = "submit" style = "border: 0px;
                    padding: 10px;
                    width: 120px;
                    border-radius: 5px;
                    background-color: navy;
                    color: white;">Proceed</button>
                </div>
            </div> -->

            <!-- <div style="display:none; margin-left:380px; margin-top: 14px;" id="button2" onClick="return next();">
            <button type="button" value="submit" style="border: 0px; padding: 10px; width: 120px; border-radius: 5px; background-color: navy; color: white;">Go Next</button>
        </div> -->

        <div style="display:none; margin-left:380px; margin-top: 14px;" id="button2">
            <button type="submit" value="submit" style="border: 0px; padding: 10px; width: 120px; border-radius: 5px; background-color: navy; color: white;">Go Next</button>
        </div>
        </form>

    </div><!-- End Page Title -->

        


    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-8">
          <div class="row">

          </div>
        </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <div class="col-lg-4">

        </div> 

        </div><!-- End Right side columns -->

      </div>
    </section>

  </main><!-- End #main -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script> 

<script>
    
    $(document).ready(function () {
    $('#full_name').tokenfield({
        autocomplete: {
            source: function (request, response) {
                if(request.term.length >= 2){
                jQuery.get("{{ route('customer.searchCustomer')}}", {
                    query: request.term
                }, function (data) {
                    var data1 = JSON.parse(data);

                    response(data1.map(function (customer) {
                        return customer.name; // Use the 'name' field from the JSON data
                    }));

                    // Handle the click event
                    $(".ui-menu-item-wrapper").on('click', function () {
                        var selectedCustomer = $(this).text();
                        var selectedId = data1.find(function (customer) {
                            return customer.name === selectedCustomer;
                        }).id;

                        var onlyName = data1.find(function (customer){
                            return customer.name === selectedCustomer;
                        }).only_name;

                        //alert('Selected Name: ' + selectedCustomer);
                        //alert('Selected ID: ' + selectedId);
                        //alert('Selected ID: ' + onlyName);

                        // Now you have both the name and ID of the selected customer

                        $("#full_name-tokenfield").prop("readonly", true);

                        $.ajax({
                                url: "{{ route('customer.getCustomer')}}",
                                type: "GET",
                                data: {selectedId:selectedId},
                                success:function(response){
                                    //alert(response);
                                    
                                    $("#disp_old").show();
                                    $("#showclose").show();
                                    $("#disp_old").html(response);
                                    $("#button2").show();
                                    $("#disp_new").hide();
                                    $("#button1").hide();

                                    
                                    /*
                                    var takeData = response.split('~');
                                    $('#cust_id').val(takeData[0]);
                                    
                                    $('#phone_no').val(takeData[1]);
                                    $('#email').val(takeData[2]);
                                    $('#document_type').val(takeData[3]);
                                    $('#document_id').val(takeData[4]);
                                    $('#address').val(takeData[5]); 
                                    */

                                    //$("#only_name").val(onlyName);
                                    /*
                                    $("#disp").html('Phone: '+takeData[1]+' Email: '+takeData[2]+' <span id="showclose"><i class="bi bi-trash"></i>'); 

                                    $("#showclose").on('click', function(){

                                        window.location.reload();

                                        $('#custForm')[0].reset();

                                    });
                                    */
                                }
                        });
                    });
                });
            } else {
                response([]); // Clear the autocomplete list
            }
            },
            delay: 100
        }
    });

    $("#showclose").on('click', function(){
            window.location.reload();
            $("#disp_new").show();
            $("#disp_old").hide();
            $('#custForm')[0].reset();
    });

    $('#search').click(function () {
        $('#name').text($('#full_name').val());
    });


});

    function check2()
    {
        var full_name =  $("#full_name").val();
        if(full_name == '')
        {
            
            $("#error_msg").show();
            return false;
        }
        else{
            return true;
        }
    }
      
    function check()
    {
        //alert("llll");
        var only_name =  $("#only_name").val();
        var phone_no = $("#phone_no").val();
        var email = $("#email").val();
        var document_type = $("#document_type").val();
        var document_id = $("#document_id").val();
        var document_url = $("#document_url").val(); 

        var testEmail = /^[A-Z0-9._%+-]+@([A-Z0-9-]+\.)+[A-Z]{2,4}$/i;
        
        if(only_name == '')
        {
            //alert("Please Enter Name");
            $("#name_message").text("Please Enter Name");
            $("#only_name").focus();
            return false;
        }
        else if(phone_no == '')
        {
            //alert("Please enter phone no");
            $("#phone_message").text("Please enter phone no");
            $("#phone_no").focus();
            return false;
        }
        else if(email == '')
        {
            //alert("Please Enter Email");
            $("#email_message").text("Please Enter Email");
            $("#email").focus();
            return false;
        }
        else if(!testEmail.test(email))
        {
            //alert("Invalid Email");
            $("#email_message").text("Invalid Email");
            $("#email").focus();
            return false;
        }
        else if(document_type =='')
        {
            //alert("Please select Document Type");
            $("#document_type_message").text("Please select Document Type");
            $("#document_type").focus();
            return false;   
        }
        else if(document_id =='')
        {
            //alert("Please Enter Document Type ID");
            $("#document_type_id_message").text("Please Enter Document Type ID");
            $("#document_id").focus();
            return false;   
        }
        else if(document_url == '')
        {
            //alert("Please select an Image");
            $("#document_url_message").text("Please select an Image");
            $("#document_url").focus();
            return false;   
        }
        else
        {
            return true;
        }
    }

    function next()
    {
        var customer_id = $("#customer_id").val();
        //alert(customer_id);
        window.location.href = "prebooking-form/add_old_customer"+"/"+customer_id;
        $("#dummyMessage").show();
    }
   
    
</script>
 


<!-- ======= Footer ======= -->
@include('includes.admin.footer')
 




