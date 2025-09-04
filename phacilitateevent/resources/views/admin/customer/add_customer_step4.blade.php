@include('includes.admin.header')
@include('includes.admin.sidebar')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Buyer Process | Step -4 | Register Customer</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item"><a href="javascript:void(0);">Customer</a></li>
                <li class="breadcrumb-item active"><a href="{{ url('connect/user/customer-list') }}">List</a></li>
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
        <form action="{{ route('customer.add4') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="plot_area" class="d-block">Plot Area (KH. CH. SFT) <span style="color:#FF0000;">
                        *</span></label><br>
                <div class="row">
                    <div class="col-md-4">
                        <input type="number" step="0.01" name="plot_area_kh" class="form-control" placeholder="KH"
                            required>
                    </div>
                    <div class="col-md-4">
                        <input type="number" step="0.01" name="plot_area_ch" class="form-control" placeholder="CH"
                            required>
                    </div>
                    <div class="col-md-4">
                        <input type="number" step="0.01" name="plot_area_sft" class="form-control" placeholder="SFT"
                            required>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="total_plot_area_in_kh" style="margin-top: 11px">Plot Area in KH (In Katha) <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="number" step="0.01" name="total_plot_area_in_kh" class="form-control" readonly
                            required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="plot_width" style="margin-top: 11px">Plot Width(In Meters) <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="number" step="0.01" name="plot_width" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="plot_length" style="margin-top: 11px">Plot Length(In Meters) <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="number" step="0.01" name="plot_length" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="plot_type" style="margin-top: 11px">Plot Type <span style="color:#FF0000;">
                                *</span></label><br>
                        <select name="plot_type" class="form-control">
                            <option value="residential">Residential</option>
                            <option value="commercial">Commercial</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="plot_rate" style="margin-top: 11px">Plot Rate / KH. (720sft)(In Rupees) <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="number" step="0.01" name="plot_rate" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="total_plot_value" style="margin-top: 11px">Total Plot Value(In Rupees) <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="number" step="0.01" name="total_plot_value" class="form-control"readonly
                            required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="discount_amount" style="margin-top: 11px">Discount Amount(In Rupees) <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="number" step="0.01" name="discount_amount" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="net_plot_value" style="margin-top: 11px">Net Value of Plot(In Rupees) <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="number" step="0.01" name="net_plot_value" class="form-control"readonly
                            required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="locking_amount" style="margin-top: 11px">Locking Amount (In Rupees Min Rs.50000)
                            <span style="color:#FF0000;"> *</span></label>
                        <input type="number" min="50000" name="locking_amount" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="agent_commission" style="margin-top: 11px">Agent Commission (%) <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="number" step="0.01" name="agent_commission" class="form-control" required
                            id="agentCommissionInput" max="{{ $categoryPercentage ?? '' }}"
                            value="{{ $categoryPercentage ?? '' }}" readonly>
                        <span id="commissionPercentageInfo" style="color: red; display: none;">
                            The commission cannot exceed {{ $categoryPercentage ?? '' }}%
                        </span>
                    </div>

                </div>

            </div>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="payment_type" style="margin-top: 11px">Payment Type <span style="color:#FF0000;">
                                *</span></label>
                        <select name="payment_type" class="form-control" required onchange="showTransactionID(this)">
                            <option value="cash">Cash</option>
                            <option value="cheque">Cheque</option>
                            <option value="UPI">UPI</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="transaction_id" style="margin-top: 11px; display: none;">Transaction ID <span
                                style="color:#FF0000;"> *</span></label>
                        <input type="text" name="transaction_id" class="form-control" style="display: none;">
                    </div>
                </div>
            </div>
            <div class="row" id="chequeDetailsRow" style="display: none;">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cheque_date"  style="margin-top: 11px">Cheque Date:</label>
                            <input type="date" name="cheque_date" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="bank_branch_name"  style="margin-top: 11px">Bank Branch Name:</label>
                        <input type="text" name="bank_branch_name" class="form-control">
                    </div>
                </div>
            </div>



            <div style = "display: flex;
            justify-content: center;
            margin-top: 14px;"
                id="button1">
                <button type="submit" value = "submit"
                    style = "border: 0px;
            padding: 10px;
            width: 120px;
            border-radius: 5px;
            background-color: navy;
            color: white;">Submit</button>

                &nbsp; &nbsp;
                <a href="{{ route('sale-a-property.prebooking-form.step3', [$lastApplicantId, $customerId]) }}"
                    style = "border: 0px;
            padding: 10px; width: 120px; border-radius: 5px;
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
<!-- Your existing form... -->
<!-- Your existing form... -->
@include('includes.admin.footer')
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script>
    const sftPerKh = 720;
    const sftPerCh = 45;

    const inputKh = document.querySelector('input[name="plot_area_kh"]');
    const inputCh = document.querySelector('input[name="plot_area_ch"]');
    const inputSft = document.querySelector('input[name="plot_area_sft"]');
    const inputAreaKh = document.querySelector('input[name="total_plot_area_in_kh"]');
    const inputRatePerKh = document.querySelector('input[name="plot_rate"]');
    const inputTotalValue = document.querySelector('input[name="total_plot_value"]');
    const inputDiscountAmount = document.querySelector('input[name="discount_amount"]');
    const inputNetValue = document.querySelector('input[name="net_plot_value"]');
    const agentCommission = parseFloat("{{ $categoryPercentage }}");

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
    $(document).ready(function () {
        // Initially hide the Transaction ID and Cheque Details rows
        $("label[for='transaction_id']").hide();
        $("input[name='transaction_id']").hide();
        $("#chequeDetailsRow").hide();

        // Show/hide the Transaction ID and Cheque Details rows based on the selected payment type
        $('select[name="payment_type"]').change(function () {
            var selectedPaymentType = $(this).val();

            if (selectedPaymentType === 'cash') {
                $("label[for='transaction_id']").hide();
                $("input[name='transaction_id']").hide();
                $("#chequeDetailsRow").hide();
            } else if (selectedPaymentType === 'cheque') {
                $("label[for='transaction_id']").show();
                $("input[name='transaction_id']").show();
                $("#chequeDetailsRow").show();
            } else {
                $("label[for='transaction_id']").show();
                $("input[name='transaction_id']").show();
                $("#chequeDetailsRow").hide();
            }
        });

        // Trigger change event on page load
        $('select[name="payment_type"]').trigger('change');
    });
</script>
