@include('includes.admin.header')

@include('includes.admin.sidebar')

<main id="main" class="main">



    <div class="pagetitle">

        <h1>Land Purchase </h1>
        <nav>

            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="#">Admin</a></li>

                <li class="breadcrumb-item active">Land Purchase</li>

            </ol>

        </nav>
        @if (session('title') === 'Buy Agent'||session('title') === 'Employee')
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
                    <div class="alert alert-success"> {{ session('message') }} </div>
                @endif
            </div>
            <form method="POST" action="{{ route('land-purchases.update.user', $landPurchase->id) }}" class="card p-3">
                @csrf
                @method('PUT')

                <!-- Agent ID (You can show agent's name here) -->
                <div class="row" style='margin-top:10px'>
                    <div class="col-md-6">
                        <div class="form-group">
                    <label for="agent_id">Agent <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" value="{{ $landPurchase->agent->name }}" disabled>
                        </div>
                    </div>

                <!-- Mouza -->
                <div class="col-md-6">
                <div class="form-group ">
                    <label for="mouza">Mouza <span class="text-danger">*</span></label>
                    <input type="text" name="mouza" class="form-control" value="{{ $landPurchase->mouza }}">
                    @error('mouza')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                </div>
                </div>

                <!-- Dag Number -->
                <div class="row" style='margin-top:10px'>
                    <div class="col-md-6">
                <div class="form-group ">
                    <label for="dag_no">Dag Number <span class="text-danger">*</span></label>
                    <input type="text" name="dag_no" class="form-control" value="{{ $landPurchase->dag_no }}">
                    @error('dag_no')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                    </div>
                <!-- Nature (Dropdown or Text) -->
                <div class="col-md-6">
                <div class="form-group ">
                    <label for="nature">Nature <span class="text-danger">*</span></label>
                    <select name="nature" class="form-control">
                        <option value="sali" {{ $landPurchase->nature === 'sali' ? 'selected' : '' }}>Sali</option>
                        <option value="danga" {{ $landPurchase->nature === 'danga' ? 'selected' : '' }}>Danga</option>
                    </select>
                    @error('nature')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                </div>
                </div>

                <!-- Total Area -->
                <div class="row" style='margin-top:10px'>
                    <div class="col-md-6">
                <div class="form-group ">
                    <label for="total_area">Total Area <span class="text-danger">*</span></label>
                    <input type="text" name="total_area" class="form-control"
                        value="{{ $landPurchase->total_area }}">
                    @error('total_area')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                    </div>

                <!-- Khatian Number -->
                <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="khatian_no">Khatian Number <span class="text-danger">*</span></label>
                    <input type="text" name="khatian_no" class="form-control"
                        value="{{ $landPurchase->khatian_no }}">
                    @error('khatian_no')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                </div>
                </div>
                <!-- Owner Name -->
                <div class="row" style='margin-top:10px'>
                    <div class="col-md-6">
                <div class="form-group ">
                    <label for="owner_name">Owner Name <span class="text-danger">*</span></label>
                    <input type="text" name="owner_name" class="form-control"
                        value="{{ $landPurchase->owner_name }}">
                    @error('owner_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                    </div>
                <!-- Owner Father's Name -->
                <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="owner_father">Owner Father's Name <span class="text-danger">*</span></label>
                    <input type="text" name="owner_father" class="form-control"
                        value="{{ $landPurchase->owner_father }}">
                    @error('owner_father')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                </div>
            </div>
            <div class="row" style='margin-top:10px'>
                <div class="col-md-6">
            <div class="form-group ">
                    <label for="share">Share <span class="text-danger">*</span></label>
                    <input type="text" name="share" class="form-control" value="{{ $landPurchase->share }}">
                    @error('share')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                </div>
            </div>
            <div style="display: flex; justify-content: center; margin-top: 14px;">
                <button type="submit" value="submit" style="border: 0px; padding: 10px; width: 120px; border-radius: 5px; background-color: navy; color: white;">
                    Submit
                </button>
            </div>
            </form>
        @endif

        @if (session('is_admin') == 1||session('title') === 'Employee'||session('title') === 'Manager')
            <!-- Container for the accordion -->
            <div class="accordion" id="dataAccordion">
                <div class="card">
                    <div class="card-header" id="dataHeading">
                        <h2 class="mb-0">
                            <button class="btn btn-primary" type="button" data-toggle="collapse"
                                data-target="#dataDisplay">
                                Purchase Details by Buyer Agent
                            </button>
                        </h2>
                    </div>
                    <div id="dataDisplay" class="collapse" aria-labelledby="dataHeading" data-parent="#dataAccordion">
                        <div class="card-body">
                            <!-- Display your data here -->
                            <p>Mouza: {{ $landPurchase->mouza }}</p>
                            <p>Dag Number: {{ $landPurchase->dag_no }}</p>
                            <p>Nature: {{ $landPurchase->nature }}</p>
                            <p>Total Area: {{ $landPurchase->total_area }}</p>
                            <p>Share : {{ $landPurchase->share }}</p>
                            <p>Actual Area : {{ $landPurchase->actual_area }}</p>
                            <p>Khatian Number: {{ $landPurchase->khatian_no }}</p>
                            <p>Owner Name: {{ $landPurchase->owner_name }}</p>
                            <p>Owner Father's Name: {{ $landPurchase->owner_father }}</p>

                            <!-- Add more data fields as needed -->
                        </div>
                    </div>
                </div>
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
                    <div class="alert alert-success"> {{ session('message') }} </div>
                @endif
            </div>
            <form method="POST" action="{{ route('land-purchases.update', $landPurchase->id) }}" class="card p-3">
                @csrf
                @method('PUT')
                <div class="form-group mb-3">
                    <label for="agent_id">Agent</label>
                    <input type="text" class="form-control" value="{{ $landPurchase->agent->name }}" disabled>
                </div>
                <div class="form-group mb-3">
                    <label for="company_id">Sub-Company <span class="text-danger">*</span></label>
                    <select name="company_id" class="form-control" required>
                        <option value="">Select Sub-Company</option>
                        @foreach ($subCompanies as $subCompany)
                            <option value="{{ $subCompany->id }}" @if ($subCompany->id == $landPurchase->company_id) selected @endif>
                                {{ $subCompany->name }}
                                <!-- Replace 'name' with the actual column name for sub-company names -->
                            </option>
                        @endforeach
                    </select>
                </div>
                <!-- Dead Number -->
                <div class="form-group mb-3">
                    <label for="dead_no">Deed Number <span class="text-danger">*</span></label>
                    <input type="text" name="dead_no" class="form-control" value="{{ $landPurchase->dead_no }}">
                    @error('dead_no')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <!-- Actual Area -->
                <div class="form-group mb-3">
                    <label for="actual_area">Actual Area (in Decimal) <span class="text-danger">*</span></label>
                    <input type="text" name="actual_area" id="actual_area" class="form-control"
                        value="{{ $landPurchase->actual_area }}" readonly>
                    @error('actual_area')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Purchase Area -->
                <div class="form-group mb-3">
                    <label for="purchase_area">Power Area/Purchase Area (in Decimal) <span class="text-danger">*</span></label>
                    <input type="text" name="purchase_area" id="purchase_area" class="form-control"
                        value="{{ $landPurchase->purchase_area }}">
                    @error('purchase_area')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="rest_after_purchase_area">Rest After Power Area/Purchase Area (in Decimal) <span
                            class="text-danger">*</span></label>
                    <input type="text" name="rest_after_purchase_area" id="rest_after_purchase_area"
                        class="form-control" value="{{ $landPurchase->rest_after_purchase_area }}" readonly>
                    @error('rest_after_purchase_area')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Rest After Sell Area -->
                <div class="form-group mb-3">
                    <label for="rest_after_sell_area">Rest After Sell Area (in Decimal) <span class="text-danger">*</span></label>
                    <input type="text" name="rest_after_sell_area" id="rest_after_sell_area" class="form-control"
                        value="{{ $landPurchase->rest_after_sell_area }}" readonly>
                    @error('rest_after_sell_area')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>



                <!-- Land Total Value -->
                <div class="form-group mb-3">
                    <label for="land_total_value">Land Total Value (in Rupee) <span class="text-danger">*</span></label>
                    <input type="text" name="land_total_value" class="form-control"
                        value="{{ $landPurchase->land_total_value }}">
                    @error('land_total_value')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status (Dropdown to update status) -->
                <div class="form-group mb-3">
                    <label for="status">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-control">
                        @foreach ($statusOptions as $statusOption)
                            <option value="{{ $statusOption }}"
                                {{ $landPurchase->status === $statusOption ? 'selected' : '' }}>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
            <!-- Button to trigger the modal -->


    </div><!-- End Page Title -->


    <!-- Modal for adding Waris details -->
    <div class="modal fade" id="addWarisModal" tabindex="-1" role="dialog" aria-labelledby="addWarisModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addWarisModalLabel">Add Waris Details</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <form action="{{ route('land-purchase.addwaris', ['id' => $landPurchase->id]) }}" method="POST">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="waris_father">Waris Father's Name <span class="text-danger">*</span></label>
                            <input type="text" name="waris_father" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="waris_name">Waris Name <span class="text-danger">*</span></label>
                            <input type="text" name="waris_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="address">Address <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone:</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add Waris</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- The Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('payment.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="paymentModalLabel">Add Payment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Payment Form Fields -->
                        <div class="mb-3">
                            <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="amount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="payment_mode" class="form-label">Payment Mode <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="payment_mode" name="payment_mode" required>
                                <option value="cash">Cash</option>
                                <option value="cheque">Cheque</option>
                                <option value="upi">UPI</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                        <div class="mb-3" id="transaction_id_container" style="display: none;">
                            <label for="transaction_id" class="form-label">Transaction ID <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="transaction_id" name="transaction_id">
                        </div>
                        <div class="mb-3" id="chequeDetailsContainer" style="display: none;">
                            <label for="cheque_date" class="form-label">Cheque Date:</label>
                            <input type="date" class="form-control" id="cheque_date" name="cheque_date">
                        </div>
                        <div class="mb-3" id="bank_branch_name_container" style="display: none;">
                            <label for="bank_branch_name" class="form-label">Bank Branch Name:</label>
                            <input type="text" class="form-control" id="bank_branch_name"
                                name="bank_branch_name">
                        </div>
                        <div class="mb-3">
                            <label for="remark" class="form-label">Remark <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="remark" name="remark" rows="3"></textarea>
                        </div>
                        <!-- Land ID (hidden input) -->
                        <input type="hidden" name="land_id" value="{{ $landPurchase->id }}">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add Payment</button>
                    </div>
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
    <div class="card p-3">
        <section>
            <div class="row">
                <div class="col-md-6">
                    <h2>Waris Details</h2>
                </div>
                <div class="col-md-6 text-end">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addWarisModal">
                        Add Waris
                    </button>
                </div>
            </div>



            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Waris Father</th>
                        <th>Waris Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($landPurchase->warisDetails as $waris)
                        <tr>
                            <td>{{ $waris->waris_father }}</td>
                            <td>{{ $waris->waris_name }}</td>
                            <td>{{ $waris->address }}</td>
                            <td>{{ $waris->phone ?? 'N/A' }}</td>
                            <td>
                                <form action="{{ route('land-purchases.delete-waris', ['id' => $waris->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger"
                                        onclick="return confirm('Are you sure you want to delete?')"><i
                                            class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
    <div class="card p-3">
        <section>
            <!-- Button to trigger the modal -->
            <div class="row">
                <div class="col-md-6">
                    <h2>Payment Details</h2>
                </div>
                <div class="col-md-6 text-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#paymentModal">
                        Add Payment
                    </button>
                </div>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Payment Mode</th>
                        <th>Transaction ID</th>
                        <th>Cheque Date</th>
                        <th>Bank Branch</th>
                        <th>Remark</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $payment->date
                            ? \Carbon\Carbon::parse($payment->date)->format('jS M,Y')
                                : 'N/A' }}</td>
                            <td>{{ $payment->amount }}</td>
                            <td>{{ $payment->payment_mode }}</td>
                            <td>{{ $payment->payment_proof ?? 'N/A' }}</td>
                            <td>{{ $payment->cheque_date
                                ? \Carbon\Carbon::parse($payment->cheque_date)->format('jS M,
                                                        Y')
                                : 'N/A' }}
                            </td>
                            <td>{{ $payment->bank_branch_name ?? 'N/A' }}</td>
                            <td>{{ $payment->remark ?? 'N/A' }}</td>
                            <td>
                                <!-- Add a form to delete payments -->
                                <form action="{{ route('payment.delete', ['id' => $payment->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger"
                                        onclick="return confirm('Are you sure you want to delete?')"><i
                                            class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
    @endif
</main><!-- End #main -->





<!-- ======= Footer ======= -->
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include Bootstrap JS -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const actualAreaInput = document.getElementById('actual_area');
        const purchaseAreaInput = document.getElementById('purchase_area');
        const restAfterPurchaseAreaInput = document.getElementById('rest_after_purchase_area');

        function updateRestAfterPurchaseArea() {
            const actualArea = parseFloat(actualAreaInput.value) || 0;
            const purchaseArea = parseFloat(purchaseAreaInput.value) || 0;

            // Calculate the rest after purchase area
            const restAfterPurchaseArea = actualArea - purchaseArea;

            // Update the corresponding input field
            restAfterPurchaseAreaInput.value = restAfterPurchaseArea.toFixed(2);
        }

        // Initial update
        updateRestAfterPurchaseArea();
        //Event Lisners
        actualAreaInput.addEventListener('input', updateRestAfterPurchaseArea);
        purchaseAreaInput.addEventListener('input', updateRestAfterPurchaseArea);
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const purchaseAreaInput = document.getElementById('purchase_area');
        const restAfterSellAreaInput = document.getElementById('rest_after_sell_area');
        const initialValue = parseFloat("{{ $landPurchase->rest_after_sell_area }}") || null;
        const initialPurchase = parseFloat("{{ $landPurchase->purchase_area }}");

        function updateRestAfterSellArea() {
            const purchaseArea = parseFloat(purchaseAreaInput.value) || 0;
            const change = purchaseArea - initialPurchase;

            // Check if a specific value is set
            const isSpecificValueSet = initialValue !== null;

            // Set the initial value if it exists
            if (!isSpecificValueSet) {
                restAfterSellAreaInput.value = purchaseArea.toFixed(2);
            } else {
                // Dynamically update based on the change in purchase area
                restAfterSellAreaInput.value = (change + initialValue).toFixed(2);
            }
        }

        // Set the initial value if it exists
        updateRestAfterSellArea();

        // Add event listener to update the rest after sell area when purchase area changes
        purchaseAreaInput.addEventListener('input', updateRestAfterSellArea);
    });
</script>
<script>
    $(document).ready(function() {
        $('#openWarisModal').click(function() {
            $('#addWarisModal').modal('show');
        });
        docume nt.querySelector('.btn-close').addEventListener('click', function() {
            // Find the modal that contains the button and close it
            var modal = this.closest('.modal');
            if (modal) {
                $(modal).modal('hide');
            }
        });

    });
    $(document).ready(function() {
        // Handle opening th e "Add Payment" modal
        $('#openPaymentModal').click(function() {
            $('#paymentModal').modal('show');
        });

        // Handle closing th e "Add Payment" modal
        $('#closePaymentModal').click(function() {
            $('#paymentModal').modal('hide');
        });
    });

    function confirmDelete() {
        if (confirm("Are you sure you want to delete this item?")) {
            // If the user confirms, proceed with the deletion
            ment.getElementById("deleteForm").submit();
        }
    }
</script>
<script>
    $(document).ready(function() {
        // Initially hide the Transaction ID, Cheque Date, and Bank Branch Name fields
        $("#transaction_id_container, #chequeDetailsContainer, #bank_branch_name_container").hide();

        // Show/hide fields based on the selected payment mode
        $('#payment_mode').change(function() {
            var selectedPaymentMode = $(this).val();

            // Hide all fields initially
            $("#transaction_id_container, #chequeDetailsContainer, #bank_branch_name_container").hide();

            // Show/hide fields based on the selected payment mode
            if (selectedPaymentMode === 'cash') {
                $("#transaction_id_container").hide();
                $("#chequeDetailsContainer, #bank_branch_name_container").hide();
            } else if (selectedPaymentMode === 'cheque') {
                $("#transaction_id_container, #chequeDetailsContainer, #bank_branch_name_container")
                    .show();
            } else {
                $("#transaction_id_container").show();
            }
        });

        // Trigger change event on page load
        $('#payment_mode').trigger('change');
    });
</script>
@include('includes.admin.footer')
