@extends('admin.layout.app')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>  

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
                  <h4 class="card-title">{{ __('keywords.Edit')}} {{ __('keywords.Category')}}</h4>
                  <form class="forms-sample" action="{{route('UpdateCategory', $cat->cat_id)}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                     <!--<div class="row" align="center">-->
                     <!-- <img src="{{$url_aws.$cat->image}}" alt="image" name="old_image" style="width:100px;height:100px; border-radius:50%">-->
                     <!-- </div>-->
                      <div class="row" style="display:none !important">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Parent Category')}}</label>
                          <select name="parent_id" class="form-control">
                              <option value="0">{{ __('keywords.no parent category')}}</option>
                          </select>
                        </div>
                      </div>
                    </div>

                     <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Title')}} <span style="color: red">*</span> <b>(Category Name)</b></label>
                          <input type="text" pattern="[A-Za-z\s]{0,50}" value="{{$cat->title}}" name="cat_name" class="form-control">
                        </div>
                      </div>
                      <!-- <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Tax')}}</label>
                          <select name="type" class="form-control">
                              
                              <option value="1" @if($cat->tax_type==1)selected @endif>{{ __('keywords.Exclusive')}}</option>
                               <option value="0" @if($cat->tax_type==0)selected @endif>{{ __('keywords.Inclusive')}}</option>
                          </select>
                        </div>
                      </div> -->
                    </div>
                   
                     <div class="row">
                       <div class="col-md-6">
                         <label class="bmd-label-floating">{{ __('keywords.Image')}} <b>({{ __('Accepted formats:jpg, jpeg, png, jfif. Max Size:1000 KB,Dimension:600 px x 600 px')}})</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="cat_image" accept="image/*"/>
                            <label class="custom-file-label" for="customFile">Choose file</label>
                          </div>
                      </div>
                      <div class="col-md-6">
                        <div id="imagePreview">
                           <img src="{{$url_aws.$cat->image}}" alt="image" name="old_image" style="width:100px;height:100px; border-radius:50%">
                        </div>
                      </div>
                      <!-- <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Tax Name')}}</label>
                            <select name="tax" class="form-control">
                               
                              @foreach($tax as $taxes) 
                              <option value="{{$taxes->tax_id}}" @if($cat->tx_id == $taxes->tax_id)selected @endif>{{$taxes->name}}</option>
                               @endforeach
                          </select>
                        </div>
                      </div> -->
                    </div>
                       <div class="row">
                      <div class="col-md-6">
                        <div class="form">
                          <label class="bmd-label-floating">{{ __('keywords.Description')}} <b>({{ __('Category description')}})</b></label>
                          <textarea name="desc" class="form-control">{{$cat ->description}}</textarea>
                        </div>
                      </div>
                      <!-- <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">{{ __('keywords.Tax Percentage')}}</label>
                          <input type="number" name="tax_per"  value="{{$cat->tax_per}}" step="0.01"  class="form-control">
                        </div>
                      </div> -->
                    </div>
                    
                      <div class="row">
                        <!-- <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">Discount Percentage (%)</label>
                            <input type="number" name="discount_per"  value="{{$cat->discount_per}}" step="0.01"  class="form-control">
                          </div>
                        </div> -->
                        
                        
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="bmd-label-floating">Sequence <b>({{ __('Based on a sequence order category will display in frontend')}})</b></label>
                            <input type="number" name="sequence_list" id="sequence_list"  value="{{$cat->sequence_list}}"   class="form-control">
                          </div>
                        </div>
                        
                    
                      </div>
                      
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">From Date <b>({{ __('Category will dispaly from From Date to TO Date in frontend')}})</b></label>
                            <input type="date" name="from_date" id="from_date"  class="form-control" value="{{$cat->from_date}}">
                          </div>
                        </div> 
                        
                        
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="bmd-label-floating">To Date</label>
                            <input type="date" name="to_date" id="to_date"  class="form-control" value="{{$cat->to_date}}">
                          </div>
                        </div>
                      </div>
                      
                       <div class="row">
                       <div class="col-md-6">
                         <div class="form-group">
                              <label class="bmd-label-floating">Meta Title <b>({{ __('Title which is going to be used for SEO in website')}})</b></label>
                              <input type="text"  name="meta_title" class="form-control" placeholder='Meta Title' value="{{$cat->meta_title}}" >
                            </div>
                       </div>
                     </div>

                      <div class="row">
                         <div class="col-md-6">
                           <div class="form-group">
                                <label class="bmd-label-floating">Meta Description <b>({{ __('Description which is going to be used for SEO in website')}})</b></label>
                                <textarea name="meta_description" class="form-control" placeholder='Meta Description'>{{$cat->meta_description}}</textarea>
                              </div>
                         </div>
                       </div>
                       
                       <div class="row">    
                       <div class="col-md-4">

                          <div class="form-group">

                            <label class="bmd-label-floating">Status</label>

                            <select name="status" id="status" class="form-control" required >

                            <option value="">Select Status</option> 

                            <option value="1">Active</option>   

                            <option value="2">Added To Home Page</option> 
                            
                            <option value="3">Inactive</option> 

                            </select>

                            <script type="text/javascript">

                            document.getElementById('status').value="{{$cat->status}}";

                            </script>

                          </div>

                        </div>      
                    </div>    
                         
                    <br>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('catlist')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>
@endsection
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
              $('#imagePreview').html('<embed src="'+e.target.result+'" style="width: 100px;height: 100px;border-radius: 50%;"/>');
          };
          reader.readAsDataURL(input.files[0]);
      }
    }

    $("#customFile").change(function () {
        filePreview(this);
    });
  });
</script>



