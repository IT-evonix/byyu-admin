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
            Your Order is Cancelled
          </h2>
        </td>
      </tr>

      <!-- Greeting -->
      <tr>
        <td style="padding:10px 10px 30px 10px;">
            <p style="margin:0;"><b>Dear <?php echo $data['name'];?>,</b></p>
            <p style="margin-top:5px;">We regret to inform you that your order (#<?php echo $data['order_no'];?>) has been canceled. Here are the details:</p>
        </td>
      </tr>


      <!-- Order Details -->
      <tr>
        <td style="padding:0 10px 30px 10px;">
          <h3 style="margin-bottom:10px;font-weight:bold; font-size:14px;">Order Details:</h3>
          <table
            width="100%"
            cellpadding="10"
            cellspacing="0"
            style="border-radius:12px;"
          >
            <tr style="background-color: #fff;border-radius:15px;padding:10px;display: flex;justify-content: space-between;">
              <td style="vertical-align:top;width:48%;background-color: #fff;">
                <img style="max-height: 60px;margin: 0 auto 12px auto;" src="{{ENV('APP_URL')}}<?php echo str_replace(" ","%20",$data['varient_image']);?>" alt="">
                <p style="margin:0;color:#8B4A26;font-weight:bold;">
                  Order Summary
                </p>
                <p style="margin:5px 0 0 0;">Order ID: <b>#<?php echo $data['order_no'];?></b></p>
                <p style="margin:5px 0 0 0;">Order Date: <b><?php echo $data['order_date'];?></b></p>
                <p style="margin:5px 0 0 0;">Item: <b><?php echo $data['product_name'];?></b></p>
                <p style="margin:5px 0 0 0;">Quantity: <b><?php echo $data['totalqty'];?></b></p>
                <p style="margin:5px 0 0 0;">Total Amount: <b>AED <?php echo $data['totalproductsmrp'];?></b></p>
              </td>
              <td style="vertical-align:top;width:50%;background-color:#FAF1E9;border-radius: 0px 20px 20px 0px;">
                <p style="margin:0;color:#8B4A26;font-weight:bold;">
                  Receiver Details
                </p>
        <p style="margin:5px 0 0 0;">
  <b><?php echo $data['receiver_name'] ?? ''; ?></b> |
  +<?php echo $data['receiver_country_code'] ?? '971'; ?>
  <?php echo $data['receiver_phone'] ?? ''; ?>
</p>

                <p style="margin:5px 0 0 0;display: flex;gap: 10px;align-items: center;">Building No.: <a target="_blank" href=""><img src="https://testblog.democheck.in/scccs/assets/images/email/location_icon.png" alt="" width="12" height="14" style="margin:3px 0 0 2px"></a> <?php echo $data['house_no'];?></p>
                <p style="margin:5px 0 0 0;">Street: <?php echo $data['society'];?></p>
                <p style="margin:5px 0 0 0;">Area: <?php echo $data['city'];?></p>
                <p style="margin:5px 0 0 0;">Landmark: <?php echo $data['landmark'];?></p>
                <p style="margin:5px 0 0 0;">Emirate: Dubai</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>

         <tr>
        <td
          style="padding:20px 10px;border-top:1px solid #E6D5C3;font-size:11px;"
        >
        <p>Your refund has been processed and will be credited to your original payment method within 3-4 business days.</p>

        <p>We apologize for any inconvenience caused. If you have any questions or need further assistance, please contact our customer service at <a style="color:#8B4A26;text-decoration:underline;" href="mailto:contact@byyu.com">contact@byyu.coms</a> or <a style="color:#8B4A26;text-decoration:underline;" href="tel:+971523487661">+971523487661.</a></p>
        
          <p>
            Thank you for your understanding, and we hope to serve you again in the future. </p>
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
