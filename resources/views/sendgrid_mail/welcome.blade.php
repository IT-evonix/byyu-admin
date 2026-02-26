<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Notification Email</title>
</head>
<body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#3A1E14;">

<!-- Main Container -->
<table width="100%" cellpadding="0" cellspacing="0" style=" width:100%; padding:0px 0;font-size:11px">
  <tr>
    <td align="center">

      <!-- Email Container 800px -->
      <table width="800" cellpadding="0" cellspacing="0" style="width:800px;overflow:hidden;background-color:#F8F5F2;">

        <!-- Header / Logo -->
        <tr>
          <td style="padding:20px; text-align:left;background-color:#fff;">
            <img src="{{ENV('APP_URL')}}images/email/logo.png" alt="BYYU Logo" style="display:block; border:0; outline:none; text-decoration:none;">
          </td>
        </tr>

        <!-- Greeting -->
        <tr>
          <td style="padding:20px 40px;">
            <p style="margin:0 0 16px 0; line-height:1.6;color:#3A1E14;font-weight:bold;">Dear BYYU,</p>
            <p style="margin:0; line-height:1.6;">
              I hope this email finds you well. We are reaching out to inform you of a new gift order that we have received from one of our valued customers, and we are excited to collaborate with you to fulfill their request.
            </p>
          </td>
        </tr>

        <!-- Order Details -->
        <tr>
          <td style="padding:15px 40px 20px 40px;">
            <div style="font-weight:bold; font-size:14px; margin-bottom:10px;">Here are the details of the order:</div>
            <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#fff; border-radius:12px;padding: 15px;">
              <tr>
                <td style="width:50%; font-size:11px; line-height:1.6;">
                  <strong>Customer Name:</strong> Abhishek Thakur<br>
                  <strong>Delivery Address:</strong> 📍 Al jazeera hotel apartment, Al mankhol opposite golden sands, 25a Street 7, United Arab Emirates
                </td>
                <td style="width:50%; font-size:11px; line-height:1.6;">
                  <strong>Order Id:</strong> DEPVWVW49Bo<br>
                  <strong>Pick Up Time:</strong> 09:56 AM<br>
                  <strong>Pick Up Date:</strong> 12 Oct
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- Items Shipped -->
        <tr>
          <td style="padding:0 40px 20px 40px;">
            <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#FDFBF9; border-radius:12px;padding:15px;margin: 20px 0 0 0;">
              <tr>
                <td style="width:30%; vertical-align:top;">
                  <img src="{{ENV('APP_URL')}}images/email/productimg.webp" alt="Product Image" style="width:100%; border-radius:8px; display:block;">
                </td>
                <td style="width:70%; vertical-align:top; font-size:11px; line-height:1.6;">
                  <strong>Items Shipped: Dozen Red Roses</strong><br>
                  Elevate the elegance of your gesture with a bouquet featuring 12 stems of red roses and delicate eucalyptus leaves, beautifully wrapped in white.<br><br>
                  <table width="100%" cellpadding="5" cellspacing="0" style="border-collapse:collapse;">
                    <tr style="font-weight:bold;background-color:#F6EFE7;">
                      <td>Qty</td>
                      <td>Delivery Date</td>
                      <td>Time slot</td>
                      <td>Personalized</td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>2025-09-24</td>
                      <td>12:00 PM - 04:00 PM</td>
                      <td>-</td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- Additional Info / Closing -->
        <tr>
          <td style="padding:20px 40px 20px 40px; font-size:11px; line-height:1.6;">
            <p style="margin:0 0 10px 0;">The customer's satisfaction is our priority, and we trust in your expertise to ensure the timely and accurate processing of this order. Your attention to detail and commitment to quality are greatly appreciated.</p>
            <p style="margin:0 0 10px 0;">We kindly request that you proceed with preparing the gift item as per the specifications provided. If there are any questions or clarifications needed regarding the order details, please do not hesitate to reach out to us promptly.</p>
            <p style="margin:0 0 10px 0;">Additionally, if there are any updates or changes to the order status, including tracking information once the item has been dispatched, please keep us informed accordingly.</p>
            <p style="margin:0 0 10px 0;">We are confident in your ability to provide excellent service, and we look forward to a successful collaboration on this order.</p>
            <p style="margin:0 0 10px 0;">Thank you for your prompt attention to this matter. Should you require any further information or assistance, please feel free to contact us at your earliest convenience.</p>
            <p style="margin: 20px 0 30px 0;">Warm regards,<br> <span style="color:#8B4A26;font-weight:bold;">The BYYU Team</span></p>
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

    </td>
  </tr>
</table>

</body>
</html>
