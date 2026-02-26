@extends('admin.layout.app')
<style>
 
    .material-icons{
        margin-top:0px !important;
        margin-bottom:0px !important;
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
      <h4 class="card-title ">{{ __('Vendor List(Waiting for approval)')}}</h4>
    </div>
<div class="container"> <br> 
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
                     <th>{{ __('keywords.Profile Pic')}}</th>
                      <th>{{ __('Vendor Name')}}</th>
                      <th>{{ __('keywords.City')}}</th>
                      <th>{{ __('keywords.Mobile')}}</th>
                      <th>{{ __('keywords.Email')}}</th>
                      <th>{{ __('keywords.Admin Share')}}</th>
                      <th>{{ __('keywords.Owner name')}}</th>
                      <th>{{ __('keywords.Details')}}</th>
                    </thead>
                    <tbody>
                         @if(count($city)>0)
                          @php $i=1; @endphp
                          @foreach($city as $cities)
                            <tr>
                                <td class="text-center">{{$i}}</td>
                                 <td><a href="{{$url_aws.$cities->store_photo}}"><img src="{{$url_aws.$cities->store_photo}}" style="width:50px;height:50px;border-radius:50%"  alt="image"></a></td>
                                <td>{{$cities->store_name}}</td>
                                <td>{{$cities->city}}</td>
                                <td>{{$cities->phone_number}}</td>
                                <td>{{$cities->email}}</td>
                                <td>{{$cities->admin_share}} %</td>
                                <td>{{$cities->employee_name}}</td>
                                <td> <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$cities->id}}">{{ __('keywords.Details')}}</button>
                                </td>
                             
                            </tr>      
                        @php $i++; @endphp
                        @endforeach
                      @else
                        <tr>
                          <td colspan="9">{{ __('keywords.No data found')}}</td>
                        </tr>
                      @endif  
                    </tbody>
</table>
<br>
<div class="pull-right mb-1" style="float: right;">
  {{ $city->render("pagination::bootstrap-4") }}
</div>
</div>
</div>
</div>
</div>
</div>
<div>
    </div>

    <script>  $(document).ready(function() {
  $('.image-link').magnificPopup({type:'image'});
});</script>

@foreach($city as $cities)  
<div class="modal fade" id="exampleModal1{{$cities->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="container">
     
    	<div class="modal-dialog" role="document">
    		<div class="modal-content">
    			<div class="modal-header">
    				<h5 class="modal-title" id="exampleModalLabel"><b>{{$cities->store_name}} Profile</b> (@if($cities->store_status==1)
                                   <span style="color:green"><b>Active</b></span>
                                    @else
                                   <span style="color:red"><b>Inactive</b></span>
                                    @endif)</h5>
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
                                    <strong> {{ __('Gift ID')}} : </strong> {{$ords->cart_id}}
                                    <br />
                                      <strong>{{ __('keywords.Customer_name')}} : </strong>{{$ords->receiver_name}}<br/>
                                        <strong>{{ __('keywords.Contact')}} : </strong>{{$ords->receiver_phone}}<br/> 
                                    <strong>  {{ __('keywords.Delivery_Date')}} : </strong>{{$ords->delivery_date}}
                                    <br />
                                    <strong>  {{ __('keywords.Time_Slot')}} : </strong>{{$ords->time_slot}}
                                    <br />
                                    </td>
                                    <td  style="width:50%" align="right">
                                        <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                                      <b>{{$ords->type}} :</b> {{$ords->society}},<br>@if($ords->landmark !=NULL) {{$ords->landmark}},<br>@endif {{$ords->city}}<br>
                                          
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
                            
                        @foreach($details as $detailss)
                        @if($detailss->order_cart_id == $ords->cart_id)            
                          <tr>             
                       
                         <td><p><img style="width:25px;height:25px; border-radius:50%" src="{{url($detailss->varient_image)}}" alt="$detailss->product_name">  {{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p>
                            </td>
                            <td>{{$detailss->qty}}</td>
                             <td> @if($detailss->tx_per == 0 || $detailss->tx_per == NULL)0 @else {{$detailss->tx_per}}@endif % @if($detailss->tx_per != 0 && $detailss->tx_name != NULL)({{$detailss->tx_name}})@endif</td>
                             <td>
                            <p><span style="color:grey">{{number_format($detailss->price/$detailss->qty,2)}}</span></p>
                           </td>
                            <td> 
                            <p><span style="color:grey">{{number_format(($detailss->price),2)}}</span></p>
                           </td>
    		          	 
                         </tr>
                          <tr>
                        <td><b>Personalized Details</b></td>
                        @foreach($personalized_details as $personalizeddetails)
                        @if($detailss->store_order_id == $personalizeddetails->store_order_id)
                        <tr>
                        <td colspan="2">{{$personalizeddetails->name}}</td>
                        <td colspan="3"><?php if($personalizeddetails->type == 'text') { echo $personalizeddetails->value; } else { ?> <img style="width:25px;height:25px; border-radius:50%" src="{{url($personalizeddetails->value)}}"> <?php } ?> </td>
                        </tr>
                        @endif            
                        @endforeach           
                        </tr>
                        @endif
                        @php $i++; @endphp
                        @endforeach
                        @else
                        <tr>
                              <td>{{ __('keywords.No_data_found')}}</td>
                            </tr>
                       @endif
                   
                        @foreach($details as $detailss)
                        @if($detailss->order_cart_id==$ords->cart_id)
                            <tr>
                                <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Products_Price')}} : </strong></td>
                                 <td  class="text-right" colspan="1">
                                    <!--<strong>{{number_format($ords->price_without_delivery,2)}}</strong>-->
                                    <strong>{{number_format($detailss->price,2)}}</strong>
                                </td>
                            </tr><tr>
                                <td colspan="4"  class="text-right"><strong class="pull-right">{{ __('keywords.Delivery_Charge')}} : </strong></td>
                                 <td  class="text-right"  colspan="1">
                                    <strong >+{{number_format($ords->delivery_charge,2)}}</strong>
                                </td>
                            </tr>
                            
                            @if($ords->paid_by_wallet > 0 && $ords->si_order ==  'no')
                            <tr>    
                                <td colspan="4"  class="text-right"><strong class="pull-right">Paid By Wallet : </strong></td>
                                 <td  class="text-right" colspan="1">
                                     <?php
                                     $paidbywallet = ($detailss->price)+$detailss->delivery_charge;
                                     ?>
                                    <strong>-{{number_format($paidbywallet,2)}}</strong>
                                    <!--<strong>-{{number_format($ords->paid_by_wallet,2)}}</strong>-->
                                </td>
                            </tr>
                            @endif
                            
                            @if($ords->coupon_discount > 0)
                           <!-- <tr>    
                                <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Coupon_Discount')}} : </strong></td>
                                 <td  class="text-right" colspan="1">
                                    <strong class="">-{{number_format($ords->coupon_discount,2)}}</strong>
                                </td>
                            </tr>-->
                            @endif
                            <tr>
                                <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                                <!--<td  class="text-right" colspan="1">{{number_format($ords->rem_price,2)}}</td>-->
                                 <?php
                                     $total = ($detailss->price)+$detailss->delivery_charge;
                                     ?>
                                <td  class="text-right" colspan="1">{{number_format($total,2)}}</td>
                            </tr>
                            @endif
                            @endforeach
                </tbody>
            </table>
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

    @endforeach
    @endsection
</div>