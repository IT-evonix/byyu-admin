
@extends('admin.layout.app')
<link href="{{url('assets/css/multiselect.css')}}" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">

 <script src="{{url('assets/js/multiselect.min.js')}}"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.js" type="text/javascript"></script>
    <script src="https://unpkg.com/@mapbox/mapbox-sdk/umd/mapbox-sdk.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    
@if($mapset->mapbox == 1 && $mapset->google_map == 0)
<meta name="viewport" content="initial-scale=1,maximum-scale=1,user-scalable=no"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* example of setting the width for multiselect */
#testSelect1_multiSelect {
width: 100%;
}
.multiselect-wrapper .multiselect-list {
padding: 5px;
min-width: 91%;
}
        * {
            box-sizing: border-box;
        }

        body {
            font: 16px Arial;
        }

        /*the container must be positioned relative:*/
        .autocomplete {
            position: relative;
            display: inline-block;
        }

        input {
            border: 1px solid transparent;
            background-color: #f1f1f1;
            padding: 10px;
            font-size: 16px;
        }

        input[type=text] {
            width: 100%;
        }

        input[type=submit] {
            background-color: DodgerBlue;
            color: #fff;
            cursor: pointer;
        }

        .autocomplete-items {
            position: absolute;
            border: 1px solid #d4d4d4;
            border-bottom: none;
            border-top: none;
            z-index: 99;
            /*position the autocomplete items to be the same width as the container:*/
            top: 100%;
            left: 0;
            right: 0;
        }

        .autocomplete-items div {
            padding: 10px;
            cursor: pointer;
            background-color: #fff;
            border-bottom: 1px solid #d4d4d4;
        }

        /*when hovering an item:*/
        .autocomplete-items div:hover {
            background-color: #e9e9e9;
        }

        /*when navigating through the items using the arrow keys:*/
        .autocomplete-active {
            background-color: DodgerBlue !important;
            color: #ffffff;
        }
    </style>
    @endif
  @if($mapset->mapbox == 0 && $mapset->google_map == 1)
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
    @endif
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
                  <h4 class="card-title">Vendor Profile</h4>
                </div>
                <div class="card-body">
                  <form class="forms-sample" action="{{route('storeadd')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}

                     <div class="row">
                      <div class="col-md-11">
                           <label class="bmd-label-floating">Vendor Image <b>({{ __('keywords.It Should Be Less Then 1000 KB')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="image" accept="image/*" >
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>
                      </div>
                      <div class="col-md-1">
                        <div id="imagePreview" class="mt-4"></div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">Vendor Name </label>
                          <input type="text" name="store_name" class="form-control" value="{{old('store_name')}}"  pattern="[A-Za-z\s]{0,50}" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Vendor POC Name')}} <span style="color: red">*</span> <b>(Vendor Contact Name)</b></label>
                          <input type="text" name="emp_name" class="form-control"  value="{{old('emp_name')}}"  pattern="[A-Za-z\s]{0,50}" required>
                        </div>
                      </div>

                     <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">Vendor POC Number <span style="color: red">*</span> <b>(Vendor Contact Number)</b></label>
                          <input type="text" name="number" id="phone" class="form-control" value="{{old('number')}}" required>
                          <input type="hidden" name="country_code" id="countryCode" class="form-control" value="{{$country_code}}">
                          <div id="phone-error" style="display:none;color:red;"></div>
                        </div>
                      </div>


                    </div>

                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('Comminssion')}} (%)</label>
                          <input type="number" name="share" class="form-control" value="{{old('share')}}" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Email')}}</label>
                          <input type="email" name="email" class="form-control" id="myEmail" value="{{old('email')}}"  multiple required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Password')}}</label>
                          <input type="text" name="password" class="form-control" value="{{old('password')}}" required>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                        <div class="form">
                           <label class="bmd-label-floating"> {{ __('keywords.Select ID')}} <span style="color: red">*</span><b>(ID Proof)</b></label>
                          <select name="id_name" class="form-control" required>
                              <option disabled selected>{{ __('keywords.ID')}}</option>
                              @foreach($id as $ids)
                              <option value="{{$ids->name}}">{{$ids->name}}</option>
                              @endforeach
                         </select>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>{{ __('keywords.ID Number')}} <span style="color: red">*</span><b>(ID Proof Number)</b></label><br>
                          <input type="number" name="id_numb" class="form-control" placeholder="ID number" required>
                        </div>
                      </div>
                      <!-- <div class="col-md-4">-->
                      <!--  <label class="bmd-label-floating">{{ __('keywords.ID')}} {{ __('keywords.Image')}} <b>({{ __('keywords.It Should Be Less Then 1000 KB')}})</b></label>-->
                      <!--  <div class="custom-file">-->
                      <!--      <input type="file" class="custom-file-input" id="customFile" name="id_img" accept="image/*"/>-->
                      <!--      <label class="custom-file-label" for="customFile">Choose file</label>-->
                      <!--    </div>-->
                      <!--</div>-->
                    </div><br>
                    <div class="row">
                        <div class="col-md-11">
                        <label class="bmd-label-floating">{{ __('keywords.ID')}} {{ __('keywords.Image')}} <b>({{ __('keywords.It Should Be Less Then 1000 KB')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile11" name="id_img" accept="image/*" required>
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>
                      </div>
                      <div class="col-md-1">
                        <div id="imagePreview2" class="mt-4"></div>
                      </div>
                    </div><br>

                     <div class="row">
                       <!--  <div class="col-md-6">
                        <div class="form">
                           <label class="bmd-label-floating"> {{ __('keywords.Select City')}}</label>
                          <select name="city" class="form-control">
                              <option disabled selected>{{ __('keywords.City')}}</option>
                              @foreach($city as $cities)
                              <option value="{{$cities->city_name}}">{{$cities->city_name}}</option>
                              @endforeach
                         </select>
                        </div>
                      </div> -->
                    <!--   <div class="col-md-6">
                        <div class="form-group">
                          <label>{{ __('keywords.Delivery Range')}} (KM)</label><br>
                          <input type="number" name="range" class="form-control" placeholder="Delivery Range in KM"  value="{{old('range')}}">
                        </div>
                      </div> -->
                    </div><br>
                    
                    <div class="row">
                        <div class="col-md-4">
                               <div class="form-group">
                                <label for="autocomplete">Country </label>
                                @php
                                  $selected_country = old('country');
                                @endphp
                                <select name="country" class="form-control" required>
                                  <option value="" disabled selected>{{ __('Country')}}</option>
                                  @foreach($countries as $country)
                                  
                                  <option value="{{$country->id}}" @if($selected_country==$country->id) selected @endif>{{$country->country_name}}</option>
                                  
                                  @endforeach
                                </select>
                              </div>
                            </div>
                       
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label>{{ __('City')}}</label><br>
                                  <input type="text" name="city" class="form-control" value="{{old('city')}}" required>
                                </div>
                            </div>
                      
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label for="autocomplete">Detailed Address</label>
                                <input type="text" name="detailed_address" id="detailed_address" class="form-control" value="{{old('detailed_address')}}" required>
                                </div>
                            </div>
                        
                    </div>
                    
                    @if($mapset->mapbox == 0 && $mapset->google_map == 1)
                         <div class="row">
                            <div class="col-md-12">
                           <div class="form-group">
                            <label for="autocomplete"> Vendor Address </label>
                            <input type="text" name="address" id="autocomplete" class="form-control" value="{{old('address')}}" required>
                        </div>
                          </div>
                      </div>
                      <input type="hidden" name="mapLat" id="mapLat" />
                      <input type="hidden" name="mapLng" id="mapLng" />
                      <div class="col-md-12" id="map" style="height: 200px;"></div>
                      @endif
                     @if($mapset->mapbox == 1 && $mapset->google_map == 0)
                      <div class="row">
                            <div class="col-md-12">
                           <div class="form-group">
                            <label for="autocomplete"> Vendor Address </label>
                       <div class="autocomplete" style="width:100%;">
                           <input id="lng" type="hidden" name="lng">
                              <input id="lat" type="hidden" name="lat">
                            <input id="myInput" type="text" name="address" placeholder="address"  value="{{old('address')}}" required>

                        </div>
                         </div>
                          </div>
                      </div>
                      @endif
                    
                 <!--       <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label>{{ __('keywords.Orders')}}</label><br>
                          <input type="number" name="orders" class="form-control" placeholder="Order Per Time Slot"  value="{{old('orders')}}">
                        </div>
                      </div>
                    </div><br>
                       <div><b>{{ __('keywords.Time Slot')}}</b><br><br>
                      <div class="row"><br>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('keywords.Start Time')}}</label>
                          <input type="time" name="start_time" class="form-control" value="{{old('start_time')}}">
                        </div>
                      </div>
                     <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('keywords.End Time')}}</label>
                          <input type="time" name="end_time" class="form-control"  value="{{old('end_time')}}">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('keywords.Time Slot Interval')}}</label>
                          <input type="number" name="interval" class="form-control" value="{{old('interval')}}">
                        </div>
                      </div> -->

                      <!-- Message INFORMATION -->

                     <br>
                    <button type="button" onclick="addrow()" class="btn btn-primary pull-center">Add Row</button>
                    <button type="button" onclick="deleterow()" class="btn btn-primary pull-center ml-2">Delete Row</button>
                    <br><br>
                    <div class="table-responsive overflow-content" >
                    <table class="table" id="table">
                    <thead>
                     <th colspan="5"><center><b>Upload Document</b></center></th>
                    </thead>
                    <thead>
                        <th>Sr.No</th>
                        <th>Document Name</th>
                        <th>Document Image</th>
                        <th></th>
                    </thead>
                   <tbody>
                    <tr>
                     <td>1</td>
                     <td><input type="text" name="name[]"  class="form-control" placeholder="Document Name" required>
                         <input type="hidden" name="row_id" id="row_id" value="1">
                     </td>
                     <td>
                         <input type="file" name="file[]"  class="form-control document-image" placeholder="image" required>
                         
                      </td>
                      <td><div id="imagePreview1" class="imagePreview col-md-2" ></div></td>
                     </tr>
                    </tbody>
                    </table>
                    </div>

                     <!-- End Row -->
                  <!-- Select Slots Row Start-->
                  <table class="table">
                  <thead>
                     <th colspan="5"><center><b>Time Slot Details (Time When vendor store is open)</b></center></th>
                    </thead>
    <thead>
        <tr>
            <th scope="col">Sr.No</th>
            <th scope="col">Days</th>
            <th scope="col">Time Slot</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $daysOfWeek = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        $timeSlots = $time_slots->pluck('time_slots', 'id')->toArray(); // Assuming $time_slots is the collection of time slots from the database

        for ($i = 0; $i < count($daysOfWeek); $i++) {
            $day = $daysOfWeek[$i];
        ?>
        <tr>
            <td><input type="text" name="day_number[]" class="form-control" value="<?php echo $i + 1; ?>" readonly></td>
            <td><input type="text" name="days[]" class="form-control" value="<?php echo $day; ?>" readonly></td>
            <td>
                <select name="time_slots[<?php echo $i; ?>][]" id="testSelect<?php echo $i; ?>" class="form-control" required multiple>
                    <?php foreach ($timeSlots as $id => $timeSlot): ?>
                        <option value="<?php echo $id; ?>"><?php echo $timeSlot; ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <?php
        }
        ?>
    </tbody>
</table>



<!-- Select Slots Row End-->
                    </div></div><br>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                     <a href="{{route('storeclist')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>

                </div>
              </div>
            </div>
			</div>
          </div>
          </form>
          <br><br>
          <br><br>



<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
  <!-- Include Select2 JavaScript -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $.noConflict();
  $(document).ready(function() {
    bsCustomFileInput.init();
    
    function filePreview(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              $('#categoryForm + embed').remove();
              $('#imagePreview').html('<embed src="'+e.target.result+'" style="width: 50px;height: 50px;border-radius: 50%;"/>');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    $("#customFile11").change(function () {
        filePreview2(this);
    });
    
    function filePreview2(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              $('#categoryForm + embed').remove();
              $('#imagePreview2').html('<embed src="'+e.target.result+'" style="width: 50px;height: 50px;border-radius: 50%;"/>');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    $("#customFile").change(function () {
        filePreview(this);
    });
    
    function filePreview1(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              $('#categoryForm + embed').remove();
              console.log($(input).parent('td').next(),$(input).parents().next());
              $(input).parent('td').next().html('<embed src="'+e.target.result+'" style="width: 50px;height: 50px;border-radius: 50%;"/>');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    $(document).on("change",".document-image",function () {
        filePreview1(this);
    });
  });
</script>

<script>
    const phoneInput = document.querySelector("#phone");
    const errorMsg = document.querySelector("#phone-error"); 
    const validMsg = document.querySelector("#valid-msg");
    const countryCodeInput = document.querySelector("#countryCode");

    // Initialize plugin for both inputs with separateDialCode option
    const itiPhone = window.intlTelInput(phoneInput, {
        initialCountry: "{{$country_code ?? 'ae'}}",
        separateDialCode: true,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    });

    const updateCountryCode = (itiInstance, countryCodeInput) => {
        const countryData = itiInstance.getSelectedCountryData();
        countryCodeInput.value = countryData.dialCode;
    };

    const getRequiredNumberLength = (countryData) => {
        const numberLengths = {
            af: 9, al: 9, dz: 9, as: 10, ad: 6, ao: 9, ai: 10, ag: 10, ar: 10, am: 8, aw: 7, au: 9, at: 10, az: 9, bs: 10, bh: 8, bd: 10, bb: 10, by: 9, be: 9, bz: 7, bj: 9, bm: 10, bt: 8, bo: 8, ba: 8, bw: 9, br: 11, bn: 7, bg: 9, bf: 8, bi: 8, kh: 9, cm: 9, ca: 10, cv: 7, ky: 10, cf: 8, td: 8, cl: 9, cn: 11, co: 10, km: 7, cd: 9, cg: 9, cr: 8, hr: 9, cu: 8, cy: 8, cz: 9, dk: 8, dj: 8, dm: 10, do: 10, ec: 9, eg: 10, sv: 8, gq: 9, er: 7, ee: 7, et: 9, fj: 7, fi: 10, fr: 9, ga: 7, gm: 7, ge: 9, de: 10, gh: 9, gi: 8, gr: 10, gd: 10, gu: 10, gt: 8, gn: 9, gw: 7, gy: 7, ht: 8, hn: 8, hk: 8, hu: 9, is: 7, in: 10, id: 10, ir: 10, iq: 10, ie: 9, il: 10, it: 10, jm: 10, jp: 10, jo: 9, kz: 10, ke: 10, ki: 8, kp: 10, kr: 11, kw: 8, kg: 9, la: 10, lv: 8, lb: 8, ls: 8, lr: 7, ly: 10, li: 7, lt: 8, lu: 9, mo: 8, mk: 8, mg: 10, mw: 7, my: 9, mv: 7, ml: 8, mt: 9, mh: 7, mr: 9, mu: 8, mx: 10, fm: 7, md: 8, mc: 8, mn: 8, me: 8, ms: 10, ma: 9, mz: 9, mm: 8, na: 9, nr: 7, np: 10, nl: 9, nz: 9, ni: 8, ne: 8, ng: 10, nu: 4, nf: 6, mp: 10, no: 8, om: 8, pk: 10, pw: 7, ps: 9, pa: 8, pg: 8, py: 9, pe: 9, ph: 10, pl: 9, pt: 9, pr: 10, qa: 8, ro: 10, ru: 10, rw: 9, ws: 7, sm: 9, st: 8, sa: 9, sn: 9, rs: 9, sc: 7, sl: 8, sg: 8, sk: 9, si: 9, sb: 7, so: 9, za: 9, ss: 9, es: 9, lk: 9, sd: 9, sr: 7, sz: 8, se: 9, ch: 9, sy: 9, tw: 10, tj: 9, tz: 9, th: 9, tl: 7, tg: 8, to: 5, tt: 10, tn: 8, tr: 10, tm: 9, tv: 6, ug: 9, ua: 9, ae: 9, gb: 10, us: 10, uy: 9, uz: 9, vu: 7, ve: 11, vn: 10, vg: 10, vi: 10, ye: 9, zm: 9, zw: 9
        };
        return numberLengths[countryData.iso2] || 10; // Default to 10 if country is not in the list
    };

    const validateInput = (input, itiInstance, countryCodeInput, errorMsg) => {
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

    const handleCountryChange = (input, itiInstance, countryCodeInput, errorMsg) => {
        updateCountryCode(itiInstance, countryCodeInput);
        validateInput(input, itiInstance, countryCodeInput, errorMsg);
        input.placeholder = "";

        const countryData = itiInstance.getSelectedCountryData();
        const requiredLength = getRequiredNumberLength(countryData);
        const phoneNumber = input.value.trim();
        const numericPhoneNumber = phoneNumber.replace(/\D/g, '');
        const truncatedPhoneNumber = numericPhoneNumber.slice(0, requiredLength);
        // input.value = truncatedPhoneNumber;
        input.value = '';
    };

    phoneInput.addEventListener('input', () => validateInput(phoneInput, itiPhone, countryCodeInput, errorMsg));
    phoneInput.addEventListener('countrychange', () => handleCountryChange(phoneInput, itiPhone, countryCodeInput, errorMsg));
    phoneInput.placeholder = "";

    updateCountryCode(itiPhone, countryCodeInput);
    document.querySelector("#phoneForm").addEventListener("submit", function(event) {
            if (errorMsg.style.display === 'block') {
                event.preventDefault(); // Prevent form submission if error message is displayed
            }
        });
</script>

@if($mapset->mapbox == 1 && $mapset->google_map == 0)
<script>

    var geocodingClient = mapboxSdk({accessToken: '{{$mapbox->mapbox_api}}'});

    function autocompleteSuggestionMapBoxAPI(inputParams, callback) {
        geocodingClient.geocoding.forwardGeocode({
            query: inputParams,
            countries: ['In'],
            autocomplete: true,
            limit: 5,
        })
            .send()
            .then(response => {
                const match = response.body;
                callback(match);
            });
    }

    function autocompleteInputBox(inp) {
        var currentFocus;
        inp.addEventListener("input", function (e) {
            var a, b, i, val = this.value;
            closeAllLists();
            if (!val) {
                return false;
            }
            currentFocus = -1;
            a = document.createElement("DIV");
            a.setAttribute("id", this.id + "autocomplete-list");
            a.setAttribute("class", "autocomplete-items");
            this.parentNode.appendChild(a);

            // suggestion list MapBox api called with callback
            autocompleteSuggestionMapBoxAPI($('#myInput').val(), function (results) {
                results.features.forEach(function (key) {
                    b = document.createElement("DIV");
                    b.innerHTML = "<strong>" + key.place_name.substr(0, val.length) + "</strong>";
                    b.innerHTML += key.place_name.substr(val.length);
                    b.innerHTML += "<input type='hidden' data-lat='" + key.geometry.coordinates[1] + "' data-lng='" + key.geometry.coordinates[0] + "'  value='" + key.place_name + "'>";
                    b.addEventListener("click", function (e) {
                        let lat = $(this).find('input').attr('data-lat');
                        let long = $(this).find('input').attr('data-lng');
                        inp.value = $(this).find('input').val();
                        $(inp).attr('data-lat', lat);
                        $(inp).attr('data-lng', long);
                        document.getElementById("lat").value = lat;
                        document.getElementById("lng").value = long;
                        closeAllLists();

                    });
                    a.appendChild(b);
                });
            })
        });


        /*execute a function presses a key on the keyboard:*/
        inp.addEventListener("keydown", function (e) {
            var x = document.getElementById(this.id + "autocomplete-list");
            if (x) x = x.getElementsByTagName("div");
            if (e.keyCode == 40) {
                /*If the arrow DOWN key is pressed,
                increase the currentFocus variable:*/
                currentFocus++;
                /*and and make the current item more visible:*/
                addActive(x);
            } else if (e.keyCode == 38) { //up
                /*If the arrow UP key is pressed,
                decrease the currentFocus variable:*/
                currentFocus--;
                /*and and make the current item more visible:*/
                addActive(x);
            } else if (e.keyCode == 13) {
                /*If the ENTER key is pressed, prevent the form from being submitted,*/
                e.preventDefault();
                if (currentFocus > -1) {
                    /*and simulate a click on the "active" item:*/
                    if (x) x[currentFocus].click();
                }
            }
        });

        function addActive(x) {
            /*a function to classify an item as "active":*/
            if (!x) return false;
            /*start by removing the "active" class on all items:*/
            removeActive(x);
            if (currentFocus >= x.length) currentFocus = 0;
            if (currentFocus < 0) currentFocus = (x.length - 1);
            /*add class "autocomplete-active":*/
            x[currentFocus].classList.add("autocomplete-active");
        }

        function removeActive(x) {
            /*a function to remove the "active" class from all autocomplete items:*/
            for (var i = 0; i < x.length; i++) {
                x[i].classList.remove("autocomplete-active");
            }
        }

        function closeAllLists(elmnt) {
            /*close all autocomplete lists in the document,
            except the one passed as an argument:*/
            var x = document.getElementsByClassName("autocomplete-items");
            for (var i = 0; i < x.length; i++) {
                if (elmnt != x[i] && elmnt != inp) {
                    x[i].parentNode.removeChild(x[i]);
                }
            }
        }

        /*execute a function when someone clicks in the document:*/
        document.addEventListener("click", function (e) {
            closeAllLists(e.target);
        });
    }

    autocompleteInputBox(document.getElementById("myInput"));
</script>





@endif

@if($mapset->mapbox == 0 && $mapset->google_map == 1)
<script src="https://maps.googleapis.com/maps/api/js?key={{$map}}&libraries=places&callback=initialize" async defer></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
{{-- javascript code --}}
<!--<script src="https://maps.google.com/maps/api/js?key={{$map}}=places&callback=initAutocomplete" type="text/javascript"></script>-->
<script>
   $(document).ready(function() {
        $("#lat_area").addClass("d-none");
        $("#long_area").addClass("d-none");
   });
</script>
<script>
   google.maps.event.addDomListener(window, 'load', initialize);

   function initialize() {
       var input = document.getElementById('autocomplete');
       var autocomplete = new google.maps.places.Autocomplete(input);
       autocomplete.addListener('place_changed', function() {
           var place = autocomplete.getPlace();
           $('#latitude').val(place.geometry['location'].lat());
           $('#longitude').val(place.geometry['location'].lng());
           $("#lat_area").removeClass("d-none");
           $("#long_area").removeClass("d-none");
       });
   }
</script>

    <script src="https://maps.googleapis.com/maps/api/js?key={{$map}}&libraries=places&callback=initMap"
        async defer></script>
<script>
     
    if (navigator.geolocation) {
        var latlngData = navigator.geolocation.getCurrentPosition(locationSuccess);
        console.log(latlngData);
    } else {
        $("#locationData").html('Your browser does not support location data retrieval.');
    }

    function locationSuccess(position) {
            var mapLat = position.coords.latitude;
            var mapLng = position.coords.longitude;
            $('#mapLat').val(mapLat);
            $('#mapLng').val(mapLng);
    }

     var geocoder;
     var selected_adr_components = [];
     var selected_country = [];

      function initialize() {
        
      var mapLat = ($('#mapLat').val()) ? $('#mapLat').val(): 25.2048;
      var mapLng = ($('#mapLng').val()) ? $('#mapLng').val(): 55.2708;
      
       const map = new google.maps.Map(document.getElementById("map"), {
          center: { lat: parseFloat(mapLat), lng: parseFloat(mapLng) },
          zoom: 13,
          mapTypeId: "roadmap",
        });

       var input = document.getElementById('autocomplete');
       var options = {
        // componentRestrictions: {country: 'AE'}
      };
       var autocomplete = new google.maps.places.Autocomplete(input,options);
       let markers = [];
       autocomplete.addListener('place_changed', function() {
           var place = autocomplete.getPlace();
           $('#latitude').val(place.geometry['location'].lat());
           $('#longitude').val(place.geometry['location'].lng());
           $("#lat_area").removeClass("d-none");
           $("#long_area").removeClass("d-none");

          if (place.length == 0) {
            return;
          }

          // Clear out the old markers.
          markers.forEach((marker) => {
            marker.setMap(null);
          });
          markers = [];

          // For each place, get the icon, name and location.
          const bounds = new google.maps.LatLngBounds();

        // near_place.forEach((place) => {
          if (!place.geometry || !place.geometry.location) {
            console.log("Returned place contains no geometry");
            return;
          }

          const icon = {};
          // Create a marker for each place.
          markers.push(
            new google.maps.Marker({
              map,
              icon,
              title: place.name,
              position: place.geometry.location,
            }),
          );

          // console.log(near_place);
          // console.log(near_place.geometry.location.lng);
          if (place.geometry.viewport) {
            // Only geocodes have viewport.
            bounds.union(place.geometry.viewport);
          } else {
            bounds.extend(place.geometry.location);
          }
        // });
        map.fitBounds(bounds);
       });

       geocoder = new google.maps.Geocoder();

       google.maps.event.addListener(map, 'click', function(event) {
        // console.log(event.latLng);
         placeMarker(event.latLng);
      });

      function placeMarker(location) {
          markers.forEach((marker) => {
            marker.setMap(null);
          });
          markers = [];
          markers.push(
            new google.maps.Marker({
              position: location, 
              map: map
            }),
          );

          getAddress(location);
      }

      function getAddress(latLng) {
        geocoder.geocode( {'latLng': latLng},
          function(results, status) {
            if(status == google.maps.GeocoderStatus.OK) {
              if(results[0]) {
                console.log(results);
                document.getElementById("autocomplete").value = results[0].formatted_address;
                selected_location = (results[0].formatted_address)?results[0].formatted_address:'';
                selected_lat = (results[0].geometry.location.lat())?results[0].geometry.location.lat():'' ;
                selected_lng = (results[0].geometry.location.lng())?results[0].geometry.location.lng():'';  

                selected_adr_components = results[0].address_components;

                $.each(selected_adr_components, function(key,value) {
                  var vtype = value.types;
                  if(vtype.indexOf("country") != -1 || vtype.indexOf("administrative_area_level_1") != -1){
                    selected_country.push(value.short_name);
                    console.log(selected_country);
                  }
                });
              }
              else {
                console.log("No results");
              }
            }
            else {
              console.log(status);
            }
          });
      } 
   }

    google.maps.event.addDomListener(window, 'load', initialize);
</script>


@endif


<script>
function addrow()
{
var tableRow = document.getElementById("table");
var row_id = document.getElementById("row_id").value;
var id=parseInt(row_id)+1;
document.getElementById("row_id").value = id;
var row = tableRow.insertRow(-1);
var cell1 = row.insertCell(0);
var cell2 = row.insertCell(1);
var cell3 = row.insertCell(2);
var cell4 = row.insertCell(3);
cell1.innerHTML = "<td>"+id+"</td>";
cell2.innerHTML = '<td><input type="text" name="name[]" class="form-control" placeholder="Document Name" required></td>';
cell3.innerHTML = '<td><input type="file" name="file[]" class="form-control document-image" placeholder="file" required></td>';
cell4.innerHTML = '<td><div id="imagePreview1" class="imagePreview" ></div></td>';
}

function deleterow(tableID) {
var table = document.getElementById("table");
var rowCount = table.rows.length;
if(rowCount != 3){
table.deleteRow(rowCount -1);
var row_id = document.getElementById("row_id").value;
var id=parseInt(row_id)-1;
document.getElementById("row_id").value = id;
}
}

</script>



<script>
jQuery(document).ready(function($) {

// Handle multiple select elements with IDs testSelect0 to testSelect6
for (let i = 0; i <= 6; i++) {
    document.multiselect('#testSelect' + i)
    .setCheckBoxClick("checkboxAll", function(target, args) {
        console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
    })
    .setCheckBoxClick("" + i, function(target, args) {
        console.log("Checkbox for item with value '" + i + "' was clicked and got value ", args.checked);
    });
}

function enable() {
    // Enable all select elements
    for (let i = 0; i <= 6; i++) {
        document.multiselect('#testSelect' + i).setIsEnabled(true);
    }
}

function disable() {
    // Disable all select elements
    for (let i = 0; i <= 6; i++) {
        document.multiselect('#testSelect' + i).setIsEnabled(false);
    }
}
});
</script>


<script>
document.getElementById('myEmail').addEventListener('input', function (event) {
const pattern = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;
const emailInput = event.target;
const emailValue = emailInput.value;
// Split the input value by commas and trim whitespace
const emails = emailValue.split(',').map(email => email.trim());
// Validate each email
let allValid = true;
for (const email of emails) {
if (email && !pattern.test(email)) {
allValid = false;
break;
}
}
if (allValid) {
emailInput.setCustomValidity(''); // Valid emails
} else {
emailInput.setCustomValidity('Please enter valid email addresses, separated by commas.'); // Invalid email(s)
}
});
</script>






@endsection



