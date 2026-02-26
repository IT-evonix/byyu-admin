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



      <h1 class="card-title"><b>Manage Banners</b></h1>

      </div>

       <div class="col-md-6">

      <a href="{{route('eventadd')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>

      </div>

       </div>

    </div>

<div class="container"> <br>     
<form action="{{route('eventlist')}}" method="get" >
                        <div class="form-row">
                            <div class="col-lg-4">
                            <lable> Banner Name :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_eventname')) ? Request::get('search_eventname') : '' }}" name="search_eventname" aria-controls="editable-sample" class="form-control medium" placeholder="search event name"/>
                            </div>

                            <div class="col-lg-4">
                            <lable> Banner Sequence :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_eventseq')) ? Request::get('search_eventseq') : '' }}" name="search_eventseq" aria-controls="editable-sample" class="form-control medium" placeholder="search event sequence"/>
                            </div>


                             </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>

                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <a href="{{route('eventlist')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                             </div>
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 
                                 <input type="submit" name="Export" value="Export All" class="btn btn-success form-control">
                             </div>
                            </div>
                        </form>

<table id="datatableDefault" class="table text-nowrap w-100 table-striped">

    <thead class="thead-light">

        <tr>

            <th class="text-center">#</th>

            <th>Name</th>
            <th>Description</th>
            <th>Sequence</th>
             <th>Status</th>
             <th>Platform</th>

            <!--<th>{{ __('Add / Delete From Homepage')}}</th>-->

            <th>Action</th>

        </tr>

    </thead>

        <tbody>

        

        @if(count($events_list)>0)

        @php $i=1; @endphp

        @foreach($events_list as $rew)



        <tr>

        <td class="text-center">{{$i}}</td>

        <td>{{$rew->event_name}}</td>

        <td>{{$rew->event_description}}</td>

        <td>{{$rew->sequence}}</td>

        <td>@if($rew->status == 1)

            <span style="color:green;">Active</span>

            @else

            <span style="color:red;">Inactive</span>

            @endif

        </td>
        
         <td>{{ucwords($rew->platform)}}</td>
        
        <!--<td>@if ($rew->status == 1)-->
        <!--    <a href="{{route('add2homeevent', [$rew->id])}}" class="btn btn-primary">add</a>-->
        <!--    @endif-->
        <!--    @if ($rew->status == 3)-->
        <!--    <a href="{{route('delfromhomeevent', [$rew->id])}}" class="btn btn-danger">delete</a>-->
        <!--    @endif-->
        <!--    @if ($rew->status == 2)-->
        <!--    <span style="color:red;">Inactive</span>-->
        <!--    @endif-->
        <!--</td>-->

        <td class="td-actions text-center">

        <a href="{{route('Editevent', $rew->id)}}" button type="button" class="btn btn-success">

        <i class="material-icons">edit</i>

        </button></a>

        <!--<a href="{{route('walletdelete', $rew->id)}}" onClick="return confirm('Are you sure you want to permanently remove this Category.')" rel="tooltip" class="btn btn-danger">-->

        <!--<i class="fa fa-trash"></i>-->

        <!--</a>-->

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

<br>

 <div class="pull-right mb-1" style="float: right;">

  {{ $events_list->render("pagination::bootstrap-4") }}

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

