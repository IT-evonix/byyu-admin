@extends('admin.layout.app')

<link href="{{url('assets/css/multiselect.css')}}" rel="stylesheet"/>
    <script src="{{url('assets/js/multiselect.min.js')}}"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <script src="https://unpkg.com/@mapbox/mapbox-sdk/umd/mapbox-sdk.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.js" type="text/javascript"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>

@if($mapset->mapbox == 1 && $mapset->google_map == 0)
<meta name="viewport" content="initial-scale=1,maximum-scale=1,user-scalable=no"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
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
                  <form class="forms-sample" action="{{route('storeupdate', $store->id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}

                     <!--<img src="{{url($store->store_photo)}}" alt="image" name="old_banner" style="width:100px;height:100px; border-radius:50%">-->

                     <div class="row">
                      <div class="col-md-11">
                           <label class="bmd-label-floating">Vendor Image <b>({{ __('keywords.It Should Be Less Then 1000 KB')}})</b></label>
                           <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="image" accept="image/*" />
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>

                      </div>
                      <div class="col-md-1">
                        <div id="imagePreview" class="mt-4">
                           <img src="{{url($store->store_photo)}}" alt="image" name="old_image" style="width:50px;height:50px; border-radius:50%">
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Vendor Name</label>
                          <input type="text" name="store_name" value="{{$store->store_name}}" class="form-control" pattern="[A-Za-z\s]{0,50}" required >
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('Vendor POC Name')}} <span style="color: red">*</span> <b>(Vendor Contact Name)</b></label>
                          <input type="text" name="emp_name" value="{{$store->employee_name}}"  pattern="[A-Za-z\s]{0,50}" class="form-control" required>
                        </div>
                      </div>


                     <div class="col-md-4">
                        <div class="form-group">
                          <label>Vendor POC Number <span style="color: red">*</span> <b>(Vendor Contact Number)</b></label>
                          <input type="text" name="number" id="phone"  value="{{$store->phone_number}}" class="form-control" required>
                          <input type="hidden" name="country_code" id="countryCode" class="form-control" value="{{str_replace('+', '', $store->country_code)}}">
                          <div id="phone-error" style="display:none;color:red;"></div>
                        </div>
                      </div>


                    </div>

                    <div class="row">

                       <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('Comminssion (%)')}}</label><br>
                          <input type="number" name="share" class="form-control" placeholder="share"  value="{{$store->admin_share}}">
                          <!--<input type="hidden" name="share" class="form-control" value="0">-->
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('keywords.Email')}}</label>
                          <input type="email" name="email" id="myEmail" value="{{$store->email}}" class="form-control" multiple required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('keywords.Password')}}</label>
                        <!--   <input type="text" name="password" value="{{$store->password}}" class="form-control"> -->
                           <input type="password" placeholder="Enter New Password If you want to change" name="password" class="form-control">
                        </div>
                      </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                        <div class="form">
                           <label class="bmd-label-floating"> {{ __('keywords.Select ID')}} <span style="color: red">*</span><b>(ID Proof)</b></label>
                          <select name="id_name" class="form-control">
                              <option disabled selected>{{ __('keywords.ID')}}</option>
                              @foreach($id as $ids)
                              <option value="{{$ids->name}}" @if($ids->name==$store->id_type)selected @endif>{{$ids->name}}</option>
                              @endforeach
                         </select>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>{{ __('keywords.ID Number')}} <span style="color: red">*</span><b>(ID Proof Number)</b></label><br>
                          <input type="number" name="id_numb" class="form-control" value="{{$store->id_number}}" required>
                        </div>
                      </div>
                      <!-- <div class="col-md-4">
                        <label class="bmd-label-floating">{{ __('keywords.ID')}} {{ __('keywords.Image')}} <b>({{ __('keywords.It Should Be Less Then 1000 KB')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="id_img" accept="image/*"/>
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>
                      </div>-->

                    </div><br>

                    <div class="row">
                     <div class="col-md-11">
                        <label class="bmd-label-floating">{{ __('keywords.ID')}} {{ __('keywords.Image')}} <b>({{ __('keywords.It Should Be Less Then 1000 KB')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile11" name="id_img" accept="image/*"/>
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                      </div>
                      <div class="col-md-1">
                        <div id="imagePreview2" class="mt-4">
                            <img src="{{url($store->id_photo)}}" alt="image" name="old_image" style="width:50px;height:50px; border-radius:50%">
                        </div>
                      </div>
                    </div><br>

                  <!--    <div class="row">
                        <div class="col-md-6">
                        <div class="form">
                           <label> Vendor City ({{ __('keywords.Unchangeable')}})</label>
                            <input type="text" class="form-control" value="{{$store->city}}" readonly>

                        </div>
                      </div>
                        <div class="col-md-6">
                        <div class="form-group">
                          <label>{{ __('keywords.Delivery Range')}} (KM)</label><br>
                          <input type="number" name="range" class="form-control" value="{{$store->del_range}}">
                        </div>
                      </div>

                    </div> --><br>
                    
                    <div class="row">
                        <div class="col-md-4">
                               <div class="form-group">
                                <label for="autocomplete"><b>Country *</b></label>
                                @php
                                  $selected_country = $store->country;
                                @endphp
                                <select name="country" class="form-control" required>
                                  <option value="" disabled selected>{{ __('keywords.Country')}}</option>
                                  @foreach($countries as $country)
                                  
                                  <option value="{{$country->id}}" @if($selected_country==$country->id) selected @endif>{{$country->country_name}}</option>
                                  
                                  @endforeach
                                </select>
                              </div>
                            </div>
                       
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label>{{ __('City')}}</label><br>
                                  <input type="text" name="city" class="form-control" value="{{$store->city}}" required>
                                </div>
                            </div>
                      
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label for="autocomplete">Detailed Address</label>
                                <input type="text" name="detailed_address" id="detailed_address" class="form-control" value="{{$store->detailed_address}}" required>
                                </div>
                            </div>
                        
                    </div>
                    
                       @if($mapset->mapbox == 0 && $mapset->google_map == 1)
                         <div class="row">
                            <div class="col-md-12">
                               <div class="form-group">
                                <label for="autocomplete"> Vendor Address </label>
                                <input type="text" name="address" id="autocomplete" value="{{$store->address}}" class="form-control">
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
                           <input id="lng" type="hidden" name="lng" value="{{$store->lng}}">
                              <input id="lat" type="hidden" name="lat" value="{{$store->lat}}" >
                            <input id="myInput" type="text" name="address" value="{{$store->address}}" placeholder="address">
                        </div>
                         </div>
                          </div>
                      </div>
                      @endif

                       <!-- <div><b>{{ __('keywords.Time Slot')}}</b><br><br>
                      <div class="row"><br>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('keywords.Start Time')}}</label>
                          <input type="time" name="start_time"  value="{{$store->store_opening_time}}" class="form-control">
                        </div>
                      </div>
                     <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('keywords.End Time')}}</label>
                          <input type="time" value="{{$store->store_closing_time}}" name="end_time" class="form-control">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>{{ __('keywords.Time Slot Interval')}}</label>
                          <input type="number" value="{{$store->time_interval}}" name="interval" class="form-control">
                        </div>
                      </div>
                       -->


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
                    </thead>
                   <tbody>
                   @if(count($store_document) > 0 )
                   @foreach($store_document as $storedocument)
                    <tr>
                     <td>1</td>
                     <td><input type="text" name="name[]"  class="form-control" placeholder="Document Name" required value="{{$storedocument->document_name}}">
                         <input type="hidden" name="row_id" id="row_id" value="{{count($store_document)}}">
                         <input type="hidden" name="row_id_id" id="row_id_id" value="{{count($store_document)}}">
                         <input type="hidden" name="document_id[]" value="{{$storedocument->id}}">
                     </td>
                     <td><input type="file" name="file[]"  class="form-control" placeholder="image" >
                     <td><div id="imagePreview1" class="imagePreview" ><img style="width: 50px;height: 50px;border-radius: 50%;" src="{{ENV('APP_URL')}}uploads/vendor_document/{{$storedocument->document_image}}" /></div></td>
                     <!--@if(!empty($storedocument->document_image))-->
                     <!--<a href="{{ENV('APP_URL')}}uploads/vendor_document/{{$storedocument->document_image}}" target="_blank" style="color:blue;font-size: smaller;">View</a>-->
                     <!--@endif-->
                     </td>
                     </tr>
                     @endforeach
                     @else
                     <tr>
                     <td>1</td>
                     <td><input type="text" name="name[]"  class="form-control" placeholder="Document Name" required>
                         <input type="hidden" name="row_id" id="row_id" value="1">
                         <input type="hidden" name="document_id[]"  value="new_row">
                     </td>
                     <td><input type="file" name="file[]"  class="form-control document-image" placeholder="image" required></td>
                     <td><div id="imagePreview1" class="imagePreview col-md-2" ></div></td>
                     </tr>

                     @endif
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
            $vendor_slots = DB::table('vendor_timeslots')
            ->select('time_slot')
            ->where('store_id', '=', $store->id)
            ->where('day', '=', $day)
            ->pluck('time_slot');

        ?>
        <tr>
            <td><input type="text" name="day_number[]" class="form-control" value="<?php echo $i + 1; ?>" readonly></td>
            <td><input type="text" name="days[]" class="form-control" value="<?php echo $day; ?>" readonly></td>
            <td>
            <select name="time_slots[<?php echo $i; ?>][]" id="testSelect<?php echo $i; ?>" class="form-control" required multiple>
    <?php foreach ($timeSlots as $id => $timeSlot): ?>
        <?php
        $selected = in_array($id, $vendor_slots->toArray()) ? 'selected' : ''; // Check if $id is in $vendor_slots
        ?>
        <option value="<?php echo $id; ?>" <?php echo $selected; ?>><?php echo $timeSlot; ?></option>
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
          <br><br><br>



<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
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

    $("#customFile").change(function () {
        filePreview(this);
    });
    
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

    // google.maps.event.addDomListener(window, 'load', initialize);
</script>

    <script src="https://maps.googleapis.com/maps/api/js?key={{$map}}&libraries=places&callback=initMap"
        async defer></script>

@endif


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
cell3.innerHTML = '<td><input type="file" name="file[]" class="form-control document-image" placeholder="file" required><input type="hidden" name="document_id[]" value="new_row"></td>';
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
    return dialCodeToCountry[dialCode] || '{{$country_code}}'; // Default to "ae" if dial code not found
};

const phoneInput = document.querySelector("#phone");
// const senderphoneInput = document.querySelector("#senderphone");

const errorMsg = document.querySelector("#phone-error");
const validMsg = document.querySelector("#valid-msg");
const countryCodeInput = document.querySelector("#countryCode");
// const sendercountryCodeInput = document.querySelector("#sendercountryCode");
const countryCodeInputnew = document.querySelector("#countryCode").value;
// const sendercountryCodeInputnew = document.querySelector("#sendercountryCode").value;

// Get initial country from dial code
// alert(sendercountryCodeInput)
const initialCountryPhone = getCountryFromDialCode(countryCodeInputnew);
// const initialCountrySenderPhone = getCountryFromDialCode(sendercountryCodeInputnew);

// Initialize plugin for both inputs with separateDialCode option
const itiPhone = window.intlTelInput(phoneInput, {
    initialCountry: initialCountryPhone,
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
    // input.value = truncatedPhoneNumber;
    // alert(type)
    // alert(countryData.dialCode)
    input.value = '';

    countryCodeInput.value = countryData.dialCode;
    
};

phoneInput.addEventListener('input', () => validateInput(phoneInput, itiPhone, countryCodeInput));
phoneInput.addEventListener('countrychange', () => handleCountryChange(phoneInput, itiPhone, countryCodeInput, "sender"));
phoneInput.placeholder = "";

</script>
        
<style>
    .iti{width:100% !important;}
</style>


@endsection

