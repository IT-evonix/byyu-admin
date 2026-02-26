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
            <td style="padding:20px; text-align:left;background-color:#fff;">
            <img src="{{ENV('APP_URL')}}images/email/logo.png" alt="BYYU Logo" style="display:block; border:0; outline:none; text-decoration:none;">
            </td>
        </tr>

      <!-- Title -->
      <tr>
        <td style="padding:20px 20px 10px 20px;">
          <h2 style="margin:0;color:#8B4A26;">
            Your Order is Refunded
          </h2>
        </td>
      </tr>

      <!-- Greeting -->
      <tr>
        <td style="padding:10px 20px 30px 20px;">
          <p style="margin:0;"><b>Dear <?php echo $data['name'];?>,</b></p>
          <p style="margin-top:5px;">
            Exciting news! Your refund for Product ID (<?php echo $data['order_no'];?>) has been instantly credited to your BYYU wallet! 🎁
          </p>
          <p>You can check your wallet balance by logging into your BYYU account. The refunded amount of [amount] is now available for you to use for future gift purchases on our platform.</p>
        
        </td>
      </tr>

      <tr>
         <td style="padding:10px 20px 30px 20px;">
            <p>Here's what you can do:</p>
            <ul>
                <li>Browse our wide selection of gifts and treat yourself or someone special!</li>
                <li>Explore other gifting options like personalized messages or digital cards.</li>
                <li>If you have any questions or need help using your wallet balance, please don't hesitate to reach out.</li>
                <li>We understand that things might not always go as planned, but we hope this instant refund eases any inconvenience caused.</li>
            </ul>
            <p>We're always here to help you celebrate life's special moments. Stay connected with BYYU for gifting inspiration, exciting offers, and more!</p>
        </td>
      </tr>

      <!-- Order Details -->
      <tr>
        <td style="padding:0 20px 30px 20px;">
          <h3 style="margin-bottom:10px;">Order Details:</h3>
          <table
            width="100%"
            cellpadding="10"
            cellspacing="0"
            style="border-radius:12px;"
          >
            <tr style="background-color: #fff;border-radius:20px;padding:10px;padding:10px;display: flex;justify-content: space-between;">
              <td style="vertical-align:top;width:40%;background-color: #fff;">
                <img style="max-height: 60px;margin: 0 auto 12px auto;" src="{{ENV('APP_URL')}}images/email/sumarry.png" alt="">
                <p style="margin:0;color:#8B4A26;font-weight:bold;">
                  Order Summary
                </p>
                <p style="margin:5px 0 0 0;">Product ID: <b><?php echo $data['order_no'];?></b></p>
                <p style="margin:5px 0 0 0;">Order Date: <b><?php echo $data['order_date'];?></b></p>
                <p style="margin:5px 0 0 0;">Total Amount: <b><?php echo $data['totalproductsmrp'];?></b></p>
              </td>
              <td style="vertical-align:top;width:60%;background-color:#FAF1E9;border-radius: 0px 20px 20px 0px;">
                <p style="margin:0;color:#8B4A26;font-weight:bold;">
                  Receiver Details
                </p>
                <p style="margin:5px 0 0 0;"><b><?php echo $data['name'];?>,</b> | +91 551234567</p>
                <p style="margin:5px 0 0 0;">Building No.: <?php echo $data['house_no'];?></p>
                <p style="margin:5px 0 0 0;">Street: <?php echo $data['society'];?></p>
                <p style="margin:5px 0 0 0;">Area: <?php echo $data['city'];?> </p>
                <p style="margin:5px 0 0 0;">Landmark: <?php echo $data['landmark'];?></p>
                <p style="margin:5px 0 0 0;">Emirate: Dubai</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>


      <!-- Items Shipped -->
      <tr>
        <td style="padding:0 20px 30px 20px;">
          <table
            width="100%"
            cellpadding="15"
            cellspacing="0"
            style="background-color:#FDFBF9;border-radius:12px;"
          >
                <?php $total_price=0;
                $coupon_discount=0;?>
                @foreach($data['orders_details'] as $ordersdetails)
            <tr>
              <td style="width:22%;">
                <img style="border-right:10px solid #ffffff" src="{{ENV('APP_URL')}}<?php echo str_replace(" ","%20",$ordersdetails->varient_image);?>" alt="" class="img-fluid">
              </td>
              <td style="vertical-align:top;">
                <p style="margin:0;">
                  <strong>Items Shipped: <span style="color:#8B4A26;"><span>{{$ordersdetails->product_name}}</span></span></strong>
                </p>
                <p style="margin:5px 0 0 0;">
                  Elevate your gesture with a bouquet featuring 12 red roses and
                  eucalyptus leaves, beautifully wrapped in white.
                </p>
                <br>
                <br>
                 <table width="100%" cellpadding="5" cellspacing="0" style="border-collapse:collapse;">
                    <tr style="font-weight:bold;background-color:#F6EFE7;">
                      <td>Qty</td>
                      <td>Price</td>
                    </tr>
                    <tr>
                      <td style="font-size:10px">{{$ordersdetails->qty}}</td>
                      <td>AED {{$ordersdetails->price}}</td>
                    </tr>
                  </table>
              </td>
            </tr>
            <?php 
                $total_price=$total_price+$ordersdetails->price;
                $coupon_discount=$coupon_discount+$ordersdetails->coupon_discount;
                ?>
            @endforeach
          </table>
        </td>
      </tr>

      <!-- Total -->
      <tr style="display:flex;flex-wrap:nowrap;justify-content:space-between;">
        <!-- <td style="width:50%;"> &nbsp;</td> -->
         <td style="padding:0 20px 40px 20px;width:67%;">
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:100px;">Total Product Price:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED {{$total_price}}</b></p>
          <?php if($data['deliverycharge'] > 0 ){ ?> <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:110px;">Delivery Fee:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo $data['deliverycharge'];?></b></p><?php } else { ?>
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:100px;">Delivery Fee:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo count($data['orders_details'])*50;?></b></p>
          <?php } ?>  
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:100px;">Discounted Delivery fees:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo count($data['orders_details'])*50;?></b></p>
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:100px;">Discount price:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED 00.00</b></p>
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:100px;">Coupon Discount:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED <?php echo $coupon_discount;?></b></p>
          <p style="margin:3px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:100px;">Paid By Wallet:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED 20.00</b></p>
          <p style="margin:10px 0;width: 100%;"><span style="width:46%;display:inline-block;text-align: left;font-weight:100px;">Total:</span> <b style="width:110px;text-align:left;margin: 0 0 0 10px;display: inline-block;">AED  <?php echo $data['totalproductsmrp'];?></b></p>
        </td>
      </tr>


      <tr>
        <td
          style="padding:20px 10px;border-top:1px solid #E6D5C3;font-size:11px;"
        >
          <p>
            If you need any assistance, please contact us at
            <a
              href="mailto:contact@byyu.com"
              style="color:#8B4A26;text-decoration:none;"
              >contact@byyu.com</a
            >. We're here to help!
          </p>
          <p style="margin-top:10px;">Warm regards, <br /><b style="color:#8B4A26;">The BYYU Team</b></p>
        </td>
      </tr>

      <!-- Footer -->
        <tr>
          <td style="background-color:#E6D5C3; padding:20px 40px;justify-content: space-between; text-align:center;display:flex;align-items: center;justify-content: space-between;">
            <p style="margin:0 0 0px 0;display:flex;align-items: center;width:50%;">
              <a href="https://play.google.com/store/apps/details?id=com.byyu" style="display: flex;"><img src="{{ENV('APP_URL')}}images/email/google-store.webp" alt="Google Play" style="margin-right:10px; border:0;max-height:37px"></a>
              <a href="https://apps.apple.com/us/app/byyu-gifts-flowers-cakes/id6474729123" style="display: flex;"><img src="{{ENV('APP_URL')}}images/email/app-store.webp" alt="App Store" style="border:0;max-height:37px"></a>
            </p>
             <p style="margin:0;display:flex;width:50%;align-items:center; gap:10px;float:right;justify-content: end;">
              <a href="https://www.facebook.com/profile.php?id=61552755963187" style="display: flex;"><img src="{{ENV('APP_URL')}}images/email/fb.png" alt="Facebook" style="margin:0 5px; border:0;max-height: 21px;"></a>
              <a href="https://www.linkedin.com/company/byyu2/about/" style="display: flex;"><img src="{{ENV('APP_URL')}}images/email/linkdin.png" alt="LinkedIn" style="margin:0 5px; border:0;max-height: 26px;"></a>
              <a href="https://twitter.com/byyu_com" style="display: flex;"><img src="{{ENV('APP_URL')}}images/email/x.png" alt="X" style="margin:0 5px; border:0;max-height: 23px;"></a>
              <a href="https://www.instagram.com/byyu.ae/" style="display: flex;"><img src="{{ENV('APP_URL')}}images/email/insta.png" alt="Instagram" style="margin:0 5px; border:0;max-height: 27px;"></a>
              <a href="https://www.tiktok.com/@byyu.ae/" style="display: flex;"><img src="{{ENV('APP_URL')}}images/email/tiktok.png" alt="TikTok" style="margin:0 5px; border:0;max-height: 24px;"></a>
            </p>
          </td>
        </tr>

    </table>
  </body>
</html>