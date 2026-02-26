@extends('admin.layout.app')
<style>
   
    .material-icons{
        margin-top:0px !important;
        margin-bottom:0px !important;
    }
    
td {
  white-space: normal !important; 
  word-wrap: break-word;  
}
table {
  table-layout: fixed;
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
            <th width="5%">#</th>
            <th>{{ __('Name')}}</th>
            <th>{{ __('Email')}}</th>
            <th>{{ __('Mobile')}}</th>
            <th>Message</th>
        </tr>
    </thead>
    <tbody>
           @if(count($requests)>0)
          @php $i=1; @endphp
          @foreach($requests as $requestsss)
        <tr>
            <td width="5%">{{$i}}</td>
            <td>{{$requestsss->first_name}} {{$requestsss->last_name}}</td>
            <td>{{$requestsss->email}}</td>
            <td>{{$requestsss->mobile_no}}</td>
            <td>{{$requestsss->message}}</td>
        </tr>
          @php $i++; @endphp
                 @endforeach
                  @else
                    <tr>
                      <td colspan="5" class="text-center">{{ __('keywords.No data found')}}</td>
                    </tr>
                  @endif
    </tbody>
</table><br>
<div class="pull-right mb-1" style="float: right;">
 
    {{ $requests->links("pagination::bootstrap-4") }}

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