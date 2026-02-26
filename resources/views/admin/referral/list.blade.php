@extends('admin.layout.app')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
<h1 class="card-title"><b>Referral List</b></h1>
</div>
</div>
</div>

<br><br>
<div class="container-fluid">

 <div class="row">

<div class="col-lg-12">

<form id="form-filter" action="{{route('referralList')}}" method="get" >
<input type="hidden" name="per_page" class="per_page" id="per_page" value="{{$per_page ?? 20}}">


<div class="form-row">

<div class="col-lg-3">

<lable>User Name / Phone No:</lable>

<input type="text" value="{{ !empty(Request::get('search_orderid')) ? Request::get('search_orderid') : '' }}" name="search_orderid" id="search_orderid" aria-controls="editable-sample" class="form-control medium" placeholder="User Name/Phone No"/>

</div>  

<div class="col-lg-3">

<lable>Referral Code:</lable>

<input type="text" value="{{ !empty(Request::get('search_referralcode')) ? Request::get('search_referralcode') : '' }}" name="search_referralcode" id="search_referralcode" aria-controls="editable-sample" class="form-control medium" placeholder="Referral Code"/>

</div>  
<div class="col-lg-3">

<lable>Referral Amount:</lable>

<input type="text" value="{{ !empty(Request::get('search_referralamt')) ? Request::get('search_referralamt') : '' }}" name="search_referralamt" id="search_referralamt" aria-controls="editable-sample" class="form-control medium" placeholder="Referral Amount"/>

</div>  
<div class="col-lg-3">

<lable>Referral Return  Amount:</lable>

<input type="text" value="{{ !empty(Request::get('search_referralreturnamt')) ? Request::get('search_referralreturnamt') : '' }}" name="search_referralreturnamt" id="search_referralreturnamt" aria-controls="editable-sample" class="form-control medium" placeholder="Referral Return Amount"/>

</div>  


<div class="form-group col-md-2 noBottomMargin">

<br>

<input type="submit" name="submit" value="Search" class="btn btn-primary btn-search form-control">

</div>

<div class="form-group col-md-2 noBottomMargin">

<br>

<a href="{{route('referralList')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>

</div>


<div class="form-group col-md-2 noBottomMargin">

<br>
<input type="submit" name="Export" value="Export All" class="btn btn-success form-control">


</div>

</div>

</form>



</div>

</div>

</div>


    
    
    
<div class="container"> <br>     
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
@if(count($userss)>0)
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
    
    
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>User Name</th>
            <th>User Phone No</th>
            <th>Referral Code</th>
            <th>Referral Amount</th>
            <th>Referral Return Amount<br>
               (On making first purchase)</th>
            <th>Total Referral Amount</th>
            <th>Total Referral Return Amount <br/>(On making first purchase)</th>
            <th>Actions</th>
        </tr>
    </thead>
        <tbody>
        
        @if(count($userss)>0)
        @php $i=1; @endphp
        @foreach($userss as $rew)
        <tr>
        <td class="text-center">{{$i}}</td>
        <td>{{$rew->name}}</td>
        <td>{{$rew->user_phone}}</td>
        <td>{{$rew->referral_code}}</td>
        <td>{{$rew->referral_amount}}</td>
        <td>{{$rew->referral_return_amount}}</td>
        @php
        $users_list = DB::table('users');
        $users_list->select(DB::raw('sum(tbl_referral.referral_amount) as total_referral_amount,sum(tbl_referral.referral_return_amount) as total_referral_return_amount'));
        $users_list->join('tbl_referral','tbl_referral.user_id','=','users.id');
        $users_list->groupBy('referral_by');
        $users_list->where('referral_by','=',$rew->id);
        $user_total_referral_amount=$users_list->first();
        @endphp
        <td>{{$user_total_referral_amount->total_referral_amount ?? 0}}</td>
        <td>{{$user_total_referral_amount->total_referral_return_amount ?? 0}}</td> 
        <td>
        <a href="{{route('EditReferral',$rew->id)}}" rel="tooltip"><i class="fa fa-edit" style="color:orange;" title="Edit"></i></a>&nbsp;
        <a href="{{route('usedReferralList',$rew->id)}}" rel="tooltip"><i class="fa fa-eye" style="color:orange;" title="View"></i></a>&nbsp;
        </td>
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
  {{ $userss->withQueryString()->links("pagination::bootstrap-4") }}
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
</script>
