
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<title>Invoice</title>
<style>


.centered {
    text-align: center;
    align-content: center;
}



img {
    max-width: inherit;
    width: inherit;
}

@media print {
    .hidden-print,
    .hidden-print * {
        display: none !important;
    }
}  </style>
    </head>
    <body>
        <div class="ticket" align="center">
              <img src="{{url($logo->icon)}}" alt="app-logo" style="width:100px"/>
              <br><br>
             <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%" data-background-color="purple">

                
                <tbody>
                    <tr>
                        <td colspan="6">
                            <table class="table">
                                <tr>
                                <td valign="top" style="width:50%">
                                <strong>{{ __('keywords.Customer_name')}} : </strong>{{$order->receiver_name}}<br/>
                                <strong>{{ __('keywords.Contact')}} : </strong>{{$order->receiver_phone}} <br/> 
                                <strong>  {{ __('keywords.Delivery_Date')}} : </strong>{{$delivery_date}}
                                <br />
                                <strong>  {{ __('keywords.Time_Slot')}} : </strong>{{$order->time_slot}}
                                <br />
                                </td>
                                <td  style="width:50%" align="right">
                                <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                                
                                <b>{{$order->type}} :</b> {{$order->building_villa}},{{$order->street}},{{$order->society}},<br>@if($order->landmark !=NULL) {{$order->landmark}},<br>@endif {{$order->city}}<br>
                                {{$order->pincode}}
                                </td>
                                    
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <th>Order Id</th>
                        <th>{{ __('keywords.Product_Name')}}</th>
                        <th>{{ __('keywords.Qty')}}</th>
                        <!--<th>{{ __('keywords.Tax')}}</th>-->
                        <!--<th>{{ __('keywords.Price')}}</th>-->
                        <!--<th>{{ __('keywords.Total_Price')}}</th>-->
                        <th></th>
                        <th></th>
                    </tr>
                    @if(count($details)>0)
                            @php $i=1; @endphp
                                      
                          <tr>             
                        @foreach($details as $detailss)
                        <td>{{$detailss->cart_id}}</td>
                        <td><p>{{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p></td>
                        <td>{{$detailss->qty}}</td>
                           <!--  <td> @if($detailss->tx_per == 0 || $detailss->tx_per == NULL)0 @else {{number_format($detailss->tx_per,2)}}@endif % @if($detailss->tx_per != 0 && $detailss->tx_name != NULL)({{$detailss->tx_name}})@endif</td>-->
                           <!--  <td>-->
                           <!-- <p><span style="color:grey">@if($detailss->price_without_tax != NULL){{number_format($detailss->price_without_tax,2)}} @else {{number_format($detailss->price,2)}} @endif</span></p>-->
                           <!--</td>-->
                           <!-- <td> -->
                           <!-- <p><span style="color:grey">{{number_format($detailss->price,2)}}</span></p>-->
                           <!--</td>-->
                            <!--<td>{{number_format($detailss->price/$detailss->qty,2)}}</td>-->
                           <!--<td>{{$detailss->price}}</td>-->
                           <td colspan='4'></td>
                           <!--<td></td>-->
                           <!--<td></td>-->
    		          
                         </tr>
                            @php $i++; @endphp
                            @endforeach
                          @else
                            <tr>
                              <td>{{ __('keywords.No_data_found')}}</td>
                            </tr>
                                  @endif
                   
                   
                    <!--<tr>-->
                    <!--    <td colspan="4" class="text-right"><strong class="pull-right">{{ __('keywords.Products_Price')}} : </strong></td>-->
                    <!--     <td  class="text-right" colspan="1">-->
                    <!--        <strong>{{number_format($order->price_without_delivery,2)}}</strong>-->
                    <!--    </td>-->
                    <!--</tr>-->
                    <tr>
                        <td colspan="5"  class="text-right"><strong class="pull-right">{{ __('keywords.Delivery_Charge')}} : </strong></td>
                         <td  class="text-right"  colspan="1">
                            <strong >+{{number_format($order->delivery_charge,2)}}</strong>
                        </td>
                    </tr>
                 
                </tbody>
            </table>
            <p class="centered"><b>Paid By @if($order->si_order == 'no') Wallet @else Card @endif</b>
            <hr>
            <p class="centered">Thanks for your purchase!
        </div>
        <button id="btnPrint" class="hidden-print">Print</button>
        <script>const $btnPrint = document.querySelector("#btnPrint");
$btnPrint.addEventListener("click", () => {
    window.print();
});</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    </body>
</html>