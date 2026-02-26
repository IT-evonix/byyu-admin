<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    <style> 
    body {
        background-color: #fff;
        font-family: Arial;
        margin: 0;
        padding:0px;
        font-size:15px;        
    }
    .email_main_heading{
        color: #f03c1a;
        font-size:32px;
        font-family: Arial;
        padding: 0px 0 20px 0;
    }
    .secound_heading{
        font-size:20px;
        font-family: Arial;
        font-weight:bold;
        color: #1b1b1b;
    }
    body p{
        font-family: Arial;
        font-size: 15px;
        color: #1b1b1b;
    }
    .first_table{
        padding: 43px 40px 30px 40px;
    }
    .first_table p{
        margin: 18px 0 0 0;
        padding: 0;
        line-height: 22px;
    }
    .second_table{
        padding: 20px 40px 20px 40px;
        margin: 0 0 20px 0;
    }

    .receiver_details{
        font-family:Arial;
        text-align:left;
        padding: 0 0 0 40px;
    }
    .receiver_details .heading{
        font-weight:bold;
        text-align:left;
    }
    .receiver_details p{
        padding: 10px 0 0 0;
        margin:0px;
    }
    .third_table tr th{
        background: #f9f9f9;
        padding: 15px 4px 15px 0px;
        text-align: center;
    }
    .receiver_details1 p{
        line-height:20px;
        margin:0px;
    }
    .third_table tr{
        border-bottom:1px solid #ccc;
    }
    .third_table img{
        width: 90px;
        height: 90px;
    }
    /* .third_table tbody tr{
        
    } */
    .third_table tbody tr td{
        vertical-align: middle;
        /* border-bottom:1px solid #ccc; */
    }
    .forth_table{
        padding: 35px 19px 35px 0;
    }
    .total_pricing_sec td{
       text-align:left;
       font-weight:bold;
       padding-left:7px;
       line-height:22px;
    }
    .total_pricing_sec th{
       text-align:right;
       font-weight:normal;
       padding: 0px 13px 0 0;
    }
    .total_pricing_sec .align-right{
        text-align:right;
    }
    .total_pricing_sec .align-center{
        text-align:center;
    }
    .fifth_table{
        background: #fff9f8;
        padding: 30px 40px 30px 40px;
    }
    .fifth_table p{
        margin: 0px 0 12px 0 !important;
        padding: 0;
    }
    .footer{
        background:#fcf9ea;
        padding: 15px 40px 15px 40px;
        margin:7px 0px 0px 0px;
    }
    .footer a{
        float: left;
        width: 40%;
        margin: 0 20px 0 0;
    }
    .footer img{
        width:100%;
    }
    .footer_last table tr td a{
        margin: 0 0px 0 26px;
        width:auto;
    }
    .footer_last table tr td img{
        max-height: 21px;
    }

    .order_status_sec{
        padding: 0px 40px 30px 37px;
    }
    .order_status_sec .order_status_box td{
        padding: 20px 0px 20px 0px;
        background:#f9f9f9;
        border-radius: 10px;
    }
    .order_status_sec .order_status_img{
        width:25px;
    }
    .order_status_sec img{
        width:16px
    }
    .order_status_text{
        font-size:11px;
        font-family: Arial;
        margin:10px 0px 0px 0px;
    }
    .what_next_sec{
        line-height: 22px;
    }
    .what_next_sec ul{
        margin: 0;
        padding: 0 0 0 14px;
        float: left;
    }
    .what_next_sec ul li{
        line-height: normal;
        margin: 0 0 0px 0;
    }
    .warm_regards{
        padding: 0 0 5px 0;
    }
    
    </style>
</head>

<body>
    <table cellpadding="0" cellspacing="0" align="center" style="background:#fff;padding:0 7px 7px 7px;border: 1.5px solid #ccc;border-top: 0px;width:800px;">
        <tr>
            <td>
                <table cellpadding="0" cellspacing="0">
                    <tbody>
                        <tr>
                            <td align="center" valign="top">
                                <img style="width:100%;" src="https://www.byyu.com/admin/assets_mail/images/banner.png" alt="">
                            </td>
                        </tr>
                    </tbody>
                </table>
                <table class="first_table" cellpadding="0" cellspacing="0" style="">
                    <tbody>
                        <tr>
                            <td align="left">
                                <div class="email_main_heading">Order Cancellation</div>
                                <!-- <div class="email_main_heading">Immediate Action Needed -  Order Cancellation [Order Id]</div> -->
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="secound_heading">Dear {{$data['name']}}</div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="what_next_sec">
                                    <p>I hope you're doing well.</p>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="what_next_sec">
                                    <p>I wanted to let you know that we need to cancel the following order:
                                    </p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                

                <table width="100%" class="second_table" cellpadding="0" cellspacing="0" style="background:#fff1ee;">
                    <tbody>
                        <tr>                               
                            <td width="50%" align="left" >
                                <table>
                                    <tr>
                                        <td>
                                            <div style="width:200px;margin: 0 auto;">
                                                <img style="width:100%;margin: 0px 0 0px 0;" src="https://www.byyu.com/admin/assets_mail/images/item_cancel.webp" alt="">
                                            </div>
                                        </td>
                                        <td>
                                            <table cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td>
                                                        <div style="padding: 0 0 10px 40px;" class="secound_heading">Order Summary</div>
                                                    </td>
                                                </tr>
                                            </table>                                            
                                            <div class="receiver_details" style="font-weight:bold;">
                                                <p>Order Number: <span style="color:#f03c1a;">{{$data['order_no']}}</span></p>
                                                <p>Order Date: <span style="color:#f03c1a;">{{$data['order_date']}}</span></p>
                                                <p>Customer Name: <span style="color:#f03c1a;">{{$data['receiver_name']}}</span></p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>    
                
                <table cellpadding="0" cellspacing="0" width="100%" style="padding: 0px 40px 20px 40px;">
                    <tr>
                        <td>
                            <div class="what_next_sec">
                                <p style="margin: 10px 0 !important;">Please process this cancellation and stop any charges or shipments related to this order immediately.</p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="what_next_sec">
                                <p style="margin: 10px 0 !important;">We apologize for any inconvenience this may cause and appreciate your quick action on this matter.</p>
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="fifth_table" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td>
                            <p style="margin: 0; line-height: 22px;">
                                Thank you for your understanding and cooperation.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="warm_regards" style="line-height: 22px;">Best regards,</div>
                            <div class="secound_heading" style="line-height: 22px;">The byyu Team</div>
                        </td>
                    </tr>
                </table>

                <table class="footer" cellpadding="0" cellspacing="" width="100%">
                    <tr>
                        <td width="50%">
                            <table>
                                <tr>
                                    <td width="40%">
                                        <a href="https://play.google.com/store/apps/details?id=com.byyu"> <img src="https://www.byyu.com/admin/assets_mail/images/playstore_icon.webp" alt=""></a>
                                        <a href="https://apps.apple.com/us/app/byyu-gifts-flowers-cakes/id6474729123"> <img src="https://www.byyu.com/admin/assets_mail/images/appstore_icon.webp" alt=""></a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td width="15%"></td>
                        <td class="footer_last" width="35%" align="right">
                            <table>
                                <tr>
                                    <td>
                                        <a href="https://www.facebook.com/profile.php?id=61552755963187"><img src="https://www.byyu.com/admin/assets_mail/images/facebook.png" alt=""></a>
                                        <a href="https://www.linkedin.com/company/byyu2/about/"><img src="https://www.byyu.com/admin/assets_mail/images/linkedin.png" alt=""></a>
                                        <a href="https://twitter.com/byyu_com"><img src="https://www.byyu.com/admin/assets_mail/images/tiwtter.png" alt=""></a>
                                        <a href="https://www.instagram.com/byyu.ae/"><img src="https://www.byyu.com/admin/assets_mail/images/instagram.png" alt=""></a> 
                                        <a href="https://www.tiktok.com/@byyu.ae/"><img src="https://www.byyu.com/admin/assets_mail/images/tiktok.png" alt=""></a>                                        
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>