@extends('admin.layout.app')
<style>
    @media screen {
  #printSection {
      display: none;
  }
}

@media print {
  body * {
    visibility:hidden;
  }
  #printSection, #printSection * {
    visibility:visible;
  }
  #printSection {
    position:absolute;
    left:0;
    top:0;
  }
}


.dot1 {
  height: 15px;
  width: 15px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
}

.dot2 {
  height: 15px;
  width: 15px;
  background-color:#18d26b !important;
  border-radius: 50%;
  display: inline-block;
}

.dot3 {
  height: 15px;
  width: 15px;
  background-color:red;
  border-radius: 50%;
  display: inline-block;
}

.dot4 {
  height: 15px;
  width: 15px;
  background-color:orange;
  border-radius: 50%;
  display: inline-block;
}

.dot5 {
  height: 15px;
  width: 15px;
  background-color:blue;
  border-radius: 50%;
  display: inline-block;
}


</style>
@section ('content')
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
    @if (session()->has('success'))
   <div class="alert alert-success">
    @if(is_array(session()->get('success')))
            <ul>
                @foreach (session()->get('success') as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
            @else
                {{ session()->get('success') }}
            @endif
        </div>
    @endif
     @if (count($errors) > 0)
      @if($errors->any())
        <div class="alert alert-danger" role="alert">
          {{$errors->first()}}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
      @endif
    @endif
</div>
<div class="col-lg-12">
<div class="card">    
<div class="card-header card-header-primary">
      <h4 class="card-title ">{{ __('keywords.All orders')}}</h4>
    </div>
	<br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
               <form action="{{route('admin_all_orders_sub')}}" method="get" >
                        <div class="form-row">
                            <div class="col-lg-2">
                            <lable>Order ID/User Name:</lable>
                            <input type="text" value="{{ !empty(Request::get('search_orderid')) ? Request::get('search_orderid') : '' }}" name="search_orderid" aria-controls="editable-sample" class="form-control medium" placeholder="Order Id/User Name"/>
                            </div>  
                            <div class="col-lg-2">
                            <lable>Order Status:</lable>
                            <select name='search_order_status' id="search_order_status" class="form-control">
                            <option value="none"  {{ Request::get('search_order_status') == 'none' ? 'selected' : '' }}>Status</option>
                            <option value="Pending" {{ Request::get('search_order_status') == 'Pending' ? 'selected' : '' }}>Active</option>
                            <option value="Completed" {{ Request::get('search_order_status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ Request::get('search_order_status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            </div>  
                            <div class="col-lg-2">
                                <lable>Order Date:</lable>
                                <input type="date" value="{{ !empty(Request::get('search_order_date')) ? Request::get('search_order_date') : '' }}" name="search_order_date" aria-controls="editable-sample" class="form-control medium" placeholder="Search Order Id"/>
                            </div>
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <a href="{{route('admin_all_orders_sub')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                             </div>
                             </div>
                        </form> 
</div>
</div>
</div>	
<div class="container"> <br> 
<table id="datatableDefault" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>ORDER ID nik</th>
            <th>{{ __('keywords.Cart price')}}</th>
            <th>{{ __('keywords.User')}}</th>
            <!--<th>Order Date</th>-->
            <th>Order Date</th>
            <th>{{ __('keywords.Status')}}</th>
            <th>{{ __('keywords.Payment Method')}}</th>
            <th>{{ __('keywords.Details')}}</th>
        </tr>
    </thead>
    <tbody>
           @if(count($ord)>0)
          @php $i=1; @endphp
          @foreach($ord as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$ords->cart_id}}</td>
            <!--<td>{{number_format($ords->total_price,2)}}</td>-->
            <td>{{number_format($ords->total_products_mrp,2)}}</td>
            <td>{{$ords->name}}<p style="font-size:14px">({{$ords->user_phone}})</p></td>
             <td>{{$ords->order_date}}</td>
             <!--<td>{{$ords->delivery_date}}</td>-->
              @if($ords->order_status==NULL || $ords->order_status=="")
             <td><p><span class="dot" style="color:orange"></span><b style="color:orange">NOT PLACED</b></p></td>
            @endif 
               @if($ords->order_status == "Pending" || $ords->order_status == "pending")
             <!--<td><p><span class="dot" style="color:orange"></span><b style="color:orange">Pending</b></p></td>-->
             <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Active</b></p></td>

            @endif 
             @if($ords->order_status=="Confirmed" || $ords->order_status=="confirmed")
             <td><p><span class="dot" style="color:purple"></span><b style="color:purple">Confirmed</b></p></td>
            @endif
             @if($ords->order_status=="out_for_delivery" || $ords->order_status=="Out_For_Delivery")
             <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Out For Delivery</b></p></td>
            @endif
             @if($ords->order_status=="Cancelled" || $ords->order_status=="cancelled")
             <td><p><span class="dot" style="color:red"></span><b style="color:red">Cancelled</b></p></td>
            @endif
             @if($ords->order_status=="Completed" || $ords->order_status=="completed")
             <td><p><span class="dot" style="color:green"></span><b style="color:green">Completed</b></p></td>
            @endif
              <td>
                  @if($ords->payment_method == "COD" || $ords->payment_method == "cod" || $ords->payment_method == "Cod" || $ords->payment_method == "COD") <b style="color:red"> @else <b style="color:green"> @endif {{$ords->payment_method}}</b></td>
            <td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$ords->cart_id}}">{{ __('keywords.Details')}}</button></td>
        </tr>
          @php $i++; @endphp
                 @endforeach
                  @else
                    <tr>
                      <td>{{ __('keywords.No data found')}}</td>
                    </tr>
                  @endif
    </tbody>
</table>
<div class="pull-right mb-1" style="float: right;">
  {{ $ord->render("pagination::bootstrap-4") }}
</div>
</div>
</div>
</div>
</div>
</div>
<div>
</div>


<!--/////////details model//////////-->
<!--/////////details model//////////-->
@foreach($ord as $ords)
 <div id="printThis">
<div class="modal fade" id="exampleModal1{{$ords->cart_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="container">
     
    	<div class="modal-dialog" role="document">
    		<div class="modal-content">
    			<div class="modal-header">
    				<h5 class="modal-title" id="exampleModalLabel">{{ __('keywords.Order Details')}}</h5>
    					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
    						<span aria-hidden="true">&times;</span>
    					</button>
    			</div>
        <div class="material-datatables">
              <form role="form" method="post" action="" >
            <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%" data-background-color="purple">

                
                <tbody>
                    <tr>
                        <td colspan="5">
                            <table class="table">
                                <tr>
                                    <td valign="top" style="width:50%">
                                    <strong> {{ __('keywords.Order_Id')}} : </strong> {{$ords->cart_id}}
                                    <br />
                                      <strong>{{ __('keywords.Customer_name')}} : </strong>{{$ords->receiver_name}}<br/>
                                        <strong>{{ __('keywords.Contact')}} : </strong>{{$ords->receiver_phone}}<br/> 
                                    <!--<strong>  {{ __('keywords.Delivery_Date')}} : </strong>{{$ords->delivery_date}}-->
                                    <strong> Order Date : </strong>{{$ords->order_date}}
                                    <br />
                                    <strong>  {{ __('keywords.Time_Slot')}} : </strong>{{$ords->time_slot}}
                                    <br />
                                    </td>
                                    <td  style="width:50%" align="right">
                                        <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                                      
                                        <b>{{$ords->type}} :</b>@if($ords->building_villa !=NULL) {{$ords->building_villa}},@endif @if($ords->street !=NULL) {{$ords->street}},<br>@endif {{$ords->house_no}},{{$ords->society}},<br>@if($ords->landmark !=NULL) {{$ords->landmark}},<br>@endif {{$ords->city}},{{$ords->state}},<br>
                                          {{$ords->pincode}}
                                     </td>
                                    
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <th>{{ __('keywords.Product_Name')}}</th>
                        <th>{{ __('keywords.Qty')}}</th>
                        <th>{{ __('keywords.Tax')}}</th>
                        <th>{{ __('keywords.Price')}}</th>
                        <th>{{ __('keywords.Total_Price')}}</th>
                    </tr>
                    @if(count($details)>0)
                            @php $i=1; @endphp
                                      
                          <tr>             
                        @foreach($details as $detailss)
                          @if($detailss->cart_id==$ords->cart_id)
                         <td><p><img style="width:25px;height:25px; border-radius:50%" src="{{url($detailss->varient_image)}}" alt="$detailss->product_name">  {{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p>
                            </td>
                            <td>{{$detailss->qty}}</td>
                             <td> @if($detailss->tx_per == 0 || $detailss->tx_per == NULL)0 @else {{$detailss->tx_per}}@endif % @if($detailss->tx_per != 0 && $detailss->tx_name != NULL)({{$detailss->tx_name}})@endif</td>
                             <td>
                            <p><span style="color:grey">@if($detailss->price_without_tax != NULL){{number_format($detailss->price_without_tax,2)}} @else {{number_format($detailss->price,2)}} @endif</span></p>
                           </td>
                            <td> 
                            <p><span style="color:grey">{{number_format($detailss->price,2)}}</span></p>
                           </td>
    		          	  @endif
                         </tr>
                            @php $i++; @endphp
                            @endforeach
                          @else
                            <tr>
                              <td>{{ __('keywords.No_data_found')}}</td>
                            </tr>
                                  @endif
                   
                   
                    <tr>
                        <td colspan="4" class="text-right"><strong class="pull-right">Total {{ __('keywords.Products_Price')}} : </strong></td>
                         <td  class="text-right" colspan="1">
                            <strong>{{number_format($ords->price_without_delivery,2)}}</strong>
                        </td>
                    </tr><tr>
                        <td colspan="4"  class="text-right"><strong class="pull-right">Delivery Charge : </strong></td>
                         <td  class="text-right"  colspan="1">
                            <strong >+{{number_format($ords->delivery_charge,2)}}</strong>
                        </td>
                    </tr>@if($ords->paid_by_wallet > 0)
                    <tr>    
                        <td colspan="4"  class="text-right"><strong class="pull-right"> Paid By Wallet : </strong></td>
                         <td  class="text-right" colspan="1">
                            <strong>-{{number_format($ords->paid_by_wallet,2)}}</strong>
                        </td>
                    </tr>@endif
                    @if($ords->coupon_discount > 0)
                    <tr>    
                        <td colspan="4" class="text-right"><strong class="pull-right">Coupon Discount : </strong></td>
                         <td  class="text-right" colspan="1">
                            <strong class="">-{{number_format($ords->coupon_discount,2)}}</strong>
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                         @if($ords->coupon_discount > 0)
                         <td  class="text-right" colspan="1">{{number_format(($ords->rem_price-$ords->coupon_discount),2)}}</td>
                         @else
                        <td  class="text-right" colspan="1">{{number_format($ords->rem_price,2)}}</td>
                        @endif
                    </tr>
                </tbody>
            </table>
            <hr>            
            <span class="ml-3 mt-1"><b>Total Orders</b></span><br>
            <span class="ml-3 mt-1"><b>Pending : </b> <i class="fa fa-circle" aria-hidden="true" style="color:#bbb"></i></span>
            <span class="ml-3 mt-1"><b>Out For Delivery : </b> <i class="fa fa-circle" aria-hidden="true" style="color:orange"></i></span>
            <span class="ml-3 mt-1"><b>Confirmed : </b> <i class="fa fa-circle" aria-hidden="true" style="color:blue"></i></span>
            <span class="ml-3 mt-1"><b>Pause : </b> <i class="fa fa-circle" aria-hidden="true" style="color:red"></i></span>
            <span class="ml-3 mt-1"><b>Completed : </b> <i class="fa fa-circle" aria-hidden="true" style="color:#18d26b"></i></span>
        
            <ul class="list-unstyled py-3 row" style="font-size: 11px;margin-left: 10px;">
                
            @foreach($details as $detailss)
            @if($detailss->cart_id==$ords->cart_id)  
            <div class="col-md-12 mt-2" style="font-size: 13px;"><b>{{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</b></div><br><br>
            @foreach($details_sub as $detailssub)
            @if($detailssub->cart_id==$ords->cart_id)   
            
            @if($detailss->store_order_id==$detailssub->store_order_id) 
            
            
            <?php 
            $date=$detailssub->delivery_date;
            $timestamp = strtotime($date);
            $day=date('M', $timestamp);
            $timestamp = strtotime($date);
            $days=date("d", $timestamp);
            ?>
            
            @if($detailssub->order_status == 'Pending' || $detailssub->order_status == 'pending')     
            <div class="col-md-2">
            <li><span class="dot1"></span> {{$days}} {{$day}}<br></li>
            </div>
            @endif
            
            @if($detailssub->order_status == 'Out_For_Delivery' || $detailssub->order_status == 'Out_For_Delivery')     
            <div class="col-md-2">
            <li><span class="dot4"></span> {{$days}} {{$day}}<br></li>
            </div>
            @endif
            
            @if($detailssub->order_status == 'Confirmed' || $detailssub->order_status == 'Confirmed')     
            <div class="col-md-2">
            <li><span class="dot5"></span> {{$days}} {{$day}}<br></li>
            </div>
            @endif
            
            @if($detailssub->order_status == 'Completed' || $detailssub->order_status == 'completed')     
            <div class="col-md-2">
            <li><span class="dot2"></span> {{$days}} {{$day}}<br></li>
            </div>
            @endif
            
            @if($detailssub->order_status == 'Pause' || $detailssub->order_status == 'pause')     
            <div class="col-md-2">
            <li><span class="dot3"></span> {{$days}} {{$day}}<br></li>
            </div>
            @endif
            
            
            
            @endif
            @endif
            @endforeach
            @endif
            @endforeach
            </ul>        
            

            
        </form>
        </div>
         <div class="modal-footer">
       <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">{{ __('keywords.Close')}}</button>
      </div>
    </div>
    
    <!-- end content-->
</div></div>
                            <!--  end card  -->
	
		</div>
	</div>
</div>

                                
         @endforeach                       


    @endsection
</div>