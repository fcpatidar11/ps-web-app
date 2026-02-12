@extends('master')

@section('title','News Feed')

@section('css_js_up')

<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>

<script src="{{asset('assets/ckeditor5/ckeditor.js')}}"></script>

<link rel="stylesheet" href="{{asset('dist/css/pages/data-table.css')}}">

<style type="text/css">


.captain_2{
  display: block;
}

.captain{
  display: block;
}

.caret{
  display: none;
}
    .swal-button--cancel {
    color: #555;
    background-color: #efefef !important;
}

#default_order_length{
    display: none;
  }
</style>

@endsection

@section('main_content')


<div class="page-wrapper">
            
            <div class="container-fluid">

                @if ($errors->any())
                    <div class="waves-effect waves-light btn btn-round red">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session::get('msg'))
                    <div class="waves-effect waves-light btn btn-round blue">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{Session::get('msg')}}
                    </div>
                @endif

                <div class="page-titles">
                    <div class="d-flex align-items-center">
                        <h5 class="font-medium m-b-0">News Feed</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">Edit News Feed </a>
                        </div>
                    </div>
                </div>

                <div class="card">
                            <div class="card-content">
                                <br>
                                <h2>Update News Feed</h2>
                                <div class="row">
                                    <form name="myform_add_2" action="{{url('/update_newsfeed')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">
                                          @csrf

                                         
                                        <div class="row">
                                          <input type="hidden" name="id" value="{{ $data->id }}">
                                            <div class="input-field col s12">
                                                <input name="title" placeholder="Title " type="text" class="vatitlelidate" value="{{ $data->title }}">
                                                <b><p style="color: red;" id="title"></p></b>
                                            </div> 

                                           </div> 

                                          <div class="row">

                                            <div class="input-field col s12">
                                                <textarea id="editor" class="materialize-textarea"  id="description" name="description" type="text">{{ $data->description }}</textarea>
                                                <b><p style="color: red;" id="description"></p></b>
                                            </div>
                                          </div>


                                          <div class="row">

                                            <div class="input-field col s10">
                                              <label for="title">Date</label>
                                                <input  type="text" class="required validate datepicker" value="{{ $data->news_date }}" name="news_date">
                                                <b><p style="color: red;" id="dat"></p></b>
                                            </div>
                                          </div>


                                          <p>
                                              <label>
                                                @if($data->status == 1 )
                                                  <input type="checkbox" checked="checked"  value="1" name="status" />
                                                  @else
                                                  <input type="checkbox"  value="1" name="status" />
                                                  @endif
                                                  <span> Status</span>
                                              </label>
                                          </p>

                                          <div class="row">
                                            <img src="{{ url('/'.$data->image) }}" height="150px" weight="150px">
                                              <div class="file-field input-field">
                                                  <div class="btn blue darken-1">
                                                      <span>Image Image</span>
                                                      <input type="file" name="image"  id="myFileInput"  accept="image/*">
                                                  </div>
                                                  <div class="file-path-wrapper">
                                                      <input class="file-path validate"  type="text" placeholder="Upload one  files">
                                                  </div>

                                                  <b><p style="color: red;" id="image"></p></b>
                                                  <small style="color: blue;">Image Min width = 720 & min height = 388</small>
                                              </div>
                                          </div>

                                          <button class="btn waves-effect waves-light" type="submit" name="action">Update
                                          <i class="material-icons right">send</i>
                                          </button>


                                           <script>
                                             CKEDITOR.replace( 'textarea222' );
                                         </script>
                                    </form>
                                </div>
                            </div>
                        </div>

                
            </div>
            <footer class="center-align m-b-30">All Rights Reserved by <a href="https://patrishisports.com/newsite/teams/">Patrishi Sports. Designed and Developed by </a> Developed by RS Software </footer>
</div>

{{-- <script type="text/javascript">
    var radioValue = $("input[name='set_big_image']:checked").val();
    
    if (radioValue == 1) {
      document.getElementById("image_dimention").innerHTML = "Image Dimention is 720*388 ";
     }else{
      document.getElementById("image_dimention").innerHTML = "Image Dimention is 340*160 ";
     }

    $('input[type="radio"][name="set_big_image"]').click(function() {
       if(this.checked) {
           var radioValue = $("input[name='set_big_image']:checked").val();
           if (radioValue == 1) {
            document.getElementById("image_dimention").innerHTML = "Image Dimention is 720*388 ";
           }else{
            document.getElementById("image_dimention").innerHTML = "Image Dimention is 340*160 ";
           }
       }
   });
  </script> --}}


<script>
  function validateForm_update() {

    var str = document.forms["myform_add_2"]["url_link"].value;


    var x = document.forms["myform_add_2"]["title"].value;
    var y = document.forms["myform_add_2"]["news_date"].value;


    
    var n = str.indexOf("https://");
    var m = str.indexOf("http://");

    if (n<0 && m<0) {
      document.getElementById("url_link").innerHTML = "Use https or http before Url";
      return false;
    }



    if (x == "" ) {
      document.getElementById("title").innerHTML = "Title Can not be empty!";
      return false;
    }

    if (y == "" ) {
      document.getElementById("dat").innerHTML = "Date Can not be empty!";
      return false;
    }
    
  }
  </script>



@endsection

@section('css_js_down')



<script src="{{asset('assets/extra-libs/Datatables/datatables.min.js')}}"></script>
<script src="{{asset('dist/js/pages/datatable/datatable-basic.init.js')}}"></script>

<script>
    ClassicEditor
        .create( document.querySelector( '#editor' ) )
        .catch( error => {
            console.error( error );
        } );
</script>


@endsection

