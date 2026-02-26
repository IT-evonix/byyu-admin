@extends('admin.layout.app')
<?php use Carbon\carbon;
?>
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
    <hr><br><br>
    </div>
<div class="col-lg-12">
   <div><h2 style="color:black;font-size:21px;text-align:center"><b>User Wise Order Report</b></h2></div>
   <br>
<style>
.separator {
    display: flex;
    align-items: center;
    text-align: center;
}
.separator::before, .separator::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #000;
}
.separator::before {
    margin-right: .25em;
}
.separator::after {
    margin-left: .25em;
}
</style>

</div>
<div class="col-lg-12">
<div class="card">    
<div class="card-header card-header-primary">
<h4 class="card-title ">User Wise Order Report</h4>
</div><br> 

<div class="container"> <br> 
<table id="datatableDefaultt1" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
                      <!--<th>ID</th>-->
                      <th>User Name </th>
                      <th>Phone Number </th>
                      <th>Email ID</th>
                      <th>Order Count</th>
                    </thead>
                    <tbody>
                         @if(count($users_details)>0)
                            @php $i=1; @endphp
                            @foreach($users_details as $users_detail)
                            <tr>
                            <td class="text-center">{{$i}}</td>
                            <td>{{$users_detail->name}}</p></td>
                            <td>{{$users_detail->user_phone}}</td>
                            <td>{{$users_detail->email}}</td>
                            <td>{{$users_detail->order_count}}</td>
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

<div>
 </div>

    @endsection
</div>