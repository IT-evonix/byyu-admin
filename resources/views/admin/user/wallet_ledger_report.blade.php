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
      <h4 class="card-title ">Wallet Ledger Report</h4>
</div>


<br>
    <div class="container-fluid">
    <div class="row">
    <div class="col-lg-12">
    
    
    <form action="{{route('wallet_ledger_report')}}" method="get" > 
    <div class="form-row">
    <div class="col-lg-3">
         <lable>User Name :</lable>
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
    <div class="col-lg-3">
    <lable>Order Id:</lable>
    <input type="text" value="{{ !empty(Request::get('order_id')) ? Request::get('order_id') : '' }}" name="order_id" id="order_id" aria-controls="editable-sample" class="form-control medium" placeholder="Order Id"/>
    </div>  
    <div class="form-group col-md-2 noBottomMargin">
    <br>
    <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
    </div>
    <div class="form-group col-md-2 noBottomMargin">
    <br>
    <a href="{{route('wallet_ledger_report')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
    </div>
    </div>
    </form> 
    
    
    </div>
    </div>
    </div>    

    
   
<div class="container"> <br> 
<table id="datatableDefault1" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th>#</th>
            <th>Transactions Date</th>
            <th>{{ __('keywords.User')}} {{ __('keywords.Name')}}</th>
            <!--<th>{{ __('keywords.User Phone')}}</th>-->
            <th>Order Id</th>
            <th>Debits</th>
            <th>Credits</th>
            <th>Running Balance</th>
        </tr>
    </thead>
    <tbody>
           @if(count($users)>0)
          @php $i=1; @endphp
          @foreach($users as $user)
          <?php 
            $user_id=$user->id;
            $wallet=$user->wallet;
            $reserve_amt=DB::select("SELECT subscription_order.cart_id,store_orders.price as prices,subscription_order.store_order_id ,count(subscription_order.store_order_id)as cnt_total
            FROM store_orders join subscription_order on store_orders.store_order_id = subscription_order.store_order_id join orders on orders.cart_id=subscription_order.cart_id  WHERE subscription_order.user_id='$user_id' and (subscription_order.order_status='Pending' OR subscription_order.order_status='Out_For_Delivery' OR subscription_order.order_status='Confirmed') and orders.si_order='no'  GROUP BY store_orders.store_order_id");
            $total_reserve_amt=0;
            foreach($reserve_amt as $totalreserveamt)
            {
            $total_reserve_amt=($total_reserve_amt + ($totalreserveamt->cnt_total * $totalreserveamt->prices));
            }
            
            $total_wallet=round($wallet - $total_reserve_amt,2);
            
            if($total_wallet > 0 )
            {
            $total_wallet=$total_wallet;
            }else
            {
            $total_wallet=0;
            }
            
            ?>  
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$user->date}}</td>
            <td>{{$user->name}}</td>
            <td>{{$user->cart_id}}</td>
            <td>{{number_format($user->amount,2)}}</td>
            <td>0</td>
            <td>{{$total_wallet}}</td>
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

</div>  
</div>
</div>
</div>
</div>
<div>
    </div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
$(function(){
$("input[name='amt']").on('input', function (e) {
$(this).val($(this).val().replace(/[^0-9\.]/g, ''));
});
});
</script>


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