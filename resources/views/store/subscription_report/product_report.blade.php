@extends('store.layout.app')
<style>
    @media screen {
  #printSection {
      display: none;
  }
}

@media print {
  body * {
    visibility:hidden;
  }
  #printSection, #printSection * {
    visibility:visible;
  }
  #printSection {
    position:absolute;
    left:0;
    top:0;
  }
}



.dot1 {
  height: 15px;
  width: 15px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
}

.dot2 {
  height: 15px;
  width: 15px;
  background-color:#18d26b !important;
  border-radius: 50%;
  display: inline-block;
}

.dot3 {
  height: 15px;
  width: 15px;
  background-color:red;
  border-radius: 50%;
  display: inline-block;
}

.dot4 {
  height: 15px;
  width: 15px;
  background-color:orange;
  border-radius: 50%;
  display: inline-block;
}

.dot5 {
  height: 15px;
  width: 15px;
  background-color:blue;
  border-radius: 50%;
  display: inline-block;
}

#modaldialogss {
    max-width: 650px;
    margin: 1.75rem auto;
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
      <h4 class="card-title ">Product Report</h4>
    </div>
	<br>
	      <div class="container-fluid">
                     <div class="row">
                    <div class="col-lg-12">
                                   <form action="{{route('produt_report')}}" method="get" >
                                            <div class="form-row">
                                                  <div class="col-lg-3">
                                                <lable>Product Name :</lable>
                                                <input type="text" value="{{ !empty(Request::get('search_productname')) ? Request::get('search_productname') : '' }}" name="search_productname" aria-controls="editable-sample" class="form-control medium" placeholder="Product Name"/>
                                                </div>      
                                                <div class="col-lg-3">
                                                <lable>Barcode:</lable>
                                                <input type="text" value="{{ !empty(Request::get('search_barcode')) ? Request::get('search_barcode') : '' }}" name="search_barcode" aria-controls="editable-sample" class="form-control medium" placeholder="Product Barcode"/>
                                                </div>  
                                              
                                                 <div class="form-group col-md-2 noBottomMargin">
                                                     <br>
                                                     <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                                                 </div>
                                                <div class="form-group col-md-2 noBottomMargin">
                                                    <br>
                                                    <a href="{{route('produt_report')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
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
<div class="container"> <br> 
<table id="datatableDefault1" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
       <tr>
        <th class="text-center">#</th>
        <th>Product Name</th>
        <th>Barcode </th>
        <th>Buying Price</th>
        <th>Selling Price</th>
        <th>Discounted Price</th>
        <!--<th>Brand</th>-->
        <th>Category</th>
        </tr>
    </thead>
    <tbody>
           @if(count($product)>0)
          @php $i=1; @endphp
          @foreach($product as $prd)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$prd->product_name}}</td>
            <td>{{$prd->ean}}</td>
            <td>{{$prd->buyingprice}}</td>
            <td>{{$prd->mrp}}</td>
            <?php
             $sellingprice =  DB::table('deal_product')->where('varient_id',$prd->varient_id)->select('deal_price')->first();
            ?>
            @if($sellingprice)
             <td>{{@$sellingprice->deal_price}}</td>
            @else
            <td>{{@$prd->price}}</td>
            @endif
            <!--<td></td>-->
            <td>{{$prd->title}}</td>
            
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
@endsection
</div>