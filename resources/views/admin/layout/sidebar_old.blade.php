	<!-- BEGIN #sidebar -->
	@if($admin->role_id==0)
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
					<div class="menu-header">{{ __('keywords.Settings') }}</div>
					<div class="menu-item {{ request()->is('global_settings') ? 'active' : ''}}">
						<a href="{{route('app_details')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-cog"></i></span>
							<span class="menu-text">{{ __('keywords.Web and App Settings') }}</span>
						</a>
					</div>
					
					<!--<div class="menu-item  {{ request()->is('tax/*') ? 'active' : ''}}">
						<a href="{{route('taxlist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-hashtag"></i></span>
							<span class="menu-text">{{ __('keywords.Tax Management') }}</span>
						</a>
					</div>-->


                    <!--<div class="menu-item  {{ request()->is('producttype/*') ? 'active' : ''}}">
						<a href="{{route('producttype')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-cubes"></i></span>
							<span class="menu-text">Product Type</span>
						</a>
					</div>-->
                    
                    <div class="menu-item  {{ request()->is('referral/*') ? 'active' : ''}}">
						<a href="{{route('referralList')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-users"></i></span>
							<span class="menu-text">Manage Referral</span>
						</a>
					</div>
					
					<div class="menu-item  {{ request()->is('deliverycharge/*') ? 'active' : ''}}">
						<a href="{{route('deliveryChargelist')}}" class="menu-link">
							<span class="menu-icon"><i class="fas fa-shipping-fast"></i></span>
							<span class="menu-text">Manage Delivery Charge</span>
						</a>
					</div> 
                    

                     

					<!--<div class="menu-item {{ request()->is('id/*') ? 'active' : ''}}">-->
					<!--	<a href="{{route('idlist')}}" class="menu-link">-->
					<!--		<span class="menu-icon"><i class="fa fa-credit-card"></i></span>-->
					<!--		<span class="menu-text">{{ __('keywords.ID Management') }}</span>-->
					<!--	</a>-->
					<!--</div>-->
					<!--<div class="menu-item {{ request()->is('membership/*') ? 'active' : ''}}">-->
					<!--	<a href="{{route('memlist')}}" class="menu-link">-->
					<!--		<span class="menu-icon"><i class="fa fa-tag"></i></span>-->
					<!--		<span class="menu-text">{{ __('keywords.Membership Plans') }}</span>-->
					<!--	</a>-->
					<!--</div>-->
					
					
					<div class="menu-item has-sub 
					{{ request()->is('agefilter/*') ? 'active' : ''}}
        			{{ request()->is('genderfilter/*') ? 'active' : ''}}
        			{{ request()->is('occasionfilter/*') ? 'active' : ''}}
        			{{ request()->is('relationshipfilter/*') ? 'active' : ''}}
        			">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-filter"></i>
							</span>
							<span class="menu-text">{{ __('Filter Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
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
							
							

						</div>
					  </div>
					
					
					<div class="menu-item has-sub {{ request()->is('country_codes/*') ? 'active' : ''}}
        				                              {{ request()->is('prefix_codes/*') ? 'active' : ''}}
        				                              {{ request()->is('timeslot/*') ? 'active' : ''}}
        				                              {{ request()->is('banner/*') ? 'active' : ''}}
        				                              {{ request()->is('coupon/*') ? 'active' : ''}}
        				                              {{ request()->is('reward/*') ? 'active' : ''}}
        				                              {{ request()->is('wallet/*') ? 'active' : ''}}
        				                              {{ request()->is('event/*') ? 'active' : ''}}
        				                              {{ request()->is('reviewandrating/*') ? 'active' : ''}}
        				                              {{ request()->is('celabrationtype/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cubes"></i>
							</span>
							<span class="menu-text">{{ __('APP Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							
							<!--<div class="menu-item {{ request()->is('country_codes/*') ? 'active' : ''}}">
								<a href="{{route('countrylist')}}" class="menu-link">
									<span class="menu-text">Country Code</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('prefix_codes/*') ? 'active' : ''}}">
								<a href="{{route('prefixlist')}}" class="menu-link">
									<span class="menu-text">Prefix Code</span>
								</a>
							</div>-->
							<div class="menu-item {{ request()->is('timeslot/*') ? 'active' : ''}}">
								<a href="{{route('timeslotList')}}" class="menu-link">
									<span class="menu-text">Timeslots</span>
								</a>
							</div>
							
								<div class="menu-item {{ request()->is('event/*') ? 'active' : ''}}">
								<a href="{{route('eventlist')}}" class="menu-link">
									<span class="menu-text">{{ __('Banner / Special Day') }} {{ __('Management') }}</span>
								</a>
							</div>
							
							<!--
							<div class="menu-item {{ request()->is('banner/*') ? 'active' : ''}}">
								<a href="{{route('bannerlist')}}" class="menu-link">
									<span class="menu-text">Banner</span>
								</a>
							</div>-->
							
							<div class="menu-item {{ request()->is('coupon/*') ? 'active' : ''}}">
								<a href="{{route('couponlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Coupon') }} {{ __('Management') }}</span>
								</a>
							</div>
							
							<div class="menu-item {{ request()->is('reward/*') ? 'active' : ''}}">
								<a href="{{route('RewardList')}}" class="menu-link">
									<span class="menu-text">{{ __('Gift Voucher') }} {{ __('Management') }}</span>
								</a>
							</div>
						
							<div class="menu-item {{ request()->is('wallet/*') ? 'active' : ''}}">
								<a href="{{route('walletList')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Wallet') }} {{ __('Management') }}</span>
								</a>
							</div>


						

							<!--<div class="menu-item {{ request()->is('reviewandrating/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('reviewandratinglist')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('Review & Rating') }} {{ __('Management') }}</span>-->
							<!--	</a>-->
							<!--</div>-->
							
							<div class="menu-item {{ request()->is('celabrationtype/*') ? 'active' : ''}}">
								<a href="{{route('celabrationtypelist')}}" class="menu-link">
									<span class="menu-text">{{ __('Celebration Days') }} {{ __('Management') }}</span>
								</a>
							</div>

						</div>
					  </div>
					
					
				<!--	<div class="menu-item {{ request()->is('country_codes/*') ? 'active' : ''}}">
						<a href="{{route('countrylist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-flag"></i></span>
							<span class="menu-text">Country Code</span>
						</a>
					</div>
					
					<div class="menu-item {{ request()->is('prefix_codes/*') ? 'active' : ''}}">
						<a href="{{route('prefixlist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-user"></i></span>
							<span class="menu-text">Prefix Code</span>
						</a>
					</div>
					<div class="menu-item {{ request()->is('timeslot/*') ? 'active' : ''}}">
						<a href="{{route('timeslotList')}}" class="menu-link">
							<span class="menu-icon"><i class="fas fa-clock"></i></span>
							<span class="menu-text">Timeslots</span>
						</a>
					</div>-->

					<!--<div class="menu-item {{ request()->is('special-days/*') ? 'active' : ''}}">-->
					<!--	<a href="{{route('SpecialDaysList')}}" class="menu-link">-->
					<!--		<span class="menu-icon"><i class="fas fa-calendar-alt"></i></span>-->
					<!--		<span class="menu-text">Special Days</span>-->
					<!--	</a>-->
					<!--</div>-->

					<!--<div class="menu-item {{ request()->is('banner/*') ? 'active' : ''}}">
						<a href="{{route('bannerlist')}}" class="menu-link">
							<span class="menu-icon"><i class="far fa-image"></i></span>
							<span class="menu-text">Banner</span>
						</a>
					</div>

					<div class="menu-item  ">
						<a href="{{route('couponlist')}}" class="menu-link " >
							<span class="menu-icon"><i class="fa fa-smile"></i></span>
							<span class="menu-text">{{ __('keywords.Coupon') }} {{ __('Management') }}</span>
						</a>
					</div>

					<div class="menu-item  ">
						<a href="{{route('RewardList')}}" class="menu-link " >
							<span class="menu-icon"><i class="fa fa-smile"></i></span>
							<span class="menu-text">{{ __('keywords.Reward') }} {{ __('Management') }}</span>
						</a>
					</div>
					
					<div class="menu-item">
						<a href="{{route('walletList')}}" class="menu-link">
							<span class="menu-icon"><i class="far fa-image"></i></span>
							<span class="menu-text">{{ __('keywords.Wallet') }} {{ __('Management') }}</span>
						</a>
					</div>
					
					<div class="menu-item">
						<a href="{{route('eventlist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-cubes"></i></span>
							<span class="menu-text">{{ __('Special Day') }} {{ __('Management') }}</span>
						</a>
					</div>
					
					
					<div class="menu-item">
						<a href="{{route('reviewandratinglist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-star"></i></span>
							<span class="menu-text">{{ __('Review & Rating') }} {{ __('Management') }}</span>
						</a>
					</div>-->
					
				<!--<div class="menu-header">{{ __('keywords.Team Management') }}</div>	-->
				<!--<div class="menu-item has-sub {{ request()->is('roles') ? 'active' : ''}} {{ request()->is('subadmin/*') ? 'active' : ''}}">-->
				<!--		<a href="#" class="menu-link">-->
				<!--			<span class="menu-icon">-->
				<!--				<i class="fas fa-user-astronaut"></i>-->
				<!--			</span>-->
				<!--			<span class="menu-text">{{ __('keywords.Sub-Admin') }}</span>-->
				<!--			<span class="menu-caret"><b class="caret"></b></span>-->
				<!--		</a>-->
				<!--		<div class="menu-submenu">-->
				<!--			<div class="menu-item  {{ request()->is('roles') ? 'active' : ''}}">-->
				<!--				<a href="{{route('rolelist')}}" class="menu-link">-->
				<!--					<span class="menu-text">{{ __('keywords.Roles') }}</span>-->
				<!--				</a>-->
				<!--			</div>-->
				<!--			<div class="menu-item {{ request()->is('subadmin/*') ? 'active' : ''}}">-->
				<!--				<a href="{{route('subadminlist')}}" class="menu-link">-->
				<!--					<span class="menu-text">{{ __('keywords.Sub-Admin') }}</span>-->
				<!--				</a>-->
				<!--			</div>-->
				<!--		</div>-->
				<!--	</div>	-->
        			<!--<div class="menu-header">{{ __('keywords.Customer Management') }}</div>-->
        			<!--	<div class="menu-item has-sub {{ request()->is('user/*') ? 'active' : ''}} -->
        			<!--	                              {{ request()->is('users/*') ? 'active' : ''}}-->
        			<!--	                              {{ request()->is('userss/*') ? 'active' : ''}} -->
        			<!--	                              {{ request()->is('users_wallet/*') ? 'active' : ''}}-->
        			<!--	                              {{ request()->is('user-sub/*') ? 'active' : ''}}">-->
        			<!--			<a href="#" class="menu-link">-->
        			<!--				<span class="menu-icon">-->
        			<!--					<i class="fa fa-users"></i>-->
        			<!--				</span>-->
        			<!--				<span class="menu-text">{{ __('keywords.Users Management') }}</span>-->
        			<!--				<span class="menu-caret"><b class="caret"></b></span>-->
        			<!--			</a>-->
        			<!--			<div class="menu-submenu">-->
        			<!--				<div class="menu-item {{ request()->is('user/*') ? 'active' : ''}}">-->
        			<!--					<a href="{{route('userlist')}}" class="menu-link">-->
        			<!--						<span class="menu-text">{{ __('keywords.Users Data')}}</span>-->
        			<!--					</a>-->
        			<!--				</div>-->
        							<!--<div class="menu-item {{ request()->is('users/*') ? 'active' : ''}}">-->
        							<!--	<a href="{{route('user_wallet')}}" class="menu-link">-->
        							<!--		<span class="menu-text">{{ __('keywords.Wallet Recharge History') }}</span>-->
        							<!--	</a>-->
        							<!--</div>-->
        							
        							
        							<!--<div class="menu-item {{ request()->is('userss/*') ? 'active' : ''}}">-->
        							<!--	<a href="{{route('user_wallet_transactions')}}" class="menu-link">-->
        							<!--		<span class="menu-text">Payment Transactions History</span>-->
        							<!--	</a>-->
        							<!--</div>-->
        							
        							<!--<div class="menu-item {{ request()->is('users_wallet/*') ? 'active' : ''}}">-->
        							<!--	<a href="{{route('wallet_ledger_report')}}" class="menu-link">-->
        							<!--		<span class="menu-text">Wallet Ledger Report</span>-->
        							<!--	</a>-->
        							<!--</div>-->
        							
        							
        							<!--<div class="menu-item {{ request()->is('user-sub/*') ? 'active' : ''}}">-->
        							<!--	<a href="{{route('user_analytics_list')}}" class="menu-link">-->
        							<!--		<span class="menu-text">User Subscriber Analytics</span>-->
        							<!--	</a>-->
        							<!--</div>-->
        							
        							<!--<div class="menu-item {{ request()->is('usersss/*') ? 'active' : ''}}">-->
        							<!--	<a href="{{route('use_referral_code_report')}}" class="menu-link">-->
        							<!--		<span class="menu-text">Referral Code Report</span>-->
        							<!--	</a>-->
        							<!--</div>-->
        						
        			<!--			</div>-->
        			<!--		</div>-->
        					
        				<div class="menu-header">{{ __('keywords.Categories & Products') }}</div>	
        				
        				<div class="menu-item has-sub {{ request()->is('category/*') ? 'active' : ''}}
        				                              {{ request()->is('sub-category/*') ? 'active' : ''}}
        				                              {{ request()->is('brand-category/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cubes"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Category Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('category/*') ? 'active' : ''}}">
								<a href="{{route('catlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Parent Categories')}}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('sub-category/*') ? 'active' : ''}}">
								<a href="{{route('subcatlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Sub Categories')}}</span>
								</a>
							</div>
						<!--	<div class="menu-item {{ request()->is('brand-category/*') ? 'active' : ''}}">
								<a href="{{route('catlist_brand')}}" class="menu-link">
									<span class="menu-text">Brands</span>
								</a>
							</div>-->
						
						</div>
					  </div>
					  
		
						<div class="menu-item has-sub {{ request()->is('product/*') ? 'active' : ''}} {{ request()->is('varient/*') ? 'active' : ''}} {{ request()->is('bulk_upload/*') ? 'active' : ''}}{{ request()->is('store_products/*') ? 'active' : ''}}{{ request()->is('trending_search/product/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cubes"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Product Catalog') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item 
							{{ request()->is('product/*') ? 'active' : ''}} 
							{{ request()->is('varient/*') ? 'active' : ''}}
							{{ request()->is('varient/*') ? 'active' : ''}}
							{{ request()->is('bulkup/*') ? 'active' : ''}}
							{{ request()->is('bulkup_days/*') ? 'active' : ''}}">
								<a href="{{route('productlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Admin Products')}}</span>
								</a>
							</div>
						
							<!--<div class="menu-item {{ request()->is('personalized/*') ? 'active' : ''}} {{ request()->is('varient/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('personalized-productlist')}}" class="menu-link">-->
							<!--		<span class="menu-text">Personalized Product</span>-->
							<!--	</a>-->
							<!--</div>-->
							
							<!--<div class="menu-item {{ request()->is('store_products/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('st_plist')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Store Products')}}({{ __('keywords.request')}})</span>-->
							<!--	</a>-->
							<!--</div>-->
						    
						    <!--<div class="menu-item {{ request()->is('trending_search/product/*') ? 'active' : ''}}">
								<a href="{{route('trendsel_product')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Trending Search') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('trending_brand/product/*') ? 'active' : ''}}">
                            	<a href="{{route('trendsel_product_brand')}}" class="menu-link">
                            		<span class="menu-text">Trending Brand</span>
                            	</a>
                            </div>-->
                            
							<div class="menu-item {{ request()->is('bulkup/*') ? 'active' : ''}}">
								<a href="{{route('bulkup')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Bulk Upload') }}</span>
								</a>
							</div>
							
							<!--<div class="menu-item {{ request()->is('bulkup_days/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('bulkup_days')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('Bulk Searching') }}</span>-->
							<!--	</a>-->
							<!--</div>-->
                            <div class="menu-item {{ request()->is('flavours/*') ? 'active' : ''}}">
                            <a href="{{route('flavours')}}" class="menu-link">
                            <span class="menu-text">{{ __('Flavours') }} {{ __('Management') }}</span>
                            </a>
                            </div>
						
						</div>
					</div>
					
					<div class="menu-header">{{ __('keywords.Vendors') }}</div>
						<div class="menu-item has-sub {{ request()->is('admin/store/*') ? 'active' : ''}} {{ request()->is('stores/waiting_for_approval') ? 'active' : ''}} {{ request()->is('stores/*') ? 'active' : ''}}{{ request()->is('storess/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-building"></i>
							</span>
							<span class="menu-text">Vendors Management</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('admin/vendor/*') ? 'active' : ''}}">
								<a href="{{route('storeclist')}}" class="menu-link">
									<span class="menu-text">Vendors List</span>
								</a>
							</div>
							<!--<div class="menu-item {{ request()->is('storess/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('finance')}}" class="menu-link">-->
							<!--		<span class="menu-text">Vendors Earning/Payments</span>-->
							<!--	</a>-->
							<!--</div>-->
							<div class="menu-item {{ request()->is('vendor/waiting_for_approval/*') ? 'active' : ''}}">
								<a href="{{route('storeapprove')}}" class="menu-link">
									<span class="menu-text">Vendors Approval</span>
								</a>
							</div>
						
						</div>
					</div>
					
					<!--<div class="menu-item has-sub {{ request()->is('payout_req') ? 'active' : ''}} {{ request()->is('prv') ? 'active' : ''}}">-->
					<!--	<a href="#" class="menu-link">-->
					<!--		<span class="menu-icon">-->
					<!--			<i class="fa fa-check"></i>-->
					<!--		</span>-->
					<!--		<span class="menu-text">{{ __('keywords.Payout') }}</span>-->
					<!--		<span class="menu-caret"><b class="caret"></b></span>-->
					<!--	</a>-->
					<!--	<div class="menu-submenu">-->
					<!--		<div class="menu-item {{ request()->is('payout_req') ? 'active' : ''}}">-->
					<!--			<a href="{{route('pay_req')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Payout Requests') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('prv') ? 'active' : ''}}">-->
					<!--			<a href="{{route('prv')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Payout Validation') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
						
						
					<!--	</div>-->
					<!--</div>-->
					
					<!--<div class="menu-header">{{ __('keywords.Orders') }}</div>-->
					<!--<div class="menu-item has-sub {{ request()->is('stores/cancelled/orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/all_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/pending_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/cancelled_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/ongoing_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/out_for_delivery_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/payment_failed_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/completed_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('orders/today/all') ? 'active' : ''}}-->
					<!--{{ request()->is('store/missed/orders') ? 'active' : ''}}">-->
					<!--	<a href="#" class="menu-link">-->
					<!--		<span class="menu-icon">-->
					<!--			<i class="fa fa-calendar"></i>-->
					<!--		</span>-->
					<!--		<span class="menu-text"> Normal Orders </span>-->
					<!--		<span class="menu-caret"><b class="caret"></b></span>-->
					<!--	</a>-->
					<!--	<div class="menu-submenu">-->
					<!--		<div class="menu-item {{ request()->is('stores/cancelled/orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('store_cancelled')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Rejected By Store') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--	<div class="menu-item {{ request()->is('admin/all_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_all_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.All orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--			<div class="menu-item {{ request()->is('admin/pending_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_pen_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Pending orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--			<div class="menu-item {{ request()->is('admin/cancelled_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_can_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Cancelled orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('admin/ongoing_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_on_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Ongoing orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--			<div class="menu-item {{ request()->is('admin/out_for_delivery_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_out_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Out For Delivery orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('admin/payment_failed_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_failed_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Payment Failed orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('admin/completed_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_com_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Completed orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('store/missed/orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('missed_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Missed Orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
						
					<!--	</div>-->
					<!--</div>-->
					<!--
					
					<div class="menu-header">{{ __('keywords.Orders') }}</div>
					<div class="menu-item has-sub {{ request()->is('stores/sub_cancelled/orders') ? 'active' : ''}}
					{{ request()->is('admin/all_orders_sub') ? 'active' : ''}}
					{{ request()->is('admin/pending_orders_sub') ? 'active' : ''}}
					{{ request()->is('admin/cancelled_orders_sub') ? 'active' : ''}}
					{{ request()->is('admin/ongoing_orders_sub') ? 'active' : ''}}
					{{ request()->is('admin/out_for_delivery_orders_sub') ? 'active' : ''}}
					{{ request()->is('admin/payment_failed_orders_sub') ? 'active' : ''}}
					{{ request()->is('admin/completed_orders_sub') ? 'active' : ''}}
					{{ request()->is('orders/today/all_sub') ? 'active' : ''}}
					{{ request()->is('store/missed/orders_sub') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-calendar"></i>
							</span>
							<span class="menu-text"> Subscription Orders </span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('stores/sub_cancelled/orders') ? 'active' : ''}}">
								<a href="{{route('store_cancelled_sub')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Rejected By Store') }}</span>
								</a>
							</div>
						<div class="menu-item {{ request()->is('admin/all_orders_sub') ? 'active' : ''}}">
								<a href="{{route('admin_all_orders_sub')}}" class="menu-link">
									<span class="menu-text">All cart orders</span>
								</a>
							</div>
								<div class="menu-item {{ request()->is('admin/pending_orders_sub') ? 'active' : ''}}">
								<a href="{{route('admin_pen_orders_sub')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Pending orders') }}</span>
								</a>
							</div>
								<div class="menu-item {{ request()->is('admin/cancelled_orders_sub') ? 'active' : ''}}">
								<a href="{{route('admin_can_orders_sub')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Cancelled orders') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('admin/ongoing_orders_sub') ? 'active' : ''}}">
								<a href="{{route('admin_on_orders_sub')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Ongoing orders') }}</span>
								</a>
							</div>
								<div class="menu-item {{ request()->is('admin/out_for_delivery_orders_sub') ? 'active' : ''}}">
								<a href="{{route('admin_out_orders_sub')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Out For Delivery orders') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('admin/payment_failed_orders_sub') ? 'active' : ''}}">
								<a href="{{route('admin_failed_orders_sub')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Payment Failed orders') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('admin/completed_orders_sub') ? 'active' : ''}}">
								<a href="{{route('admin_com_orders_sub')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Completed orders') }}</span>
								</a>
							</div>
							<!--
							<div class="menu-item {{ request()->is('orders/today/all_sub') ? 'active' : ''}}">
								<a href="{{route('sales_today_sub')}}" class="menu-link">
									<span class="menu-text">Day Wise Orders</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('store/missed/orders_sub') ? 'active' : ''}}">
								<a href="{{route('missed_orders_sub')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Missed Orders') }}</span>
								</a>
							</div>
						
						</div>
					</div>-->
					
					
					
					<!--Subscriptoin Order Report-->
					
					<div class="menu-header">Orders</div>
					<div class="menu-item has-sub 
					{{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/pending_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/cancelled_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/ongoing_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/out_for_delivery_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/completed_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/missed_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/pause_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-calendar"></i>
							</span>
							<span class="menu-text">Orders</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
						    
						    <div class="menu-item {{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('all_orders_report_admin','orders_status=All')}}" class="menu-link">
                            <span class="menu-text">All Cart orders</span>
                            </a>
                            </div>
                            
                            <div class="menu-item {{ request()->is('admin/all_orders_report_admin')}}">
                            <a href="{{route('allstoreorders')}}" class="menu-link">
                            <span class="menu-text">B2B Orders</span>
                            </a>
                            </div>
                            
                            <div class="menu-item {{ request()->is('admin/single_orderlist')}}">
                            <a href="{{route('single_orderlist')}}" class="menu-link">
                            <span class="menu-text">Single Orders</span>
                            </a>
                            </div>
                            
                            <!--<div class="menu-item {{ request()->is('admin/pending_orders_report_admin') ? 'active' : ''}}">-->
                            <!--<a href="{{route('pending_orders_report_admin','orders_status=Pending')}}" class="menu-link">-->
                            <!--<span class="menu-text">Pending orders</span>-->
                            <!--</a>-->
                            <!--</div>-->
                            
                            
                            <!--<div class="menu-item {{ request()->is('admin/ongoing_orders_report_admin') ? 'active' : ''}}">-->
                            <!--<a href="{{route('ongoing_orders_report_admin','orders_status=Confirmed')}}" class="menu-link">-->
                            <!--<span class="menu-text">Confirmed Orders</span>-->
                            <!--</a>-->
                            <!--</div>-->
                            
                            <!--<div class="menu-item {{ request()->is('admin/out_for_delivery_orders_report_admin') ? 'active' : ''}}">-->
                            <!--<a href="{{route('out_for_delivery_orders_report_admin','orders_status=Out_For_Delivery')}}" class="menu-link">-->
                            <!--<span class="menu-text">{{ __('keywords.Out For Delivery orders') }}</span>-->
                            <!--</a>-->
                            <!--</div>-->
                            
                            <!--<div class="menu-item {{ request()->is('admin/completed_orders_report_admin') ? 'active' : ''}}">-->
                            <!--<a href="{{route('completed_orders_report_admin','orders_status=Completed')}}" class="menu-link">-->
                            <!--<span class="menu-text">{{ __('keywords.Completed orders') }}</span>-->
                            <!--</a>-->
                            <!--</div>-->
                            

                            <!--<div class="menu-item {{ request()->is('admin/cancelled_orders_report_admin') ? 'active' : ''}}">-->
                            <!--<a href="{{route('cancelled_orders_report_admin','orders_status=Cancelled')}}" class="menu-link">-->
                            <!--<span class="menu-text">{{ __('keywords.Cancelled orders') }}</span>-->
                            <!--</a>-->
                            <!--</div>-->
                            
                            <!--<div class="menu-item {{ request()->is('admin/missed_orders_report_admin') ? 'active' : ''}}">-->
                            <!--<a href="{{route('missed_orders_report_admin','orders_status=Missed')}}" class="menu-link">-->
                            <!--<span class="menu-text">Missed orders</span>-->
                            <!--</a>-->
                            <!--</div>-->
                            
                            <!-- <div class="menu-item {{ request()->is('admin/pause_orders_report_admin') ? 'active' : ''}}">-->
                            <!--<a href="{{route('pause_orders_report_admin','orders_status=Pause')}}" class="menu-link">-->
                            <!--<span class="menu-text">Pause orders</span>-->
                            <!--</a>-->
                            <!--</div>-->
                            
					</div>
					</div>
					
					

				
				
					<!--<div class="menu-header">{{ __('keywords.Delivery Settings') }}</div>	-->
						
					<!--<div class="menu-item has-sub {{ request()->is('d_boy/*') ? 'active' : ''}} {{ request()->is('dboy_incentive') ? 'active' : ''}} {{ request()->is('set_delivery_boy_incentive') ? 'active' : ''}}">-->
					<!--	<a href="#" class="menu-link">-->
					<!--		<span class="menu-icon">-->
					<!--			<i class="fa fa-users"></i>-->
					<!--		</span>-->
					<!--		<span class="menu-text">{{ __('keywords.Delivery Boy') }}</span>-->
					<!--		<span class="menu-caret"><b class="caret"></b></span>-->
					<!--	</a>-->
					<!--	<div class="menu-submenu">-->
					<!--		<div class="menu-item {{ request()->is('d_boy/*') ? 'active' : ''}}">-->
					<!--			<a href="{{route('d_boylist')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Delivery Boy') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('dboy_incentive') ? 'active' : ''}}">-->
					<!--			<a href="{{route('boy_incentive')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Delivery Boy') }} {{ __('keywords.Incentive') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('set_delivery_boy_incentive') ? 'active' : ''}}">-->
					<!--		    <a href="{{route('driverinc')}}" class="menu-link">-->
						
					<!--		<span class="menu-text">{{ __('keywords.Set Delivery boy Incentive') }}</span>-->
					<!--	</a>-->
								
					<!--		</div>-->
						
					<!--	</div>-->
					<!--</div>-->

					
						<!--<div class="menu-item has-sub {{ request()->is('city/*') ? 'active' : ''}}{{ request()->is('society/*') ? 'active' : ''}}{{ request()->is('area_bulk_upload/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-map"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Area Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('city/*') ? 'active' : ''}}">
								<a href="{{route('citylist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Cities')}}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('society/*') ? 'active' : ''}}">
								<a href="{{route('societylist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Area/Society') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('area_bulk_upload/*') ? 'active' : ''}}">
								<a href="{{route('bulkupcity')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Bulk Upload') }}</span>
								</a>
							</div>
						
						</div>
					</div>-->
		



						<!-- new add -->

						<div class="menu-header">{{ __('keywords.Customer Management') }}</div>
        				<div class="menu-item has-sub {{ request()->is('user/*') ? 'active' : ''}} {{ request()->is('users/*') ? 'active' : ''}}">
        						<a href="#" class="menu-link">
        							<span class="menu-icon">
        								<i class="fa fa-users"></i>
        							</span>
        							<span class="menu-text">{{ __('keywords.Users Management') }}</span>
        							<span class="menu-caret"><b class="caret"></b></span>
        						</a>
        						<div class="menu-submenu">
        							<div class="menu-item {{ request()->is('user/*') ? 'active' : ''}}">
        								<a href="{{route('userlist')}}" class="menu-link">
        									<span class="menu-text">{{ __('keywords.Users Data')}}</span>
        								</a>
        							</div>
        							
        							<!--<div class="menu-item {{ request()->is('users/*') ? 'active' : ''}}">
        								<a href="{{route('user_wallet')}}" class="menu-link">
        									<span class="menu-text">{{ __('keywords.Wallet Recharge History') }}</span>
        								</a>
        							</div>
        								<div class="menu-item {{ request()->is('userss/*') ? 'active' : ''}}">
        								<a href="{{route('user_wallet_transactions')}}" class="menu-link">
        									<span class="menu-text">Payment Transactions History</span>
        								</a>
        							</div>
        							
        							<div class="menu-item {{ request()->is('users_wallet/*') ? 'active' : ''}}">
        								<a href="{{route('wallet_ledger_report')}}" class="menu-link">
        									<span class="menu-text">Wallet Ledger Report</span>
        								</a>
        							</div>
        							
        							
        							<div class="menu-item {{ request()->is('user-sub/*') ? 'active' : ''}}">
        								<a href="{{route('user_analytics_list')}}" class="menu-link">
        									<span class="menu-text">User Subscriber Analytics</span>
        								</a>
        							</div>
        							
        							<div class="menu-item {{ request()->is('usersss/*') ? 'active' : ''}}">
        								<a href="{{route('use_referral_code_report')}}" class="menu-link">
        									<span class="menu-text">Referral Code Report</span>
        								</a>
        							</div>-->
        						
        						</div>
        					</div>

        					<!-- end user -->



					<div class="menu-header">{{ __('keywords.Notifications') }}</div>
					<div class="menu-item has-sub {{ request()->is('notification/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bell"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Send Notifications') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
						    	<div class="menu-item {{ request()->is('notification/to-users') ? 'active' : ''}}">
								<a href="{{route('adminNotificationuser')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Send Notification to Users') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('notification/to-store') ? 'active' : ''}}">
								<a href="{{route('adminNotification')}}" class="menu-link">
									<span class="menu-text"> Send Notification to Vendor</span>
								</a>
							</div>
							<!--<div class="menu-item {{ request()->is('notification/to-driver') ? 'active' : ''}}">-->
							<!--	<a href="{{route('adminNotificationdriver')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Send Notification to Driver') }}</span>-->
							<!--	</a>-->
							<!--</div>-->
						
						</div>
					</div>
					<div class="menu-item has-sub {{ request()->is('list/notification/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bell"></i>
							</span>
							<span class="menu-text">{{ __('keywords.List Notifications') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
						    	<div class="menu-item {{ request()->is('list/notification/list/user') ? 'active' : ''}}">
								<a href="{{route('usernotlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.User Notifications') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('list/notification/list/store') ? 'active' : ''}}">
								<a href="{{route('storenotlist')}}" class="menu-link">
									<span class="menu-text">Vendor Notifications</span>
								</a>
							</div>
							<!--<div class="menu-item {{ request()->is('list/notification/list/driver') ? 'active' : ''}}">-->
							<!--	<a href="{{route('drivernotlist')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Driver Notifications') }}</span>-->
							<!--	</a>-->
							<!--</div>-->
						
						</div>
					</div>
						<!--<div class="menu-header">{{ __('keywords.Analytics') }}</div>-->
				  <!--     	<div class="menu-item has-sub {{ request()->is('report/*') ? 'active' : ''}}">-->
						<!--<a href="#" class="menu-link">-->
						<!--	<span class="menu-icon">-->
						<!--		<i class="fa fa-cubes"></i>-->
						<!--	</span>-->
						<!--	<span class="menu-text">{{ __('keywords.Reports') }}</span>-->
						<!--	<span class="menu-caret"><b class="caret"></b></span>-->
						<!--</a>-->
						<!--<div class="menu-submenu">-->
						<!--	<div class="menu-item {{ request()->is('report/item_sale/*') ? 'active' : ''}}">-->
						<!--		<a href="{{route('item_sale_rep')}}" class="menu-link">-->
						<!--			<span class="menu-text">{{ __('keywords.Item Requirement') }} ({{ __('keywords.Day-Wise') }}</span>-->
						<!--		</a>-->
						<!--	</div>-->
							<!--<div class="menu-item {{ request()->is('report/total-item-sales/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('admin_reqforthirty')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Item Sales Report') }} ({{ __('keywords.Last 30 Days') }})</span>-->
							<!--	</a>-->
							<!--</div>-->
						
							<!--<div class="menu-item {{ request()->is('report/tax') ? 'active' : ''}}">-->
							<!--	<a href="{{route('taxreport')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Tax Reports') }}</span>-->
							<!--	</a>-->
							<!--</div>-->
						<!--	<div class="menu-item {{ request()->is('report/order') ? 'active' : ''}}">-->
						<!--		<a href="{{route('ad_boy_reports')}}" class="menu-link">-->
						<!--			<span class="menu-text">{{ __('keywords.Reports') }}</span>-->
						<!--		</a>-->
						<!--	</div>-->
							
						<!--	<div class="menu-item {{ request()->is('report/search_history_reports') ? 'active' : ''}}">-->
						<!--		<a href="{{route('search_history_reports')}}" class="menu-link">-->
						<!--			<span class="menu-text">Search History Reports</span>-->
						<!--		</a>-->
						<!--	</div>-->
							
						<!--	<div class="menu-item {{ request()->is('report/user_wise_order_reports') ? 'active' : ''}}">-->
						<!--		<a href="{{route('user_wise_order_reports')}}" class="menu-link">-->
						<!--			<span class="menu-text">User Wise Order Report</span>-->
						<!--		</a>-->
						<!--	</div>	-->
							
						<!--	<div class="menu-item {{ request()->is('report/order_reports') ? 'active' : ''}}">-->
						<!--		<a href="{{route('order_reports')}}" class="menu-link">-->
						<!--			<span class="menu-text">Order Report</span>-->
						<!--		</a>-->
						<!--	</div>-->
						
						<!--</div>-->
					<!--</div>-->
					<!--<div class="menu-item has-sub {{ request()->is('user_feedback/*') ? 'active' : ''}} {{ request()->is('store_feedback/*') ? 'active' : ''}} {{ request()->is('driver_feedback/*') ? 'active' : ''}}">-->
					<!--	<a href="#" class="menu-link">-->
					<!--		<span class="menu-icon">-->
					<!--			<i class="fa fa-comment"></i>-->
					<!--		</span>-->
					<!--		<span class="menu-text">{{ __('keywords.Feedback') }}</span>-->
					<!--		<span class="menu-caret"><b class="caret"></b></span>-->
					<!--	</a>-->
					<!--	<div class="menu-submenu">-->
					<!--		<div class="menu-item {{ request()->is('user_feedback/*') ? 'active' : ''}}">-->
					<!--			<a href="{{route('user_feedback')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Users') }} {{ __('keywords.Feedback') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('store_feedback/*') ? 'active' : ''}}">-->
					<!--			<a href="{{route('store_feedback')}}" class="menu-link">-->
					<!--				<span class="menu-text">Vendor {{ __('keywords.Feedback') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
						<!--<div class="menu-item {{ request()->is('driver_feedback/*') ? 'active' : ''}}">-->
						<!--		<a href="{{route('driver_feedback')}}" class="menu-link">-->
						<!--			<span class="menu-text">{{ __('keywords.Delivery Boy') }} {{ __('keywords.Feedback') }}</span>-->
						<!--		</a>-->
						<!--	</div>-->
						
						
					<!--	</div>-->
					<!--</div>-->
					
				 	<div class="menu-item {{ request()->is('cancelling_reasons/*') ? 'active' : ''}}">
						<a href="{{route('can_res_list')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-list"></i></span>
							<span class="menu-text">{{ __('keywords.Cancelling Reasons') }}</span>
						</a>
					</div>
					
				 <div class="menu-item has-sub {{ request()->is('user_callback_requests') ? 'active' : ''}} {{ request()->is('store_callback_requests') ? 'active' : ''}} {{ request()->is('driver_callback_requests') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-phone"></i>
							</span>
							<span class="menu-text">{{ __('User Contact Us Requests') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
								<div class="menu-item {{ request()->is('user_callback_requests') ? 'active' : ''}}">
						<a href="{{route('user_callback_requests')}}" class="menu-link">
						
							<span class="menu-text">{{ __('keywords.User') }} {{ __('Contact Us Requests') }}</span>
						</a>
					</div>
					<!--<div class="menu-item {{ request()->is('store_callback_requests') ? 'active' : ''}}">-->
					<!--	<a href="{{route('store_callback_requests')}}" class="menu-link">-->
						
					<!--		<span class="menu-text">{{ __('keywords.Stores') }} {{ __('keywords.Callback Requests') }}</span>-->
					<!--	</a>-->
					<!--</div>-->
					
					<!--<div class="menu-item {{ request()->is('driver_callback_requests') ? 'active' : ''}}">-->
					<!--	<a href="{{route('driver_callback_requests')}}" class="menu-link">-->
						
					<!--		<span class="menu-text">{{ __('keywords.Delivery Boy') }} {{ __('keywords.Callback Requests') }}</span>-->
					<!--	</a>-->
					<!--</div>-->
						
						
						</div>
					</div>
			
					
				 <!-- 	<div class="menu-header">{{ __('keywords.Reward management') }}</div>-->
				 <!--  	<div class="menu-item has-sub {{ request()->is('reward/*') ? 'active' : ''}}{{ request()->is('reward') ? 'active' : ''}}{{ request()->is('reedem') ? 'active' : ''}}">-->
					<!--	<a href="#" class="menu-link">-->
					<!--		<span class="menu-icon">-->
					<!--			<i class="fa fa-trophy"></i>-->
					<!--		</span>-->
					<!--		<span class="menu-text">{{ __('keywords.Rewards') }}</span>-->
					<!--		<span class="menu-caret"><b class="caret"></b></span>-->
					<!--	</a>-->
					<!--	<div class="menu-submenu">-->
					<!--		<div class="menu-item {{ request()->is('reward') ? 'active' : ''}}">-->
					<!--			<a href="{{route('RewardList')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Rewards') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('reedem') ? 'active' : ''}}">-->
					<!--			<a href="{{route('reedem')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Redeem Value') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
						
						
					<!--	</div>-->
					<!--</div>-->
				
				
			<div class="menu-header">{{ __('keywords.Page management') }}</div>
					<div class="menu-item has-sub {{ request()->is('about_us') ? 'active' : ''}} {{ request()->is('terms') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bookmark"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Pages') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('about_us') ? 'active' : ''}}">
								<a href="{{route('about_us')}}" class="menu-link">
									<span class="menu-text">{{ __('Privacy Policy') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('terms') ? 'active' : ''}}">
								<a href="{{route('terms')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Terms & Conditions') }}</span>
								</a>
							</div>
						
						
						</div>
					</div>
					
			   
			
				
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
			<div class="app-sidebar-content" data-scrollbar="true" data-height="100%">
				<!-- BEGIN menu -->
				<div class="menu">
					
					<div class="menu-header">{{ __('keywords.Navigation') }}</div>
					<div class="menu-item {{ request()->is('home') ? 'active' : ''}}">
						<a href="{{route('adminHome')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-laptop"></i></span>
							<span class="menu-text">{{ __('keywords.Dashboard') }}</span>
						</a>
					</div>
				
				  @if($admin->membership ==1 || $admin->id ==1 || $admin->tax ==1 || $admin->settings ==1)
					<div class="menu-header">{{ __('keywords.Settings') }}</div>
					@endif
						@if($admin->settings ==1)
					<div class="menu-item {{ request()->is('global_settings') ? 'active' : ''}}">
						<a href="{{route('app_details')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-cog"></i></span>
							<span class="menu-text">{{ __('keywords.Web and App Settings') }}</span>
						</a>
					</div>
					@endif
					@if($admin->tax ==1)
						<div class="menu-item  {{ request()->is('tax/*') ? 'active' : ''}}">
						<a href="{{route('taxlist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-hashtag"></i></span>
							<span class="menu-text">{{ __('keywords.Tax Management') }}</span>
						</a>
					</div>
					@endif
					@if($admin->id ==1)
					<div class="menu-item {{ request()->is('id/*') ? 'active' : ''}}">
						<a href="{{route('idlist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-credit-card"></i></span>
							<span class="menu-text">{{ __('keywords.ID Management') }}</span>
						</a>
					</div>
					@endif
					@if($admin->membership ==1)
						<div class="menu-item {{ request()->is('membership/*') ? 'active' : ''}}">
						<a href="{{route('memlist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-tag"></i></span>
							<span class="menu-text">{{ __('keywords.Membership Plans') }}</span>
						</a>
					</div>
					@endif
						<div class="menu-item {{ request()->is('country_codes/*') ? 'active' : ''}}">
						<a href="{{route('countrylist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-flag"></i></span>
							<span class="menu-text">Country Code</span>
						</a>
					</div>
					
					<div class="menu-item {{ request()->is('prefix_codes/*') ? 'active' : ''}}">
						<a href="{{route('prefixlist')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-user"></i></span>
							<span class="menu-text">Prefix Code</span>
						</a>
					</div>
				@if($admin->team_management ==1)	
				<div class="menu-header">{{ __('keywords.Team Management') }}</div>	
				<div class="menu-item has-sub {{ request()->is('roles') ? 'active' : ''}} {{ request()->is('subadmin/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fas fa-user-astronaut"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Sub-Admin') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item  {{ request()->is('roles') ? 'active' : ''}}">
								<a href="{{route('rolelist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Roles') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('subadmin/*') ? 'active' : ''}}">
								<a href="{{route('subadminlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Sub-Admin') }}</span>
								</a>
							</div>
						</div>
					</div>
				@endif
			
        		
        	
        	
        				<div class="menu-header">{{ __('keywords.Categories & Products') }}</div>
        			
        		
        				<div class="menu-item has-sub {{ request()->is('category/*') ? 'active' : ''}}{{ request()->is('sub-category/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cubes"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Category Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('category/*') ? 'active' : ''}}">
								<a href="{{route('catlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Parent Categories')}}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('sub-category/*') ? 'active' : ''}}">
								<a href="{{route('subcatlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Sub Categories')}}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('brand-category/*') ? 'active' : ''}}">
								<a href="{{route('catlist_brand')}}" class="menu-link">
									<span class="menu-text">Brands</span>
								</a>
							</div>
						
						</div>
					  </div>
					 
		
						<div class="menu-item has-sub {{ request()->is('product/*') ? 'active' : ''}} {{ request()->is('varient/*') ? 'active' : ''}} {{ request()->is('bulk_upload/*') ? 'active' : ''}}{{ request()->is('store_products/*') ? 'active' : ''}}{{ request()->is('trending_search/product/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cubes"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Product Catalog') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('product/*') ? 'active' : ''}} {{ request()->is('varient/*') ? 'active' : ''}}">
								<a href="{{route('productlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Admin Products')}}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('store_products/*') ? 'active' : ''}}">
								<a href="{{route('st_plist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Store Products')}}({{ __('keywords.request')}})</span>
								</a>
							</div>
						<div class="menu-item {{ request()->is('trending_search/product/*') ? 'active' : ''}}">
								<a href="{{route('trendsel_product')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Trending Search') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('trending_brand/product/*') ? 'active' : ''}}">
                            	<a href="{{route('trendsel_product_brand')}}" class="menu-link">
                            		<span class="menu-text">Trending Brand</span>
                            	</a>
                            </div>
							<div class="menu-item {{ request()->is('bulk_upload/*') ? 'active' : ''}}">
								<a href="{{route('bulkup')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Bulk Upload') }}</span>
								</a>
							</div>
						
						</div>
					</div>
					
					  @if($admin->payout ==1 || $admin->store ==1)
					<div class="menu-header">{{ __('keywords.Vendors') }}</div>
					@endif
					@if($admin->store ==1)
						<div class="menu-item has-sub {{ request()->is('admin/store/*') ? 'active' : ''}} {{ request()->is('stores/waiting_for_approval') ? 'active' : ''}} {{ request()->is('stores/*') ? 'active' : ''}}{{ request()->is('storess/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-building"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Store Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('admin/store/*') ? 'active' : ''}}">
								<a href="{{route('storeclist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Store List') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('storess/*') ? 'active' : ''}}">
								<a href="{{route('finance')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Store Earning/Payments') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('stores/waiting_for_approval/*') ? 'active' : ''}}">
								<a href="{{route('storeapprove')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Store Approval') }}</span>
								</a>
							</div>
						
						</div>
					</div>
					@endif
					@if($admin->payout ==1)
					<div class="menu-item has-sub {{ request()->is('payout_req') ? 'active' : ''}} {{ request()->is('prv') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-check"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Payout') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('payout_req') ? 'active' : ''}}">
								<a href="{{route('pay_req')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Payout Requests') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('prv') ? 'active' : ''}}">
								<a href="{{route('prv')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Payout Validation') }}</span>
								</a>
							</div>
						
						
						</div>
					</div>
					@endif
					@if($admin->orders ==1)
					<!--<div class="menu-header">{{ __('keywords.Orders') }}</div>-->
					<!--<div class="menu-item has-sub {{ request()->is('stores/cancelled/orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/all_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/pending_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/cancelled_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/ongoing_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/out_for_delivery_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/payment_failed_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('admin/completed_orders') ? 'active' : ''}}-->
					<!--{{ request()->is('orders/today/all') ? 'active' : ''}}-->
					<!--{{ request()->is('store/missed/orders') ? 'active' : ''}}">-->
					<!--	<a href="#" class="menu-link">-->
					<!--		<span class="menu-icon">-->
					<!--			<i class="fa fa-calendar"></i>-->
					<!--		</span>-->
					<!--		<span class="menu-text">{{ __('keywords.Orders Management') }}</span>-->
					<!--		<span class="menu-caret"><b class="caret"></b></span>-->
					<!--	</a>-->
					<!--	<div class="menu-submenu">-->
					<!--		<div class="menu-item {{ request()->is('stores/cancelled/orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('store_cancelled')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Rejected By Store') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--	<div class="menu-item {{ request()->is('admin/all_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_all_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.All orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--			<div class="menu-item {{ request()->is('admin/pending_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_pen_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Pending orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--			<div class="menu-item {{ request()->is('admin/cancelled_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_can_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Cancelled orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('admin/ongoing_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_on_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Ongoing orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--			<div class="menu-item {{ request()->is('admin/out_for_delivery_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_out_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Out For Delivery orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('admin/payment_failed_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_failed_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Payment Failed orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('admin/completed_orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('admin_com_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Completed orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
							
					<!--		<div class="menu-item {{ request()->is('orders/today/all') ? 'active' : ''}}">-->
					<!--			<a href="{{route('sales_today')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Day Wise Orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
					<!--		<div class="menu-item {{ request()->is('store/missed/orders') ? 'active' : ''}}">-->
					<!--			<a href="{{route('missed_orders')}}" class="menu-link">-->
					<!--				<span class="menu-text">{{ __('keywords.Missed Orders') }}</span>-->
					<!--			</a>-->
					<!--		</div>-->
						
					<!--	</div>-->
					<!--</div>-->
					<div class="menu-header">Subscription Orders</div>
					<div class="menu-item has-sub 
					{{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/pending_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/cancelled_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/ongoing_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/out_for_delivery_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/completed_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/missed_orders_report_admin') ? 'active' : ''}}
					{{ request()->is('admin/pause_orders_report_admin') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-calendar"></i>
							</span>
							<span class="menu-text">Subscription Orders</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
						    
						    <div class="menu-item {{ request()->is('admin/all_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('all_orders_report_admin','orders_status=All')}}" class="menu-link">
                            <span class="menu-text">All Cart orders</span>
                            </a>
                            </div>
                            
                            <div class="menu-item {{ request()->is('admin/pending_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('pending_orders_report_admin','orders_status=Pending')}}" class="menu-link">
                            <span class="menu-text">Pending orders</span>
                            </a>
                            </div>
                            
                            
                            <div class="menu-item {{ request()->is('admin/ongoing_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('ongoing_orders_report_admin','orders_status=Confirmed')}}" class="menu-link">
                            <span class="menu-text">Confirmed Orders</span>
                            </a>
                            </div>
                            
                            <div class="menu-item {{ request()->is('admin/out_for_delivery_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('out_for_delivery_orders_report_admin','orders_status=Out_For_Delivery')}}" class="menu-link">
                            <span class="menu-text">{{ __('keywords.Out For Delivery orders') }}</span>
                            </a>
                            </div>
                            
                            <div class="menu-item {{ request()->is('admin/completed_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('completed_orders_report_admin','orders_status=Completed')}}" class="menu-link">
                            <span class="menu-text">{{ __('keywords.Completed orders') }}</span>
                            </a>
                            </div>
                            

                            <div class="menu-item {{ request()->is('admin/cancelled_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('cancelled_orders_report_admin','orders_status=Cancelled')}}" class="menu-link">
                            <span class="menu-text">{{ __('keywords.Cancelled orders') }}</span>
                            </a>
                            </div>
                            
                            <div class="menu-item {{ request()->is('admin/missed_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('missed_orders_report_admin','orders_status=Missed')}}" class="menu-link">
                            <span class="menu-text">Missed orders</span>
                            </a>
                            </div>
                            
                             <div class="menu-item {{ request()->is('admin/pause_orders_report_admin') ? 'active' : ''}}">
                            <a href="{{route('pause_orders_report_admin','orders_status=Pause')}}" class="menu-link">
                            <span class="menu-text">Pause orders</span>
                            </a>
                            </div>
                            
					</div>
					</div>
				    @endif
				  @if($admin->area ==1 || $admin->delivery_boy ==1)
					<div class="menu-header">{{ __('keywords.Delivery Settings') }}</div>
					@endif
					@if($admin->delivery_boy ==1)	
					<div class="menu-item has-sub {{ request()->is('d_boy/*') ? 'active' : ''}} {{ request()->is('dboy_incentive') ? 'active' : ''}} {{ request()->is('set_delivery_boy_incentive') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-users"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Delivery Boy') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('d_boy/*') ? 'active' : ''}}">
								<a href="{{route('d_boylist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Delivery Boy') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('dboy_incentive') ? 'active' : ''}}">
								<a href="{{route('boy_incentive')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Delivery Boy') }} {{ __('keywords.Incentive') }}</span>
								</a>
							</div>
						
							<div class="menu-item {{ request()->is('set_delivery_boy_incentive') ? 'active' : ''}}">
							    <a href="{{route('driverinc')}}" class="menu-link">
						
							<span class="menu-text">{{ __('keywords.Set Delivery boy Incentive') }}</span>
						</a>
								
							</div>
						</div>
					</div>
					
					
                @endif
                @if($admin->area ==1)
					
				
						<div class="menu-item has-sub {{ request()->is('city/*') ? 'active' : ''}}{{ request()->is('society/*') ? 'active' : ''}}{{ request()->is('area_bulk_upload/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-map"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Area Management') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('city/*') ? 'active' : ''}}">
								<a href="{{route('citylist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Cities')}}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('society/*') ? 'active' : ''}}">
								<a href="{{route('societylist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Area/Society') }}</span>
								</a>
							</div>
								<div class="menu-item {{ request()->is('area_bulk_upload/*') ? 'active' : ''}}">
								<a href="{{route('bulkupcity')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Bulk Upload') }}</span>
								</a>
							</div>
						
						</div>
					</div>
		   @endif
		   @if($admin->notification ==1)
					<div class="menu-header">{{ __('keywords.Notifications') }}</div>
					<div class="menu-item has-sub {{ request()->is('notification/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bell"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Send Notifications') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
						    	<div class="menu-item {{ request()->is('notification/to-users') ? 'active' : ''}}">
								<a href="{{route('adminNotificationuser')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Send Notification to Users') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('notification/to-store') ? 'active' : ''}}">
								<a href="{{route('adminNotification')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Send Notification to Store')}}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('notification/to-driver') ? 'active' : ''}}">
								<a href="{{route('adminNotificationdriver')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Send Notification to Driver') }}</span>
								</a>
							</div>
						
						</div>
					</div>
					<div class="menu-item has-sub {{ request()->is('list/notification/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bell"></i>
							</span>
							<span class="menu-text">{{ __('keywords.List Notifications') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
						    	<div class="menu-item {{ request()->is('list/notification/list/user') ? 'active' : ''}}">
								<a href="{{route('usernotlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.User Notifications') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('list/notification/list/store') ? 'active' : ''}}">
								<a href="{{route('storenotlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Store Notifications')}}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('list/notification/list/driver') ? 'active' : ''}}">
								<a href="{{route('drivernotlist')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Driver Notifications') }}</span>
								</a>
							</div>
						
						</div>
					</div>
				@endif	
					  @if($admin->reports ==1 || $admin->feedback ==1 || $admin->callback ==1 || $admin->reason ==1)
						<div class="menu-header">{{ __('keywords.Analytics') }}</div>
						@endif
						@if($admin->reports ==1)
				       	<div class="menu-item has-sub {{ request()->is('report/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-cubes"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Reports') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('report/item_sale/*') ? 'active' : ''}}">
								<a href="{{route('item_sale_rep')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Item Requirement') }} ({{ __('keywords.Day-Wise') }}</span>
								</a>
							</div>
							<!--<div class="menu-item {{ request()->is('report/total-item-sales/*') ? 'active' : ''}}">-->
							<!--	<a href="{{route('admin_reqforthirty')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Item Sales Report') }} ({{ __('keywords.Last 30 Days') }})</span>-->
							<!--	</a>-->
							<!--</div>-->
						
							<!--<div class="menu-item {{ request()->is('report/tax') ? 'active' : ''}}">-->
							<!--	<a href="{{route('taxreport')}}" class="menu-link">-->
							<!--		<span class="menu-text">{{ __('keywords.Tax Reports') }}</span>-->
							<!--	</a>-->
							<!--</div>-->
							<div class="menu-item {{ request()->is('report/order') ? 'active' : ''}}">
								<a href="{{route('ad_boy_reports')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Reports') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('report/search_history_reports') ? 'active' : ''}}">
								<a href="{{route('search_history_reports')}}" class="menu-link">
									<span class="menu-text">Search History Reports</span>
								</a>
							</div>
							
							<div class="menu-item {{ request()->is('report/user_wise_order_reports') ? 'active' : ''}}">
								<a href="{{route('user_wise_order_reports')}}" class="menu-link">
									<span class="menu-text">User Wise Order Report</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('report/order_reports') ? 'active' : ''}}">
								<a href="{{route('order_reports')}}" class="menu-link">
									<span class="menu-text">Order Report</span>
								</a>
							</div>
						
						</div>
					</div>
					@endif
					@if($admin->feedback ==1)
					<div class="menu-item has-sub {{ request()->is('user_feedback/*') ? 'active' : ''}} {{ request()->is('store_feedback/*') ? 'active' : ''}} {{ request()->is('driver_feedback/*') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-comment"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Feedback') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('user_feedback/*') ? 'active' : ''}}">
								<a href="{{route('user_feedback')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Users') }} {{ __('keywords.Feedback') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('store_feedback/*') ? 'active' : ''}}">
								<a href="{{route('store_feedback')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Store') }} {{ __('keywords.Feedback') }}</span>
								</a>
							</div>
						<div class="menu-item {{ request()->is('driver_feedback/*') ? 'active' : ''}}">
								<a href="{{route('driver_feedback')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Delivery Boy') }} {{ __('keywords.Feedback') }}</span>
								</a>
							</div>
						
						
						</div>
					</div>
					@endif
					@if($admin->reason ==1)
						<div class="menu-item {{ request()->is('cancelling_reasons/*') ? 'active' : ''}}">
						<a href="{{route('can_res_list')}}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-list"></i></span>
							<span class="menu-text">{{ __('keywords.Cancelling Reasons') }}</span>
						</a>
					</div>
					@endif
					@if($admin->callback ==1)
				 <div class="menu-item has-sub {{ request()->is('user_callback_requests') ? 'active' : ''}} {{ request()->is('store_callback_requests') ? 'active' : ''}} {{ request()->is('driver_callback_requests') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-phone"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Callback Requests') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
								<div class="menu-item {{ request()->is('user_callback_requests') ? 'active' : ''}}">
						<a href="{{route('user_callback_requests')}}" class="menu-link">
						
							<span class="menu-text">{{ __('keywords.Users') }} {{ __('keywords.Callback Requests') }}</span>
						</a>
					</div>
					<div class="menu-item {{ request()->is('store_callback_requests') ? 'active' : ''}}">
						<a href="{{route('store_callback_requests')}}" class="menu-link">
						
							<span class="menu-text">{{ __('keywords.Stores') }} {{ __('keywords.Callback Requests') }}</span>
						</a>
					</div>
					
					<div class="menu-item {{ request()->is('driver_callback_requests') ? 'active' : ''}}">
						<a href="{{route('driver_callback_requests')}}" class="menu-link">
						
							<span class="menu-text">{{ __('keywords.Delivery Boy') }} {{ __('keywords.Callback Requests') }}</span>
						</a>
					</div>
						
						
						</div>
					</div>
		    	@endif
				@if($admin->rewards ==1)
				  	<div class="menu-header">{{ __('keywords.Reward management') }}</div>
				   	<div class="menu-item has-sub {{ request()->is('reward/*') ? 'active' : ''}}{{ request()->is('reward') ? 'active' : ''}}{{ request()->is('reedem') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-trophy"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Rewards') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('reward') ? 'active' : ''}}">
								<a href="{{route('RewardList')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Rewards') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('reedem') ? 'active' : ''}}">
								<a href="{{route('reedem')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Redeem Value') }}</span>
								</a>
							</div>
						
						
						</div>
					</div>
				@endif
			@if($admin->pages ==1)	
			<div class="menu-header">{{ __('keywords.Page management') }}</div>
					<div class="menu-item has-sub {{ request()->is('about_us') ? 'active' : ''}} {{ request()->is('terms') ? 'active' : ''}}">
						<a href="#" class="menu-link">
							<span class="menu-icon">
								<i class="fa fa-bookmark"></i>
							</span>
							<span class="menu-text">{{ __('keywords.Pages') }}</span>
							<span class="menu-caret"><b class="caret"></b></span>
						</a>
						<div class="menu-submenu">
							<div class="menu-item {{ request()->is('about_us') ? 'active' : ''}}">
								<a href="{{route('about_us')}}" class="menu-link">
									<span class="menu-text">{{ __('Privacy Policy') }}</span>
								</a>
							</div>
							<div class="menu-item {{ request()->is('terms') ? 'active' : ''}}">
								<a href="{{route('terms')}}" class="menu-link">
									<span class="menu-text">{{ __('keywords.Terms & Conditions') }}</span>
								</a>
							</div>
						
						
						</div>
					</div>
				@endif	
			   
			
				
				</div>
				<!-- END menu -->
			</div>
			<!-- END scrollbar -->
			
			<!-- BEGIN mobile-sidebar-backdrop -->
			<button class="app-sidebar-mobile-backdrop" data-dismiss="sidebar-mobile"></button>
			<!-- END mobile-sidebar-backdrop -->
		</div>
		<!-- END #sidebar -->
	@endif
