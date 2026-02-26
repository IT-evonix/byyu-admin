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
    
    <br>
   </div> 


   
<div class="col-lg-12">
<div class="card">    
<div class="card-header card-header-primary">

    
    
    
    
    
    
    <div class="row">
    <div class="col-md-6">

      <h1 class="card-title"><b>Wallet List</b></h1>
      </div>
       <div class="col-md-6">
      <a href="{{route('walletadd')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>
      </div>
       </div>
    </div>
<br><br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
<form action="{{route('walletList')}}" method="get" >
<div class="form-row">
<div class="col-lg-6">
<lable>User Name / Phone No:</lable>
<input type="text" value="{{ !empty(Request::get('search_orderid')) ? Request::get('search_orderid') : '' }}" name="search_orderid" id="search_orderid" aria-controls="editable-sample" class="form-control medium" placeholder="User Name/Phone No"/>
</div>  
<div class="form-group col-md-2 noBottomMargin">
<br>
<input type="submit" name="submit" value="Search" class="btn btn-primary form-control">

</div>

<div class="form-group col-md-2 noBottomMargin">
<br>
<input type="submit" name="Export" value="Export All" class="btn btn-success form-control">
</div>

<div class="form-group col-md-2 noBottomMargin">
<br>
<a href="{{route('walletList')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
</div>
<div class="form-group col-md-2 noBottomMargin">
<br>
</div>
</div>
</form>

<div class="row">
  <div class="col-lg-12">
        <div class="row mb-4">

            <div class="col-sm-3">
              <!-- BEGIN card -->
              <div class="card mb-3 overflow-hidden fs-13px border-0 bg-gradient-custom-orange">
                <!-- BEGIN card-img-overlay -->
                <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                  <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                </div>
                <!-- END card-img-overlay -->
                <!-- BEGIN card-body -->
                <div class="card-body position-relative text-white-transparent-8 ">
                  <h5 class="text-white-transparent-8 mb-3 fs-16px"><b>Cash Wallet</b></h5>
                  <div class="mb-4"><b>+{{$cash_wallet}}</b></div>
                </div>
                <!-- BEGIN card-body -->
              </div>
              <!-- END card -->
            </div>
           
           
               <div class="col-sm-3">
              <!-- BEGIN card -->
              <div class="card mb-3 overflow-hidden fs-13px border-0 bg-gradient-custom-pink">
                <!-- BEGIN card-img-overlay -->
                <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                  <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                </div>
                <!-- END card-img-overlay -->
                <!-- BEGIN card-body -->
                <div class="card-body position-relative text-white-transparent-8 ">
                  <h5 class="text-white-transparent-8 mb-3 fs-16px"><b>Reward Wallet</b></h5>
                  <div class="mb-4"><b>+{{$reward_wallet}}</b></div>
                </div>
                <!-- BEGIN card-body -->
              </div>
              <!-- END card -->
            </div>
            
            
            
                <div class="col-sm-3">
              <!-- BEGIN card -->
              <div class="card mb-3 overflow-hidden fs-13px border-0 bg-gradient-custom-teal">
                <!-- BEGIN card-img-overlay -->
                <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                  <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                </div>
                <!-- END card-img-overlay -->
                <!-- BEGIN card-body -->
                <div class="card-body position-relative text-white-transparent-8 ">
                  <h5 class="text-white-transparent-8 mb-3 fs-16px"><b>Used Wallet</b></h5>
                  <div class="mb-4"><b>-{{$used_wallet_amount_wallet}}</b></div>
                </div>
                <!-- BEGIN card-body -->
              </div>
              <!-- END card -->
            </div>
            
            
                <div class="col-sm-3">
              <!-- BEGIN card -->
              <div class="card mb-3 overflow-hidden fs-13px border-0 bg-gradient-custom-indigo">
                <!-- BEGIN card-img-overlay -->
                <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                  <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                </div>
                <!-- END card-img-overlay -->
                <!-- BEGIN card-body -->
                <div class="card-body position-relative text-white-transparent-8 ">
                  <h5 class="text-white-transparent-8 mb-3 fs-16px"><b>Current Wallet Balance</b> </h5>
                  <div class="mb-4"><b>+{{($cash_wallet+$reward_wallet)-$used_wallet_amount_wallet}}</b></div>
                </div>
                <!-- BEGIN card-body -->
              </div>
              <!-- END card -->
            </div>

           
        </div>
          <!-- END row -->
  </div>
</div>



</div>
</div>
</div>


    
    
    
<div class="container"> <br>     
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>Wallet Type</th>
            <th>Wallet Name</th>
            <th>User Name</th>
            <th>Phone No</th>
            <!--<th>Email ID</th>-->
                <th>Wallet Amount (AED)</th>
            <th>Wallet Type</th>
            <th>Cart Id</th>
            <th>Expiry Date</th>
        </tr>
    </thead>
        <tbody>
        
        @if(count($wallet)>0)
        @php $i=1; @endphp
        @foreach($wallet as $rew)
        <?php
        $cart_id=explode(",",$rew->cart_id);
        $cart_id_unique =array_unique($cart_id);
        $cart_id=implode(',',$cart_id_unique);
        ?>
        <tr>
        <td class="text-center">{{$i}}</td>
        <td>{{$rew->wallet_dis_name}}</td>
        <td>{{$rew->wallet_name}}</td>
        <td>{{$rew->name}}</td>
        <td>+{{str_replace('+','',$rew->country_code)}}{{$rew->user_phone}}</td>
        <!--<td>{{$rew->email}}</td>-->
        
        <td style="text-align: center;">@if($rew->wallet_type == 'Reward Wallet' || $rew->wallet_type == 'Cash Wallet')
          @if($rew->wallet_amount >= 0  ) 
          <b style="color:green;">+{{$rew->wallet_amount}}</b>
          @else
          <b style="color:red;">{{$rew->wallet_amount}}</b> 
          @endif
          @else <b style="color:red;">-{{$rew->wallet_amount}}</b> @endif </td>
          <td>{{$rew->wallet_type}}</td>
        <td>{{$cart_id}}</td>
        <td>{{$rew->wallet_expiry_date}}</td>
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
  {{ $wallet->withQueryString()->links("pagination::bootstrap-4") }}
</div>

</div>
</div>
</div>
</div>
</div>
<div>
</div>
</div>
@endsection
