<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order Ready For Pickup - BYYU</title>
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
            Your Order is Ready For Pickup
          </h2>
        </td>
      </tr>

      <!-- Greeting -->
      <tr>
        <td style="padding:10px 10px 30px 10px;">
          <p style="margin:0;"><b>Dear <?php echo $data['name'];?>,</b></p>
          <p style="margin:0; line-height:1.6;">
             Great news! Your BYYU Product ID (<?php echo $data['order_no'];?>) is carefully packed and ready for our delivery partner to collect it soon! We know you're eager to get your special surprise on its way to your loved one. 🎁
          </p>
          <p style="margin:0; font-size:14px; line-height:1.6;">Here's what's next:</p>
          <ul class="">
              <li style="margin:0; line-height:1.6;">Our dedicated delivery partner will pick up your gift shortly.</li>
              <li style="margin:0; line-height:1.6;">We'll also send you a notification once the gift is out for delivery to its final destination.</li>
          </ul>
        </td>
      </tr>

      <!-- Order Track -->
      <tr>
        <td style="padding:0 10px 30px 10px;">
          <h3 style="margin-bottom:15px;">Order Track:</h3>
          <table width="100%" cellpadding="0" cellspacing="0" style="text-align:center;" >
            <tr style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
              <td style="background-color:#FDFBF9;border-radius:20px;padding:20px;width: 19%;">
                <p style="margin:0;">
                    <img style="max-height:25px;" src="{{ENV('APP_URL')}}images/email/tick1.png" alt="">
                    <br /> <strong style="color: #3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%;">Order Placed</strong>
                </p>
              </td>
              <td style="background-color:#FDFBF9;border-radius:20px;padding:20px;width: 19%;">
                <p style="margin:0;">
                    <img style="max-height:25px;" src="{{ENV('APP_URL')}}images/email/tick.png" alt=""> <br>
                  <strong style="color:#3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%;">Order Processing</strong>
                </p>
              </td>
              <td style="background-color:#FDFBF9;border-radius:20px;padding:20px;width: 19%;">
                <p style="margin:0;">
                    <img style="max-height:25px;" src="{{ENV('APP_URL')}}images/email/tick.png" alt=""> <br>
                  <strong style="color:#3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%;">Ready For Pickup</strong>
                </p>
              </td>
              <td style="background-color:#FDFBF9;border-radius:20px;padding:20px;width: 19%;">
                <img style="max-height:25px;" src="{{ENV('APP_URL')}}images/email/tick.png" alt=""> <br>
                <p style="margin:0;">
                  <strong style="color:#3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%;">Out For Delivery</strong>
                </p>
              </td>
              <td style="background-color:#FDFBF9;border-radius:20px;padding:20px;width:19%;">
                <img style="max-height:25px;" src="{{ENV('APP_URL')}}images/email/tick.png" alt=""> <br>
                <p style="margin:0;">
                  <strong style="color:#3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%;">Order Completed</strong>
                </p>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <!-- Order Details -->
      <tr>
        <td style="padding:0 10px 30px 10px;">
          <h3 style="margin-bottom:10px;">Order Details:</h3>
          <table
            width="100%"
            cellpadding="10"
            cellspacing="0"
            style="border-radius:12px;"
          >
            <tr style="background-color: #fff;border-radius:20px;padding:10px;display: flex;justify-content: space-between;">
              <td class="order_summary_box" style="vertical-align:top;width:40%;background-color: #fff;">
                <p style="margin:0;color:#8B4A26;font-weight:bold;">
                  Order Summary
                </p>
                <p style="margin:5px 0 0 0;">Order ID: <b>#<?php echo $data['order_no'];?></b></p>
                <p style="margin:5px 0 0 0;">Order Date: <b><?php echo $data['order_date'];?></b></p>
                <p style="margin:5px 0 0 0;">Total Amount: <b>AED <?php echo $data['totalproductsmrp'];?></b></p>
              </td>

              <td class="receiver_details_box" style="vertical-align:top;width:60%;background-color:#FAF1E9;border-radius: 0px 20px 20px 0px;">
                <p style="margin:0;color:#8B4A26;font-weight:bold;">
                  Receiver Details
                </p>
                <p style="margin:5px 0 0 0;display: flex;gap: 10px;align-items: center;">Building No.: <a target="_blank" href=""><img src="{{ENV('APP_URL')}}images/email/location_icon.png" alt="" width="12" height="14" style="margin:3px 0 0 2px"></a> <?php echo $data['house_no'];?></p>
                <p style="margin:5px 0 0 0;">Street: <?php echo $data['society'];?></p>
                <p style="margin:5px 0 0 0;">Area: <?php echo $data['city'];?></p>
                <p style="margin:5px 0 0 0;">Landmark: <?php echo $data['landmark'];?></p>
                <p style="margin:5px 0 0 0;">Emirate: Dubai</p>
              </td>

            </tr>
          </table>
        </td>
      </tr>

      <!-- Items Shipped -->
      <tr>
        <td style="padding:0 10px 30px 10px;" >
          <!--  AED <?php echo $data['totalproductsmrp'];?> -->
          <table width="100%" cellpadding="15" cellspacing="0" style="background-color:#FDFBF9;border-radius:12px;">
            <?php $total_price=0;
              $coupon_discount=0;?>
              @foreach($data['orders_details'] as $ordersdetails)
            <tr>
            <td style="width:22%;">
                <img src="{{ENV('APP_URL')}}<?php echo str_replace(" ","%20",$ordersdetails->varient_image);?>"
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
                      <td>{{$ordersdetails->qty}}</td>
                      <td style="font-size:10px">AED {{$ordersdetails->price}}</td>
                      <td style="text-decoration: none;color: #3A1E14;">{{$ordersdetails->delivery_date}}</td>
                      </tr>                        
                  </table>                    
              </td>
            </tr>
              <?php 
                $total_price=$total_price+$ordersdetails->price;
                $coupon_discount=$coupon_discount+$ordersdetails->coupon_discount; ?>
              @endforeach              
          </table>
        </td>
      </tr>

      <!-- Total -->
      <tr style="display:flex;flex-wrap:nowrap;justify-content: space-between;">
        <!-- <td style="width:45%;"> &nbsp;</td> -->
        <td style="padding:0 20px 40px 20px;width:67%;">
          <p style="margin:3px 0;width: 100%;">
            <span style="width:46%;display:inline-block;text-align:left;font-weight:150px;">Total Product Price:</span> 
            <b style="width:110px;text-align:left;margin: 0 0 0 10px;display:inline-block;">AED {{$total_price}} </b></p>
          <?php if($data['deliverycharge'] > 0 ){ ?> <p style="margin:3px 0;width:100%;">
              <span style="width:46%;display:inline-block;text-align:left;font-weight:150px;">Delivery Fees:</span> 
              <b style="width:110px;text-align:left;margin: 0 0 0 10px;display:inline-block;">AED <?php echo $data['deliverycharge'];?></b></p> <?php } else { ?>
           <p style="margin:3px 0;width:100%;">
              <span style="width:46%;display:inline-block;text-align:left;font-weight:150px;">Discounted Delivery fees:</span> 
              <b style="width:110px;text-align:left;margin: 0 0 0 10px;display:inline-block;">AED <?php echo count($data['orders_details'])*50;?></b></p>
          <?php } ?>   
          <p style="margin:3px 0;width:100%;">
              <span style="width:46%;display:inline-block;text-align:left;font-weight:150px;">Discount Price:</span> 
              <b style="width:110px;text-align:left;margin: 0 0 0 10px;display:inline-block;">AED 0</b></p> 
          <p style="margin:3px 0;width:100%;">
              <span style="width:46%;display:inline-block;text-align:left;font-weight:150px;">Coupon Discount @if(!empty($data['coupon_code']))({{$data['coupon_code']}})@endif:</span> 
              <b style="width:110px;text-align:left;margin: 0 0 0 10px;display:inline-block;">AED <?php echo $coupon_discount;?></b></p>
          <p style="margin:10px 0;width:100%;">
              <span style="width:46%;display:inline-block;text-align:left;font-weight:150px;">Total:</span> 
              <b style="width:110px;text-align:left;margin: 0 0 0 10px;display:inline-block;">AED <?php echo $data['totalproductsmrp'];?></b></p>
        </td>
      </tr>

      <!-- Footer Text -->
      <tr>
          <td style="padding:20px 10px;border-top:1px solid #E6D5C3;font-size:11px;">
          <p>
            Our friendly <a href="https://byyu.com/contactus" style="color:#8B4A26;text-decoration:none;font-weight:bold;">support team</a> is happy to assist!
          </p>
          <p>
              Thank you for choosing BYYU! We're thrilled to be a part of making someone's day special.
          </p>
          

          
          <p style="margin-top:10px;">Warmly,, <br /><b style="color:#8B4A26;">The BYYU Team</b></p>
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
