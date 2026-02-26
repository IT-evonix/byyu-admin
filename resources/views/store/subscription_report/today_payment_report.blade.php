@extends('store.layout.app')
<style>
    @media screen {
  #printSection {
      display: none;
  }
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



.dot1 {
  height: 15px;
  width: 15px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
}

.dot2 {
  height: 15px;
  width: 15px;
  background-color:#18d26b !important;
  border-radius: 50%;
  display: inline-block;
}

.dot3 {
  height: 15px;
  width: 15px;
  background-color:red;
  border-radius: 50%;
  display: inline-block;
}

.dot4 {
  height: 15px;
  width: 15px;
  background-color:orange;
  border-radius: 50%;
  display: inline-block;
}

.dot5 {
  height: 15px;
  width: 15px;
  background-color:blue;
  border-radius: 50%;
  display: inline-block;
}

#modaldialogss {
    max-width: 650px;
    margin: 1.75rem auto;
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
      <h4 class="card-title ">Today Payment Report</h4>
    </div>
	<br>
<div class="container"> <br> 
<table id="datatableDefault1" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
       <tr>
        <th class="text-center">#</th>
        <th>User Name</th>
        <!--<th>Email Id</th>-->
        <th>Order Status</th>
        <th>Payment Status</th>
        <th>Date ( Time Slot )</th>
        <th>User Phone No</th>
        </tr>
    </thead>
    <tbody>
           @if(count($ordss)>0)
          @php $i=1; @endphp
          @foreach($ordss as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$ords->name}}</td>
            <!--<td>{{$ords->email}}</td>-->
            @if($ords->order_status==NULL || $ords->order_status=="")
            <td><p><span class="dot" style="color:orange"></span><b style="color:orange">NOT PLACED</b></p></td>
            @endif 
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
            @if($ords->order_status=="Pause" || $ords->order_status=="pause")
            <td><p><span class="dot" style="color:#2dccff"></span><b style="color:#2dccff">Pause</b></p></td>
            @endif          
            <td>@if($ords->si_payment_flag == 'yes' )
            <b style="color:green">Success</b>
            @elseif($ords->si_payment_flag == 'no' && $ords->payment_status == '2')
            <b style="color:red">Failed</b>
            @endif
            </td>
            <td>{{$ords->delivery_date}} ( {{$ords->time_slot}} )</td>
            <td>{{$ords->user_phone}}</td>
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
@endsection
</div>