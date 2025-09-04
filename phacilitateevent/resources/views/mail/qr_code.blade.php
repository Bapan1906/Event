<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        h2 {
            color: #333;
        }
        p {
            font-size: 16px;
            color: #555;
        }
        .qr-code {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2>QR Code Email</h2>
    <p>Dear Dr. <strong>{{ $customerName }}</strong>,</p>

    <!-- <p>Name: {{--$htmlBody->full_name--}}</p> -->
    <!--<p>Email: {{--$htmlBody->email--}}</p> -->

    <!-- <p><strong>Email:</strong> {{--$customerEmail--}}</p>
    <p><strong>Category :</strong> {{--$category_name--}}</p> -->

    <p>{{$mailBody}}</p>

    <p>
        Thanking You<br/>
        Team EZUSICON 2024
    </p>

    <p>Attached is the QR code:</p>
    <div class="qr-code">
        <img src="data:image/png;base64,{{ base64_encode($qrData) }}">
    </div>
</body>
</html>

