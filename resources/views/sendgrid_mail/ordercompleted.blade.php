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
            Your Order is Completed
          </h2>
        </td>
      </tr>

      <!-- Greeting -->
      <tr>
        <td style="padding:10px 10px 30px 10px;">
          <p style="margin:0;"><b>Dear <?php echo ucfirst($data['name']);?>,</b></p>
          <p style="margin-top:5px;">Wonderful news! Your product (<?php echo $data['order_no'];?>) has been successfully delivered, ready to spark joy for your loved one! We hope they cherish this thoughtful present from you. 🎁</p>
          <p style="margin-top:5px;">Did you add a personalized message?</p>
          <p style="margin-top:5px;">If you included a heartfelt message through our app or website, it's sure to make the gift even more special and memorable.</p>
        </td>
      </tr>

      <!-- Order Track -->
      <tr>
        <td style="padding:0 10px 30px 10px;">
          <h3 style="margin-bottom:15px;">Order Track:</h3>
          <table
            width="100%"
            cellpadding="0"
            cellspacing="0"
            style="text-align:center;"
          >
            <tr style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
              <td
                style="background-color:#FDFBF9;border-radius:20px;padding:20px;width: 24%;"
              >
                <p style="margin:0;">
                    <img style="max-height: 25px;" src="{{ENV('APP_URL')}}images/email/tick1.png" alt="">
                    <br /> <strong style="color: #3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%; font-size:11px">Order Confirmed</strong>
                </p>
              </td>
              <td
                style="background-color:#FDFBF9;border-radius:20px;padding:20px;width: 24%;"
              >
                <p style="margin:0;">
                    <img style="max-height: 25px;" src="{{ENV('APP_URL')}}images/email/tick1.png" alt=""> <br>
                  <strong style="color:#3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%;font-size:11px">Ready For Pickup</strong>
                </p>
              </td>
              <td
                style="background-color:#FDFBF9;border-radius:20px;padding:20px;width: 24%;"
              >
                <p style="margin:0;">
                    <img style="max-height: 25px;" src="{{ENV('APP_URL')}}images/email/tick1.png" alt=""> <br>
                  <strong style="color:#3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%;font-size:11px">Order Dispatched</strong>
                </p>
              </td>
              <td
                style="background-color:#FDFBF9;border-radius:20px;padding:20px;width: 24%;" >
                <img style="max-height: 25px;" src="{{ENV('APP_URL')}}images/email/tick1.png" alt=""> <br>
                <p style="margin:0;">
                  <strong style="color:#3A1E14;margin: 12px 0px 0px 0px;float: left;text-align: center;width: 100%;font-size:11px">Order Delivered</strong>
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
            <tr style="background-color: #fff;border-radius:20px;padding:0px;display: flex;justify-content: space-between;">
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
                <p style="margin:5px 0 0 0;"><b><?php echo $data['receiver_name'];?> </b> <span style="color:#8B4A26;text-decoration: none;"> | +<?php echo $data['receiver_country_code'];?> <?php echo $data['receiver_phone'];?></span></p>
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

      <!-- Items Shipped -->
      <tr>
          <td style="padding:0 10px 30px 10px;">
          <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#FDFBF9;border-radius:12px;">
                        <?php $total_price=0;
                        $coupon_discount=0;
                        $paid_by_wallet=0;?>
                        @foreach($data['orders_details'] as $ordersdetails)
              <tr>
              <td style="width:22%;">
                  <img src="{{ENV('APP_URL')}}<?php echo str_replace(" ","%20",$ordersdetails->varient_image);?>" alt="Dozen Red Roses" style="width:100%;border-radius:10px;"/>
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

      <!-- Total -->
      <tr style="display:flex;flex-wrap:nowrap;justify-content: space-between;">
        <!-- <td style="width:35%;"> &nbsp;</td> -->
      <td style="padding:0 20px 40px 20px;width:67%;">
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:150px;">Total Product Price:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED {{$total_price}} </b></p>
          <?php if($data['deliverycharge'] > 0 ){ ?> <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:150px;">Delivery Fee:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo number_format($data['deliverycharge'],2);?></b></p> <?php } else { ?>
           <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:150px;">Delivery Fee :</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo 0; ?></b></p>
           
          <?php } ?>   
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:150px;">Product Price Discount:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED 0</b></p> 
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:150px;">Coupon Discount @if(!empty($data['coupon_code']))({{$data['coupon_code']}})@endif:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo number_format($coupon_discount,2);?></b></p>
            <p style="margin:3px 0;width:100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:150px;">Paid By Wallet:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo number_format($paid_by_wallet,2);?></b></p>
          <p style="margin:10px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:150px;">Total:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo number_format($data['totalproductsmrp'],2);?></b></p>
        </td>
      </tr>

      <!-- Footer Text -->
      <tr>
          <td
          style="padding:20px 10px;border-top:1px solid #E6D5C3;font-size:11px;"
          >
          <p>
             Thank you for choosing BYYU to share happiness. We appreciate your business and hope you and your recipient love the gift!</p>

          
          <p style="margin-top:10px;">Happy <b style="color:#8B4A26;">Gifting</b></p>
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
            <a href="https://www.facebook.com/profile.php?id=61552755963187" style="display:flex;align-items:center;"><img src="{{ENV('APP_URL')}}images/email/fb.png" alt="Facebook" style="margin:0 5px; border:0;max-height: 24px;"></a>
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
