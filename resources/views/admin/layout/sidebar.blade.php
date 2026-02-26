	<!-- BEGIN #sidebar -->

	@if($admin->role_id==0)

		<div id="sidebar" class="app-sidebar">

			<!-- BEGIN scrollbar -->

			<div class="app-sidebar-content" data-height="100%" style="overflow-y: auto;height: 100%;">

				<!-- BEGIN menu -->

				<div class="menu">

					<!-- <div class="menu-header">{{ __('keywords.Navigation') }}</div> -->

					<div class="mt-4 menu-item {{ request()->is('home') ? 'active' : ''}}">

						<a href="{{route('adminHome')}}" class="menu-link">

							<span class="menu-icon"><i class="fa fa-laptop"></i></span>

							<span class="menu-text">{{ __('keywords.Dashboard') }}</span>

						</a>

					</div>

				    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('keywords.Settings') }}</div>
					<div class="menu-item has-sub {{ (request()->is('global_settings') || request()->is('event/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cog"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Web and App Settings') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('global_settings') || request()->is('event/*') ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('global_settings') ? 'active' : ''}}">
        						<a href="{{route('app_details')}}" class="menu-link">
        							<span class="menu-text">{{ __('Change Logo') }}</span>
        						</a>
        					</div>
        					
							<div class="menu-item {{ request()->is('event/*') ? 'active' : ''}}">
								<a href="{{route('eventlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Banner') }}</span>
								</a>
							</div>
							
							<div class="menu-item {{ request()->is('event-occasion/*') ? 'active' : ''}}">
								<a href="{{route('eventlist_occasion')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Occasion') }}</span>
								</a>
							</div>
							
							<div class="menu-item {{ request()->is('filter-occasion/*') ? 'active' : ''}}">
								<a href="{{route('filterlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Category Filters') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('Exclusive-Picks/*') ? 'active' : ''}}">
								<a href="{{route('exclusivepickslist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Exclusive Picks') }}</span>
								</a>
							</div>

						</div>
                    </div>
					  <div class="menu-item {{ request()->is('cod-setting') ? 'active' : ''}}">
						<a href="{{route('cod-setting')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-money-bill-alt"></i></span>
							<span class="menu-text">{{ __('COD Settings') }}</span>
						</a>
					</div>
                    
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Category and Product Management') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('product/*') || request()->is('varient/*') || request()->is('bulk_upload/*') || request()->is('category/*') || request()->is('sub-category/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-list-ul"></i>
							</span>
							<span class="menu-text">{{ __('Category Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('category/*') || request()->is('sub-category/*') ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('category/*') ? 'active' : ''}}">
								<a href="{{route('catlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Categories')}}</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('sub-category/*') ? 'active' : ''}}">
								<a href="{{route('subcatlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Subcategories')}}</span>
								</a>
							</div>

						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('product/*') || request()->is('varient/*') || request()->is('bulk/upload')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cubes"></i>
							</span>
							<span class="menu-text">{{ __('Product Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ (request()->is('product/*') || request()->is('varient/*') || request()->is('bulk/upload')) ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('product/*') ? 'active' : ''}} {{ request()->is('varient/*') ? 'active' : ''}}">
								<a href="{{route('productlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Products')}}</span>
								</a>
							</div>
							
							<!--<div class="menu-item {{ request()->is('store_products/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('st_plist')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Store Products')}}({{ __('keywords.request')}})</span>-->
							<!--	</a>-->
							<!--</div>-->
        					
							<div class="menu-item {{ request()->is('bulk/upload') ? 'active' : ''}}">
								<a href="{{route('bulkup')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Bulk Upload') }}</span>
								</a>
							</div>

						</div>
                    </div>
					
                    
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Vendor Management') }}</div>
            
                    <div class="menu-item has-sub {{ (request()->is('admin/vendor/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-industry"></i>
							</span>
							<span class="menu-text">{{ __('Vendor List') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('admin/vendor/*') ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('admin/vendor/*') ? 'active' : ''}}">

								<a href="{{route('storeclist')}}" class="menu-link">

									<span class="menu-text">List of Registered Vendors</span>

								</a>

							</div>

						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('vendor/waiting_for_approval/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-check-circle"></i>
							</span>
							<span class="menu-text">{{ __('Vendor Approval') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('vendor/waiting_for_approval/*') ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('vendor/waiting_for_approval/*') ? 'active' : ''}}">
								<a href="{{route('storeapprove')}}" class="menu-link">
									<span class="menu-text">Vendor Approval</span>
								</a>
							</div>
					
						</div>
                    </div>
                    
                    
                    
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Order Management') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('admin/all_orders_report_admin')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-shopping-cart"></i>
							</span>
							<span class="menu-text">{{ __('Customer Orders') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}">
							<div class="menu-item {{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}">
                                <a href="{{route('all_orders_report_admin','orders_status=All')}}" class="menu-link">
                                    <span class="menu-text">Manage Customer Orders</span>
                                </a>
                            </div>
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('single_orderlist') || request()->is('addsingleorder') || request()->is('singleorderedit/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-shopping-basket"></i>
							</span>
							<span class="menu-text">{{ __('Single Orders') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ (request()->is('single_orderlist') || request()->is('addsingleorder') || request()->is('singleorderedit/*')) ? 'active' : ''}}">
							<div class="menu-item {{ (request()->is('single_orderlist') || request()->is('addsingleorder') || request()->is('singleorderedit/*')) ? 'active' : ''}}">
                                <a href="{{route('single_orderlist')}}" class="menu-link">
                                    <span class="menu-text">Single Orders</span>
                                </a>
                            </div>
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('allstoreorders') || request()->is('addstoreorder') || request()->is('bborderedit/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-shipping-fast"></i>
							</span>
							<span class="menu-text">{{ __('B2B Orders') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ (request()->is('allstoreorders') || request()->is('addstoreorder') || request()->is('bborderedit/*')) ? 'active' : ''}}">
							<div class="menu-item {{ (request()->is('allstoreorders') || request()->is('addstoreorder') || request()->is('bborderedit/*')) ? 'active' : ''}}">
								<a href="{{route('allstoreorders')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage B2B Orders')}}</span>
								</a>
							</div>
						</div>
                    </div>
                    
                    
                    
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Customer Management') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('admin/user/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-user"></i>
							</span>
							<span class="menu-text">{{ __('User Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
                        
                        <div class="menu-submenu {{ request()->is('admin/user/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('admin/user/*') ? 'active' : ''}}">
    							<a href="{{route('userlist')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Users')}}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    
					<div class="menu-item has-sub {{ (request()->is('roles/*') || request()->is('roles')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-user"></i>
							</span>
							<span class="menu-text">{{ __('Role Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
                        
                        <div class="menu-submenu {{ (request()->is('roles/*') || request()->is('roles')) ? 'active' : ''}}">
    						<div class="menu-item {{ (request()->is('roles/*') || request()->is('roles')) ? 'active' : ''}}">
    							<a href="{{route('rolelist')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Roles')}}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('admin/subadmin/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-user"></i>
							</span>
							<span class="menu-text">{{ __('Sub Admin Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
                        
                        <div class="menu-submenu {{ request()->is('admin/subadmin/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('admin/subadmin/*') ? 'active' : ''}}">
    							<a href="{{route('subadminlist')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Sub Admins')}}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    
                    
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Miscellaneous') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('referral/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-users"></i>
							</span>
							<span class="menu-text">{{ __('Manage Referral') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ request()->is('referral/*') ? 'active' : ''}}">
    						<div class="menu-item  {{ request()->is('referral/*') ? 'active' : ''}}">
        						<a href="{{route('referralList')}}" class="menu-link">
        							<span class="menu-text">Manage Referral Programs</span>
        						</a>
    					    </div>
					    </div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('wallet/*')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-wallet"></i>
							</span>
							<span class="menu-text">{{ __('Wallet') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                        <div class="menu-submenu {{ request()->is('wallet/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('wallet/*') ? 'active' : ''}}">
    							<a href="{{route('walletList')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Wallet') }}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('deliverycharge/*')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-shipping-fast"></i>
							</span>
							<span class="menu-text">{{ __('Manage Delivery Charges') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                        <div class="menu-submenu {{ request()->is('deliverycharge/*') ? 'active' : ''}}">
    						<div class="menu-item  {{ request()->is('deliverycharge/*') ? 'active' : ''}}">
        						<a href="{{route('deliveryChargelist')}}" class="menu-link">
        							<span class="menu-text">Set and Manage Delivery Charges</span>
        						</a>
        					</div>  
						</div>
                    </div>
                    
                     <div class="menu-item has-sub {{ (request()->is('agefilter/*') || request()->is('genderfilter/*') || request()->is('occasionfilter/*')  ||request()->is('relationshipfilter/*') || request()->is('flavourfilter/*') || request()->is('colorpalettefilter/*') || request()->is('packagingfilter/*') || request()->is('plantfilter/*'))  ? 'active' : ''}}">
			
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-filter"></i>
							</span>
							<span class="menu-text">{{ __('Manage Filters') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                          <div class="menu-submenu {{ (request()->is('agefilter/*') || request()->is('genderfilter/*') || request()->is('occasionfilter/*')  ||request()->is('relationshipfilter/*') || request()->is('flavourfilter/*') || request()->is('colorpalettefilter/*') || request()->is('packagingfilter/*') || request()->is('plantfilter/*'))  ? 'active' : ''}}">
   
    						<div class="menu-item {{ request()->is('agefilter/*') ? 'active' : ''}}">
								<a href="{{route('agefilter')}}" class="menu-link">
									<span class="menu-text">Age Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('genderfilter/*') ? 'active' : ''}}">
								<a href="{{route('genderfilter')}}" class="menu-link">
									<span class="menu-text">Gender Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('occasionfilter/*') ? 'active' : ''}}">
								<a href="{{route('occasionfilter')}}" class="menu-link">
									<span class="menu-text">Occasion Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('relationshipfilter/*') ? 'active' : ''}}">
								<a href="{{route('relationshipfilter')}}" class="menu-link">
									<span class="menu-text">Relationship Filter</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('flavourfilter/*') ? 'active' : ''}}">
								<a href="{{route('flavourfilter')}}" class="menu-link">
									<span class="menu-text">Flavour Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('colorpalettefilter/*') ? 'active' : ''}}">
								<a href="{{route('colorpalettefilter')}}" class="menu-link">
									<span class="menu-text">Color Palette Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('packagingfilter/*') ? 'active' : ''}}">
								<a href="{{route('packagingfilter')}}" class="menu-link">
									<span class="menu-text">Packaging Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('plantfilter/*') ? 'active' : ''}}">
								<a href="{{route('plantfilter')}}" class="menu-link">
									<span class="menu-text">Plant Filter</span>
								</a>
							</div>
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('celabrationtype/*')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-glass-cheers"></i>
							</span>
							<span class="menu-text">{{ __('Celebration Days') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                        <div class="menu-submenu {{ request()->is('celabrationtype/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('celabrationtype/*') ? 'active' : ''}}">
								<a href="{{route('celabrationtypelist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Celebration Days') }}</span>
								</a>
							</div>  
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('timeslot/*')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<!--<i class="fas fa-glass-cheers"></i>-->
								<i class="fas fa-hourglass-start"></i>
							</span>
							<span class="menu-text">{{ __('Time Slots') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                        <div class="menu-submenu {{ request()->is('timeslot/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('timeslot/*') ? 'active' : ''}}">
								<a href="{{route('timeslotList')}}" class="menu-link">
									<span class="menu-text">Manage Delivery Time Slots</span>
								</a>
							</div>
						</div>
                    </div>
                    
                    
                    
                    
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Discount Management') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('coupon/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-percent"></i>
							</span>
							<span class="menu-text">{{ __('Coupons') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ request()->is('coupon/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('coupon/*') ? 'active' : ''}}">
								<a href="{{route('couponlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Coupons') }}</span>
								</a>
							</div>
					    </div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('reward/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-gift"></i>
							</span>
							<span class="menu-text">{{ __('Gift Vouchers') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
  
                        <div class="menu-submenu {{ request()->is('reward/*') ? 'active' : ''}}">
                            <div class="menu-item {{ request()->is('reward/*') ? 'active' : ''}}">
    							<a href="{{route('RewardList')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Gift Vouchers') }}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    
                    
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Notification') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('list/notification/list/user') || request()->is('list/notification/list/store')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bell"></i>
							</span>
							<span class="menu-text">{{ __('List of Notifications') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ (request()->is('list/notification/list/user') || request()->is('list/notification/list/store')) ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('list/notification/list/user') ? 'active' : ''}}">
								<a href="{{route('usernotlist')}}" class="menu-link">
									<span class="menu-text">{{ __('To Customers') }}</span>
								</a>
							</div>
							
							<div class="menu-item {{ request()->is('list/notification/list/store') ? 'active' : ''}}">
								<a href="{{route('storenotlist')}}" class="menu-link">
									<span class="menu-text">{{ __('To Vendors')}}</span>
								</a>
							</div>
					    </div>
					    
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('notification/to-users') || request()->is('notification/to-store')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bell"></i>
							</span>
							
							<span class="menu-text">{{ __('Send Notifications') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ (request()->is('notification/to-users') || request()->is('notification/to-store')) ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('notification/to-users') ? 'active' : ''}}">
								<a href="{{route('adminNotificationuser')}}" class="menu-link">
									<span class="menu-text">{{ __('Sent to Customers') }}</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('notification/to-store') ? 'active' : ''}}">
								<a href="{{route('adminNotification')}}" class="menu-link">
									<span class="menu-text">{{ __('Sent to Vendors')}}</span>
								</a>
							</div>
					    </div>
					    
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('user_callback_requests')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-phone"></i>
							</span>
							<span class="menu-text">{{ __('Contact Us') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ (request()->is('user_callback_requests')) ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('user_callback_requests') ? 'active' : ''}}">
						        <a href="{{route('user_callback_requests')}}" class="menu-link">
							       <span class="menu-text">{{ __('Manage Corporate Enquiries') }}</span>
						        </a>
					        </div>
					    </div>
					    
                    </div>
                    

                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Privacy Policy and Terms & Conditions') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('about_us') || request()->is('terms')) ? 'active' : ''}}">
					
					 <!--   <a href="#" class="menu-link">-->
						<!--	<span class="menu-icon">-->
						<!--		<i class="fa fa-users"></i>-->
						<!--	</span>-->
						<!--	<span class="menu-text">{{ __('Coupons') }}</span>-->
						<!--	<span class="menu-caret"><b class="caret"></b></span>-->
						<!--</a>-->

                        <!--<div class="menu-submenu {{ request()->is('about_us') || request()->is('terms') ? 'active' : ''}}">-->
    						<div class="menu-item {{ request()->is('about_us') ? 'active' : ''}}">
								<a href="{{route('about_us')}}" class="menu-link">
								    <span class="menu-icon"><i class="fa fa-shield-alt"></i></span>
									<span class="menu-text">{{ __('Manage Privacy Policy') }}</span>
								</a>
							</div>
							
							<div class="menu-item {{ request()->is('terms') ? 'active' : ''}}">
								<a href="{{route('terms')}}" class="menu-link">
								    <span class="menu-icon"><i class="fa fa-shield-virus"></i></span>
									<span class="menu-text">{{ __('Manage Terms & Conditions') }}</span>
								</a>
							</div>
					    <!--</div>-->
                    </div>


						</div>

					  </div>

					

					<!--Subscriptoin Order Report-->

				

				</div>

				<!-- END menu -->

			</div>

			<!-- END scrollbar -->

			

			<!-- BEGIN mobile-sidebar-backdrop -->

			<button class="app-sidebar-mobile-backdrop" data-dismiss="sidebar-mobile"></button>

			<!-- END mobile-sidebar-backdrop -->

		</div>

		<!-- END #sidebar -->

	

	@else

	

		<div id="sidebar" class="app-sidebar">

			<!-- BEGIN scrollbar -->

			<div class="app-sidebar-content" data-height="100%" style="overflow-y: auto;height: 100%;">

				<!-- BEGIN menu -->

				<div class="menu">

					<div class="menu-header">{{ __('keywords.Navigation') }}</div>

					<div class="menu-item {{ request()->is('home') ? 'active' : ''}}">

						<a href="{{route('adminHome')}}" class="menu-link">

							<span class="menu-icon"><i class="fa fa-laptop"></i></span>

							<span class="menu-text">{{ __('keywords.Dashboard') }}</span>

						</a>

					</div>

				    <div class="menu-divider"></div>

                    @if($admin->settings ==1)
					<div class="menu-header">{{ __('keywords.Settings') }}</div>
					<div class="menu-item has-sub {{ (request()->is('global_settings') || request()->is('event/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cog"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Web and App Settings') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('global_settings') || request()->is('event/*') ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('global_settings') ? 'active' : ''}}">
        						<a href="{{route('app_details')}}" class="menu-link">
        							<span class="menu-text">{{ __('Change Logo') }}</span>
        						</a>
        					</div>
        					
							<div class="menu-item {{ request()->is('event/*') ? 'active' : ''}}">
								<a href="{{route('eventlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Banner / Special Day ') }}</span>
								</a>
							</div>

						</div>
                    </div>
					@endif
                    
                    <div class="menu-divider"></div>
                    @if($admin->category ==1 || $admin->product ==1)
                    
					<div class="menu-header">{{ __('Category and Product Management') }}</div>
					
					@if($admin->category ==1)
					<div class="menu-item has-sub {{ (request()->is('product/*') || request()->is('varient/*') || request()->is('bulk_upload/*') || request()->is('category/*') || request()->is('sub-category/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-list-ul"></i>
							</span>
							<span class="menu-text">{{ __('Category Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('category/*') || request()->is('sub-category/*') ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('category/*') ? 'active' : ''}}">
								<a href="{{route('catlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Categories')}}</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('sub-category/*') ? 'active' : ''}}">
								<a href="{{route('subcatlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Subcategories')}}</span>
								</a>
							</div>

						</div>
                    </div>
                    @endif
                    
                    @if($admin->product ==1)
                    <div class="menu-item has-sub {{ (request()->is('product/*') || request()->is('varient/*') || request()->is('bulk/upload')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cubes"></i>
							</span>
							<span class="menu-text">{{ __('Product Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ (request()->is('product/*') || request()->is('varient/*') || request()->is('bulk/upload')) ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('product/*') ? 'active' : ''}} {{ request()->is('varient/*') ? 'active' : ''}}">
								<a href="{{route('productlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Products')}}</span>
								</a>
							</div>
							
							<!--<div class="menu-item {{ request()->is('store_products/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('st_plist')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Store Products')}}({{ __('keywords.request')}})</span>-->
							<!--	</a>-->
							<!--</div>-->
        					
							<div class="menu-item {{ request()->is('bulk/upload') ? 'active' : ''}}">
								<a href="{{route('bulkup')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Bulk Upload') }}</span>
								</a>
							</div>

						</div>
                    </div>
					@endif
					@endif
                    
                    @if($admin->store ==1)
                     <div class="menu-divider"></div>
					<div class="menu-header">{{ __('Vendor Management') }}</div>
            
                    <div class="menu-item has-sub {{ (request()->is('admin/vendor/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-industry"></i>
							</span>
							<span class="menu-text">{{ __('Vendor List') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('admin/vendor/*') ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('admin/vendor/*') ? 'active' : ''}}">

								<a href="{{route('storeclist')}}" class="menu-link">

									<span class="menu-text">List of Registered Vendors</span>

								</a>

							</div>

						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('vendor/waiting_for_approval/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-check-circle"></i>
							</span>
							<span class="menu-text">{{ __('Vendor Approval') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('vendor/waiting_for_approval/*') ? 'active' : ''}}">

							<div class="menu-item {{ request()->is('vendor/waiting_for_approval/*') ? 'active' : ''}}">
								<a href="{{route('storeapprove')}}" class="menu-link">
									<span class="menu-text">Vendor Approval</span>
								</a>
							</div>
					
						</div>
                    </div>
                    @endif
                    
                    @if($admin->orders ==1)
                    <div class="menu-divider"></div>
					<div class="menu-header">{{ __('Order Management') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('admin/all_orders_report_admin')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-shopping-cart"></i>
							</span>
							<span class="menu-text">{{ __('Customer Orders') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}">
							<div class="menu-item {{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}">
                                <a href="{{route('all_orders_report_admin','orders_status=All')}}" class="menu-link">
                                    <span class="menu-text">Manage Customer Orders</span>
                                </a>
                            </div>
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('single_orderlist') || request()->is('addsingleorder') || request()->is('singleorderedit/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-shopping-basket"></i>
							</span>
							<span class="menu-text">{{ __('Single Orders') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ (request()->is('single_orderlist') || request()->is('addsingleorder') || request()->is('singleorderedit/*')) ? 'active' : ''}}">
							<div class="menu-item {{ (request()->is('single_orderlist') || request()->is('addsingleorder') || request()->is('singleorderedit/*')) ? 'active' : ''}}">
                                <a href="{{route('single_orderlist')}}" class="menu-link">
                                    <span class="menu-text">Single Orders</span>
                                </a>
                            </div>
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('allstoreorders') || request()->is('addstoreorder') || request()->is('bborderedit/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-shipping-fast"></i>
							</span>
							<span class="menu-text">{{ __('B2B Orders') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

						<div class="menu-submenu {{ (request()->is('allstoreorders') || request()->is('addstoreorder') || request()->is('bborderedit/*')) ? 'active' : ''}}">
							<div class="menu-item {{ (request()->is('allstoreorders') || request()->is('addstoreorder') || request()->is('bborderedit/*')) ? 'active' : ''}}">
								<a href="{{route('allstoreorders')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage B2B Orders')}}</span>
								</a>
							</div>
						</div>
                    </div>
                    @endif
                    
                    @if($admin->users ==1 || $admin->team_management ==1)
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Customer Management') }}</div>
					@if($admin->users ==1)
					<div class="menu-item has-sub {{ (request()->is('admin/user/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-user"></i>
							</span>
							<span class="menu-text">{{ __('User Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
                        
                        <div class="menu-submenu {{ request()->is('admin/user/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('admin/user/*') ? 'active' : ''}}">
    							<a href="{{route('userlist')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Users')}}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    @endif
                    
                    @if($admin->team_management ==1)
                    <div class="menu-item has-sub {{ (request()->is('roles/*') || request()->is('roles')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-user"></i>
							</span>
							<span class="menu-text">{{ __('Role Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
                        
                        <div class="menu-submenu {{ (request()->is('roles/*') || request()->is('roles')) ? 'active' : ''}}">
    						<div class="menu-item {{ (request()->is('roles/*') || request()->is('roles')) ? 'active' : ''}}">
    							<a href="{{route('rolelist')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Roles')}}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('admin/subadmin/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-user"></i>
							</span>
							<span class="menu-text">{{ __('Sub Admin Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
                        
                        <div class="menu-submenu {{ request()->is('admin/subadmin/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('admin/subadmin/*') ? 'active' : ''}}">
    							<a href="{{route('subadminlist')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Sub Admins')}}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    @endif
                    @endif
                    
                    
                    
                    
                    <div class="menu-divider"></div>
                    
                    @if($admin->misc ==1)
					<div class="menu-header">{{ __('Miscellaneous') }}</div>
					
					@if($admin->misc ==1)
					<div class="menu-item has-sub {{ (request()->is('referral/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-users"></i>
							</span>
							<span class="menu-text">{{ __('Manage Referral') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ request()->is('referral/*') ? 'active' : ''}}">
    						<div class="menu-item  {{ request()->is('referral/*') ? 'active' : ''}}">
        						<a href="{{route('referralList')}}" class="menu-link">
        							<span class="menu-text">Manage Referral Programs</span>
        						</a>
    					    </div>
					    </div>
                    </div>
                    @endif
                    
                    @if($admin->misc ==1)
                    <div class="menu-item has-sub {{ (request()->is('wallet/*')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-wallet"></i>
							</span>
							<span class="menu-text">{{ __('Wallet') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                        <div class="menu-submenu {{ request()->is('wallet/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('wallet/*') ? 'active' : ''}}">
    							<a href="{{route('walletList')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Wallet') }}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    @endif
                    
                    @if($admin->misc ==1)
                    <div class="menu-item has-sub {{ (request()->is('deliverycharge/*')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-shipping-fast"></i>
							</span>
							<span class="menu-text">{{ __('Manage Delivery Charges') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                        <div class="menu-submenu {{ request()->is('deliverycharge/*') ? 'active' : ''}}">
    						<div class="menu-item  {{ request()->is('deliverycharge/*') ? 'active' : ''}}">
        						<a href="{{route('deliveryChargelist')}}" class="menu-link">
        							<span class="menu-text">Set and Manage Delivery Charges</span>
        						</a>
        					</div>  
						</div>
                    </div>
                    @endif
                    
                    @if($admin->misc ==1)
                      <div class="menu-item has-sub {{ (request()->is('agefilter/*') || request()->is('genderfilter/*') || request()->is('occasionfilter/*')  ||request()->is('relationshipfilter/*') || request()->is('flavourfilter/*') || request()->is('colorpalettefilter/*') || request()->is('packagingfilter/*') || request()->is('plantfilter/*'))  ? 'active' : ''}}">

					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-filter"></i>
							</span>
							<span class="menu-text">{{ __('Manage Filters') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                            <div class="menu-submenu {{ (request()->is('agefilter/*') || request()->is('genderfilter/*') || request()->is('occasionfilter/*')  ||request()->is('relationshipfilter/*') || request()->is('flavourfilter/*') || request()->is('colorpalettefilter/*') || request()->is('packagingfilter/*') || request()->is('plantfilter/*'))  ? 'active' : ''}}">
    
    						<div class="menu-item {{ request()->is('agefilter/*') ? 'active' : ''}}">
								<a href="{{route('agefilter')}}" class="menu-link">
									<span class="menu-text">Age Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('genderfilter/*') ? 'active' : ''}}">
								<a href="{{route('genderfilter')}}" class="menu-link">
									<span class="menu-text">Gender Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('occasionfilter/*') ? 'active' : ''}}">
								<a href="{{route('occasionfilter')}}" class="menu-link">
									<span class="menu-text">Occasion Filter</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('relationshipfilter/*') ? 'active' : ''}}">
								<a href="{{route('relationshipfilter')}}" class="menu-link">
									<span class="menu-text">Relationship Filter</span>
								</a>
							</div>
								<div class="menu-item {{ request()->is('flavourfilter/*') ? 'active' : ''}}">
								<a href="{{route('flavourfilter')}}" class="menu-link">
									<span class="menu-text">Flavour Filter</span>
								</a>
							</div>
						</div>
                    </div>
                    @endif
                    
                    @if($admin->misc ==1)
                    <div class="menu-item has-sub {{ (request()->is('celabrationtype/*')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-glass-cheers"></i>
							</span>
							<span class="menu-text">{{ __('Celebration Days') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                        <div class="menu-submenu {{ request()->is('celabrationtype/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('celabrationtype/*') ? 'active' : ''}}">
								<a href="{{route('celabrationtypelist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Celebration Days') }}</span>
								</a>
							</div>  
						</div>
                    </div>
                    @endif
                    
                    @if($admin->misc ==1)
                    <div class="menu-item has-sub {{ (request()->is('timeslot/*')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<!--<i class="fas fa-glass-cheers"></i>-->
								<i class="fas fa-hourglass-start"></i>
							</span>
							<span class="menu-text">{{ __('Time Slots') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
    
                        <div class="menu-submenu {{ request()->is('timeslot/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('timeslot/*') ? 'active' : ''}}">
								<a href="{{route('timeslotList')}}" class="menu-link">
									<span class="menu-text">Manage Delivery Time Slots</span>
								</a>
							</div>
						</div>
                    </div>
                    @endif
                    @endif
                    
                    @if($admin->rewards ==1)
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Discount Management') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('coupon/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-percent"></i>
							</span>
							<span class="menu-text">{{ __('Coupons') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ request()->is('coupon/*') ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('coupon/*') ? 'active' : ''}}">
								<a href="{{route('couponlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Manage Coupons') }}</span>
								</a>
							</div>
					    </div>
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('reward/*')) ? 'active' : ''}}">
					
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-gift"></i>
							</span>
							<span class="menu-text">{{ __('Gift Vouchers') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
  
                        <div class="menu-submenu {{ request()->is('reward/*') ? 'active' : ''}}">
                            <div class="menu-item {{ request()->is('reward/*') ? 'active' : ''}}">
    							<a href="{{route('RewardList')}}" class="menu-link">
    								<span class="menu-text">{{ __('Manage Gift Vouchers') }}</span>
    							</a>
    						</div>
						</div>
                    </div>
                    @endif
                    
                    @if($admin->notification ==1)
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Notification') }}</div>
					
				<div class="menu-item has-sub {{ (request()->is('list/notification/list/user') || request()->is('list/notification/list/store')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bell"></i>
							</span>
							<span class="menu-text">{{ __('List of Notifications') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ (request()->is('list/notification/list/user') || request()->is('list/notification/list/store')) ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('list/notification/list/user') ? 'active' : ''}}">
								<a href="{{route('usernotlist')}}" class="menu-link">
									<span class="menu-text">{{ __('To Customers') }}</span>
								</a>
							</div>
							
							<div class="menu-item {{ request()->is('list/notification/list/store') ? 'active' : ''}}">
								<a href="{{route('storenotlist')}}" class="menu-link">
									<span class="menu-text">{{ __('To Vendors')}}</span>
								</a>
							</div>
					    </div>
					    
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('notification/to-users') || request()->is('notification/to-store')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bell"></i>
							</span>
							
							<span class="menu-text">{{ __('Send Notifications') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ (request()->is('notification/to-users') || request()->is('notification/to-store')) ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('notification/to-users') ? 'active' : ''}}">
								<a href="{{route('adminNotificationuser')}}" class="menu-link">
									<span class="menu-text">{{ __('Sent to Customers') }}</span>
								</a>
							</div>

							<div class="menu-item {{ request()->is('notification/to-store') ? 'active' : ''}}">
								<a href="{{route('adminNotification')}}" class="menu-link">
									<span class="menu-text">{{ __('Sent to Vendors')}}</span>
								</a>
							</div>
					    </div>
					    
                    </div>
                    
                    <div class="menu-item has-sub {{ (request()->is('user_callback_requests')) ? 'active' : ''}}">
					    <a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-phone"></i>
							</span>
							<span class="menu-text">{{ __('Contact Us') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>

                        <div class="menu-submenu {{ (request()->is('user_callback_requests')) ? 'active' : ''}}">
    						<div class="menu-item {{ request()->is('user_callback_requests') ? 'active' : ''}}">
						        <a href="{{route('user_callback_requests')}}" class="menu-link">
							       <span class="menu-text">{{ __('Manage Corporate Enquiries') }}</span>
						        </a>
					        </div>
					    </div>
					    
                    </div>
                    @endif                    

                    @if($admin->pages ==1)	
                    <div class="menu-divider"></div>

					<div class="menu-header">{{ __('Privacy Policy and Terms & Conditions') }}</div>
					
					<div class="menu-item has-sub {{ (request()->is('about_us') || request()->is('terms')) ? 'active' : ''}}">
					
					 <!--   <a href="#" class="menu-link">-->
						<!--	<span class="menu-icon">-->
						<!--		<i class="fa fa-users"></i>-->
						<!--	</span>-->
						<!--	<span class="menu-text">{{ __('Coupons') }}</span>-->
						<!--	<span class="menu-caret"><b class="caret"></b></span>-->
						<!--</a>-->

                        <!--<div class="menu-submenu {{ request()->is('about_us') || request()->is('terms') ? 'active' : ''}}">-->
    						<div class="menu-item {{ request()->is('about_us') ? 'active' : ''}}">
								<a href="{{route('about_us')}}" class="menu-link">
								    <span class="menu-icon"><i class="fa fa-shield-alt"></i></span>
									<span class="menu-text">{{ __('Manage Privacy Policy') }}</span>
								</a>
							</div>
							
							<div class="menu-item {{ request()->is('terms') ? 'active' : ''}}">
								<a href="{{route('terms')}}" class="menu-link">
								    <span class="menu-icon"><i class="fa fa-shield-virus"></i></span>
									<span class="menu-text">{{ __('Manage Terms & Conditions') }}</span>
								</a>
							</div>
					    <!--</div>-->
                    </div>
                    @endif  

						</div>

					  </div>

					

					<!--Subscriptoin Order Report-->

				

				</div>

		<!-- END #sidebar -->

		



	

		@endif

