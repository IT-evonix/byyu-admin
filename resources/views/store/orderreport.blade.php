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
<h4 class="card-title ">{{ __('keywords.Order')}} Report</h4>
</div>
    

<br>
<div class="container-fluid">
 <div class="row">
<!--<div class="col-lg-12">-->
<!--               <form action="{{route('orderreportexport')}}" method="post" >-->
<!--                    @csrf-->
<!--                        <div class="form-row">-->
                        
<!--                           <div class="col-lg-2">-->
<!--                                <lable>From Date:</lable>-->
<!--                                <input type="date" value="" name="search_from_date" aria-controls="editable-sample" class="form-control medium" placeholder="Search Order Id" required/>-->
<!--                            </div> -->
<!--                            <div class="col-lg-2">-->
<!--                                <lable>To Date:</lable>-->
<!--                                <input type="date" value="" name="search_to_date" aria-controls="editable-sample" class="form-control medium" placeholder="Search Order Id" required/>-->
<!--                            </div>-->
<!--                             <div class="col-lg-2">-->
<!--                                <lable>Brand:</lable>-->
<!--                                <select class="form-control medium" name="search_to_brand">-->
<!--                                    <option value="">Select Brand</option>-->
<!--                                    @foreach($brands as $brand)-->
<!--                                    <option value="{{$brand->title}}" >-->
<!--                                        {{$brand->title}}-->
<!--                                    </option>-->
<!--                                    @endforeach-->
<!--                                </select>-->
<!--                            </div>-->
<!--                             <div class="form-group col-md-2 noBottomMargin">-->
<!--                                 <br>-->
                                 <!--<input type="submit" name="submit" value="Search" class="btn btn-primary form-control">-->
<!--                                <input type="submit" name="submit" value="Export" class="btn btn-success form-control">-->
<!--                             </div>-->
<!--                            <div class="form-group col-md-2 noBottomMargin">-->
<!--                                <br>-->
<!--                                <a href="{{route('orderreport')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>-->
<!--                             </div>-->
<!--                             </div>-->
<!--                        </form> -->
<!--</div>-->
<hr>
<?php
$date = date('Y-m-d');
$day = 1;
$day1 = 2;
$next_date = date('Y-m-d', strtotime($date.' + '.$day.' days'));
$afternext_date = date('Y-m-d', strtotime($date.' + '.$day1.' days'));
?>
<div class="col-lg-12">
               <form action="{{route('orderreport')}}" method="get" >
                    @csrf
                        <div class="form-row">
                        
                           <div class="col-lg-2">
                                <lable>From Date:</lable>
                                <input id="search_from_date" type="date" value="{{ !empty(Request::get('search_from_date')) ? Request::get('search_from_date') : $next_date }}" name="search_from_date" aria-controls="editable-sample" class="form-control medium" placeholder="Search Order Id" required/>
                            </div> 
                            <div class="col-lg-2">
                                <lable>To Date:</lable>
                                <input id="search_to_date" type="date" value="{{ !empty(Request::get('search_to_date')) ? Request::get('search_to_date') : $afternext_date }}" name="search_to_date" aria-controls="editable-sample" class="form-control medium" placeholder="Search Order Id"required />
                            </div>      
                            <!--<div class="col-lg-2">-->
                            <!--    <lable>Product Name:</lable>-->
                            <!--    <input type="text" value="{{ !empty(Request::get('search_to_product')) ? Request::get('search_to_product') : '' }}" name="search_to_product" aria-controls="editable-sample" class="form-control medium" placeholder="Product Name" />-->
                            <!--</div>  -->
                            <div class="col-lg-2">
                                <lable>Brand:</lable>
                                <select class="form-control medium" name="search_to_brand" id="search_to_brand" >
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                    <option value="{{$brand->title}}" {{ $brand->title == Request::get('search_to_brand') ? "Selected" : "" }}>
                                        {{$brand->title}}
                                    </option>
                                    @endforeach
                                </select>
                            </div> 
                            
                            <div class="col-lg-2">
                                <lable>Time Slot:</lable>
                                <select class="form-control medium" name="search_to_timeslot" id="search_to_timeslot">
                                    <option value="">Select Time Slot</option>
                                    @foreach($timeslot as $time)
                                    <option value="{{$time->time_slots}}" {{ $time->time_slots == Request::get('search_to_timeslot') ? "Selected" : "" }}>
                                        {{$time->time_slots}}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                          
                             <div class="form-group col-md-1 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>    
                             <div class="form-group col-md-1 noBottomMargin">
                                 <!--<button id="exportdata1" class="btn btn-success form-control" type="submit" style="margin-top:20px">Export </button>-->
                                 <input type="submit" name="submit" value="Export" class="btn btn-success form-control" style="margin-top:20px">
                             </div>
                            <div class="form-group col-md-1 noBottomMargin">
                                <br>
                                <a href="{{route('orderreport')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                             </div>
                             </div>
                        </form> 
</div>
</div>
</div>    
<div class="container"> <br> 
<table id="datatableDefault1" class="table text-nowrap w-100">
    
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <!--<th>ORDER ID</th>-->
            <th>Barcode</th>
            <th>Product Name</th>
          
            
            <th width="10%">Qty</th>
            <th>{{ __('keywords.Delivery_Date')}}</th>
              <th>Unit</th>
            <!--<th>Time Slot</th>-->
            <th width="10%">Customer</th>
    <!--        <th>{{ __('keywords.User')}}</th>-->
    <!--          <th>Order price</th>-->
			 <!--<th>{{ __('keywords.Delivery Boy')}}</th>-->
            <!--<th>{{ __('keywords.Cart Products')}}</th>-->
    <!--        <th>{{ __('keywords.Payment')}}</th>-->
           
    <!--        <th>Delivery Time</th>-->
    <!--        <th>Quantity</th>-->
    <!--        <th>Unit</th>-->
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
            <!--<td>{{$ords->order_cart_id}} </td>-->
            <?php
            $barcode = DB::table('product')
            ->join('product_varient','product.product_id','=','product_varient.product_id')
            ->where('product_varient.varient_id','like', '%'.$ords->varient_id.'%')
            ->select('product_varient.ean','product.product_name')
            ->first();
            ?>
           <td>{{@$barcode->ean}}</td>
            <td>{{$ords->product_name}} </td>
           
           
            <td>{{$ords->sum_of_qty}}</td>
            
             <td>{{$ords->delivery_date}} ({{$ords->time_slot}})</td>
              <td>{{$ords->quantity}} {{$ords->unit}}</td>
             <!--<td>{{$ords->time_slot}}</td>-->
              <td>{{$ords->total_count}}</td>
          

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




 
 


 
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
 
<script>
// $(document).ready( function () {
// $('#myTable').DataTable();
// } );

$(document).ready( function () {
$('#exportdata').click(function() {
    alert();
     //e.preventDefault();
    var fromdate = $('#search_from_date').val();
    var todate = $('#search_to_date').val();
    var brand = $('#search_to_brand').val();
      $.ajax({
           url: "{{route('orderreportexport')}}",
           method: "POST",
           data: {fromdate: fromdate,todate: todate, brand: brand, _token: '{{csrf_token()}}' },
           dataType: 'json',
          success: function (result)
          {
              alert(result);
          }
       })
});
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