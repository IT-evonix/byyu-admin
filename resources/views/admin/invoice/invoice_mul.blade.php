
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Invoice</title>
        <style>
 html {
    width: 180px;
}
  * {
    font-size: 12px;
    font-family: 'Times New Roman';
}

td,
th,
tr,
table {
    border-top: 1px solid black;
    border-collapse: collapse;
}

td.description,
th.description {
    width: 65px;
    max-width: 65px;
}

td.quantity,
th.quantity {
    width: 30px;
    max-width: 30px;
    word-break: break-all;
}

td.price,
th.price {
    width: 40px;
    max-width: 40px;
    word-break: break-all;
}

.centered {
    text-align: center;
    align-content: center;
}

.noBorder{
  border: 0;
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
        <center>
        <div class="ticket" align="center">
              <img src="{{url($logo->icon)}}" alt="app-logo" style="width:40px"/>
             <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%" data-background-color="purple">

                
                <tbody>
                    <!--<tr class="">-->
                    <!--    <td> <strong> {{ __('keywords.Order_Id')}} : </strong></td>-->
                    <!--    <td> &nbsp;&nbsp;&nbsp;{{$order->cart_id}}</td>-->
                    <!--</tr>-->
                        <td colspan="5">
                            <table class="table">
                                <tr>
                                    <td valign="top" style="width:50%">
                                   
                                    <strong>{{ __('keywords.Customer_name')}} : </strong><br/>{{$order->receiver_name}}<br/>
                                    <strong>{{ __('keywords.Contact')}} : </strong><br/>{{$order->receiver_phone}}<br/> 
                                    <strong>  {{ __('keywords.Delivery_Date')}} : </strong>{{$delivery_date}}
                                    <br />
                                    <strong>  {{ __('keywords.Time_Slot')}} : </strong><br />{{$order->time_slot}}
                                    <br />
                                    </td>
                                    <td valign="top" style="width:50%" align="right">
                                        <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                                      
                                        <b>{{$order->type}} :</b><br /> {{$order->building_villa}},{{$order->street}},{{$order->society}},<br>@if($order->landmark !=NULL) {{$order->landmark}},<br>@endif {{$order->city}}<br>
                                          {{$order->pincode}}
                                     </td>
                                    
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <th>Order Id</th>
                        <th>{{ __('keywords.Product_Name')}}</th>
                        <th align="right">{{ __('keywords.Qty')}}</th>
                        <!--<th>{{ __('keywords.Tax')}}</th>-->
                        <!--<th style="padding-left: 8px;">{{ __('keywords.Price')}}</th>-->
                        <!--<th>{{ __('keywords.Total_Price')}}</th>-->
                    </tr>
                    @if(count($details)>0)
                    @php $i=1; @endphp
            
                    <tr>             
                    @foreach($details as $detailss)
                    <td>{{$detailss->cart_id}}</td>
                    <td style="padding-left: 8px;"><p>{{$detailss->product_name}}({{$detailss->quantity}}{{$detailss->unit}})</p>
                    </td>
                    <td align="right" style="padding-right: 10px;">{{$detailss->qty}}</td>
                    <!--<td align="right">{{number_format($detailss->price/$detailss->qty,2)}}</td>-->
                    </tr>
                    @php $i++; @endphp
                    @endforeach
                    @else
                    <tr>
                    <td>{{ __('keywords.No_data_found')}}</td>
                    </tr>
                    @endif
                    <tr>
                    <td colspan="4"  class="text-right"><strong class="pull-right">{{ __('keywords.Delivery_Charge')}} : </strong></td>
                    <td  class="text-right"  colspan="1">
                    <strong >+{{number_format($order->delivery_charge,2)}}</strong>
                    </td>
                    </tr>

                    
                </tbody>
            </table>
            <hr style="width:195px">
            <p class="centered"><strong>Paid By @if($order->si_order == 'no') Wallet @else Card @endif</strong>
            <hr style="width:195px">
            <p class="centered">Thanks for your purchase!
        </div>
        </center>
        <button id="btnPrint" class="hidden-print">Print</button>
        <script>const $btnPrint = document.querySelector("#btnPrint");
$btnPrint.addEventListener("click", () => {
    window.print();
});</script>
    </body>
</html>