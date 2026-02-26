<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ENV('APP_URL')}}images/printimage/favicon.ico">

    <title>Invoice</title>

<style>

@font-face {
  font-family: Metropolis-Regular;
  src: url(https://byyu.com/admin/images/printimage/Metropolis-Regular.otf);
}
@font-face {
  font-family: Metropolis-Bold;
  src: url(https://byyu.com/admin/images/printimage/Metropolis-Bold.otf);
}

.width100{
  float: left;
  width: 100%;
}

body{
  font-family: Metropolis-Regular;
  font-size: 13px;
  line-height: normal;
  font-weight: normal;
}
.mainbox{
  max-width: 380px;
  margin: 0 auto;
}
.mainbox_inner{
  max-width: 96%;
}

.tabbing_four_inner_table tbody{
  border: none !important;
}
.tabbing_four_inner_table tr{
  border-bottom: 1px solid #f6f5f5;
}
.tabbing_four_inner_table td{
  padding: 10px 20px;
  border-top: 1px solid #f6f5f5;
}
.tabbing_four_inner_table th{
  padding: 13px 8px;
  border-right: 3px solid #fff;
  border-left: 1px solid #f6f5f5;
  border-top: 1px solid #f6f5f5;
  background-color: #f6f5f5;
}
.tabbing_four_inner_table .table{
  margin: 0;
  float: left;
  width: 100%;
}

.tabbing_four_inner_table .first_th{
  background-color: transparent;
}
</style>

</head>
<body>
    <div class="mainbox">
        <div class="width100 mt-3" style="border: 1px solid #ff9d8a;">
            <div class="container">
                <div class="row pt-2 pb-4" style="background-color: #f3eecf; align-items: center">
                    <div class="col-lg-6">
                        <img src="{{ENV('APP_URL')}}images/printimage/logo.png" class="img-fluid" style="max-height: 60px;">
                    </div>
                    <!--<div class="col-lg-6">-->
                    <!--    <a href="tel:{{$order->contact_number}}" style="float: right; color: #f03613; text-decoration: none; font-family: Metropolis-Bold;">&nbsp;-->
                    <!--        <img src="{{ENV('APP_URL')}}images/printimage/call_icon.png">-->
                    <!--        {{$order->contact_number}}-->
                    <!--    </a>-->
                    <!--</div>-->
                </div>
                <div class="row pt-2 pb-2" style="background-color: #fff7f6;">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <div style="float:left;background-color: #fff;border: 1px solid #ff9d8a;border-radius: 100px;padding: 6px 18px; margin: -20px 0 0 0;">Order ID: <span style="color: #f03613; font-family: Metropolis-Bold;">{{$order->order_id}}</span></div>
                            </div>
                        </div>
                        <div class="row">
                            <div style="font-family: Metropolis-Bold; font-size: 18px;" class="col-lg-12 mb-3">
                                Bill To:
                            </div>
                            <div class="col-lg-12 mb-2">
                                <img src="{{ENV('APP_URL')}}images/printimage/member_icon.png" style="max-height: 14px;">&nbsp; &nbsp;&nbsp;{{$order->company_name}}
                            </div>
                            @if(!empty($order->contact_name))
                            <div class="col-lg-12 mb-2">
                                <img src="{{ENV('APP_URL')}}images/printimage/member_icon.png" style="max-height: 14px;">&nbsp; &nbsp;&nbsp;{{$order->contact_name}}
                            </div>
                            @endif
                            <div class="col-lg-12 mb-2">
                                <img src="{{ENV('APP_URL')}}images/printimage/call_icon.png" style="max-height: 14px;">&nbsp; &nbsp;&nbsp;{{$order->contact_number}}
                            </div>
                            <div class="col-lg-6 mb-2">
                              <div class="row">
                                <div class="col-lg-12 mb-1">
                                  <img src="{{ENV('APP_URL')}}images/printimage/date_icon.png" style="max-height: 14px;">&nbsp; &nbsp;&nbsp;Invoice Date:
                                </div>
                                <div class="col-lg-12" style="padding-left: 41px;font-weight: bold;">{{date('Y-m-d',strtotime($order->invoice_date))}} </div>
                              </div>                                
                            </div>
                            <div class="col-lg-6 mb-3">
                              <div class="row">
                                <div class="col-lg-12 mb-1">
                                  <img src="{{ENV('APP_URL')}}images/printimage/date_icon.png" style="max-height: 14px;">&nbsp; &nbsp;&nbsp;Due Date:
                                </div>
                                <div class="col-lg-12" style="padding-left: 41px;font-weight: bold;">{{date('Y-m-d',strtotime($order->order_date))}}  </div>
                              </div>                                
                            </div>
                            
                            
                            <div class="col-lg-12 mb-2">
                                <div class="row">
                                <div class="col-lg-12 mb-1">
                                  <img src="{{ENV('APP_URL')}}images/printimage/date_icon.png" style="max-height: 14px;">&nbsp; &nbsp;&nbsp;TRN:
                                </div>
                                <div class="col-lg-12" style="padding-left: 41px;font-weight: bold;">{{$order->tax_registration_no}}  </div>
                              </div>
                            </div>
                            <div class="col-lg-12 mb-2">
                                <div class="row">
                                <div class="col-lg-12 mb-1">
                                  <img src="{{ENV('APP_URL')}}images/printimage/date_icon.png" style="max-height: 14px;">&nbsp; &nbsp;&nbsp;Trade License No: 
                                </div>
                                <div class="col-lg-12" style="padding-left: 41px;font-weight: bold;">{{$order->trade_license_no}}  </div>
                              </div>
                            </div>
                           
                        </div>
                    </div>                    
                </div>
                <div class="row">
                    <div class="col-lg-12 pt-4 pb-3" style="font-family: Metropolis-Bold; font-size: 18px;">Delivery Address: </div>
                </div>
                <div class="row mb-3">
                    <div class="col-lg-2 text-center"><img src="{{ENV('APP_URL')}}images/printimage/location_icon.png" style="max-height: 44px;"></div>
                    <div class="col-lg-10">
                    @if($order->shipping_address)<br>{{trim($order->shipping_address)}}@endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 mt-1 mb-4">
                        <div class="tabbing_four_inner_table table-responsive">
                            <table class="table">
                                <thead class="table-danger">
                                    <tr>
                                      <th scope="col">Product Name</th>
                                      <th scope="col">Qty</th>
                                      <th scope="col">Unit Price</th>
                                      <th scope="col">SubTotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($details as $detailss)    
                                  <tr>
                                    <td scope="col">
                                        {{$detailss->product_name}}
                                    </td>
                                    <td scope="col">{{$detailss->qty}}</td>
                                    <td scope="col">{{$detailss->price}}</td>
                                    <td scope="col">{{$detailss->total}}</td>
                                  </tr>
                                @endforeach
                                   <tr style="font-family: Metropolis-Bold">
                                    <td></td>
                                    <td scope="col" colspan="2">
                                        SubTotal:
                                    </td>
                                    <td scope="col"> {{number_format($order->finalamount,2)}} </td>
                                  </tr>
                                  <tr style="font-family: Metropolis-Bold">
                                    <td></td>
                                    <td scope="col" colspan="2">
                                        VAT (5%):
                                    </td>
                                    @php 
                                    $vat = ($order->finalamount*5)/100;
                                    @endphp
                                    <td scope="col"> {{number_format($vat,2)}} </td>
                                  </tr>
                                  <tr style="font-family: Metropolis-Bold">
                                     <td></td>
                                    <td scope="col" colspan="2">
                                        Total:
                                    </td>
                                    @php $total = $order->finalamount + $vat; @endphp
                                    <td scope="col"> {{number_format($total,2)}} </td>
                                  </tr>
                                </tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="row text-center mb-2" style="background-color: #fefafa; align-items: left; font-family: Metropolis-Bold">
                    <div class="col-lg-12 pt-3" style="border-right: 5px solid #fff;text-align:left;padding: 20px 30px;">
                        <div class="col-lg-12 mb-2" style="color: #f03613;">byyu</div>
                        <div class="col-lg-12 mb-1">
                            TRN: 104146932900003
                        </div>
                        <div class="col-lg-12 mb-1">
                            Trade License No: 1196626
                        </div>
                    </div>                    
                </div>
                <div class="row text-center mb-4" style="background-color: #fefafa; align-items: left; font-family: Metropolis-Bold">
                    
                    <div class="col-lg-12" style="border-right: 5px solid #fff;text-align:left;padding: 20px 30px;">
                      <div class="row">
                        <div class="col-lg-12 mb-2">Bank Name: <span style="font-family: Metropolis-Regular;">Emirates NBD</span></div>
                        <div class="col-lg-12 mb-2">Account name: <span style="font-family: Metropolis-Regular;">BYYU GIFT TRADING LLC</span></div>
                        <div class="col-lg-12 mb-2">Account Number: <span style="font-family: Metropolis-Regular;">1015861758501</span></div>
                        <div class="col-lg-12">IBAN: <span style="font-family: Metropolis-Regular;">AE110260001015861758501</span></div>
                      </div>
                    </div>
                </div>
                <!--<div class="row">-->
                <!--    <div class="col-lg-12 mb-4 text-center">-->
                <!--        <div style="width: 180px;border: 1px solid #f9c3b9;margin: 0 auto;border-radius: 100px;line-height: normal;padding: 10px 0;font-size: 15px;font-family: Metropolis-Bold;text-transform: uppercase;">Paid By </div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</body>

</html>