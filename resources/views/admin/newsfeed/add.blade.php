@extends('master')

@section('title','News Feed')

@section('css_js_up')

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
                            <a href="#!" class="breadcrumb">News Feed </a>
                        </div>
                    </div>
                </div>

                <div class="card">
                            <div class="card-content">
                                <br>
                                <h2>Add News Feed</h2>
                    <div class="row">
                        <form action="{{url('/add_news')}}" method="post" enctype="multipart/form-data" id="myform_add" onsubmit="return validateForm_add()" enctype="multipart/form-data">
                              @csrf

                             <div class="row">
                              <div class="input-field col s10">
                                  <input  name="title" type="text" class="validate">
                                  <label for="title">Title</label>
                                  <b><p style="color: red;" id="title"></p></b>
                              </div> 
                             </div> 


                             {{-- <div class="row">
                              <div class="input-field col s10">
                                  <input  name="url_link" type="text" class="validate">
                                  <label for="title">Url Link</label>
                                  <small>Add http:/https: before url </small>
                                  <b><p style="color: red;" id="url_link"></p></b>
                              </div> 
                             </div>  --}}

                            <label for="textarea1">Description</label>

                            <div class="row">
                              <div class="input-field col s10">
                                  <textarea id="editor" class="materialize-textarea"  name="description" type="text"></textarea>
                                  <b><p style="color: red;" id="description22"></p></b>
                              </div>
                            </div>

                            <div class="row">
                              <div class="input-field col s10">
                                <label for="title">Date</label>
                                  <input type="text" class="required validate datepicker" name="news_date">
                                  <b><p style="color: red;" id="dat"></p></b>
                              </div>
                            </div>


                            <p>
                                <label>
                                    <input type="checkbox" checked="checked" value="1" name="status" />
                                    <span> Status</span>
                                </label>
                            </p>
{{-- 
                            <div class="row">
                              <div class="input-field col s10">
                                <p>Set Bigger Image :</p>
                                  <p>
                                  <label>
                                  <input type="radio" class="event_year" id="set_big_image" name="set_big_image" value="1">
                                  <span>Yes</span>
                                  </label>
                                  <label>
                                  <input type="radio" class="event_year" id="set_big_image" name="set_big_image" value="0" checked>
                                  <span>No</span>
                                  </label>
                              </div>
                            </div> --}}

                            <div class="row">
                                <div class="file-field input-field">
                                    <div class="btn blue darken-1">
                                        <span>Image Image</span>
                                        <input type="file" name="image" id="myFileInput"  accept="image/*">
                                    </div>
                                    <div class="file-path-wrapper">
                                        <input class="file-path validate"  type="text" placeholder="Upload one  files">
                                    </div>

                                    <small style="color: blue;">Image Min width = 720 & min height = 388</small>

                                    <b><p style="color: red;" id="image"></p></b>
                                    <b><p style="color: blue;" id="image_dimention"></p></b>
                                </div>
                            </div>
                            <button class="btn waves-effect waves-light" type="submit" name="action">Submit
                          <i class="material-icons right">send</i>
                          </button>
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
  function validateForm_add() {
    var x = document.forms["myform_add"]["title"].value;
    var y = document.forms["myform_add"]["news_date"].value;
    var z = document.getElementById("myFileInput").value;

    var str = document.forms["myform_add"]["url_link"].value;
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

    if (y == "") {
      document.getElementById("dat").innerHTML = "Date Can not be empty!";
      return false;
    }

    if (z == "") {
      document.getElementById("image").innerHTML = "Image Can not be empty!";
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

