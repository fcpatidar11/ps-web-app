@extends('master')

@section('title','')

@section('css_js_up')

<link rel="stylesheet" href="{{asset('dist/css/pages/data-table.css')}}">


<style type="text/css">
    .modal{
    height: 104% !important; 
    width: 68% !important;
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

                <div class="card">
                            <div class="card-content">
                                <a class="btn-floating btn-large waves-effect waves-light teal add"><i class="material-icons">add</i></a>
                                <br>
                                <table id="default_order" class="responsive-table display" style="width:100%"> 
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Logo</th>
                                            <th>Banner</th>
                                            <th>Captain</th>
                                            <th>Members</th>
                                            <th>Mission</th>
                                            <th>Team Goal</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($data as $key => $value) { ?>
                                        <tr>
                                            <td><?= $value['name']; ?></td>
                                            <td>  <img src="{{ url('assets/img/'.$value->logo) }}" class="img-responsive" alt="" height="70px" width="70px" /> </td>
                                            <td>  <img src="{{ url('assets/img/'.$value->banner_img) }}" class="img-responsive" alt="" height="70px" width="70px" /> </td>
                                            <td><?= $value['captain']; ?></td>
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
            <form action="{{url('/add_team')}}" method="post" enctype="multipart/form-data" id="myform_add" onsubmit="return validateForm_add()">
                  @csrf
                <div class="row">
                    <div class="input-field col s6">
                        <input placeholder="Placeholder" id="first_name" name="name" type="text" class="validate">
                        <label for="first_name">Name</label>
                        <b><p style="color: red;" id="name"></p></b>
                    </div>
                    <div class="input-field col s7">
	                    <select class="captain" name="captain" id="captain">
	                      <option value="">Select Captain</option>
		                    <?php foreach ($captain as $key => $value) { ?>
		                    	<option value="<?php echo $value->athlete_name; ?>"><?php echo $value->athlete_name; ?></option>
		                    <?php  } ?>
	                   </select>
	                   <b><p style="color: red;" id="captain2"></p></b>
                    </div>
                    <div class="input-field col s7">
	                    <select class="captain" name="captain" id="captain">
	                      <option value="">Select Captain</option>
		                    <?php foreach ($captain as $key => $value) { ?>
		                    	<option value="<?php echo $value->athlete_name; ?>"><?php echo $value->athlete_name; ?></option>
		                    <?php  } ?>
	                   </select>
	                   <b><p style="color: red;" id="captain2"></p></b>
                    </div>
                </div>
                <div class="row">
                    <div class="file-field input-field">
                        <div class="btn blue darken-1">
                            <span>Banner Image</span>
                            <input type="file" name="banner_img" id="banner_img" id="myFileInput" multiple>
                        </div>
                        <div class="file-path-wrapper">
                            <input class="file-path validate"  type="text" placeholder="Upload one  files">
                        </div>
                        <b><p style="color: red;" id="banner_img2"></p></b>
                    </div>
                </div>
                <div class="row">
                    <div class="file-field input-field">
                        <div class="btn blue darken-1">
                            <span>Logo</span>
                            <input type="file" name="logo" id="myFileInput" multiple>
                        </div>
                        <div class="file-path-wrapper">
                            <input class="file-path validate"  type="text" placeholder="Upload one  files">
                        </div>
                        <b><p style="color: red;" id="image"></p></b>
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
    var y = document.getElementById('captain').value;
    var z = document.getElementById('myFileInput').value;
    var zx = document.getElementById('banner_img').value;

    if (x == "") {
      document.getElementById("name").innerHTML = "Name Can not be empty!";
      return false;
    }

    if (y == "") {
      document.getElementById("captain2").innerHTML = "Captain Can not be empty!";
      return false;
    }

    if (z == "") {
      document.getElementById("image").innerHTML = "Image Can not be empty!";
      return false;
    }
    
    if (zx == "") {
      document.getElementById("banner_img2").innerHTML = "Image Can not be empty!";
      return false;
    }
    
    
  }
  </script>

  <div class="modal fade" id="data_edit_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"> Edit  </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        
        <form name="myform_add_2" action="{{url('/update_team')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">
            @csrf
          <div class="modal-body">
            <h2>Update Data</h2>
            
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

    if (x == "") {
      document.getElementById("name2").innerHTML = "Name Can not be empty!";
      return false;
    }

  }
  </script>


@endsection

@section('css_js_down')

<script src="{{asset('assets/extra-libs/Datatables/datatables.min.js')}}"></script>
<script src="{{asset('dist/js/pages/datatable/datatable-basic.init.js')}}"></script>


<script type="text/javascript">
	$('.captain').select2({
		
        dropdownParent: $('#modal_add'),
         width: '432px' 
    });
    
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
          url:"edit_team/"+id,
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

