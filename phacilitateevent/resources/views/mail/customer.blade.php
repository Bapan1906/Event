<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Mail</title>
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
    <h2>Greetings from Odisha!</h2>
    <p>Dear <strong>Dr.{{ $customerName }}</strong>,</p>

    <p>{{$mailBody}}</p>
	
	<p>
		Thanking You<br/>
		Team {{$eventName}} 2024
	</p>

    
</body>
</html>

