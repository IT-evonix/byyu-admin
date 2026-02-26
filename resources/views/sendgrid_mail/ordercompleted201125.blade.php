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

        font-family: arial !important;

        font-size: 15px !important;

        color: #1b1b1b;

    }

    .first_table{

        padding: 43px 40px 30px 40px;

    }

    .first_table p{

        margin: 18px 0 0 0;

        padding: 0;

        font-family: arial !important;

        font-size: 15px !important;

    }

    .second_table{

        padding: 20px 40px 35px 40px;

        margin: 0 0 35px 0;

    }



    .receiver_details{

        font-family:Arial;

        text-align:center;

    }

    .receiver_details .heading{

        font-weight:bold;

        text-align:left;

    }

    .receiver_details p{

        padding: 10px 0 0 0;

        margin:0px;

        font-family: arial !important;

        font-size: 15px !important;

    }

    .third_table tr th{

        background: #f9f9f9;

        padding: 15px 4px 15px 0px;

        text-align: center;

        font-family: arial !important;

        font-size: 15px !important;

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

        font-family: arial !important;

        font-size: 15px !important;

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

       font-family: arial !important;

        font-size: 15px !important;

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

        font-family: arial !important;

        font-size: 15px !important;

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



    .what_next_sec ul{

        margin: 0;

        padding: 0 0 0 14px;

    }

    .what_next_sec ul li{

        line-height: normal;

        margin: 0 0 10px 0;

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

                                <img style="width:100%;" src="images/banner.png" alt="">

                            </td>

                        </tr>

                    </tbody>

                </table>

                <table class="first_table" cellpadding="0" cellspacing="0" style="">

                    <tbody>

                        <tr>

                            <td align="left">

                                <div class="email_main_heading">Your Order is Completed</div>

                            </td>

                        </tr>

                        <tr>

                            <td>

                                <div class="secound_heading">Dear <?php echo ucfirst($data['name']);?>,</div>

                            </td>

                        </tr>

                        <tr>

                            <td>

                                <div class="what_next_sec">

                                    <p>Wonderful news! Your product (<?php echo $data['order_no'];?>) has been successfully delivered, ready to spark joy for your loved one! We hope they cherish this thoughtful present from you. 🎁</p>

                                    <p>Did you add a personalized message?</p>

                                    <p>If you included a heartfelt message through our app or website, it's sure to make the gift even more special and memorable.</p>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

                <table>

                    <tr>

                        <td align="left">

                            <div style="padding: 0px 0px 10px 37px;" class="secound_heading">Order Track</div>

                        </td>

                    </tr>

                </table>

                <table class="order_status_sec" width="100%" cellpadding="0" cellspacing="4">

                    <tr class="order_status_box">

                        <td width="16%" align="center">

                            <img class="order_status_img" src="{{ENV('APP_URL')}}assets_mail/images/order_status_tick.png" alt="">

                            <div class="order_status_text">Order <br>Confirmed</div>

                        </td>                        

                        <td style="background: none;" width="4%" align="center"><img src="{{ENV('APP_URL')}}assets_mail/images/next_order_arrow.png" alt=""></td>

                        <td width="16%" align="center">

                        <img class="order_status_img" src="{{ENV('APP_URL')}}assets_mail/images/order_status_tick.png" alt="">

                            <div class="order_status_text">Ready For <br> Pickup</div>

                        </td>

                        <td style="background: none;" width="4%" align="center"><img src="{{ENV('APP_URL')}}assets_mail/images/next_order_arrow.png" alt=""></td>

                        <td width="16%" align="center">

                            <img class="order_status_img" src="{{ENV('APP_URL')}}assets_mail/images/order_status_tick.png" alt="">

                            <div class="order_status_text">Order <br> Dispatched</div>

                        </td>

                        <td style="background: none;" width="4%" align="center"><img src="{{ENV('APP_URL')}}assets_mail/images/next_order_arrow.png" alt=""></td>

                        <td width="16%" align="center">

                            <img class="order_status_img" src="{{ENV('APP_URL')}}assets_mail/images/order_status_tick.png" alt="">

                            <div class="order_status_text">Order <br> Delivered</div>

                        </td>

                    </tr>

                </table>



                <table>

                    <tr>

                        <td align="left">

                            <div style="padding: 0px 0px 10px 37px;" class="secound_heading">Order Details</div>

                        </td>

                    </tr>

                </table>



                <table width="100%" class="second_table" cellpadding="0" cellspacing="0" style="background:#fff1ee;">

                    <tbody>

                        <tr>

                            <td width="50%">

                                <table  cellpadding="0" cellspacing="0" >

                                    <tr>

                                        <td>

                                            <div style="color:#f03c1a;width:300px;border-bottom:1.4px solid #dcd0cd;padding:0 0 11px 0;" class="secound_heading">Receiver Details</div>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td>

                                            <div class="receiver_details">

                                                <p class="heading"><?php echo $data['receiver_name'];?></p>

                                                <p class="heading">+<?php echo $data['receiver_country_code'];?> <?php echo $data['receiver_phone'];?></p>

                                            </div>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td>

                                            <table class="receiver_details1" style="padding:17px 0px 0px 0px"  cellpadding="0" cellspacing="0" >

                                                <tr>

                                                    <td><p>Building No.: </p> </td> <td> <?php echo $data['house_no'];?></td>                                                    

                                                </tr>

                                                <tr>

                                                    <td><p>Street: </p></td> <td><?php echo $data['society'];?></td>                                                    

                                                </tr>

                                                <tr>

                                                    <td><p>Area: </p></td> <td><p><?php echo $data['city'];?></p></td>                                                    

                                                </tr>

                                                <tr>

                                                    <td><p>Landmark:</p> </td> <td><p><?php echo $data['landmark'];?></p></td>                                                    

                                                </tr>

                                                <tr>

                                                    <td><p>Emirate: </p></td> <td><p>Dubai</p></td>                                                    

                                                </tr>

                                            </table>

                                        </td>

                                    </tr>

                                </table>

                            </td>

                               

                            <td width="50%" align="center" >

                                <table>

                                    <tr>

                                        <td>

                                            <div style="width:90px;margin: 0 auto;">

                                                <img style="width:100%;margin: 0px 0 8px 0;" src="images/shopping-list.png" alt="">

                                            </div>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td>

                                            <div class="receiver_details" style="font-weight:bold;">

                                                <div style="color:#f03c1a;" class="secound_heading">Order Summary</div>    

                                                <p>Order ID: <span style="color:#f03c1a;">#<?php echo $data['order_no'];?></span></p>

                                                <p>Order Date: <span style="color:#f03c1a;"><?php echo $data['order_date'];?></span></p>

                                                <p>Total Amount: <span style="color:#f03c1a;">AED <?php echo $data['totalproductsmrp'];?></span></p>

                                            </div>

                                        </td>

                                    </tr>

                                </table>

                            </td>

                        </tr>

                    </tbody>

                </table>

                

                <table width="100%" cellpadding="0" cellspacing="0" style="padding: 20px 0 20px 40px;

                background: #fcf9ea; margin: 0 0 30px 0;">

                    <tr>

                        <td>

                            <div class="secound_heading" style="padding: 0 0 10px 0;">

                                Message:

                            </div>

                            @if(!empty($data['orders_details']))

                                @foreach($data['orders_details'] as $ordersdetails)

                                <div class="msg_text">

                                    @if(!empty($ordersdetails->personalized_message))

                                    {{$ordersdetails->personalized_message}} - <span style="font-weight:bold;"><?php echo $data['receiver_name'];?></span>

                                    @else

                                    -

                                    @endif

                                </div>

                                @endforeach

                            @endif

                        </td>

                    </tr>

                </table>

                

                <table width="100%" class="third_table" cellpadding="0" cellspacing="4">

                    <thead>

                        <tr>

                            <th width="40%" style="padding: 15px 4px 15px 37px;text-align:left;" align="left">Items Shipped</th>

                            <th width="8%" align="left">Qty</th>

                            <th width="20%" align="left">Price</th>

                            <th width="32%" align="left">Delivery Date and Time slot</th>

                        </tr>

                    </thead>  

                    <tbody>

                        <!-- <tr>                            

                            <td width="40%" style="padding: 15px 4px 15px 37px;">

                                <table  cellpadding="0" cellspacing="0" >

                                    <tr>

                                        <td width="30%" style="padding:0px;border-radius: 5px;"><img src="images/flower.webp" alt=""></td>

                                        <td width="70%" style="padding: 0 0 0 30px;border-bottom:none;"> <span>Spark</span></td>

                                    </tr>

                                </table>

                            </td>

                            <td width="8%" align="center">1</td>

                            <td width="20%" align="center">AED 140</td>

                            <td width="32%" align="center">14-03-2024 <br> 12:00 pm - 04:00 pm</td>

                        </tr>   

                        <tr>

                            <td style="border-bottom:1px solid #ccc;" colspan="4"></td>

                        </tr>  -->                   

                        <?php $total_price=0;

                        $coupon_discount=0;?>

                        @foreach($data['orders_details'] as $ordersdetails)

                         <tr>                            

                            <td width="40%" style="padding: 15px 4px 15px 37px;">

                                <table  cellpadding="0" cellspacing="0" >

                                    <tr>

                                        <td width="30%" style="padding:0px;border-radius: 5px;"><img src="{{ENV('APP_URL')}}<?php echo str_replace(" ","%20",$ordersdetails->varient_image);?>" alt=""></td>

                                        <td width="70%" style="padding: 0 0 0 30px;border-bottom:none;"> <span>{{$ordersdetails->product_name}}</span></td>

                                    </tr>

                                </table>

                            </td>

                            <td width="8%" align="center">{{$ordersdetails->qty}}</td>

                            <td width="20%" align="center">AED {{$ordersdetails->price}}</td>

                            <td width="32%" align="center">{{$ordersdetails->delivery_date}} <br> {{$ordersdetails->time_slot}}</td>

                        </tr>   

                        <tr>

                            <td style="border-bottom:1px solid #ccc;" colspan="4"></td>

                        </tr>

                        <?php 

                        $total_price=$total_price+$ordersdetails->price;

                        $coupon_discount=$coupon_discount+$ordersdetails->coupon_discount;

                        ?>

                        @endforeach

                    </tbody>  

                </table>



                <table class="forth_table" align="right" cellpadding="0" cellspacing="0">

                    <tr>

                        <td align="right">

                            <table class="total_pricing_sec" cellpadding="0" cellspacing="4">

                                <tr width="100%">

                                    <th>Total Product Price:</th>

                                    <td>AED</td>

                                    <td class="align-right">{{$total_price}}</td>

                                    <td class="align-center">(+)</td>

                                </tr>

                                <?php if($data['deliverycharge'] > 0 ){ ?>

                                    <tr width="100%">

                                        <th>Delivery Fee:</th>

                                        <td>AED</td>

                                        <td class="align-right"><?php echo number_format($data['deliverycharge'],2);?></td>

                                        <td class="align-center">(+)</td>

                                    </tr>

                                <?php } else { ?>

                                    <tr width="100%">

                                        <th>Delivery Fee:</th>

                                        <td>AED</td>

                                        <td class="align-right"><?php echo number_format($data['deliverycharge'],2);?></td>

                                        <td class="align-center">(+)</td>

                                    </tr>

                                    <tr width="100%">

                                        <th>Delivery Fee Discount:</th>

                                        <td>AED</td>

                                        <td class="align-right"><?php echo count($data['orders_details'])*50;?></td>

                                        <td class="align-center">(-)</td>

                                    </tr>

                              

                                <?php } ?>

                                <tr>

                                    <th>Product Price Discount:</th>

                                    <td>AED</td>

                                    <td class="align-right">0</td>

                                    <td class="align-center">(-)</td>

                                </tr>

                                <tr width="100%">

                                    <th>Coupon Discount @if(!empty($data['coupon_code']))({{$data['coupon_code']}})@endif:</th>

                                    <td>AED</td>

                                    <td class="align-right"><?php echo number_format($coupon_discount,2);?></td>

                                    <td class="align-center">(-)</td>

                                </tr>

                                <tr width="100%">

                                    <th>Total:</th>

                                    <td>AED</td>

                                    <td class="align-right"><?php echo number_format($data['totalproductsmrp'],2);?></td>

                                </tr>

                            </table>

                        </td>

                    </tr>

                </table>



                <table class="fifth_table" cellpadding="0" cellspacing="0" width="100%">

                    <tr>

                        <td>

                            <p style="margin: 0; line-height: 20px;">

                            Thank you for choosing byyu to share happiness. We appreciate your business and hope you and your recipient love the gift!

                                </p>

                        </td>

                    </tr>

                    <tr>

                        <td>

                        <div class="secound_heading">Happy Gifting</div>

                        </td>

                    </tr>

                </table>



                <table class="footer" cellpadding="0" cellspacing="" width="100%">

                    <tr>

                        <td width="50%">

                            <table>

                                <tr>

                                    <td width="40%">

                                        <a href="https://play.google.com/store/apps/details?id=com.byyu"> <img src="{{ENV('APP_URL')}}assets_mail/images/playstore_icon.webp" alt=""></a>

                                        <a href="https://apps.apple.com/us/app/byyu-gifts-flowers-cakes/id6474729123"> <img src="{{ENV('APP_URL')}}assets_mail/images/appstore_icon.webp" alt=""></a>

                                    </td>

                                </tr>

                            </table>

                        </td>

                        <td width="15%"></td>

                        <td class="footer_last" width="35%" align="right">

                            <table>

                                <tr>

                                    <td>

                                        <a href="https://www.facebook.com/profile.php?id=61552755963187"><img src="{{ENV('APP_URL')}}assets_mail/images/facebook.png" alt=""></a>

                                        <a href="https://www.linkedin.com/company/byyu2/about/"><img src="{{ENV('APP_URL')}}assets_mail/images/linkedin.png" alt=""></a>

                                        <a href="https://twitter.com/byyu_com"><img src="{{ENV('APP_URL')}}assets_mail/images/tiwtter.png" alt=""></a>

                                        <a href="https://www.instagram.com/byyu.ae/"><img src="{{ENV('APP_URL')}}assets_mail/images/instagram.png" alt=""></a> 

                                        <a href="https://www.tiktok.com/@byyu.ae/"><img src="{{ENV('APP_URL')}}assets_mail/images/tiktok.png" alt=""></a>                                        

                                    </td>

                                </tr>

                            </table>

                        </td>

                </table>

            </td>

        </tr>

    </table>

</body>



</html>