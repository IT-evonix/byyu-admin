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



      <h1 class="card-title"><b>Gift Vouchers</b></h1>

      </div>

       <div class="col-md-6">

      <a href="{{route('reward')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>

      </div>

       </div>

    </div>

<div class="container"> <br>   
<form action="{{route('RewardList')}}" method="get" >
                        <div class="form-row">
                            <div class="col-lg-2">
                            <lable>NAME :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_name')) ? Request::get('search_name') : '' }}" name="search_name" aria-controls="editable-sample" class="form-control medium" placeholder="search name"/>
                            </div>
                            <div class="col-lg-2">
                            <lable> EXPIRY DAYS :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_expirydays')) ? Request::get('search_expirydays') : '' }}" name="search_expirydays" aria-controls="editable-sample" class="form-control medium" placeholder="search expiry days"/>
                            </div>
                            <div class="col-lg-2">
                            <lable> AMOUNT :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_amount')) ? Request::get('search_amount') : '' }}" name="search_amount" aria-controls="editable-sample" class="form-control medium" placeholder="search amount"/>
                            </div>
                            <div class="col-lg-2">
                            <lable> EXPIRY DATE :</lable>
                            <input type="DATE" value="{{ !empty(Request::get('search_expirydate')) ? Request::get('search_expirydate') : '' }}" name="search_expirydate" aria-controls="editable-sample" class="form-control medium" placeholder="search expiry date"/>
                            </div>
                            <div class="col-lg-2">
                            <lable> GIFT CODE :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_giftcode')) ? Request::get('search_giftcode') : '' }}" name="search_giftcode" aria-controls="editable-sample" class="form-control medium" placeholder="search gift code"/>
                            </div>

                             </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <a href="{{route('RewardList')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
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

            <th>Expiry Days</th>

            <th>Amount</th>

            <th>Expiry Date</th> 

            <th>Gift code</th>

            <!--<th>image</th>-->

            <th>Action</th>

           

            

        </tr>

    </thead>

        <tbody>

        

        @if(count($data_rewards)>0)

        @php $i=1; @endphp

        @foreach($data_rewards as $rew)



        <tr>

        <td class="text-center">{{$i}}</td>

        <td>{{$rew->reward_name}}</td>

        <td>{{$rew->expiry_days}}</td>

        <td>{{$rew->reward_amount}}</td>

         <td>{{$rew->expiry_date}}</td> 

        <td>{{$rew->coupon_code}}</td>

        <!--<td class="text-center"><img src="{{$rew->image}}" alt="image"  style="width:50px;height:50px; border-radius:50%"/></td>-->

      

        <td class="td-actions text-center">

        <a href="{{route('rewardedit', $rew->reward_id)}}" rel="tooltip" class="btn btn-success">

        <i class="fa fa-edit"></i>

        </a>

        <!--<a href="{{route('rewarddelete', $rew->reward_id)}}" onClick="return confirm('Are you sure you want to permanently remove this Category.')" rel="tooltip" class="btn btn-danger">-->

        <!--    <i class="fa fa-trash"></i>-->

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

<div class="pull-right mb-1" style="float: right;">
  {{ $data_rewards->withQueryString()->links("pagination::bootstrap-4") }}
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

