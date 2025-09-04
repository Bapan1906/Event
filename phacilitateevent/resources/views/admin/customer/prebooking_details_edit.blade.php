@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">
    <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"> -->
    <div class="pagetitle">
        <h1>Prebookin Edit</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Prebooking</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0);">Prebooking Edit</a></li>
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

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="container mt-4">
            <div class="accordion accordion-flush" id="accordionFlushExample">
                <div class="accordion-item p-3">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Customer Details
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                        data-bs-parent="#accordionExample">
                        <form action="{{ route('customer.update', $customerDetails->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="full_name">Full Name</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name"
                                        value="{{ $customerDetails->full_name }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="phone_no">Phone Number</label>
                                    <input type="text" class="form-control" id="phone_no" name="phone_no"
                                        value="{{ $customerDetails->phone_no }}">
                                </div>
                            

                            
                                <div class="form-group col-md-6">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ $customerDetails->email }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="document_type">Document Type</label>
                                    <select class="form-control form-select" id="document_type" name="document_type">
                                        <option
                                            value="aadhar"{{ $customerDetails->document_type === 'aadhar' ? ' selected' : '' }}>
                                            Aadhar</option>
                                        <option
                                            value="voter"{{ $customerDetails->document_type === 'voter' ? ' selected' : '' }}>
                                            Voter</option>
                                        <option
                                            value="pan"{{ $customerDetails->document_type === 'pan' ? ' selected' : '' }}>
                                            Pan Card</option>
                                        <option
                                            value="passport"{{ $customerDetails->document_type === 'passport' ? ' selected' : '' }}>
                                            Passport</option>
                                    </select>
                                </div>

                            

                            
                                <div class="form-group col-md-6">
                                    <label for="document_id">Document ID</label>
                                    <input type="text" class="form-control" id="document_id" name="document_id"
                                        value="{{ $customerDetails->document_id }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="document_url">Existing Document</label>
                                    <p>
                                        @if (!empty($customerDetails->document_url))
                                            <a href="{{ URL::asset($customerDetails->document_url) }}"
                                                target="_blank">
                                                View Document
                                            </a>
                                        @else
                                            No document uploaded.
                                        @endif
                                    </p>
                                </div>



                            

                            
                                <div class="form-group col-md-6">
                                    <label for="new_document_url">New Document</label>
                                    <input type="file" class="form-control" id="new_document_url"
                                        name="new_document_url">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="address">Address</label>
                                    <input type="text" class="form-control" id="address" name="address"
                                        value="{{ $customerDetails->address }}">
                                </div>



                            

                            
                                <div class="form-group col-md-6">
                                    <label for="gurdian_type">Guardian Type</label>
                                    <select class="form-control form-select" id="gurdian_type" name="gurdian_type">
                                        <option
                                            value="S/O"{{ $customerDetails->gurdian_type === 'S/O' ? ' selected' : '' }}>
                                            S/O</option>
                                        <option
                                            value="D/O"{{ $customerDetails->gurdian_type === 'D/O' ? ' selected' : '' }}>
                                            D/O</option>
                                        <option
                                            value="W/O"{{ $customerDetails->gurdian_type === 'W/O' ? ' selected' : '' }}>
                                            W/O</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="gurdian_name">Guardian Name</label>
                                    <input type="text" class="form-control" id="gurdian_name" name="gurdian_name"
                                        value="{{ $customerDetails->gurdian_name }}">
                                </div>


                           

                            
                                <div class="form-group col-md-6">
                                    <label for="occupation">Occupation</label>
                                    <input type="text" class="form-control" id="occupation" name="occupation"
                                        value="{{ $customerDetails->occupation }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="by_faith">Religion</label>
                                    <select class="form-control form-select" id="by_faith" name="by_faith">
                                        <option value="" disabled selected>Select Religion</option>
                                        <option value="Hindu"
                                            {{ $customerDetails->by_faith == 'Hindu' ? 'selected' : '' }}>Hindu
                                        </option>
                                        <option value="Muslim"
                                            {{ $customerDetails->by_faith == 'Muslim' ? 'selected' : '' }}>Muslim
                                        </option>
                                        <option value="Christian"
                                            {{ $customerDetails->by_faith == 'Christian' ? 'selected' : '' }}>Christian
                                        </option>
                                        <option value="Sikh"
                                            {{ $customerDetails->by_faith == 'Sikh' ? 'selected' : '' }}>Sikh</option>
                                        <option value="Jain"
                                            {{ $customerDetails->by_faith == 'Jain' ? 'selected' : '' }}>Jain</option>
                                        <option value="Other"
                                            {{ $customerDetails->by_faith == 'Other' ? 'selected' : '' }}>Other
                                        </option>
                                        <!-- Add more options as needed -->
                                    </select>
                                </div>


                            

                            

                                <div class="form-group col-md-6">
                                    <label for="nationality">Nationality</label>
                                    <input type="text" class="form-control" id="nationality" name="nationality"
                                        value="{{ $customerDetails->nationality }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="dob">Date of Birth</label>
                                    <input type="date" class="form-control" id="dob" name="dob"
                                        value="{{ $customerDetails->dob }}">
                                </div>

                                <!-- Add any other customer details input fields with similar col-md-6 structure -->

                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseTwo" aria-expanded="false"
                                aria-controls="flush-collapseTwo">
                                Plot Details
                            </button>
                        </h2>
                        <div id="flush-collapseTwo" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                            <form method="POST" action="{{ route('update.plot.details', ['id' => $details->id]) }}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sub_company">Company Name</label>
                                            <select class="form-control form-select" name="company_id" id="sub_company">
                                                @foreach ($companyNames as $companyId => $companyName)
                                                    <option value="{{ $companyId }}"
                                                        {{ $details->company_id == $companyId ? 'selected' : '' }}>
                                                        {{ $companyName }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="property">Property Name</label>
                                            <select class="form-control form-select" name="property_id" id="property">
                                                @foreach ($properties as $property)
                                                    <option value="{{ $property->id }}"
                                                        {{ $details->property_id == $property->id ? 'selected' : '' }}>
                                                        {{ $property->property_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="plot_id">Plot No </label>
                                    <select class="form-control form-select" name="plot_id" id="plot">
                                        <option value="{{ $details->plot_id }}">{{ $plotNo }}</option>
                                        @foreach ($plots as $plot)
                                            <option value="{{ $plot->plot_id }}"
                                                {{ $details->plot_id == $plot->plot_id ? 'selected' : '' }}>
                                                {{ $plot->plot_no }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>




                                <div id="property_details">
                                    <!-- Property details will be displayed here -->
                                </div>

                                <button type="submit" style="margin-top: 10px"
                                    class="btn btn-primary">Update</button>
                            </form>

                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseThree" aria-expanded="false"
                                    aria-controls="flush-collapseThree">
                                    Applicant Details
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <form action="{{ route('applicants.update', ['id' => $details->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div id="applicantsContainer">
                                        @foreach ($applicants as $index => $applicant)
                                            <input type="hidden" name="applicant_id[]"
                                                value="{{ $applicant->id }}">

                                            <div class="card mb-3">
                                                <div class="card-header">
                                                    <h5 class="card-title">Applicant {{ $index + 1 }}</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="applicant_name{{ $index + 1 }}">Applicant
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="applicant_name{{ $index + 1 }}"
                                                                    name="applicant_name[]"
                                                                    value="{{ $applicant->applicant_name }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="gurdian_type{{ $index + 1 }}">Guardian
                                                                    Type </label>
                                                                <select class="form-control form-select"
                                                                    id="gurdian_type{{ $index + 1 }}"
                                                                    name="gurdian_type[]" required>
                                                                    <option value="S/O"
                                                                        {{ $applicant->gurdian_type === 'S/O' ? 'selected' : '' }}>
                                                                        S/O</option>
                                                                    <option value="D/O"
                                                                        {{ $applicant->gurdian_type === 'D/O' ? 'selected' : '' }}>
                                                                        D/O</option>
                                                                    <option value="W/O"
                                                                        {{ $applicant->gurdian_type === 'W/O' ? 'selected' : '' }}>
                                                                        W/O</option>
                                                                </select>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="gurdian_name{{ $index + 1 }}">Guardian
                                                                    Name </label>
                                                                <input type="text" class="form-control"
                                                                    id="gurdian_name{{ $index + 1 }}"
                                                                    name="gurdian_name[]"
                                                                    value="{{ $applicant->gurdian_name }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="occupation{{ $index + 1 }}">Occupation</label>
                                                                <input type="text" class="form-control"
                                                                    id="occupation{{ $index + 1 }}"
                                                                    name="occupation[]"
                                                                    value="{{ $applicant->occupation }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="by_faith{{ $index + 1 }}">Religion</label>
                                                                <select class="form-control form-select"
                                                                    id="by_faith{{ $index + 1 }}"
                                                                    name="by_faith[]" required>
                                                                    <option value="" disabled selected>Select
                                                                        Religion</option>
                                                                    <option value="Hindu"
                                                                        {{ $applicant->by_faith == 'Hindu' ? 'selected' : '' }}>
                                                                        Hindu</option>
                                                                    <option value="Muslim"
                                                                        {{ $applicant->by_faith == 'Muslim' ? 'selected' : '' }}>
                                                                        Muslim</option>
                                                                    <option value="Christian"
                                                                        {{ $applicant->by_faith == 'Christian' ? 'selected' : '' }}>
                                                                        Christian</option>
                                                                    <option value="Sikh"
                                                                        {{ $applicant->by_faith == 'Sikh' ? 'selected' : '' }}>
                                                                        Sikh</option>
                                                                    <option value="Jain"
                                                                        {{ $applicant->by_faith == 'Jain' ? 'selected' : '' }}>
                                                                        Jain</option>
                                                                    <option value="Other"
                                                                        {{ $applicant->by_faith == 'Other' ? 'selected' : '' }}>
                                                                        Other</option>
                                                                    <!-- Add more options as needed -->
                                                                </select>
                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="nationality{{ $index + 1 }}">Nationality</label>
                                                                <input type="text" class="form-control"
                                                                    id="nationality{{ $index + 1 }}"
                                                                    name="nationality[]"
                                                                    value="{{ $applicant->nationality }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="nominee_name{{ $index + 1 }}">Nominee
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="nominee_name{{ $index + 1 }}"
                                                                    name="nominee_name[]"
                                                                    value="{{ $applicant->nominee_name }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="relationship_with_applicant{{ $index + 1 }}">Relationship
                                                                    with Applicant</label>
                                                                <select class="form-control form-select"
                                                                    id="relationship_with_applicant{{ $index + 1 }}"
                                                                    name="relationship_with_applicant[]" required>
                                                                    <option value="" disabled selected>Select
                                                                        Relationship</option>
                                                                    <option value="Spouse"
                                                                        {{ $applicant->relationship_with_applicant == 'Spouse' ? 'selected' : '' }}>
                                                                        Spouse</option>
                                                                    <option value="Parent"
                                                                        {{ $applicant->relationship_with_applicant == 'Parent' ? 'selected' : '' }}>
                                                                        Parent</option>
                                                                    <option value="Sibling"
                                                                        {{ $applicant->relationship_with_applicant == 'Sibling' ? 'selected' : '' }}>
                                                                        Sibling</option>
                                                                    <option value="Child"
                                                                        {{ $applicant->relationship_with_applicant == 'Child' ? 'selected' : '' }}>
                                                                        Child</option>
                                                                    <option value="Other"
                                                                        {{ $applicant->relationship_with_applicant == 'Other' ? 'selected' : '' }}>
                                                                        Other</option>
                                                                    <!-- Add more options as needed -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="dob{{ $index + 1 }}">Date of
                                                                    Birth</label>
                                                                <input type="date" class="form-control"
                                                                    id="dob{{ $index + 1 }}" name="dob[]"
                                                                    value="{{ $applicant->dob }}" required>
                                                            </div>
                                                        </div>
                                                        <!-- Include other fields for each applicant similarly -->
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="submit" class="btn btn-primary">Update Applicants</button>
                                    <button type="button" class="addApplicantBtn btn btn-secondary">Add
                                        Applicant</button>
                                </form>


                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingFour">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapseFour"
                                        aria-expanded="false" aria-controls="flush-collapseTwo">
                                        Prebooking Details
                                    </button>
                                </h2>
                                <div id="flush-collapseFour" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
                                    <form action="{{ route('prebooking.update', ['id' => $details->id]) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="form-group">
                                            <label for="plot_area" class="d-block">Plot Area (KH. CH. SFT) <span
                                                    style="color:#FF0000;"> *</span></label><br>
                                            <div class="row">
                                                <!-- Inputs for Plot Area -->
                                                <div class="col-md-4">
                                                    <label for="plot_input_kh">KH</label>
                                                    <input type="number" step="0.01" name="plot_input_kh"
                                                        class="form-control" value="{{ $details->plot_input_kh }}"
                                                        required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="plot_input_ch">CH</label>
                                                    <input type="number" step="0.01" name="plot_input_ch"
                                                        class="form-control" value="{{ $details->plot_input_ch }}"
                                                        required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="plot_input_sft">SFT</label>
                                                    <input type="number" step="0.01" name="plot_input_sft"
                                                        class="form-control" value="{{ $details->plot_input_sft }}"
                                                        required>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Other Input Fields -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="plot_area_kh" style="margin-top: 11px">Plot Area in KH
                                                        <span style="color:#FF0000;"> *</span></label>
                                                    <input type="number" step="0.01" name="plot_area_kh"
                                                        class="form-control" value="{{ $details->plot_area_kh }}"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="plot_width" style="margin-top: 11px">Plot Width <span
                                                            style="color:#FF0000;"> *</span></label>
                                                    <input type="number" step="0.01" name="plot_width"
                                                        class="form-control" value="{{ $details->plot_width }}"
                                                        required>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="plot_length" style="margin-top: 11px">Plot Length
                                                        <span style="color:#FF0000;"> *</span></label>
                                                    <input type="number" step="0.01" name="plot_length"
                                                        class="form-control" value="{{ $details->plot_length }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="plot_type" style="margin-top: 11px">Plot Type <span
                                                            style="color:#FF0000;"> *</span></label>
                                                    <select name="plot_type" class="form-control">
                                                        <option value="Residential"
                                                            {{ $details->plot_type === 'Residential' ? 'selected' : '' }}>
                                                            Residential</option>
                                                        <option value="Commercial"
                                                            {{ $details->plot_type === 'Commercial' ? 'selected' : '' }}>
                                                            Commercial</option>
                                                    </select>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="rate_per_kh" style="margin-top: 11px">Rate per KH
                                                        <span style="color:#FF0000;"> *</span></label>
                                                    <input type="number" step="0.01" name="rate_per_kh"
                                                        class="form-control"
                                                        value = "{{ $details->rate_per_kh }}"required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="total_value" style="margin-top: 11px">Total Value
                                                        <span style="color:#FF0000;"> *</span></label>
                                                    <input type="number" step="0.01" name="total_value"
                                                        class="form-control" value = "{{ $details->total_value }}"
                                                        readonly>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="discount_amount" style="margin-top: 11px">Discount
                                                        Amount <span style="color:#FF0000;"> *</span></label>
                                                    <input type="number" step="0.01" name="discount_amount"
                                                        class="form-control" value ="{{ $details->discount_amount }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="net_value" style="margin-top: 11px">Net Value <span
                                                            style="color:#FF0000;"> *</span></label>
                                                    <input type="number" step="0.01" name="net_value"
                                                        class="form-control" value ="{{ $details->net_value }}"
                                                        readonly>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="locking_amount" style="margin-top: 11px">Locking
                                                        Amount <span style="color:#FF0000;"> *</span></label>
                                                    <input type="number" min="50000" name="locking_amount"
                                                        class="form-control" value ="{{ $details->locking_amount }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="agent_commission" style="margin-top: 11px">Agent
                                                        Commission (%) <span style="color:#FF0000;"> *</span></label>
                                                    <input type="number" step="0.01" name="agent_commission"
                                                        class="form-control" required id="agentCommissionInput"
                                                        max="{{ $details->agent_commission }}"
                                                        value="{{ $details->agent_commission }}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="payment_type" style="margin-top: 11px">Payment
                                                            Type
                                                            <span style="color:#FF0000;"> *</span></label>
                                                        <select name="payment_type" class="form-control form-select"
                                                            id="paymentType" required>
                                                            <option value="cash"
                                                                {{ $details->payment_type === 'cash' ? 'selected' : '' }}>
                                                                Cash</option>
                                                            <option value="cheque"
                                                                {{ $details->payment_type === 'cheque' ? 'selected' : '' }}>
                                                                Cheque</option>
                                                            <option value="UPI"
                                                                {{ $details->payment_type === 'UPI' ? 'selected' : '' }}>
                                                                UPI</option>
                                                            <option value="online"
                                                                {{ $details->payment_type === 'online' ? 'selected' : '' }}>
                                                                Online</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group" id="transactionIdField"
                                                        style="{{ $details->payment_type === 'cash' ? 'display:none;' : '' }}">
                                                        <label for="transaction_id"
                                                            style="margin-top: 11px">Transaction ID
                                                            <span style="color:#FF0000;"> *</span></label>
                                                        <input type="text" name="transaction_id"
                                                            class="form-control"
                                                            value="{{ $details->transaction_id }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" id="chequeDetailsRow" style="display: none;">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="cheque_date"  style="margin-top: 11px">Cheque Date:</label>
                                                            <input type="date" name="cheque_date" class="form-control" value="{{ $details->cheque_date }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="bank_branch_name"  style="margin-top: 11px">Bank Branch Name:</label>
                                                        <input type="text" name="bank_branch_name" class="form-control" value="{{ $details->bank_branch_name }}">
                                                    </div>
                                                </div>
                                            </div>
                                    
                                        <!-- Add Submit Button -->
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </form>
                                </div>
                            </div>
                        </div>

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
@include('includes.admin.footer')
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script>
    document.getElementById('sub_company').addEventListener('change', function() {
        let subCompanyId = this.value;
        let propertySelect = document.getElementById('property');

        if (subCompanyId) {
            fetch("{{ route('get.property.details') }}?sub_company_id=" + subCompanyId)
                .then(response => response.json())
                .then(data => {
                    propertySelect.innerHTML = "<option value=''>Select Property</option>";

                    data.forEach(property => {
                        propertySelect.innerHTML +=
                            `<option value='${property.id}'>${property.property_name}</option>`;
                    });
                })
                .catch(error => console.error('Error:', error));
        }
    });
    document.getElementById('property').addEventListener('change', function() {
        let propertyId = this.value;

        if (propertyId) {
            fetch(`{{ route('get.property.plot.details') }}?property_id=${propertyId}`)
                .then(response => response.json())
                .then(data => {
                    let plotSelect = document.getElementById('plot');
                    let propertyDetailsContainer = document.getElementById('property_details');

                    // Clear previous content
                    propertyDetailsContainer.innerHTML = "";

                    // Append new content for the selected property
                    propertyDetailsContainer.innerHTML += `
                    <p>Block Number: ${data.property.block_no}</p>
                    <p>Property Name: ${data.property.property_name}</p>
                    <img src="${data.property.blueprint_image}" 
                    alt="Blueprint Image" 
                    style="width: 300px; height: 200px;">
                `;

                    plotSelect.innerHTML = "<option value=''>Select Plot</option>";
                    data.plots.forEach(plot => {
                        plotSelect.innerHTML +=
                            `<option value='${plot.plot_id}'>${plot.plot_no}</option>`;
                    });
                })
                .catch(error => console.error('Error:', error));
        }
    });
</script>
<script>
    const sftPerKh = 720;
    const sftPerCh = 45;

    const inputKh = document.querySelector('input[name="plot_input_kh"]');
    const inputCh = document.querySelector('input[name="plot_input_ch"]');
    const inputSft = document.querySelector('input[name="plot_input_sft"]');
    const inputAreaKh = document.querySelector('input[name="plot_area_kh"]');
    const inputRatePerKh = document.querySelector('input[name="rate_per_kh"]');
    const inputTotalValue = document.querySelector('input[name="total_value"]');
    const inputDiscountAmount = document.querySelector('input[name="discount_amount"]');
    const inputNetValue = document.querySelector('input[name="net_value"]');
    const agentCommission = parseFloat("{{ $details->agent_commission }}");

    // Function to recalculate values and update inputs
    function updateInputs() {
        const kh = parseFloat(inputKh.value) || 0;
        const ch = parseFloat(inputCh.value) || 0;
        const sft = parseFloat(inputSft.value) || 0;

        const totalSft = (kh * sftPerKh) + (ch * sftPerCh) + sft;
        inputAreaKh.value = (totalSft / sftPerKh).toFixed(2);

        const ratePerKh = parseFloat(inputRatePerKh.value) || 0;
        const plotArea = parseFloat(inputAreaKh.value) || 0;
        const totalValue = ratePerKh * plotArea;
        inputTotalValue.value = totalValue.toFixed(2);

        const discountAmount = parseFloat(inputDiscountAmount.value) || 0;
        const maxDiscount = (totalValue * agentCommission) / 100;

        // Check if the discount exceeds the maximum allowable
        if (discountAmount > maxDiscount) {
            inputDiscountAmount.value = maxDiscount.toFixed(2);
            alert('Discount exceeds the maximum allowable amount!');
        }

        // Update Net Value after considering the discount
        inputNetValue.value = (totalValue - inputDiscountAmount.value).toFixed(2);
    }

    // Listen to input events on each input field
    inputKh.addEventListener('input', updateInputs);
    inputCh.addEventListener('input', updateInputs);
    inputSft.addEventListener('input', updateInputs);
    inputRatePerKh.addEventListener('input', updateInputs);
    inputDiscountAmount.addEventListener('input', updateInputs);

    // Calculate initially on page load
    updateInputs();
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        let nextApplicantNumber = {{ count($applicants) }} + 1;

        $('.addApplicantBtn').click(function() {
            const newApplicantHtml = `
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Applicant ${nextApplicantNumber}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="applicant_name${nextApplicantNumber}">Applicant Name</label>
                                    <input type="text" class="form-control" id="applicant_name${nextApplicantNumber}" name="applicant_name[]" value="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gurdian_type${nextApplicantNumber}">Guardian Type </label>
                                    <select class="form-control" id="gurdian_type${nextApplicantNumber}" name="gurdian_type[]" required>
                                        <option value="S/O">S/O</option>
                                        <option value="D/O">D/O</option>
                                        <option value="W/O">W/O</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gurdian_name${nextApplicantNumber}">Guardian Name </label>
                                    <input type="text" class="form-control" id="gurdian_name${nextApplicantNumber}" name="gurdian_name[]" value="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="occupation${nextApplicantNumber}">Occupation</label>
                                    <input type="text" class="form-control" id="occupation${nextApplicantNumber}" name="occupation[]" value="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
    <label for="by_faith${nextApplicantNumber}">Religion</label>
    <select class="form-control form-select" id="by_faith${nextApplicantNumber}" name="by_faith[]" required>
        <option value="" disabled selected>Select Religion</option>
        <option value="Hindu">Hindu</option>
        <option value="Muslim">Muslim</option>
        <option value="Christian">Christian</option>
        <option value="Sikh">Sikh</option>
        <option value="Jain">Jain</option>
        <option value="Other">Other</option>
        <!-- Add more options as needed -->
    </select>
</div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nationality${nextApplicantNumber}">Nationality</label>
                                    <input type="text" class="form-control" id="nationality${nextApplicantNumber}" name="nationality[]" value="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nominee_name${nextApplicantNumber}">Nominee Name</label>
                                    <input type="text" class="form-control" id="nominee_name${nextApplicantNumber}" name="nominee_name[]" value="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
    <label for="relationship_with_applicant${nextApplicantNumber}">Relationship with Applicant</label>
    <select class="form-control form-select" id="relationship_with_applicant${nextApplicantNumber}" name="relationship_with_applicant[]" required>
        <option value="" disabled selected>Select Relationship</option>
        <option value="Spouse">Spouse</option>
        <option value="Parent">Parent</option>
        <option value="Sibling">Sibling</option>
        <option value="Child">Child</option>
        <option value="Other">Other</option>
        <!-- Add more options as needed -->
    </select>
</div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dob${nextApplicantNumber}">Date of Birth</label>
                                    <input type="date" class="form-control" id="dob${nextApplicantNumber}" name="dob[]" value="" required>
                                </div>
                            </div>
                            <!-- Include other fields for each new applicant similarly -->
                        </div>
                    </div>
                    <button type="button" class="removeApplicantBtn" data-applicant-id="new" style="display: block; margin: auto;margin-bottom: 10px; background-color: red; color: white; border: none; border-radius: 5px; padding: 4px 8px; cursor: pointer;">Remove</button>

                </div>
            `;

            $('#applicantsContainer').append(newApplicantHtml);
            nextApplicantNumber++;
        });

        $(document).on('click', '.removeApplicantBtn', function() {
            if ($(this).data('applicant-id') === 'new') {
                $(this).closest('.card').remove();
            }
        });
    });
</script>
<script>
    $(document).ready(function () {
        // Initially hide the Cheque Details row
        $("#chequeDetailsRow").hide();

        // Show/hide the Cheque Details row based on the selected payment type
        $('#paymentType').change(function () {
            $("#chequeDetailsRow").hide();
            var transactionIdField = $('#transactionIdField');
            if ($(this).val() === 'cash') {
                transactionIdField.hide();
            } else if ($(this).val() === 'cheque') {
                transactionIdField.hide();
                $('#transactionIdField').show();
                $("#chequeDetailsRow").show();
            } else {
                transactionIdField.show();
            }
        });

        // Trigger change event on page load
        $('#paymentType').trigger('change');
    });
</script>

