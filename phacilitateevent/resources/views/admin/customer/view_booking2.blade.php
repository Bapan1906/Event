@include('includes.admin.header')
@include('includes.admin.sidebar')


<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
<style>
    .accordion {
        background-color: #eee;
        color: #444;
        /*color: #FFF;*/
        cursor: pointer;
        padding: 18px;
        width: 100%;
        border: none;
        text-align: left;
        outline: none;
        font-size: 15px;
        transition: 0.4s;
    }

    .active,
    .accordion:hover {
        background-color: #ccc;
        /*background-color:#0d6efd;*/
    }

    .panel {
        padding: 0 18px;
        display: none;
        background-color: white;
        overflow: hidden;
    }
</style>

<main id="main" class="main">

    <div class="pagetitle">
    <h1>Booking View {{ str_replace('_', '-', $otherPlotDetails['status']) }} </h1>


        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Booking</a></li>
                <li class="breadcrumb-item active1">Edit</li>
            </ol>
        </nav>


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
                        <!-- <h5 class="card-title">Sale-a-Property/Prebooking list</h5> -->

                        <!-- Table with stripped rows -->
                        <button class="accordion">Payment Information</button>
                        <div class="panel" style="margin-top: 15px; display: block;">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Rate per Katha:</strong>
                                            @if ($otherPlotDetails['rate_per_kh'] != '')
                                            <i class="fa fa-inr" aria-hidden="true"></i>{{
                                            $otherPlotDetails['rate_per_kh'] }}
                                            @else
                                            Nill
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong> Total Plot Value: </strong>
                                            @if ($otherPlotDetails['plot_total_value'] != '')
                                            <i class="fa fa-inr" aria-hidden="true"></i>{{
                                            $otherPlotDetails['plot_total_value'] }}
                                            @else
                                            Nill
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Payment Type:</strong>
                                            @if ($otherPlotDetails['payment_type'] != '')
                                            {{ $otherPlotDetails['payment_type'] }}
                                            @else
                                            Nill
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong>Agent Discount Amount: </strong>
                                            @if ($otherPlotDetails['discount_amount'] != '')
                                            <i class="fa fa-inr" aria-hidden="true"></i>{{
                                            $otherPlotDetails['discount_amount'] }}
                                            @else
                                            Nill
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Locking Amount: </strong>
                                            @if ($otherPlotDetails['locking_amount'] != '')
                                            <i class="fa fa-inr" aria-hidden="true"></i>{{
                                            $otherPlotDetails['locking_amount'] }}
                                            @else
                                            Nill
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong> Transaction ID:</strong>
                                            @if ($otherPlotDetails['transaction_id'] != '')
                                            {{ $otherPlotDetails['transaction_id'] }}
                                            @else
                                            Nill
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p>
                                            <strong>Booking Amount: </strong>
                                            <i class="fa fa-inr" aria-hidden="true"></i>{{
                                            $additionalData->booking_amount ?? 'Nill' }}
                                        </p>

                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong>Booking Transaction ID:</strong>
                                            {{ $additionalData->booking_transaction_id ?? 'Nill' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Installment Duration: </strong>
                                            {{ $additionalData->installment_duration ?? 'Nill' }}
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong>Special Discount:</strong>
                                            {{ $additionalData->special_discount ?? 'Nill' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Net Amount:</strong>
                                            <span style="font-size: 24px;"><i class="fa fa-inr"
                                                    aria-hidden="true"></i>{{ $additionalData->net_booking_amount ??
                                                $otherPlotDetails['net_value'] - $otherPlotDetails['locking_amount'] }}

                                    </div>
                                </div>
                                <div class="container">
                                    <div class="row">

                                        @if (request()->session()->get('role_id') ==
                                        '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe' && $otherPlotDetails['status'] ==
                                        'On_Going')
                                        <div class="col-md-4">
                                            <button class="btn btn-primary" data-toggle="modal"
                                                data-target="#customerPaymentModal" {{ $additionalData &&
                                                $additionalData->booking_amount !== null ? 'disabled' : '' }}>
                                                Add Booking Amount and Installment Details
                                            </button>

                                        </div>
                                        @endif

                                        @if (request()->session()->get('role_id') ==
                                        '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe' && $otherPlotDetails['status'] ==
                                        'On_Going')
                                        <div class="col-md-4">
                                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                                data-target="#installmentModal" {{ $additionalData &&
                                                $additionalData->booking_amount !== null ? '' : 'disabled' }}>
                                                Edit Booking Amount and Installment Details
                                            </button>

                                        </div>
                                        @endif



                                        @if ((request()->session()->get('role_id') ==
                                        '92d4e506-586b-11ee-b0ba-505bc2e0fcfe'|| request()->session()->get('role_id') == 'a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe' ||
                                        request()->session()->get('role_id') == '8d04c145-586e-11ee-b0ba-505bc2e0fcfe') &&
                                        $additionalData &&
                                        $additionalData->isfullpaid == 0 &&
                                        $additionalData->special_discount == null &&
                                        $otherPlotDetails['status'] == 'On_Review')
                                        <div class="col-md-4">
                                            <button class="btn btn-info" data-toggle="modal"
                                                data-target="#bookingTransactionModal">Add Special Discount</button>
                                        </div>
                                        @endif




                                    </div>
                                </div>




                                <div class="modal fade" id="installmentModal" tabindex="-1" role="dialog"
                                    aria-labelledby="installmentModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="installmentModalLabel">Update
                                                    Installment Duration</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <p>
                                                            <strong>Net Amount:</strong>
                                                            <i class="fa fa-inr" aria-hidden="true"></i>
                                                            {{ $otherPlotDetails['net_value'] -
                                                            $otherPlotDetails['locking_amount'] }}
                                                        </p>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <p>
                                                            <strong>Remaining Amount:</strong>
                                                            <i class="fa fa-inr" aria-hidden="true"></i>
                                                            <span id="remainingAmount">{{
                                                                $additionalData->remaining_amount ?? 'Nill' }}</span>
                                                        </p>
                                                    </div>
                                                </div>


                                                <form method="POST" action="{{ route('update.installment.duration', $bookingId) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                
                                                    <div class="form-group">
                                                        <label for="installment_duration">Installment Duration:</label>
                                                        <select name="installment_duration" class="form-control" required>
                                                        <option value="no_emi" {{ optional($additionalData)->
                                                                installment_duration === 'no_emi' ? 'selected' : '' }}>
                                                                No EMI
                                                            </option>
                                                            <option value="3" {{ optional($additionalData)->
                                                                installment_duration === '3' ? 'selected' : '' }}>
                                                                3 Months
                                                            </option>
                                                            <option value="6" {{ optional($additionalData)->
                                                                installment_duration === '6' ? 'selected' : '' }}>
                                                                6 Months
                                                            </option>
                                                            <option value="8" {{ optional($additionalData)->
                                                                installment_duration === '8' ? 'selected' : '' }}>
                                                                8 Months
                                                            </option>
                                                            <option value="12" {{ optional($additionalData)->
                                                                installment_duration === '12' ? 'selected' : '' }}>
                                                                12 Months
                                                            </option>
                                                        </select>
                                                    </div>
                                                
                                                    <div class="form-group">
                                                        <label for="booking_amount">Booking Amount:</label>
                                                        <input type="number" name="booking_amount" class="form-control" id="booking_amount"
                                                            value="{{ optional($additionalData)->booking_amount }}" required>
                                                    </div>
                                                
                                                    <div class="form-group">
                                                        <label for="payment_type">Payment Type:</label>
                                                        <select name="payment_type" id="payment_type_edit" class="form-control" required>
                                                        <option value="cash" {{ optional($additionalData)->
                                                                payment_type === 'cash' ? 'selected' : '' }}>
                                                                Cash
                                                            </option>
                                                            <option value="upi" {{ optional($additionalData)->
                                                                payment_type === 'upi' ? 'selected' : '' }}>
                                                                UPI
                                                            </option>
                                                            <option value="online" {{ optional($additionalData)->
                                                                payment_type === 'online' ? 'selected' : '' }}>
                                                                Online
                                                            </option>
                                                            <option value="cheque" {{ optional($additionalData)->
                                                                payment_type === 'cheque' ? 'selected' : '' }}>
                                                                Cheque
                                                            </option>
                                                        </select>
                                                    </div>
                                                
                                                    <div class="form-group">
                                                        <label for="transaction_id" id="transaction_id_edit_label">Booking Transaction ID:</label>
                                                        <input type="text" name="transaction_id" class="form-control" id="transaction_id_edit"
                                                            value="{{ optional($additionalData)->booking_transaction_id }}" required>
                                                    </div>
                                                
                                                   
                                                    <div class="form-group">
                                                        <label id="cheque_date_edit_label" for="cheque_date">Cheque Date:</label>
                                                        <input type="date" name="cheque_date" class="form-control" id="cheque_date_edit"
                                                            value="{{ optional($additionalData)->cheque_date }}">
                                                    </div>
                                                
                                                    <div class="form-group">
                                                        <label id="bank_branch_name_edit_label" for="bank_branch_name">Bank Branch Name:</label>
                                                        <input type="text" name="bank_branch_name" class="form-control" id="bank_branch_name_edit"
                                                            value="{{ optional($additionalData)->bank_branch_name }}">
                                                    </div>
                                                
                                                    <button type="submit" class="btn btn-primary" onclick="return validateAndUpdate();">Update</button>
                                                </form>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <button class="accordion">Customer Information</button>

                        <div class="panel" style="margin-top: 15px; display: block;">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Customer Name:</strong> {{ $customerDetails->full_name }}</p>
                                    </div>

                                    <div class="col-lg-6">
                                        <p><strong>Gurdian Name:</strong> {{ $customerDetails->gurdian_name }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Phone Number:</strong> {{ $customerDetails->phone_no }}</p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong>Email:</strong> {{ $customerDetails->email }}</p>
                                    </div>

                                </div>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Address:</strong> {{ $customerDetails->address }}</p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p><strong>Document:</strong> {{ $customerDetails->document_type }} Card
                                            [{{ $customerDetails->document_id }}]</p>
                                    </div>

                                </div>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Religion:</strong> {{ $customerDetails->by_faith }}</p>
                                    </div>

                                    <div class="col-lg-6">
                                        <p><strong>Nationality:</strong> {{ $customerDetails->nationality }} </p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Occupation:</strong> {{ $customerDetails->occupation }} </p>
                                    </div>

                                    <div class="col-lg-6">
                                        <p><strong>Date of Birth:</strong>
                                            @if ($customerDetails->dob == '0000-00-00')
                                            Nill
                                            @else
                                            {{ \Carbon\Carbon::parse($customerDetails->dob)->format('jS M, Y') }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <p><strong>Special Discount:</strong>
                                            {{ $additionalData->special_discount ?? 'nill' }}</p>
                                    </div>

                                </div>

                                <div class="col-lg-12 mt-3">
                                    <div class="button-container">

                                        @if (request()->session()->get('role_id') ==
                                        '92d4e506-586b-11ee-b0ba-505bc2e0fcfe'|| request()->session()->get('role_id')=='a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe'|| request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe')
                                        <button class="btn btn-success" onclick="toggleInstallmentTable()">Show
                                            Installment Details</button>
                                        @endif

                                    </div>
                                </div>
                                <div style='margin-top: 15px'>
                                    @if ($installmentTransactions->isEmpty())
                                    <p id="noInstallmentMessage">No installment details available.</p>
                                    @else
                                    <table id="installmentTable" class="table table-bordered" style="display: none;">
                                        <thead>
                                            <tr>
                                                <th scope="col">Installment Amount</th>
                                                <th scope="col">Payment Type</th>
                                                <th scope="col">Cheque Date</th>
                                                <th scope="col">Bank Branch</th>
                                                <th scope="col">EMI Date</th>
                                                <th scope="col">Payment Date</th>
                                                <th scope="col">Remarks</th>
                                                <th scope="col">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($installmentTransactions as $installment)
                                            <tr>
                                                <td>{{ $installment->installment_amount }}</td>
                                                <td>{{ $installment->payment_type ?? 'No payment information available'
                                                    }}
                                                </td>
                                                <td>{{ $installment->cheque_date
                                                    ? \Carbon\Carbon::parse($installment->cheque_date)->format('jS M,
                                                    Y')
                                                    : 'N/A' }}
                                                </td>
                                                <td>{{ $installment->bank_branch_name ?? 'N/A'
                                                 }}
                                                </td>
                                                <td>{{ $installment->payment_date
                                                    ? \Carbon\Carbon::parse($installment->payment_date)->format('jS M,
                                                    Y')
                                                    : 'Payment is due' }}
                                                </td>
                                                <td>{{ $installment->payment_update_date
                                                    ?
                                                    \Carbon\Carbon::parse($installment->payment_update_date)->format('jS
                                                    M, Y')
                                                    : 'Payment is due' }}
                                                </td>
                                                <td>{{ $installment->remark ?? 'No remarks available' }}</td>
                                                <td>
                                                    @if ($installment->status == 'unpaid')
                                                    <button class="btn btn-danger" data-toggle="modal"
                                                        data-target="#paymentModal{{ $installment->id }}">Unpaid</button>

                                                    <!-- Modal for unpaid installment -->
                                                    <div class="modal fade" id="paymentModal{{ $installment->id }}"
                                                        tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="paymentModalLabel">
                                                                        Payment
                                                                        Details</h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <!-- Form for payment details -->
                                                                    <form
                                                                        action="{{ route('update.installment', ['id' => $installment->id]) }}"
                                                                        method="post" id="paymentForm">
                                                                        @csrf
                                                                        @method('PATCH')
                                                                        <h2>Payment Details</h2>

                                                                        <div class="form-group">
                                                                            <label for="payment_date">Payment
                                                                                Date:</label>
                                                                            <input type="date" class="form-control"
                                                                                id="payment_date" name="payment_date"
                                                                                required>
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="payment_type">Payment
                                                                                Type:</label>
                                                                            <select class="form-control"
                                                                                id="payment_type" name="payment_type"
                                                                                required>
                                                                                <option value="cash">Cash</option>
                                                                                <option value="upi">UPI</option>
                                                                                <option value="online">Online</option>
                                                                                <option value="cheque">Cheque</option>
                                                                            </select>
                                                                        </div>

                                                                        <div class="form-group" id="transactionIdRow">
                                                                            <label for="transaction_id">Transaction
                                                                                ID:</label>
                                                                            <input type="text" class="form-control"
                                                                                id="transaction_id_install"
                                                                                name="transaction_id">
                                                                        </div>

                                                                        <div class="form-group" id="chequeDetailsRow"
                                                                            style="display: none;">
                                                                            <label for="cheque_date">Cheque
                                                                                Date:</label>
                                                                            <input type="date" class="form-control"
                                                                                id="cheque_date_install" name="cheque_date">

                                                                            <label for="bank_branch_name">Bank Branch
                                                                                Name:</label>
                                                                            <input type="text" class="form-control"
                                                                                id="bank_branch_name_install"
                                                                                name="bank_branch_name">
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="remarks">Remarks:</label>
                                                                            <textarea class="form-control" id="remarks"
                                                                                name="remarks" rows="3"></textarea>
                                                                        </div>

                                                                        <button type="submit"
                                                                            class="btn btn-primary">Submit</button>
                                                                    </form>

                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @else
                                                    <button class="btn btn-success">Paid</button>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @endif
                                </div>


                            </div>
                        </div>
                        <td>


                            <!-- Modal for unpaid installment -->


                            <div class="modal fade" id="customerPaymentModal" tabindex="-1" role="dialog"
                                aria-labelledby="customerPaymentModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="customerPaymentModalLabel">Customer Payment Form
                                            </h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <p>
                                                        <strong>Net Amount:</strong>
                                                        <i class="fa fa-inr" aria-hidden="true"></i>
                                                        {{ $otherPlotDetails['net_value'] -
                                                        $otherPlotDetails['locking_amount'] }}
                                                    </p>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p>
                                                        <strong>Remaining Amount:</strong>
                                                        <i class="fa fa-inr" aria-hidden="true"></i>
                                                        <span id="remainingAmount2">{{ $additionalData->remaining_amount
                                                            ?? 'Nill' }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- Your form content goes here -->
                                            <form method="POST" action="{{ route('booking.transaction', ['id' => $bookingId]) }}" id="customerPaymentForm"
                                                onsubmit="return validateForm();">
                                                @csrf
                                            
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="amount" class="form-label">Amount:</label>
                                                            <input type="text" class="form-control" name="amount" id="amount2" required>
                                                        </div>
                                                    </div>
                                            
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="emi_options" class="form-label">EMI Options:</label>
                                                            <select class="form-control" name="emi_options" id="emi_options" required>
                                                                <option value="no_emi">No EMI</option>
                                                                <option value="3">3 Months</option>
                                                                <option value="6">6 Months</option>
                                                                <option value="8">8 Months</option>
                                                                <option value="12">12 Months</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                            
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label for="payment_type" class="form-label">Payment Type:</label>
                                                            <select class="form-control" name="payment_type" id="payment_type" required>
                                                                <option value="cash">Cash</option>
                                                                <option value="upi">UPI</option>
                                                                <option value="online">Online</option>
                                                                <option value="cheque">Cheque</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                            
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label id= "transaction_id_label" for="transaction_id" class="form-label">Transaction ID:</label>
                                                            <input type="text" class="form-control" name="transaction_id" id="transaction_id">
                                                        </div>
                                                    </div>
                                            
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label id="cheque_date_label" for="cheque_date" class="form-label">Cheque Date:</label>
                                                            <input type="date" class="form-control" name="cheque_date" id="cheque_date">
                                                        </div>
                                                    </div>
                                            
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label id="bank_branch_name_label"  for="bank_branch_name" class="form-label">Bank Branch Name:</label>
                                                            <input type="text" class="form-control" name="bank_branch_name" id="bank_branch_name">
                                                        </div>
                                                    </div>
                                                </div>
                                            
                                                <!-- Add other form fields as needed -->
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Booking Transaction Modal -->
                            <div class="modal fade" id="bookingTransactionModal" tabindex="-1" role="dialog"
                                aria-labelledby="bookingTransactionModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="bookingTransactionModalLabel">Booking
                                                Transaction
                                                Details</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Display data from booking_transaction_details table -->
                                            @foreach ($bookingTransactionDetails as $transactionDetail)
                                            <p>Total Amount: {{ $transactionDetail->total_amount }}</p>
                                            <p>Prebooking Discount: {{ $transactionDetail->prebooking_discount }}
                                            </p>
                                            <p>Locking Amount: {{ $transactionDetail->locking_amount }}</p>
                                            <p>Booking Ammount: {{ $transactionDetail->booking_amount }}</p>
                                            <!-- Add more details as needed -->
                                            <hr>
                                            @endforeach

                                            <!-- Input field for special discount -->
                                            <form
                                                action="{{ route('update.special.discount', ['bookingId' => $bookingId]) }}"
                                                method="post">
                                                @csrf
                                                <div class="form-group">
                                                    <label for="specialDiscount">Special Discount:</label>
                                                    <input type="text" class="form-control" id="specialDiscount"
                                                        name="specialDiscount" placeholder="Enter special discount">
                                                </div>
                                                <button type="submit" class="btn btn-primary">Add Special
                                                    Discount</button>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>
                                        </div>

                                    </div>
                                </div>
                            </div>


                            <button class="accordion">Applicant Information</button>
                            <div class="panel" style="margin-top:15px; display: block;">
                                @php
                                $i = 1;
                                @endphp
                                @foreach ($customerRestDetails as $crd)
                                <span style="font-weight:bold; text-decoration: underline;">Applicant -
                                    {{ $i }}</span><br />&nbsp;
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <p><strong>Applicant Name:</strong> {{ $crd->applicant_name }}</p>
                                        </div>

                                        <div class="col-lg-6">
                                            <p><strong>Gurdian Name:</strong> [ {{ $crd->gurdian_type }} ]
                                                {{ $crd->gurdian_name }} </p>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <p><strong>Occupation:</strong> {{ $crd->occupation }}</p>
                                        </div>

                                        <div class="col-lg-6">
                                            <p><strong>Relegian:</strong> {{ $crd->by_faith }} </p>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <p><strong>Nationality:</strong> {{ $crd->nationality }}</p>
                                        </div>

                                        <div class="col-lg-6">
                                            <p><strong>Date of Birth:</strong>
                                                {{ \Carbon\Carbon::parse($crd->dob)->format('jS M, Y') }} </p>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <p><strong>Nominee Name:</strong> {{ $crd->nominee_name }}</p>
                                        </div>

                                        <div class="col-lg-6">
                                            <p><strong>Relation with Nominee:</strong>
                                                {{ $crd->relationship_with_applicant }} </p>
                                        </div>
                                    </div>
                                </div>
                                <br />&nbsp;
                                <?php $i++; ?>
                                @endforeach
                            </div>

                            <button class="accordion">Agent Information</button>
                            <div class="panel" style="margin-top: 15px; display: block;">

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <p><strong>Agent Name:</strong>
                                                @if ($agentDetails->name != '')
                                                {{ $agentDetails->name }}
                                                @else
                                                Nill
                                                @endif
                                            </p>
                                        </div>

                                        <div class="col-lg-6">
                                            <p><strong>Phone Number:</strong>
                                                @if ($agentDetails->phone_number != '')
                                                {{ $agentDetails->phone_number }}
                                                @else
                                                Nill
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <p><strong>Email:</strong>
                                                @if ($agentDetails->email != '')
                                                {{ $agentDetails->email }}
                                                @else
                                                Nill
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-lg-6"><p><strong>Commission:</strong>@if($otherPlotDetails['agent_commission']!='') {{$otherPlotDetails['agent_commission']}} % @else Nill @endif</p></div>
                                           
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="col-lg-6">

                                            <!-- <p><strong>Category:</strong>
                                                @if ($fetchCatPercentage != '')
{{-- $fetchCatPercentage->category_name --}}
@else
Nill
@endif
                                            </p> -->

                                        </div>
                                    </div>

                                </div>
                                <button class="btn btn-success" onclick="toggleCommissionTable()">Show Commission
                                    Details</button>

                                <div style='margin-top: 15px'>
                                    @if ($commissionDetails->isEmpty())
                                    <p id="noCommissionMessage">No commission details available.</p>
                                    @else
                                    <table id="commissionTable" class="table table-bordered" style="display: none;">
                                        <thead>
                                            <tr>
                                                <th scope="col">Commission Amount</th>
                                                <th scope="col">Payment Type</th>
                                                <th scope="col">Cheque Date</th>
                                                <th scope="col">Bank Branch</th>
                                                <th scope="col">Due Date</th>
                                                <th scope="col">Payment Date</th>
                                                <th scope="col">Remarks</th>
                                                <th scope="col">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($commissionDetails as $commission)
                                            <tr>
                                                <td>{{ $commission->commission_amount }}</td>
                                                <td>{{ $commission->payment_type ?? 'No payment information available'
                                                    }}
                                                </td>
                                                <td>{{ $commission->seller_cheque_date
                                                    ? \Carbon\Carbon::parse($commission->seller_cheque_date)->format('jS M,
                                                    Y')
                                                    : 'N/A' }}
                                                </td>
                                                <td>{{ $commission->seller_bank_branch_name ?? 'N/A'
                                                }}
                                                </td>
                                                <td>{{ $commission->payment_agent_date
                                                    ? \Carbon\Carbon::parse($commission->payment_agent_date)->format('jS M,
                                                    Y')
                                                    : 'Payment is due' }}
                                                </td>
                                                <td>{{ $commission->payment_agent_update_date
                                                    ?
                                                    \Carbon\Carbon::parse($commission->payment_agent_update_date)->format('jS
                                                    M, Y')
                                                    : 'Payment is due' }}
                                                </td>
                                                <td>{{ $commission->remark ?? 'No remarks available' }}</td>
                                                <td>
                                                    @if (request()->session()->get('role_id') ==
                                                    '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
                                                    <span
                                                        class="btn {{ $commission->agent_status == 'unpaid' ? 'btn-danger' : 'btn-success' }}">
                                                        {{ $commission->agent_status == 'unpaid' ? 'Unpaid' : 'Paid' }}
                                                    </span>
                                                    @else
                                                    @if ($commission->agent_status == 'unpaid')
                                                    <button class="btn btn-danger" data-toggle="modal"
                                                        data-target="#commissionModal{{ $commission->id }}">Unpaid</button>

                                                    <!-- Modal for unpaid installment -->
                                                    <div class="modal fade" id="commissionModal{{ $commission->id }}"
                                                        tabindex="-1" role="dialog"
                                                        aria-labelledby="commissionModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="commissionModalLabel">
                                                                        Payment
                                                                        Details</h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <!-- Form for payment details -->
                                                                    <form
                                                                        action="{{ route('update.commission', ['id' => $commission->id]) }}"
                                                                        method="post" id="commissionForm">
                                                                        @csrf
                                                                        @method('PATCH')
                                                                        <h2>Commission Payment Details</h2>

                                                                        <p>Payment Amount: {{
                                                                            $commission->commission_amount }}</p>
                                                                        <div class="form-group">
                                                                            <label for="payment_date">Payment
                                                                                Date:</label>
                                                                            <input type="date" class="form-control"
                                                                                id="payment_date" name="payment_date"
                                                                                required>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="payment_type">Payment
                                                                                Type:</label>
                                                                            <select class="form-control"
                                                                                id="seller_payment_type"
                                                                                name="payment_type" required>
                                                                                <option value="cash">Cash</option>
                                                                                <option value="upi">UPI</option>
                                                                                <option value="online">Online</option>
                                                                                <option value="cheque">Cheque</option>
                                                                            </select>
                                                                        </div>

                                                                        <div class="form-group"
                                                                            id="sellertransactionIdRow">
                                                                            <label for="transaction_id">Transaction
                                                                                ID:</label>
                                                                            <input type="text" class="form-control"
                                                                                id="transaction_id_seller"
                                                                                name="transaction_id">
                                                                        </div>

                                                                        <div class="form-group"
                                                                            id="sellerchequeDetailsRow"
                                                                            style="display: none;">
                                                                            <label for="cheque_date">Cheque
                                                                                Date:</label>
                                                                            <input type="date" class="form-control"
                                                                                id="cheque_date_seller" name="cheque_date">

                                                                            <label for="bank_branch_name">Bank Branch
                                                                                Name:</label>
                                                                            <input type="text" class="form-control"
                                                                                id="bank_branch_name_seller"
                                                                                name="bank_branch_name">
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="remarks">Remarks:</label>
                                                                            <textarea class="form-control" id="remarks"
                                                                                name="remarks" rows="3"></textarea>
                                                                        </div>

                                                                        <button type="submit"
                                                                            class="btn btn-primary">Submit</button>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @else
                                                    <button class="btn btn-success">Paid</button>
                                                    @endif
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @endif
                                </div>
                            </div>



                            <button class="accordion">Property Information</button>
                            <div class="panel" style="margin-top: 15px; display: block;">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <p><strong>Property Name:</strong> {{ $propertyDetails->property_name }}
                                            </p>
                                        </div>
                                        <div class="col-lg-6">
                                            <p><strong> Company Name:</strong> {{ $companyDetails->name }}</p>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <p><strong> Block Number:</strong> {{ $propertyDetails->block_no }}</p>
                                        </div>
                                        <div class="col-lg-6">
                                            <a href="{{ URL::asset('storage/uploads/property/' . $propertyDetails->blueprint_image) }}"
                                                target="_blank">View Image</a>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <button class="accordion">Plots Information</button>
                            <div class="panel" style="margin-top: 15px; display: block;">

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="col-lg-3">
                                            <p><strong>Plot No:</strong> {{ $plotDetails->plot_no }}</p>
                                        </div>
                                        <div class="col-lg-3">
                                            <strong>Plot Area:</strong>
                                            @if ($otherPlotDetails['plot_kh'] == '')
                                            Nill
                                            @else
                                            {{ $otherPlotDetails['plot_kh'] }} Katha
                                            @endif
                                        </div>
                                        <div class="col-lg-3">
                                            <strong>Plot Chatak :</strong>
                                            @if ($otherPlotDetails['plot_ch'] == '')
                                            Nill
                                            @else
                                            {{ $otherPlotDetails['plot_ch'] }} Chatak
                                            @endif
                                        </div>

                                        <div class="col-lg-3">
                                            <strong>Plot Sqft:</strong>
                                            @if ($otherPlotDetails['plot_sqft'] == '')
                                            Nill
                                            @else
                                            {{ $otherPlotDetails['plot_sqft'] }} Sqft
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="col-lg-3">
                                            <strong>Plot Width:</strong>
                                            @if ($otherPlotDetails['plot_width'] == '')
                                            Nill
                                            @else
                                            {{ $otherPlotDetails['plot_width'] }} m
                                            @endif
                                        </div>
                                        <div class="col-lg-3">
                                            <strong>Plot Length:</strong>
                                            @if ($otherPlotDetails['plot_length'] == '')
                                            Nill
                                            @else
                                            {{ $otherPlotDetails['plot_length'] }} m
                                            @endif
                                        </div>

                                        <div class="col-lg-3">
                                            <strong>Plot Type:</strong>
                                            @if ($otherPlotDetails['plot_type'] == '')
                                            Nill
                                            @else
                                            {{ $otherPlotDetails['plot_type'] }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if ((request()->session()->get('role_id') == '92d4e506-586b-11ee-b0ba-505bc2e0fcfe'|| request()->session()->get('role_id')=='a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe'|| request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe') && $otherPlotDetails['status'] == 'Booking_Initiate')
                                        
                            <button class="accordion">After Purchase Section</button>
                            <div class="panel" style="margin-top: 15px; display: block;">
                                <form name="did_up" id="did_up" enctype="multipart/form-data" action="{{ route('sale-a-property.didUpdate') }}" method="post">
                                    @csrf
                                    
                                    <input type="hidden" name="bid" id="bid" value="{{ $bookingId }}">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="dalil">Upload Dalil: (PDF Only)</label>
                                                <input type="file" name="dalil" id="dalil" class="form-control" value="" accept="application/pdf">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="document_url">Existing Dalil</label>
                                            <p>
                                                @if (!empty($otherPlotDetails['dalil']))
                                                <a href="{{ asset('storage/uploads/customer/' . $otherPlotDetails['dalil']) }}" target="_blank">
                                                    View Document
                                                </a>
                                            @else
                                                No Dalil uploaded.
                                            @endif
                                            
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="deed">Deed No:</label>
                                                <input type="text" name="deed" id="deed" class="form-control" value="{{ $otherPlotDetails['deed_no'] }}" >
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="deed_handover_status">Deed Handover Status:</label>
                                                <select name="deed_handover_status" id="deed_handover_status" class="form-control" required>
                                                    <option value="Complete" {{ $otherPlotDetails['deed_status'] === 'Complete' ? 'selected' : '' }}>Completed</option>
                                                    <option value="Pending" {{ $otherPlotDetails['deed_status'] === 'Pending' ? 'selected' : '' }}>Pending</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="mutation_status">Mutation Status:</label>
                                                <select name="mutation_status" id="mutation_status" class="form-control" required>
                                                    <option value="Complete" {{ $otherPlotDetails['mutation_status'] === 'Complete' ? 'selected' : '' }}>Completed</option>
                                                    <option value="Pending" {{ $otherPlotDetails['mutation_status'] === 'Pending' ? 'selected' : '' }}>Pending</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="mutation_no">Mutation No. (Khatian No):</label>
                                                <input type="text" name="mutation_no" id="mutation_no" class="form-control" value="{{ $otherPlotDetails['mutation_no'] }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="mutation_document_handover_status">Mutation Document Handover Status:</label>
                                                <select name="mutation_document_handover_status" id="mutation_document_handover_status" class="form-control" required>
                                                    <option value="Complete" {{ $otherPlotDetails['mutation_handover'] === 'Complete' ? 'selected' : '' }}>Completed</option>
                                                    <option value="Pending" {{ $otherPlotDetails['mutation_handover'] === 'Pending' ? 'selected' : '' }}>Pending</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="conversion_status">Conversion Status:</label>
                                                <select name="conversion_status" id="conversion_status" class="form-control" required>
                                                    <option value="Complete" {{ $otherPlotDetails['conversion_status'] === 'Complete' ? 'selected' : '' }}>Completed</option>
                                                    <option value="Pending" {{ $otherPlotDetails['conversion_status'] === 'Pending' ? 'selected' : '' }}>Pending</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="conversion_certificate_handover_status">Conversion Certificate Handover Status:</label>
                                                <select name="conversion_certificate_handover_status" id="conversion_certificate_handover_status" class="form-control" required>
                                                    <option value="Complete" {{ $otherPlotDetails['certificate_handover'] === 'Complete' ? 'selected' : '' }}>Completed</option>
                                                    <option value="Pending" {{ $otherPlotDetails['certificate_handover'] === 'Pending' ? 'selected' : '' }}>Pending</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" style="border-bottom: 10px" class="btn btn-primary">Update</button>
                                </form>
                                
                                
                                
                                
                                
                            </div>
                            @endif
                            {{-- End of accordion I need --}}
                    </div>


                    <!-- End Table with stripped rows -->


    </section>


</main><!-- End #main -->


<!-- ======= Footer ======= -->


<script>
    var acc = document.getElementsByClassName("accordion");
    var i;

    for (i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function () {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            if (panel.style.display === "block") {
                panel.style.display = "none";
            } else {
                panel.style.display = "block";
            }
        });
    }
</script>

<script>
    function openCustomerPaymentForm() {
        var form = document.getElementById('customerPaymentForm');
        form.style.display = 'block';
    }
</script>

<script>
    function toggleCommissionTable() {
        var table = document.getElementById('commissionTable');
        var noCommissionMessage = document.getElementById('noCommissionMessage');

        if (table.style.display === 'none') {
            table.style.display = 'table';
            noCommissionMessage.style.display = 'none';
        } else {
            table.style.display = 'none';
            noCommissionMessage.style.display = 'block';
        }
    }

    function toggleInstallmentTable() {
        var table = document.getElementById('installmentTable');
        var noInstallmentMessage = document.getElementById('noInstallmentMessage');

        if (table.style.display === 'none') {
            table.style.display = 'table';
            noInstallmentMessage.style.display = 'none';
        } else {
            table.style.display = 'none';
            noInstallmentMessage.style.display = 'block';
        }
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bookingAmountInput = document.querySelector('input[name="booking_amount"]');
        const remainingAmountSpan = document.getElementById('remainingAmount');
        const netAmount = parseFloat(
            "{{ $otherPlotDetails['net_value'] - $otherPlotDetails['locking_amount'] ?? 0 }}");

        function updateRemainingAmount() {
            const bookingAmount = parseFloat(bookingAmountInput.value) || 0;
            const remainingAmount = netAmount - bookingAmount;

            // Update the display of remaining amount
            remainingAmountSpan.textContent = remainingAmount.toFixed(2);
        }

        // Initial update
        updateRemainingAmount();

        // Add event listener to update remaining amount on input change
        bookingAmountInput.addEventListener('input', updateRemainingAmount);
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const amountInput = document.getElementById('amount2'); // Corrected ID here
        const remainingAmountSpan = document.getElementById('remainingAmount2'); // Corrected ID here
        const netAmount = parseFloat(
            "{{ $otherPlotDetails['net_value'] - $otherPlotDetails['locking_amount'] }}");

        function updateRemainingAmount() {
            const amount = parseFloat(amountInput.value) || 0;
            const remainingAmount = netAmount - amount;

            // Update the display of remaining amount
            remainingAmountSpan.textContent = remainingAmount.toFixed(2);
        }

        // Initial update
        updateRemainingAmount();

        // Add event listener to update remaining amount on input change
        amountInput.addEventListener('input', updateRemainingAmount);
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const amountInput = document.getElementById('amount2');
        const emiOptionsSelect = document.getElementById('emi_options');
        const remainingAmountSpan = document.getElementById('remainingAmount2');
        const netAmount = parseFloat(
            "{{ $otherPlotDetails['net_value'] - $otherPlotDetails['locking_amount'] }}");

        function updateRemainingAmount() {
            const amount = parseFloat(amountInput.value) || 0;

            // Ensure the amount does not exceed the net amount
            if (amount > netAmount) {
                amountInput.value = netAmount.toFixed(2);
            }

            const remainingAmount = netAmount - amount;

            // Update the display of remaining amount
            remainingAmountSpan.textContent = remainingAmount.toFixed(2);

            // Automatically set EMI Options to "No EMI" if the net amount is entered
            emiOptionsSelect.value = amount === netAmount ? 'no_emi' : '3';
        }

        // Initial update
        updateRemainingAmount();

        // Add event listener to update remaining amount on input change
        amountInput.addEventListener('input', updateRemainingAmount);
    });
</script>
<script>
    function validateForm() {
        const amountInput = document.getElementById('amount2');
        const emiOptionsSelect = document.getElementById('emi_options');
        const netAmount = parseFloat("{{ $otherPlotDetails['net_value'] - $otherPlotDetails['locking_amount'] }}");

        const amount = parseFloat(amountInput.value) || 0;
        const selectedEmiOption = emiOptionsSelect.value;

        if (amount < netAmount && selectedEmiOption === 'no_emi') {
            alert("Amount is less than the required amount. Please select an EMI option to continue.");
            return false; // Prevent form submission
        }

        return true; // Allow form submission
    }
</script>
<script>
    function validateAndUpdate() {
        const bookingAmountInput = document.getElementById('booking_amount');
        const installmentDurationSelect = document.getElementsByName('installment_duration')[0];
        const netAmount = parseFloat("{{ $otherPlotDetails['net_value'] - $otherPlotDetails['locking_amount'] }}");

        const bookingAmount = parseFloat(bookingAmountInput.value) || 0;
        const selectedEmiOption = installmentDurationSelect.value;

        if (bookingAmount < netAmount && selectedEmiOption === 'no_emi') {
            alert("Booking amount is less than the required amount. Please select a valid EMI option.");
            return false;
        }

        // Automatically select "No EMI" if the full amount is entered
        if (bookingAmount === netAmount) {
            installmentDurationSelect.value = 'no_emi';
        }

        return true;
    }
</script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function () {
        // Initially hide the Transaction ID and Cheque Details rows
        $("#transactionIdRow").hide();
        $("#chequeDetailsRow").hide();

        // Show/hide the Transaction ID and Cheque Details rows based on the selected payment type
        $("#payment_type").change(function () {
            if ($(this).val() === "cash") {
                $("#transactionIdRow").hide();
                $("#chequeDetailsRow").hide();
            } else if ($(this).val() === "cheque") {
                $("#transactionIdRow").show();
                $("#chequeDetailsRow").show();
            } else {
                $("#transactionIdRow").show();
                $("#chequeDetailsRow").hide();
            }
        });
    });
</script>
<script>
    $(document).ready(function () {
        // Initially hide the Transaction ID and Cheque Details rows
        $("#sellertransactionIdRow").hide();
        $("#sellerchequeDetailsRow").hide();

        // Show/hide the Transaction ID and Cheque Details rows based on the selected payment type
        $("#seller_payment_type").change(function () {
            if ($(this).val() === "cash") {
                $("#sellertransactionIdRow").hide();
                $("#sellerchequeDetailsRow").hide();
            } else if ($(this).val() === "cheque") {
                $("#sellertransactionIdRow").show();
                $("#sellerchequeDetailsRow").show();
            } else {
                $("#sellertransactionIdRow").show();
                $("#sellerchequeDetailsRow").hide();
            }
        });
    });
</script>
<script>
    $(document).ready(function () {
        
        $("#transaction_id_label, #transaction_id, #cheque_date_label, #cheque_date, #bank_branch_name_label, #bank_branch_name").hide();

       
        $('#payment_type').change(function () {
            var selectedPaymentType = $(this).val();

           
            $("#transaction_id_label, #transaction_id, #cheque_date_label, #cheque_date, #bank_branch_name_label, #bank_branch_name").hide();

            
            if (selectedPaymentType === 'cash') {
                $("#transaction_id_label, #cheque_date_label, #bank_branch_name_label,#transaction_id, #cheque_date, #bank_branch_name").hide();
                
            } else if (selectedPaymentType === 'cheque') {
                $("#transaction_id_label, #cheque_date_label, #bank_branch_name_label").show();
                $("#transaction_id, #cheque_date, #bank_branch_name").show();
            }
            else{
                $("#transaction_id_label, #transaction_id").show();
            }
        });

        
        $('#payment_type').trigger('change');
    });
</script>
<script>
    $(document).ready(function () {
        
        $("#cheque_date_edit, #cheque_date_edit_label, #bank_branch_name_edit, #bank_branch_name_edit_label").hide();

        // Show/hide fields and labels based on the selected payment type
        $('#payment_type_edit').change(function () {
            var selectedPaymentType = $(this).val();

            // Hide all fields and labels initially
            $("#cheque_date_edit, #cheque_date_edit_label, #bank_branch_name_edit, #bank_branch_name_edit_label").hide();

            // Show/hide fields and labels based on the selected payment type
            if (selectedPaymentType === 'cash') {
                $("#cheque_date_edit, #cheque_date_edit_label, #bank_branch_name_edit, #bank_branch_name_edit_label,#transaction_id_edit,#transaction_id_edit_label").hide();
            } else if (selectedPaymentType === 'cheque') {
                // Show Cheque Date and Bank Branch Name for cheque payment type
                $("#cheque_date_edit, #cheque_date_edit_label, #bank_branch_name_edit, #bank_branch_name_edit_label").show();
            }
            else{
                $("#transaction_id_edit,#transaction_id_edit_label").show();
            }
        });

        // Trigger change event on page load
        $('#payment_type_edit').trigger('change');
    });
</script>
@include('includes.admin.footer')