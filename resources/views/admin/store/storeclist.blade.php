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
<div class="card">    
<div class="card-header card-header-primary">
       <div class="row">
    <div class="col-md-6">
      <h1 class="card-title"><b>Vendor {{ __('keywords.List')}}</b></h1>
      </div>
       <div class="col-md-6">
      <a href="{{route('store')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>
      </div>
       </div>
    </div>
    
       <!-- filter section start -->
       <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <form id="form-filter" action="{{ route('storeclist') }}" method="get">
                            <input type="hidden" name="per_page" class="per_page" id="per_page" value="{{$per_page ?? 20}}">

                                <div class="form-row">
                                    <div class="col-lg-3">
                                        <label>Vendor Name :</label>
                                        <input type="text" value="{{ !empty(Request::get('search_vendorname')) ? Request::get('search_vendorname') : '' }}" name="search_vendorname" aria-controls="editable-sample" class="form-control medium" placeholder="Vendor Name" />
                                    </div>
                                    <div class="col-lg-3">
                                        <label>City :</label>
                                        <input type="text" value="{{ !empty(Request::get('search_city')) ? Request::get('search_city') : '' }}" name="search_city" aria-controls="editable-sample" class="form-control medium" placeholder="City" />
                                    </div>
                                    <div class="col-lg-3">
                                        <label> Mobile :</label>
                                        <input type="text" value="{{ !empty(Request::get('search_phone')) ? Request::get('search_phone') : '' }}" name="search_phone" aria-controls="editable-sample" class="form-control medium" placeholder="Phone" />
                                    </div>
                                    <div class="col-lg-3">
                                        <label>Email :</label>
                                        <input type="text" value="{{ !empty(Request::get('search_email')) ? Request::get('search_email') : '' }}" name="search_email" aria-controls="editable-sample" class="form-control medium" placeholder="Email" />
                                    </div>



                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-2 noBottomMargin">
                                        <br>
                                        <input type="submit" name="submit" value="Search" class="btn btn-primary btn-search form-control">
                                    </div>
                                    <div class="form-group col-md-2 noBottomMargin">
                                        <br>
                                        <a href="{{ route('storeclist') }}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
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
<table id="datatableDefault" class="table text-nowrap w-100 table-striped">
    
     @if(count($city)>0)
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
                      <th>{{ __('keywords.Profile Pic')}}</th>
                      <th>Vendor Name</th>
                      <th>{{ __('keywords.City')}}</th>
                      <th>{{ __('keywords.Mobile')}}</th>
                      <th>{{ __('keywords.Email')}}</th>
                      <th>{{ __('keywords.orders')}}</th>
                      <th>{{ __('keywords.Details')}}</th>
                      <th align="center">{{ __('keywords.Action')}}</th>
                    </thead>
                    <tbody>
                         @if(count($city)>0)
                          @php $i=1; @endphp
                          @foreach($city as $cities)
                            <tr>
                                <td class="text-center">{{$i}}</td>
                                <td><img src="{{url($cities->store_photo)}}" alt="{{$cities->store_photo}}" style="width:50px;height:50px; border-radius:50%"></td>

                                <td>{{$cities->store_name}}</td>
                                <td>{{$cities->city}}</td>
                                <td>{{$cities->phone_number}}</td>
                                <td>{{$cities->email}}</td>
                               
                                <td><a href="{{route('admin_vendor_orders', $cities->id)}}" rel="tooltip">
                                <i class="fa fa-cubes" style="color:green"></i></a></td>
                                 <td> <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$cities->id}}">{{ __('keywords.Details')}}</button>
                                </td>
                                <td class="td-actions text-center">
                    
                                    <a href="{{route('storedit', $cities->id)}}" button type="button" class="btn btn-success">
                                        <i class="fa fa-edit"></i>
                                    </button></a>
                                    <!-- <a href="{{route('storedelete', $cities->id)}}" button type="button" class="btn btn-danger"  onClick="return confirm('Are you sure you want to permanently remove this Store.This store may have orders Please check its panel.')" rel="tooltip" >-->
                                    <!--    <i class="fa fa-trash"></i>-->
                                    <!--</button></a>-->
                                 
                                    @if($cities->store_status==1)
                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModal2{{$cities->id}}">
                                        <i class="fa fa-unlock-alt"></i>
                                   </button>
                                   
                                    @else
                                    <!-- <a href="{{route('storeunhide', $cities->id)}}" button type="button" class="btn btn-primary"  onClick="return confirm('Are you sure you want to Active this Store.')" rel="tooltip" >-->
                                    <!--    <i class="fa fa-lock"></i>-->
                                    <!--</button></a>-->
                                    @endif
                             <!--         <a target="_blank" rel="noopener noreferrer" href="{{route('secret-store-login', $cities->id)}}" style=" background-color:black" button type="button" class="btn btn-success">
                                       <i class="fa fa-user-secret"></i> -->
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
</table><br>
 <div class="pull-right mb-1" style="float: right;">
  {{ $city->render("pagination::bootstrap-4") }}
</div>
</div>
</div>
</div>
</div>
</div>
<div>
    <!--/////////reject orders///////////-->
@foreach($city as $cities)
        <div class="modal fade" id="exampleModal2{{$cities->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        	<div class="modal-dialog" role="document">
        		<div class="modal-content">
        			<div class="modal-header">
        				<h5 class="modal-title" id="exampleModalLabel">{{ __('keywords.Mark Inactive')}}(<b>{{$cities->store_name}}</b>)</h5>
        					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
        						<span aria-hidden="true">&times;</span>
        					</button>
        			</div>
        			<!--//form-->
        		<form class="forms-sample" action="{{route('storehide', $cities->id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
        			<div class="row">
        			  <div class="col-md-3" align="center"></div>  
                      <div class="col-md-6" align="center">
                          <br>
                        <div class="form-group">
                           <label>{{ __('keywords.Inactive Reason')}}</label>    
        		     	   <textarea name="cause" row="5" pattern="[A-Za-z\s]{0,50}" required></textarea>
        			    </div><br>
        			<button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
        			</div>
        			</div>
        			  
                    <div class="clearfix"></div>
        			</form>
        		
        		</div>
        	</div>
        </div>
 @endforeach
    </div>
@foreach($city as $cities)  
<div class="modal fade" id="exampleModal1{{$cities->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="container">
     
    	<div class="modal-dialog" role="document">
    		<div class="modal-content">
    			<div class="modal-header">
    				<h5 class="modal-title" id="exampleModalLabel"><b>{{$cities->store_name}} Profile</b> (@if($cities->store_status==1)
                                   <span style="color:green"><b>Active</b></span>
                                    @else
                                   <span style="color:red"><b>Inactive</b></span>
                                    @endif)</h5>
    					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
    						<span aria-hidden="true">&times;</span>
    					</button>
    			</div>
        <div class="material-datatables">
              <form role="form" method="post" action="" >
            <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%" data-background-color="purple">

                
                <tbody>
                    <tr>
                        <td colspan="3">
                            <table class="table">
                                <tr>
                                    <td valign="top" style="width:100%">
                                    <strong> {{ __('Vendor Name')}} : </strong> {{$cities->store_name}}
                                    <br />
                                      <strong>{{ __('keywords.Owner Name')}} : </strong>{{$cities->employee_name}}<br/>
                                        <strong>{{ __('keywords.Contact')}} : </strong>{{$cities->phone_number}}<br/> 
                                    <strong>  {{ __('keywords.Email')}} : </strong>{{$cities->email}}
                                    <br />
                                    <strong>  {{ __('keywords.Time_Slot')}} : </strong>{{$cities->store_opening_time}} - {{$cities->store_closing_time}}
                                    <br />
                                    <strong>  {{ __('keywords.Address')}} : </strong>{{$cities->address}}
                                    <br />
                                     <strong> {{ __('keywords.Orders Per Time Slot')}} : </strong> {{$cities->orders}}
                                    <br />
                                      <strong>{{ __('keywords.Admin Share')}} : </strong>{{$cities->admin_share}} %<br/>
                                    </td>
                                   
                                    
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <th>{{ __('keywords.ID')}}</th>
                        <th>{{ __('keywords.ID number')}}</th>
                        <!-- <th>{{ __('keywords.ID photo')}}</th> -->
                    </tr>
                    <tr>
                        <td>{{$cities->id_type}}</td>
                        <td>{{$cities->id_number}}</td>
                      <!--   <td><a class="btn btn-default" href="{{$url_aws.$cities->id_photo}}">see ID photo</a></td> -->
                    </tr>
                                       <tr>
                       
                    </tr>
                   
                   
                </tbody>
            </table>
            </form>
        </div>
         <div class="modal-footer">
       <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">{{ __('keywords.Close')}}</button>
      </div>
    </div>
    
    <!-- end content-->
</div></div>
                            <!--  end card  -->
	
		</div>
	</div>

    @endforeach
    @endsection
</div>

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
