@extends('store.layout.app')
<link href="{{url('assets/select/styles/multiselect.css')}}" rel="stylesheet"/>
<script src="{{url('assets/select/scripts/multiselect.min.js')}}"></script>
<style>
#testSelect1_multiSelect {
width: 100%;
}

#testSelect1ss{
    padding-top:18px !important;
}
    @media screen {
  #printSection {
      display: none;
  }
}
input.btn.btn-info.form-control {
    width: 40%;
    color: white !important;
    padding: 0px !important;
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
      <h4 class="card-title ">{{$title}} </h4>
    </div>
<br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
               <form action="{{route('pending_orders_report')}}" method="get" >
                        <div class="form-row">
                            
                            <div class="col-lg-6">
                            <lable>Order ID/Customer Name/Delivery ID/Barcode:</lable>
                            <!--<input type="hidden" value="{{$orders_status}}" id="orders_status" name="orders_status">-->
                            <input type="text" value="{{ !empty(Request::get('search_orderid')) ? Request::get('search_orderid') : '' }}" name="search_orderid" id="search_orderid" aria-controls="editable-sample" class="form-control medium" placeholder="Order ID/Customer Name/Delivery ID/Barcode"/>
                            </div>
                            <br><br><br><br>
                            
                            <div class="col-lg-3">
                                <lable>Delivery From Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('from_order_date')) ? Request::get('from_order_date') : '' }}" name="from_order_date"  id="from_order_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            <div class="col-lg-3">
                                <lable>Delivery To Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('to_order_date')) ? Request::get('to_order_date') : '' }}" name="to_order_date" id="to_order_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            
                            <br><br><br><br>
                            <div class="col-lg-3">
                                <lable>Order From Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('from_orders_date')) ? Request::get('from_orders_date') : '' }}" name="from_orders_date"  id="from_orders_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            <div class="col-lg-3">
                                <lable>Order To Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('to_orders_date')) ? Request::get('to_orders_date') : '' }}" name="to_orders_date" id="to_orders_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            
                            <div class="col-lg-6">
                            </div>    
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <?php $orders_statuss="orders_status=".$orders_status;?>
                                
                                
                                @if($orders_status == 'Pending')
                                <a href="{{route('pending_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Confirmed')
                                <a href="{{route('ongoing_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Out_For_Delivery')
                                <a href="{{route('out_for_delivery_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Completed')
                                <a href="{{route('completed_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Missed')
                                <a href="{{route('missed_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'All')
                                <a href="{{route('all_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @elseif($orders_status == 'Pause')
                                <a href="{{route('pause_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @else
                                <a href="{{route('cancelled_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                                @endif
                             </div>
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="Export" value="Export All" class="btn btn-success form-control">
                             </div>
                             </div>
                        </form> 
                        
        <!--<a type="button" class="btn btn-success" onclick=export_all_reports();>Export All</a>-->

</div>
</div>
</div>
<div class="container"> <br> 
<table id="datatableDefault" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
        <tr>
        <th class="text-center">#</th>
        <th>ORDER ID || Subscription ID</th>
        <th>DELIVERY ID</th>
        <th>Price</th>
        <th>Customer</th>
        </tr>
    </thead>
    <tbody>
        
        <?php echo count($ord);?>
        @if(count($ord)>0)
        @php $i=1; @endphp
        @foreach($ord as $ords)
        <tr>
        <td class="text-center">{{$i}}</td>
        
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


<?php 
$search_orderid=Request::get('search_orderid');
$time_slots=Request::get('time_slots');
$from_order_date=Request::get('from_order_date');
$to_order_date=Request::get('to_order_date');
$from_orders_date=Request::get('from_orders_date');
$to_orders_date=Request::get('to_orders_date');
$society=Request::get('society');

if(!empty($orders_status) || !empty($society) || !empty($time_slots) ||  !empty($from_order_date) || !empty($to_order_date) || !empty($search_orderid) || !empty($from_orders_date) || !empty($to_orders_date))
{
    
?>
@if ($ord->lastPage() > 1)
<?php  
$str_pre=$ord->url($ord->currentPage()-1);
$str_pre1=explode("?",$str_pre);
$search_pre=$str_pre1[0]."?".$str_pre1[1].'&orders_status='.$orders_status.'&search_orderid='.$search_orderid.'&time_slots='.$time_slots.'&from_order_date='.$from_order_date.'&to_order_date='.$to_order_date.'&from_orders_date='.$from_orders_date.'&to_orders_date='.$to_orders_date.'&submit=Search';
?>

<?php  
$str_nxt=$ord->url($ord->currentPage()+1);
$str_nxt1=explode("?",$str_nxt);
$search_nxt=$str_nxt1[0]."?".$str_nxt1[1].'&orders_status='.$orders_status.'&search_orderid='.$search_orderid.'&time_slots='.$time_slots.'&from_order_date='.$from_order_date.'&to_order_date='.$to_order_date.'&from_orders_date='.$from_orders_date.'&to_orders_date='.$to_orders_date.'&submit=Search';
?>
<nav aria-label="Page navigation example">
<ul class="pagination">
<li class="page-item {{ ($ord->currentPage() == 1) ? ' disabled' : '' }}">
<a class="page-link" href="{{$search_pre}}" aria-label="Previous">
<span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span>
</a>
</li>
@for ($i = 1; $i <= $ord->lastPage(); $i++)
<?php 
$str=$ord->url($i);
$str1=explode("?",$str);
$search=$str1[0]."?".$str1[1].'&orders_status='.$orders_status.'&search_orderid='.$search_orderid.'&time_slots='.$time_slots.'&from_order_date='.$from_order_date.'&to_order_date='.$to_order_date.'&from_orders_date='.$from_orders_date.'&to_orders_date='.$to_orders_date.'&submit=Search';
?>
<?php 
$pagess=@$_GET['page'];
?>
@if($pagess > 7)

@if($i == 1 || $i == 2)
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else

@if(($pagess-4) < $i  && ($pagess+3) >= $i )
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else

@if($i == 3)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif

@if(($ord->lastPage()-2) == $i)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif

@if(($ord->lastPage()-1) <= $i)
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@endif

@endif

@endif

@else
@if($i <= 10 && $pagess <= 10)
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else
@if(($ord->lastPage()-2) == $i)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif
@if(($ord->lastPage()-1) <= $i)
<li class="page-item {{ ($ord->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@endif
@endif     
@endif
@endfor
<li class="page-item {{ ($ord->currentPage() == $ord->lastPage()) ? ' disabled' : '' }}">
<a class="page-link" href="{{$search_nxt}}" aria-label="Next">
<span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span>
</a>
</li>
</ul>
</nav>
@endif
<?php } ?>
<br><br>
</div>
</div>
</div>
</div>
</div>
<div>
</div>
<br><br><br><br>
                      
<script>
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

</script>                  
@endsection
</div>
