@extends('admin.layout.app')
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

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
      <h4 class="card-title ">Referral Code Report</h4>
</div>


<br>
    <div class="container-fluid">
    <div class="row">
    <div class="col-lg-12">
    
    
    <form action="{{route('use_referral_code_report')}}" method="get" > 
    <div class="form-row">
    <div class="col-lg-6">
    <lable>Referral Code :</lable>
    <input type="text" value="{{ !empty(Request::get('referral_code')) ? Request::get('referral_code') : '' }}" name="referral_code" id="referral_code" aria-controls="editable-sample" class="form-control medium" placeholder="Referral Code"/>
    </div>  
    <div class="form-group col-md-2 noBottomMargin">
    <br>
    <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
    </div>
    <div class="form-group col-md-2 noBottomMargin">
    <br>
    <a href="{{route('use_referral_code_report')}}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
    </div>
    </div>
    </form> 
    
    
    </div>
    </div>
    </div>    

    
   
<div class="container"> <br> 
<table id="datatableDefault1" class="table text-nowrap w-100 table-striped">
    <thead class="thead-light">
        <tr>
            <th>#</th>
            <th>{{ __('keywords.User')}} {{ __('keywords.Name')}}</th>
            <th>{{ __('keywords.User Phone')}}</th>
            <th>User Email</th>
            <th>Referral Code</th>
            <th>Registration Date</th>
        </tr>
    </thead>
    <tbody>
           @if(count($users)>0)
          @php $i=1; @endphp
          @foreach($users as $user)
        <tr>
            <td class="text-center">{{$i}}</td>
            <td>{{$user['name']}}</td>
            <td>{{$user['user_phone']}}</td>
            <td>{{$user['email']}}</td>
            <td>{{$user['referral_code']}}</td>
            <td>{{date('d M,Y',strtotime($user['reg_date']))}}</td>
        </tr>
          @php $i++; @endphp
                 @endforeach
                  @else
                    <tr>
                      <td colspan="8">{{ __('keywords.No data found')}}</td>
                    </tr>
                  @endif
    </tbody>
</table><br>

</div>  
</div>
</div>
</div>
</div>
<div>
    </div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
$(function(){
$("input[name='amt']").on('input', function (e) {
$(this).val($(this).val().replace(/[^0-9\.]/g, ''));
});
});
</script>


<script>
$('#myTable').DataTable( {
dom: 'Bfrtip',
buttons: [
'copy', 'excel', 'pdf'
]
} );



    </script>
    @endsection
</div>