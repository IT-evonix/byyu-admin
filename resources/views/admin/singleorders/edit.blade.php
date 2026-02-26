
@extends('admin.layout.app')
<link href="{{url('assets/css/multiselect.css')}}" rel="stylesheet"/>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">


<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script>

    <script src="{{url('assets/js/multiselect.min.js')}}"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.js"></script>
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
                  <form class="forms-sample"  action="{{route('updatesingleorder')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                      <div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label class="bmd-label-floating">Order ID</label>
            <input type="text" name="order_id" class="form-control" value="{{ $order_id }}" readonly required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="bmd-label-floating required-field">Delivery Date</label>
            <input type="date" name="select_date" class="form-control" id="select_date" value="{{ $order->order_date }}" readonly min="<?php echo date('Y-m-d'); ?>" required>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label class="bmd-label-floating required-field">Delivery Type</label>
            <select name="delivery_type" class="form-control" id="delivery_type" required>

            <option value="express" {{ $order->delivery_type == 'express' ? 'selected' : '' }}>Express</option>
            <option value="same_day" {{ $order->delivery_type == 'same_day' ? 'selected' : '' }}>Same Day</option>
           <option value="next_day" {{ $order->delivery_type == 'next_day' ? 'selected' : '' }}>Next Day</option>
           </select>
          </div>
    </div>
</div>
<input type="hidden" id="selectedDate" name="selectedDate" value="{{ $order->order_date  }}">



                    <div class="row">
                    <div class="col-md-12">
                <div class="card">
                <div class="card-header card-header-primary">
                                            <h4 class="card-title text-center">Receiver Details</h4>
                                        </div>
                                        </div> </div>
                                        <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating required-field">Receiver Name</label>
                          <input type="text" name="receiver_name" class="form-control"  value="{{ $order->receiver_name  }}"  pattern="[A-Za-z\s]{0,50}" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                            <div class="form-group" style="position: relative; margin-bottom: 1.5rem;top:28px">
                                <label for="receiver_phone" class="bmd-label-floating required-field" style="position: absolute; top: 0.5em; left: 0; font-size: 0.9rem;  padding: 0 5px;">
                                    Receiver Phone
                                </label>
                                <input type="text" name="receiver_phone" id="phone" class="form-control" value="{{ $order->receiver_phone  }}" required style="padding-top: 0.5rem;">
                                <input type="hidden" name="country_code" id="countryCode" class="form-control" value="{{$order->receiver_contrycode}}" required>
                                <div id="phone-error" style="display:none;color:red;"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating required-field">City Name</label>
                          <input type="text" name="city_name" class="form-control"  value="{{ $order->receiver_city  }}"   required>
                        </div>
                      </div>
                </div>


                    <div class="row justify-content-center">
                      <div class="col-md-10">
                          <div class="form-group">
                              <label class="bmd-label-floating required-field">Reciver Address</label>
                              <textarea id="address" name="address" class="form-control" value="{{ $order->receiver_address}}" rows="4" required>{{ $order->receiver_address }}</textarea>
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
                          <label class="bmd-label-floating required-field">Sender Name</label>
                          <input type="text" name="sender_name" class="form-control"  value="{{$order->sender_name}}"   required>
                        </div>
                      </div>
                      <div class="col-md-4">
                            <div class="form-group" style="position: relative; margin-bottom: 1.5rem;top:28px">
                                <label for="senderphone" class="bmd-label-floating required-field" style="position: absolute; top: 0.5em; left: 0; font-size: 0.9rem;  padding: 0 5px;">
                                    Sender Phone
                                </label>
                                <input type="text" name="sender_phone" id="senderphone" class="form-control" value="{{$order->sender_phone}}" required style="padding-top: 0.5rem;">
                                <input type="hidden" name="sender_countrycode" id="sendercountryCode" class="form-control" value="{{ $order->sender_countrycode  }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating required-field">Sender Email</label>
                          <input type="text" name="sender_email" class="form-control"  value="{{$order->sender_email}}"   required>
                        </div>
                      </div>

                    </div>

                     <br>
                     <div class="row">
<div class="col-md-6">
  <div class="form-group">
    <label class="bmd-label-floating required-field">Order Status</label>
    @php
            $orderStatuses = [
                1 => 'Placed',
                2 => 'Processing',
                3 => 'Ready for pickup',
                4 => 'Out for delivery',
                5 => 'Completed',
                6 => 'Canceled',
                7 => 'Refund'
            ];
        @endphp
        <input type="text" name="order_status" class="form-control" readonly value="{{ $orderStatuses[$order->status] }}" pattern="[A-Za-z\s]{0,50}" required>
  </div>
</div>

<div class="col-md-6">
  <div class="form-group">
    <label class="bmd-label-floating required-field">Payment Status</label>

        <input type="text" name="payment_status" class="form-control" readonly value="{{ $order->payment_status }}" required>
  </div>
</div>
</div>
                     <br>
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
                <th class="required-field">Time slot</th>
                <th class="required-field">Qty</th>
                <th>Price Per Product</th>
                <th>Total</th>
                <th>Discount In %</th>
                <th>Total Amount</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
        @php
    $count = count($bborderproductdetails);
@endphp
        @foreach($bborderproductdetails as $index => $product)

            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                <div class="col-md-6">
                    <div class="form-group">
                    <select name="product[]" class="form-control select2 productnew" onchange="getProductDetails(this.value,{{ $index+1 }})" style="width: 200px;" required>
                        <option value="">Select Product</option>
                        @php
                            // Sort the products by product name
                            $sortedProducts = $Products->sortBy('product_name');
                        @endphp
                        @foreach($sortedProducts as $productOption)
                            <option value="{{ $productOption->product_id }}" {{ $productOption->product_id == $product->product_id ? 'selected' : '' }}>
                                {{ $productOption->product_name }}
                            </option>
                        @endforeach
                    </select>


                        <input type="hidden" name="row_id" id="row_id" value="{{ $count }}">
                    </div>
                </div>
                </td>

                <td>
                <select name="timeslots[]" class="form-control "   id="testSelectnew{{ $index+1 }}"style="width: 200px;"  required>
                @foreach($time_slots as $slot)
        @php
            $isSelected = in_array($slot->id, explode(',', $product->time_slot));
        @endphp
        @if($isSelected)
            <option value="{{ $slot->id }}" selected>{{ $slot->time_slots }}</option>
        @endif
    @endforeach

</select>

                </td>
                <td>
                    <input type="number" name="qty[]" id="qty{{ $index+1 }}" class="form-control"  value="{{ $product->quantity }}" style="width: 80px;" required>
                </td>

                <td>
                    <input type="text" name="price[]" id="price{{ $index+1 }}" class="form-control" style="width: 100px;" value="{{ $product->price }}" readonly required>
                </td>
                <td>
                    <input type="text" name="total[]" id="total{{ $index+1 }}" readonly class="form-control" value="{{ $product->total }}" style="width: 100px;" required>
                </td>
                <td>
                       <input type="number" name="discount[]"  id="discount{{ $index+1 }}" value="{{ $product->discount }}" class="form-control"  >
                </td>
                <td>
                <input type="text" name="totalamount[]" id="totalamount{{ $index+1 }}" class="form-control" value="{{ round($product->total - (($product->total * $product->discount) / 100), 0.5 > 0 ? 0 : 2) }}
" readonly required>
               </td>

                <td>
                    <input type="text" name="message[]" id="message{{ $index+1 }}" class="form-control" value="{{ $product->message }}" style="width: 200px; height:50" >
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="form-row">
    <!-- <div class="form-group col-md-6">
        <label for="finalamount"><b>Final Amount:</b></label>
        <input type="text" name="finalamount" id="finalamount" class="form-control" readonly>
        <input type="hidden" name="finalamountnewval" id="finalamountnewval" class="form-control" readonly>

    </div> -->

<div class="form-group col-md-12">
    <table class="table">
        <tbody>
            <tr>
                <!-- <td><b>Total Amount:</b></td> -->
                <td><input type="hidden" name="finaltotalamount" id="finaltotalamount" class="form-control" readonly></td>

                <!-- <td><b>Total Discount In %:</b></td> -->
                <td><input type="hidden" name="totaldiscountedval" id="totaldiscountedval" class="form-control" readonly></td>
                <td><b>Final Amount:</b></td>
                <td><input type="text" name="finalamount" id="finalamount" class="form-control" readonly>
                <input type="hidden" name="finalamountnewval" id="finalamountnewval" class="form-control" readonly>


            </td>

            </tr>

        </tbody>
    </table>
</div>
</div>


</div>
<button type="submit" class="btn btn-primary mx-auto">{{ __('keywords.Update')}}</button>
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
// Define a mapping of dial codes to country names
const dialCodeToCountry = {
    "93": "af", "355": "al", "213": "dz", "376": "ad", "244": "ao", "54": "ar", "374": "am", "297": "aw", "61": "au", "43": "at",
    "994": "az", "973": "bh", "880": "bd", "375": "by", "32": "be", "501": "bz", "229": "bj", "975": "bt", "591": "bo", "387": "ba",
    "267": "bw", "55": "br", "673": "bn", "359": "bg", "226": "bf", "257": "bi", "855": "kh", "237": "cm", "1": "ca", "238": "cv",
    "236": "cf", "235": "td", "56": "cl", "86": "cn", "57": "co", "269": "km", "242": "cg", "682": "ck", "506": "cr", "385": "hr",
    "53": "cu", "357": "cy", "420": "cz", "45": "dk", "253": "dj", "670": "tl", "593": "ec", "20": "eg", "503": "sv", "240": "gq",
    "291": "er", "372": "ee", "251": "et", "679": "fj", "358": "fi", "33": "fr", "241": "ga", "220": "gm", "995": "ge", "49": "de",
    "233": "gh", "30": "gr", "299": "gl", "502": "gt", "224": "gn", "245": "gw", "592": "gy", "509": "ht", "504": "hn", "36": "hu",
    "354": "is", "91": "in", "62": "id", "98": "ir", "964": "iq", "353": "ie", "972": "il", "39": "it", "225": "ci", "81": "jp",
    "962": "jo", "7": "kz", "254": "ke", "686": "ki", "383": "xk", "965": "kw", "996": "kg", "856": "la", "371": "lv", "961": "lb",
    "266": "ls", "231": "lr", "218": "ly", "423": "li", "370": "lt", "352": "lu", "261": "mg", "265": "mw", "60": "my", "960": "mv",
    "223": "ml", "356": "mt", "692": "mh", "222": "mr", "230": "mu", "52": "mx", "691": "fm", "373": "md", "377": "mc", "976": "mn",
    "382": "me", "212": "ma", "258": "mz", "95": "mm", "264": "na", "674": "nr", "977": "np", "31": "nl", "64": "nz", "505": "ni",
    "227": "ne", "234": "ng", "47": "no", "968": "om", "92": "pk", "680": "pw", "507": "pa", "675": "pg", "595": "py", "51": "pe",
    "63": "ph", "48": "pl", "351": "pt", "974": "qa", "40": "ro", "250": "rw", "685": "ws", "378": "sm", "239": "st", "966": "sa",
    "221": "sn", "381": "rs", "248": "sc", "232": "sl", "65": "sg", "421": "sk", "386": "si", "677": "sb", "252": "so", "27": "za",
    "82": "kr", "211": "ss", "34": "es", "94": "lk", "249": "sd", "597": "sr", "268": "sz", "46": "se", "41": "ch", "963": "sy",
    "886": "tw", "992": "tj", "255": "tz", "66": "th", "228": "tg", "676": "to", "216": "tn", "90": "tr", "993": "tm", "688": "tv",
    "256": "ug", "380": "ua", "971": "ae", "44": "gb", "1": "us", "598": "uy", "998": "uz", "678": "vu", "379": "va", "58": "ve",
    "84": "vn", "967": "ye", "260": "zm", "263": "zw"
};

// Function to get country name from dial code
const getCountryFromDialCode = (dialCode) => {
    return dialCodeToCountry[dialCode] || "ae"; // Default to "ae" if dial code not found
};

const phoneInput = document.querySelector("#phone");
const senderphoneInput = document.querySelector("#senderphone");

const errorMsg = document.querySelector("#phone-error");
const validMsg = document.querySelector("#valid-msg");
const countryCodeInput = document.querySelector("#countryCode");
const sendercountryCodeInput = document.querySelector("#sendercountryCode");
const countryCodeInputnew = document.querySelector("#countryCode").value;
const sendercountryCodeInputnew = document.querySelector("#sendercountryCode").value;

// Get initial country from dial code
// alert(sendercountryCodeInput)
const initialCountryPhone = getCountryFromDialCode(countryCodeInputnew);
const initialCountrySenderPhone = getCountryFromDialCode(sendercountryCodeInputnew);

// Initialize plugin for both inputs with separateDialCode option
const itiPhone = window.intlTelInput(phoneInput, {
    initialCountry: initialCountryPhone,
    separateDialCode: true,
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
});

const itiSenderPhone = window.intlTelInput(senderphoneInput, {
    initialCountry: initialCountrySenderPhone,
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

const validateInput = (input, itiInstance, countryCodeInput) => {
    const phoneNumber = input.value.trim();
    const countryData = itiInstance.getSelectedCountryData();
    const nationalNumber = itiInstance.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
    updateCountryCode(itiInstance, countryCodeInput);
    const requiredLength = getRequiredNumberLength(countryData);
    const numericPhoneNumber = phoneNumber.replace(/\D/g, '');
    const truncatedPhoneNumber = numericPhoneNumber.slice(0, requiredLength);
    
    if (numericPhoneNumber.length !== requiredLength) {
        errorMsg.textContent = `This country requires a ${requiredLength}-digit phone number.`;
        errorMsg.style.display = 'block';
    } else {
        errorMsg.style.display = 'none';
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
    input.value = truncatedPhoneNumber;
    // alert(type)
    // alert(countryData.dialCode)

    if (type === "sender") {
        countryCodeInput.value = countryData.dialCode;
    } else {
        sendercountryCodeInput.value = countryData.dialCode;
    }
};

phoneInput.addEventListener('input', () => validateInput(phoneInput, itiPhone, countryCodeInput));
phoneInput.addEventListener('countrychange', () => handleCountryChange(phoneInput, itiPhone, countryCodeInput, "sender"));
phoneInput.placeholder = "";

senderphoneInput.addEventListener('input', () => validateInput(senderphoneInput, itiSenderPhone, sendercountryCodeInput));
senderphoneInput.addEventListener('countrychange', () => handleCountryChange(senderphoneInput, itiSenderPhone, sendercountryCodeInput, "receiver"));
senderphoneInput.placeholder = "";
</script>


<script>
$(document).ready(function() {
    // Function to calculate the sum of totalamount inputs
    function calculateTotal() {
        var total = 0;
        $('#table input[name="totalamount[]"]').each(function() {
            var value = parseFloat($(this).val());
            if (!isNaN(value)) {
                total += value;
            }
        });
        return total;
    }
    function calculateqtyTotal() {
        var totalqty = 0;
        $('#table input[name="discount[]"]').each(function() {
            var value = parseFloat($(this).val());
            if (!isNaN(value)) {
                totalqty += value;
            }
        });
        return totalqty;
    }

    // alert(calculateTotal())
    // Set the initial final amount on page load
    $('#totaldiscountedval').val(calculateqtyTotal());
    $('#finalamount').val(Math.round(calculateTotal()));
    $('#finalamountnewval').val(Math.round(calculateTotal()));




    // If totalamount inputs change, recalculate the final amount
    $('#table input[name="totalamount[]"]').on('input', function() {
        $('#finalamount').val(calculateTotal());
    });
});
</script>

<script>

  $.noConflict();
  $(document).ready(function() {
    bsCustomFileInput.init();
  });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
{{-- javascript code --}}
<script>
function getProductDetails(productId, rowId) {
    // Make AJAX request to get product details
    // var rowidproduct = document.getElementById("row_id").value;
     var rowidproduct = rowId


     var selectedDate = document.getElementById("selectedDate").value;



    $.ajax({
        url: '{{ route("get_product_details") }}',
        method: 'GET',
        data: { product_id: productId, selectedDate:selectedDate}, // Send product ID to the server
        success: function(response) {
            var options = response.options;
            var rowCount = $('#table tbody tr').length;
            $('#finalamount').val('');
            var totalAmountSum = 0;


            //  if(rowId == 1){
            // $('#quantity_unit').val(response.products[0].quantity + ' ' + response.products[0].unit);
            // $('#price').val(response.products[0].base_price);

            // var qtyvaluecheck = document.getElementById("qty").value;
            // if(qtyvaluecheck !="")
            // {
            //             $('#total').val('');
            //             $('#discount').val('');
            //             $('#totalamount').val('');
            //             $('#qty').val('');

            // }


            // var select = $('#testSelect2');
            // select.empty();
            // options.forEach(function(option) {
            //     select.append('<option value="' + option.value + '">' + option.text + '</option>');
            // });
            // select.show();

            // $('#qty').change(function() {
            //     var qtyValue = $(this).val();
            //     var totalvalue=response.products[0].base_price * qtyValue;
            //     $('#total').val(totalvalue);
            //  });

            //  $('#discount').change(function() {
            //     var discountValue = $(this).val();
            //     var totalval = document.getElementById("total").value;
            //     if(isNaN(discountValue)) {
            //             alert("Please enter a valid discount percentage.");
            //             return;
            //         }

            //         if(isNaN(totalval)) {
            //             alert("Please enter a valid total value.");
            //             return;
            //         }
            //         var discountedvalue = totalval * (1 - (discountValue / 100));
            //         $('#totalamount').val(parseFloat(discountedvalue).toFixed(0)); // Convert to float and remove trailing zeros
            //         $('#finalamount').val(parseFloat($('#totalamount').val()).toFixed(0));

            //  });
            //  }



             if(rowidproduct == rowId){




            $('#price'+rowidproduct).val(response.products[0].base_price);
            //new
            $('#qty'+rowidproduct).val("");
            $('#total'+rowidproduct).val("");
            $('#discount'+rowidproduct).val("");
            $('#totalamount'+rowidproduct).val("");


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

            $('#totaldiscountedval').val(totalSumofdis1);
            $('#finalamount').val(totalSumoffinal1);



            //new end

            var qtyvaluechecknew = document.getElementById("qty"+rowidproduct).value;
            if(qtyvaluechecknew !="")
            {
                        // $('#total'+rowidproduct).val('');
                        // $('#discount'+rowidproduct).val('');
                        // $('#totalamount'+rowidproduct).val('');
                        // $('#qty'+rowidproduct).val('');
                        // var selectval = $('#testSelectnew'+rowidproduct);
                        // selectval.empty();
                        // $('#testSelectnew'+rowidproduct).val('');



            }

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

        var totalSumofdis2=0;
        $('#table input[name^="discount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumofdis2 += value;
                    }
                });
                var totalamountcheck=0;
                $('#table input[name^="totalamount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalamountcheck += value;
                    }
                });
                // alert(totalamountcheck);



               $('#finaltotalamount').val(totalSumnew)
                $('#totaldiscountedval').val(totalSumofdis2)
                $('#finalamount').val(totalamountcheck)

             });

            //  $('#discount'+rowidproduct).change(function() {
                $('#discount'+rowidproduct).on('input', function() {

                var discountValuenew = $(this).val();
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

            // Calculate and alert total amount for all rows
            // var totalAmountAllRows = 0;
            // $('input[name^="totalamount"]').each(function() {
            //     var value = parseFloat($(this).val());
            //     if (!isNaN(value)) {
            //         totalAmountAllRows += value;
            //     }
            // });
            // alert('Total Amount for all rows: ' + totalAmountAllRows);

        },
        error: function(xhr, status, error) {
            console.error('Error fetching product details:', error);
        }
    });
}

</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var table = document.getElementById('table');
    var quantityInputs = table.querySelectorAll('input[name^="qty"]');

    quantityInputs.forEach(function(input) {
        input.addEventListener('click', function() {
            var row = this.closest('tr');
            var firstCellValue = row.querySelector('td').textContent.trim();
            // alert('First Cell Value: ' + firstCellValue);
            $('#qty'+firstCellValue).on('input', function() {
                var qtyValuenewupdate = $(this).val();
                var priceInput = $('#price' + firstCellValue).val();

                var totalvalupdate=priceInput *qtyValuenewupdate;
                var getfinal=$('#finalamount').val();
                var getproducttotal=$('#totalamount'+firstCellValue).val();

                $('#total'+firstCellValue).val(totalvalupdate);
                $('#discount'+firstCellValue).val(0);
                $('#totalamount'+firstCellValue).val(totalvalupdate);

                var totalSumoffinaltest2 =0;
                $('#table input[name^="totalamount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumoffinaltest2 += value;
                    }
                });

                var roundedValuenew = Math.round(totalSumoffinaltest2);



                 $('#finalamount').val(roundedValuenew);
                // alert(qtyValuenew)
            });


        });
    });
});
//for discount
document.addEventListener('DOMContentLoaded', function() {
    var table = document.getElementById('table');
    var discountInputs = table.querySelectorAll('input[name^="discount"]');

    discountInputs.forEach(function(input) {
        input.addEventListener('click', function() {
            var row = this.closest('tr');
            var firstCellValue = row.querySelector('td').textContent.trim();
            // alert('First Cell Value: ' + firstCellValue);

          //  for discount
            $('#discount'+firstCellValue).on('input', function() {
                var disValuenewupdate = $(this).val();
                if(disValuenewupdate >=  100){
                    $('#discount'+firstCellValue).val("");
                    $('#totalamount'+firstCellValue).val("");
                    var totalSumoffinaltest22 =0;
                $('#table input[name^="totalamount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumoffinaltest22 += value;
                    }
                });

                var roundedValue22 = Math.round(totalSumoffinaltest22);


                $('#finalamount').val(roundedValue22);


                    alert("Cannot apply 100 percent discount.");
                    return;


                }
                if(disValuenewupdate == ""){
                    $('#totalamount').val(disValuenewupdate)
                 }

                var getfinalnew=$('#finalamount').val();
                var getproducttotalnew=$('#total'+firstCellValue).val();
                var discountAmount = getproducttotalnew - ((disValuenewupdate / 100) * getproducttotalnew);

                $('#totalamount'+firstCellValue).val(discountAmount);

                var totalSumoffinaltest =0;
                $('#table input[name^="totalamount"]').each(function() {
                    var value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalSumoffinaltest += value;
                    }
                });

                var roundedValue = Math.round(totalSumoffinaltest);


                $('#finalamount').val(roundedValue);


                // alert(discountAmount);

            });

        });
    });
});







    // Set the minimum date for the select_date input to today

   $(document).ready(function() {
        $("#lat_area").addClass("d-none");
        $("#long_area").addClass("d-none");
   });
</script>
<script>
    document.getElementById('same-as-address').addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('shipping-address').value = document.getElementById('address').value;
        } else {
            document.getElementById('shipping-address').value = '';
        }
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
    cell7.innerHTML = '<input type="number" name="discount[]"  id="discount' + id + '" class="form-control"  >';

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
            callback(response.products); // Assuming products are returned in response.products
        },
        error: function(xhr, status, error) {
            console.error('Error fetching products:', error);
        }
    });
}
function loadSelect2() {
    $('.select1').select2({
        width: '100%' // Set the width of the dropdown
    });
}

function deleterow(tableID) {
    var table = document.getElementById("table");
    var rowCount = table.rows.length;
    var rowIdToDelete = parseInt(document.getElementById("row_id").value);
    var totalAmountToDelete = parseFloat(document.getElementById("totalamount" + rowIdToDelete).value);
    // alert(totalAmountToDelete);

    // Get the current value of finalamount
    var finalAmountElement = document.getElementById("finalamount");
    var finalAmount = parseFloat(finalAmountElement.value);

    // Subtract totalAmountToDelete from finalamount
    // var newFinalAmount = finalAmount - totalAmountToDelete;
    var newFinalAmount = Math.round(finalAmount - totalAmountToDelete);

    var discountToDelete = parseFloat(document.getElementById("discount" + rowIdToDelete).value);
    // alert(discountToDelete);
    //NaN
    var totalDiscountedValueup = parseFloat(document.getElementById("totaldiscountedval").value);
    var newdiscuntAmount = Math.round(totalDiscountedValueup  - discountToDelete);

    if (newdiscuntAmount < 0) {
    newdiscuntAmount = 0; // Set the new discount amount to zero if it's negative
}

    var disAmountElement = document.getElementById("totaldiscountedval");

    if (!isNaN(discountToDelete)) {
    disAmountElement.value = newdiscuntAmount;
    }
    // Update finalamount with the new value
    finalAmountElement.value = newFinalAmount;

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
// Use $ inside this function
$('.productnew').select2();
});
document.multiselect('#testSelectnew')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});

function enable() {
document.multiselect('#testSelectnew').setIsEnabled(true);
}

function disable() {
document.multiselect('#testSelect2').setIsEnabled(false);
}
</script>

@endsection



