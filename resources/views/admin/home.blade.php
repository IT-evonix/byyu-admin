@extends('admin.layout.app')

@section ('content')
<style>
    .highcharts-credits {
        display: none !important;
    }
@media (min-width: 992px){
#app{
height: 50%;
}
}
</style>

<div class="row">
  <div class="col-lg-9">
    <div class="row mb-3">
        <div class="col-lg-12">
            <h2 class="mb-4" style="font-size: 1.5rem; font-weight: normal;">Date Range Filter</h2>
            <form action="{{ route('adminHome') }}" method="GET" id="dateFilterForm">
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="fromdate" class="form-label">From Date</label>
                        <input type="date" class="form-control" name="fromdate" id="fromdate" value="{{ old('fromdate', $fromDate ?? '') }}"/>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="todate" class="form-label">To Date</label>
                        <input type="date" class="form-control" name="todate" id="todate" value="{{ old('todate', $toDate ?? '') }}"/>
                    </div>
                    <div class="form-group col-md-4 align-self-end">
                        <input type="submit" class="btn btn-primary mr-2" value="Submit">
                        <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

  <script>
    function resetForm() {
        document.getElementById('fromdate').value = '';
        document.getElementById('todate').value = '';
        window.location.href = "{{ route('adminHome') }}";
    }
  </script>
  <!-- BEGIN row -->
        <div class="row">
          <!-- BEGIN col-6 -->
          <!--<div class="col-xl-6">-->
            <!-- BEGIN card -->
          <!--  <div class="card mb-3">-->
              <!-- BEGIN card-img-overlay -->
          <!--    <div class="card-img-overlay d-block d-lg-none bg-blue rounded"></div>-->
              <!-- END card-img-overlay -->
              
              <!-- BEGIN card-img-overlay -->
          <!--    <div class="card-img-overlay d-none d-md-block rounded"></div>-->
              <!-- END card-img-overlay -->
              
              <!-- BEGIN card-img-overlay -->
              <!-- <div class="card-img-overlay d-none d-md-block bottom-0 top-auto">
          <!--      <div class="row">-->
          <!--        <div class="col-md-8 col-xl-6"></div>-->
          <!--        <div class="col-md-4 col-xl-6 mb-n2">-->
          <!--          <img src="{{url('assets/img/thisweek_img.png')}}" alt="" class="d-block ml-n3 mb-5" style="max-height: 310px" />-->
          <!--        </div>-->
          <!--      </div>-->
          <!--    </div> -->
              <!-- END card-img-overlay -->
              
              <!-- BEGIN card-body -->
              <!--<div class="card-body position-relative thisweek_box">-->
                <!-- BEGIN row -->
              <!--  <div class="row">-->
                  <!-- BEGIN col-8 -->
              <!--    <div class="col-md-8">-->
                    <!-- stat-top -->
              <!--      <div class="d-flex">-->
              <!--        <div class="mr-auto">-->
              <!--          <h5 class="thisweek_heading">{{ __('keywords.This Week Earning')}}</h5>-->
              <!--          <h3 class="mt-n1 mb-1">{{round($this_week,2)}}</h3>-->
              <!--          <p class="mb-1 text-truncate">-->
              <!--           @if($difference >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif <b>{{round($difference,2)}} %</b>  @if($difference >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif {{ __('keywords.compare to last week')}}-->
              <!--          </p>-->
              <!--        </div>-->
              <!--      </div>-->
                    
              <!--      <hr class="hr-transparent mt-3 mb-3" />-->
                    
                    <!-- stat-bottom -->
              <!--      <div class="row">-->
              <!--        <div class="col-6 col-lg-5">-->
              <!--          <div class="mt-1">-->
              <!--            <i class="fa fa-fw fa-shopping-bag fs-28px text-black-transparent-5"></i>-->
              <!--          </div>-->
              <!--          <div class="mt-1">-->
              <!--            <div>{{ __('Vendor Earnings')}}</div>-->
              <!--            <div class="font-weight-600 ">{{round($store_earnings,2)}}</div>-->
              <!--          </div>-->
              <!--        </div>-->
              <!--        <div class="col-6 col-lg-5">-->
              <!--          <div class="mt-1">-->
              <!--            <i class="fa fa-fw fa-retweet fs-28px text-black-transparent-5"></i>-->
              <!--          </div>-->
              <!--          <div class="mt-1">-->
              <!--            <div>{{ __('keywords.Admin Earnings')}}</div>-->
              <!--            <div class="font-weight-600 ">{{round($admin_earnings,2)}}</div>-->
              <!--          </div>-->
              <!--        </div>-->
              <!--      </div>-->
                    
              <!--      <hr class="hr-transparent bg-white-transparent-2 mt-2 mb-2" />-->
                    
              <!--      <div class="mt-2 mb-2">-->
              <!--        <a href="{{route('finance')}}" class="btn btn-yellow btn-rounded btn-sm pl-5 pr-5 pt-2 pb-2 fs-14px font-weight-600"><i class="fa fa-wallet mr-2 ml-n2"></i>{{ __('keywords.Go To Store Earnings')}}</a>-->
              <!--      </div>-->
              <!--      <p class="fs-12px">-->
              <!--        {{ __('keywords.It Takes You To The Store Earnings Section')}}.-->
              <!--      </p>-->
              <!--    </div>-->
                  <!-- END col-8 -->
                  
                  <!-- BEGIN col-4 -->
              <!--    <div class="col-md-4 d-none d-md-block"></div>-->
                  <!-- END col-4 -->
              <!--  </div>-->
                <!-- END row -->
              <!--</div>-->
              <!-- END card-body -->
          <!--  </div>-->
            <!-- END card -->
          <!--</div>-->
          <!-- END col-6 -->
          
          <!-- BEGIN col-6 -->
          <div class="col-xl-12">
            <!-- BEGIN row -->
            <div class="row">

              <div class="col-sm-6">
                <div class="card mb-3 overflow-hidden fs-13px border-0" style="min-height: 140px;">
                  <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                  <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                  </div>
                  <div class="card-body position-relative">
                  <h5 class="mb-3 fs-19px" style="color:#d9a328">Total Registered</h5>
                  <table>
                  <tr>
                  <td class=""><b>Registered & Mobile No Verified </b></td>
                  <td class=""><b>{{$dashboard_report['user_registered']}}</b></td>
                  </tr>
                  <tr>
                  <td class=""><b>Non Registered & Mobile No Not Verified</b></td>
                  <td class=""><b>{{$dashboard_report['non_registered']}}</b></td>
                  </tr>
                  </table>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="card mb-3 overflow-hidden fs-13px border-0" style="min-height: 140px;">
                  <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                  <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                  </div>
                  <div class="card-body position-relative">
                  <h5 class="mb-3 fs-19px" style="color:#d9a328">User Orders</h5>
                  <table>
                  <tr>
                  <td class=""><b>Order Placed By Unique User</b></td>
                  <td class=""><b>{{$dashboard_report['user_subscribers']}}</b></td>
                  </tr>
                  <tr>
                  <td class=""><b>Registered But No Order Placed</b></td>
                  <td class=""><b>{{($dashboard_report['user_registered']-$dashboard_report['user_subscribers'])}}</b></td>
                  </tr>
                  </table>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="card mb-3 overflow-hidden fs-13px border-0 " style="min-height: 140px;">
                  <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                  <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                  </div>
                  <div class="card-body position-relative">
                  <h5 class="mb-3 fs-19px" style="color:#d9a328">Subscribers</h5>
                  <table>
                  <tr>
                  <td class=""><b>Active</b></td>
                  <td class=""><b>{{$dashboard_report['user_active']}}</b></td>
                  </tr>
                  <tr>
                  <td class=""><b>Inactive </b></td>
                  <td class=""><b>{{($dashboard_report['user_subscribers']-$dashboard_report['user_active'])}}</b></td>
                  </tr>
                  </table>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="card mb-3 overflow-hidden fs-13px border-0" style="min-height: 140px;">
                  <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                  <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                  </div>
                  <div class="card-body position-relative">
                  <h5 class="mb-3 fs-19px" style="color:#d9a328">Deliveries</h5>
                  <table>
                  <tr>
                  <td class=""><b>Pending</b></td>
                  <td class=""><b>{{$dashboard_report['pending_delivery']}}</b></td>
                  </tr>
                  <tr>
                  <td class=""><b>Completed</b></td>
                  <td class=""><b>{{$dashboard_report['completed_delivery']}}</b></td>
                  </tr>
                  </table>
                  </div>
                </div>
              </div>

              <!-- BEGIN col-6 -->
              <div class="col-sm-6 d-none">
                <!-- BEGIN card -->
                <div class="card mb-3 overflow-hidden fs-13px border-0 bg-gradient-custom-orange" style="min-height: 202px;">
                  <!-- BEGIN card-img-overlay -->
                  <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                    <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                  </div>
                  <!-- END card-img-overlay -->
                  
                  <!-- BEGIN card-body -->
                  <div class="card-body position-relative">
                    <h5 class="text-white-transparent-8 mb-3 fs-16px">{{ __('keywords.New Orders')}}</h5>
                    <h3 class="text-white mt-n1">{{$this_week_ord}}</h3>
                    <div class="progress bg-black-transparent-5 mb-2" style="height: 6px">
                        @if($diff_ord >= 0)
                    <div class="progrss-bar progress-bar-striped bg-white" style="width:<?php echo round($diff_ord,2)?>%" ></div>
                      @else
                      <div class="progrss-bar progress-bar-striped bg-red" style="width:<?php echo round($diff_ord,2)?>%"></div>
                      @endif
                    </div>
                    <div><div class="text-white-transparent-8 mb-4">  @if($diff_ord >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif{{round($diff_ord,2)}} %  @if($diff_ord >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif<br />{{ __('keywords.compare to last week')}}</div>
                        </div>
                  </div>
                  <!-- BEGIN card-body -->
                </div>
                <!-- END card -->
                
                <!-- BEGIN card -->
                <div class="card mb-3 overflow-hidden fs-13px border-0 bg-gradient-custom-teal" style="min-height: 202px;">
                  <!-- BEGIN card-img-overlay -->
                  <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                    <!--<img src="assets/img/icon/visitor.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                  </div>
                  <!-- END card-img-overlay -->
                  
                  <!-- BEGIN card-body -->
                  <div class="card-body position-relative">
                    <h5 class="text-white-transparent-8 mb-3 fs-16px">{{ __('keywords.Cancelled Orders')}}</h5>
                    <h3 class="text-white mt-n1">{{$this_week_can}}</h3>
                    <div class="progress bg-black-transparent-5 mb-2" style="height: 6px">
                      @if($diff_can >= 0)
                    <div class="progrss-bar progress-bar-striped bg-white" style="width:<?php echo round($diff_can,2)?>%" ></div>
                      @else
                      <div class="progrss-bar progress-bar-striped bg-red" style="width:<?php echo round($diff_can,2)?>%"></div>
                      @endif
                    </div>
                    <div><div class="text-white-transparent-8 mb-4">  @if($diff_can >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif{{round($diff_can,2)}} %  @if($diff_can >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif<br />{{ __('keywords.compare to last week')}}</div></div>
                  </div>
                  <!-- END card-body -->
                </div>
                <!-- END card -->
              </div>
              <!-- END col-6 -->
              
              <!-- BEGIN col-6 -->
              <div class="col-sm-6 d-none">
                <!-- BEGIN card -->
                <div class="card mb-3 overflow-hidden fs-13px border-0 bg-gradient-custom-pink" style="min-height: 202px;">
                  <!-- BEGIN card-img-overlay -->
                  <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                    <!--<img src="assets/img/icon/email.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                  </div>
                  <!-- END card-img-overlay -->
                  
                  <!-- BEGIN card-body -->
                  <div class="card-body position-relative">
                    <h5 class="text-white-transparent-8 mb-3 fs-16px">{{ __('keywords.Pending Orders')}}</h5>
                    <h3 class="text-white mt-n1">{{$this_week_pen}}</h3>
                    <div class="progress bg-black-transparent-5 mb-2" style="height: 6px">
                      @if($diff_pen >= 0)
                    <div class="progrss-bar progress-bar-striped bg-white" style="width:<?php echo round($diff_pen,2)?>%" ></div>
                      @else
                      <div class="progrss-bar progress-bar-striped bg-red" style="width:<?php echo round($diff_pen,2)?>%"></div>
                      @endif
                    </div>
                  
                    <div><div class="text-white-transparent-8 mb-4">  @if($diff_pen >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif{{round($diff_pen, 2)}} %  @if($diff_pen >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif<br />{{ __('keywords.compare to last week')}}</div></div>
                  </div>
                  <!-- END card-body -->
                </div>
                <!-- END card -->
                
                <!-- BEGIN card -->
                <div class="card mb-3 overflow-hidden fs-13px border-0 bg-gradient-custom-indigo" style="min-height: 202px;">
                  <!-- BEGIN card-img-overlay -->
                  <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                    <!--<img src="assets/img/icon/browser.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                  </div>
                  <!-- end card-img-overlay -->
                  
                  <!-- BEGIN card-body -->
                  <div class="card-body position-relative">
                    <h5 class="text-white-transparent-8 mb-3 fs-16px">{{ __('keywords.This Week')}} {{ __('keywords.App Users')}}</h5>
                    <h3 class="text-white mt-n1">{{$this_week_usr}}</h3>
                    <div class="progress bg-black-transparent-5 mb-2" style="height: 6px">
                      @if($diff_usr >= 0)
                    <div class="progrss-bar progress-bar-striped bg-white" style="width:<?php echo round($diff_usr,2)?>%" ></div>
                      @else
                      <div class="progrss-bar progress-bar-striped bg-red" style="width:<?php echo round($diff_usr,2)?>%"></div>
                      @endif
                    </div>
                    <div><div class="text-white-transparent-8 mb-4">  @if($diff_usr >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif{{round($diff_usr,2)}} %  @if($diff_usr >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif<br />{{ __('keywords.compare to last week')}}</div></div>
                  </div>
                  <!-- END card-body -->
                </div>
                <!-- END card -->
              </div>
              <!-- BEGIN col-6 -->
            </div>
            <!-- END row -->
          </div>
          <!-- END col-6 -->


          
        </div>
        <!-- END row -->
        
  <style>
    highcharts-figure,
    .highcharts-data-table table {
        min-width: 310px;
        max-width: 800px;
        margin: 1em auto;
    }

    #container {
        height: 400px;
    }

    .highcharts-data-table table {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #ebebeb;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }

    .highcharts-data-table caption {
        padding: 1em 0;
        font-size: 1.2em;
        color: #555;
    }

    .highcharts-data-table th {
        font-weight: 600;
        padding: 0.5em;
    }

    .highcharts-data-table td,
    .highcharts-data-table th,
    .highcharts-data-table caption {
        padding: 0.5em;
    }

    .highcharts-data-table thead tr,
    .highcharts-data-table tr:nth-child(even) {
        background: #f8f8f8;
    }

    .highcharts-data-table tr:hover {
        background: #f1f7ff;
    }

  </style>
  </div>
  <div class="col-lg-3">
    <div class="row">
      <div class="col-lg-12">
            <div class="row mb-4">

                <div class="col-lg-12">
                  <!-- BEGIN card -->
                  <div class="card mb-3 overflow-hidden fs-13px border-0" style="background-color: #fbf5b9;box-shadow: 5px 5px 0px #e4e6eb;">
                    <!-- BEGIN card-img-overlay -->
                    <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                      <!--<img src="assets/img/icon/order.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                    </div>
                    <!-- END card-img-overlay -->
                    
                    
                    
                    
                    <!-- BEGIN card-body -->
                    <div class="card-body position-relative">
                      <h5 class="mb-3 fs-19px" style="color: #951a1b;font-weight: 600;">{{ __('Today New Orders')}}</h5>
                      <h3 class="home_progress_count">{{$this_week_ord}}</h3>
                      <!--<div class="progress mb-2 home_progress_bar">-->
                      <!--     @if($diff_ord >= 0)-->
                      <!-- <div class="progrss-bar progress-bar-striped bg-white" style="width:<?php echo round($diff_ord,2)?>%" ></div>-->
                      <!--  @else-->
                      <!--   <div class="progrss-bar progress-bar-striped bg-red" style="width:<?php echo round($diff_ord,2)?>%"></div>-->
                      <!--   @endif-->
                      <!--</div>-->
                      <!--<div><div class="mb-4">  @if($diff_ord >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif{{round($diff_ord,2)}} %  @if($diff_ord >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif<br /><span class="compare_text">{{ __('keywords.compare to last week')}}</span></div>-->
                      <!--    </div>-->
                      <a href="{{route('all_orders_report_admin','orders_status=Pending')}}" class="btn btn-yellow btn-rounded btn-sm pl-4 pr-5 pt-2 pb-2 fs-14px font-weight-600"><i class="fa fa-wallet mr-2 ml-n2"></i>Go To Orders</a>
                    </div>
                    <!-- BEGIN card-body -->
                  </div>
                  <!-- END card -->
                </div>
                <div class="col-lg-12">
                  <!-- BEGIN card -->
                  <div class="card mb-3 overflow-hidden fs-13px border-0" style="background-color: #ffe5e6;box-shadow: 5px 5px 0px #e4e6eb;">
                    <!-- BEGIN card-img-overlay -->
                    <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                      <!--<img src="assets/img/icon/email.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                    </div>
                    <!-- END card-img-overlay -->
                    
                    <!-- BEGIN card-body -->
                    <div class="card-body position-relative">
                      <h5 class="mb-3 fs-19px" style="color: #951a1b;font-weight: 600;">{{ __('keywords.Pending Orders')}}</h5>
                      <h3 class="home_progress_count">{{$this_week_pen}}</h3>
                      <!--<div class="progress mb-2 home_progress_bar">-->
                      <!--  @if($diff_pen >= 0)-->
                      <!-- <div class="progrss-bar progress-bar-striped bg-white" style="width:<?php echo round($diff_pen,2)?>%" ></div>-->
                      <!--  @else-->
                      <!--   <div class="progrss-bar progress-bar-striped bg-red" style="width:<?php echo round($diff_pen,2)?>%"></div>-->
                      <!--   @endif-->
                      <!--</div>-->
                    
                      <!--<div><div class="mb-4">  @if($diff_pen >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif{{round($diff_pen, 2)}} %  @if($diff_pen >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif<br /><span class="compare_text">{{ __('keywords.compare to last week')}}</span></div></div>-->
                    
                      <a href="{{route('all_orders_report_admin','orders_status=Pending')}}" class="btn btn-yellow btn-rounded btn-sm pl-4 pr-5 pt-2 pb-2 fs-14px font-weight-600"><i class="fa fa-wallet mr-2 ml-n2"></i>Go To Orders</a>

                    </div>
                    <!-- END card-body -->
                  </div>
                  <!-- END card -->
                </div>
                <div class="col-lg-12">
                  <!-- BEGIN card -->
                  <div class="card mb-3 overflow-hidden fs-13px border-0" style="background-color: #fbf5b9;box-shadow: 5px 5px 0px #e4e6eb;">
                    <!-- BEGIN card-img-overlay -->
                    <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                      <!--<img src="assets/img/icon/visitor.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                    </div>
                    <!-- END card-img-overlay -->
                    
                    <!-- BEGIN card-body -->
                    <div class="card-body position-relative">
                      <h5 class="mb-3 fs-19px" style="color: #951a1b;font-weight: 600;">{{ __('keywords.Cancelled Orders')}}</h5>
                      <h3 class="home_progress_count">{{$this_week_can}}</h3>
                      <!--<div class="progress mb-2 home_progress_bar">-->
                      <!--  @if($diff_can >= 0)-->
                      <!-- <div class="progrss-bar progress-bar-striped bg-white" style="width:<?php echo round($diff_can,2)?>%" ></div>-->
                      <!--  @else-->
                      <!--   <div class="progrss-bar progress-bar-striped bg-red" style="width:<?php echo round($diff_can,2)?>%"></div>-->
                      <!--   @endif-->
                      <!--</div>-->
                      <!--<div><div class="mb-4">  @if($diff_can >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif{{round($diff_can,2)}} %  @if($diff_can >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif<br /><span class="compare_text">{{ __('keywords.compare to last week')}}</span></div></div>-->
                    <a href="{{route('all_orders_report_admin','orders_status=Cancelled')}}" class="btn btn-yellow btn-rounded btn-sm pl-4 pr-5 pt-2 pb-2 fs-14px font-weight-600"><i class="fa fa-wallet mr-2 ml-n2"></i>Go To Orders</a>

                    </div>
                    <!-- END card-body -->
                  </div>
                  <!-- END card -->
                </div>
                <div class="col-lg-12">
                  <!-- BEGIN card -->
                  <div class="card mb-3 overflow-hidden fs-13px border-0" style="background-color: #ffe5e6;box-shadow: 5px 5px 0px #e4e6eb;">
                    <!-- BEGIN card-img-overlay -->
                    <div class="card-img-overlay mb-n4 mr-n4 d-flex" style="bottom: 0; top: auto;">
                      <!--<img src="assets/img/icon/browser.svg" alt="" class="ml-auto d-block mb-n3" style="max-height: 105px" />-->
                    </div>
                    <!-- end card-img-overlay -->
                    
                    <!-- BEGIN card-body -->
                    <div class="card-body position-relative">
                      <h5 class="mb-3 fs-19px" style="color: #951a1b;font-weight: 600;">{{ __('Week')}}  {{ __('Register')}}</h5>
                      <h3 class="home_progress_count">{{$this_week_usr}}</h3>
                      <!--<div class="progress mb-2 home_progress_bar">-->
                      <!--  @if($diff_usr >= 0)-->
                      <!-- <div class="progrss-bar progress-bar-striped bg-white" style="width:<?php echo round($diff_usr,2)?>%" ></div>-->
                      <!--  @else-->
                      <!--   <div class="progrss-bar progress-bar-striped bg-red" style="width:<?php echo round($diff_usr,2)?>%"></div>-->
                      <!--   @endif-->
                      <!--</div>-->
                      <!--<div><div class="mb-4">  @if($diff_usr >= 0) <i class="fa fa-caret-up"></i>@else<i class="fa fa-caret-down"></i>@endif{{round($diff_usr,2)}} %  @if($diff_usr >= 0) {{ __('keywords.increase')}}@else {{ __('keywords.decrease')}} @endif<br /><span class="compare_text">{{ __('keywords.compare to last week')}}</span></div></div>-->
                    <a href="{{route('userlist')}}" class="btn btn-yellow btn-rounded btn-sm pl-4 pr-5 pt-2 pb-2 fs-14px font-weight-600"><i class="fa fa-wallet mr-2 ml-n2"></i>Go To User</a>

                    </div>
                    <!-- END card-body -->
                  </div>
                  <!-- END card -->
                </div>

              
            </div>
              <!-- END row -->
      </div>
    </div>
  </div>
</div>




			
			
@endsection

