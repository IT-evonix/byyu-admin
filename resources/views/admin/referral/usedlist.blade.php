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
<h1 class="card-title"><b>Used Referral List</b></h1>
</div>
</div>
</div>

<br><br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
<form action="{{route('usedReferralList',$id)}}" method="get" >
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
<a href="{{route('usedReferralList',$id)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
</div>
<div class="form-group col-md-2 noBottomMargin">
<br>


</div>
</div>
</form>

<div class="row">
    <div class="col-md-12">
    <h1 class="card-title"><b>Total Referral Amount: </b> {{$user_total_referral_amount->total_referral_amount ?? 0}}</h1>
    <h1 class="card-title"><b>Total Referral Return Amount<br/>(On making first purchase): </b>    {{$user_total_referral_amount->total_referral_return_amount ?? 0}}</h1>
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
            <th>User Name</th>
            <th>User Phone No</th>
            <th>Refer Referral Code</th>
            <th>Referral Amount</th>
            <th>Referral Return Amount <br/>(On making first purchase)</th>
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
  
?>
@if ($userss->lastPage() > 1)
<?php  
$str_pre=$userss->url($userss->currentPage()-1);
$str_pre1=explode("?",$str_pre);
$search_pre=$str_pre1[0]."?".$str_pre1[1].'&search_orderid='.$search_orderid;
?>

<?php  
$str_nxt=$userss->url($userss->currentPage()+1);
$str_nxt1=explode("?",$str_nxt);
$search_nxt=$str_nxt1[0]."?".$str_nxt1[1].'&search_orderid='.$search_orderid;
?>
<nav aria-label="Page navigation example">
<ul class="pagination">
<li class="page-item {{ ($userss->currentPage() == 1) ? ' disabled' : '' }}">
<a class="page-link" href="{{$search_pre}}" aria-label="Previous">
<span aria-hidden="true">&laquo;</span>
<span class="sr-only">Previous</span>
</a>
</li>
@for ($i = 1; $i <= $userss->lastPage(); $i++)
<?php 
$str=$userss->url($i);
$str1=explode("?",$str);
$search=$str1[0]."?".$str1[1].'&search_orderid='.$search_orderid;
?>
<?php 
$pagess=@$_GET['page'];
?>
@if($pagess > 7)

@if($i == 1 || $i == 2)
<li class="page-item {{ ($userss->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else

@if(($pagess-4) < $i  && ($pagess+3) >= $i )
<li class="page-item {{ ($userss->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else

@if($i == 3)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif

@if(($userss->lastPage()-2) == $i)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif

@if(($userss->lastPage()-1) <= $i)
<li class="page-item {{ ($userss->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@endif

@endif

@endif

@else
@if($i <= 10 && $pagess <= 10)
<li class="page-item {{ ($userss->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@else
@if(($userss->lastPage()-2) == $i)
<li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
@endif
@if(($userss->lastPage()-1) <= $i)
<li class="page-item {{ ($userss->currentPage() == $i) ? ' active' : '' }}" ><a class="page-link" href="{{ $search }}">{{ $i }}</a></li>
@endif
@endif     
@endif

@endfor
<li class="page-item {{ ($userss->currentPage() == $userss->lastPage()) ? ' disabled' : '' }}">
<a class="page-link" href="{{$search_nxt}}" aria-label="Next">
<span aria-hidden="true">&raquo;</span>
<span class="sr-only">Next</span>
</a>
</li>
</ul>
</nav>
@endif

<br><br>


</div>
</div>
</div>
</div>
</div>
<div>
</div>
</div>
@endsection
