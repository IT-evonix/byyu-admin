<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LanguageController;
//Admin Controllersf
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TwilioController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DeliveryChargeController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\SpecialdayController;
use App\Http\Controllers\Admin\CountryPrefixController;
use App\Http\Controllers\Admin\PrefixController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\VarientController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\SocietyController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\AdminorderController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\RewardController;
use App\Http\Controllers\Admin\ReedemController;
use App\Http\Controllers\Admin\SecondaryBannerController;
use App\Http\Controllers\Admin\SecretloginController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\HideController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\ImportExcelController;
use App\Http\Controllers\Admin\SalesreportController;
use App\Http\Controllers\Admin\RequiredController;
use App\Http\Controllers\Admin\ProductapproveController;
use App\Http\Controllers\Admin\StorehideController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\ReasonController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\PayController;
use App\Http\Controllers\Admin\StorecallbackController;
use App\Http\Controllers\Admin\DrivercallbackController;
use App\Http\Controllers\Admin\UsercallbackController;
use App\Http\Controllers\Admin\UserwalletController;
use App\Http\Controllers\Admin\SubController;
use App\Http\Controllers\Admin\OrderstatussController;
use App\Http\Controllers\Admin\TaxController;
use App\Http\Controllers\Admin\TrendingController;
use App\Http\Controllers\Admin\IdController;
use App\Http\Controllers\Admin\SubadController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TaxreportController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\CategoryControllerBrand;
use App\Http\Controllers\Admin\InvoiceControllerAdmin;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventOccasionController;
use App\Http\Controllers\Admin\CronjobController;
use App\Http\Controllers\Admin\CronjobControllerNotification;
use App\Http\Controllers\Admin\B2bController;
use App\Http\Controllers\Admin\FlavoursController;
use App\Http\Controllers\Admin\SingleorderController;
use App\Http\Controllers\Admin\FilterOccasionController;
use App\Http\Controllers\Admin\ExclusivePicksController;


//coupon managment
use App\Http\Controllers\Admin\CouponController; 
use App\Http\Controllers\Admin\FilterController;
use App\Http\Controllers\Admin\ReferralController;
use App\Http\Controllers\Admin\CodController;

//Store Controllers
use App\Http\Controllers\Store\AssignHomecateController;
use App\Http\Controllers\Store\AssignorderController;
use App\Http\Controllers\Store\ByphotoController;
use App\Http\Controllers\Store\CallbackController;
use App\Http\Controllers\Store\DealController;
use App\Http\Controllers\Store\DeliveryboyController;
use App\Http\Controllers\Store\DriverfinanceController;
use App\Http\Controllers\Store\HomecateController;
use App\Http\Controllers\Store\StoreHomeController;
use App\Http\Controllers\Store\ImpexcelController;
use App\Http\Controllers\Store\InvoiceController;
use App\Http\Controllers\Store\StoreLoginController;
use App\Http\Controllers\Store\StorePayoutController;
use App\Http\Controllers\Store\PriceController;
use App\Http\Controllers\Store\StProductController;
use App\Http\Controllers\Store\StRequiredController;
use App\Http\Controllers\Store\StSalesreportController;
use App\Http\Controllers\Store\StoreassignHomecateController;
use App\Http\Controllers\Store\StorebannerController;
use App\Http\Controllers\Store\StorehomecateController;
use App\Http\Controllers\Store\StoreordersController;
use App\Http\Controllers\Store\StoreProductController;
use App\Http\Controllers\Store\StoreregController;
use App\Http\Controllers\Store\StoreTimeslotController;
use App\Http\Controllers\Store\StoreVarientController;
use App\Http\Controllers\Store\UsrnotificationController;
use App\Http\Controllers\Store\OrderController;
use App\Http\Controllers\Store\SecondaryController;
use App\Http\Controllers\Store\AreaController;
use App\Http\Controllers\Store\StoreordersControllerSubscription;
use App\Http\Controllers\Store\AssignorderControllerSubscription;
use App\Http\Controllers\Store\StoresubadController;
use App\Http\Controllers\Store\StoresubController;
use App\Http\Controllers\Payment;
use App\Http\Controllers\TapController;
use App\Http\Controllers\Installer\InstallController;
use Illuminate\Http\Request;


        Route::get('/send-otp', [AdminController::class, 'byyuotpmessage']);
        Route::get('makePayment', [Payment::class,'makePayment'])->name('makePayment');
        Route::get('/pay/{user_id}/{amount}', [Payment::class,'pay'])->name('pay');
        Route::get('/failed', [Payment::class,'failed'])->name('failed');
        
        Route::post('/payment/response', [Payment::class,'response'])->name('payment/response');
        Route::get('/success/{cart_id}', [Payment::class,'success'])->name('success');
        
        // added by swapnil
        Route::get('/beforedeliverynotification', [UserController::class, 'beforeDeliveryNotification'])->name('beforedeliverynotification');

         Route::get('/orderplaced', [UserController::class, 'orderplaced'])->name('orderplaced');
        
        //SI Cron job SIX & Three & Eighteen hours
        Route::get('si_dudection_cron_job_six', [CronjobController::class,'si_dudection_cron_job_six'])->name('si_dudection_cron_job_six');
        Route::get('si_dudection_cron_job_three', [CronjobController::class,'si_dudection_cron_job_three'])->name('si_dudection_cron_job_three');
        Route::get('si_noti_cron_job_eighteen', [CronjobController::class,'si_noti_cron_job_eighteen'])->name('si_noti_cron_job_eighteen');
        Route::post('/getSubcategory', [ProductController::class,'getSubcategory'])->name('getSubcategory');
        //Route::post('/getEditSubcategory/{cat_id}', [ProductController::class,'getEditSubcategory'])->name('getEditSubcategory');
        // Route::post('/Deleteoldtag', [ProductController::class,'Deleteoldtag'])->name('Deleteoldtag');
        //aftercart24Notification 
        Route::post('/productFollowupReminder', [UserController::class, 'productFollowupReminder'])->name('productFollowupReminder');

        Route::get('/aftercart24Notification', [UserController::class, 'aftercart24Notification'])->name('aftercart24Notification');
        Route::get('/wishlistaftercart24Notification', [UserController::class, 'wishlistaftercart24Notification'])->name('wishlistaftercart24Notification');
        Route::get('/celebration3daysNotification', [UserController::class, 'celebration3daysNotification'])->name('celebration3daysNotification');
        Route::get('/celebration7daysNotification', [UserController::class, 'celebration7daysNotification'])->name('celebration7daysNotification');
        Route::get('/giftcard7daysexpiryNotification', [UserController::class, 'giftcard7daysexpiryNotification'])->name('giftcard7daysexpiryNotification');

        //Notification remove Cronjob
        Route::get('notification_remove_before_months', [CronjobControllerNotification::class,'notification_remove_before_months'])->name('notification_remove_before_months');
        Route::get('delete_notification', [CronjobControllerNotification::class,'delete_notification'])->name('delete_notification');
        
        Route::get('/newcode', [AdminController::class, 'newcode'])->name('newcode');
        Route::get('/welcomeregister', [AdminController::class, 'welcomeregister'])->name('welcomeregister');
        
        Route::get('/otpmsg', [AdminController::class, 'otpmsg'])->name('otpmsg');
        Route::get('/bullkproductcsv', [AdminController::class, 'bullkproductcsv'])->name('bullkproductcsv');
        Route::get('/bullkproductcsvfailed', [AdminController::class, 'bullkproductcsvfailed'])->name('bullkproductcsvfailed');
        
        //First Create Customer
        Route::get('store-customer', [TapController::class,'store_customer'])->name('customer.store');


        // Route::get('tap-payment', [TapController::class,'form'])->name('tap.form');
        // Route::get('add-card', [TapController::class,'add_card'])->name('tap.add_card');
        Route::get('save-card', [TapController::class,'store'])->name('tap.save_card');
        // Route::get('add-customer', [TapController::class,'add_customer'])->name('tap.add_customer');
        Route::get('tap-payment', [TapController::class,'payment'])->name('tap.payment');
        Route::any('tap-callback',[TapController::class,'callback'])->name('tap.callback');
        
        Route::get('admin/invoice/{cart_id?}/{store_order_id?}/{delivery_date?}', [InvoiceControllerAdmin::class,'invoice'])->name('invoice');
        Route::get('admin/invoice/a4/{cart_id?}/{store_order_id?}/{delivery_date?}', [InvoiceControllerAdmin::class,'a4invoice'])->name('a4invoice');
        
        Route::get('admin/invoiceB2B/{bb_order_id?}/{delivery_date?}', [InvoiceControllerAdmin::class,'invoiceB2B'])->name('invoiceB2B');
        Route::get('admin/invoiceB2Ba4/{bb_order_id?}/{delivery_date?}', [InvoiceControllerAdmin::class,'a4B2Binvoice'])->name('a4B2Binvoice');

        



        Route::get('/clear-all', function () {
        Artisan::call('config:cache');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        return "Cache, route, view, config is cleared";
        });
        
        Route::get('verifyLicense', [InstallController::class,'verifyLicense'])->name('verifyLicense');
        
        // Route::group(['middleware' => ['verifylicense']], function () {
       
        Route::get('installFinish', [InstallController::class,'installFinish'])->name('installFinish');
        Route::get('verification', [InstallController::class,'requirement']);    
        Route::get('requirement', [InstallController::class,'requirement']);
        Route::get('verify', [InstallController::class,'verify'])->name('verify');
        Route::post('verifyPost', [InstallController::class,'verifyPost'])->name('verifyPost');
        Route::get('databaseinst', [InstallController::class,'databaseinst'])->name('databaseinst');   
        Route::post('databasePost', [InstallController::class,'databasePost'])->name('databasePost');
        
        Route::post('databaseVerifyPost', function () {
        Artisan::call('config:cache');
        Artisan::call('config:clear');
        return app(\App\Http\Controllers\Installer\InstallController::class)->databaseVerifyPost();
        });


        Route::namespace("Admin")->prefix('')->group(function () {
         /*couponcode management*/
        Route::get('coupon/list', [CouponController::class,'couponlist'])->name('couponlist');
        Route::get('coupon/add', [CouponController::class,'coupon'])->name('coupon');
        Route::post('coupon/add/new', [CouponController::class,'addcoupon'])->name('addcoupon');
        Route::get('coupon/edit/{coupon_id}', [CouponController::class,'editcoupon'])->name('editcoupon');
        Route::post('coupon/update', [CouponController::class,'updatecoupon'])->name('updatecoupon');
        Route::post('coupon/delete', [CouponController::class,'deletecoupon'])->name('deletecoupon');
        Route::get('testmap', [AdminorderController::class,'testmap'])->name('testmap');
        Route::get('testorderdetail/{cart_group_id}', [AdminorderController::class,'getOrder'])->name('testgetOrder');

        Route::view('/powergrid', 'powergrid-demo');
        Route::get('/', [LoginController::class,'adminLogin'])->name('adminLogin');
        /*Route::get('/admin', [LoginController::class,'adminLogin'])->name('adminLogin');*/
        Route::get('/login', [LoginController::class,'adminLogin'])->name('login');
        Route::post('loginCheck', [LoginController::class,'adminLoginCheck'])->name('adminLoginCheck');
        Route::get('reset_pass', [AuthController::class,'reset_pass'])->name('reset_pass');
        Route::post('reset_password_without_token', [AuthController::class,'validatePasswordRequest'])->name('reset_password_without_token');
        
        Route::get('change_pass2/{token}', [AuthController::class,'change_pass2'])->name('change_pass2');
        Route::post('forgot_passwordadmin/{token}', [AuthController::class,'forgot_passwordadmin'])->name('forgot_passwordadmin');
        Route::get('adminlogout', [LoginController::class,'logout'])->name('adminlogout');
        
        
        Route::group(['middleware' => 'auth:admin'], function () {
        Route::get('report/tax', [TaxreportController::class,'taxreport'])->name('taxreport');
        Route::post('report/taxdatewise', [TaxreportController::class,'taxdatewise'])->name('taxdatewise');
        Route::get('logout', [LoginController::class,'logout'])->name('logout');
        Route::get('home/{year?}', [HomeController::class,'adminHome'])->name('adminHome');
        Route::get('profile', [ProfileController::class,'adminProfile'])->name('prof');
        Route::post('profile/update/{id}', [ProfileController::class,'adminUpdateProfile'])->name('updateprof');
        Route::get('password/change', [ProfileController::class,'adminChangePass'])->name('passchange');
        Route::post('password/update/{id}', [ProfileController::class,'adminChangePassword'])->name('updatepass');
        
        /////settings/////
        Route::get('global_settings', [SettingsController::class,'app_details'])->name('app_details');
        Route::post('app_details/update', [SettingsController::class,'updateappdetails'])->name('updateappdetails');
        
        
        Route::get('msgby', [SettingsController::class,'msg91'])->name('msg91');
        Route::post('msg91/update', [SettingsController::class,'updatemsg91'])->name('updatemsg91');
        Route::post('twilio/update', [TwilioController::class,'updatetwilio'])->name('updatetwilio');
        Route::post('msgoff', [TwilioController::class,'msgoff'])->name('msgoff');
        
        Route::get('map_api', [MapController::class,'mapsettings'])->name('mapapi');
        Route::post('map_api/update', [MapController::class,'updategooglemap'])->name('updatemap');
        Route::post('mapbox/update', [MapController::class,'updatemapbox'])->name('updatemapbox');
        
        Route::get('app_settings', [SettingsController::class,'fcm'])->name('app_settings');
        Route::post('app_settings/update', [SettingsController::class,'updatefcm'])->name('updatefcm');
        
        
        ////notification
        Route::get('notification/to-store', [NotificationController::class,'adminNotification'])->name('adminNotification');
        Route::post('Notification_to_store/send', [NotificationController::class,'Notification_to_store_Send'])->name('adminNotificationSendtostore');
        
        
        Route::post('currency/update', [SettingsController::class,'updatecurrency'])->name('updatecurrency');
        ///////category////////
        Route::get('category/list', [CategoryController::class,'list'])->name('catlist');
        Route::get('category/add', [CategoryController::class,'AddCategory'])->name('AddCategory');
        Route::post('category/add/new', [CategoryController::class,'AddNewCategory'])->name('AddNewCategory');
        Route::get('category/edit/{category_id}', [CategoryController::class,'EditCategory'])->name('EditCategory');
        Route::post('category/update/{category_id}', [CategoryController::class,'UpdateCategory'])->name('UpdateCategory');
        Route::get('category/delete/{category_id}', [CategoryController::class,'DeleteCategory'])->name('DeleteCategory');
        Route::post('change-postion', [CategoryController::class,'changePostion'])->name('change-postion');
        
        Route::get('special-days/list', [SpecialdayController::class,'list'])->name('SpecialDaysList');
        Route::get('special-days/add', [SpecialdayController::class,'add'])->name('addSpecialDays');
        Route::post('special-days/add/new', [SpecialdayController::class,'save'])->name('saveSpecialDays');
        Route::get('special-days/edit/{id}', [SpecialdayController::class,'edit'])->name('editSpecialDays');
        Route::post('special-days/update/{id}', [SpecialdayController::class,'update'])->name('updateSpecialDays');
        Route::get('special-days/delete/{id}', [SpecialdayController::class,'delete'])->name('deleteSpecialDays');
        Route::get('special-days/product/{id}', [SpecialdayController::class,'specialDayProducts'])->name('specialDayProducts');
        Route::post('special-days/product/update/{id}', [SpecialdayController::class,'specialDayProductsUpdate'])->name('specialDayProductsUpdate');
        
        ///////sub category////////
        Route::get('sub-category/list', [SubController::class,'list'])->name('subcatlist');
        Route::get('sub-category/add', [SubController::class,'AddCategory'])->name('AddsubCategory');
        Route::get('sub-category/edit/{category_id}', [SubController::class,'EditCategory'])->name('EditsubCategory');
        ///////Product////////
        Route::get('product/list', [ProductController::class,'list'])->name('productlist');
        Route::get('product/add', [ProductController::class,'AddProduct'])->name('AddProduct');
        Route::post('product/add/new', [ProductController::class,'AddNewProduct'])->name('AddNewProduct');
        Route::get('product/addmulti', [ProductController::class,'AddProductmulti'])->name('AddProductmulti');
        Route::post('product/add/newmulti', [ProductController::class,'AddNewProductmulti'])->name('AddNewProductmulti');
        Route::get('product/edit/{product_id}', [ProductController::class,'EditProduct'])->name('EditProduct');
        Route::post('product/update/{product_id}', [ProductController::class,'UpdateProduct'])->name('UpdateProduct');
        Route::get('product/delete/{product_id}', [ProductController::class,'DeleteProduct'])->name('DeleteProduct');
        Route::get('product/offerEnable', [ProductController::class,'offerEnable'])->name('offerEnDi');

        //wallet  
        Route::get('wallet/list', [WalletController::class,'walletList'])->name('walletList');
        Route::get('wallet/add', [WalletController::class,'walletadd'])->name('walletadd');
        Route::post('wallet/adde/new', [WalletController::class,'postwalletadd'])->name('postwalletadd');
        Route::get('wallet/edit/{wallet_id}', [WalletController::class,'EditWallet'])->name('EditWallet');
        Route::post('wallet/update/{wallet_id}', [WalletController::class,'UpdateWallet'])->name('UpdateWallet');
        Route::get('wallet/delete/{wallet_id}', [WalletController::class,'walletdelete'])->name('walletdelete');
        
        
        //Manage Referral Code 
        Route::get('referral/list', [ReferralController::class,'referralList'])->name('referralList');
        Route::get('referral/edit/{id}', [ReferralController::class,'EditReferral'])->name('EditReferral');
        Route::post('referral/update/{id}', [ReferralController::class,'UpdateReferral'])->name('UpdateReferral');
        Route::get('referral/usedlist/{id}', [ReferralController::class,'usedReferralList'])->name('usedReferralList');
        
        //Event And Special Days
        Route::get('event/list', [EventController::class,'eventlist'])->name('eventlist');
        Route::get('event/add', [EventController::class,'eventadd'])->name('eventadd');   
        Route::post('event/adde/new', [EventController::class,'posteventadd'])->name('posteventadd');
        Route::get('event/edit/{event_id}', [EventController::class,'Editevent'])->name('Editevent');
        Route::post('event/update/{wallet_id}', [EventController::class,'Updateevent'])->name('Updateevent');
        Route::get('event/add2home/{id}', [EventController::class,'add2home'])->name('add2homeevent');
        Route::get('event/delfromhome/{id}', [EventController::class,'delfromhome'])->name('delfromhomeevent');
        
        
        
         //Event And Special Days
        Route::get('event-occasion/list', [EventOccasionController::class,'eventlist'])->name('eventlist_occasion');
        Route::get('event-occasion/add', [EventOccasionController::class,'eventadd'])->name('eventadd_occasion');   
        Route::post('event-occasion/adde/new', [EventOccasionController::class,'posteventadd'])->name('posteventadd_occasion');
        Route::get('event-occasion/edit/{event_id}', [EventOccasionController::class,'Editevent'])->name('Editevent_occasion');
        Route::post('event-occasion/update/{wallet_id}', [EventOccasionController::class,'Updateevent'])->name('Updateevent_occasion');
        Route::get('event-occasion/add2home/{id}', [EventOccasionController::class,'add2home'])->name('add2homeevent_occasion');
        Route::get('event-occasion/delfromhome/{id}', [EventOccasionController::class,'delfromhome'])->name('delfromhomeevent_occasion');
        
        //sucategory list filter
        Route::get('filter-occasion/list', [FilterOccasionController::class,'filterlist'])->name('filterlist');
        Route::get('filter-occasion/add', [FilterOccasionController::class,'filteradd'])->name('filteradd');   
        Route::post('filter-occasion/adde/new', [FilterOccasionController::class,'postfilteradd'])->name('postfilteradd');
        Route::get('filter-occasion/edit/{event_id}', [FilterOccasionController::class,'Editfilter'])->name('Editfilter');
        Route::post('filter-occasion/update/{wallet_id}', [FilterOccasionController::class,'Updatefilter'])->name('Updatefilter');
        
        //for exclusive picks
		 Route::get('Exclusive-Picks/list', [ExclusivePicksController::class,'exclusivepickslist'])->name('exclusivepickslist');
		Route::get('Exclusive-Picks/add', [ExclusivePicksController::class,'add'])->name('picksadd');  
		Route::post('Exclusive-Picks/postadd', [ExclusivePicksController::class,'postadd'])->name('postadd');
		Route::get('Exclusive-Picks/edit/{event_id}', [ExclusivePicksController::class,'Editpicks'])->name('Editexclusive');
		Route::post('Exclusive-Picks/update/{picks_id}', [ExclusivePicksController::class,'Update'])->name('Updatepicks');

       //Review And Rating  
        Route::get('reviewandrating/list', [EventController::class,'reviewandratinglist'])->name('reviewandratinglist');
        Route::post('reviewandratingapproved', [EventController::class,'reviewandratingapproved'])->name('reviewandratingapproved');
        Route::post('reviewandratingrejected', [EventController::class,'reviewandratingrejected'])->name('reviewandratingrejected');

        /*couponcode management end*/

        Route::get('personalized/product/list', [ProductController::class,'list'])->name('personalized-productlist');
        Route::get('personalized/product/add', [ProductController::class,'personalizedAddProduct'])->name('personalizedAddProduct');
        Route::post('personalized/product/add/new', [ProductController::class,'personalizedAddNewProduct'])->name('personalizedAddNewProduct');
        Route::get('personalized/product/edit/{product_id}', [ProductController::class,'personalizedEditProduct'])->name('personalizedEditProduct');
        Route::post('personalized/product/update/{product_id}', [ProductController::class,'personalizedUpdateProduct'])->name('personalizedUpdateProduct');
        Route::get('personalized/product/delete/{product_id}', [ProductController::class,'personalizedDeleteProduct'])->name('personalizedDeleteProduct');
        

        ////////product brands//////////
        
        Route::get('brand-category/list_brand', [CategoryControllerBrand::class,'list_brand'])->name('catlist_brand');
        Route::get('brand-category/add_brand', [CategoryControllerBrand::class,'AddCategory_brand'])->name('AddCategory_brand');
        Route::post('brand-category/add/new_brand', [CategoryControllerBrand::class,'AddNewCategory_brand'])->name('AddNewCategory_brand');
        Route::get('brand-category/edit_brand/{category_id}', [CategoryControllerBrand::class,'EditCategory_brand'])->name('EditCategory_brand');
        Route::post('brand-category/update_brand/{category_id}', [CategoryControllerBrand::class,'UpdateCategory_brand'])->name('UpdateCategory_brand');
        Route::get('brand-category/delete_brand/{category_id}', [CategoryControllerBrand::class,'DeleteCategory_brand'])->name('DeleteCategory_brand');
        
        //////Product Varient//////////
        Route::get('varient/{id}', [VarientController::class,'varient'])->name('varient');
        Route::get('varient/add/{id}', [VarientController::class,'Addproduct'])->name('add-varient');
        Route::post('varient/add/new', [VarientController::class,'AddNewproduct'])->name('AddNewvarient');
        Route::get('varient/edit/{id}', [VarientController::class,'Editproduct'])->name('edit-varient');
        Route::post('varient/update/{id}', [VarientController::class,'Updateproduct'])->name('update-varient');
        Route::get('varient/delete/{id}', [VarientController::class,'deleteproduct'])->name('delete-varient');
        
        ///////Delivery Boy////////
        Route::get('d_boy/list', [DeliveryController::class,'list'])->name('d_boylist');
        Route::get('d_boy/add', [DeliveryController::class,'AddD_boy'])->name('AddD_boy');
        Route::post('d_boy/add/new', [DeliveryController::class,'AddNewD_boy'])->name('AddNewD_boy');
        Route::get('d_boy/edit/{id}', [DeliveryController::class,'EditD_boy'])->name('EditD_boy');
        Route::post('d_boy/update/{id}', [DeliveryController::class,'UpdateD_boy'])->name('UpdateD_boy');
        Route::get('d_boy/delete/{id}', [DeliveryController::class,'DeleteD_boy'])->name('DeleteD_boy');
        
        ///////User////////
        Route::get('user/list', [UserController::class,'list'])->name('userlist');
        Route::get('user/block/{id}', [UserController::class,'block'])->name('userblock');
        Route::get('user/unblock/{id}', [UserController::class,'unblock'])->name('userunblock');
        // for subscriber analytics
        Route::get('user-sub/user_analytics_list', [UserController::class,'user_analytics_list'])->name('user_analytics_list');

        
        //end subscriber analytics
        Route::get('ordersuccessfullstore', [UserController::class,'ordersuccessfullstore'])->name('ordersuccessfullstore');
        
        
        // for city
        Route::get('city/list', [CityController::class,'citylist'])->name('citylist');
        Route::get('city/add', [CityController::class,'city'])->name('city');
        Route::post('city/add/new', [CityController::class,'cityadd'])->name('cityadd');
        Route::get('city/edit/{city_id}', [CityController::class,'cityedit'])->name('cityedit');
        Route::post('city/update', [CityController::class,'cityupdate'])->name('cityupdate');
        Route::get('city/delete/{city_id}', [CityController::class,'citydelete'])->name('citydelete');
        // for society
        Route::get('society/list', [SocietyController::class,'societylist'])->name('societylist');
        Route::get('society/add', [SocietyController::class,'society'])->name('society');
        Route::post('society/add/new', [SocietyController::class,'societyadd'])->name('societyadd');
        Route::get('society/edit/{society_id}', [SocietyController::class,'societyedit'])->name('societyedit');
        Route::post('society/update', [SocietyController::class,'societyupdate'])->name('societyupdate');
        Route::get('society/delete/{society_id}', [SocietyController::class,'societydelete'])->name('societydelete');
        Route::post('society/fetchStoreFromCity', [SocietyController::class,'fetchStoreFromCity'])->name('fetchStoreFromCity');
        
        // for banner
        Route::get('banner/list', [BannerController::class,'list'])->name('bannerlist');
        Route::get('banner/add', [BannerController::class,'add'])->name('banner.add');
        Route::post('banner/save', [BannerController::class,'save'])->name('banner.save');
        Route::get('banner/edit/{banner_id}', [BannerController::class,'edit'])->name('banner.edit');
        Route::post('banner/update/{banner_id}', [BannerController::class,'update'])->name('banner.update');
        Route::get('banner/delete/{society_id}', [BannerController::class,'delete'])->name('banner.delete');
        Route::get('changeBannerStatus', [BannerController::class,'changeBannerStatus'])->name('changeBannerStatus');
        
        // for delivery time
        Route::get('timeslot', [TimeSlotController::class,'timeslot'])->name('timeslot');
        Route::post('timeslotupdate', [TimeSlotController::class,'timeslotupdate'])->name('timeslotupdate');
        Route::get('closehour', [ClosehourController::class,'closehour'])->name('closehour');
        Route::post('closehrsupdate', [ClosehourController::class,'closehrsupdate'])->name('closehrsupdate');

        // for store
        Route::get('admin/vendor/list', [StoreController::class,'storeclist'])->name('storeclist');
        Route::get('admin/vendor/add', [StoreController::class,'store'])->name('store');
        Route::post('admin/vendor/added', [StoreController::class,'storeadd'])->name('storeadd');
        Route::get('admin/vendor/edit/{store_id}', [StoreController::class,'storedit'])->name('storedit');
        Route::post('admin/vendor/update/{store_id}', [StoreController::class,'storeupdate'])->name('storeupdate');
        Route::get('admin/vendor/delete/{store_id}', [StoreController::class,'storedelete'])->name('storedelete');
        //store orders//
        Route::get('admin/vendor/orders/{id}', [AdminorderController::class,'admin_vendor_orders'])->name('admin_vendor_orders');
        Route::get('cancelled/orders', [AdminorderController::class,'store_cancelled'])->name('store_cancelled');
        //assign store//
        Route::post('admin/store/assign/{id}', [AdminorderController::class,'assignstore'])->name('store_assign');
        
        Route::get('storess/finance', [FinanceController::class,'finance'])->name('finance');
        Route::post('store_pay/{store_id}', [FinanceController::class,'store_pay'])->name('store_pay');
        
        //delivery charges
        Route::get('deliverycharge/list', [DeliveryChargeController::class,'list'])->name('deliveryChargelist');
        Route::get('deliverycharge/add', [DeliveryChargeController::class,'addDeliveryCharge'])->name('addDeliveryCharge');
        Route::post('deliverycharge/add/new', [DeliveryChargeController::class,'addNewDeliveryCharge'])->name('addNewDeliveryCharge');
        Route::get('deliverycharge/edit/{deliverycharge_id}', [DeliveryChargeController::class,'editDeliveryCharge'])->name('editDeliveryCharge');
        Route::post('deliverycharge/update/{deliverycharge_id}', [DeliveryChargeController::class,'updateDeliveryCharge'])->name('updateDeliveryCharge');
        
        
        
        /////pages////////
        
        Route::get('about_us', [PagesController::class,'about_us'])->name('about_us');
        Route::post('about_us/update', [PagesController::class,'updateabout_us'])->name('updateabout_us');
        
        Route::get('terms', [PagesController::class,'terms'])->name('terms');
        Route::post('terms/update', [PagesController::class,'updateterms'])->name('updateterms');
        
        Route::get('prv', [SettingsController::class,'prv'])->name('prv');
        Route::post('prv/update', [SettingsController::class,'updateprv'])->name('updateprv');
        
        // for reward
        Route::get('reward/list', [RewardController::class,'RewardList'])->name('RewardList');
        Route::get('reward/add', [RewardController::class,'reward'])->name('reward');
        Route::post('reward/add/new', [RewardController::class,'rewardadd'])->name('rewardadd');
        Route::get('reward/edit/{reward_id}', [RewardController::class,'rewardedit'])->name('rewardedit');
        Route::post('reward/update/{reward_id}', [RewardController::class,'updatereward'])->name('updatereward');
        Route::get('reward/delete/{reward_id}', [RewardController::class,'rewarddelete'])->name('rewarddelete');
        
        // for reedem
        Route::get('reedem', [ReedemController::class,'reedem'])->name('reedem');
        Route::post('reedemupdate', [ReedemController::class,'reedemupdate'])->name('reedemupdate');
        
        ////store payout////
        Route::get('payout_req', [PayoutController::class,'pay_req'])->name('pay_req');
        Route::post('payout_req/{req_id}', [PayoutController::class,'store_pay'])->name('com_payout');
        
        // for  Secondary banner
        Route::get('secbannerlist', [SecondaryBannerController::class,'secbannerlist'])->name('secbannerlist');
        Route::get('secbanner', [SecondaryBannerController::class,'secbanner'])->name('secbanner');
        Route::post('secbanneradd', [SecondaryBannerController::class,'secbanneradd'])->name('secbanneradd');
        Route::get('secbanneredit/{sec_banner_id}', [SecondaryBannerController::class,'secbanneredit'])->name('secbanneredit');
        Route::post('secbannerupdate/{sec_banner_id}', [SecondaryBannerController::class,'secbannerupdate'])->name('secbannerupdate');
        Route::get('secbannerdelete/{sec_banner_id}', [SecondaryBannerController::class,'secbannerdelete'])->name('secbannerdelete');
        
        Route::get('admin/d_boy/orders/{id}', [AdminorderController::class,'admin_dboy_orders'])->name('admin_dboy_orders');
        //assign delivery boy//
        Route::post('admin/d_boy/assign/{id}', [AdminorderController::class,'assigndboy'])->name('dboy_assign');
        ////completed orders/////
        Route::get('admin/completed_orders', [AdminorderController::class,'admin_com_orders'])->name('admin_com_orders');
        ////Pending orders/////
        Route::get('admin/pending_orders', [AdminorderController::class,'admin_pen_orders'])->name('admin_pen_orders');
        
        Route::post('admin/reject/order/{id}', [AdminorderController::class,'rejectorder'])->name('admin_reject_order');
        Route::get('admin/cancelled_orders', [AdminorderController::class,'admin_can_orders'])->name('admin_can_orders');
        Route::get('payment_gateway', [PayController::class,'payment_gateway'])->name('gateway');
        Route::post('payment_gateway/update', [PayController::class,'updatepymntvia'])->name('updategateway');
        
        
          Route::get('cod-setting', [CodController::class,'index'])->name('cod-setting');
        Route::post('cod-setting/update', [CodController::class,'update'])->name('cod-setting-update');
        
        
        ////approval waiting list////
        Route::get('vendor/waiting_for_approval/stores/list', [ApprovalController::class,'storeclist'])->name('storeapprove');
        Route::get('approved/vendor/{id}', [ApprovalController::class,'storeapproved'])->name('storeapproved');
        
        
      

        
        Route::get('user/delete/{id}', [UserController::class,'del_user'])->name('del_userfromlist');
        
        Route::get('changeStatus', [HideController::class,'hideproduct'])->name('hideprod');
        Route::get('app_notice', [NoticeController::class,'adminnotice'])->name('app_notice');
        Route::post('app_notice/update', [NoticeController::class,'adminupdatenotice'])->name('app_noticeupdate');
        Route::get('updatefirebase', [HideController::class,'updatefirebase'])->name('updatefirebase');
        /// for bulk upload
        
        Route::get('bulk/upload', [ImportExcelController::class,'bulkup'])->name('bulkup');
        Route::post('bulk/upload', [ImportExcelController::class,'import'])->name('bulk_upload');
        Route::post('bulk/v_upload', [ImportExcelController::class,'import_varients'])->name('bulk_v_upload');
        Route::post('bulk/upload_bulk_product', [ImportExcelController::class,'upload_bulk_product'])->name('upload_bulk_product');
        
        Route::get('bulk/upload_dayss', [ImportExcelController::class,'bulkup_days'])->name('bulkup_days');
        Route::post('bulk/upload_bulk_productdays', [ImportExcelController::class,'upload_bulk_productdays'])->name('upload_bulk_productdays');
        
        Route::get('orders/today/all/', [SalesreportController::class,'sales_today'])->name('sales_today');
        Route::post('orders/day-wise/', [SalesreportController::class,'orders'])->name('datewise_orders');
        Route::post('user/list/day-wise/', [UserController::class,'daywise'])->name('daywise_reg');
        Route::get('report/item_sale/by_store/', [RequiredController::class,'storeclist'])->name('item_sale_rep');
        
        Route::get('required/itemlist/today/store/{id}', [RequiredController::class,'reqfortoday'])->name('req_items_today');
        Route::post('required/itemlist/store/day-wise/{id}', [RequiredController::class,'reqdaywise'])->name('datewise_itemsalesreport');
        
        Route::post('storehide/{id}', [StorehideController::class,'off'])->name('storehide');
        Route::get('storeunhide/{id}', [StorehideController::class,'on'])->name('storeunhide');
        
        Route::post('firebase/iso_code', [SettingsController::class,'updatefirebase_iso'])->name('updatefirebase_iso');
        Route::post('update/ref', [SettingsController::class,'updateref'])->name('updateref');
        
        
        ///////Store Products////////
        Route::get('store_products/list', [ProductapproveController::class,'list'])->name('st_plist');
        Route::get('store_products/approve/{id}', [ProductapproveController::class,'approve'])->name('st_p_approve');
        Route::get('store_products/reject/{id}', [ProductapproveController::class,'reject'])->name('st_p_reject');
        //////incentive////
        Route::post('incentive', [SettingsController::class,'updateincentive'])->name('up_admin_incentive');
        
        Route::get('dboy_incentive', [FinanceController::class,'boy_incentive'])->name('boy_incentive');
        Route::post('dboy_pay/{dboy_id}', [FinanceController::class,'incentive_pay'])->name('incentive_pay');
        Route::get('store/missed/orders', [AdminorderController::class,'missed_orders'])->name('missed_orders');
        Route::get('status/change/{cart_id}', [OrderstatussController::class,'change'])->name('changeStatus');
        
        

        
        //assign delivery boy//
        Route::post('d_boy/assign/{id}', [OrderstatussController::class,'assigndboy'])->name('ad_dboy_assign');
        Route::get('report/total-item-sales/last-30-days', [RequiredController::class,'ad_reqforthirty'])->name('admin_reqforthirty');
        Route::get('report/order', [DeliveryController::class,'boy_reports'])->name('ad_boy_reports');
        
        //assign delivery boy//
        Route::get('report/search_history_reports', [DeliveryController::class,'search_history_reports'])->name('search_history_reports');

        
        //User Orders Count per user By Maruti 
        Route::get('report/user_wise_order_reports', [DeliveryController::class,'user_wise_order_reports'])->name('user_wise_order_reports');

           //Order report
        Route::get('report/order_reports', [DeliveryController::class,'order_reports'])->name('order_reports');
        
        ////notification to Driver
        Route::get('notification/to-driver', [NotificationController::class,'adminNotificationdriver'])->name('adminNotificationdriver');
        Route::post('notification/to-driver/send', [NotificationController::class,'Notification_to_driver_Send'])->name('adminNotificationSendtodriver');
        
        
        Route::get('cancelling_reasons/list', [ReasonController::class,'can_res_list'])->name('can_res_list');
        Route::get('cancelling_reasons/add', [ReasonController::class,'can_res_add'])->name('can_res_add');
        Route::post('cancelling_reasons/added', [ReasonController::class,'can_res_added'])->name('can_res_added');
        Route::get('cancelling_reasons/edit/{res_id}', [ReasonController::class,'can_res_edit'])->name('can_res_edit');
        Route::post('cancelling_reasons/updated/', [ReasonController::class,'can_res_edited'])->name('can_res_edited');
        Route::get('cancelling_reasons/delete/{res_id}', [ReasonController::class,'can_res_del'])->name('can_res_del');
        
        Route::post('gateway_option/change', [PayController::class,'gateway_status'])->name('gateway_status');
        
        Route::get('user_feedback/list', [FeedbackController::class,'user_feedback'])->name('user_feedback');
        Route::get('store_feedback/list', [FeedbackController::class,'store_feedback'])->name('store_feedback');
        Route::get('driver_feedback/list', [FeedbackController::class,'driver_feedback'])->name('driver_feedback');
        
        
        Route::get('store_callback_requests', [StorecallbackController::class,'storecallbacklist'])->name('store_callback_requests');
        
        Route::get('store_callbackproc/{id}', [StorecallbackController::class,'store_call_proc'])->name('store_callbackproc');
        
        Route::get('driver_callback_requests', [DrivercallbackController::class,'drivercallbacklist'])->name('driver_callback_requests');
        
        Route::get('driver_callbackproc/{id}', [DrivercallbackController::class,'driver_call_proc'])->name('driver_callbackproc');
        
        
        Route::get('user_callback_requests', [UsercallbackController::class,'usercallbacklist'])->name('user_callback_requests');
        
        Route::get('user_callbackproc/{id}', [UsercallbackController::class,'user_call_proc'])->name('user_callbackproc');
        Route::get('updatereferral', [SettingsController::class,'updatereferral'])->name('updatereferral_codes');
        Route::post('app_link', [SettingsController::class,'app_link'])->name('app_link');
        Route::get('users/wallet_recharge_history', [UserwalletController::class,'list'])->name('user_wallet');
        Route::post('usr_recharge/{id}', [UserwalletController::class,'pay'])->name('usr_recharge');
        Route::post('usr_deduct/{id}', [UserwalletController::class,'deduct'])->name('usr_deduct');
        Route::post('updatespace', [SettingsController::class,'updatespace'])->name('updatespace');
        
        Route::post('updateversion', [SettingsController::class,'updateversion'])->name('updateversion');

        Route::get('usersss/use_referral_code_report', [UserwalletController::class,'use_referral_code_report'])->name('use_referral_code_report');
        
     
        
        //////notification to user
        Route::get('notification/to-users', [NotificationController::class,'adminNotificationuser'])->name('adminNotificationuser');
        Route::post('notification/to-users/send', [NotificationController::class,'userNotificationSend'])->name('userNotificationSend');
        
        Route::get('user/edit/{id}', [UserController::class,'ed_user'])->name('ed_user');
        Route::post('user/update/{id}', [UserController::class,'up_user'])->name('up_user');
        
        Route::get('area_bulk_upload/upload/city-society', [ImportExcelController::class,'bulkupcity'])->name('bulkupcity');
        Route::post('area_bulk_upload/city', [ImportExcelController::class,'importcity'])->name('importcity');
        Route::post('area_bulk_upload/society', [ImportExcelController::class,'importsociety'])->name('importsociety');
        ///////Member////////
        Route::get('membership/list', [MemberController::class,'list'])->name('memlist');
        Route::get('membership/add', [MemberController::class,'AddMember'])->name('AddMember');
        Route::post('membership/add/new', [MemberController::class,'AddNewMember'])->name('AddNewMember');
        Route::get('membership/edit/{plan_id}', [MemberController::class,'EditMember'])->name('EditMember');
        Route::post('membership/update/{plan_id}', [MemberController::class,'UpdateMember'])->name('UpdateMember');
        Route::get('membership/delete/{plan_id}', [MemberController::class,'DeleteMember'])->name('DeleteMember');
        
        
        ///County Code /////// 
        Route::get('country_codes/list', [CountryPrefixController::class,'list'])->name('countrylist');
        Route::get('country_codes/add', [CountryPrefixController::class,'AddCountry'])->name('AddCountry');
        Route::post('country_codes/add/new', [CountryPrefixController::class,'AddNewCountry'])->name('AddNewCountry');
        Route::get('country_codes/edit/{plan_id}', [CountryPrefixController::class,'EditCountry'])->name('EditCountry');
        Route::post('country_codes/update/{plan_id}', [CountryPrefixController::class,'UpdateCountry'])->name('UpdateCountry');
        
        ///Prefix Code /////// 
        Route::get('prefix_codes/list', [PrefixController::class,'list'])->name('prefixlist');
        Route::get('prefix_codes/add', [PrefixController::class,'AddPrefix'])->name('AddPrefix');
        Route::post('prefix_codes/add/new', [PrefixController::class,'AddNewPrefix'])->name('AddNewPrefix');
        Route::get('prefix_codes/edit/{plan_id}', [PrefixController::class,'EditPrefix'])->name('EditPrefix');
        Route::post('prefix_codes/update/{plan_id}', [PrefixController::class,'UpdatePrefix'])->name('UpdatePrefix');

        Route::get('timeslot/list', [CountryPrefixController::class,'timeslotList'])->name('timeslotList');
        Route::get('timeslot/add', [CountryPrefixController::class,'addTimeslot'])->name('addTimeslot');
        Route::post('timeslot/add/new', [CountryPrefixController::class,'saveTimeslot'])->name('saveTimeslot');
        Route::get('timeslot/edit/{slot_id}', [CountryPrefixController::class,'editTimeslot'])->name('editTimeslot');
        Route::post('timeslot/update/{slot_id}', [CountryPrefixController::class,'updateTimeslot'])->name('updateTimeslot');
        Route::get('timeslot/delete/{slot_id}', [CountryPrefixController::class,'deleteTimeslot'])->name('deleteTimeslot');

        Route::get('user/membership/{id}', [UserController::class,'mem_list'])->name('mem_list');
        // for city
        Route::get('tax/list', [TaxController::class,'taxlist'])->name('taxlist');
        Route::get('tax', [TaxController::class,'tax'])->name('tax');
        Route::post('tax/add', [TaxController::class,'taxadd'])->name('taxadd');
        Route::get('tax/edit/{tax_id}', [TaxController::class,'taxedit'])->name('taxedit');
        Route::post('tax/update', [TaxController::class,'taxupdate'])->name('taxupdate');
        Route::get('tax/delete/{tax_id}', [TaxController::class,'taxdelete'])->name('taxdelete');
        
        Route::get('trending_search/product/add', [TrendingController::class,'sel_product'])->name('trendsel_product');
        Route::post('trending_search/added', [TrendingController::class,'added_product'])->name('trendadded_product');
        Route::get('trending_search/product/delete/{id}', [TrendingController::class,'delete_product'])->name('trenddelete_product1');
        Route::get('admin/ongoing_orders', [AdminorderController::class,'admin_on_orders'])->name('admin_on_orders');
        Route::get('admin/all_orders', [AdminorderController::class,'admin_all_orders'])->name('admin_all_orders');
        Route::get('admin/out_for_delivery_orders', [AdminorderController::class,'admin_out_orders'])->name('admin_out_orders');
        Route::get('admin/payment_failed_orders', [AdminorderController::class,'admin_failed_orders'])->name('admin_failed_orders');
        
        
        // Product type
        Route::get('producttype/list', [CountryPrefixController::class,'producttypelist'])->name('producttype');
        Route::get('producttype/add', [CountryPrefixController::class,'AddProductType'])->name('AddProductType');
        Route::post('producttype/add', [CountryPrefixController::class,'AddNewProductType'])->name('AddNewProductType');
        Route::get('producttype/edit/{id}', [CountryPrefixController::class,'EditProductType'])->name('EditProductType');
        Route::post('producttype/update/{id}', [CountryPrefixController::class,'UpdateProductType'])->name('UpdateProductType');
        
        //trending Brands
        Route::get('trending_brand/product/add', [TrendingController::class,'sel_product_brand'])->name('trendsel_product_brand');
        Route::post('trending_brand/added', [TrendingController::class,'added_product_brand'])->name('trendadded_product_brand');
        Route::get('trending_brand/product/delete/{id}', [TrendingController::class,'delete_product_brand'])->name('trenddelete_product1_brand');

        
        
        // Age Filter
        Route::get('agefilter/list', [FilterController::class,'agefilterlist'])->name('agefilter');
        Route::get('agefilter/add', [FilterController::class,'Addagefilter'])->name('Addagefilter');
        Route::post('agefilter/add', [FilterController::class,'AddNewagefilter'])->name('AddNewagefilter');
        Route::get('agefilter/edit/{id}', [FilterController::class,'Editagefilter'])->name('Editagefilter');
        Route::post('agefilter/update/{id}', [FilterController::class,'Updateagefilter'])->name('Updateagefilter');
        
        // Gender Filter
        Route::get('genderfilter/list', [FilterController::class,'genderfilterlist'])->name('genderfilter');
        Route::get('genderfilter/add', [FilterController::class,'Addgenderfilter'])->name('Addgenderfilter');
        Route::post('genderfilter/add', [FilterController::class,'AddNewgenderfilter'])->name('AddNewgenderfilter');
        Route::get('genderfilter/edit/{id}', [FilterController::class,'Editgenderfilter'])->name('Editgenderfilter');
        Route::post('genderfilter/update/{id}', [FilterController::class,'Updategenderfilter'])->name('Updategenderfilter');
        
        // Occasion Filter
        Route::get('occasionfilter/list', [FilterController::class,'occasionfilterlist'])->name('occasionfilter');
        Route::get('occasionfilter/add', [FilterController::class,'Addoccasionfilter'])->name('Addoccasionfilter');
        Route::post('occasionfilter/add', [FilterController::class,'AddNewoccasionfilter'])->name('AddNewoccasionfilter');
        Route::get('occasionfilter/edit/{id}', [FilterController::class,'Editoccasionfilter'])->name('Editoccasionfilter');
        Route::post('occasionfilter/update/{id}', [FilterController::class,'Updateoccasionfilter'])->name('Updateoccasionfilter');
        
        // Occasion Filter
        Route::get('relationshipfilter/list', [FilterController::class,'relationshipfilterlist'])->name('relationshipfilter');
        Route::get('relationshipfilter/add', [FilterController::class,'Addrelationshipfilter'])->name('Addrelationshipfilter');
        Route::post('relationshipfilter/add', [FilterController::class,'AddNewrelationshipfilter'])->name('AddNewrelationshipfilter');
        Route::get('relationshipfilter/edit/{id}', [FilterController::class,'Editrelationshipfilter'])->name('Editrelationshipfilter');
        Route::post('relationshipfilter/update/{id}', [FilterController::class,'Updaterelationshipfilter'])->name('Updaterelationshipfilter');
        
        
          
        // Flavour Filter
        Route::get('flavourfilter/list', [FilterController::class,'flavourfilterlist'])->name('flavourfilter');
        Route::get('flavourfilter/add', [FilterController::class,'Addflavourfilter'])->name('Addflavourfilter');
        Route::post('flavourfilter/add', [FilterController::class,'AddNewflavourfilter'])->name('AddNewflavourfilter');
        Route::get('flavourfilter/edit/{id}', [FilterController::class,'Editflavourfilter'])->name('Editflavourfilter');
        Route::post('flavourfilter/update/{id}', [FilterController::class,'Updateflavourfilter'])->name('Updateflavourfilter');
        Route::get('flavourfilter/toggle-status/{id}', [FilterController::class,'toggleflavourfilterstatus'])->name('toggleflavourfilterstatus');

        // Color Palette Filter
        Route::get('colorpalettefilter/list', [FilterController::class,'colorpalettefilterlist'])->name('colorpalettefilter');
        Route::get('colorpalettefilter/add', [FilterController::class,'Addcolorpalettefilter'])->name('Addcolorpalettefilter');
        Route::post('colorpalettefilter/add', [FilterController::class,'AddNewcolorpalettefilter'])->name('AddNewcolorpalettefilter');
        Route::get('colorpalettefilter/edit/{id}', [FilterController::class,'Editcolorpalettefilter'])->name('Editcolorpalettefilter');
        Route::post('colorpalettefilter/update/{id}', [FilterController::class,'Updatecolorpalettefilter'])->name('Updatecolorpalettefilter');
        Route::get('colorpalettefilter/toggle-status/{id}', [FilterController::class,'togglecolorpalettefilterstatus'])->name('togglecolorpalettefilterstatus');

        // Packaging Filter
        Route::get('packagingfilter/list', [FilterController::class,'packagingfilterlist'])->name('packagingfilter');
        Route::get('packagingfilter/add', [FilterController::class,'Addpackagingfilter'])->name('Addpackagingfilter');
        Route::post('packagingfilter/add', [FilterController::class,'AddNewpackagingfilter'])->name('AddNewpackagingfilter');
        Route::get('packagingfilter/edit/{id}', [FilterController::class,'Editpackagingfilter'])->name('Editpackagingfilter');
        Route::post('packagingfilter/update/{id}', [FilterController::class,'Updatepackagingfilter'])->name('Updatepackagingfilter');
        Route::get('packagingfilter/toggle-status/{id}', [FilterController::class,'togglepackagingfilterstatus'])->name('togglepackagingfilterstatus');

        // Plant Filter
        Route::get('plantfilter/list', [FilterController::class,'plantfilterlist'])->name('plantfilter');
        Route::get('plantfilter/add', [FilterController::class,'Addplantfilter'])->name('Addplantfilter');
        Route::post('plantfilter/add', [FilterController::class,'AddNewplantfilter'])->name('AddNewplantfilter');
        Route::get('plantfilter/edit/{id}', [FilterController::class,'Editplantfilter'])->name('Editplantfilter');
        Route::post('plantfilter/update/{id}', [FilterController::class,'Updateplantfilter'])->name('Updateplantfilter');
        Route::get('plantfilter/toggle-status/{id}', [FilterController::class,'toggleplantfilterstatus'])->name('toggleplantfilterstatus');

        

        // Celabration type
        Route::get('celabrationtype/list', [FilterController::class,'celabrationtypelist'])->name('celabrationtypelist');
        Route::get('celabrationtype/add', [FilterController::class,'Addcelabrationtype'])->name('Addcelabrationtype');
        Route::post('celabrationtype/add', [FilterController::class,'AddNewcelabrationtype'])->name('AddNewcelabrationtype');
        Route::get('celabrationtype/edit/{id}', [FilterController::class,'Editcelabrationtype'])->name('Editcelabrationtype');
        Route::post('celabrationtype/update/{id}', [FilterController::class,'Updatecelabrationtype'])->name('Updatecelabrationtype');
        
        
        Route::get('id/list', [IdController::class,'idlist'])->name('idlist');
        Route::get('id', [IdController::class,'idd'])->name('id');
        Route::post('id/add', [IdController::class,'idadd'])->name('idadd');
        Route::get('id/edit/{type_id}', [IdController::class,'idedit'])->name('idedit');
        Route::post('id/update', [IdController::class,'idupdate'])->name('idupdate');
        Route::get('id/delete/{type_id}', [IdController::class,'iddelete'])->name('iddelete');
        
        // for roles
        Route::get('roles/add', [SubadController::class,'add'])->name('roles');
        Route::get('roles', [SubadController::class,'sub'])->name('rolelist');
        Route::post('roles/added', [SubadController::class,'addnew'])->name('addnewrole');
        Route::get('roles/edit/{id}', [SubadController::class,'edit'])->name('roleedit');
        Route::post('roles/update/{id}', [SubadController::class,'update'])->name('updaterole');
        Route::get('roles/delete/{id}', [SubadController::class,'delete'])->name('deleterole');
        ///////SubAdmin////////
        Route::get('subadmin/list', [AdminController::class,'list'])->name('subadminlist');
        Route::get('subadmin/add', [AdminController::class,'Add'])->name('AddSubadmin');
        Route::post('subadmin/add/new', [AdminController::class,'AddNew'])->name('AddNewSubadmin');
        Route::get('subadmin/edit/{id}', [AdminController::class,'Edit'])->name('EditSubadmin');
        Route::post('subadmin/update/{id}', [AdminController::class,'Update'])->name('UpdateSubadmin');
        Route::get('subadmin/delete/{id}', [AdminController::class,'Delete'])->name('DeleteSubadmin');
        Route::get('list/notification/list/user', [NotificationController::class,'usernotlist'])->name('usernotlist');
        Route::get('list/notification/list/store', [NotificationController::class,'storenotlist'])->name('storenotlist');
        Route::get('list/notification/list/driver', [NotificationController::class,'drivernotlist'])->name('drivernotlist');
        Route::get('notification/list/user/delete_all', [NotificationController::class,'delete_all_user'])->name('delete_all_user_not');
        Route::get('notification/list/user/delete_read', [NotificationController::class,'delete_read_user'])->name('delete_read_user_not');
        Route::get('notification/list/store/delete_all', [NotificationController::class,'delete_all_store'])->name('delete_all_store_not');
        Route::get('notification/list/driver/delete_all', [NotificationController::class,'delete_all_driver'])->name('delete_all_driver_not');
        Route::get('set_delivery_boy_incentive', [SettingsController::class,'driverinc'])->name('driverinc');
        Route::get('add2home/{id}', [SubController::class,'add2home'])->name('add2home');
        Route::get('delfromhome/{id}', [SubController::class,'delfromhome'])->name('delfromhome');
        
        
        
        Route::get('txt_mail', [AdminController::class,'txt_mail'])->name('txt_mail');

        
        
        //subscription Admin Panel
        
        Route::get('admin/pending_orders_sub', [SubscriptionController::class,'admin_pen_orders'])->name('admin_pen_orders_sub');
        Route::get('admin/cancelled_orders_sub', [SubscriptionController::class,'admin_can_orders'])->name('admin_can_orders_sub');
        Route::get('admin/completed_orders_sub', [SubscriptionController::class,'admin_com_orders'])->name('admin_com_orders_sub');
        Route::get('orders/today/all_sub/', [SalesreportController::class,'sales_today_sub'])->name('sales_today_sub');
        Route::get('store/missed/orders_sub', [SubscriptionController::class,'missed_orders'])->name('missed_orders_sub');
        Route::get('admin/all_orders_sub', [SubscriptionController::class,'admin_all_orders'])->name('admin_all_orders_sub');
        Route::get('admin/ongoing_orders_sub', [SubscriptionController::class,'admin_on_orders'])->name('admin_on_orders_sub');
        Route::get('admin/out_for_delivery_orders_sub', [SubscriptionController::class,'admin_out_orders'])->name('admin_out_orders_sub');
        Route::get('admin/payment_failed_orders_sub', [SubscriptionController::class,'admin_failed_orders'])->name('admin_failed_orders_sub');
        Route::get('sub_cancelled/orders', [SubscriptionController::class,'store_cancelled'])->name('store_cancelled_sub');
        
        Route::get('userss/wallet_history_transactions', [UserwalletController::class,'list_transactions'])->name('user_wallet_transactions');
         Route::get('users_wallet/wallet_ledger_report', [UserwalletController::class,'wallet_ledger'])->name('wallet_ledger_report');

        
        //Subscription Order Report
        Route::get('admin/all_orders_report_admin', [AdminorderController::class,'subscription_order_reports'])->name('all_orders_report_admin');
        Route::get('admin/pending_orders_report_admin', [AdminorderController::class,'subscription_order_reports'])->name('pending_orders_report_admin');
        Route::get('admin/ongoing_orders_report_admin', [AdminorderController::class,'subscription_order_reports'])->name('ongoing_orders_report_admin');
        Route::get('admin/out_for_delivery_orders_report_admin', [AdminorderController::class,'subscription_order_reports'])->name('out_for_delivery_orders_report_admin');
        Route::get('admin/completed_orders_report_admin', [AdminorderController::class,'subscription_order_reports'])->name('completed_orders_report_admin');
        Route::get('admin/cancelled_orders_report_admin', [AdminorderController::class,'subscription_order_reports'])->name('cancelled_orders_report_admin');
        Route::get('admin/missed_orders_report_admin', [AdminorderController::class,'subscription_order_reports'])->name('missed_orders_report_admin');
        Route::get('admin/pause_orders_report_admin', [AdminorderController::class,'subscription_order_reports'])->name('pause_orders_report_admin');
        Route::post('admin/export_all_reports_admin', [AdminorderController::class,'export_all_reports'])->name('export_all_reports_admin');

  
  
        Route::post('admin/assign_to_vendor', [AdminorderController::class,'assign_to_vendor'])->name('assign_to_vendor');
        Route::post('admin/admin_processing', [AdminorderController::class,'admin_processing'])->name('admin_processing');
        Route::post('admin/ready_for_pickup', [AdminorderController::class,'ready_for_pickup'])->name('admin_ready_for_pickup');
        Route::post('admin/out_for_delivery', [AdminorderController::class,'out_for_delivery'])->name('admin_out_for_delivery');
        Route::post('admin/completed_delivery', [AdminorderController::class,'completed_delivery'])->name('admin_delivery_completed');
        Route::post('admin/admin_delivery_refund', [AdminorderController::class,'delivery_refund'])->name('admin_delivery_refund');
        Route::post('admin/update_delivery_status', [AdminorderController::class,'update_delivery_status'])->name('update_delivery_status');
        Route::post('admin/admin_delivery_cancel', [AdminorderController::class,'delivery_cancel'])->name('admin_delivery_cancel');
        
        
         //B2B Controller 
        Route::get('allstoreorders', [B2bController::class,'allstoreorders'])->name('allstoreorders');
        Route::get('addstoreorder', [B2bController::class,'addstoreorder'])->name('addstoreorder');
        Route::get('/get_products', [B2bController::class,'get_products'])->name('get_products');
        Route::get('/get_product_details', [B2bController::class,'get_product_details'])->name('get_product_details');
        Route::post('/bborderadd', [B2bController::class,'bborderadd'])->name('bborderadd');
        Route::get('/bborderedit/{order_id}', [B2bController::class,'bborderedit'])->name('bborderedit');
        Route::get('/bborderdelete/{order_id}', [B2bController::class,'bborderdelete'])->name('bborderdelete');
        Route::post('/bborderupdate', [B2bController::class, 'bborderupdate'])->name('bborderupdate');
        Route::post('/update-partially-paid-value', [B2bController::class, 'updatePartiallyPaidValue'])->name('updatePartiallyPaidValue');
        Route::post('/updatepaymentstatus', [B2bController::class, 'updatepaymentstatus'])->name('updatepaymentstatus');
        Route::post('/updateorderstatus', [B2bController::class, 'updateorderstatus'])->name('updateorderstatus');

        
        // flavours
        Route::get('flavours', [FlavoursController::class,'flavourslist'])->name('flavours');
        Route::get('flavours/add', [FlavoursController::class,'flavoursadd'])->name('flavoursadd');
        Route::post('flavours/save', [FlavoursController::class,'saveflavours'])->name('saveflavours');
        Route::get('flavours/edit/{id}', [FlavoursController::class, 'editflavours'])->name('editflavours');
        Route::post('updateflavours/{id}', [FlavoursController::class,'updateflavours'])->name('updateflavours');
        Route::get('deleteflavours/{id}', [FlavoursController::class,'deleteflavours'])->name('deleteflavours');
        
        
        //Single Order Chanage 
        Route::get('/single_orderlist', [SingleorderController::class, 'single_orderlist'])->name('single_orderlist');
        Route::get('/addsingleorder', [SingleorderController::class, 'addsingleorder'])->name('addsingleorder');
        Route::post('/storesingleorder', [SingleorderController::class, 'storesingleorder'])->name('storesingleorder');
        Route::post('/manualupdateorderstatus', [SingleorderController::class, 'manualupdateorderstatus'])->name('manualupdateorderstatus');
        Route::post('/manualupdatepaymentstatus', [SingleorderController::class, 'manualupdatepaymentstatus'])->name('manualupdatepaymentstatus');
        Route::post('/updatePartiallyPaidValueorder', [SingleorderController::class, 'updatePartiallyPaidValueorder'])->name('updatePartiallyPaidValueorder');
        Route::get('/singleorderdelete/{order_id}', [SingleorderController::class, 'singleorderdelete'])->name('singleorderdelete');
        Route::get('/singleorderedit/{order_id}', [SingleorderController::class,'singleorderedit'])->name('singleorderedit');
        Route::post('/updatesingleorder', [SingleorderController::class,'updatesingleorder'])->name('updatesingleorder');

   
        
    });
});

Route::get('lang/change', [LanguageController::class,'change'])->name('changeLang');

/*coupon*/

Route::namespace("Store")->prefix('vendors')->group(function () {

        // for login
        Route::get('/', [StoreLoginController::class,'storeLogin'])->name('storeLogin');
        Route::get('secret-store-login/{id}', [StoreLoginController::class,'secretStoreLogin'])->name('secret-store-login');
        Route::get('secret-store-login1', [StoreLoginController::class,'secretStoreLogin1'])->name('secret-store-login1'); 
        Route::get('store_register/', [StoreregController::class,'register_store'])->name('store_register');
        Route::post('store_registered/', [StoreregController::class,'store_registered'])->name('store_registered');
        Route::post('loginCheck', [StoreLoginController::class,'storeLoginCheck'])->name('storeLoginCheck');
        
        Route::group(['middleware' => 'auth:store'], function () {    
        

        Route::get('logout', [StoreLoginController::class,'logout'])->name('storelogout');
        Route::get('home', [StoreHomeController::class,'storeHome'])->name('storeHome');
        Route::get('product/add', [StProductController::class,'sel_product'])->name('sel_product');
        Route::post('product/added', [StProductController::class,'added_product'])->name('added_product');
        Route::get('product/delete/{id}', [StProductController::class,'delete_product'])->name('delete_product');

       
        Route::post('product/stock/{id}', [StProductController::class,'stock_update'])->name('stock_update');
        Route::get('logout/', [StoreLoginController::class,'logout'])->name('storelogout');
        Route::get('orders/next_day', [AssignorderController::class,'orders'])->name('storeOrders');
        Route::get('orders/today', [AssignorderController::class,'assignedorders'])->name('storeassignedorders');
        Route::post('orders/confirm/{cart_id}', [AssignorderController::class,'confirm_order'])->name('store_confirm_order');
        Route::get('orders/reject/{cart_id}', [OrderController::class,'reject_order'])->name('store_reject_order');
        Route::get('orders/products/cancel/{store_order_id}', [OrderController::class,'cancel_products'])->name('store_cancel_product');
        
        Route::get('update/stock', [StProductController::class,'st_product'])->name('st_product');
        Route::get('payout/request', [StorePayoutController::class,'payout_req'])->name('payout_req');
        Route::post('payout/request/sent', [StorePayoutController::class,'req_sent'])->name('payout_req_sent');
        
        Route::get('store/invoice/{cart_id?}/{delivery_date?}', [InvoiceController::class,'invoice'])->name('invoice');
        Route::get('store/pdf/invoice/{cart_id}', [InvoiceController::class,'pdfinvoice'])->name('pdfinvoice');
        Route::get('stproducts/price', [PriceController::class,'stt_product'])->name('stt_product');
        Route::get('exportstt_prod', [PriceController::class,'exportstt_prod'])->name('exportstt_prod');
        Route::post('stproduct/price/update/{id}', [PriceController::class,'price_update'])->name('price_update');
        
        Route::get('store/invoice_mul/{subscription_idss?}/{user_ids?}', [InvoiceController::class,'invoice_mul'])->name('invoice_mul');
        Route::get('store/invoice_today/{delivery_unique_code?}/{store_order_id?}/{delivery_date?}', [InvoiceController::class,'invoice_today'])->name('invoice_today');
        
        Route::get('bulk/upload', [ImpexcelController::class,'bulkup'])->name('bulkuprice');
        Route::post('bulk_upload/price', [ImpexcelController::class,'import'])->name('bulk_uploadprice');
        Route::post('bulk_upload/stock', [ImpexcelController::class,'importstock'])->name('bulk_uploadstock');
        
        
        Route::get('itemlist/requirement/today', [StRequiredController::class,'reqfortoday'])->name('reqfortoday');
        Route::post('itemlist/requirement/datewise', [StRequiredController::class,'reqfordate'])->name('datewise_itemsales');
        
        Route::get('store_orders/today/all/', [StSalesreportController::class,'sales_today'])->name('store_sales_today');
        Route::post('store_orders/day-wise/', [StSalesreportController::class,'orders'])->name('store_datewise_orders');
        
        
        
        Route::get('store/orderbyphoto/', [ByphotoController::class,'user_list'])->name('storeorder_byphoto');
        Route::get('store/makeorder/{id}', [ByphotoController::class,'sel_product'])->name('store_accept_order');
        Route::post('list/product/added/', [ByphotoController::class,'added_product'])->name('listadded_product');
        Route::get('admin/reject/orderlist/{id}', [ByphotoController::class,'rejectorder'])->name('admin_reject_orderphoto');
        
        Route::get('list/product/delete_from_cart/{id}', [ByphotoController::class,'delete_product'])->name('delete_product_from_cart');
        Route::post('list/product/add_qty/{id}', [ByphotoController::class,'add_qty'])->name('add_qty_to_cart');
        Route::post('reject/order/{id}', [ByphotoController::class,'rejectorder'])->name('store_reject_orderbyphoto');
        Route::post('order/processed/{ord_id}', [ByphotoController::class,'checkout'])->name('process_orderby');
        
        Route::get('storebannerlist', [StorebannerController::class,'bannerlist'])->name('storebannerlist');
        Route::get('storebanner', [StorebannerController::class,'banner'])->name('storebanner');
        Route::post('storebanneradd', [StorebannerController::class,'banneradd'])->name('storebanneradd');
        Route::get('storebanneredit/{banner_id}', [StorebannerController::class,'banneredit'])->name('storebanneredit');
        Route::post('storebannerupdate/{banner_id}', [StorebannerController::class,'bannerupdate'])->name('storebannerupdate');
        Route::get('storebannerdelete/{banner_id}', [StorebannerController::class,'bannerdelete'])->name('storebannerdelete');
        
        
        Route::get('deal/list', [DealController::class,'list'])->name('deallist');
        Route::get('deal/add', [DealController::class,'AddDeal'])->name('AddDeal');
        Route::post('deal/add/new', [DealController::class,'AddNewDeal'])->name('AddNewDeal');
        Route::get('deal/edit/{id}', [DealController::class,'EditDeal'])->name('EditDeal');
        Route::post('deal/update/{id}', [DealController::class,'UpdateDeal'])->name('UpdateDeal');
        Route::get('deal/delete/{id}', [DealController::class,'DeleteDeal'])->name('DeleteDeal');
        
        
        Route::get('store/timeslot', [StoreTimeslotController::class,'timeslot'])->name('storetimeslot');
        Route::post('store/timeslotupdate', [StoreTimeslotController::class,'timeslotupdate'])->name('storetimeslotupdate');
        Route::post('amountupdate', [StoreTimeslotController::class,'amountupdate'])->name('amountupdate');
        Route::post('del_charge/update', [StoreTimeslotController::class,'updatedel_charge'])->name('updatedel_charge');
        
        Route::get('st/product/list', [StoreProductController::class,'list'])->name('storeproductlist');
        Route::get('st/product/add', [StoreProductController::class,'AddProduct'])->name('storeAddProduct');
        Route::post('st/product/add/new', [StoreProductController::class,'AddNewProduct'])->name('storeAddNewProduct');
        Route::get('st/product/edit/{product_id}', [StoreProductController::class,'EditProduct'])->name('storeEditProduct');
        Route::post('st/product/update/{product_id}', [StoreProductController::class,'UpdateProduct'])->name('storeUpdateProduct');
        Route::get('st/product/delete/{product_id}', [StoreProductController::class,'DeleteProduct'])->name('storeDeleteProduct');
        
        Route::get('special/varient/{id}', [StoreVarientController::class,'varient'])->name('storevarient');
        Route::get('special/varient/add/{id}', [StoreVarientController::class,'Addproduct'])->name('storeadd-varient');
        Route::post('special/varient/add/new', [StoreVarientController::class,'AddNewproduct'])->name('storeAddNewvarient');
        Route::get('special/varient/edit/{id}', [StoreVarientController::class,'Editproduct'])->name('storeedit-varient');
        Route::post('special/varient/update/{id}', [StoreVarientController::class,'Updateproduct'])->name('storeupdate-varient');
        Route::get('special/varient/delete/{id}', [StoreVarientController::class,'deleteproduct'])->name('storedelete-varient');
        
        
        Route::get('callback_requests', [CallbackController::class,'callbacklist'])->name('callback_requests');
        Route::get('callbackproc/{id}', [CallbackController::class,'call_proc'])->name('callbackproc');
        
        Route::get('notification/to-users', [UsrnotificationController::class,'storeNotification'])->name('storeNotification');
        Route::post('notification/send', [UsrnotificationController::class,'storeNotificationSend'])->name('storeNotificationSend');
        
    
        Route::get('store/completed_orders', [StoreordersController::class,'store_com_orders'])->name('store_com_orders');
        Route::get('store/pending_orders', [StoreordersController::class,'store_pen_orders'])->name('store_pen_orders');
        Route::get('store/cancelled_orders', [StoreordersController::class,'store_can_orders'])->name('store_can_orders');
        
        
        Route::get('d_boy/list', [DeliveryboyController::class,'list'])->name('store_d_boylist');
        Route::get('d_boy/add', [DeliveryboyController::class,'AddD_boy'])->name('store_AddD_boy');
        Route::post('d_boy/add/new', [DeliveryboyController::class,'AddNewD_boy'])->name('store_AddNewD_boy');
        Route::get('d_boy/edit/{id}', [DeliveryboyController::class,'EditD_boy'])->name('store_EditD_boy');
        Route::post('d_boy/update/{id}', [DeliveryboyController::class,'UpdateD_boy'])->name('store_UpdateD_boy');
        Route::get('d_boy/delete/{id}', [DeliveryboyController::class,'DeleteD_boy'])->name('store_DeleteD_boy');
        
        Route::get('st_driver_callback_requests', [CallbackController::class,'drivercallbacklist'])->name('st_driver_callback_requests');
        Route::get('st_driver_callbackproc/{id}', [CallbackController::class,'driver_call_proc'])->name('st_driver_callbackproc');
        
        
        Route::get('d_boy/orders/{id}', [StoreordersController::class,'store_dboy_orders'])->name('store_dboy_orders');
        Route::post('st/d_boy/assign/{id}', [StoreordersController::class,'assigndboyo'])->name('sto_dboy_assign');
        Route::get('st/missed/orders', [StoreordersController::class,'missed_orders'])->name('st_missed_orders');
        
        Route::get('st/status/change/{cart_id}', [StoreordersController::class,'change'])->name('st_changeStatus');
        Route::post('d_boy/assign/{id}', [StoreordersController::class,'assigndboy'])->name('st_dboy_assign');
        Route::get('item-sales-report/last-30-days', [StRequiredController::class,'reqforthirty'])->name('reqforthirty');
        Route::get('order-report/fromtodays', [StRequiredController::class,'orderreport'])->name('orderreport');
        Route::get('order-report/paymenthistory', [StRequiredController::class,'paymenthistory'])->name('paymenthistory');
       Route::post('order-report/orderreportexport', [StRequiredController::class,'orderreportexport'])->name('orderreportexport');
        Route::get('order-report/checkmailstatus', [StRequiredController::class,'checkmailstatus'])->name('checkmailstatus');
        
        
        Route::get('order/reports', [DeliveryboyController::class,'boy_reports'])->name('st_boy_reports');
        Route::post('incentive', [StoreTimeslotController::class,'updateincentive'])->name('up_store_incentive');
        Route::get('dboy_incentive', [DriverfinanceController::class,'boy_incentive'])->name('store_boy_incentive');
        
        
        Route::post('dboy_pay/{dboy_id}', [DriverfinanceController::class,'incentive_pay'])->name('store_incentive_pay');
        Route::post('Orders/Reassign/{cart_id}', [AssignorderController::class,'reassign_order'])->name('store_reassign_order');
        
        
        Route::get('driver/Notification', [UsrnotificationController::class,'storeNotificationdriver'])->name('storeNotificationdriver');
        Route::post('driver/Notification/send', [UsrnotificationController::class,'Notification_to_driver_Send'])->name('store_Notification_to_driver_Send');
        Route::get('sendnotificationus', [UsrnotificationController::class,'sendnotificationus'])->name('sendnotificationus');
        
        Route::get('store/home-category', [StorehomecateController::class,'allhomecate'])->name('storehomecate');
        Route::get('store/home-category/add', [StorehomecateController::class,'AddCategory'])->name('storeAddHomeCategory');
        Route::post('store/home-category/insert', [StorehomecateController::class,'InsertCategory'])->name('storeInsertHomeCategory');
        Route::get('store/home-category/edit/{id}', [StorehomecateController::class,'EditCategory'])->name('storeoHomecateEditCategory');
        Route::post('store/home-category/update/{id}', [StorehomecateController::class,'UpdateCategory'])->name('storeUpdateHomeCategory');
        Route::get('store/home-category/delete/{id}', [StorehomecateController::class,'DeleteCategory'])->name('storeHomecateDeleteCategory');
        
        
        Route::get('store/assign-home-category/{id}', [StoreassignHomecateController::class,'assignhomecat'])->name('storeAssignHomeCategory');
        Route::post('store/assign-home-category/insert', [StoreassignHomecateController::class,'InsertAssignHomeCat'])->name('storeInsertAssignHomeCategory');
        Route::get('store/assign-home-category/delete/{id}', [StoreassignHomecateController::class,'DeleteAssignhomecat'])->name('storeDeleteAssignHomeCategory');
        
        Route::get('products/order_quantity', [PriceController::class,'stt_product2'])->name('stt_product2');
        Route::post('product/order_quantity/update/{id}', [PriceController::class,'qty_update'])->name('qty_update');
        
        Route::post('bulk_upload/order_qty', [ImpexcelController::class,'importquantity'])->name('importquantity');
        
        
        // for Secondary banner
        Route::get('secondary_bannerlist', [SecondaryController::class,'bannerlist'])->name('sec_bannerlist');
        Route::get('secondary_banner', [SecondaryController::class,'banner'])->name('sec_banner');
        Route::post('secondary_banneradd', [SecondaryController::class,'banneradd'])->name('sec_banneradd');
        Route::get('secondary_banneredit/{banner_id}', [SecondaryController::class,'banneredit'])->name('sec_banneredit');
        Route::post('secondary_bannerupdate/{banner_id}', [SecondaryController::class,'bannerupdate'])->name('sec_bannerupdate');
        Route::get('secondary_bannerdelete/{banner_id}', [SecondaryController::class,'bannerdelete'])->name('sec_bannerdelete');
        
        // for society
        Route::get('service_societylist', [AreaController::class,'societylist'])->name('ser_societylist');
        Route::get('service_societyedit/{ser_id}', [AreaController::class,'societyedit'])->name('ser_societyedit');
        Route::post('service_societyupdate/{ser_id}', [AreaController::class,'societyupdate'])->name('ser_societyupdate');
        
        
        Route::get('societyenable/{ser_id}', [AreaController::class,'societyenable'])->name('ser_societycheck');
        
        Route::get('service_societydelete/{ser_id}', [AreaController::class,'societydelete'])->name('ser_delete');
        Route::get('store/all_orders', [StoreordersController::class,'store_all_orders'])->name('store_all_orders');
        Route::get('store/ongoing_orders', [StoreordersController::class,'store_on_orders'])->name('store_on_orders');
        Route::get('store/out_for_delivery_orders', [StoreordersController::class,'store_out_orders'])->name('store_out_orders');
        Route::get('store/payment_failed_orders', [StoreordersController::class,'store_failed_orders'])->name('store_failed_orders');
        
        Route::get('spotlight/add', [StProductController::class,'sp_product'])->name('spotlight_product');
        Route::post('spotlight/added', [StProductController::class,'added_spotlight'])->name('added_spotlight');
        Route::get('spotlight/delete/{id}', [StProductController::class,'rem_spotlight'])->name('rem_spotlight');
        Route::get('store/invoice/a4/{cart_id?}/{store_order_id?}/{delivery_date?}', [InvoiceController::class,'a4invoice'])->name('a4invoice');
        Route::post('serarea/add', [AreaController::class,'societyadd'])->name('ser_societyadddd');
        
        Route::get('store/invoice_today/a4/{delivery_unique_code?}/{store_order_id?}/{delivery_date?}', [InvoiceController::class,'a4invoice_today'])->name('a4invoice_today');

        
        //Subscription Store 
        //dummy
        Route::get('store/all_orders_sub_query', [StoreordersControllerSubscription::class,'all_orders_sub_query'])->name('all_orders_sub_query');
        
        
        Route::get('store/all_orders_sub', [StoreordersControllerSubscription::class,'store_all_orders'])->name('store_all_orders_sub');
        Route::get('store/pending_orders_sub', [StoreordersControllerSubscription::class,'store_pen_orders'])->name('store_pen_orders_sub');
        Route::get('store/cancelled_orders_sub', [StoreordersControllerSubscription::class,'store_can_orders'])->name('store_can_orders_sub');
        Route::get('store/ongoing_orders_sub', [StoreordersControllerSubscription::class,'store_on_orders'])->name('store_on_orders_sub');
        Route::get('store/out_for_delivery_orders_sub', [StoreordersControllerSubscription::class,'store_out_orders'])->name('store_out_orders_sub');
        Route::get('store/payment_failed_orders_sub', [StoreordersControllerSubscription::class,'store_failed_orders'])->name('store_failed_orders_sub');
        Route::get('store/completed_orders_sub', [StoreordersControllerSubscription::class,'store_com_orders'])->name('store_com_orders_sub');
        Route::get('st/missed/orders_sub', [StoreordersControllerSubscription::class,'missed_orders'])->name('st_missed_orders_sub');
        Route::get('orders/today_sub', [AssignorderControllerSubscription::class,'assignedorders'])->name('storeassignedorders_sub');
        Route::get('orders/next_day_sub', [AssignorderControllerSubscription::class,'orders'])->name('storeOrders_sub');
        Route::post('orders/confirm_today/{subscription_id}', [AssignorderControllerSubscription::class,'confirm_order_today'])->name('store_confirm_order_today');
        Route::post('Orders/Reassign_today/{delivery_unique_code}', [AssignorderControllerSubscription::class,'reassign_order'])->name('store_reassign_order_today');
        
        Route::get('orders/today_mul_sub', [AssignorderControllerSubscription::class,'assignedorders_mul'])->name('storeassignedorders_mul_sub');
         Route::post('Orders/Reassign_today_mutiple/{delivery_unique_code}', [AssignorderControllerSubscription::class,'reassign_order_mutiple'])->name('store_reassign_order_today_mutiple');
        Route::get('orders/processing_mul_sub', [AssignorderControllerSubscription::class,'assignedprocessorders_mul'])->name('storeassignedproorders_mul_sub');
        Route::post('Orders/store_processing_product', [AssignorderControllerSubscription::class,'store_processing_product'])->name('store_processing_product');
       
        Route::get('orders/next_day_sub_multiple', [AssignorderControllerSubscription::class,'orders_multiple'])->name('storeOrders_sub_multiple');

        Route::get('orders/today_mul', [AssignorderController::class,'assignedorders_mul'])->name('storeassignedorders_mul');
        Route::post('Orders/Reassign_mul/{cart_id}', [AssignorderController::class,'reassign_order_mul'])->name('store_reassign_order_mul');
        Route::get('orders/next_day_mul', [AssignorderController::class,'orders_mul'])->name('storeOrders_mul');

        Route::get('/delivery_wise_orders_report', [StoreordersControllerSubscription::class,'delivery_wise_orders_report'])->name('delivery_wise_orders_report');

        //maruti 10-10-2022
        Route::get('/coupon_wise_orders_report', [StoreordersControllerSubscription::class,'coupon_wise_orders_report'])->name('coupon_wise_orders_report');


      //Subscription Order Report
        Route::get('store/all_orders_report', [StoreordersControllerSubscription::class,'subscription_order_reports'])->name('all_orders_report');
        Route::get('store/pending_orders_report', [StoreordersControllerSubscription::class,'subscription_order_reports'])->name('pending_orders_report');
        Route::get('store/ongoing_orders_report', [StoreordersControllerSubscription::class,'subscription_order_reports'])->name('ongoing_orders_report');
        Route::get('store/out_for_delivery_orders_report', [StoreordersControllerSubscription::class,'subscription_order_reports'])->name('out_for_delivery_orders_report');
        Route::get('store/completed_orders_report', [StoreordersControllerSubscription::class,'subscription_order_reports'])->name('completed_orders_report');
        Route::get('store/cancelled_orders_report', [StoreordersControllerSubscription::class,'subscription_order_reports'])->name('cancelled_orders_report');
        Route::get('store/missed_orders_report', [StoreordersControllerSubscription::class,'subscription_order_reports'])->name('missed_orders_report');
        Route::get('store/pause_orders_report', [StoreordersControllerSubscription::class,'subscription_order_reports'])->name('pause_orders_report');
        Route::post('store/export_all_reports', [StoreordersControllerSubscription::class,'export_all_reports'])->name('export_all_reports');


        Route::post('store/pause_and_resume_order', [StoreordersControllerSubscription::class,'pause_and_resume_order'])->name('pause_and_resume_order');
        Route::post('store/order_si_payment_deduction', [StoreordersControllerSubscription::class,'order_si_payment_deduction'])->name('order_si_payment_deduction');
        
        Route::get('/today_payment_report', [StoreordersControllerSubscription::class,'today_payment_report'])->name('today_payment_report');
        Route::get('/produt_report', [StoreordersControllerSubscription::class,'produt_report'])->name('produt_report');

    // for store roles
        Route::get('store/add', [StoresubadController::class,'add'])->name('storeroles');
        Route::get('store/rolelist', [StoresubadController::class,'sub'])->name('storerolelist');
        Route::post('store/added', [StoresubadController::class,'addnew'])->name('storeaddnewrole');
        Route::get('store/edit/{id}', [StoresubadController::class,'edit'])->name('storeroleedit');
        Route::post('store/update/{id}', [StoresubadController::class,'update'])->name('storeupdaterole');
        Route::get('store/delete/{id}', [StoresubadController::class,'delete'])->name('storedeleterole');
        
        //for team mgmt
        
        Route::get('store/substore/list', [StoresubController::class,'list'])->name('substorelist');
        Route::get('store/substore/add', [StoresubController::class,'Add'])->name('AddStoreadmin');
        Route::post('store/substore/add/new', [StoresubController::class,'AddNew'])->name('AddNewStoreadmin');
        Route::get('store/substore/edit/{id}', [StoresubController::class,'Edit'])->name('EditStoreadmin');
        Route::post('store/substore/update/{id}', [StoresubController::class,'Update'])->name('UpdateStoreadmin');
        Route::get('store/substore/delete/{id}', [StoresubController::class,'Delete'])->name('DeleteStoreadmin');
        
          
          
        Route::get('store/home-category', [StorehomecateController::class,'allhomecate'])->name('storehomecate');
        Route::get('store/home-category/add', [StorehomecateController::class,'AddCategory'])->name('storeAddHomeCategory');
        Route::post('store/home-category/insert', [StorehomecateController::class,'InsertCategory'])->name('storeInsertHomeCategory');
        Route::get('store/home-category/edit/{id}', [StorehomecateController::class,'EditCategory'])->name('storeoHomecateEditCategory');
        Route::post('store/home-category/update/{id}', [StorehomecateController::class,'UpdateCategory'])->name('storeUpdateHomeCategory');
        Route::get('store/home-category/delete/{id}', [StorehomecateController::class,'DeleteCategory'])->name('storeHomecateDeleteCategory');
        
        
        Route::get('store/all_payment_report', [StoreordersControllerSubscription::class,'all_payment_report'])->name('all_payment_report');
        Route::post('processing_order', [StoreordersControllerSubscription::class,'processing_order'])->name('processing_order');
        Route::post('ready_for_pickup', [StoreordersControllerSubscription::class,'ready_for_pickup'])->name('ready_for_pickup');
        Route::post('out_for_delivery', [StoreordersControllerSubscription::class,'out_for_delivery'])->name('out_for_delivery');
        Route::post('update_delivery_status_vendor', [StoreordersControllerSubscription::class,'update_delivery_status_vendor'])->name('update_delivery_status_vendor');





    }); 

}); 
//});

