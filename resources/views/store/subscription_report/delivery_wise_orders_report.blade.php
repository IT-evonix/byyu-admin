@extends('store.layout.app')
<link href="{{url('assets/select/styles/multiselect.css')}}" rel="stylesheet"/>
<script src="{{url('assets/select/scripts/multiselect.min.js')}}"></script>
<style>
#testSelect1_multiSelect {
width: 100%;
}

#testSelect1ss{
    padding-top:18px !important;
}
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
      <h4 class="card-title ">Delivery Orders Report</h4>
    </div>
<br>
<div class="container-fluid">
 <div class="row">
<div class="col-lg-12">
                   
                    <form action="{{route('delivery_wise_orders_report')}}" method="get" >
                        <div class="form-row">
                         
                            <div class="col-lg-3">
                                <lable>Delivery From Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('from_order_date')) ? Request::get('from_order_date') : '' }}" name="from_order_date"  id="from_order_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            <div class="col-lg-3">
                                <lable>Delivery To Date :</lable>
                                <input type="date" value="{{ !empty(Request::get('to_order_date')) ? Request::get('to_order_date') : '' }}" name="to_order_date" id="to_order_date" aria-controls="editable-sample" class="form-control medium" />
                            </div>
                            <br><br><br>
                            
                            
                             <div class="form-group col-md-2 noBottomMargin">
                                 <br>
                                 <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                             </div>
                            <div class="form-group col-md-2 noBottomMargin">
                                <br>
                                <?php $orders_statuss="orders_status=".$orders_status;?>
                                <a href="{{route('delivery_wise_orders_report',$orders_statuss)}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
                             </div>
                            
                             </div>
                        </form> 
                        
        <!--<a type="button" class="btn btn-success" onclick=export_all_reports();>Export All</a>-->

</div>
</div>
</div>
<div class="container"> <br> 
<table id="datatableDefault" class="table table-striped text-nowrap w-100">
    <thead class="thead-light">
        <tr>
        <th class="text-center">#</th>
        <th>Driver Name</th>
        <th>Driver Phone No</th>
        <th>Confirmed Orders</th>
        <th>Out For Delivery Orders</th>
        <th>Completed Orders</th>
        </tr>
    </thead>
    <tbody>
           @if(count($ord)>0)
          @php $i=1; @endphp
          @foreach($ord as $ords)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$ords['boy_name']}}</td>
            <td>{{$ords['boy_phone']}}</td>
            <td>{{$ords['con_order']}}</td>
            <td>{{$ords['out_order']}}</td>
            <td>{{$ords['com_order']}}</td>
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
<br><br><br><br>
                       
<script>
    
document.multiselect('#testSelect1')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});

function enable() {
document.multiselect('#testSelect1').setIsEnabled(true);
}

function disable() {
document.multiselect('#testSelect1').setIsEnabled(false);
}


    
</script>                  


    @endsection
</div>
