@extends('admin.layout.app')
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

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
<h4 class="card-title ">Payment Transactions History</h4>
</div>




<form class="forms-sample" id="fromtarget" action="{{route('user_wallet_transactions')}}" method="GET" enctype="multipart/form-data">
{{csrf_field()}}
<div class="card-body">
<div class="row">
<div class="col-md-12">
<div class="form-group">
<label class="bmd-label-floating">Select User</label><br>
<select id='user_name' name="user_name"  class="form-control">
<option value="">Select User </option>    
@foreach($user_list as $userlist)
<option value="{{$userlist->id}}">{{$userlist->name}} ( {{$userlist->user_phone}} )</option>
@endforeach
</select>
<script type="text/javascript">
document.getElementById('user_name').value="{{$user_id}}";
</script>
</div>
</div>

<div class="col-md-12">
<div class="form-group">
<label class="bmd-label-floating">Select Store</label><br>
<select id='store_name' name="store_name"  class="form-control">
<option value="">Select Store </option>    
@foreach($store_list as $storelist)
<option value="{{$storelist->id}}">{{$storelist->store_name}} ( {{$storelist->phone_number}} )</option>
@endforeach
</select>
<script type="text/javascript">
document.getElementById('store_name').value="{{$store_id}}";
</script>
</div>
</div>


&nbsp;&nbsp;&nbsp;
<button type="submit" class="btn btn-success">Search</button>&nbsp;&nbsp;&nbsp;
<a href="{{route('user_wallet_transactions')}}"  class="btn btn-danger">Cancel</a>
<div class="clearfix"></div>
&nbsp;&nbsp;&nbsp;
<input type="submit" name="Export" value="Export All" class="btn btn-success">
<div class="clearfix"></div>
</div>
</form>




   
<div class="container"> <br> 
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th>#</th>
            <th>Cart Id</th>
            <th>{{ __('keywords.User')}} {{ __('keywords.Name')}}</th>
            <th>{{ __('keywords.User Phone')}}</th>
            <th>Store Name</th>
            <th>Transactions Amount</th>
            <th>Transactions  Date</th>
            <th>Time Slot</th>
            <th>Payment Method</th>
            <th>{{ __('keywords.Status')}}</th>
        </tr>
    </thead>
    <tbody>
           @if(count($users)>0)
          @php $i=1; @endphp
          @foreach($users as $user)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$user->cart_id}}</td>
            <td>{{$user->name}}</td>
            <td>{{$user->user_phone}}</td>
            <td>{{$user->store_name}}</td>
            <td>{{number_format($user->amount,2)}}</td>
            <td>{{$user->date}}</td>
            <td>{{$user->time_slot}}</td>
            <td>
                @if(@$user->payment_method)
                    {{@$user->payment_method}}
                @else
                    <?php
                    $ords =  DB::table('orders')
                        ->where('cart_id',$user->cart_id)
                        ->first();
                    //dd($ords);
                    ?>
                
                    @if($ords)
                        @if($ords->si_order ==  'yes')
                        <b style="color:green">Card Payment</b>
                        @else
                        @if($ords->payment_method == "COD" || $ords->payment_method == "cod" || $ords->payment_method == "Cod" || $ords->payment_method == "COD") 
                        <b style="color:red"> 
                        @else 
                        <b style="color:green"> 
                        @endif 
                        {{$ords->payment_method}}
                        </b>
                        @endif
                    @else
                    -
                    @endif
                @endif
            </td>
             @if($user->wallet_status=="Done")
            <td><p style="color:green"><b>Success</b></p></td>
            @else
            @if($user->wallet_status=="refunded")
            <td><p style="color:orange"><b>Refunded</b></p></td>
            @else
            <td><p style="color:red"><b>Failed</b></p></td>
            @endif
            @endif

        </tr>
          @php $i++; @endphp
                 @endforeach
                  @else
                    <tr>
                      <td colspan="8">{{ __('keywords.No data found')}}</td>
                    </tr>
                  @endif
    </tbody>
</table><br>


<?php 
$user_id=$user_id;
$store_id=$store_id;

// if(empty($search_orderid) && empty($time_slots) && empty($time_slots) &&  empty($from_order_date) && empty($to_order_date) && empty($search_orderid) && empty($from_orders_date) && empty($to_orders_date) )
// {
    
?>
@if ($users->lastPage() > 1)
<?php  
$str_pre=$users->url($users->currentPage()-1);
$str_pre1=explode("?",$str_pre);
$search_pre=$str_pre1[0]."?".$str_pre1[1].'&user_name='.$user_id.'&store_name='.$store_id;
?>

<?php  
$str_nxt=$users->url($users->currentPage()+1);
$str_nxt1=explode("?",$str_nxt);
$search_nxt=$str_nxt1[0]."?".$str_nxt1[1].'&user_name='.$user_id.'&store_name='.$store_id;
?>
<nav aria-label="Page navigation example">
<ul class="pagination">
<li class="page-item {{ ($users->currentPage() == 1) ? ' disabled' : '' }}">
<a class="page-link" href="{{$search_pre}}" aria-label="Previous">
<span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span>
</a>
</li>
@for ($i = 1; $i <= $users->lastPage(); $i++)
<?php 
$str=$users->url($i);
$str1=explode("?",$str);
$search=$str1[0]."?".$str1[1].'&user_name='.$user_id.'&store_name='.$store_id;
?>
<?php 
$pagess=@$_GET['page'];
?>
@if($pagess > 7)

@if($i == 1 || $i == 2)
<li class="page-item {{ ($users->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else

@if(($pagess-4) < $i  && ($pagess+3) >= $i )
<li class="page-item {{ ($users->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else

@if($i == 3)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif

@if(($users->lastPage()-2) == $i)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif

@if(($users->lastPage()-1) <= $i)
<li class="page-item {{ ($users->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@endif

@endif

@endif

@else
@if($i <= 10 && $pagess <= 10)
<li class="page-item {{ ($users->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else
@if(($users->lastPage()-2) == $i)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif
@if(($users->lastPage()-1) <= $i)
<li class="page-item {{ ($users->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@endif
@endif     
@endif

@endfor
<li class="page-item {{ ($users->currentPage() == $users->lastPage()) ? ' disabled' : '' }}">
<a class="page-link" href="{{$search_nxt}}" aria-label="Next">
<span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span>
</a>
</li>
</ul>
</nav>
@endif

<?php //} ?>
<br><br>







</div>  
</div>
</div>
</div>
</div>
<div>
    </div>

  @foreach($users as $user)
        <div class="modal fade" id="exampleModal1{{$user->user_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><b>{{$user->name}}</b></h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <br>
              <!--//form-->
              <form class="forms-sample" action="{{route('usr_recharge', $user->user_id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
              <div class="row">
                  
                <div class="col-md-3" align="center"></div>  
                      <div class="col-md-6" align="center">
                        <div class="form-group">
                        <label>{{ __('keywords.Enter Amount')}}</label>        
                  <input class="form-control" type="number" min="10" step="0.01" value="0" step ="0.01" name="amt"/>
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

<script>
     $('#myTable').DataTable( {
    dom: 'Bfrtip',
    buttons: [
        'copy', 'excel', 'pdf'
    ]
} );
    </script>
    @endsection
</div>