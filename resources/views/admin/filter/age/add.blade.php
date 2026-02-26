@extends('admin.layout.app')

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
                  <h4 class="card-title">{{ __('keywords.Add')}} Age Filter</h4>
                  <form class="forms-sample" action="{{route('AddNewagefilter')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                </div>
                <div class="card-body">
                     <div class="row">
                     
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Min Age ( Only Number )</label>
                          <input type="number" name="min_age" class="form-control" required>
                        </div>
                      </div>   
                      
                      
                       <div class="col-md-6">
                        <div class="form-group">
                          <label class="bmd-label-floating">Max Age ( Only Number )</label>
                          <input type="number" name="max_age" class="form-control" required>
                        </div>
                      </div>  
                      
                      <!--<div class="col-md-6">-->
                      <!--  <div class="form-group">-->
                      <!--    <label class="bmd-label-floating">Icon File</label>-->
                      <!--    <input type="file" name="icon_image" class="form-control">-->
                      <!--  </div>-->
                      <!--</div>   -->
                      
                    </div>
                    
                    <br>
                    <button type="submit" class="btn btn-primary pull-center">{{ __('keywords.Submit')}}</button>
                    <a href="{{route('agefilter')}}" class="btn">{{ __('keywords.Close')}}</a>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
			</div>
          </div>
@endsection




