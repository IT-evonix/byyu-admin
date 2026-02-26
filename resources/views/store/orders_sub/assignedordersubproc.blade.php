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
<h4 class="card-title ">{{ __('keywords.Order')}} {{ __('keywords.List')}} (Processing)</h4>
</div>
    

<br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
               <form action="{{route('storeassignedproorders_mul_sub')}}" method="get" >
                        <div class="form-row">
                            <div class="col-lg-3">
                            <lable>Order ID/User Name/Barcode:</lable>
                            <input type="text" value="{{ !empty(Request::get('search_orderid')) ? Request::get('search_orderid') : '' }}" name="search_orderid" aria-controls="editable-sample" class="form-control medium" placeholder="Order Id/User Name/Barcode"/>
                            </div>     
                            <div class="col-lg-2">
                            <lable>Product Name:</lable>
                            <input type="text" value="{{ !empty(Request::get('search_productname')) ? Request::get('search_productname') : '' }}" name="search_productname" aria-controls="editable-sample" class="form-control medium" placeholder="Product Name"/>
                            </div>  
                            <div class="col-lg-3">
                                <lable>Delivery Date:</lable>
                                <input type="date" value="{{ !empty(Request::get('search_order_date')) ? Request::get('search_order_date') : '' }}" name="search_order_date" aria-controls="editable-sample" class="form-control medium" placeholder="Search Order Id"/>
                            </div>
                            
                            <div class="col-lg-4">
                                <lable>Select Slot:</lable>
                                <select class="form-control medium" name="time_slots" id="time_slots">
                                <option value="">Select Slot</option> 
                                @foreach($timeslots_list as $timeslotslist)
                                <option value="{{$timeslotslist->time_slots}}">{{$timeslotslist->time_slots}}</option>
                                @endforeach    
                                </select>
                                <script>
                                    document.getElementById("time_slots").value="{{ !empty(Request::get('time_slots')) ? Request::get('time_slots') : '' }}";
                                </script>
                            </div>
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <a href="{{route('storeassignedproorders_mul_sub')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                             </div>
                             </div>
                        </form> 
</div>
</div>
</div>    
<div class="container"> <br> 
<table id="datatableDefault" class="table text-nowrap w-100">
    
<!--<button type="button" disabled class="btn btn-success">Process Product</button>-->
<a href="" data-toggle="modal" data-target="#productProcessModal" rel="tooltip" class="btn btn-success">
Process Product
</a>

    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th width="2%">Select All<br><input type="checkbox" id="checkall" class="from-control checkboxid" onclick="toggle(this)"> </th>
            <th>ORDER ID</th>
            <th width="10%">Product Name</th>
            <th>{{ __('keywords.Delivery_Date')}}</th>
            <th>Processing Status</th>
            <th>Order Status</th>
            <th>Barcode</th>
            <th>{{ __('keywords.User')}}</th>
            <th>Order price</th>
            <th>{{ __('keywords.Delivery Boy')}}</th>
            <!--<th>{{ __('keywords.Cart Products')}}</th>-->
            <th>{{ __('keywords.Payment')}}</th>
            
            <th>Delivery Time</th>
            <!--<th>{{ __('keywords.Reassign Dboy')}}</th>-->
            <!--<th>{{ __('keywords.Invoice')}}</th>-->
        </tr>
    </thead>
    <tbody>
           @if(count($ord)>0)
          @php $i=1; @endphp
          @foreach($ord as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td width="2%">
                 @if($ords->processing_product == 0)
                <input onclick="checkboxcheck()" type="checkbox" id="ids" name="id" class="from-control checkboxids" value="{{$ords->subscription_id}}">
                @endif
                </td>
            <td>{{$ords->cart_id}} </td>
           
            <td>{{$ords->product_name}}</td>
             <td>{{$ords->delivery_date}} </td>
            <td>
                @if($ords->processing_product == 1)
                <span style="color:green">Marked as Processed</span>
                @else
                -
                @endif
            </td>
            
            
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
             @if($ords->order_status=="pause" || $ords->order_status=="Pause")
            <td><p><span class="dot" style="color:#2dccff"></span><b style="color:#2dccff">Pause</b></p></td>
            @endif
            <td>{{$ords->ean}} </td>
            
            <td>{{$ords->name}}({{$ords->user_phone}})</td>
            <!--<td>{{number_format($ords->total_price,2)}}</td>-->
            <td>{{number_format($ords->price,2)}}</td>
            @if($ords->boy_name!= NULL)
            <td>{{$ords->boy_name}}<p style="font-size:14px">({{$ords->boy_phone}})</p></td>
            @else
            <td>{{ __('keywords.Order Not confirmed yet')}}</td>
            @endif
            <!--<td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$ords->cart_id}}">Details</button></td>-->
            @if($ords->payment_status == 'success' || $ords->payment_status == 'Success')
           <td>@if($ords->si_order == 'yes') 
            Card Payment
            @else
            {{$ords->payment_method}}
            @endif
            | 
            @if($ords->si_payment_flag == 'yes')
            {{ __('keywords.Paid')}} 
            @else
            Unpaid
            @endif</td>
            @endif
            @if($ords->payment_status == 'failed' || $ords->payment_status == 'Failed')
            <td>{{$ords->payment_method}} | {{ __('keywords.Failed')}} </td>
            @endif
            @if($ords->payment_status == 'cod' || $ords->payment_status == 'COD' || $ords->payment_status == 'Cod')
            <td>{{ __('keywords.Cash on Delivery')}}</td>
            @endif

            <td>({{$ords->time_slot}})</td>
            
    <!--        <td>-->
    <!--            @if($ords->order_status == 'Confirmed'||$ords->order_status == 'confirmed'||$ords->order_status == 'Confirm'||$ords->order_status == 'confirm')-->
    <!--             <a href="{{route('store_confirm_order_today', $ords->subscription_id)}}" data-toggle="modal" data-target="#exampleModal1{{$ords->order_id}}" rel="tooltip" class="btn btn-success">-->
    <!--            {{ __('keywords.ReAssign Dboy')}}-->
    <!--            </a>-->
    <!--         @else-->
			 <!--<p>Order Not confirmed yet</p>-->
    <!--          @endif-->
    <!--        </td>-->
            <!--<td><a target="_blank" rel="noopener noreferrer" style="margin-right: 10px; !important" href="{{route('invoice', $ords->cart_id)}}" class="btn btn-success">-->
            <!--  Invoice-->
            <!--    </a>&nbsp; &nbsp;<a target="_blank" rel="noopener noreferrer"  href="{{route('a4invoice', $ords->cart_id)}}" class="btn btn-success">-->
            <!--   A4 Invoice-->
            <!--    </a></td>-->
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
<div>
</div>
<br><br><br>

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
                                    <strong>  {{ __('keywords.Delivery_Date')}} : </strong>{{$ords->delivery_date}}
                                    <br />
                                    <strong>  {{ __('keywords.Time_Slot')}} : </strong>{{$ords->time_slot}}
                                    <br />
                                    </td>
                                    <td  style="width:50%" align="right">
                                        <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                                      
                                        <b>{{$ords->type}} :</b> {{$ords->house_no}},{{$ords->society}},<br>@if($ords->landmark !=NULL) {{$ords->landmark}},<br>@endif {{$ords->city}},{{$ords->state}},<br>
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
                        <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Products_Price')}} : </strong></td>
                         <td  class="text-right" colspan="1">
                            <strong>{{number_format($ords->price_without_delivery,2)}}</strong>
                        </td>
                    </tr><tr>
                        <td colspan="4"  class="text-right"><strong class="pull-right">{{ __('keywords.Delivery_Charge')}} : </strong></td>
                         <td  class="text-right"  colspan="1">
                            <strong >+{{number_format($ords->delivery_charge,2)}}</strong>
                        </td>
                    </tr>@if($ords->paid_by_wallet > 0)
                    <tr>    
                        <td colspan="4"  class="text-right"><strong class="pull-right">Paid By Wallet : </strong></td>
                         <td  class="text-right" colspan="1">
                            <strong>-{{number_format($ords->paid_by_wallet,2)}}</strong>
                        </td>
                    </tr>@endif
                    @if($ords->coupon_discount > 0)
                    <tr>    
                        <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Coupon_Discount')}} : </strong></td>
                         <td  class="text-right" colspan="1">
                            <strong class="">-{{number_format($ords->coupon_discount,2)}}</strong>
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Net_Total(Payable)')}}:</strong></td>
                        <td  class="text-right" colspan="1">{{number_format($ords->rem_price,2)}}</td>
                    </tr>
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
        				<h5 class="modal-title" id="exampleModalLabel">{{ __('keywords.Delivery Boy')}} {{ __('keywords.Assign')}} </h5>
        					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
        						<span aria-hidden="true">&times;</span>
        					</button>
        			</div>
        			<!--//form-->
        			<form class="forms-sample" action="{{route('store_reassign_order_today', $ords->subscription_id)}}" method="post" enctype="multipart/form-data">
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
 
         <div class="modal fade" id="productProcessModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        	<div class="modal-dialog" role="document">
        		<div class="modal-content">
        			<div class="modal-header">
        				<h5 class="modal-title" id="exampleModalLabel">Are you sure want to process this Products?</h5>
        					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
        						<span aria-hidden="true">&times;</span>
        					</button>
        			</div>
        			<!--//form-->
        			<form class="forms-sample" action="{{route('store_processing_product')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
        			<div class="row">
        			  <div class="col-md-3" align="center"></div>  
                      <div class="col-md-6" align="center">
                
        			<input type="hidden" id="subscription_list" name="subscription_list">
        			<div class="modal-footer">
        			    <center>
        			    <button type="submit" class="btn btn-primary ">{{ __('keywords.Yes')}}</button>
        			    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
        			    </center>
        			 </div>
        			</div>
        			</div>
        			  
                    <div class="clearfix"></div>
        			</form>
        			<!--//form-->
        		</div>
        	</div>
        </div>
 
 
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
        			<form class="forms-sample" action="{{route('store_reassign_order_today_mutiple', $ords->subscription_id)}}" method="post" enctype="multipart/form-data">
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