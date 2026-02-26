@extends('admin.layout.app')
<style>

.material-icons{
margin-top:0px !important;
margin-bottom:0px !important;
}
.checked {
color: orange;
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

      <h1 class="card-title"><b>Review & Rating List</b></h1>
      </div>
       <div class="col-md-6">
      <!--<a href="{{route('eventadd')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>-->
      </div>
       </div>
    </div>
<div class="container"> <br>     
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>Product Name</th>
            <th>Review Description</th>
            <th>Rating Star</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
        <tbody>
        
        @if(count($product_rating_list)>0)
        @php $i=1; @endphp
        @foreach($product_rating_list as $rew)

        <tr>
        <td class="text-center">{{$i}}</td>
        <td>{{$rew->product_name}}</td>
        <td>{{$rew->description}}</td>
        <td>
        @if($rew->rating == 1 )    
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star"></span>
        <span class="fa fa-star"></span>
        <span class="fa fa-star"></span>
        <span class="fa fa-star"></span>
        @endif
        
        @if($rew->rating == 2 )    
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star"></span>
        <span class="fa fa-star"></span>
        <span class="fa fa-star"></span>
        @endif
        
        @if($rew->rating == 3 )    
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star"></span>
        <span class="fa fa-star"></span>
        @endif
        
        @if($rew->rating == 4 )    
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star"></span>
        @endif
        
        @if($rew->rating == 5 )    
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        <span class="fa fa-star checked"></span>
        @endif
        
        </td>
        <td>@if($rew->status == 1)
            <span style="color:orange;"><b>Pending</b></span>
            @endif
            
            @if($rew->status == 2)
            <span style="color:green;"><b>Approved</b></span>
            @endif
            
            @if($rew->status == 3)
            <span style="color:red;"><b>Rejected</b></span>
            @endif
        </td>
        <td class="td-actions text-center">
        @if($rew->status == 1)   
        <form  id="form" method="post" class="forms-sample" action="{{route('reviewandratingapproved')}}" enctype="multipart/form-data">
        {{csrf_field()}}
        <input type="hidden" name="rate_id" value="{{$rew->rate_id}}">
        <button type="submit" class="btn btn-success">
        <i class="fa fa-check"></i>
        </button>
        </form>
        
       <form  id="form" method="post" class="forms-sample" action="{{route('reviewandratingrejected')}}" enctype="multipart/form-data">
        {{csrf_field()}}
        <input type="hidden" name="rate_id" value="{{$rew->rate_id}}">
        <button type="submit" class="btn btn-danger">
        <i class="fa fa-ban"></i>
        </button>
        </form>
        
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
</table>
</div>
</div>
</div>
</div>
</div>
<div>
</div>
</div>
@endsection
