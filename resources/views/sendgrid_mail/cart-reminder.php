<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>On Cart Reminder </title>
</head>
<body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#3A1E14;">

<!-- Main Container -->
<table width="100%" cellpadding="0" cellspacing="0" style=" width:100%; padding:0px 0;font-size:12px">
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
          <td style="padding:20px 40px;font-size:12px;">
            <p style="margin:0 0 16px 0; line-height:1.6;color:#3A1E14;font-weight:bold;">On Cart Reminder </p>
            <p>We noticed you left something special in your cart. Life gets busy — we completely understand. So we saved your gift for you.</p>
            <p>Your chosen item is still here, hoping to bring joy to someone you care about</p>
            <p>Whenever you’re ready, you can continue your order. Click Here</p>

            <p> And if you need help or have any questions, we’re right here — happy to support you in sending joy to someone who matters.
            Write to us at <a
              href="mailto:contact@byyu.com"
              style="color:#8B4A26;text-decoration:none;"
              >contact@byyu.com</a
            >.
          </p>
          </td>
        </tr>

       


        <!-- Additional Info / Closing -->
        <tr>
          <td style="padding:20px 40px 20px 40px; font-size:12px; line-height:1.6;">
            <p style="margin: 20px 0 30px 0;">Warm regards,<br> <span style="color:#8B4A26;font-weight:bold;">The BYYU Team</span></p>
          </td>
        </tr>

        <!-- Footer -->
        <tr>
          <td style="background-color:#E6D5C3;padding:20px 20px;justify-content:space-between;text-align:center;display:flex;align-items: center;justify-content: space-between;">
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

    </td>
  </tr>
</table>

</body>
</html>
