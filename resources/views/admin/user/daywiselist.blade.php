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
    <div class="row">
    <div class="col-md-6">
      <h1 class="card-title"><b>{{$title}}</b></h1>
      </div>
       <div class="col-md-6">
      <a href="{{route('userlist')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.All Users')}}</a>
      </div>
       </div>
    </div>
     <div class="card-header card-header-secondary">
  <form class="forms-sample" action="{{route('daywise_reg')}}" method="post" enctype="multipart/form-data">
    <input type="hidden" name="per_page" class="per_page" id="per_page" value="{{$per_page ?? 20}}">                      
    {{csrf_field()}}
                     <div class="row">
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>User Name /Email Id /Phono No. </label><br>
                          <input type="text" name="searchuser_name" class="form-control"  value="{{$user_name}}">
                        </div>
                      </div>
                       <div class="col-md-3">
                        <div class="form-group">
                          <label>{{ __('keywords.From Date')}}</label><br>
                          <input type="date" name="sel_date" class="form-control" value="{{$sel_date}}">
                        </div>
                      </div>
                       <div class="col-md-3">
                        <div class="form-group">
                          <label>{{ __('keywords.To Date')}}</label><br>
                          <input type="date" name="to_date" class="form-control" value="{{$to_date}}">
                        </div>
                      </div>
                      <div class="col-md-3"><br>
                        <div class="form-group">
                            <label></label><br>
                          <button type="submit" value="SUBMIT" class="btn btn-search btn-primary">{{ __('keywords.Show Users')}}</button>
                        </div>
                      </div>
                      <div class="col-md-2"><br>
                        <div class="form-group">
                            <label></label><br>
                            <input type="submit" name="Export" value="Export All" class="btn btn-success form-control">
                        </div>
                      </div>
                      <div class="col-md-2"><br>
                        <div class="form-group">
                            <label></label><br>
                            <a href="{{ route('userlist') }}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                        </div>
                      </div>
                    </div>   
            </form>
       </div><hr>
<div class="container"> <br> 
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
@if(count($users)>0)
<div class="form-inline col-md-5">
  <div class="form-group form-group-per-page">
        <label for="perPage">Show Entries&nbsp;</label>
        <select class="form-control" id="perPage" name="perPage">
            <option value="10" @if($per_page==10) selected @endif>10</option>
            <option value="25" @if($per_page==25) selected @endif>25</option>
            <option value="50" @if($per_page==50) selected @endif>50</option>
            <option value="100" @if($per_page==100) selected @endif>100</option>
        </select>
   </div>
</div>
@endif        
    
    <thead>
        <tr>
            <th>#</th>
            <th>{{ __('keywords.User Id')}}</th>
            <th>{{ __('keywords.User')}} {{ __('keywords.Name')}}</th>
            <th>{{ __('keywords.User Phone')}}</th>
            <th>{{ __('keywords.User Email')}}</th>
            <th>{{ __('keywords.Registration Date')}}</th>
            <th>{{ __('Wallet Amount')}}</th>
            <th>{{ __('Is Email Verified')}}</th>
            <th>{{ __('Is Mobile Verified')}}</th>
            <th>{{ __('keywords.Active/Block')}}</th>
            <th>{{ __('keywords.Actions')}}</th>
             <th>{{ __('keywords.Details')}}</th>
        </tr>
    </thead>
     <tbody>
           @if(count($users)>0)
          @php $i=1; @endphp
          @foreach($users as $user)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$user->id}}</td>
            <td>{{$user->name}}</td>
             @php
                $country_code = "";
                if(!empty($user->country_code)){
                    if(str_contains($user->country_code, '+')){
                        $country_code = $user->country_code;
                    }else{
                        $country_code = "+".$user->country_code;
                    }
                }
            @endphp
            <td>{{$country_code}} {{$user->user_phone}}</td>
            <td>{{$user->email}}</td>
            <td>{{$user->reg_date}}</td>
            <td>{{$user->wallet}}</td>
            @if($user->is_email_verified==0)
            <td class="td-actions text-center" style="color:red"><i class="fa fa-times-circle" style="color:red"></i></td>
            @else
            <td class="td-actions text-center" style="color:green"><i class="fa fa-check-circle" style="color:green"></i></td>
            @endif
            @if($user->is_verified==0)
            <td class="td-actions text-center" style="color:red"><i class="fa fa-times-circle" style="color:red"></i></td>
            @else
            <td class="td-actions text-center" style="color:green"><i class="fa fa-check-circle" style="color:green"></i></td>
            @endif
            
               
            <td class="td-actions text-center">
                 @if($user->block==1)
               <a href="{{route('userunblock',$user->id)}}" rel="tooltip">
                    <i class="fa fa-ban" style="color:red;font-size:20px;"></i>
                </a>
                @else
                <a href="{{route('userblock',$user->id)}}" rel="tooltip">
                  <i class="fa fa-check-circle" style="color:green;font-size:20px;"></i>
                </a>
                @endif
                
               
            </td>
            <td> <button type="button" data-toggle="modal" data-target="#exampleModal1{{$user->id}}"><i class="fa fa-credit-card" style="color:green;" title="Wallet"></i></button>&nbsp;
            <a href="{{route('ed_user',$user->id)}}" rel="tooltip" >
                  <i class="fa fa-edit" style="color:orange;" title="Edit"></i>
                </a>&nbsp;
                 <a href="{{route('del_userfromlist',$user->id)}}" rel="tooltip" onclick="return confirm('Are You sure! It will remove all the addresses & orders related to this User.')">
                    <i class="fa fa-trash" style="color:red;" title="Delete"></i>
                </a></td>
            <td>  <a href="{{route('mem_list',$user->id)}}" rel="tooltip" class="btn btn-primary">
                    {{ __('keywords.Details')}}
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
</table><br>
<div class="pull-right mb-1" style="float: right;">
  {{ $users->render("pagination::bootstrap-4") }}
</div>
</div>  
</div>
</div>
</div>
</div>
<div>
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
          
          
          
          
        <div class="modal fade" id="exampleModal1{{$user->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
              <form class="forms-sample" action="{{route('usr_recharge', $user->id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
              <div class="row">
                  
                <div class="col-md-3" align="center"></div>  
                      <div class="col-md-6" align="center">
                        <div class="form-group">
                            <h3><b>Current Wallet Amount: </b>{{$total_wallet}} </h3>  <br> 
                        <label>{{ __('keywords.Enter Amount')}}</label>        
                  <input class="form-control" type="text" name="amt"/>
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
    </div>
<style>.buttons-html5 {
    color: white !important;
    background-color: #35d26d !important;
    border-radius: 5px;
    margin: 2px !important;
}
.buttons-print {
    color: white !important;
    background-color: #35d26d !important;
    border-radius: 5px;
    margin: 2px !important;
}</style>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
var per_page = '{{$per_page}}';
$('#perPage [value="'+ per_page +'"]').attr('selected','selected');

var form = $('form#form-filter');
$('#perPage').on('change',function(){

$('#per_page').val($(this).val());
$('.btn-search').click();
});
});

$(function(){
$("input[name='amt']").on('input', function (e) {
$(this).val($(this).val().replace(/[^0-9\.]/g, ''));
});
});
</script>
<script>
        $(document).ready( function () {
    $('#myTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]});
} );
    </script>
    @endsection
</div>