<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payout Voucher</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>

<body>


    <style>
        th,
        td {
            padding: 8px;
        }
    </style>
    <main id="main" class="main">
        <div class="pagetitle">
            <div id="divID">
                <table border="1" width="1200" align="center" cellpadding="2" cellspacing="0">
                    <tr>
                        <td width="200">
                            <img src="logo.png" alt="">
                        </td>
                        <td width="600">
                            <h3>
                                SWAPNABHUMI REALTORS LIMITED
                            </h3>
                            <p>
                                Regd office: Vill-Chariswar, P.O - Paikan P.S - K.L.C, Dist - 24 Pgs. (S), Pin-700135
                                CIN No: U70109WB2009LC138813, Ph: 8017592222, 8017392222.
                                Email: swapnabhumi@mail.com Website: www.swapnabhumirealtors.in
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;">
                            <h1>
                                PAYOUT VOUCHER
                            </h1>
                            <h3>
                               Agent Name- {{ $agentName }} 
                            </h3>
                            <h3>
                                Agent ID- {{ $agentID }} 
                            </h3>
                        </td>                        
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse; width: 100%; border: 1px solid #000;">
                                <thead>
                                    <tr>
                                        <th style="border: 1px solid #000; padding: 8px;">Agent Name</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Agent ID</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Booking Date</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Total Value</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Agent Commission</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Total Commission Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookingDetails as $bookingDetail)
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 8px;">{{ $agentName }}</td>
                                            <td style="border: 1px solid #000; padding: 8px;">{{ $agentID }}</td>
                                            <td style="border: 1px solid #000; padding: 8px;">
                                                {{ \Carbon\Carbon::parse($bookingDetail['booking']->created_at)->format('jS M, Y') }}
                                            </td>

                                            <td style="border: 1px solid #000; padding: 8px;">{{ $bookingDetail['booking']->total_value }}</td>
                                            <td style="border: 1px solid #000; padding: 8px;">{{ $bookingDetail['booking']->agent_commission }}</td>
                                            <td style="border: 1px solid #000; padding: 8px;">{{ $bookingDetail['totalCommissionAmount'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table style="border-collapse: collapse; width: 100%; border: 1px solid #000;">
                                <thead>
                                    <tr>
                                        <th style="border: 1px solid #000; padding: 8px;">Customer Name</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Customer ID</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Payment Date</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Category</th>
                                        <th style="border: 1px solid #000; padding: 8px;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                    @foreach ($filteredPayments as $payment)
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 8px;">{{ $payment['customer_name'] }}</td>
                                            <td style="border: 1px solid #000; padding: 8px;">SRL{{ $payment['customer_id'] }}</td>
                                            <td style="border: 1px solid #000; padding: 8px;">
                                                {{ \Carbon\Carbon::parse($payment['payment_date'])->format('jS M, Y') }}
                                            </td>
                                            <td style="border: 1px solid #000; padding: 8px;">{{ $payment['category'] }}</td>
                                            <td style="border: 1px solid #000; padding: 8px;">{{ $payment['amount'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <h5>Note:</h5>
                            <ol type="a">
                                <li>Any discrepancy in this Payout Voucher should be reported within 48 hours of
                                    issuance.</li>
                                <li>After making an online deposit, please email transaction details along with the
                                    AgentID to <a href="mailto:srl.onlinepayinfo@gmail.com">srl.onlinepayinfo@gmail.com</a>.</li>
                                        
                                <li>For any complaints, please contact us at 8017392222.</li>
                                <li>This is a computer-generated payout voucher; no revenue stamp is required.</li>
                            </ol>

                        </td>
                    </tr>
                </table>
            </div>

            <input type="button" value="Download Voucher" onclick="ConvertPDF();"
                style="margin: 20px 0px 10px 600px; background-color:#FF0000; color:#FFFFFF; height:30px;">
        </div><!-- End Page Title -->
    </main><!-- End #main -->

</body>

<script type="text/javascript">
    function ConvertPDF() {
        const {
            jsPDF
        } = window.jspdf;

        let doc = new jsPDF('l', 'mm', [1500, 1400]);
        let pdfjs = document.querySelector('#divID');

        doc.html(pdfjs, {
            callback: function(doc) {
                doc.save("invoice.pdf");
            },
            x: 110,
            y: 12
        });
    }
</script>

</html>
