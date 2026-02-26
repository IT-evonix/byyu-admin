<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome</title>
</head>
<body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#3A1E14;">

<!-- Main Container -->
<table width="100%" cellpadding="0" cellspacing="0" style=" width:100%; padding:0px 0;font-size:14px">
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
            <p style="margin:0 0 16px 0; font-size:16px; line-height:1.6;color:#3A1E14;font-weight:bold;">Welcome!</p>
            <p style="margin:0; font-size:16px; line-height:1.6;">
              Welcome to BYYU! We're excited to have you explore our world of delightful gifts and celebrations. Here’s what awaits you:
            </p>
            <p>
            <ul>
            <li class="feedback_list" style="margin: 0px 0 4px 0;"><span style="font-weight:bold">Vast Gifting Options:</span> Dive into our diverse range of flowers, cakes, personalized gifts, and more, each designed to make every occasion magical.</li>
            <li class="feedback_list"><span style="font-weight:bold">Easy Shopping:</span> Enjoy a seamless experience with our user-friendly website and mobile app.</li>
            <li class="feedback_list"><span style="font-weight:bold">Exclusive Benefits:</span> Access our latest deals, exclusive offers, and rewarding  programs to make the most of your purchases.</li>
            <li class="feedback_list" style="margin: 4px 0 0px 0;"><span style="font-weight:bold">Personalized Recommendations:</span> Get tailored gift suggestions based on your preferences and shopping history.</li>
            </ul>
            </p>
          </td>
        </tr>

       


        <!-- Additional Info / Closing -->
        <tr>
          <td style="padding:20px 40px 20px 40px; font-size:14px; line-height:1.6;">
            <p style="margin:0 0 10px 0;">We look forward to helping you create and cherish unforgettable moments. Dive into our enchanting collection today and make every celebration special!</p>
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
