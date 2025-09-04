@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">
    <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet"> -->
    <div class="pagetitle">
        <h1>Buyer Process | Step -2 | Register Customer</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Customer</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0);">Property Selection</a></li>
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

        <form method="POST" action="{{ route('customer.add2') }}">
            @csrf
            <div class="row">
                <input type="hidden" name="cust_id" id="cust_id" value="{{ $customerId }}">

                <input type="hidden" name="sessCompanyId" id="sessCompanyId" value="{{ $company_id }}">
    <div class="form-group col">
        <label><strong>Company</strong></label>
        <select name="sub_company" id="sub_company" class="form-control">
            <option value="">Select Company</option>
            @foreach ($subCompanies as $subCompany)
                <option value="{{ $subCompany->id }}" @if($company_id == $subCompany->id) selected @else @endif>{{ $subCompany->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col">
        
        <label><strong>Property </strong></label>
        <select name="property2" id="property2" class="form-control" required style="display: none;">
            <option value="">Select Property</option>
            @foreach($allProperty as $prop)
                <option value="{{ $prop->id}}" @if($property_id == $prop->id) selected @endif>{{ $prop->property_name}}</option>
            @endforeach
        </select>

    </div>
</div>

            <div class="form-group">
                <label><strong>Plot</strong></label>
                <select name="plot" id="plot" class="form-control" required style="display: none;" class="form-control">
                    <option value="">Select Plot</option>
                </select>
            </div>

            
            <label><strong>Property Details</strong></label>
            <div id="property_details" style="display: none;">

                <!-- Property Details will be displayed here -->
            </div>

            <div id="plots_details" style="display: none;">
                <!-- Plots Details will be displayed here -->
            </div>
            <div style = "display: flex;
            justify-content: center;
            margin-top: 14px;"
                id="button1" onClick="return check();">
                <button type="submit" value = "submit"
                    style = "border: 0px;
            padding: 10px;
            width: 120px;
            border-radius: 5px;
            background-color: navy;
            color: white;">Proceed</button>
                
            &nbsp; &nbsp; 

            <a href="{{ route('sale-a-property.prebooking-form') }}" style = "border: 0px;
            padding: 10px;
            width: 120px;
            border-radius: 5px;
            background-color: navy;
            color: white;">Back</a>

            
           </div> 
        </form>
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
<!-- ======= Footer ======= -->
@include('includes.admin.footer')


        <script>
            //================= FOR BACK BUTTON DISPLAY ========= 
            
            var companyId = $("#sessCompanyId").val();
            if(companyId!= 0)
            {
                $("#property2").show();    

                var property_id = $("#property2").val();

                    $.ajax({
                        url: "{{route('get.property.plot.details2') }}",
                        type: "GET",
                        data: {property_id:property_id},
                        success:function(response){
                            //alert(response);
                            $("#property_details").show();
                            $("#plot").show();
                            $("#property_details").html(response.disp);   
                            $("#plot").html(response.disp_plot);
                            //alert(response);
                            
                        }
                    });
            }


            $("#property2").on('change', function(){
                var property_id = $("#property2").val();
                $.ajax({
                        url: "{{route('get.property.plot.details2') }}",
                        type: "GET",
                        data: {property_id:property_id},
                        success:function(response){
                            //alert(response);
                            $("#property_details").show();
                            $("#plot").show();
                            $("#property_details").html(response.disp);   
                            $("#plot").html(response.disp_plot);
                            //alert(response);
                            
                        }
                    });

            });
            
            //Property Change on Company select

            $("#sub_company").on('change', function(){
                var sub_company_id = $("#sub_company").val();
                
                $.ajax({
                        url: "{{route('get.property.details.by.company') }}",
                        type: "GET",
                        data: {sub_company_id:sub_company_id},
                        success:function(response){
                            //alert(response);
                            
                            $("#property_details").hide();
                            $("#plot").show();
                            $("#plot").val('');
                            //$("#property2").show();
                            $("#property2").html(response);   
                            
                        }
                    });
            });

            //================== END =============================
            


            


</script>

