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

      <h1 class="card-title"><b>Age Filter List</b></h1>

      </div>

       <div class="col-md-6">

      <a href="{{route('Addagefilter')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>

      </div>

       </div>

    </div>

<div class="container"> <br>
<form action="{{route('agefilter')}}" method="get" >
                        <div class="form-row">
                            <div class="col-lg-4">
                            <lable>MIN AGE :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_minage')) ? Request::get('search_minage') : '' }}" name="search_minage" aria-controls="editable-sample" class="form-control medium" placeholder="min age"/>
                            </div>
                            <div class="col-lg-4">
                            <lable>MAX AGE :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_maxage')) ? Request::get('search_maxage') : '' }}" name="search_maxage" aria-controls="editable-sample" class="form-control medium" placeholder="max age"/>
                            </div>
        

                             </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <a href="{{route('agefilter')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                             </div>
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="Export" value="Export All" class="btn btn-success form-control">
                             </div>
                            </div>
                        </form>     

<table id="datatableDefault1" class="table text-nowrap w-100 table-striped">

    <thead class="thead-light">

        <tr>

            <th class="text-center">#</th>

            <th>Min Age</th>

            <th>Max Age</th>

            <th>Action</th>

        </tr>

    </thead>

        <tbody>

        

        @if(count($member)>0)

        @php $i=1; @endphp

        @foreach($member as $cat)

        <tr>

        <td class="text-center">{{$i}}</td>

        <td>{{$cat->min_age}}</td>

        <td>{{$cat->max_age}}</td>

        <td class="td-actions text-center">

        <a href="{{route('Editagefilter',$cat->id)}}" rel="tooltip" class="btn btn-success">

        <i class="fa fa-edit"></i>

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

</div>

</div>

<br><br><br>

</div>

</div>

</div>

<div>

</div>

</div>

@endsection

