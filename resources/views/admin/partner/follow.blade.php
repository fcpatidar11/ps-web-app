@extends('master')

@section('title','')

@section('css_js_up')

<style type="text/css">
    .modal{
    height: 104% !important; 
    width: 68% !important;
    }
    select {
     display: block; 
    }
    .select-wrapper input.select-dropdown {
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
                        <h5 class="font-medium m-b-0">Follow</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">Follow</a>
                        </div>
                    </div>
                </div>

                <div class="card">
                            <div class="card-content">
                                <a class="btn-floating btn-large waves-effect waves-light teal add"><i class="material-icons">add</i></a>
                                <br>
                                <table class="striped"> 
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Picture</th>
                                            <th>Link</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($data as $key => $value) { ?>
                                        <tr>
                                            <td><?= $value['name']; ?></td>
                                            <td>  <img src="{{ url('assets/img/'.$value->image) }}" class="img-responsive" alt="" height="70px" width="70px" />      </td>
                                            <td><?= $value['link']; ?></td>
                                            <td><?php if ($value['status']==1) { ?>
                                                <button class="waves-effect waves-light btn-small green">Yes</button>
                                           <?php  }else{ ?>
                                           <button class="waves-effect waves-light btn-small red">No</button>
                                           <?php } ?></td>
                                           <td><a class="waves-effect waves-light btn btn-round blue edit" id="<?= $value['id']; ?>">Edit</a>
                                               <a class="waves-effect waves-light btn btn-round red delete" href="javascript:;" onclick="deleteE_w_ques({{$value->id}})">Delete</a>
                                           </td>
                                       </tr>
                                       <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                
            </div>
            <footer class="center-align m-b-30">All Rights Reserved by <a href="https://patrishisports.com/newsite/teams/">Patrishi Sports. Designed and Developed by </a> Developed by RS Software </footer>
</div>


<!-- Modal Structure -->
<div id="modal_add" class="modal">
    <div class="modal-content">
        <h2>Add Data</h2>
        <div class="row">
            <form action="{{url('/add_fellow')}}" method="post" enctype="multipart/form-data" id="myform_add" onsubmit="return validateForm_add()">
                  @csrf
                <div class="row">
                    <div class="input-field col s6">
                        <input placeholder="Placeholder" id="first_name" name="name" type="text" class="validate">
                        <label for="first_name">Name</label>
                        <b><p style="color: red;" id="name"></p></b>
                    </div>
                    <div class="input-field col s6">
                        <input id="last_name" type="text" name="link" class="validate">
                        <label for="Link">Link</label>
                        <b><p style="color: red;" id="link"></p></b>
                    </div>
                </div>
                <div class="row">
                  <label>Status</label>
                    <div class="input-field">
                        <select name="status">
                                <option value="1">Active</option>
                                <option value="2">Non - Active </option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="file-field input-field">
                        <div class="btn blue darken-1">
                            <span>File</span>
                            <input type="file" name="image" id="myFileInput" multiple>
                        </div>
                        <div class="file-path-wrapper">
                            <input class="file-path validate"  type="text" placeholder="Upload one or more files">
                            
                            <b><p style="color: red;" id="image"></p></b>
                        </div>
                    </div>
                </div>
            <button class="btn waves-effect waves-light" type="submit" name="action">Submit
            <i class="material-icons right">send</i>
            </button>
        </form>
        </div>
    </div>
</div>

<script>
  function validateForm_add() {
    var x = document.forms["myform_add"]["name"].value;
    var y = document.forms["myform_add"]["link"].value;
    var z = document.getElementById('myFileInput').value;
    if (z == "") {
      document.getElementById("image").innerHTML = "Image Can not be empty!";
      return false;
    }
    if (x == "") {
      document.getElementById("name").innerHTML = "Name Can not be empty!";
      return false;
    }
    if (y == "") {
      document.getElementById("link").innerHTML = "Link Can not be empty!";
      return false;
    }
  }
  </script>

<div id="data_edit_modal" class="modal">
    <div class="modal-content">
        <h2>Update Data</h2>
        <div class="row">
            <form name="myform_add_2" action="{{url('/update_follow')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
              <p id="data_edit"></p>
            </div>
            <div class="modal-footer" oninput >
              <button type="submit" class="btn btn-sm btn-primary">Update</button>
            </div>
           </form>
        </div>
    </div>
</div>

  <script>
  function validateForm_update() {
    var x = document.forms["myform_add_2"]["name"].value;
    var y = document.forms["myform_add_2"]["link"].value;

    if (x == "") {
      document.getElementById("name2").innerHTML = "Name Can not be empty!";
      return false;
    }
    if (y == "") {
      document.getElementById("link2").innerHTML = "Link Can not be empty!";
      return false;
    }
  }
  </script>




@endsection

@section('css_js_down')

<script type="text/javascript">
    
</script>

<script type="text/javascript">
    $(document).ready(function(){
      $('.add').click(function(){
        $('#modal_add').modal("open");

      });
    });
  </script>



<script type="text/javascript">
    $(document).ready(function(){
      $('.edit').click(function(){
        $('#data_edit_modal').modal("open");
        var id = $(this).attr("id");

        $.ajax({
          url:"edit_follow/"+id,
          type:"get",
          dataType:'html',
          success:function(data){

            $('#data_edit').html(data);
            
          }
        });
      });
    });
  </script>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    function deleteE_w_ques(id){
    swal({
    title: "Are you sure?",
    text: "Once deleted, you will not be able to recover this Question info!",
    icon: "warning",
    buttons: true,
    dangerMode: true,
    })
.then((willDelete) => {
  if (willDelete) {
    $.ajax({
            type: "GET",
            url: "{{url('del_follow')}}",
            data: {id:id},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal("Qustion deleted successfully!", {
                        icon: "success",
                        }).then(function(){
                            window.location.href = '{{url('follow')}}';                                                  
                        });
                }
            }
                });
    
  } else {
    swal("The Qustion is not deleted!");
  }
});
  }
</script>

@endsection

