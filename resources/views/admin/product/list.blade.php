@extends('admin.layout.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/switchery/0.8.2/switchery.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/switchery/0.8.2/switchery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js" ></script>
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

<style>
    .material-icons{
        margin-top:0px !important;
        margin-bottom:0px !important;
    }
    .enable_disable_offer_btn_mainbox {
		display: flex;
		gap: 15px;
		justify-content: end;
	}
	
	.enable_disable_offer_btn_list a {
		padding: 6px 26px !important;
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
      <h1 class=""><b>{{ __('keywords.Product')}} {{ __('keywords.List')}}</b></h1>
      </div>
       <!--div class="col-md-6">
      <a href="{{route('AddProduct')}}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">{{ __('keywords.Add')}}</a>
      </div-->
       <div class="col-md-6">
		   <div class="enable_disable_offer_btn_mainbox">
				<div class="enable_disable_offer_btn_list">
					<?php
						if($getofferStatus && $getofferStatus->po_status == 1) {
							$button = "Disable Offer";
						} else {
							$button = "Enable Offer";
						}
					?>
			   		<a href="{{route('offerEnDi')}}" class="btn btn-primary p-1 ml-auto">{{$button}}</a>
			   </div>
			<div class="enable_disable_offer_btn_list"><a href="{{route('AddProductmulti')}}" class="btn btn-primary p-1 ml-auto">{{ __('keywords.Add')}}</a></div>
		</div>
      
      </div>
       </div>
    </div>
	<br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
               <form id="form-filter" action="{{route('productlist')}}" method="get" >
               <input type="hidden" name="per_page" class="per_page" id="per_page" value="{{$per_page ?? 20}}">
                        <div class="form-row">
                            <div class="col-lg-4">
                            <lable>Product Name :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_productname')) ? Request::get('search_productname') : '' }}" name="search_productname" aria-controls="editable-sample" class="form-control medium" placeholder="Product Name"/>
                            </div>  
                            <div class="col-lg-4">
                            <lable>Sub Category :</lable>
                            <select name='search_category' id="search_category" class="form-control">
                            <option value="">Select Sub Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{$cat->cat_id}}" {{ Request::get('search_category') == $cat->cat_id ? 'selected' : '1' }}>{{$cat->title}}</option>
                                @endforeach
                            </select>
                            </div>  
                            <div class="col-lg-4">
                            <lable>Barcode :</lable>
                            <input type="text" value="{{ !empty(Request::get('search_barcode')) ? Request::get('search_barcode') : '' }}" name="search_barcode" aria-controls="editable-sample" class="form-control medium" placeholder="Barcode"/>
                            </div>
                            <div class="col-lg-4">
                            <lable>Select Vendor:</lable>
                            <select name='vendor_id' id="vendor_id" class="form-control">
                            <option value="">Select Vendor </option>
                                @foreach($vendorList as $vendor)
                                    <option value="{{$vendor->id}}" {{ Request::get('vendor_id') == $vendor->id ? 'selected' : '1' }}>{{$vendor->store_name}}</option>
                                @endforeach
                            </select>
                            </div>
                            
                            
                            
                             </div>
                            <div class="form-row">
                                <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary btn-search form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <a href="{{route('productlist')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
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
<div class="container"><br>    
<table id="datatableDefault" class="table table-striped text-nowrap w-100">
@if(count($product)>0)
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
            <th>Barcode</th>
            <th>{{ __('keywords.Product Id')}}</th>
            <th>{{ __('keywords.Category')}}</th>
            <!--<th>{{ __('keywords.Type')}}</th>-->
            <th>Hide</th>
            <th>{{ __('keywords.Product')}} {{ __('keywords.Name')}}</th>
            <th>{{ __('keywords.Product')}} {{ __('keywords.Image')}}</th>
            <th>Vendor Name</th>
            <th class="text-right">{{ __('keywords.Actions')}}</th>
        </tr>
    </thead>
    <tbody>
           @if(count($product)>0)
          @php $i=1; @endphp
          @foreach($product as $products)
        <tr>
            <td class="text-center">{{$i}}</td>
            
            <?php
            $varient = DB::table('product_varient')->where('product_id',$products->product_id)->pluck('ean')->toArray();
            $varient_string = implode(",", $varient);
            $product_slug = \Str::slug($products->product_name,'-').'-'.$products->product_id;
            ?>
            <td>{{$varient_string}}</td>
            <td>{{$products->product_id}}</td>
            <td> {{$products->title}}</td>
            <td><input type="checkbox" data-id="{{ $products->product_id }}" name="status" class="js-switch" {{ $products->hide == 1 ? 'checked' : '' }}></td>
            <!--<td> {{$products->type}}</td>-->
            <td><a href="{{env('FRONTEND_URL').'product-details/'.$product_slug}}" target="_blank">{{$products->product_name}}</a></td>
            <td class="text-center"><img src="{{$url_aws.$products->product_image}}" alt="image"  style="width:50px;height:50px; border-radius:50%"/></td>
            <th>{{$products->store_name}}</th>
            <td class="td-actions text-right">
            <a href="{{route('EditProduct',$products->product_id)}}" rel="tooltip" class="btn btn-success">
            <i class="fa fa-edit"></i>
            </a>
            <a href="{{route('varient',$products->product_id)}}" rel="tooltip" class="btn btn-primary">
            <i class="fa fa-cubes"></i>
            </a>
            <!--<a href="{{route('DeleteProduct',$products->product_id)}}" onClick="return confirm('Are you sure you want to permanently remove this Product.')" rel="tooltip" class="btn btn-danger">-->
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
<div class="pull-right mb-1" style="float: right;">
  {{ $product->withQueryString()->links("pagination::bootstrap-4") }}
</div>
    </div>
    </div>
    </div>
    </div>
    </div>
    <div>
    </div>
    <script>
    $(document).ready(function(){
    $('.js-switch').change(function () {
        let status = $(this).prop('checked') === true ? 1 : 0;
        let product_id = $(this).data('id');
        $.ajax({
            type: "GET",
            dataType: "json",
            //url: '{{ route("hideprod") }}',
            url:"{{ENV('APP_URL')}}changeStatus",
            data: {'status': status, 'product_id': product_id},
            success: function (data) {
                console.log(data.message);
            }
        });
    });
});
</script>
     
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

    let elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));

    elems.forEach(function(html) {
    let switchery = new Switchery(html,  { size: 'small' });
    });
    </script>

     
    @endsection
</div>