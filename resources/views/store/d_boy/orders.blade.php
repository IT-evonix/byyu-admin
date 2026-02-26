@extends('store.layout.app')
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
      <h4 class="card-title">{{ __('keywords.Delivery Boy')}} (<b>{{$dboy->boy_name}})</b> Order List</h4>
      @if($dboy->status == 1) <span style="float:right; height: 15px;width: 15px;background-color: green;border-radius: 50%;display: inline-block;" class="dot"></span> @else <span style="float:right; height: 15px;width: 15px;background-color: red;border-radius: 50%;display: inline-block;" class="dot"></span> @endif
    </div>
<div class="container"><br>   
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>Delivery ID</th>
            <th>Customer</th>
            <th>Status</th>
            <th>{{ __('keywords.Delivery_Date')}}</th>
            <th>Order Details</th>
            <!--<th class="text-right">{{ __('keywords.Assign')}}</th>-->
        </tr>
    </thead>
    <tbody>
           @if(count($ord)>0)
          @php $i=1; @endphp
          @foreach($ord as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$ords->delivery_unique_code}}</td>
            
            <td>{{$ords->name}}({{$ords->user_phone}})</td>
            <td> @if($ords->order_status == 'Confirmed'||$ords->order_status == 'confirmed'||$ords->order_status == 'Confirm'||$ords->order_status == 'confirm')
            <p style="color:orange !important">{{ __('keywords.Confirmed')}}</p>
            @endif
            @if($ords->order_status == 'Out_For_Delivery'||$ords->order_status == 'out_for_delivery'||$ords->order_status == 'delivery_out'||$ords->order_status == 'Delivery_out')
            <p style="color:yellowgreen !important">{{ __('keywords.Out For Delivery')}}</p>
            @endif
            @if($ords->order_status == 'completed'||$ords->order_status == 'Completed'||$ords->order_status == 'Complete'||$ords->order_status == 'complete')
            <p style="color:green !important">{{ __('keywords.Completed')}}</p>
            @endif
            </td>
            <td>{{$ords->delivery_date}} ( {{$ords->time_slot}} )</td>
            <td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$ords->cart_id}}">{{ __('keywords.Details')}}</button>
            <!-- <td>-->
            <!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$ords->order_id}}">{{ __('keywords.Assign')}}</button>-->
            <!--</td>-->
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
                        <td colspan="6">
                            <table class="table">
                            <tr>
                            <td valign="top" style="width:50%">
                            <strong> Delivery ID: </strong> {{$ords->delivery_unique_code}}
                            <br />
                            <strong>{{ __('keywords.Customer_name')}} : </strong>{{$ords->receiver_name}}<br/>
                            <strong>{{ __('keywords.Contact')}} : </strong>{{$ords->receiver_phone}}, @if($ords->user_phone != $ords->receiver_phone){{$ords->receiver_phone}}@endif <br/> 
                            <strong>  {{ __('keywords.Delivery_Date')}} : </strong>{{$ords->delivery_date}}
                            <br />
                            <strong>  {{ __('keywords.Time_Slot')}} : </strong>{{$ords->time_slot}}
                            <br />
                            </td>
                            <td  style="width:50%" align="right">
                            <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                            
                            <b>{{$ords->type}} :</b> {{$ords->building_villa}},{{$ords->street}},{{$ords->society}},<br>@if($ords->landmark !=NULL) {{$ords->landmark}},<br>@endif {{$ords->city}}<br>
                            {{$ords->pincode}}
                            </td>
                            </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                    <th>Order ID || Subscription ID</th>
                    <th>{{ __('keywords.Product_Name')}}</th>
                    <th>{{ __('keywords.Qty')}}</th>
                    <th>{{ __('keywords.Tax')}}</th>
                    <th>{{ __('keywords.Price')}}</th>
                    <th>{{ __('keywords.Total_Price')}}</th>
                    </tr>
                    @if(count($details)>0)
                    @php $i=1; @endphp
                    
                    <tr>             
                    <?php $total_price=0;?>  
                    @foreach($details as $detailss)
                    @if($detailss->delivery_unique_code==$ords->delivery_unique_code)
                    <td>{{$detailss->cart_id}} || {{$detailss->id}}</td>
                    <td><p><img style="width:25px;height:25px; border-radius:50%" src="{{url($detailss->varient_image)}}" alt="$detailss->product_name">  {{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p>
                    </td>
                    <?php $price=$detailss->price;
                    $total_price=$total_price+$price;?>
                    <td>{{$detailss->qty}}</td>
                    <td> @if($detailss->tx_per == 0 || $detailss->tx_per == NULL)0 @else {{$detailss->tx_per}}@endif % @if($detailss->tx_per != 0 && $detailss->tx_name != NULL)({{$detailss->tx_name}})@endif</td>
                    <td>
                    <p><span style="color:grey">{{number_format($detailss->price/$detailss->qty,2)}}</span></p>
                    </td>
                    <td> 
                    <p><span style="color:grey">{{number_format(($detailss->price),2)}}</span></p>
                    </td>
                    @endif
                    </tr>
                    @php $i++; @endphp
                    @endforeach
                    
                    <tr>
                    <td colspan="5" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                    <td  class="text-right" colspan="1">{{$total_price}}</td>
                    </tr>  
                    @else
                    <tr>
                    <td>{{ __('keywords.No_data_found')}}</td>
                    </tr>
                    @endif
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
</div>

                                
         @endforeach 


 <!--/////////dboy assign model//////////-->
@foreach($ord as $ords)
        <div class="modal fade" id="exampleModal1{{$ords->order_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        	<div class="modal-dialog" role="document">
        		<div class="modal-content">
        			<div class="modal-header">
        				<h5 class="modal-title" id="exampleModalLabel">{{ __('keywords.Delivery Boy')}} {{ __('keywords.Assign')}} (<b>{{$ords->cart_id}}</b>)</h5>
        					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
        						<span aria-hidden="true">&times;</span>
        					</button>
        			</div>
        			<!--//form-->
        			<form class="forms-sample" action="{{route('sto_dboy_assign', $ords->cart_id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
        			<div class="row">
        			  <div class="col-md-3" align="center"></div>  
                      <div class="col-md-6" align="center">
                        <div class="form-group">
                            
        		   	<select name="dboy_id" class="form-control">
        			    <option disabled selected>{{ __('keywords.Select')}} {{ __('keywords.Delivery Boy')}}</option>
        			    @foreach($nearbydboy as $nearbydboys)
        			    <option value="{{$nearbydboys->dboy_id}}">{{$nearbydboys->boy_name}}({{$nearbydboys->distance}}  {{ __('keywords.KM away')}}</option>
        			    @endforeach
        			</select>
        			</div>
        			<button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
        			</div>
        			</div>
        			  
                    <div class="clearfix"></div>
        			</form>
        			<!--//form-->
        		</div>
        	</div>
        </div>
 @endforeach
    @endsection
</div>