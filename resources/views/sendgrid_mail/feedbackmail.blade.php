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
        src: url('./assets/font/Metropolis-Bold.otf');
    }

    @font-face {
        font-family: Metropolis-Regular;
        src: url('./assets/font/Metropolis-Regular.otf');
    }

    @font-face {
        font-family: CormorantUpright-Bold;
        src: url('./assets/font/CormorantUpright-Bold.ttf');
    }

    body {
        background-color: #e3e3e3;
    }

    .description_box {
        font-size: 15px;
        line-height: 20px;
        padding: 15px 0 0 0;
    }

    .total_amount {
        font-family: arial;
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
        font-size: 20px;
        font-family: Metropolis-Bold;
        color: #e20312;
        text-transform: uppercase;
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
        background-image: url("assets/images/apple.png");
    }

    .google-btn {
        background-image: url("assets/images/google-store.png");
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
        background-image: url("assets/images/apple.png");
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
        padding: .8rem 1rem;
    }

    .feedback {
        transition: height 2s ease-in;
        padding: 25px 15px;
        height: auto;
        width: 100%;
        max-width: 450px;
        min-width: 450px;
        overflow: hidden;
        background-color: #f5f8fa;
        border-radius: 4px;
        /*display: flex;*/
        /*flex-direction: column;*/
        /*justify-content: center;*/
        transition: all 3s ease-in-out;
    }

    .feedback h3 {
        margin-top: 0;
        font-weight: 700;
        font-size: 1.3rem;
    }

    .feedback_ratings {
        justify-content: space-between;
        display: flex;
        flex-wrap: nowrap;
    }
    
    .feedback_ratings span {
        display: block;
    }

    .feedback_rating {
        cursor: pointer;
        padding: 6px 10px;
        background-color: #e3e9ed;
        border-radius: 100px;
    }

    .feedback-n {
        margin-top: 1rem;
        transition: all 200ms ease-in-out;
    }

    .feedback_notice {
        color: #000;
        transition: all 200ms ease-in-out;
        padding: 10px;
        border-radius: 6px;
        display: flex;
        flex-direction: column;
    }

    .feedback_notice p {
        -webkit-animation: fade-in 1.2s cubic-bezier(0.39, 0.575, 0.565, 1) both;
        animation: fade-in 1.2s cubic-bezier(0.39, 0.575, 0.565, 1) both;
        margin: 0;
    }

    .rating_active {
        background-color: #e20312;
        color: #e3e9ed;
        transition: all 200ms ease-in-out;
    }

    .active_feedback {
        height: 240px;
        transition: height 0.6s ease-in;
    }

    .hidden {
        display: none;
    }

    @-webkit-keyframes fade-in {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @keyframes fade-in {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    .footer_icon img {
        margin: 0 8px 10px 0;
        width: 20px;
    }
    .product_imgbox img{
        width: 150px;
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
    </style>
</head>

<body>
    <table cellpadding="0" cellspacing="0" width="800" align="center" bgcolor="#f3e2b3"
        style="font-family: Metropolis-Regular">
        <tr>
            <td align="center" valign="top">
                <img src="{{ENV('APP_URL')}}assets_mail/images/banner-new.png" alt="">
            </td>
        </tr>
        <tr>
            <td align="left" valign="top">
                <table cellpadding="0" cellspacing="0" width="100%" align="center" valign="top"
                    style="margin: 40px 0; position: relative; z-index: 1;">
                    <tr>
                        <td align="left" width="5%" valign="top"></td>
                        <td align="left" width="90%" valign="top" bgcolor="#ffffff"
                            style="padding: 20px; border-radius: 8px;">
                            <table cellpadding="0" cellspacing="0" width="100%" align="center" valign="top">
                                <tr>
                                    <td align="left" width="3%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 20px; padding: 0px 0 10px 0; color: #7a7a7a;">
                                        Hello <?php echo $data['name'];?>,</td>
                                </tr>
                                <tr>
                                    <td align="left" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 0px 0 10px 0; line-height: 20px;">
                                        We would greatly appreciate your feedback on your recent purchase of
                                        <span>{{$ordersdetails->product_name}}</span>. Your opinion matters to us!
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 20px 0 10px 0; line-height: 20px;">
                                        <table class="table_recipes">
                                            <tr>
                                                <td>You Product ID</td>
                                                <td><?php echo $data['order_no'];?></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 20px 0 10px 0; line-height: 20px;">
                                        <div class="feedback">
                                            <h3>What rate would you give us?</h3>
                                            <div class="feedback_ratings">
                                                <span class="feedback_rating" data-rate="1">😢 Awful</span>

                                                <span class="feedback_rating" data-rate="2">😒 Poor</span>

                                                <span class="feedback_rating" data-rate="3">😐 Fair</span>

                                                <span class="feedback_rating" data-rate="4">😏 Good</span>

                                                <span class="feedback_rating" data-rate="5">😁 Excellent</span>
                                            </div>
                                            <div class="feedback-n">

                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 20px 0 10px 0; line-height: 20px;">
                                        Did the product meet your expectations? Share your thoughts by rating and
                                        reviewing your purchase.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; padding: 0px 0 10px 0; line-height: 20px;">
                                        If you have any questions or need assistance, feel free to contact us.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" class="padding_20">
                                        <span class="happy">Warm Regards,</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" width="100%" valign="top"
                                        style="font-family: Metropolis-Regular; font-size: 15px; line-height: 20px; padding: 0 0 10px 0;">
                                        Team byyu <br> Gifts Made Memorable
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
        <script>
        const feedbackC = document.querySelector(".feedback");
        const addComment = document.querySelector(".feedback_comment");
        const ratings = document.querySelector(".feedback_ratings");
        const rating = document.querySelectorAll(".feedback_rating");
        const notice = document.querySelector(".feedback_notice");
        const noticeContainer = document.querySelector(".feedback-n");

        ratings.addEventListener("click", function(e) {
            const clicked = e.target.closest(".feedback_rating");
            console.log(clicked);
            if (!clicked) return;

            rating.forEach((r) => r.classList.remove("rating_active"));
            clicked.classList.add("rating_active");

            const data = clicked.dataset.rate;
            const rateEmoji = clicked.textContent.split(" ")[0];
            const rateText = clicked.textContent.split(" ")[1];
            console.log(rateEmoji);

            noticeContainer.innerHTML = "";
            const html = `<section class="feedback_notice">
				<p> ${data < 3
                        ? `Sorry to heard that ${rateEmoji}! Thank you for the feedback `
                        : `${rateText}! Thank you ${rateEmoji}`
                    } </p>
			
	
			</section>`;

            noticeContainer.insertAdjacentHTML("afterbegin", html);
        });
        </script>
</body>

</html>