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
   
<div class="card">    
<div class="card-header card-header-primary">
      <h4 class="card-title ">{{ __('keywords.Users')}} {{ __('Contact Us Requests')}}</h4>
    </div>
<div class="container"> <br> 
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th>#</th>
            <th>{{ __('Type')}}</th>
            <th>{{ __('keywords.User')}} {{ __('keywords.Name')}}</th>
            <th>{{ __('keywords.User')}} {{ __('keywords.Phone')}}</th>
            <th>Message</th>
            <th>Photo</th>
            <th>{{ __('keywords.Callback To')}}</th>
            <th class="text-center">{{ __('keywords.Actions')}}</th>
        </tr>
    </thead>
    <tbody>
           @if(count($requests)>0)
          @php $i=1; @endphp
          @foreach($requests as $requestsss)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$requestsss->type}}</td>
            <td>{{$requestsss->name}}</td>
            <td>{{$requestsss->phone_no}}</td>
            <td>{{$requestsss->message}}</td>
            <td>@if($requestsss->filepath != NULL && $requestsss->filepath != '')<a href="{{ENV('APP_URL')}}/{{$requestsss->filepath}}" download style="color: #1f6bff !important;text-decoration: underline;">Download</a>@endif</td>
             <td>{{ __('keywords.To Admin')}}</td>
            <td class="td-actions text-center">
                @if($requestsss->processed == 0)
                <a href="{{route('user_callbackproc',$requestsss->id)}}" rel="tooltip" class="btn btn-success">
                    <i class="fa fa-phone"></i> &nbsp; {{ __('keywords.Process')}}
                </a>
                @else
                <span style="color:green; font-weight:bold">{{ __('keywords.Processed')}}</span>
                @endif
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
</table><br>
<div class="pull-right mb-1" style="float: right;">
  {{ $requests->render("pagination::bootstrap-4") }}
</div>
</div>  
</div>
</div>
</div>
</div>
<div>
    </div>

    @endsection
</div>