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
      <h1 class="card-title"><b>Special Days</b></h1>
      </div>
       <div class="col-md-6">
      <a href="{{route('addSpecialDays')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>
      </div>
       </div>
</div> 
<div class="container"> <br>     
<table id="datatableDefault" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
        <tr>
            <th class="text-center">#</th>
            <th>{{ __('keywords.Title')}}</th>
            <th>Banner Image</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th class="text-right">{{ __('keywords.Actions')}}</th>
        </tr>
    </thead>
    <tbody>
        @if(count($specialDays)>0)
            @php $i=1; @endphp
            @foreach($specialDays as $specialDay)
                <tr>
                    <td class="text-center">{{$i}}</td>
                    <td>{{$specialDay->title}}</td>
                    <td><img src="{{$url_aws.$specialDay->image}}" alt="banner image" style="width:50px; height:50px; border-radius:50%;"/></td>
                    <td>{{date('d M,Y',strtotime($specialDay->start_date))}}</td>
                    <td>{{date('d M,Y',strtotime($specialDay->end_date))}}</td>
                    <td class="td-actions text-right">
                        <a href="{{route('editSpecialDays',$specialDay->id)}}" rel="tooltip" class="btn btn-success">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="{{route('deleteSpecialDays',$specialDay->id)}}" onClick="return confirm('Are you sure you want to permanently remove this Special Category.')" rel="tooltip" class="btn btn-danger">
                            <i class="fa fa-trash"></i>
                        </a>
                        <a href="{{route('specialDayProducts',$specialDay->id)}}" rel="tooltip" class="btn btn-warning">
                            <i class="fas fa-plus"></i>
                        </a>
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
  {{ $specialDays->render("pagination::bootstrap-4") }}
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
