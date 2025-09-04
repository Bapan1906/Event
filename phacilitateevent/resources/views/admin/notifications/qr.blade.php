@include('includes.admin.header')
@include('includes.admin.sidebar')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
<main id="main" class="main">
    
    <div class="pagetitle">
        <h1>QR Code Generator</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active"><a href="{{ url('connect/sitesettings') }}">Site Settings</a></li>
            </ol>
        </nav>


    


        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
   

    <section id="services" class="services bg-white p-4">
        <div class="container">

            <div class="section-title" data-aos="fade-up">
                <h2>Generate QR Code</h2>
            </div>

            <div class="row justify-content-center">

                <div class="col-lg-10">

                    <form id="qrForm" class="form-inline justify-content-center" onsubmit="return false;">
                        <div class="row">
                        <div class="col-lg-10">
                            @if(!(session()->has('event_id') && session('event_id') != 0))
                            <div class="row">
                                <div class="col-lg-3">
                                    <label for="customerSelect">Select Events</label>
                                </div>
                                <div class="col-lg-7">
                                    <select class="form-control w-100" id="eventSelect" required>
                                        <option value="">Select Events</option>
                                        @foreach ($events as $evt)
                                            <option value="{{ $evt->event_id }}">{{ $evt->event_name }}</option>
                                        @endforeach
                                    </select>

                                    <span id="errorDisp1" style="color:#FF0000; display:none;">Please Select Event</span>
                                </div>
                                
                            </div>
                            @else
                            <input type="hidden" value="{{session('event_id')}}" id="eventSelect">
                            @endif


                            <div class="row">
                                <div class="col-lg-3">
                                    <label for="customerSelect">Select Category</label>
                                </div>
                                <div class="col-lg-7">
                                    <select class="form-control w-100" id="categorySelect" required onChange="fetchCustomer();">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                                        @endforeach
                                    </select>

                                    <span id="errorDisp2" style="color:#FF0000; display:none;">Please Select Category</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <span style="color:#FF0000; margin:10px 0 5px 0;" id="saveMessage"></span>
                                    <div class="col-md-12 mb-2" id="dispCust" style="display:none;">
                                </div>
                            
                                </div>   

                            </div>
                        

                            <div class="row">
                             <div class="col-lg-3">&nbsp; </div>

                             <div class="col-lg-7">

                                <div class="row">
                                     <div class="col-lg-4 "> 
                                        <div style="display: flex; ; margin-top: 14px;">
                                        <button type="button" class="btn btn-success"
                                            onclick="generateQRCode();">Generate QR Code</button>
                                            </div>
                                    </div>

                                    <div class="col-lg-3">

                                        
                                        <button type="button" id="shareBtn" class="btn btn-info" data-toggle="modal" data-target="#myModal" style="display: none; margin: 0 0 0 50px;">Share QR Code via Email</button>

                                        <!-- <button type="button" id="shareBtn" class="btn btn-info" style="display: none; margin: 0 0 0 50px;" onclick="openShareModal();">Share QR Code via Email</button> --> 

                                        

                                    </div>
</div>
</div>
                             </div>
                            </div>
                        </div>
                        </div>
                    </form>
                    <div style="padding:40px 0 10px 0"></div>
                    <!-- <span id="msgDisp" style="font-weight:bold; color:#FF0000; margin-left:170px;"></span> -->
                    

                    <div class="text-center mt-2">
                        <div class="row" id="allQR"></div>
                    </div>

                    
                    

                    <!-- <div class="text-center mt-2" id="qrcode">&nbsp;</div> -->
                    <!--<div class="text-center mt-2" style="margin:0px 0px 10px 0px;"> -->
                    <!-- <div style="margin:0px 0px 10px 190px;">
                        
                        <div style="display: inline-block;">
                            
                            <button id="shareBtn" class="btn btn-info" data-toggle="modal" data-target="#myModal" style="display: none;">Share QR Code via Email</button>
                        </div>
                    </div> --> 

                        
                    
                </div>
            </div>

        </div>
    </section>

        <!-- Modal Start -->

           <!-- Modal -->
            <div id="myModal" class="modal fade" role="dialog" tabindex="-1">
            
              <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                    <h4 class="modal-title">Mail Body</h4>
                  </div>

                  <span id="msgDisp" style="font-weight:bold; color:#FF0000; margin-left:170px;"></span>

                  <div class="modal-body">
                    <form id="modalForm">
                        @csrf
                        <textarea name="mail_body" id="mail_body" class="form-control" style="height:200px;">Greetings from EZUSICON 2024!Thank you registering for EZUSICON 2024, happening at Puri, Odisha from 18th-20th October 2024.
                        Please note your registration number for the conference is [REG_NO].
                        Attached is the QR Code for seemless access to conference facilities. Please produce the QR for quick registration and access to conference facilities.</textarea>
                        <span style="color:#FF0000;">* [REG_NO] is dynamic element will change accordingly</span>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="submitModal" onclick="modalSubmit();">Send</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal" id="close">Close</button>
                  </div>
                </div>

              </div>
            </div>


            
        <!-- Modal End -->

    </div>
</main>

<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>


@include('includes.admin.footer') 

<script>
    function checkMagic()
    {
        $("#checkAll").on('click', function(){
            
            $("input[type=checkbox]").prop('checked', $(this).prop('checked'));
        });
    }


    function openShareModal()
    {
        var atLeastOneIsChecked = $('input[name="cust_id[]"]:checked').length;
        if(!atLeastOneIsChecked)
        {
            alert("You haven't checked anything yet");
        }
        else
        {
            
            $('#myModal').modal('toggle');      
        }
    }

    function modalSubmit()
    {
        var atLeastOneIsChecked = $('input[name="cust_id[]"]:checked').length;
        if(!atLeastOneIsChecked)
        {
            $('#myModal').modal('hide');
            alert("You haven't checked anything yet");
        }
        else
        {
            var values = new Array();

            $.each($("input[name='cust_id[]']:checked"), function() {
                values.push($(this).val());
                var i= $(this).val();
                //alert($(this).val());      
            });
            
            //alert(values); 

            var mailBody = $("#mail_body").val();
            $.each(values, function(index, id){
                
                // Get the CSRF token from the meta tag
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Get the selected customer's id
                const selectedCustomerId = id;

                $.ajax({
                    type: 'POST',
                    url: "{{ route('qr.mail') }}", // Using the named route 'qr.mail'
                    data: {
                        customerId: selectedCustomerId, 
                        mailBody: mailBody
                    },
                    headers: {
                        'X-CSRF-TOKEN': csrfToken // Include CSRF token in the headers
                    },
                    success: function (response) {
                        //alert(response.message); // Display success or error message
                        $('#myModal').modal('hide');
                        if(response.message!='')
                        {
                            //alert("Email Sent Successfully");
                            //$('#myModal').modal('toggle');
                            $("#submitModal").attr('disabled', 'disabled');
                            //window.location.reload();
                            $('#qrForm')[0].reset();
                            $("#dispCust").hide();
                            $("#msgDisp").html(response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });        
            });
        }

    }

    function fetchCustomer()
    {
        let event_id = $("#eventSelect").val();
        let category_id = $("#categorySelect").val();

        //console.log(event_id);
        //console.log(category_id);
        // Get the CSRF token from the meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        $.ajax({
            type: 'POST',
            url: "{{ route('qr.fetchCustomer') }}", // Using the named route 'qr.mail'
            data: {
                event_id: event_id,
                category_id: category_id
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Include CSRF token in the headers
            },
            success: function(response){
                //alert(response);
                $("#dispCust").show();
                $("#dispCust").html(response);
                document.getElementById('shareBtn').style.display = 'hide';
                $("#saveMessage").hide();
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }

        });
    }

    /*
    function generateQRCode() 
    {
        let event_id = $("#eventSelect").val();
        let category_id = $("#categorySelect").val();
        if(event_id == '')
        {
            $("#errorDisp1").show();
            $("#errorDisp2").hide();
        }
        else if(category_id == '')
        {
            $("#errorDisp1").hide();
            $("#errorDisp2").show();
        }
        else
        {
            $("#errorDisp1").hide();
            $("#errorDisp2").hide();

            var atLeastOneIsChecked = $('input[name="cust_id[]"]:checked').length;
            if(!atLeastOneIsChecked)
            {
                alert("You haven't checked anything yet");
            }
            else
            {
                
                var divsToAppend = "";
                var values = new Array();
                const motherDiv = document.getElementById('allQR'); 
                motherDiv.innerHTML = "";

                $.each($("input[name='cust_id[]']:checked"), function() {
                    values.push($(this).val());
                    var i = $(this).val();
                    //alert(i);
                    divsToAppend += '<div style="margin-right:70px;" class="col-lg-2 ignis" id="div' + i + '"></div>';

                    
                });
                
                //alert(divsToAppend);
                $('#allQR').append(divsToAppend);
                $("#allQR").show();


                $.each(values, function(index, id) {
                    var qrcodeDiv = document.getElementById('div' + id);
                    if (qrcodeDiv) {
                        qrcodeDiv.innerHTML = "";
                        new QRCode(qrcodeDiv, {
                            text: id,
                            width: 128,
                            height: 128,
                            correctLevel: QRCode.CorrectLevel.H
                        });

                        setTimeout(function() {
                            const qrImage = $(qrcodeDiv).find('img').attr('src');
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                            alert(qrImage);
                            $.ajax({


                                type: 'POST',
                                url: "{{ route('admin.qrsave') }}",
                                data: {
                                    qrData: qrImage,
                                    customerId: id
                                },
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                success: function(response) {
                                    //alert(response);

                                },
                                error: function(xhr, status, error) {
                                    console.error(xhr.responseText);
                                }
                            });
                        }, 500);
                    }
                });

                
            }
            
        }
    }
    */

    function generateQRCode() 
    {
        let event_id = $("#eventSelect").val();
        let category_id = $("#categorySelect").val();
        if(event_id == '')
        {
            $("#errorDisp1").show();
            $("#errorDisp2").hide();
        }
        else if(category_id == '')
        {
            $("#errorDisp1").hide();
            $("#errorDisp2").show();
        }
        else
        {
            $("#errorDisp1").hide();
            $("#errorDisp2").hide();

            var atLeastOneIsChecked = $('input[name="cust_id[]"]:checked').length;
            if(!atLeastOneIsChecked)
            {
                alert("You haven't checked anything yet");
            }
            else
            {

                var divsToAppend = "";
                var values = new Array();
                const motherDiv = document.getElementById('allQR'); 
                motherDiv.innerHTML = "";

                $.each($("input[name='cust_id[]']:checked"), function() {
                    values.push($(this).val());
                    var i = $(this).val();
                    divsToAppend += '<div style="margin-right:70px;" class="col-lg-2 ignis" id="div' + i + '"></div>';
                });
                $('#allQR').append(divsToAppend);
                $('#allQR').hide();

                $.each(values, function(index, id) {
                    var qrcodeDiv = document.getElementById('div' + id);
                    if (qrcodeDiv) {
                        qrcodeDiv.innerHTML = "";
                        new QRCode(qrcodeDiv, {
                            text: id,
                            width: 128,
                            height: 128,
                            correctLevel: QRCode.CorrectLevel.H
                        });

                        setTimeout(function() {
                            const qrImage = $(qrcodeDiv).find('img').attr('src');
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                            $.ajax({
                                type: 'POST',
                                url: "{{ route('admin.qrsave') }}",
                                data: {
                                    qrData: qrImage,
                                    customerId: id
                                },
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                success: function(response) {
                                    //alert(response);
                                    $("#saveMessage").show();
                                    $("#saveMessage").html(response);
                                },
                                error: function(xhr, status, error) {
                                    console.error(xhr.responseText);
                                }
                            });
                        }, 500);
                    }
                });
    

                document.getElementById('shareBtn').style.display = 'block';
            }
        }
    }

    function downloadQRCode(id) {

        var selectedCustomerId = id;
        $.ajax({
                type: 'GET',
                url: "{{ route('customer.fetchCustomer') }}", 
                data: {
                    customerId: selectedCustomerId,
                },
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                   //alert(response.qr);

                   //const qrImage = document.getElementById('div7d24964b-f').querySelector('img');
                   const qrImage = response.qr;
                   const qrName = response.name;
                   //alert(qrName);
                    const link = document.createElement('a');
                    link.href = qrImage;

                    /*
                    * 3 different way to concatenate a 
                    *   variable with string
                    */
                    //link.download = `${qrName}.png`;  
                    //link.download = qrName+'.png';
                    link.download = qrName.concat('.png');
                    //end
                    link.click();    
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });  
    }

    $("#close").on('click', function()
    {
        $('#myModal').modal('toggle');
        window.location.reload();
        $('#qrForm')[0].reset();
    });

    /*
    function shareQRCode()
    {
        var values = new Array();

        $.each($("input[name='cust_id[]']:checked"), function() {
            values.push($(this).val());
            var i= $(this).val();
            //alert($(this).val());      
        });
        
         //alert(values); 
        
       
        $.each(values, function(index, id){
            
            // Get the CSRF token from the meta tag
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Get the selected customer's id
            
            const selectedCustomerId = id;

            
            $.ajax({
                type: 'POST',
                url: "{{ route('qr.mail') }}", // Using the named route 'qr.mail'
                data: {
                    customerId: selectedCustomerId,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Include CSRF token in the headers
                },
                success: function (response) {
                    //alert(response.message); // Display success or error message
                    if(response.message!='')
                    {
                        $("#msgDisp").html("Email sent successfully");
                    }
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });  
            
            
        });
       
    }
    */


</script>

<!-- ======= Footer ======= -->