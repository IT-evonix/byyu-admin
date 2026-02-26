<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order Confirmation - BYYU</title>
  </head>
  <body
    style="margin:0;padding:0;font-family:'Arial',sans-serif;color:#3A1E14;"
  >
    <table
      align="center"
      width="100%"
      cellpadding="0"
      cellspacing="0"
      style="max-width:800px;background-color:#F8F5F2;margin:auto;font-size:11px"
    >
        <!-- Header / Logo -->
        <tr>
            <td style="padding:20px 10px; text-align:left;background-color:#fff;">
            <img src="{{ENV('APP_URL')}}images/email/logo.png" alt="BYYU Logo" style="display:block; border:0; outline:none; text-decoration:none;">
            </td>
        </tr>

        <!-- Title -->
        <tr>
            <td style="padding:20px 10px 10px 10px;">
            <h2 style="margin:0;color:#8B4A26;">
                New Order
            </h2>
            </td>
        </tr>

        <!-- Greeting -->
        <tr>
            <td style="padding:10px 10px 30px 10px;">
            <p style="margin:0;"><b>Dear <?php echo $data['name'];?>,</b></p>
            <p style="margin-top:5px;">
                I hope this email finds you well. We are reaching out to inform you of a new gift order that we have received from one of our valued customers, and we are excited to collaborate with you to fulfill their request.
            </p>
            </td>
        </tr>


        <!-- Order Details -->
        <tr>
            <td style="padding:0 10px 30px 10px;">
            <div style="font-weight:bold; font-size:14px; margin-bottom:10px;">Here are the details of the order:</div>
            <table width="100%" cellpadding="5" cellspacing="0" style="background-color:#fff; border-radius:12px;padding: 5px;">
                <tr>
                <td style="width:50%; font-size:11px; line-height:1.6;">
                    <strong>Customer Name:</strong> <?php echo $data['receiver_name'];?><br>
                    <strong>Delivery Address:</strong>  <a target="_blank" href=""><img src="{{ENV('APP_URL')}}assets_mail/images/Map-Marker-PNG-Picture.png" alt="" width="20" height="20"></a> &nbsp;<?php echo $data['address'];?>
                </td>
                <td style="width:50%; font-size:11px; line-height:1.6;">
                    <strong>Order Id:</strong> <?php echo $data['order_no'];?><br>

                    <?php $timeslot = explode('-',$data['orders_details'][0]->time_slot); 

                        $currentDateTime = strtotime($timeslot[0]);

                        $currentDateTime = $currentDateTime - (30 * 60);

                        $pickupTime = date('h:i A', $currentDateTime);

                    ?>

                    <strong>Pick Up Time:</strong> <?php if(!empty($pickupTime)){ echo $pickupTime; }?><br>
                    <strong>Pick Up Date:</strong> --
                </td>
                </tr>
            </table>
            </td>
        </tr>

        <!-- Message -->
        <tr>
            <td style="padding:0 10px 20px 10px;">
            <h3 style="margin-bottom:10px;">Message:</h3>
            <div style="background-color:#F3EDE7;padding:15px;border-radius:10px;color:#3A1E14;font-size:11px;font-weight:300px;">
                @if(!empty($data['orders_details']))

                    @foreach($data['orders_details'] as $ordersdetails)

                    <p>

                        @if(!empty($ordersdetails->personalized_message))

                        {{$ordersdetails->personalized_message}} 

                        @else

                        -

                        @endif

                    </p>

                    @endforeach

                @endif
            </div>
            </td>
        </tr>

        <tr>
            <td style="padding:0 10px 20px 10px;">
            <h3 style="margin-bottom:10px;">Other Message:</h3>
            <div style="background-color:#F3EDE7;padding:15px;border-radius:10px;color:#3A1E14;font-size:11px;font-weight:300px;">
                @if(!empty($data['orders_details']))

                    @foreach($data['orders_details'] as $ordersdetails)

                    <p>

                        @php
						$messages = json_decode($ordersdetails->other_message, true);
						@endphp

				@if(!empty($messages))
					{{ collect($messages)
						->map(fn($m) => $m['value'])
						->implode('  ') }}
				@endif

                    </p>

                    @endforeach

                @endif
            </div>
            </td>
        </tr>

        <!-- Items Shipped -->
        <tr>
            <td style="padding:0 10px 30px 10px;">
            <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#FDFBF9;border-radius:12px;">
                <?php 
                    $total_price=0;
                    $coupon_discount=0;
                    $paid_by_wallet=0;
                    ?>

                    @foreach($data['orders_details'] as $ordersdetails)
                <tr>
                <td style="width:22%;">
                    <img
                    src="{{ENV('BUNNY_NET_URL')}}<?php echo str_replace(" ","%20",$ordersdetails->varient_image);?>"
                    alt="Dozen Red Roses"
                    style="width:100%;border-radius:10px;"
                    />
                </td>
                <td style="vertical-align:top;">
                    <p style="margin:0;">
                    <strong>Items Shipped: <span style="color:#8B4A26;">{{$ordersdetails->product_name}}</span></strong>
                </p>
                    <br>
                    <br>
                    <table width="100%" cellpadding="5" cellspacing="0" style="border-collapse:collapse;">
                        <tr style="font-weight:bold;background-color:#F6EFE7;">
                        <td>Qty</td>
                        <td>Price</td>
                        <td>Delivery Date and Time slot</td>
                        </tr>
                        <tr>
                        <td style="font-size:10px">{{$ordersdetails->qty}}</td>
                        <td>AED {{$ordersdetails->price}}</td>
                        <td style="text-decoration: none;color: #3A1E14; text-transform: uppercase;">{{$ordersdetails->delivery_date}} <br> {{$ordersdetails->time_slot}}</td>
                        </tr>
                    </table>
                    
                </td>
                </tr>
                <?php 

                        $total_price=$total_price+$ordersdetails->price;

                        $coupon_discount=$coupon_discount+$ordersdetails->coupon_discount;
                        
                        $paid_by_wallet=$paid_by_wallet+$ordersdetails->paid_by_wallet;
                        

                        ?>

                        @endforeach
            </table>
            </td>
        </tr>

        <!-- Footer Text -->
        <tr>
            <td
            style="padding:20px 10px;border-top:1px solid #E6D5C3;font-size:11px;"
            >
            <p>
                The customer's satisfaction is our priority, and we trust in your expertise to ensure the timely and accurate processing of this order. Your attention to detail and commitment to quality are greatly appreciated.
            </p>
            <p>We kindly request that you proceed with preparing the gift item as per the specifications provided. If there are any questions or clarifications needed regarding the order details, please do not hesitate to reach out to us promptly.</p>
            <p>Additionally, if there are any updates or changes to the order status, including tracking information once the item has been dispatched, please keep us informed accordingly.</p>
            <p>We are confident in your ability to provide excellent service, and we look forward to a successful collaboration on this order.</p>
            <p>Thank you for your prompt attention to this matter. Should you require any further information or assistance, please feel free to contact us at your earliest convenience.</p>

            
            <p style="margin-top:10px;">Warm regards, <br /><b style="color:#8B4A26;">The BYYU Team</b></p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background-color:#E6D5C3;padding:20px 10px;justify-content:space-between;text-align:center;display:flex;align-items: center;justify-content: space-between;">
                <p style="margin:0 0 0px 0;display:flex;align-items:center;width:50% !important;float:left">
                <a href="https://play.google.com/store/apps/details?id=com.byyu" style="display:flex;"><img src="{{ENV('APP_URL')}}images/email/google-store.webp" alt="Google Play" style="margin-right:10px; border:0;max-height:23px"></a>
                <a href="https://apps.apple.com/us/app/byyu-gifts-flowers-cakes/id6474729123" style="display:flex;"><img src="{{ENV('APP_URL')}}images/email/app-store.webp" alt="App Store" style="border:0;max-height:23px"></a>
                </p>
                <p style="margin:0;display:flex;width:50% !important;align-items:center; gap:7px;float:right;justify-content:end;">
                <a href="https://www.facebook.com/profile.php?id=61552755963187" style="display:flex;align-items:center;"><img src="{{ENV('APP_URL')}}images/email/fb.png" alt="Facebook" style="margin:0 5px; border:0;max-height: 21px;"></a>
                <a href="https://www.linkedin.com/company/byyu2/about/" style="display:flex;align-items:center;"><img src="{{ENV('APP_URL')}}images/email/linkdin.png" alt="LinkedIn" style="margin:0 5px; border:0;max-height: 24px;"></a>
                <a href="https://twitter.com/byyu_com" style="display:flex;align-items:center;"><img src="{{ENV('APP_URL')}}images/email/x.png" alt="X" style="margin:0 5px; border:0;max-height: 21px;"></a>
                <a href="https://www.instagram.com/byyu.ae/" style="display:flex;align-items:center;"><img src="{{ENV('APP_URL')}}images/email/insta.png" alt="Instagram" style="margin:0 5px; border:0;max-height: 24px;"></a>
                <a href="https://www.tiktok.com/@byyu.ae/" style="display:flex;align-items:center;"><img src="{{ENV('APP_URL')}}images/email/tiktok.png" alt="TikTok" style="margin:0 5px; border:0;max-height: 22px;"></a>
                </p>
            </td>
        </tr>

    </table>
  </body>
</html>
