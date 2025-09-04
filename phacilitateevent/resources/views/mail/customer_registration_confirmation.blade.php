<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Registration Confirmation</title>
  <style>
    /* Add your custom styles here */
  </style>
</head>

<body>
  <table align="center" cellpadding="0" cellspacing="0" border="0">
    <tr>
      <td height="40"></td>
    </tr>
    <tr>
      <td width="500" align="center">
        <table width="500" cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td style="font-family: Verdana, sans-serif; color: #A0A0A2; text-align: left; padding-bottom: 10px; padding-left: 15px; padding-right: 15px;">
              Unique ID QR Code
            </td>
          </tr>
          <tr>
            <td style="font-family: Verdana, sans-serif; color: #74737B; text-align: center; padding-bottom: 35px; padding-left: 15px; padding-right: 15px;">
              <img src="{{ $qrCodeImage }}" alt="Unique ID QR Code" />
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>

</html>
