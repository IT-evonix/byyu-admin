@extends('admin.layout.app')
<style>
    .btn{
        height:27px !important;
    }
    .material-icons{
        margin-top:0px !important;
        margin-bottom:0px !important;
    }
    .align-items-center{
        margin: 5px;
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
     <div class="row">
    <div class="col-md-6">
      <h1 class="card-title"><b>{{ __('keywords.Area')}} {{ __('keywords.List')}}</b></h1>
      </div>
       <div class="col-md-6">
      <a href="{{route('society')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>
      </div>
       </div>
    </div>
    <div class="container"> <br> 

<table id="datatableDefault1" class="table dataTable no-footer dtr-inline collapsed" role="grid" aria-describedby="datatableDefault1_info">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>{{ __('keywords.Society')}} {{ __('keywords.Name')}}</th>
            <th>{{ __('keywords.City')}} {{ __('keywords.Name')}}</th>
            <th>{{ __('keywords.Store')}} {{ __('keywords.Name')}}</th>
            <th class="text-center">Area Short Code</th>
            <th class="text-center">Area Zone</th>
            <th class="text-center">{{ __('keywords.Actions')}}</th>
        </tr>
    </thead>
    <tbody>
            
          @foreach($city as $cities)
        <tr>
            <td class="text-center">{{$loop->iteration}}</td>
            <td>{{$cities->society_name}}</td>
            <td>{{$cities->city_name}}</td>
            <?php
             $store_society = DB::table('store_society')
               ->leftJoin('store','store.id','=','store_society.store_id')
                ->where('store_society.society_id', $cities->society_id)
                ->select('store.store_name')
                ->first();
            ?>
            <td>{{@$store_society->store_name}}</td>
            <td>{{$cities->area_code}}</td>
            <td>{{$cities->zone}}</td>

            <td class="td-actions text-center d-flex">
                @if($admin->role_id != 12)
                <a href="{{route('societyedit',$cities->society_id)}}" rel="tooltip" class="btn btn-success m-2">
                    <i class="fa fa-edit"></i>
                </a>
                @if($admin->role_id != 8)
               <a href="{{route('societydelete',$cities->society_id)}}"  onClick="return confirm('Are you sure you want to permanently remove this Society/Area.')" rel="tooltip" class="btn btn-danger m-2">
                    <i class="fa fa-trash"></i>
                </a>
                @endif
                @else
                -
                @endif
            </td>
        </tr> 
                 @endforeach 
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