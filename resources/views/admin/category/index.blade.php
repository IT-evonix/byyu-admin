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
      <h1 class="card-title"><b>{{ __('keywords.Category')}} {{ __('keywords.List')}}</b></h1>
      </div>
       <div class="col-md-6">
      <a href="{{route('AddCategory')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>
      </div>
       </div>
</div>

    <!-- filter section start -->
    <div class="container-fluid">
    <div class="row">
    <div class="col-lg-12">
    <form  id="form-filter" action="{{ route('catlist') }}" method="get">
    <input type="hidden" name="per_page" class="per_page" id="per_page" value="{{$per_page ?? 20}}">
    
    <div class="form-row">
    <div class="col-lg-4">
    <label> Title :</label>
    <input type="text" value="{{ !empty(Request::get('search__title')) ? Request::get('search__title') : '' }}" name="search__title" aria-controls="editable-sample" class="form-control medium" placeholder="search title" />
    </div>
    <div class="col-lg-4">
    <label>Category Id :</label>
    <input type="text" value="{{ !empty(Request::get('search_categoryid')) ? Request::get('search_categoryid') : '' }}" name="search_categoryid" aria-controls="editable-sample" class="form-control medium" placeholder="search categoryid" />
    </div>
    <div class="col-lg-4">
    <label>Sequence :</label>
    <input type="text" value="{{ !empty(Request::get('search_sequence')) ? Request::get('search_sequence') : '' }}" name="search_sequence" aria-controls="editable-sample" class="form-control medium" placeholder="search sequence" />
    </div>
    
    
    
    </div>
    <div class="form-row">
    <div class="form-group col-md-2 noBottomMargin">
    <br>
    <input type="submit" name="submit" value="Search" class="btn btn-primary  btn-search form-control">
    </div>
    <div class="form-group col-md-2 noBottomMargin">
    <br>
    <a href="{{ route('catlist') }}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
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
    <!-- filter section end -->

<div class="container"> <br>     
<table id="datatableDefault" class="table table-striped text-nowrap w-100">
    @if(count($category)>0)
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
            <th>{{ __('keywords.Title')}}</th>
            <th>{{ __('keywords.Category image')}}</th>
            <th>{{ __('keywords.Cat Id')}}</th>
            <!-- <th>Discount Percentage</th> -->
            <th>{{ __('Add / Delete From Homepage')}}</th>
            <th>Sequence</th>
            <th class="text-right">{{ __('keywords.Actions')}}</th>
        </tr>
    </thead>
    <tbody>
           @if(count($category)>0)
          @php $i=1; @endphp
          @foreach($category as $cat)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$cat->title}}</td>
          
            <td><img src="{{$url_aws.$cat->image}}" alt="category image" style="width:50px; height:50px; border-radius:50%;"/></td>
            <td>{{$cat->cat_id}}</td>
            <!-- <td>{{$cat->discount_per}}</td> -->
            <td>@if ($cat->status == 1)
            <a href="{{route('add2home', [$cat->cat_id])}}" class="btn btn-primary">Add To Home</a>

            @elseif ($cat->status == 2)
            <a href="{{route('delfromhome', [$cat->cat_id])}}" class="btn btn-danger">Delete From Home</a>
            
            @elseif ($cat->status == 3)
            <span style="color:red;">Inactive</span>

            @endif
            </td>
            <td>{{$cat->sequence_list}}</td>
            <td class="td-actions text-right">
               <a href="{{route('EditCategory',$cat->cat_id)}}" rel="tooltip" class="btn btn-success"><i class="fa fa-edit"></i></a>
               <!--<a href="{{route('DeleteCategory',$cat->cat_id)}}" onClick="return confirm('Are you sure you want to permanently remove this Category.')" rel="tooltip" class="btn btn-danger"><i class="fa fa-trash"></i></a>-->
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
  {{ $category->render("pagination::bootstrap-4") }}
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
