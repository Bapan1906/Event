@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Customer Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item"><a href="javascript:void(0);">Customer</a></li>
          <li class="breadcrumb-item active"><a href="{{ url('connect/customer/list')}}">List</a></li>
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

      <form action="{{ route('customer.add') }}" id="custForm" method="post" enctype="multipart/form-data" id="basic-form" onsubmit="return check();">
        @csrf

        <input type="hidden" name="cust_id" id="cust_id">

         <div class="form-group">
            <label>Full Name</label>
            <div class="input-group">
                <input type="text" name="full_name" id="full_name" placeholder="" autocomplete="off" class="form-control input-lg"/>
                            
            </div>
            <br />
            <span id="name"></span>

            <div id="disp" style="font-style: italic; color:navy;"></div>
        </div>

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Phone No <span style="color:#FF0000;"> *</span></label>
                
            </div>
            <input type="text" class="form-control" id="phone_no" name="phone_no" value="{{ old('phone_no') }}" maxlength="10">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
        </div>

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Email </label>
                
            </div>
            <input type="text" class="form-control" id="email" name="email" value="{{ old('email') }}">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
        </div>

        <div class="form-group" style = "margin-top : 7px">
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
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
        </div>

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Document ID <span style="color:#FF0000;"> *</span></label>
                
            </div>
            <input type="text" class="form-control" id="document_id" name="document_id" value="{{ old('document_id') }}">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
        </div>

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Ducument URL <span style="color:#FF0000;"> *(Image size must be less than 2 MB)</span></label>
                
            </div>
            <input type="file" class="form-control" id="document_url" name="document_url" accept="image/*">
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
          
        </div>

        <div class="form-group" style = "margin-top : 7px">
            <div style = "margin-left: 4px;margin-bottom: 2px;">

                <label>Address </label>
                
            </div>
            <textarea class="form-control" name="address" id="address">{{ old('address')}}</textarea>
            
                <span class="invalid-feedback" role="alert">
                    <strong></strong>
                </span>
        </div>

       
        


            <div class="form-group" style = "margin-top : 7px">
                <div style = "margin-left: 4px; margin-bottom: 2px;">
                    <label>Status</label>
                    <span class="text-danger">*</span>
                </div>
                <input type="radio"  name="status" value="0">
                    <label for="html">In-Active</label>
                  <input type="radio"  name="status" checked="checked" value="1">
                  <label for="active">Active</label>
                    <span class="invalid-feedback" role="alert">
                        <strong></strong>
                    </span>
                
            </div> 
        <div style = "display: flex;
            justify-content: center;
            margin-top: 14px;">
            <button type="submit" value = "submit" style = "border: 0px;
            padding: 10px;
            width: 120px;
            border-radius: 5px;
            background-color: navy;
            color: white;">   Submit  </button>
        </div>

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

                        //alert('Selected Name: ' + selectedCustomer);
                        //alert('Selected ID: ' + selectedId);

                        // Now you have both the name and ID of the selected customer

                        $("#full_name-tokenfield").prop("readonly", true);

                        $.ajax({
                                url: "{{ route('customer.getCustomer')}}",
                                type: "GET",
                                data: {selectedId:selectedId},
                                success:function(response){
                                    //alert(response);
                                    var takeData = response.split('~');
                                    $('#cust_id').val(takeData[0]);
                                    $('#phone_no').val(takeData[1]);
                                    $('#email').val(takeData[2]);
                                    $('#document_type').val(takeData[3]);
                                    $('#document_id').val(takeData[4]);
                                    $('#address').val(takeData[5]); 

                                    $("#disp").html('Phone: '+takeData[1]+' Email: '+takeData[2]+' <span id="showclose"><i class="bi bi-trash"></i></a>'); 

                                    $("#showclose").on('click', function(){

                                        window.location.reload();

                                        $('#custForm')[0].reset();

                                    });
                                }
                        });
                    });
                });
            },
            delay: 100
        }
    });

    $('#search').click(function () {
        $('#name').text($('#full_name').val());
    });


});

      
    function check()
    {
        //alert("llll");
        var full_name =  $("#full_name").val();
        var phone_no = $("#phone_no").val();
        var email = $("#email").val();
        var document_type = $("#document_type").val();
        var document_id = $("#document_id").val();
        var document_url = $("#document_url").val(); 

        var testEmail = /^[A-Z0-9._%+-]+@([A-Z0-9-]+\.)+[A-Z]{2,4}$/i;
        
        if(full_name == '')
        {
            alert("Please Enter Name");
            $("#full_name").focus();
            return false;
        }
        else if(phone_no == '')
        {
            alert("Please enter phone no");
            $("#phone_no").focus();
            return false;
        }
        else if(email == '')
        {
            alert("Please Enter Email");
            $("#email").focus();
            return false;
        }
        else if(!testEmail.test(email))
        {
            alert("Invalid Email");
            $("#email").focus();
            return false;
        }
        else if(document_type =='')
        {
            alert("Please select Document Type");
            $("#document_type").focus();
            return false;   
        }
        else if(document_id =='')
        {
            alert("Please Enter Document Type ID");
            $("#document_id").focus();
            return false;   
        }
        else if(document_url == '')
        {
            alert("Please select an Image");
            $("#document_url").focus();
            return false;   
        }
        else
        {
            return true;
        }
    }
   
    
</script>
<!-- ======= Footer ======= -->
@include('includes.admin.footer')
 




