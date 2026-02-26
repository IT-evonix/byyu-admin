<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    <style>
    @font-face {
        font-family: Metropolis-Bold;
        src: url('./assets_mail/font/Metropolis-Bold.otf');
    }

    @font-face {
        font-family: Metropolis-Regular;
        src: url('./assets_mail/font/Metropolis-Regular.otf');
    }

    @font-face {
        font-family: CormorantUpright-Bold;
        src: url('./assets_mail/font/CormorantUpright-Bold.ttf');
    }

    body {
        background-color: #e3e3e3;
        font-family: Metropolis-Regular;
    }

    .description_box {
        font-size: 15px;
        line-height: 20px;
        padding: 15px 0 0 0;
    }

    .total_amount {
        font-family: Metropolis-Regular;
        font-size: 15px;
        padding: 20px 0 20px 0;
        margin: 0;
        color: #25B7B5;
        display: inline-block;
    }

    ul {
        margin: 0;
        padding: 0;
    }

    ul li {
        margin-left: 30px;
    }

    .red_button {
        background-color: #bb8039;
        color: #fff;
        padding: 15px 40px;
        border-radius: 100px;
        text-decoration: none;
        border: 0;
        transition-duration: .3s;
        text-transform: uppercase;
    }

    .red_button:hover {
        color: #fff;
        margin-left: 10px;
        box-shadow: 0 5px 5px #0003;
    }

    .welcome {
        font-size: 35px;
        font-family: CormorantUpright-Bold;
        color: #e20312;
    }

    .happy {
        font-size: 28px;
        font-family: CormorantUpright-Bold;
        color: #e20312;
    }

    .sub_welcome {
        font-size: 20px;
    }

    .padding_20 {
        padding: 0px 0 10px 0;
    }

    .market-btn {
        display: inline-block;
        padding: 0.3125rem 0.875rem;
        padding-left: 2.8125rem;
        -webkit-transition: border-color 0.25s ease-in-out, background-color 0.25s ease-in-out;
        transition: border-color 0.25s ease-in-out, background-color 0.25s ease-in-out;
        border: 1px solid #e7e7e7;
        background-position: center left 0.75rem;
        background-color: #fff;
        background-size: 1.5rem 1.5rem;
        background-repeat: no-repeat;
        text-decoration: none;
        border-radius: 8px;
    }

    .market-btn .market-button-title {
        display: block;
        color: #222;
        font-size: 1.125rem;
    }

    .market-btn .market-button-subtitle {
        display: block;
        margin-bottom: 5px;
        color: #888;
        font-size: 0.75rem;
    }

    .market-btn:hover {
        background-color: #f7f7f7;
        text-decoration: none;
    }

    .apple-btn {
        background-image: url("assets_mail/images/apple.png");
    }

    .google-btn {
        background-image: url("assets_mail/images/google-store.png");
    }

    .market-btn-light {
        border-color: rgba(255, 255, 255, 0.14);
        background-color: rgba(0, 0, 0, 0);
    }

    .market-btn-light .market-button-title {
        color: #fff;
    }

    .market-btn-light .market-button-subtitle {
        color: rgba(255, 255, 255, 0.6);
    }

    .market-btn-light:hover {
        background-color: rgba(255, 255, 255, 0.06);
    }

    .market-btn-light.apple-btn {
        background-image: url("assets_mail/images/apple.png");
    }

    .table_recipes {
        border-spacing: 8px;
        margin-bottom: 0;
    }

    .table_recipes thead th {
        color: #fff;
    }

    .table_recipes,
    .table_recipes tr,
    .table_recipes th,
    .table_recipes td {
        border: none;
    }

    .table_recipes,
    .table_recipes tr,
    .table_recipes th,
    .table_recipes td {
        border-collapse: separate;
    }

    .table_recipes td {
        background-color: #F5F5F5 !important;
    }

    .table_recipes thead tr {
        background-color: #BF0808;
    }

    .table_recipes>:not(caption)>*>* {
        padding: .8rem 1.5rem;
    }

    .footer_icon img {
        margin: 0 8px 10px 0;
        width: 20px;
    }
    .product_imgbox img{
        width: 150px;
    }

    .summary_listing {
        background-color: #fafafa;
        padding: 20px 10px;
    }

    .summary_heading {
        font-size: 18px;
        font-weight: 900;
        padding: 0 0 10px 0;
    }

    .summary_table td {
        padding: 5px 5px 5px 0;
        vertical-align: baseline;
        border-bottom: 1px dashed;
    }

    td.last_child {
        border: 0;
        font-weight: bold;
    }

    td.last_child:nth-child(2) {
        color: #e20312;
    }

    .product_imgbox img {
        max-width: 130px;
    }

    .product_imgbox {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .product_imgbox span {
        display: block;
        margin: auto 0;
    }

    .product_table th {
        font-size: 18px;
        padding: 20px;
        background-color: #fafafa;
    }

    .product_table {
        width: 100%;
    }

    .product_table tbody td {
        padding: 20px 0;
        border-bottom: 1px dashed #ccc;
    }

    .right_align ul li {
        list-style-type: none;
        line-height: 30px;
    }

    .right_align {
        text-align: end;
    }

    span.left_margin {
        margin: 0 0 0 40px;
    }

    /* Order Track Start*/

    .order_status_row {
        display: flex;
        text-align: center;
        justify-content: space-between;
    }

    .order-status-box {
        font-size: 13px;
        text-align: center;
        background-image: linear-gradient(to top, #fee9e9, #feeeee, #fff3f4, #fff9f9, #fffefe);
        border-radius: 10px;
        padding: 6px !important;
        line-height: 16px;
        margin: 15px 0 0 0;
        border-bottom: none !important;
        width: 20%;
        min-height: 60px;
        position: relative;
        border: 1px solid #fee48f !important;
    }

    .order-status_active {
        background-image: linear-gradient(to top, #ffda77, #fee28a, #fdea9d, #fef1b1, #fff8c4);
        font-weight: bold;
    }

    .order-status_active .active-img {
        width: 27px;
        height: 27px;
        margin: -18px 0 8px 0;
    }

    .order-status-box span {
        width: 100%;
        float: left;
        text-align: center;
    }

    .order-status-box .disabled-img {
        width: 27px;
        height: 27px;
        margin: -18px 0 8px 0;
    }

    .gree_arrow {
        padding: 5px !important;
        border-bottom: none !important;
        margin: 45px 0 0 0;
    }

    .gree_arrow img {
        width: 16px;
    }

    .footer_playstore_icons {
        display: flex;
    }

    .footer_playstore_icons img {
        max-width: 150px;
    }

    .play_stoar_margin {
        margin: 0 0 0 10px;
    }
    
    .total_text {
        color:#f03613;
        font-family: Metropolis-Bold;
    }
    
    .red_color {
        color:#e20312;
    }
    
    .green_color {
        color:#26b312;
    }
    
    .adderess_fixbox {
        width: 90px;
        display: inline-block;
    }
    /* .order-status_complate{
            background-image: linear-gradient(to top, #ffda77, #fee28a, #fdea9d, #fef1b1, #fff8c4);
            font-weight: bold;
        } */


    /* Order Track End*/
    </style>
</head>

<body>
    <table cellpadding="0" cellspacing="0" width="800" align="center" bgcolor="#f3e2b3"
        style="font-family: Metropolis-Regular;">
        <tr>
            <td align="center" valign="top">
                <img src="{{ENV('APP_URL')}}assets_mail/images/banner-new.png" alt="">
            </td>
        </tr>
        <tr>
            <td align="left" valign="top">
                <table cellpadding="0" cellspacing="0" width="100%" align="center" valign="top" style="margin: 40px 0;">
                    <tr>
                        <td align="left" width="5%" valign="top"></td>
                        <td align="left" width="90%" valign="top" bgcolor="#ffffff"
                            style="padding: 20px; border-radius: 8px;-webkit-box-shadow: 0px 0px 12px 0px rgba(0,0,0,0.31); box-shadow: 0px 0px 12px 0px rgba(0,0,0,0.31);">
                            <table cellpadding="0" cellspacing="0" width="100%" align="center" valign="top">
                                <tr>
                                    <td colspan="3" align="center">
                                        <img src="assets_mail/images/confirm.png" alt="">
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" class="padding_20">
                                        <span class="welcome">Your Order is Ready For Pickup</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" width="3%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 20px; padding: 0px 0 10px 0; color: #7a7a7a;">
                                        Dear <?php echo $data['name'];?>,</td>
                                </tr>
                                <tr>
                                    <td align="left" width="3%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 0px 0 10px 0; line-height: 20px;">
                                        Great news! Your byyu Product ID (<?php echo $data['order_no'];?>) is carefully
                                        packed and ready for
                                        our delivery partner to collect it soon! We know you're eager to get your
                                        special surprise on its way to your loved one. 🎁</td>
                                </tr>
                                <tr>
                                    <td class="summary_heading" align="left" width="3%" valign="top">
                                        Here's what's next:
                                    </td>
                                </tr>
                                <!-- <tr>
                                    <td align="center" width="3%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 0px 0 10px 0; line-height: 20px;">
                                        Our dedicated delivery partner will pick up your gift shortly.
                                        Once picked up, you can track the delivery progress in real-time with this link:
                                        <a href="https://byyu.com/contactus"
                                            style="color: #e20312; text-decoration: none; font-weight: bold;">Click
                                            Here</a>

                                    </td>
                                </tr> -->
                                <!--<tr>-->
                                <!--    <td align="left" width="3%" valign="top"-->
                                <!--        style="font-family: Metropolis-Regular; font-size: 15px; padding: 0px 0 10px 0; line-height: 20px;">-->
                                <!--        We'll also send you a notification once the gift is out for delivery to its-->
                                <!--        final destination.-->
                                <!--    </td>-->
                                <!--</tr>-->
                                <tr>
                                    <td align="left" width="3%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 0px 0 10px 0; line-height: 20px;">
                                        <ul>
                                            <li>Our dedicated delivery partner will pick up your gift shortly.</li>
                                            <li>We'll also send you a notification once the gift is out for delivery to its final destination.</li>
                                        </ul>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0 30px 0 !important">
                                        <table class="summary_table">
                                            <tbody>
                                                <tr>
                                                    <td align="center" width="3%" valign="top"
                                                        style="padding: 5px 5px 10px 0;border-bottom: none !important;font-family: Metropolis-Bold; font-size: 20px;">
                                                        Order Track
                                                    </td>
                                                </tr>
                                                <tr class="order_status_row">
                                                    <td class="order-status-box order-status_active"
                                                        style="position:relative">
                                                        <img style="margin: -18px 0 8px 0;" class="active-img"
                                                            src="{{ENV('APP_URL')}}assets_mail/images/checked-active.png"
                                                            alt=""><span>Order Placed</span>
                                                    </td>
                                                    <td class="gree_arrow">
                                                        <img src="{{ENV('APP_URL')}}assets_mail/images/right-arrow-active.png"
                                                            alt="">
                                                    </td>
                                                    <td class="order-status-box order-status_active"
                                                        style="position:relative">
                                                        <img style="margin: -18px 0 8px 0;" class="active-img"
                                                            src="{{ENV('APP_URL')}}assets_mail/images/checked-active.png"
                                                            alt=""><span>Order Processing</span>
                                                    </td>
                                                    <td class="gree_arrow">
                                                        <img src="{{ENV('APP_URL')}}assets_mail/images/right-arrow-active.png"
                                                            alt="">
                                                    </td>
                                                    <td class="order-status-box order-status_active"
                                                        style="position:relative">
                                                        <img style="margin: -18px 0 8px 0;" class="active-img"
                                                            src="{{ENV('APP_URL')}}assets_mail/images/checked-active.png"
                                                            alt=""><span>Ready For Pickup</span>
                                                    </td>
                                                    <td class="gree_arrow">
                                                        <img src="{{ENV('APP_URL')}}assets_mail/images/right-arrow-active.png"
                                                            alt="">
                                                    </td>
                                                    <td class="order-status-box order-status_complate"
                                                        style="position:relative">
                                                        <img style="margin: -18px 0 8px 0;" class="disabled-img"
                                                            src="{{ENV('APP_URL')}}assets_mail/images/checked-disabled.png"
                                                            alt=""><span>Out For Delivery</span>
                                                    </td>
                                                    <td class="gree_arrow">
                                                        <img src="{{ENV('APP_URL')}}assets_mail/images/right-arrow-inactive.png"
                                                            alt="">
                                                    </td>
                                                    <td class="order-status-box order-status_complate"
                                                        style="position:relative">
                                                        <img style="margin: -18px 0 8px 0;" class="disabled-img"
                                                            src="{{ENV('APP_URL')}}assets_mail/images/checked-disabled.png"
                                                            alt=""><span>Order Completed</span>
                                                    </td>
                                                </tr>
                                                <!-- <tr>
                                                    <td style="border-bottom: none;padding: 0px;">
                                                        <div class="order_status_complate_line"></div>
                                                    </td>
                                                </tr> -->
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" width="3%" valign="top"
                                        style="font-family: Metropolis-Bold; font-size: 20px;">
                                        Order
                                        Details</td>
                                </tr>
                                <tr>
                                    <td width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 10px 0 10px 0; line-height: 20px; width: 100%;">
                                        <table width="100%">
                                            <tr>
                                                <td>
                                                    <div class="summary_listing">
                                                        <div class="summary_heading">Summary</div>
                                                        <div class="summary_content">
                                                            <table class="summary_table" width="100%">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="20%"><strong>Product ID:</strong></td>
                                                                        <td><?php echo $data['order_no'];?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="20%"><strong>Order Date:</strong></td>
                                                                        <td><?php echo $data['order_date'];?></td>
                                                                    </tr>
                                                                    <!--<tr>-->
                                                                    <!--    <td><strong>Estimated Delivery Date:</strong>-->
                                                                    <!--    </td>-->
                                                                    <!--    <td>8 <sup>th</sup> Feb 2024</td>-->
                                                                    <!--</tr>-->
                                                                    <tr>
                                                                        <td width="20%"><strong>Shipping Address:</strong></td>
                                                                        <td>
                                                                            <span class="adderess_fixbox"><strong>Building No.</strong></span>:&nbsp;&nbsp;<?php echo $data['house_no'];?>
                                                                            <br><span class="adderess_fixbox"><strong>Street</strong></span>:&nbsp;&nbsp;<?php echo $data['society'];?>
                                                                            <br><span class="adderess_fixbox"><strong>Area</strong></span>:&nbsp;&nbsp;<?php echo $data['city'];?>
                                                                            <br><span class="adderess_fixbox"><strong>Landmark</strong></span>:&nbsp;&nbsp;<?php echo $data['landmark'];?>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td width="20%" class="last_child">Total Amount:</td>
                                                                        <td class="last_child">AED
                                                                            <?php echo $data['totalproductsmrp'];?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 10px 0 10px 0; line-height: 20px; width: 100%;">
                                        <table class="product_table">
                                            <thead>
                                                <tr>
                                                    <th align="left">Items Shipped</th>
                                                    <th align="left">Qty</th>
                                                    <th align="left">Price</th>
                                                    <th align="left">Delivery Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $total_price=0;
                                                      $coupon_discount=0;?>
                                                @foreach($data['orders_details'] as $ordersdetails)
                                                <tr align="center">
                                                    <td class="product_imgbox">
                                                        <img style="border-right:10px solid #ffffff" src="{{ENV('APP_URL')}}<?php echo str_replace(" ","%20",$ordersdetails->varient_image);?>"
                                                            alt=""
                                                            class="img-fluid"><span>{{$ordersdetails->product_name}}</span>
                                                    </td>
                                                    <td>{{$ordersdetails->qty}}</td>
                                                    <td>AED {{$ordersdetails->price}}</td>
                                                    <td>{{$ordersdetails->delivery_date}}</td>
                                                </tr>
                                                <?php 
                                                $total_price=$total_price+$ordersdetails->price;
                                                $coupon_discount=$coupon_discount+$ordersdetails->coupon_discount;
                                                ?>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 10px 0 10px 0; line-height: 20px; width: 100%;">
                                        <table class="product_table2" width="100%">
                                            <tbody>
                                                <tr align="center">
                                                    <td align="left" width="40%" valign="top"></td>
                                                    <td class="right_align">
                                                        <ul>
                                                            <li>Total product price: <span class="left_margin red_color">AED {{$total_price}}</span></li>
                                                            
                                                            <?php if($data['deliverycharge'] > 0 ){ ?>
                                                            <li>Delivery fees: <span class="left_margin red_color">AED
                                                                    <?php echo $data['deliverycharge'];?></span></li>
                                                            <?php } else { ?>

                                                            <li>Delivery fees: <span class="left_margin red_color">AED
                                                                    <?php echo count($data['orders_details'])*50;?></span>
                                                            </li>
                                                            
                                                            <li>Discounted Delivery fees: <span class="left_margin green_color">AED
                                                                    <?php echo count($data['orders_details'])*50;?></span>
                                                            </li>
                                                            
                                                            <?php } ?>
                                                            <li>Discount price: <span class="left_margin green_color">AED 0</span></li>
                                                            
                                                            
                                                            <li>Coupon Discount: <span class="left_margin green_color">AED
                                                                    <?php echo $coupon_discount;?></span>
                                                            </li>
                                                            
                                                            <li><span class="total_text">Total Amount: <span
                                                                        class="left_margin">AED
                                                                        <?php echo $data['totalproductsmrp'];?></span></span>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 20px 0 10px 0; line-height: 20px;">
                                        Our friendly <a href="https://byyu.com/contactus"
                                            style="color: #e20312; text-decoration: none; font-weight: bold;">support
                                            team</a> is happy to assist!
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 0px 0 10px 0; line-height: 20px;">
                                        Thank you for choosing byyu! We're thrilled to be a part of making someone's day
                                        special.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" class="padding_20">
                                        <span class="happy">Warmly,</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; line-height: 20px; padding: 0 0 10px 0;">
                                        The byyu Team
                                    </td>
                                </tr>
                                <tr align="center"
                                    style="background-color: #f03613; padding: 20px; display: block;border-radius: 8px;">
                                    <td align="center" width="100%" valign="top">
                                        <span>
                                            <span class="footer_icon"><a
                                                    href="https://www.facebook.com/profile.php?id=61552755963187"><img
                                                        src="{{ENV('APP_URL')}}assets_mail/images/footer_facebook.png"
                                                        alt=""></a></span>
                                            <span class="footer_icon"><a href="https://www.instagram.com/byyu.ae/"><img
                                                        src="{{ENV('APP_URL')}}assets_mail/images/footer_instagram.png"
                                                        alt=""></a></span>
                                            <span class="footer_icon"><a
                                                    href="https://www.linkedin.com/company/101379431/admin/settings/"><img
                                                        src="{{ENV('APP_URL')}}assets_mail/images/footer_linkedin.png"
                                                        alt=""></a></span>
                                            <span class="footer_icon"><a href="https://twitter.com/byyu_com"><img
                                                        src="{{ENV('APP_URL')}}assets_mail/images/footer_twitter.png"
                                                        alt=""></a></span>
                                            <!--<span class="footer_icon"><a href=""><img src="{{ENV('APP_URL')}}assets_mail/images/youtube.png"-->
                                            <!--            alt=""></a></span>-->
                                        </span><br>
                                        <span class="footer_playstore_icons">
                                            <span class="footer_icon"><a
                                                    href="https://apps.apple.com/in/app/byyu-gifts-flowers-cakes/id6474729123"><img
                                                        src="{{ENV('APP_URL')}}assets_mail/images/appstore_icon.png" alt="" style="width: 70px;"></a></span>
                                            <span class="footer_icon play_stoar_margin"><a
                                                    href="https://play.google.com/store/apps/details?id=com.byyu"><img
                                                        src="{{ENV('APP_URL')}}assets_mail/images/playstore_icon.png" style="width: 70px;"
                                                        alt=""></a></span>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td align="left " width="5% " valign="top ">
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
</body>

</html>