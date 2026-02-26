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
                <h4 class="card-title">{{ __('Add Banner')}}</h4></div>
                <div class="card-body">
                 <form  id="form" method="post" class="forms-sample" action="{{route('posteventadd')}}" enctype="multipart/form-data">
                {{csrf_field()}}
                    <div class="row">
                        
                        <div class="col-md-4" id="banner_name_div">
                          <div class="form-group">
                            <label class="bmd-label-floating">Banner Name <span style="color: red">*</span></label>
                            <input type="text"  name="event_name" class="form-control" placeholder='Name' required>
                          </div>
                        </div> 
                        
                        
                       
                       <!--<div class="col-md-5">-->
                       <!--   <div id="imagePreview" style="width: 50px;height: 50px;"></div>-->
                       <!--   <div class="form-group">-->
                       <!--     <label class="bmd-label-floating">Special Day Icon -->
                       <!--     <b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:100 KB,Dimension:60 px x 60 px')}})</b></label>-->
                            <!--<input type="file"  name="event_image" class="form-control" >-->
                       <!--     <div class="custom-file">-->
                       <!--       <input type="file" class="custom-file-input" id="customFile" name="event_image" accept="image/*"/>-->
                       <!--       <label class="custom-file-label" for="customFile">Choose file</label>-->
                       <!--     </div>-->
                       <!--   </div>-->
                       <!-- </div> -->
                       
                      
                       <div class="col-md-4" id="banner_name_div">
                          <div class="form-group">
                            <label class="bmd-label-floating">Banner Button Text <b>(Optional)</b></label>
                            <input type="text"  name="description" class="form-control" placeholder='Banner button Name' >
                          </div>
                        </div> 
                        
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">Color Code <b>(Optional)</b></label>
                            <input type="text"  name="color_code" class="form-control" placeholder='Color Code' >
                          </div>
                        </div> 
                        
                        <div class="col-md-12">
                           <div id="imagePreview1" style="width: 50px;height: 50px;"></div>        
                          <div class="form-group">
                            <label class="bmd-label-floating">Banner Img <span style="color: red">*</span><b>({{ __('Accepted formats:jpg, jpeg, png,Max Size:2000 KB,Dimension:For Web:1900 px x 760 px,For App:600 px x 300 px')}})</b></label>
                            <!--<input type="file"  name="event_banner_img" class="form-control" required>-->
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="customFile1" name="event_banner_img" accept="image/*" required/>
                              <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                          </div>
                        </div> 
                       
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">Platform</label>
                            <select name="platform" id="platform" class="form-control" required>
                            <option value="">Select Platform</option> 
                            <option value="web">web</option>   
                            <option value="app">app</option>   
                            </select>
                          </div>
                        </div> 
                        
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">Banner Sequence <span style="color: red">*</span></label>
                            <input type="number"  name="sequence" class="form-control" required>
                          </div>
                        </div> 
                        
                        
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">Select Product
                            <span style="color: red">*</span>
                            <span><b>(which you want to showcase in this special day)</b></span></label>
                            <select name="product_id[]" id="testSelect1" class="form-control" required multiple>
                            @foreach($product_list as $productlist)
                            <option value="{{$productlist->product_id}}">{{$productlist->product_name}}</option>  
                            @endforeach
                            </select>
                          </div>
                        </div> 
                        
                         
                       
                       
                    </div>
                    <!--<div class="row">-->

                    <!--    <div class="col-md-6">-->
                    <!--        <div class="form-group">-->
                    <!--            <label class="bmd-label-floating required-field">Event Start Date <span style="color: red">*</span></label>-->
                    <!--            <input type="date" name="start_date" class="form-control" id="start_date" min="<?php echo date('Y-m-d'); ?>" required>-->
                    <!--        </div>-->
                    <!--      </div>-->
                    <!--      <div class="col-md-6">-->
                    <!--        <div class="form-group">-->
                    <!--            <label class="bmd-label-floating required-field">Event End Date <span style="color: red">*</span></label>-->
                    <!--            <input type="date" name="end_date" class="form-control" id="end_date" min="<?php echo date('Y-m-d'); ?>" required>-->
                    <!--        </div>-->
                    <!--      </div>-->
                    <!-- </div>-->
                     
                    
                    <div class="row">
                     <div class="col-md-6">
                       <div class="form-group">
                            <label class="bmd-label-floating">Meta Title </label>
                            <input type="text"  name="meta_title" class="form-control" placeholder='Meta Title' >
                          </div>
                     </div>
                     <div class="col-md-6">
                       <div class="form-group">
                            <label class="bmd-label-floating">Meta Description </label>
                            <input type="text" name="meta_description" class="form-control" placeholder='Meta Description'>
                          </div>
                     </div>
                   </div>
                    
                     <!-- Message INFORMATION -->
                     
                     <br>
                    <button type="button" onclick="addrow()" class="btn btn-primary pull-center">Add Row</button>
                    <button type="button" onclick="deleterow()" class="btn btn-primary pull-center ml-2">Delete Row</button>
                    <br><br>
                    <div class="table-responsive overflow-content" >
                    <table class="table" id="table">
                    <thead>
                     <th colspan="5"><center><b>Special Day Message (Visible on product detail screen)</b></center></th>    
                    </thead>        
                    <thead>
                        <th>Sr.No</th>
                        <th>Message<span style="color: red">*</span></th>
                    </thead>
                   <tbody> 
                    <tr>
                     <td>1</td> 
                     <td><textarea name="message[]"  class="form-control" placeholder="message"  maxlength="250" required></textarea>
                         <input type="hidden" name="row_id" id="row_id" value="1">
                     </td>
                     </tr>
                    </tbody>
                    </table>
                    </div>
                    
                     <!-- End Row -->
                   

                    <!-- end dyanamic row -->



      
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('eventlist')}}" class="btn">{{ __('keywords.Close')}}</a>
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




