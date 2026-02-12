@extends('master')

@section('title','')

@section('css_js_up')

  <link rel="stylesheet" href="{{asset('dist/css/pages/data-table.css')}}">
  <script type="text/javascript" src="{{asset('assets/jquery-sortable/jquery-sortable.js')}}"></script>
  <script type="text/javascript" src="https://cdn.ckeditor.com/4.6.2/standard/ckeditor.js"></script>
  <script src="{{asset('assets/tinymce/js/tinymce/tinymce.min.js')}}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}" />

<style type="text/css">
    .modal {
    height: 192% !important;
    width: 84% !important;

    display: none;
    position: fixed;
    left: 0;
    right: 0;
    background-color: #fafafa;
    padding: 0;
    max-height: 92%;
    width: 55%;
    margin: auto;
    overflow-y: auto;
    border-radius: 2px;
    will-change: top, opacity;
}


.select-wrapper input.select-dropdown {
  display: none;
}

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
                        <h5 class="font-medium m-b-0">Team</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">Team</a>
                        </div>
                    </div>
                </div>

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
                                            <!--<th>Mission</th>
                                            <th>Goal</th>
                                            <th>Description</th>-->
                                            <th>Team Members</th>
                                            <th>Link</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($data as $key => $value) { ?>
                                        <tr>
                                            <td><?= $value['name']; ?></td>
                                            <td>  <img src="{{ url('assets/img/'.$value->logo) }}" class="img-responsive" alt="" height="70px" width="70px" /> </td>
                                            <td>  <img src="{{ url('assets/img/'.$value->banner_img) }}" class="img-responsive" alt="" height="70px" width="70px" /> </td>
                                            <td><?= $value['captain_name']; ?></td>
                                            <td> <a class="waves-effect waves-light btn orange members" id="<?= $value['id']; ?>">Show</a> </td>
                                            <td> <?= $value['link']; ?> </td>
                                           <td>
                                            <a class="waves-effect waves-light btn btn-round blue edit" id="<?= $value['id']; ?>">Edit</a>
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
<div id="modal_add" class="modal" style="z-index: 1003;opacity: 1;top: 12%;transform: scaleX(1) scaleY(1);">
    <div class="modal-content">
        <h2>Add Data</h2>
        <div class="row">
            <form action="{{url('/add_team')}}" method="post" enctype="multipart/form-data" id="myform_add" onsubmit="return validateForm_add()">
                  @csrf

                 <div class="row">
                  <div class="input-field col s6">
                      <input  id="first_name" name="name" type="text" class="validate">
                      <label for="first_name">Name</label>
                      <b><p style="color: red;" id="name"></p></b>
                  </div> 
                 </div> 

                 <div class="row">
                    <div class="file-field input-field">
                        <div class="btn blue darken-1">
                            <span>Leader Image </span>
                            <input type="file" name="leader_image" id="leader_image"  accept="image/*">
                        </div>
                        <div class="file-path-wrapper">
                            <input class="file-path validate"  type="text" placeholder="Upload one  files">
                        </div>
                        <b><p style="color: blue;" >Image should be 240 * 270 </p></b>
                    </div>
                </div>

                 <div class="row">
                  <div class="input-field col s6">
                      <input  id="leader_email" name="leader_email" type="email" class="validate">
                      <label for="leader_email">Team Leader Email</label>
                      <b><p style="color: red;" id="leader_email_msg"></p></b>
                  </div>
                 </div>
                <div class="row">
                  <div class="input-field col s6">
                      <input  id="leader_password" name="leader_password" type="password" class="validate">
                      <label for="leader_password">Team Leader Password</label>
                      <b><p style="color: red;" id="leader_password_msg"></p></b>
                  </div>
                 </div>

                 <div class="row">
                  <div class="input-field col s6">
                      <input  name="leader_phone" type="text" class="validate">
                      <label >Team Leader Phone</label>
                  </div>
                 </div>

                 <div class="col m6">
                    <p>
                    <label>
                        <input name="leader_email_status" value="1" type="radio"   class="radio_button" />
                        <span>Active Leader Email</span>
                    </label>
                    </p>
                </div>
                <div class="col m6">
                    <p>
                    <label> 
                        <input name="leader_email_status" value="0"  type="radio" class="radio_button" checked/>
                        <span>Decative Leader Email</span>
                    </label>
                    </p>
                </div>

                 <div class="col m6">
                    <p>
                    <label>
                        <input name="leader_phone_status" value="1" type="radio"   class="radio_button" />
                        <span>Active Leader Phone</span>
                    </label>
                    </p>
                </div>
                <div class="col m6">
                    <p>
                    <label> 
                        <input name="leader_phone_status" value="0"  type="radio" class="radio_button" checked/>
                        <span>Decative Leader Phone</span>
                    </label>
                    </p>
                </div>

                 <div class="col m6">
                    <p>
                    <label>
                        <input name="leader_information_status" value="1" type="radio"   class="radio_button" />
                        <span>Active Leader Information</span>
                    </label>
                    </p>
                </div>
                <div class="col m6">
                    <p>
                    <label> 
                        <input name="leader_information_status" value="0"  type="radio" class="radio_button" checked/>
                        <span>Decative Leader Information</span>
                    </label>
                    </p>
                </div>
                 
                <div class="row">

                  <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Team Members</label>
                  <div></div>

                    <div class="input-field col s6" id="rs_team_2">
                      <select class="captain_2" name="team_members[]" id="team_members" multiple>
                     </select>
                     <b><p style="color: red;" id="team_members"></p></b>
                    </div>
          <div></div>
                    <div class="input-field col s7 drpdown" id="rs_parent">
                      <select class="captain" name="captain" id="captain">
                     </select>
                    </div>

                </div>

                <div class="row">
                  <div class="input-field input_field" style="display: none;">
                      <input  id="Team_captain_text" name="Team_captain_text" type="text" class="validate">
                      <label for="first_name">Team Captain</label>
                  </div>
                  <b><p style="color: red;" id="captain2"></p></b>
                      <div class="col m6">
                        <p>
                        <label>
                            <input name="value" value="1" type="radio" checked  class="radio_button" />
                            <span>Select Captain From Dropdown</span>
                        </label>
                        </p>
                    </div>
                    <div class="col m6">
                        <p>
                        <label>
                            <input name="value" value="0"  type="radio" class="radio_button" />
                            <span>Select Captain From Text</span>
                        </label>
                        </p>
                    </div>
                </div>
                <div class="row">

                  <div class="input-field">  
                  <label for="textarea_description">Description</label><br><br> 
                     <textarea id="textarea_description" class="materialize-textarea"  name="description" type="text"></textarea>
                      
                  </div>
                  <b><p style="color: red;" id="Description"></p></b>
                  <div class="input-field">
                       <label for="textarea_mission">Mission</label><br><br> 
                      <textarea id="textarea_mission" class="materialize-textarea" name="mission" type="text"></textarea>
                     
                  </div>
                  <b><p style="color: red;" id="mission"></p></b>

                  <div class="input-field">
                         <label for="textarea_goal">Team Goal</label><br><br> 
                      <textarea id="textarea_goal" class="materialize-textarea" name="goal"></textarea>
                   
                  </div>
                  <b><p style="color: red;" id="goal"></p></b>

                  <div class="input-field">
                      <input  id="link" name="link" type="text" class="validate">
                      <label for="first_name">Team Link</label>
                  </div>
                  <b><p style="color: red;" id="link_2"></p></b>

                  <div class="input-field">
                      <input  name="facebook_link" type="text" class="validate">
                      <label for="first_name">Facebook Link</label>
                  </div>

                  <div class="input-field">
                      <input  name="instragram_link" type="text" class="validate">
                      <label for="first_name">Instragram Link</label>
                  </div>

                  <div class="input-field">
                      <input  name="youtube_link" type="text" class="validate">
                      <label for="first_name">Youtube Link</label>
                  </div>
                </div>


                <p>
                    <label>
                        <input type="checkbox" checked="checked" value="1" name="fb_status" />
                        <span>Facebook Status</span>
                    </label>
                </p>
                <p>
                    <label>
                        <input type="checkbox" checked="checked" value="1"  name="instragram_status"/>
                        <span>Instragram Status</span>
                    </label>
                </p>
                <p>
                    <label>
                        <input type="checkbox" checked="checked" value="1"  name="youtube_status"/>
                        <span>Youtube Status</span>
                    </label>
                </p>

				<div class="row">
					<div class="file-field input-field">
						Visibility
						 <p>
                    <label>
                        <input type="radio" checked="checked" value="1"  name="visibility"/>
                        <span>Yes</span>
                    </label>
                </p>
                <p>
                    <label>
                        <input type="radio" value="0"  name="visibility"/>
                        <span>No</span>
                    </label>
                </p>
					</div>
				</div>
                <div class="row">
                    <div class="file-field input-field">
                        <div class="btn blue darken-1">
                            <span>Banner Image</span>
                            <input type="file" name="banner_img" id="banner_img" id="myFileInput"  accept="image/*">
                        </div>
                        <div class="file-path-wrapper">
                            <input class="file-path validate"  type="text" placeholder="Upload one  files">
                        </div>
                        <p style="color: red;">Image size should be 1350*462</p>
                        <b><p style="color: red;" id="banner_img2"></p></b>
                    </div>
                </div>

                <div class="row">
                    <div class="file-field input-field">
                        <div class="btn blue darken-1">
                            <span>Logo</span>
                            <input type="file" name="logo" id="myFileInput"  accept="image/*">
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

<div id="data_edit_modal" class="modal">
    <div class="modal-content">
        <h2>Update Data</h2>
        <div class="row">
            <form name="myform_add_2" action="{{url('/update_team')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">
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
    $(document).ready(function(){
        $(".radio_button").click(function(){
            var radioValue = $("input[name='value']:checked").val();
            if(radioValue == 0){
                $(".drpdown").css("display", "none");
                $(".input_field").css("display", "block");
            }else{
                $(".drpdown").css("display", "block");
                $(".input_field").css("display", "none");
            }
        });
    });
</script>

<script>
  function validateForm_add() {
     
     tinymce.triggerSave();  
    var x = document.forms["myform_add"]["name"].value;
    var xx = document.forms["myform_add"]["mission"].value;
    var xy = document.forms["myform_add"]["goal"].value;
    var xyz = document.forms["myform_add"]["description"].value;
    var link = document.forms["myform_add"]["link"].value;

    var team_captain_text = document.forms["myform_add"]["Team_captain_text"].value;

    var y = document.getElementById('captain').value;

    var yy = document.getElementById('team_members').value;
    var z = document.getElementById('myFileInput').value;

    var zx = document.getElementById('banner_img').value;

    var leader_email = document.getElementById('leader_email').value;
    var leader_password = document.getElementById('leader_password').value;


    if (leader_email != '')
    {
        if (leader_password == '')
        {
            document.getElementById("leader_password_msg").innerHTML = "Team Leader password Can not be empty!";
            return false;
        }
    }
    if (leader_password != '')
    {
        if (leader_email == '')
        {
            document.getElementById("leader_password_msg").innerHTML = "Team Leader Email Can not be empty!";
            return false;
        }
    }

    if (team_captain_text == "" && y =="" ) {
      document.getElementById("captain2").innerHTML = "Captain Can not be empty!";
      return false;
    }

    if (link == "") {
      document.getElementById("link_2").innerHTML = "link Can not be empty!";
      return false;
    }
    if (xyz == "") {
      document.getElementById("Description").innerHTML = "Description Can not be empty!";
      return false;
    }

    if (xx == "") {
      document.getElementById("mission").innerHTML = "Mission Can not be empty!";
      return false;
    }

    if (xy == "") {
      document.getElementById("goal").innerHTML = "Goal Can not be empty!";
      return false;
    }

    if (yy == "") {
      document.getElementById("team_members").innerHTML = "Team Members Can not be empty!";
      return false;
    }

    if (x == "") {
      document.getElementById("name").innerHTML = "Name Can not be empty!";
      return false;
    }

    if (z == "") {
      document.getElementById("image").innerHTML = "Logo Can not be empty!";
      return false;
    }
    
    if (zx == "") {
      document.getElementById("banner_img2").innerHTML = "Banner Can not be empty!";
      return false;
    }
    
    
  }
  </script>

<!-- Modal Structure -->
<div id="team_members_show" class="modal">
    <div class="modal-content">
        <p id="team_mem"></p>
    </div>
</div>


@endsection

@section('css_js_down')

<script src="{{asset('assets/extra-libs/Datatables/datatables.min.js')}}"></script>


<script type="text/javascript">
window.addEventListener('DOMContentLoaded', (event) => {
   $('#default_order').DataTable({
    "order": [
        [3, "desc"]
    ]
});
});

</script>

<script type="text/javascript">
  /*$('.captain_2').select2({
        dropdownParent: $('#modal_add'),
         width: '432px' 
    });*/
</script>



<script type="text/javascript">
    $(document).ready(function(){
      $('.add').click(function(){
        $('#modal_add').modal("open");
           // CKEDITOR.replace('textarea_description');
        //    CKEDITOR.replace('textarea_mission');
         //   CKEDITOR.replace('textarea_goal');
      });
    });
  </script>



<script type="text/javascript">
  
  $( "#default_order" ).delegate( ".edit", "click", function() {
        $('#data_edit_modal').modal("open");
        var id = $(this).attr("id");

        $.ajax({
          url:"edit_team/"+id,
          type:"get",
          dataType:'html',
          success:function(data){

            $('#data_edit').html(data);
           // CKEDITOR.replace('textarea_description2');
        //    CKEDITOR.replace('textarea_mission2');
        //    CKEDITOR.replace('textarea_goal2');
            
          }
        });
      
  });
    
  </script>
   <script>
tinymce.init({
  selector: '#textarea_description, #textarea_mission, #textarea_goal',
  height: 300,
    license_key: 'gpl'
});
</script>

  <script type="text/javascript">


$( "body" ).delegate( ".members", "click", function() {
$('#team_members_show').modal("open");
        var id = $(this).attr("id");

        $.ajax({
          url:"team_member/"+id,
          type:"get",
          dataType:'html',
          success:function(data){

            var sort_n_x;

$("ul.limited_drop_targets").sortable("destroy");
            $('#team_mem').html(data);


            var group = $("ul.limited_drop_targets").sortable({

            onDrop: function ($item, container, _super) {

                sort_n_x = group.sortable("serialize").get().join("\n");

               
              _super($item, container);
            },
            serialize: function (parent, children, isContainer) {
              console.log(isContainer);
              return isContainer ? children.join() : parent.attr('member-id');
            },
            tolerance: 6,
            distance: 10
          });


$(".order_submit").click(function(){

    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }
    });

    var team_id = $('#team_id').val();

    var res = String(sort_n_x);
    var order = JSON.stringify(res);
    $.ajax({
          url:"team_members_order",
          type:"POST",
          dataType:'html',
          data:{team_id:team_id, order:sort_n_x},
          success:function(data){

            if (data==1) {
              alert('Successfully Odered Team members')
            }
            
          }
        });

  });


          }
        });
});

  </script>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    function deleteE_w_ques(id){
    swal({
    title: "Are you sure?",
    text: "Once deleted, you will not be able to recover this info!",
    icon: "warning",
    buttons: true,
    dangerMode: true,
    })
.then((willDelete) => {
  if (willDelete) {
    $.ajax({
            type: "GET",
            url: "{{url('del_team')}}",
            data: {id:id},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal(" Deleted successfully!", {
                        icon: "success",
                        }).then(function(){
                            window.location.href = '{{url('team')}}';                                                  
                        });
                }
            }
                });
    
  } else {
    swal("The Qustion is not deleted!");
  }
});
  }
  
  
   $('#team_members').select2({
        //placeholder: 'Select a Student',
     dropdownParent: $('#rs_team_2'),
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
  
     $('#captain').select2({
        placeholder: 'Select a Captain From Athlete',
     dropdownParent: $('#rs_parent'),
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
</script>

@endsection

