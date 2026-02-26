@extends('store.layout.app')
<link href="{{url('assets/select/styles/multiselect.css')}}" rel="stylesheet"/>
<script src="{{url('assets/select/scripts/multiselect.min.js')}}"></script>
<style>
/* example of setting the width for multiselect */
#testSelect1_multiSelect {
width: 100%;
}
.multiselect-wrapper .multiselect-list {
padding: 5px;
min-width: 91%;
position:inherit !important;
}

/*.btn{*/
/*height:27px !important;*/
/*}*/
.material-icons{
margin-top:0px !important;
margin-bottom:0px !important;
}

.collo {
overflow-y: hidden;
overflow-x: scroll;
-webkit-overflow-scrolling: touch;
}
.search_form{
padding-top:10px;
}
#modaldialogss {
    max-width: 650px;
    margin: 1.75rem auto;
}
</style>

@section ('content')
<div class="container-fluid">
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
<h4 class="card-title ">{{ __('keywords.Order')}} {{ __('keywords.List')}} ({{ __('keywords.Today')}})</h4>
</div>
    
<form class="forms-sample" id="fromtarget" action="{{route('storeassignedorders_mul_sub')}}" method="GET" enctype="multipart/form-data">
{{csrf_field()}}
<div class="card-body">

<div class="row">

<div class="col-md-4">
<div class="form-group">
<label class="bmd-label-floating">Select Time Slot</label><br>
<select id='time_slots' name="time_slots"  class="form-control" required>
<option value="">Select Time Slot </option>    
@foreach($timeslots_list as $timeslotslist)
<option value="{{$timeslotslist->time_slots}}">{{$timeslotslist->time_slots}}</option>
@endforeach
</select>
<span id="time_slots_error" style="display:none"><b style="color:red;">Please select time slot</b></span>

<script type="text/javascript">
document.getElementById('time_slots').value="{{@$time_slots}}";
</script>
</div>
</div>

<div class="col-md-8">
<div class="form-group">
<label class="bmd-label-floating">Select Customer & Address</label><br>
<select id='user_id' name="user_id"  class="form-control" >
<option value="">Select Customer </option>    
@foreach($users_list as $userslist)
<option value="{{$userslist->id}},{{$userslist->address_id}}">{{$userslist->name}} ( {{$userslist->building_villa}},{{$userslist->street}},{{$userslist->society}},{{$userslist->city}},{{$userslist->landmark}} )</option>
@endforeach
</select>
<script type="text/javascript">
document.getElementById('user_id').value="{{ !empty(Request::get('user_id')) ? Request::get('user_id') : '' }}";
</script>
</div>  
</div>  

<div class="col-md-12">
<div class="form-group">
<label class="bmd-label-floating">Select area</label><br>
<select id='testSelect1' name="society[]"  class="form-control" multiple required>
@foreach($store_area_list as $areas)
<option value="{{$areas->society_id}}" <?php if(!empty($society) > 0 ) { for($i=0;$i<count($society);$i++) { if($society[$i] == $areas->society_id) { ?> selected="selected" <?php }  } } ?> >{{$areas->society_name}}</option>
@endforeach
</select>
<span id="society_error" style="display:none"><b style="color:red;">Please select area</b></span>


</div>
</div>


 

</div>



<button type="button" onclick="myFunction()" class="btn btn-success">Search</button>
<a href="{{route('storeassignedorders_mul_sub')}}"  class="btn btn-danger">Cancel</a>
<div class="clearfix"></div>
</div>
</form>
    
<div class="container"> <br> 
<table id="datatableDefault" class="table text-nowrap w-100">
    
<?php if(!empty($society) && !empty($time_slots)) { 

if(count($ord)>0){
?>  
@foreach($ord as $ords)
<!--<a href="{{route('store_confirm_order_today',$ords->subscription_id)}}" data-toggle="modal" data-target="#exampleModalmultiple1{{$ords->order_id}}" rel="tooltip" class="btn btn-success">-->
<!--{{ __('keywords.Confirm/Assign')}}-->
<!--</a>-->
<button type="button" disabled class="btn btn-success">{{ __('keywords.Confirm/Assign')}}</button>

@break
@endforeach
<?php } else { ?>
<button type="button" disabled class="btn btn-success">{{ __('keywords.Confirm/Assign')}}</button>
<?php } } else { ?>
<button type="button" disabled class="btn btn-success">{{ __('keywords.Confirm/Assign')}}</button>
<?php } ?>


<?php 
$subscription_ids=array();
foreach($ord as $ords){
$subscription_ids[]=$ords->subscription_id;
}
$subscription_idss=implode(',',$subscription_ids);
?>

&nbsp;&nbsp;
<?php 
$user_ids=Request::get('user_id');
if(!empty($user_ids)){
?>
<a target="_blank" href="{{ENV('APP_URL')}}store/store/invoice_mul/{{$subscription_idss}}/{{$user_ids}}"  class="btn btn-success">
Invoice
</a>

<?php } else { ?>
<button type="button" disabled class="btn btn-success">Invoice</button>
<?php } ?>

    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>Select All<?php if(!empty($society) && !empty($time_slots)) { 
            if(count($ord)>0){
            ?><br><input type="checkbox" id="checkall" class="from-control checkboxid" onclick="toggle(this)"> <?php } } ?></th>
            <!--<th>Order ID || Subscription ID</th>-->
            <th>Delivery ID</th>
            <!--<th>Price</th>-->
            <th>Customer</th>
            <th>Status</th>
            <th>{{ __('keywords.Delivery_Date')}}</th>
            <th>{{ __('keywords.Delivery Boy')}}</th>
            <th>Order Details</th>
            <th>{{ __('keywords.Payment')}}</th>
            <th class="text-right">{{ __('keywords.Confirmation')}}</th>
            <th>{{ __('keywords.Reassign Dboy')}}</th>
            <th>{{ __('keywords.Invoice')}}</th>
        </tr>
    </thead>
    <tbody>
           @if(count($ord)>0)
          @php $i=1; @endphp
          @foreach($ord as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td><?php if(!empty($society) && !empty($time_slots)) { 
                if(count($ord)>0){
                ?><input onclick="checkboxcheck()" type="checkbox" id="ids" name="id" class="from-control checkboxids" value="{{$ords->subscription_id}}"> <?php } } ?> </td>
            <!--<td>{{$ords->cart_id}} || {{$ords->subscription_id}}</td>-->
           <?php
             $list  =   DB::table('store_orders')
             ->where('store_order_id',$ords->store_order_id)
             ->select('price','qty')
             ->first();
           ?>
            <td>{{$ords->delivery_unique_code}}</td>
            <!--<td>{{number_format($list->price,2)}}</td>-->
            <td>{{$ords->name}}({{$ords->user_phone}})</td>
            @if($ords->order_status == "Pending" || $ords->order_status == "pending")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">Pending</b></p></td>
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
            <td>{{$ords->delivery_date}} ({{$ords->time_slot}})</td>
            @if($ords->boy_name!= NULL)
            <td>{{$ords->boy_name}}<p style="font-size:14px">({{$ords->boy_phone}})</p></td>
            @else
            <td>{{ __('keywords.Order Not confirmed yet')}}</td>
            @endif
            <td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$ords->store_order_id}}{{$ords->cart_id}}">Details</button></td>
            @if($ords->payment_status == 'success' || $ords->payment_status == 'Success')
            <td>@if($ords->si_order == 'yes') 
               Card Payment
               @else
               {{$ords->payment_method}}
               @endif
                | 
                @if($ords->si_order == 'yes') 
                @if($ords->si_payment_flag == 'yes')
                {{ __('keywords.Paid')}} 
                @else
                Unpaid
                @endif
                @else
                {{ __('keywords.Paid')}}
                @endif
                </td>
            @endif
            @if($ords->payment_status == 'failed' || $ords->payment_status == 'Failed')
            <td>{{$ords->payment_method}} | {{ __('keywords.Failed')}} </td>
            @endif
            @if($ords->payment_status == 'cod' || $ords->payment_status == 'COD' || $ords->payment_status == 'Cod')
            <td>{{ __('keywords.Cash on Delivery')}}</td>
            @endif
            <td class="td-actions text-right">
            @if($ords->order_status == 'Pending')
            
            @if($ords->si_payment_flag == 'yes' && $ords->si_order == 'yes')
            <a href="{{route('store_confirm_order_today',$ords->subscription_id)}}" data-toggle="modal" data-target="#exampleModal1{{$ords->store_order_id}}{{$ords->order_id}}" rel="tooltip" class="btn btn-success">
            {{ __('keywords.Confirm/Assign')}}
            </a>
            @endif
            
            @if($ords->payment_method == 'wallet' && $ords->si_order == 'no')
            <a href="{{route('store_confirm_order_today',$ords->subscription_id)}}" data-toggle="modal" data-target="#exampleModal1{{$ords->store_order_id}}{{$ords->order_id}}" rel="tooltip" class="btn btn-success">
            {{ __('keywords.Confirm/Assign')}}
            </a>
            @endif
            <!--<a href="{{route('store_reject_order' , $ords->cart_id)}}" rel="tooltip" class="btn btn-danger">
            Reject
            </a>-->
            
            
            @endif
            
            @if($ords->order_status == 'Confirmed'||$ords->order_status == 'confirmed'||$ords->order_status == 'Confirm'||$ords->order_status == 'confirm')
            <p style="color:orange !important">{{ __('keywords.Confirmed')}}</p>
            @endif
            @if($ords->order_status == 'Out_For_Delivery'||$ords->order_status == 'out_for_delivery'||$ords->order_status == 'delivery_out'||$ords->order_status == 'Delivery_out')
            <p style="color:yellowgreen !important">{{ __('keywords.Out For Delivery')}}</p>
            @endif
            @if($ords->order_status == 'completed'||$ords->order_status == 'Completed'||$ords->order_status == 'Complete'||$ords->order_status == 'complete')
            <p style="color:green !important">{{ __('keywords.Completed')}}</p>
            @endif
            </td>
            <td>
            @if($ords->order_status == 'Confirmed'||$ords->order_status == 'confirmed'||$ords->order_status == 'Confirm'||$ords->order_status == 'confirm')
            <a href="{{route('store_confirm_order_today', $ords->subscription_id)}}" data-toggle="modal" data-target="#exampleModal1{{$ords->store_order_id}}{{$ords->order_id}}" rel="tooltip" class="btn btn-success">
            {{ __('keywords.ReAssign Dboy')}}
            </a>
            @else
            <p>Order Not confirmed yet</p>
            @endif
            </td>
            <td><a target="_blank" rel="noopener noreferrer" style="margin-right: 10px; !important" href="{{ENV('APP_URL')}}store/store/invoice_today/{{$ords->delivery_unique_code}}/{{$ords->store_order_id}}/{{$ords->delivery_date}}" class="btn btn-success">
            Invoice
            </a>&nbsp; &nbsp;<a target="_blank" rel="noopener noreferrer"  href="{{ENV('APP_URL')}}store/store/invoice_today/a4/{{$ords->delivery_unique_code}}/{{$ords->store_order_id}}/{{$ords->delivery_date}}" class="btn btn-success">
            A4 Invoice
            </a></td>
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
<div>
</div>


<!--/////////details model//////////-->
<!--/////////details model//////////-->
@foreach($ord as $ords)
 <div id="printThis">
<div class="modal fade" id="exampleModal1{{$ords->store_order_id}}{{$ords->cart_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="container">
     
    	<div class="modal-dialog" id="modaldialogss" role="document">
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
                        <td colspan="7">
                            <table class="table">
                                <tr>
                                    <td valign="top" style="width:50%">
                                    <strong> Delivery ID : </strong> {{$ords->delivery_unique_code}}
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
                                      
                                        <b>{{$ords->type}} :</b> {{$ords->building_villa}},{{$ords->street}},{{$ords->society}},<br>@if($ords->landmark !=NULL) {{$ords->landmark}},<br>@endif {{$ords->city}}<br>
                                          {{$ords->pincode}}
                                     </td>
                                  
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <th>Order ID || Subscription ID</th>
                         <th>Barcode</th>
                        <th>{{ __('keywords.Product_Name')}}</th>
                        <th>{{ __('keywords.Qty')}}</th>
                        <th>{{ __('keywords.Tax')}}  </th>
                        <th>{{ __('keywords.Price')}}</th>
                        <th>{{ __('keywords.Total_Price')}}</th>
                    </tr>
                     <?php 
                    //   $detailsnew  =   DB::table('orders')
    	               // ->join('store_orders', 'orders.cart_id', '=', 'store_orders.order_cart_id') 
    	               ////->where('orders.store_id',$store->id)
    	               //->where('store_orders.store_order_id',$ords->storeorderid)
    	               //->where('store_orders.store_approval',1)
    	               //->where('orders.is_subscription','=',1)
    	               //->get();  
                    // ?>
                    @if(count($details)>0)
                            @php $i=1; @endphp
                                      
                          <tr>
                        <?php $total_price=0;?>                   
                        @foreach($details as $detailss)
                         @if($detailss->delivery_unique_code==$ords->delivery_unique_code)
                        <td>{{$detailss->cart_id}} || {{$detailss->id}}</td>
                        <td>{{$detailss->ean}}</td>
                        <td><p><img style="width:25px;height:25px; border-radius:50%" src="{{url($detailss->varient_image)}}" alt="$detailss->product_name">  {{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p>
                        </td>
                        <td>{{$detailss->qty}}</td>
                        <td> @if($detailss->tx_per == 0 || $detailss->tx_per == NULL)0 @else {{$detailss->tx_per}}@endif % @if($detailss->tx_per != 0 && $detailss->tx_name != NULL)({{$detailss->tx_name}})@endif</td>
                        <td>
                        <p><span style="color:grey">{{number_format($detailss->price/$detailss->qty,2)}}</span></p>
                        </td>
                        <td> <?php $price=$detailss->price;
                                   $total_price=$total_price+$price;?>
                        <p><span style="color:grey">{{number_format($detailss->price,2)}}</span></p>
                        </td>
    		          	  @endif
                         </tr>
                            @php $i++; @endphp
                            @endforeach
                        <tr>
                        <td colspan="6" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                        <td  class="text-right" colspan="1">{{$total_price}}</td>
                        </tr>    

                          @else
                            <tr>
                              <td>{{ __('keywords.No_data_found')}}</td>
                            </tr>
                                  @endif
                   <?php //echo "<pre>"; print_r($details);?>
                   @foreach($details as $detailss)
                    @if($detailss->delivery_unique_code==$ords->delivery_unique_code)
                          @if($detailss->delivery_unique_code==$ords->delivery_unique_code)
                            <!--<tr>
                                <td colspan="5" class="text-right"><strong class="pull-right">{{ __('keywords.Products_Price')}} : </strong></td>
                                 <td  class="text-right" colspan="1">
                                    <strong>{{number_format($detailss->price,2)}}</strong>
                                  
                                </td>
                            </tr><tr>
                                <td colspan="5"  class="text-right"><strong class="pull-right">{{ __('keywords.Delivery_Charge')}} : </strong></td>
                                 <td  class="text-right"  colspan="1">
                                    <strong>0.00</strong>
                                </td>
                            </tr>-->
                           
                            <!--<tr>
                                <td colspan="5" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                                <td  class="text-right" colspan="1"></td>
                            </tr>-->
                        @endif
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
</div>

                                
         @endforeach 
<!--/////////dboy assign model//////////-->

@foreach($ord as $ords)
        <div class="modal fade" id="exampleModal1{{$ords->store_order_id}}{{$ords->order_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        	<div class="modal-dialog" role="document">
        		<div class="modal-content">
        			<div class="modal-header">
        				<h5 class="modal-title" id="exampleModalLabel">{{ __('keywords.Delivery Boy')}} {{ __('keywords.Assign')}} </h5>
        					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
        						<span aria-hidden="true">&times;</span>
        					</button>
        			</div>
        			<!--//form-->
        			<form class="forms-sample" action="{{route('store_reassign_order_today', $ords->delivery_unique_code)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
        			<div class="row">
        			  <div class="col-md-3" align="center"></div>  
                      <div class="col-md-6" align="center">
                        <div class="form-group">
        		     	<select name="dboy_id" class="form-control" required>
        			    <option disabled selected>{{ __('keywords.Select')}} {{ __('keywords.Delivery Boy')}}</option>
        			    @foreach($nearbydboy as $nearbydboys)
        			     <option value="{{$nearbydboys->dboy_id}}">{{$nearbydboys->boy_name}}({{$nearbydboys->distance}} KM away)</option>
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
 
 
 
 
 <!--/////////dboy assign model mutiple Order//////////-->

 
 @foreach($ord as $ords)
        <div class="modal fade" id="exampleModalmultiple1{{$ords->order_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        	<div class="modal-dialog" role="document">
        		<div class="modal-content">
        			<div class="modal-header">
        				<h5 class="modal-title" id="exampleModalLabel">{{ __('keywords.Delivery Boy')}} {{ __('keywords.Assign')}} </h5>
        					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
        						<span aria-hidden="true">&times;</span>
        					</button>
        			</div>
        			<!--//form-->
        			<form class="forms-sample" action="{{route('store_reassign_order_today_mutiple', $ords->delivery_unique_code)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
        			<div class="row">
        			  <div class="col-md-3" align="center"></div>  
                      <div class="col-md-6" align="center">
                        <div class="form-group">
        		     	<select name="dboy_id" class="form-control" required>
        			    <option disabled selected>{{ __('keywords.Select')}} {{ __('keywords.Delivery Boy')}}</option>
        			    @foreach($nearbydboy as $nearbydboys)
        			     <option value="{{$nearbydboys->dboy_id}}">{{$nearbydboys->boy_name}}({{$nearbydboys->distance}} KM away)</option>
        			    @endforeach
        			</select>
        			</div>
        			<input type="hidden" id="subscription_list" name="subscription_list">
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
 
<script>
$(document).ready( function () {
$('#myTable').DataTable();
} );
</script>
<!-- check all  -->

<script>
function toggle(source) {
  var checkBox = document.getElementById("checkall");
  if (checkBox.checked == true){
  $('#vefiy_check').prop('disabled', false);
  }else
  {
    $('#vefiy_check').prop('disabled', true);
  }
  
  checkboxes = document.getElementsByName('id');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
  
var array = []
var checkboxes = document.querySelectorAll('input[type=checkbox]:checked')

for (var i = 0; i < checkboxes.length; i++) {
array.push(checkboxes[i].value);
}
document.getElementById("subscription_list").value=array;
}


function checkboxcheck()
{
  checkboxes = document.getElementsByName('id');
  for(var i=0, n=checkboxes.length;i<n;i++) {
  if (checkboxes[i].checked == true){
  $('#vefiy_check').prop('disabled', false);
//   return false;
  }else
  {
    $('#vefiy_check').prop('disabled', true);
  }
  }
  
var array = []
var checkboxes = document.querySelectorAll('input[type=checkbox]:checked')

for (var i = 0; i < checkboxes.length; i++) {
array.push(checkboxes[i].value);
}


document.getElementById("subscription_list").value=array;

}


document.multiselect('#testSelect1')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});

function enable() {
document.multiselect('#testSelect1').setIsEnabled(true);
}

function disable() {
document.multiselect('#testSelect1').setIsEnabled(false);
}


function myFunction()
{
var time_slots= $("#time_slots").val();
var selected = $("#testSelect1 :selected").map((_, e) => e.value).get();


if(time_slots == '')
{
$("#time_slots_error").attr("style", "display:block"); 
}else if(selected == '')
{
$("#time_slots_error").attr("style", "display:none"); 
$("#society_error").attr("style", "display:block"); 
}else
{
$("#time_slots_error").attr("style", "display:none"); 
$("#society_error").attr("style", "display:none"); 
 $("#fromtarget" ).submit();

}
}
</script>


@endsection
</div>