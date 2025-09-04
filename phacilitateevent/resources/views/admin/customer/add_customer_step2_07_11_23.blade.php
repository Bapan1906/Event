@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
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
    <div class="form-group col">
        <select name="sub_company" id="sub_company" class="form-control">
            <option value="">Select Company {{ $company_id}}</option>
            @foreach ($subCompanies as $subCompany)
                <option value="{{ $subCompany->id }}" @if($company_id == $subCompany->id) selected @else @endif>{{ $subCompany->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col">
        <select name="property" id="property" class="form-control" style="display: none;">
            <option value="">Select Property</option>
        </select>
    </div>
</div>

            <div class="form-group">
                <select name="plot" id="plot" class="form-control" style="display: none;" class="form-control">
                    <option value="">Select Plot</option>
                </select>
            </div>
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
            document.getElementById('sub_company').addEventListener('change', function() {
                let subCompanyId = this.value;
                if (subCompanyId) {
                    fetch("{{ route('get.property.details') }}?sub_company_id=" + subCompanyId)
                        .then(response => response.json())
                        .then(data => {
                            let propertySelect = document.getElementById('property');
                            propertySelect.style.display = 'block';
                            document.getElementById('property_details').style.display = 'none';
                            document.getElementById('plots_details').style.display = 'none';
                            propertySelect.innerHTML = "<option value=''>Select Property</option>";

                            data.forEach(property => {
                                propertySelect.innerHTML +=
                                    `<option value='${property.id}'>${property.property_name}</option>`;
                            });
                        });
                }
            });


            document.getElementById('property').addEventListener('change', function() {
    let propertyId = this.value;

    if (propertyId) {
        fetch("{{ route('get.property.plot.details') }}?property_id=" + propertyId)
            .then(response => response.json())
            .then(data => {
                let plotSelect = document.getElementById('plot');
                plotSelect.style.display = 'block';
                document.getElementById('property_details').style.display = 'block';
                document.getElementById('plots_details').style.display = 'none';
                document.getElementById('property_details').innerHTML =

                    // Display Property Details
                    document.getElementById('property_details').innerHTML += `
                    <p>Block Number: ${data.property.block_no}</p>
                    <p>Property Name: ${data.property.property_name}</p>
                    <img src="${window.location.origin}/srl/public/storage/uploads/property/${data.property.blueprint_image}" 
                    alt="Blueprint Image" 
                    style="width: 300px; height: 200px;">
                `;

                // Display Plot Details
                plotSelect.innerHTML = "<option value=''>Select Plot</option>";
                data.plots.forEach(plot => {
                    plotSelect.innerHTML +=
                        `<option value='${plot.plot_id}'>${plot.plot_no}</option>`;
                });
            });
    }
});


</script>

