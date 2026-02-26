@extends('admin.layout.app')

    <link href="{{url('assets/css/multiselect.css')}}" rel="stylesheet"/>
    <script src="{{url('assets/js/multiselect.min.js')}}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>  
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script>   
    <script src="https://code.jquery.com/jquery-3.4.1.js" type="text/javascript"></script>
    <script src="https://unpkg.com/@mapbox/mapbox-sdk/umd/mapbox-sdk.min.js"></script>

    <!-- summernote -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <!-- end -->

    <!-- vendor css -->

    <style>
/* example of setting the width for multiselect */
#testSelect1_multiSelect {
width: 100%;
}
.multiselect-wrapper .multiselect-list {
padding: 5px;
min-width: 91%;
}


/*date picker*/


/*end*/
</style>
      <!-- end vendor -->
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
                <h4 class="card-title">{{ __('Add Filter Category')}}</h4></div>
                <div class="card-body">
                 <form  id="form" method="post" class="forms-sample" action="{{route('postfilteradd')}}" enctype="multipart/form-data">
                {{csrf_field()}}
                    <div class="row">
                        
                        <div class="col-md-12" id="banner_name_div">
                          <div class="form-group">
                            <label class="bmd-label-floating">Name <span style="color: red">*</span></label>
                            <input type="text"  name="event_name" class="form-control" placeholder='Name' required>
                          </div>
                        </div> 
                        
                      
                       
                       <div class="col-md-12">
                          <div class="form-group">
                            <label class="bmd-label-floating">Icon 
                            <b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:100 KB,Dimension:60 px x 60 px')}})</b></label>
                            <input type="file"  name="event_image" class="form-control" required>
                          </div>
                       </div> 
                        
                        
                        <div class="col-md-12">
                          <div class="form-group">
                            <label class="bmd-label-floating">Select Category<span style="color: red">*</span>
                            <select name="product_id[]" id="testSelect1" class="form-control" required multiple>
                            @foreach($product_list as $productlist)
                            <option value="{{$productlist->cat_id}}">{{$productlist->title}}</option>  
                            @endforeach
                            </select>
                          </div>
                        </div> 
                        
                         
                       
                       
                    </div>
                   
      
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('filterlist')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>

<!-- jQuery -->


<script>
  $('#summernote').summernote({
    placeholder: 'Description',
    tabsize: 2,
    height: 120,
    toolbar: [
    ['style', ['style']],
    ['font', ['bold', 'underline', 'clear']],
    ['color', ['color']],
    ['para', ['ul', 'ol', 'paragraph']],
    ['table', ['table']],
    ['insert', ['link', 'picture', 'video']],
    ['view', ['fullscreen', 'codeview', 'help']]
    ]
  });
</script>

<script>
  $('#summernote1').summernote({
    placeholder: 'Delivery Information',
    tabsize: 2,
    height: 120,
    toolbar: [
    ['style', ['style']],
    ['font', ['bold', 'underline', 'clear']],
    ['color', ['color']],
    ['para', ['ul', 'ol', 'paragraph']],
    ['table', ['table']],
    ['insert', ['link', 'picture', 'video']],
    ['view', ['fullscreen', 'codeview', 'help']]
    ]
  });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Include Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
  <!-- Include Select2 JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
document.multiselect('#testSelect1')
.setCheckBoxClick("checkboxAll", function(target, args) {
console.log("Checkbox 'Select All' was clicked and got value ", args.checked);
})
.setCheckBoxClick("1", function(target, args) {
console.log("Checkbox for item with value '1' was clicked and got value ", args.checked);
});

function enable() {
document.multiselect('#testSelect1').setIsEnabled(true);
}

function disable() {
document.multiselect('#testSelect1').setIsEnabled(false);
}

</script>




<!-- 
<script type="text/javascript">
  $(document).ready(function(){
    $('.degree-selected').change(function () {
        var selectedItem = $(this).val(); // Get the selected item's value
         // Display the selected item's value in the console
        console.log(selectedItem); 
        if (selectedItem === '') {
          console.log(selectedItem);
            if (!$('#other-field').length) {
                $('<input type="text" name="other-field" id="other-field">').appendTo('#form'); 
            }
        }
    });
});
</script> -->

@endsection

<!-- subcategory -->

<!-- end -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="{{url('assets/theme_assets/plugins/bs-custom-file-input/dist/bs-custom-file-input.min.js')}}"></script>
<script>
  $(document).ready(function() {
    bsCustomFileInput.init();

    function filePreview(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              // $('#categoryForm + img').remove();
              // $('#imagePreview').html('<img src="'+e.target.result+'" style="width: 100px;height: 100px;border-radius: 50%;"/>');

              $('#categoryForm + embed').remove();
              $('#imagePreview').html('<embed src="'+e.target.result+'" style="width: 50px;height: 50px;border-radius: 50%;"/>');
            //   $('#banner_name_div').addClass('mt-4 pt-4');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    function filePreview1(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              // $('#categoryForm + img').remove();
              // $('#imagePreview').html('<img src="'+e.target.result+'" style="width: 100px;height: 100px;border-radius: 50%;"/>');

              $('#categoryForm + embed').remove();
              $('#imagePreview1').html('<embed src="'+e.target.result+'" style="width: 50px;height: 50px;border-radius: 50%;"/>');
            //   $('#banner_name_div').addClass('mt-4 pt-4');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    $("#customFile").change(function () {
        filePreview(this);
    });

    $("#customFile1").change(function () {
        filePreview1(this);
    });
  });
</script>

<!-- dyanmic Row -->

<script>
function addrow()
{
var tableRow = document.getElementById("table");
var row_id = document.getElementById("row_id").value;
var id=parseInt(row_id)+1;
if (id <= 10) {

document.getElementById("row_id").value = id;
var row = tableRow.insertRow(-1);
var cell1 = row.insertCell(0);
var cell2 = row.insertCell(1);
cell1.innerHTML = "<td>"+id+"</td>";
cell2.innerHTML = '<td><textarea  name="message[]" class="form-control" placeholder="message" required  maxlength="250" ></textarea></td>';
} else {
        alert("You can only add up to 10 rows.");
    }
    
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







<!-- end -->




