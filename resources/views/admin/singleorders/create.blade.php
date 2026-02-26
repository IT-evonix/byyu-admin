
@extends('admin.layout.app')
<link href="{{url('assets/css/multiselect.css')}}" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script>

    <script src="{{url('assets/js/multiselect.min.js')}}"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js"></script>


 <style>
 <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.4.1.js" integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="crossorigin="anonymous"></script>
      #map {
        height: 100%;
      }
      .controls {
        margin-top: 10px;
        border: 1px solid transparent;
        border-radius: 2px 0 0 2px;
        box-sizing: border-box;
        -moz-box-sizing: border-box;
        height: 32px;
        outline: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
      }
      .required-field::after {
    content: "*"; /* Add asterisk after the label text */
    color: red; /* Set color to red */
}


      #pac-input {
        background-color: #fff;
        font-family: Roboto;
        font-size: 15px;
        font-weight: 300;
        margin-left: 12px;
        padding: 0 11px 0 13px;
        text-overflow: ellipsis;
        width: 300px;
      }

      #pac-input:focus {
        border-color: #4d90fe;
      }

      .pac-container {
        font-family: Roboto;
      }

      #type-selector {
        color: #fff;
        background-color: #4d90fe;
        padding: 5px 11px 0px 11px;
      }

      #type-selector label {
        font-family: Roboto;
        font-size: 13px;
        font-weight: 300;
      }
    </style>
@section ('content')


<div class="row">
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
                  <h4 class="card-title">Basic Details</h4>
                </div>
                <div class="card-body">
                  <form class="forms-sample" action="{{route('storesingleorder')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                      <div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label class="bmd-label-floating">Order ID <span style="color: red">*</span></label>
            <input type="text" name="order_id" class="form-control" value="{{ $order_id }}" readonly required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="bmd-label-floating">Delivery Date <span style="color: red">*</span></label>
            <input type="date" name="select_date" class="form-control" id="select_date" min="<?php echo date('Y-m-d'); ?>" required>
        </div>
    </div>

    <div class="col-md-4">
    <div class="form-group">
    <label class="bmd-label-floating">Delivery Type <span style="color: red">*</span></label>
    <select name="delivery_type" class="form-control" id="delivery_type" required>
        <option value="">Select Delivery Type</option>
        <option value="express">Express</option>
        <option value="same_day">Same Day</option>
        <option value="next_day">Next Day</option>
    </select>
</div>


    </div>
</div>


                    <div class="row">
                    <div class="col-md-12">
<div class="card">
<div class="card-header card-header-primary">
                                            <h4 class="card-title text-center">Receiver Details</h4>
                                        </div>
                                        </div> </div>

                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">Receiver Name <span style="color: red">*</span></label>
                          <input type="text" name="receiver_name" class="form-control"  value=""  pattern="[A-Za-z\s]{0,50}" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                            <div class="form-group" >
                                <label for="receiver_phone" class="bmd-label-floating" >
                                    Receiver Phone <span style="color: red">*</span>
                                </label>
                                <input type="text" name="receiver_phone" id="phone" class="form-control" value="" required style="padding-top: 1.5rem;">
                                <input type="hidden" name="country_code" id="countryCode" class="form-control" value="{{$country_code}}" required>
                                <div id="receiver-phone-error" style="display:none;color:red;"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">City Name <span style="color: red">*</span></label>
                          <input type="text" name="city_name" class="form-control" value="" required>
                        </div>
                      </div>

                    </div>
                    <div class="row justify-content-center">
                      <div class="col-md-10">
                          <div class="form-group">
                              <label class="bmd-label-floating">Reciver Address <span style="color: red">*</span></label>
                              <textarea id="address" name="address" class="form-control" rows="4" required></textarea>
                          </div>
                      </div>


                </div>
                     <br>
                     <br>
    <div class="row">
                    <div class="col-md-12">
           <div class="card">
           <div class="card-header card-header-primary">
                                            <h4 class="card-title text-center">Sender Details</h4>
                                        </div>
                                        </div> </div>

                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">Sender Name <span style="color: red">*</span></label>
                          <input type="text" name="sender_name" class="form-control" value="" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                            <div class="form-group" style="position: relative; margin-bottom: 1.5rem;top:28px">
                                <label for="senderphone" class="bmd-label-floating required-field" style="position: absolute; top: -1.5em; left: 0; font-size: 0.9rem;  padding: 0 5px;">
                                    Sender Phone
                                </label>
                                <input type="text" name="sender_phone" id="senderphone" class="form-control" value="" required style="padding-top: 1.5rem;">
                                <input type="hidden" name="sender_countrycode" id="sendercountryCode" class="form-control" value="971" required>
                                <div id="sender-phone-error" style="display:none;color:red;"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating required-field">Sender Email <span style="color: red">*</span></label>
                          <input type="text" name="sender_email" class="form-control" value=""  required>
                        </div>
                      </div>

                    </div>

                    <button type="button" onclick="addrow()" class="btn btn-primary pull-center">Add Product</button>
                    <button type="button" onclick="deleterow()" class="btn btn-primary pull-center ml-2">Delete Product</button>
                    <br><br>
                    <div class="row justify-content-center">

                    <div class="table-responsive overflow-content" style="max-height: 400px; overflow-y: auto;">
    <table class="table" id="table" style="min-width: 800px;">
        <thead>
            <tr>
                <th colspan="8"><center><b>Product Details</b></center></th>
            </tr>
            <tr>
                <th>Sr.No</th>
                <th class="required-field">Product Name</th>
                <th class="required-field">Time slot (Delivery TimeSlot)</th>
                <th class="required-field">Qty</th>
                <th>Price Per Product</th>
                <th>Total</th>
                <th>Discount In %</th>
                <th>Total Amount</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                <div class="col-md-6">
                        <div class="form-group">
                    <select name="product[]" id="product1" class="form-control" style="width: 200px;" onchange="getProductDetails(this.value,1)" required>
                            <option value="">Select Product</option>
                            @php
                            $sortedProducts = $Products->sortBy('product_name');
                        @endphp
                        @foreach($sortedProducts as $product)
                            <option value="{{ $product->product_id }}">{{ $product->product_name }}</option>
                        @endforeach
                          </select>
                    <input type="hidden" name="row_id" id="row_id" value="1">
                    </div>
                      </div>
                </td>

                <td>
                <select name="timeslots[]" class="form-control" id="testSelect2"  style="width: 200px;"  required>
                              <!-- <option disabled selected value="">{{ __('keywords.Select')}} {{ __('Time Slots')}}</option> -->
                          </select>
                </td>
                <td>
                    <input type="number" name="qty[]" id="qty" class="form-control" style="width: 80px;" required>
                </td>

                <td>
                    <input type="text" name="price[]" id="price" class="form-control" style="width: 100px;"  readonly required>
                </td>
                <td>
                    <input type="text" name="total[]" id="total" readonly class="form-control" style="width: 100px;" readonly required>
                </td>
                <td>
                       <input type="number" name="discount[]"   id="discount" class="form-control"  >
                </td>
                <td>
                       <input type="text" name="totalamount[]"   id="totalamount" class="form-control" readonly required>                </td>

                <td>
                    <input type="text" name="message[]" id="message" class="form-control" style="width: 200px; height:50" >
                </td>
            </tr>
        </tbody>

    </table>

</div>

<div class="form-row">

<div class="form-group col-md-12">
    <table class="table">
        <tbody>
            <tr>
                <!-- <td><b>Total Amount:</b></td> -->
                <td><input type="hidden" name="finaltotalamount" id="finaltotalamount" class="form-control" readonly></td>

                <!-- <td><b>Total Discount In %:</b></td> -->
                <td><input type="hidden" name="totaldiscountedval" id="totaldiscountedval" class="form-control" readonly></td>
                <td><b>Final Amount:</b></td>
                <td><input type="text" name="finalamount" id="finalamount" class="form-control" readonly></td>

            </tr>

        </tbody>
    </table>
</div>

</div>


</div>
<button type="submit" class="btn btn-primary mx-auto">{{ __('keywords.Submit')}}</button>
<a href="{{route('single_orderlist')}}" class="btn mx-auto">{{ __('keywords.Close')}}</a>
    <div class="clearfix"></div>

                </div>
              </div>
            </div>
			</div>
          </div>
          </form>



<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
  <!-- Include Select2 JavaScript -->

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />



<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>



<script>
    const phoneInput = document.querySelector("#phone");
const senderphoneInput = document.querySelector("#senderphone");

const errorMsg = document.querySelector("#receiver-phone-error");
const errorMsg1 = document.querySelector("#sender-phone-error");
const validMsg = document.querySelector("#valid-msg");
const countryCodeInput = document.querySelector("#countryCode");
const sendercountryCodeInput = document.querySelector("#sendercountryCode");

// Initialize plugin for both inputs with separateDialCode option
const itiPhone = window.intlTelInput(phoneInput, {
    initialCountry: "{{$country_code}}",
    separateDialCode: true,
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
});

const itiSenderPhone = window.intlTelInput(senderphoneInput, {
    initialCountry: "{{$country_code}}",
    separateDialCode: true,
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
});

const updateCountryCode = (itiInstance, countryCodeInput) => {
    const countryData = itiInstance.getSelectedCountryData();
    countryCodeInput.value = countryData.dialCode;
};

const getRequiredNumberLength = (countryData) => {
    const numberLengths = {
        us: 10,
        ae: 9,
        // Add more countries and their expected lengths here
    };
    return numberLengths[countryData.iso2] || 10; // Default to 10 if country is not in the list
};

const validateInput = (input, itiInstance, countryCodeInput, type) => {
    const phoneNumber = input.value.trim();
    const countryData = itiInstance.getSelectedCountryData();
    const nationalNumber = itiInstance.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
    updateCountryCode(itiInstance, countryCodeInput);
    const requiredLength = getRequiredNumberLength(countryData);
    const numericPhoneNumber = phoneNumber.replace(/\D/g, '');
    const truncatedPhoneNumber = numericPhoneNumber.slice(0, requiredLength);
    
    if (type === "sender") {
        
         if (numericPhoneNumber.length !== requiredLength) {
            errorMsg.textContent = `This country requires a ${requiredLength}-digit phone number.`;
            errorMsg.style.display = 'block';
        } else {
            errorMsg.style.display = 'none';
        }
    } else {
       if (numericPhoneNumber.length !== requiredLength) {
            errorMsg1.textContent = `This country requires a ${requiredLength}-digit phone number.`;
            errorMsg1.style.display = 'block';
        } else {
            errorMsg1.style.display = 'none';
        }
    }
    
    input.value = truncatedPhoneNumber;
};

const handleCountryChange = (input, itiInstance, countryCodeInput, type) => {
    updateCountryCode(itiInstance, countryCodeInput);
    validateInput(input, itiInstance, countryCodeInput);
    input.placeholder = "";

    const countryData = itiInstance.getSelectedCountryData();
    const requiredLength = getRequiredNumberLength(countryData);
    const phoneNumber = input.value.trim();
    const numericPhoneNumber = phoneNumber.replace(/\D/g, '');
    const truncatedPhoneNumber = numericPhoneNumber.slice(0, requiredLength);
    // input.value = truncatedPhoneNumber;
    input.value = '';

    if (type === "sender") {
        // countryCodeInput.value = countryData.dialCode;
        countryCodeInput.value = '';
    } else {
        sendercountryCodeInput.value = '';
        // sendercountryCodeInput.value = countryData.dialCode;
    }
};

const alertNumbers = () => {
    const phoneValue = itiPhone.getNumber();
    const senderPhoneValue = itiSenderPhone.getNumber();
    alert(`Phone: ${phoneValue}\nSender Phone: ${senderPhoneValue}`);
};

phoneInput.addEventListener('input', () => validateInput(phoneInput, itiPhone, countryCodeInput,"sender"));
phoneInput.addEventListener('countrychange', () => handleCountryChange(phoneInput, itiPhone, countryCodeInput, "sender"));
phoneInput.placeholder = "";

senderphoneInput.addEventListener('input', () => validateInput(senderphoneInput, itiSenderPhone, sendercountryCodeInput,"receiver"));
senderphoneInput.addEventListener('countrychange', () => handleCountryChange(senderphoneInput, itiSenderPhone, sendercountryCodeInput, "receiver"));
senderphoneInput.placeholder = "";

updateCountryCode(itiPhone, countryCodeInput);
updateCountryCode(itiSenderPhone, sendercountryCodeInput);

    </script>


<script>
function getProductDetails(productId, rowId) {
    // Make AJAX request to get product details
    var selectedDate = document.getElementById('select_date').value;
    var rowidproduct = document.getElementById("row_id").value;

    if(selectedDate === "") {
        alert("Please select a date first.");
        $('#testSelect2 option:selected').remove();
        var selectedValue = $('#product1').val();
        var $options = $('#product1 option[value!=""]');

        $options.detach().sort(function(a, b) {
        return $(a).text().localeCompare($(b).text());
    });
    $('#product1').append($options);

// Set the selected option
$('#product1').val(selectedValue);
$('#product1').val("");




$('#finaltotalamount').val("")
                $('#totaldiscountedval').val("")
                $('#finalamount').val("")


               $('#price').val('');
               $('#total').val('');
               $('#discount').val('');
               $('#totalamount').val('');
               $('#qty').val('');
               $('#message').val('');
        return; // Exit the function early if date is not selected
    }


    $.ajax({
        url: '{{ route("get_product_details") }}',
        method: 'GET',
        data: { product_id: productId, selectedDate:selectedDate}, // Send product ID to the server
        success: function(response) {
            var options = response.options;


             if(rowId == 1){
             $('#select_date').change(function() {
            if(selectedDate !="")
            {
             $('#testSelect2 option:selected').each(function() {
                $(this).remove();
            });

                // $('#testSelect2 option:selected').remove();

                            var selectedValue = $('#product1').val();
                    var $options = $('#product1 option[value!=""]');

                    $options.detach().sort(function(a, b) {
                    return $(a).text().localeCompare($(b).text());
                });
                $('#product1').append($options);

            // Set the selected option
            $('#product1').val(selectedValue);
            $('#product1').val("");

            $('#finaltotalamount').val("")
                $('#totaldiscountedval').val("")

                $('#finalamount').val("")


               $('#price').val('');
               $('#total').val('');
               $('#discount').val('');
               $('#totalamount').val('');
               $('#qty').val('');
               $('#message').val('');

            }

        });

            $('#price').val(response.products[0].base_price);

            var qtyvaluecheck = document.getElementById("qty").value;
            if(qtyvaluecheck !="")
            {
                        $('#total').val('');
                        $('#discount').val('');
                        $('#totalamount').val('');
                        $('#qty').val('');

            }


            var select = $('#testSelect2');
            select.empty();
            options.forEach(function(option) {
                select.append('<option value="' + option.value + '">' + option.text + '</option>');
            });
            select.show();

            // $('#qty').change(function() {
                $('#qty').on('input', function() {

                var qtyValue = $(this).val();
                var totalvalue=response.products[0].base_price * qtyValue;
                $('#total').val(totalvalue);
                $('#totalamount').val(totalvalue); // Convert to float and remove trailing zeros

                    var totalSum1 = 0;
                $('#table tbody tr').each(function() {
                var qtyValuenew1 = $(this).find('input[name^="qty"]').val();
                var totalvaluenew1 = response.products[0].base_price * qtyValuenew1;
                // $(this).find('input[name^="totalamount"]').val(totalvaluenew1);
                totalSum1 += totalvaluenew1;
            });
            var totalSumofdis11=0;
            $('#table input[name^="discount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumofdis11 += value;
                    }
                });
                $('#finalamount').val(totalSum1);
                $('#finaltotalamount').val(totalSum1)
                $('#totaldiscountedval').val(totalSumofdis11)
                $('#discount').val('');


             });
            //  $('#discount').change(function() {
                $('#discount').on('input', function() {

                 var discountValue = $(this).val();
                 var totalval = document.getElementById("total").value;

                 if(discountValue >= 100){
                 alert("Cannot apply 100 percent discount.");
                 $('#discount').val("")
                 $('#totalamount').val("")
                 $('#finalamount').val("")
                    return;
                 }
                  if(discountValue == ""){
                    $('#totalamount').val(totalval)
                 }



                   var  discountedvalue = totalval * (1 - (discountValue / 100));
                    $('#totalamount').val(parseFloat(discountedvalue).toFixed(0));

                    var totalSumofdis1 = 0;
                    var totalSumoffinal1 = 0;

                $('#table input[name^="discount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumofdis1 += value;
                    }
                });
                $('#table input[name^="totalamount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumoffinal1 += value;
                    }
                });


                    $('#totaldiscountedval').val(totalSumofdis1)
                    $('#finalamount').val(totalSumoffinal1);



             });


             }


             if(rowidproduct == rowId){


            $('#price'+rowidproduct).val(response.products[0].base_price);

            var qtyvaluechecknew = document.getElementById("qty"+rowidproduct).value;

            if(qtyvaluechecknew !="")
            {
                        $('#total'+rowidproduct).val('');
                        $('#discount'+rowidproduct).val('');
                        $('#totalamount'+rowidproduct).val('');
                        $('#qty'+rowidproduct).val('');


            }
            $('#select_date').change(function() {

            if(selectedDate !="")
            {



                $('#testSelectnew' + rowidproduct + ' option:selected').remove();



                var selectedValuenew = $('#product' + rowidproduct).val();
                var $optionsnew = $('#product' + rowidproduct + ' option[value!=""]');

                // Detach all options except the one with value=""
                $optionsnew.detach();

                // Sort the remaining options alphabetically
                $optionsnew.sort(function(a, b) {
                    return $(a).text().localeCompare($(b).text());
                });

                // Append the sorted options
                $('#product' + rowidproduct).append($optionsnew);

                // Set the selected option
                $('#product' + rowidproduct).val(selectedValuenew);
                $('#product' + rowidproduct).val("");


               $('#price'+rowidproduct).val('');
               $('#total'+rowidproduct).val('');
               $('#discount'+rowidproduct).val('');
               $('#totalamount'+rowidproduct).val('');
               $('#qty'+rowidproduct).val('');
               $('#message'+rowidproduct).val('');
               $('#finalamount').val('');


            }

        });

            //for dynamic

            var selectnew = $('#testSelectnew'+rowidproduct);
            selectnew.empty();
            options.forEach(function(option) {
                selectnew.append('<option value="' + option.value + '">' + option.text + '</option>');
            });
            selectnew.show();

            //  $('#qty'+rowidproduct).change(function() {
                $('#qty'+rowidproduct).on('input', function() {

                var qtyValuenew = $(this).val();
                $('#discount'+rowidproduct).val('');

                var totalvaluenew=response.products[0].base_price * qtyValuenew;
                $('#total'+rowidproduct).val(totalvaluenew);
                $('#totalamount'+rowidproduct).val(totalvaluenew); // Convert to float and remove trailing zeros

             var totalSum = 0;
             $('#table tbody tr').each(function() {
                var qtyValuenew = $(this).find('input[name^="qty"]').val();
                var totalvaluenew = response.products[0].base_price * qtyValuenew;
                // $(this).find('input[name^="totalamount"]').val(totalvaluenew);
                totalSum += totalvaluenew;
            });
            var totalSumnew = 0;
        $('#table tbody tr').each(function() {
            var qtyValuenew1 = $(this).find('input[name^="qty"]').val();
            var totalvaluenew1 = response.products[0].base_price * qtyValuenew1;
            totalSumnew += totalvaluenew1;
        });

        var totalSumofdis=0;
        $('#table input[name^="discount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumofdis += value;
                    }
                });
                var totalamountcheck=0;
                $('#table input[name^="totalamount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalamountcheck += value;
                    }
                });
                $('#finaltotalamount').val(totalSumnew)
                $('#totaldiscountedval').val(totalSumofdis)
                $('#finalamount').val(totalamountcheck)


                });

            //  $('#discount'+rowidproduct).change(function() {
                $('#discount'+rowidproduct).on('input', function() {

                var discountValuenew = $(this).val();
                var totalvalnew = document.getElementById("total"+rowidproduct).value;

                if(discountValuenew >= 100){
                 alert("Cannot apply 100 percent discount.");
                 $('#totalamount'+rowidproduct).val("")
                 $('#discount'+rowidproduct).val("")

                 $('#finalamount').val("")

                    return;
                 }
                 if(discountValuenew == ""){
                    $('#totalamount'+rowidproduct).val(totalvalnew)
                 }


                var totalvalnew = document.getElementById("total"+rowidproduct).value;


                    var discountedvaluenew = totalvalnew * (1 - (discountValuenew / 100));
                    $('#totalamount'+rowidproduct).val(parseFloat(discountedvaluenew).toFixed(0)); // Convert to float and remove trailing zeros

                    var totalSumofdis = 0;
                    var totalSumoffinal = 0;

                $('#table input[name^="discount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumofdis += value;
                    }
                });
                $('#table input[name^="totalamount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumoffinal += value;
                    }
                });


                    $('#totaldiscountedval').val(totalSumofdis)
                    $('#finalamount').val(totalSumoffinal);

             });

            }



        },
        error: function(xhr, status, error) {
            console.error('Error fetching product details:', error);
        }
    });
}

</script>



<script>
     var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
    var yyyy = today.getFullYear();

    today = yyyy + '-' + mm + '-' + dd;

    // Set the minimum date for the select_date input to today
    document.getElementById("select_date").setAttribute("min", today);

   $(document).ready(function() {

        $("#lat_area").addClass("d-none");
        $("#long_area").addClass("d-none");
   });
</script>





<script>

function addrow() {
    var table = document.getElementById("table");
    var row_id = document.getElementById("row_id").value;
    var id = parseInt(row_id) + 1;
    document.getElementById("row_id").value = id;
    var row = table.insertRow(-1);
   jQuery('#product' + id).select2();


    // Cell 1 - Sr. No
    var cell1 = row.insertCell(0);
    cell1.innerHTML = id;

    // Cell 2 - Product Name
    var cell2 = row.insertCell(1);
    fetchProducts(function(products) {


    var dropdown = '<div class="col-md-6"><div class="form-group"><select name="product[]" id="product' + id + '" class="form-control select2" style="width: 200px;"  onchange="getProductDetails(this.value,'+id+')" required><option value="">Select Product</option>';

    products.forEach(function(product) {
        dropdown += '<option value="' + product.product_id + '">' + product.product_name + '</option>';
    });
    dropdown += '</select></div></div><input type="hidden" name="row_id" id="row_id" value="' + id + '">';

    cell2.innerHTML = dropdown;

    // Select the newly added dropdown element by ID and apply select2
    $('#product' + id).select2();
});


    // Cell 4 - Qty
    var cell3 = row.insertCell(2);
    cell3.innerHTML = '<select name="timeslots[]" class="form-control select2"  id="testSelectnew' + id + '" style="width: 200px;"  required></select>';

      // Cell 5 - Qty
      var cell4 = row.insertCell(3);
      cell4.innerHTML = '<input type="number" name="qty[]" id="qty' + id + '" class="form-control" required>';

    // Cell 6 - Price
    var cell5 = row.insertCell(4);
    cell5.innerHTML = '<input type="text" name="price[]"  id="price' + id + '" class="form-control" readonly required>';

    // Cell 7 - Total
    var cell6 = row.insertCell(5);
    cell6.innerHTML = '<input type="text" name="total[]" readonly id="total' + id + '"  class="form-control" required>';

    // Cell 8 - Message
     var cell7 = row.insertCell(6);
    cell7.innerHTML = '<input type="number" name="discount[]"   id="discount' + id + '" class="form-control"  >';

     // Cell 8 - Message
     var cell8 = row.insertCell(7);
     cell8.innerHTML = '<input type="text" name="totalamount[]"  id="totalamount' + id + '" class="form-control" readonly required>';

     // Cell 9 - Price

    var cell9 = row.insertCell(8);
    cell9.innerHTML = '<textarea name="message[]" id="message' + id + '" class="form-control" rows="2"></textarea>';

    // $('#testSelectnew' + id).select2();

}




function fetchProducts(callback) {
    // Make an AJAX request to fetch products
    $.ajax({
        url: '{{ route("get_products") }}',
        method: 'GET',
        success: function(response) {
            console.log("aa");
            console.log(response.products)

            callback(response.products); // Assuming products are returned in response.products
        },
        error: function(xhr, status, error) {
            console.error('Error fetching products:', error);
        }
    });
}

function deleterow(tableID) {
    var table = document.getElementById("table");
    var rowCount = table.rows.length;
    var rowIdToDelete = parseInt(document.getElementById("row_id").value);
    var totalAmountToDelete = parseFloat(document.getElementById("totalamount" + rowIdToDelete).value);
    // var totalToDelete = parseFloat(document.getElementById("total" + rowIdToDelete).value);



    // Get the current value of finalamount
    var finalAmountElement = document.getElementById("finalamount");
    var finalAmount = parseFloat(finalAmountElement.value);

    // Subtract totalAmountToDelete from finalamount
    // var newFinalAmount = finalAmount - totalAmountToDelete;
    var newFinalAmount = Math.round(finalAmount - totalAmountToDelete);


    var discountToDelete = parseFloat(document.getElementById("discount" + rowIdToDelete).value);
    var totalDiscountedValueup = parseFloat(document.getElementById("totaldiscountedval").value);
    var newdiscuntAmount = Math.round(totalDiscountedValueup  - discountToDelete);

    if (newdiscuntAmount < 0) {
    newdiscuntAmount = 0; // Set the new discount amount to zero if it's negative
}

    var disAmountElement = document.getElementById("totaldiscountedval");

    if (!isNaN(discountToDelete)) {
    disAmountElement.value = newdiscuntAmount;
    }

    finalAmountElement.value = newFinalAmount;
    //update
    // var finalTotalAmountup = parseFloat(document.getElementById("finaltotalamount").value);






    if (rowCount != 3) {
        table.deleteRow(rowCount - 1);
        var row_id = document.getElementById("row_id").value;
        var id = parseInt(row_id) - 1;
        document.getElementById("row_id").value = id;
    }
}


</script>


<script>

jQuery(document).ready(function($) {




$('#product1').select2();
});
document.multiselect('#testSelect2')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});

function enable() {
document.multiselect('#testSelect2').setIsEnabled(true);
}

function disable() {
document.multiselect('#testSelect2').setIsEnabled(false);
}

</script>










@endsection



