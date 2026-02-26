@extends('admin.layout.app')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script> -->

<!-- <script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script>

<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>


<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" /> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/switchery/0.8.2/switchery.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/switchery/0.8.2/switchery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js" ></script>
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<style>
    .material-icons {
        margin-top: 0px !important;
        margin-bottom: 0px !important;
    }
</style>

@section ('content')

                <!--  filter section start -->
                <div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header card-header-primary">
                    <div class="row">
                        <div class="col-md-6">
                            <h1 class="card-title"><b>Manual Order List</b></h1>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('addsingleorder') }}" class="btn btn-primary p-1 ml-auto" style="width:15%;float:right;padding: 3px 0px 3px 0px;">Add</a>
                        </div>
                    </div>
                </div>
                <!-- filter section start -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <form action="{{ route('single_orderlist') }}" method="get">
                                <div class="form-row">
                                    <div class="col-lg-2">
                                        <label>Order Id :</label>
                                        <input type="text" value="{{ !empty(Request::get('search__orderid')) ? Request::get('search__orderid') : '' }}" name="search__orderid" aria-controls="editable-sample" class="form-control medium" placeholder="Order Id" />
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Order Date :</label>
                                        <input type="text" value="{{ !empty(Request::get('search_orderdate')) ? Request::get('search_orderdate') : '' }}" name="search_orderdate" aria-controls="editable-sample" class="form-control medium" placeholder="Order Date" />
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Receiver Name :</label>
                                        <input type="text" value="{{ !empty(Request::get('search_receivername')) ? Request::get('search_receivername') : '' }}" name="search_receivername" aria-controls="editable-sample" class="form-control medium" placeholder="Receiver Name" />
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Sender Name :</label>
                                        <input type="text" value="{{ !empty(Request::get('search_sendername')) ? Request::get('search_sendername') : '' }}" name="search_sendername" aria-controls="editable-sample" class="form-control medium" placeholder="Sender Name" />
                                    </div>
                                    <div class="col-lg-2">
                                                <label for="search_status">Status:</label>
                                                <select class="form-control medium" id="search_status" name="search_status" aria-controls="editable-sample">
                                                    <option value="">Select Status</option>
                                                    <option value="Placed" {{ Request::get('search_status') == 'Placed' ? 'selected' : '' }}>Placed</option>
                                                    <option value="Processing" {{ Request::get('search_status') == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                    <option value="Ready for pickup" {{ Request::get('search_status') == 'Ready for pickup' ? 'selected' : '' }}>Ready for Pickup</option>
                                                    <option value="Out for delivery" {{ Request::get('search_status') == 'Out for delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                                    <option value="Completed" {{ Request::get('search_status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                                    <option value="Canceled" {{ Request::get('search_status') == 'Canceled' ? 'selected' : '' }}>Canceled</option>
                                                    <option value="Refund" {{ Request::get('search_status') == 'Refund' ? 'selected' : '' }}>Refund</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-2">
    <label for="search_reciverphone">Receiver Phone:</label>
    <input type="text" value="{{ !empty(Request::get('search_reciverphone')) ? Request::get('search_reciverphone') : '' }}" name="search_reciverphone" aria-controls="editable-sample" class="form-control medium" placeholder="Receiver Phone" />


</div>



                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-2 noBottomMargin">
                                        <br>
                                        <input type="submit" name="submit" value="Search" class="btn btn-primary form-control">
                                    </div>
                                    <div class="form-group col-md-2 noBottomMargin">
                                        <br>
                                        <a href="{{ route('single_orderlist') }}" class="btn reset-btn btn-block" style="background-color:#ebeef4">Reset </a>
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
                <!-- filter section end -->


                <!-- filter section end -->
                <div class="container"> <br>
                    <table id="datatableDefault" class="table text-nowrap w-100 table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th>Order ID</th>
                                <th>Order Date</th>
                                <th>Receiver Name</th>
                                <th>Sender Name</th>




                                <td style="color: #4d6593; background-color: #dae0ec; border-color: #dae0ec; font-weight: bold;">Payment Status</td>
<td style="color: #4d6593; background-color: #dae0ec; border-color: #dae0ec; font-weight: bold;" >Order Status</td>
                                <th>Receiver Phone</th>

                                <th>Receiver Address</th>

                                <th>Final Amount</th>
                                <th>Partially Paid Amount</th>

                                <th align="center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bb_orders_with_details as $key => $order)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td>{{ $order->order_id }}</td>
                                <td>{{ $order->order_date }}</td>
                                <td>{{ $order->receiver_name }}</td>
                                <td>{{ $order->sender_name }}</td>
                                <td> {{ $order->payment_status }} </td>



<td>
    <select class="form-control order-status" style="height: auto; line-height: normal;">
        @if($order->status == '1')
            <option value="1" selected>Placed</option>
            <option value="2">Processing</option>
            <option value="3">Ready for pickup</option>
            <option value="4">Out for delivery</option>
            <option value="5">Completed</option>
            <option value="6">Canceled</option>
            <option value="7">Refund</option>
        @elseif($order->status == '2')
            <option value="2" selected>Processing</option>
            <option value="3">Ready for pickup</option>
            <option value="4">Out for delivery</option>
            <option value="5">Completed</option>
            <option value="6">Canceled</option>
            <option value="7">Refund</option>
        @elseif($order->status == '3')
            <option value="3" selected>Ready for pickup</option>
            <option value="4">Out for delivery</option>
            <option value="5">Completed</option>
            <option value="6">Canceled</option>
            <option value="7">Refund</option>
        @elseif($order->status == '4')
            <option value="4" selected>Out for delivery</option>
            <option value="5">Completed</option>
            <option value="6">Canceled</option>
            <option value="7">Refund</option>
        @elseif($order->status == '5')
            <option value="5" selected>Completed</option>
            <option value="6">Canceled</option>
            <option value="7">Refund</option>
        @elseif($order->status == '6')
            <option value="6" selected>Canceled</option>
            <option value="7">Refund</option>
        @elseif($order->status == '7')
            <option value="7" selected>Refund</option>
        @endif
    </select>
</td>
<td>{{ $order->receiver_phone }}</td>
<td>{{ $order->receiver_address }}</td>



                                <td>{{ $order->finalamount }}</td>
                                <td>
    @if(isset($order->partially_paid_value))
        {{ $order->partially_paid_value }}
    @endif
</td>




                                <td class="td-actions text-center">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1{{$order->order_id}}">{{ __('keywords.Details')}}</button>
                                @if(($order->status == '1' || $order->status == '6'))

                                  <a href="{{ route('singleorderedit', ['order_id' => $order->order_id]) }}" class="btn btn-success">Edit</a>
                                  @endif
                                  @if(($order->status == '1' || $order->status == '6'))

                                    <a href="{{ route('singleorderdelete', ['order_id' => $order->order_id]) }}" class="btn btn-danger">Delete</a>
                                   @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table><br>
                    <div class="pull-right mb-1" style="float: right;">
                        <!-- Pagination here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  <!-- modal start here -->
  @foreach($bb_orders_with_details as $key => $order)

<div id="printThis">
    <div class="modal fade" id="exampleModal1{{$order->order_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="container">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('keywords.Order Details')}}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="material-datatables">
                        <form role="form" method="post" action="">
                            <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%" data-background-color="purple">
                                <tbody>
                                    <tr>
                                        <td colspan="10" style="width: 100%;">
                                            <table class="table">
                                                <tr>
                                                    <td valign="top" style="width:50%">
                                                        <strong> {{ __('Order ID')}} : </strong>{{$order->order_id}}<br />
                                                        <strong>{{ __('Order Date')}} : </strong>{{$order->order_date}}<br/>
                                                        <strong>  {{ __('Receiver Address')}} : </strong>{{$order->receiver_address}}<br />
                                                        <strong>  {{ __('Final Amount')}} : </strong>{{$order->finalamount}}<br />
                                                        <strong>  {{ __('Status')}} : </strong>{{$order->status}}<br />


                                                    </td>
                                                    <td  style="width:50%" align="right">
                                        <strong> {{ __('keywords.Delivery Address')}} </strong><br />
                                        {{$order->receiver_address}}<br>
                                       <br>
                                        <strong> {{ __('byyu commission')}} </strong>: <br />
                                        <strong> {{ __('Commission Amount')}} </strong>: <br />
                                     </td>


                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                <th>vendor name</th>
                                <th>price</th>
                                <th>quantity</th>
                                <th>time slots</th>
                                <th> total product price </th>
                                <th>message</th>


                                    </tr>

                                    @foreach($order->product_details as $product)
                                                    <tr>
                                                        <td>{{ $product->store_name }}</td>
                                                        <td>{{ $product->price }}</td>
                                                        <td>{{ $product->quantity }}</td>
                                                        <td>{{ $timeslotLookup[$product->time_slot] }}</td>
                                                        <td>{{ $product->discount }}</td>
                                                        <td>{{ $product->total }}</td>
                                                        <td>{{ $product->message }}</td>


                                                    </tr>
                                                    @endforeach

                                                    <td><strong>{{ __('Personalized Message:')}}</strong></td>


                                                    @if(empty($order->product_details))
    <tr>
        <td colspan="4">{{ __('keywords.No_data_found')}}</td>
    </tr>
@endif
                                </tbody>
                            </table>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">{{ __('keywords.Close')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
  <!-- modal start here -->
  <!--  partal value Modal  start-->
  <!-- Modal -->
<div class="modal fade" id="partiallyPaidModal" tabindex="-1" role="dialog" aria-labelledby="partiallyPaidModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="partiallyPaidModalLabel">Enter Partially Paid Amount</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="partiallyPaidForm">
                    <input type="hidden" id="orderId">
                    <div class="form-group">
                        <label for="partiallyPaidAmount">Partially Paid Amount:</label>
                        <input type="text" class="form-control" id="partiallyPaidAmount" placeholder="Enter partially paid amount">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="savePartiallyPaid">Save</button>
            </div>
        </div>
    </div>
</div>


  <!--  partal value Modal  end-->



  <script>


    $(document).ready(function() {
        $('.order-status').change(function() {
        var orderId = $(this).closest('tr').find('td:eq(1)').text();
        var orderstatus = $(this).val();
        var selectElement = $(this);


        // AJAX request to update order status
        $.ajax({
            url: '{{ route("manualupdateorderstatus") }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: { orderId: orderId, orderstatus: orderstatus },
            success: function(response) {
                if (response.success) {
                    alert(response.message); // Display success message
                    selectElement.find('option').each(function() {
                    if ($(this).val() < orderstatus) {
                        $(this).hide();
                    } else {
                        $(this).show();
                    }
                    location.reload();
                });


                } else {
                    alert(response.message); // Display error message
                }
            },
            error: function(xhr, status, error) {
                console.error('Error updating order status:', error);
            }
        });
    });

        $('.payment-status').change(function() {
            var orderId = $(this).closest('tr').find('td:eq(1)').text();
            var paymentstatus = $(this).val();
            var selectElement1 = $(this);

            if(paymentstatus !=2){
                $.ajax({
                url: '{{ route("manualupdatepaymentstatus") }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: { orderId: orderId, paymentstatus: paymentstatus },
                success: function(response) {
                    if (response.success) {
                        alert(response.message); // Display success message
                        selectElement1.find('option').each(function() {
                            if ($(this).val() < paymentstatus) {
                                $(this).hide();
                            } else {
                                $(this).show();
                            }
                            location.reload();
                        });
                    } else {
                        alert(response.message); // Display error message
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error updating partially paid value:', error);
                }
            });
        }
            if ($(this).val() == '2') {
                // Assuming Order ID is in the second column
                $('#orderId').val(orderId);
                $('#partiallyPaidModal').modal('show');
            }
        });

        $('#savePartiallyPaid').click(function() {
            var orderId = $('#orderId').val();
            var partiallyPaidValue = $('#partiallyPaidAmount').val();
            // alert("Order ID: " + orderId + "\nPartially Paid Value: " + partiallyPaidValue);

            $.ajax({
    url: '{{ route("updatePartiallyPaidValueorder") }}',
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    data: { orderId: orderId, partiallyPaidValue: partiallyPaidValue },
    success: function(response) {
        if (response.success) {
            alert(response.message); // Display success message
            $('.payment-status option[value="1"]').hide();
            location.reload();

        } else {
            alert(response.message); // Display error message
        }
    },
    error: function(xhr, status, error) {
        console.error('Error updating partially paid value:', error);
    }
});

            $('#partiallyPaidModal').modal('hide');
        });


    });
</script>





@endsection
