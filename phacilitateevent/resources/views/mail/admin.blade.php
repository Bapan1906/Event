<!DOCTYPE HTML>
<html class="no-js">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>Instabeauty</title>

</head>

<body>


    <table width="100%" cellspacing="0" cellpadding="0" border="0" align="center" style="max-width:730px">
        <tbody>
            <tr>
                <td width="30" bgcolor="#ffc4d3" background="#">
                    <table width="90%" cellspacing="0" cellpadding="0" border="0" align="center"
                        style="max-width:590px">
                        <tbody>
                            <tr>
                                <td height="40">&nbsp;</td>
                            </tr>

                            <tr>
                                <td bgcolor="#FFFFFF"
                                    style="font-family:Calibri; font-size:15px; color:#231f20;font-weight:normal">
                                    <table width="92%" cellspacing="0" cellpadding="0" border="0" align="center"
                                        style="max-width:520px">
                                        <tr>
                                            <td height="88" bgcolor="#FFFFFF" style="text-align:center;">
                                                <a target="_blank" href="#" alt="" class="CToWUd"><img
                                                        src="{{ asset('assets/images/logo.png') }}"
                                                        alt="#" /></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td height="1" bgcolor="#f2f2f2"></td>
                                        </tr>
                                        <tr>
                                            <td height="15">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p style="font-size: 20px; margin-bottom: 0;"><strong>Hello <span
                                                            style="color: #df3762;">Admin,</span></strong>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p style="font-size: 16px; margin-top: 10px;">{{ @$user['content'] }}
                                                </p>

                                            </td>
                                        </tr>
                                        @if (@$user['type'] == 'contact' || @$user['type'] == 'quotation')
                                            <tr>
                                                <td height="20">&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p style="font-size: 16px; margin-top: 0px;">
                                                        Name : {{ @$user['name'] }}
                                                    </p>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p style="font-size: 16px; margin-top: 0px;">
                                                        Email : {{ @$user['email'] }}
                                                    </p>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p style="font-size: 16px; margin-top: 0px;">
                                                        Phone Number : {{ @$user['phone_number'] }}
                                                    </p>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p style="font-size: 16px; margin-top: 0px;">
                                                        @if (@$user['message'])
                                                            Message : {{ @$user['message'] }}
                                                        @else
                                                            Treatment : {{ @$user['treatments'] }}
                                                        @endif
                                                    </p>

                                                </td>
                                            </tr>
                                        @endif
                                        @if (@$user['type'] == 'subscribe')
                                            <tr>
                                                <td height="20">&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p style="font-size: 16px; margin-top: 0px;">
                                                        Email : {{ @$user['email'] }}
                                                    </p>

                                                </td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td height="50">&nbsp;</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>



                        </tbody>
                    </table>
                </td>
            </tr>

            <tr>
                <td bgcolor="#3f3b3c">
                    <table width="92%" cellspacing="0" cellpadding="0" border="0" align="center"
                        style="max-width:507px">
                        <tbody>

                            <tr>
                                <td align="left" height="100">
                                    <a href="https://www.facebook.com/instabeauty.co.uk/" style="margin-right: 20px; text-decoration: none;">
                                        <img src="{{asset('assets/images/face-book.png') }}" alt="#" />
                                    </a>
                                    <a href="https://twitter.com/instabeautyuk/" style="margin-right: 20px; text-decoration: none;">
                                        <img src="{{asset('assets/images/twitter.png') }}" alt="#" />
                                    </a>
                                    <a href="https://www.instagram.com/instabeauty.co.uk/" style="margin-right: 20px; text-decoration: none;">
                                        <img src="{{asset('assets/images/instragram.png') }}" alt="#" />
                                    </a>
                                </td>
                                <!-- <td align="right" height="100">
                                    <a href="#" style="margin-left: 5px;">
                                        <img src="{{asset('assets/images/app-store.png') }}" alt="#" />
                                    </a>
                                    <a href="#" style="margin-left: 5px;">
                                        <img src="{{asset('assets/images/google-play.png') }}" alt="#" />
                                    </a>
                                </td> -->
                            </tr>

                            <tr>
                                <td height="1" bgcolor="#534f50" colspan="2"></td>
                            </tr>
                            <tr>
                                <td height="15">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2" style="font-family:Calibri; color: #d5cece; font-size: 14px;"
                                    align="center">
                                    <a href="{{ url('faq') }}" style="color: #fff;">FAQs</a> |
                                    <a href="{{ url('cambridge-beauty-terms-conditions') }}" style="color: #fff;">Terms & Conditions</a> |
                                    <a href="javascript:void(0)" style="color: #fff;">GDPR Complaint</a> |
                                    <a href="{{ url('privacy-policy') }}" style="color: #fff;">Privacy Policy</a> |
                                    <a href="javascript:void(0)" style="color: #fff;">Sitemap</a>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="2" style="font-family:Calibri; color: #d5cece; font-size: 14px;"
                                    align="center">
                                    <p>Full right reserved SRL, United Kingdom, 01223750331</p>
                                </td>
                            </tr>
                            <tr>
                                <td height="15">&nbsp;</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>

        </tbody>
    </table>





</body>

</html>
