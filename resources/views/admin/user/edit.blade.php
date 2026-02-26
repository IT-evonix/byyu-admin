@extends('admin.layout.app')
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
   
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
@section ('content')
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
                  <h4 class="card-title">{{ __('keywords.Edit')}} {{ __('keywords.User')}}</h4>
                  <form class="forms-sample" action="{{route('up_user', $user->id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">

                    <div class="row">
                      <!--<div class="col-md-6">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">{{ __('keywords.City')}}</label>-->
                     
                      <!--      <select id="select1"  class="form-control" name="city">-->
                      <!--      @foreach($city as $c)    -->
                      <!--        <option value="{{$c->city_id}}" @if($user->user_city == $c->city_id) selected @endif>{{$c->city_name}}</option>-->
                      <!--       @endforeach -->
                      <!--      </select>-->
                            


                      <!--  </div>-->
                      <!--</div>-->
                      <!-- <div class="col-md-6">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">{{ __('keywords.Address')}}</label>-->
                      <!--  <select id="select2" class="form-control" name="society">-->
                      <!--     @foreach($society as $sc)    -->
                      <!--        <option value="{{$sc->society_id}}" city="{{$sc->city_id}}" @if($user->user_area == $sc->society_id) selected @endif>{{$sc->society_name}}</option>-->
                      <!--       @endforeach -->
                      <!--  </select>-->
                      <!--  </div>-->
                      <!--</div>-->
                      
                    </div>

                     <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.User Name')}}</label>
                          <input type="text"   value="{{$user->name}}" name="name" class="form-control" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.User Email')}}</label>
                          <input type="email" value="{{$user->email}}" name="email" class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2, 4}$" readonly>
                        </div>
                      </div>

                    </div>
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Country</label><br/>
                          <!--<select name="country_code" class="form-control">-->
                          <!--    @foreach($countrycode as $cd)-->
                          <!--    <option value="{{$cd->country_code}}" {{ $cd->country_code == $user->country_code ? "Selected" : "" }}>{{$cd->country_code}}</option>-->
                          <!--    @endforeach-->
                          <!--</select>-->
                          <input type="text" name="phone" id="phone" class="form-control" value="{{$user->user_phone}}" required>
                          <input type="hidden" name="country_code" id="countryCode" class="form-control" value="{{str_replace('+', '', $user->country_code)}}">
                          <div id="phone-error" style="display:none;color:red;"></div>
                        </div>
                      </div>      
                      <!--<div class="col-md-1">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">Prefix </label>-->
                      <!--    <select name="prefix_code" class="form-control">-->
                      <!--        @foreach($prefixcode as $pd)-->
                      <!--        <option value="{{$pd->prefix_code}}" {{ $pd->prefix_code ==  substr($user->user_phone, 0, 2)? "Selected" : "" }}>{{$pd->prefix_code}}</option>-->
                      <!--        @endforeach-->
                      <!--    </select>-->
                      <!--  </div>-->
                      <!--</div>  -->
                      
                      <!--<div class="col-md-4">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">{{ __('keywords.User phone')}}</label>-->
                      <!--    <input type="text"  value="{{$user->user_phone}}" name="phone" class="form-control"  readonly>-->
                      <!--  </div>-->
                      <!--</div>-->
                      
                      <!--<div class="col-md-6">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">{{ __('keywords.User Password')}}</label>-->
                      <!--    <input type="password" placeholder="Enter New Password If you want to change" name="password" class="form-control">-->
                      <!--  </div>-->
                      <!--</div>-->
                       <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Wallet Balance')}}</label>
                          <input type="number" value="{{$user->wallet}}" name="wallet" class="form-control" readonly>
                        </div>
                      </div>

                    </div>
                   
                      <div class="row">
                      
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.User Rewards')}}</label>
                          <input type="number" value="{{$user->rewards}}" name="reward" class="form-control" readonly>
                        </div>
                      </div>
                      
                    <div class="col-md-6">
                    <div class="form-group">
                    <label for="autocomplete"> Account Activate / Deactivate </label>
                    <div class="autocomplete" style="width:100%;">
                    <select name="activate_deactivate_status" class="form-control">
                    <option value="activate" <?php if($user->activate_deactivate_status == 'activate'){ echo "selected"; } ?>  >Activate</option>
                    <option value="deactivate" <?php if($user->activate_deactivate_status == 'deactivate'){ echo "selected"; } ?>  >Deactivate</option>
                    </select>                        
                    </div>
                    </div>
                    </div>
                    </div><br>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('userlist')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>
          <script>
              $("#select1").change(function() {
  if ($(this).data('options') === undefined) {
    /*Taking an array of all options-2 and kind of embedding it on the select1*/
    $(this).data('options', $('#select2 option').clone());
  }
  var id = $(this).val();
  var options = $(this).data('options').filter('[city=' + id + ']');
  $('#select2').html(options);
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
    input.value = '';
    // alert(type)
    // alert(countryData.dialCode)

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




