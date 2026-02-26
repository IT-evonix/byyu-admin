@extends('store.layout.app')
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
             <div class="col-md-12">
              <div class="card">
                <div class="card-header card-header-primary">
                  <h4 class="card-title">{{ __('keywords.Update Price/Mrp')}}</h4>
                 </div>
                   	<br>
                    <div class="container-fluid">
                     <div class="row">
                    <div class="col-lg-12">
                                   <form action="{{route('stt_product')}}" method="get" >
                                            <div class="form-row">
                                                <div class="col-lg-3">
                                                <lable>Product Name :</lable>
                                                <input type="text" value="{{ !empty(Request::get('search_productname')) ? Request::get('search_productname') : '' }}" name="search_productname" aria-controls="editable-sample" class="form-control medium" placeholder="Product Name"/>
                                                </div>  
                                              
                                                 <div class="form-group col-md-2 noBottomMargin">
                                                     <br>
                                                     <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                                                 </div>
                                                <div class="form-group col-md-2 noBottomMargin">
                                                    <br>
                                                    <a href="{{route('stt_product')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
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
                    <table id="datatableDefault" class="table text-nowrap w-100 table-striped">
                    <thead class="thead-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th>{{ __('keywords.Product')}} {{ __('keywords.Name')}}</th>
                                <th>{{ __('keywords.ID')}}</th>
                                <th>Discounted Price</th>
                                <th>Selling Price</th>
                                <th>Buying Price</th>
                                <th>{{ __('keywords.Add Price/Mrp')}}</th>
                                <th>{{ __('keywords.Actions')}}</th>
                            </tr>
                        </thead>
                        <tbody>  
                              @if(count($selected)>0)
                      @php $i=1; @endphp
                      @foreach($selected as $sel)
                    <tr>
                        <td class="text-center">{{$i}}</td>
                        <td><p>{{$sel->product_name}}({{$sel->quantity}} {{$sel->unit}})</p></td>
                        <td><b>{{$sel->p_id}}</b></td>
                        <td>{{$sel->price}}</td>
                        <td>
                            {{$sel->mrp}}
                        </td>
                        <td>{{$sel->buyingprice}}</td>
                        <td>
                            
                         <form class="forms-sample" action="{{route('price_update', $sel->p_id)}}" method="post" enctype="multipart/form-data">
                          {{csrf_field()}}
                          <div class="col-md-12">
                          <div class="col-md-12" style="float:left">
                             <div class="form-group">
                              <label class="bmd-label-floating">Selling Price</label>
                              <input type="number" step="0.01" name="mrp" class="form-control" value="{{$sel->mrp}}">
                            </div>
                            <div class="form-group">
                              <label class="bmd-label-floating">Discounted Price</label>
                              <input type="number" step="0.01" name="price" class="form-control" value="{{$sel->price}}">
                            </div>  
                            <div class="form-group">
                              <label class="bmd-label-floating">Buying Price</label>
                              <input type="number" step="0.01" name="buying_price" class="form-control" value="{{$sel->buyingprice}}">
                            </div>
                            <div class="form-group">
                             <button type="submit" class="btn btn-primary"> <i class="fa fa-plus"></i></button>
                             </div>
                          </div>
                        
                          </form>
                          </div>
                        </td>
                        <td class="td-actions text-right">
                           <a href="{{route('delete_product', $sel->p_id)}}" rel="tooltip" class="btn btn-danger">
                                <i class="material-icons">close</i>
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
                      {{ $selected->render("pagination::bootstrap-4") }}
                    </div>
                    </div>
                </div>
              </div>
            </div>
			</div>
          </div>

@endsection




