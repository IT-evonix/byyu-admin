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
</style>
@section ('content')
<div class="container-fluid">
   <div class="row">
      <div class="col-lg-12">
         <div class="card">
            <div class="card-header card-header-primary">
               <h4 class="card-title ">User Subscription Analytics </h4>
            </div>
            <hr>
            <div class="container">
               <br>    
               <table id="datatableDefault1" class="table">
                  <thead class="thead-light">
                     <tr>
                        <th>#</th>
                        <th>{{ __('keywords.User')}} {{ __('keywords.Name')}}</th>
                        <th>{{ __('keywords.User Phone')}}</th>
                        <th>{{ __('keywords.User Email')}}</th>
                        <th>{{ __('keywords.Registration Date')}}</th>
                        <th> Subscriber/Non-Subscriber </th>
                        <th> Subscription Active/Inactive </th>
                     </tr>
                  </thead>
                  <tbody>
                     @if(count($user_sub_analytics)>0)
                     @php $i=1; @endphp
                     @foreach($user_sub_analytics as $user_sub_analytics)
                     <tr class="<?php if($user_sub_analytics->is_subscribe_active_inactive=='Inactive') {echo "text-danger"; }else{ echo "text-success";}?>">
                        <td class="text-center">{{$i}}</td>
                        <td>{{$user_sub_analytics->name}}</td>
                        <td>{{$user_sub_analytics->user_phone}}</td>
                         <?php if($user_sub_analytics->name=='User'){ ?>
                         <td class="text-warning"> -- Incomplete Registration -- </td>
                         <?php 
                         }else{
                         ?>
                         <td>{{$user_sub_analytics->email}}</td>
                        <?php } ?>      
                        <td>{{$user_sub_analytics->reg_date}}</td>
                        <td>{{$user_sub_analytics->is_subscribe}}</td>
                        <td>{{$user_sub_analytics->is_subscribe_active_inactive}}</td>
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