@extends('master')

@section('title','News Feed')

@section('css_js_up')

<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>

  <link rel="stylesheet" href="{{asset('dist/css/pages/data-table.css')}}">

<style type="text/css">
    .modal{
    height: 104% !important; 
    width: 68% !important;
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
                        <h5 class="font-medium m-b-0">News Feed</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">News Feed </a>
                        </div>
                    </div>
                </div>

                <div class="card">
                  <div class="card-content">
                      <a href="{{'add_news'}}" class="btn-floating btn-large waves-effect waves-light teal "><i class="material-icons">add</i></a>
                      <br>
                      <table id="default_order" class="responsive-table display" style="width:100%"> 
                          <thead>
                              <tr>
                                  <th>Title</th>
                                  <th>Image</th>
                                  <th>Description</th>
                                  <th>Date</th>
                                  <th>Status</th>
                                  <th>Action</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php foreach ($data as $key => $value) { ?>
                              <tr>
                                  <td><?= $value['title']; ?></td>
                                  <td>  <img src="{{ url('/'.$value->image) }}" class="img-responsive" alt="" height="70px" width="70px" /> </td>
                                  <td><?= $value['description']; ?></td>
                                  <td><?= $value['news_date']; ?></td>
                                  <td>  <?= ( $value['status'] == 1 ? 'yes' : 'no' ) ?> </td>
                                 <td>
                                  <a href="{{ url('edit_feed/'.$value['id']) }}" class="waves-effect waves-light btn btn-round blue" >Edit</a>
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


<div id="data_edit_modal" class="modal">
    <div class="modal-content">
        <h2>Update Data</h2>
        <div class="row">
            <form name="myform_add_2" action="{{url('/update_newsfeed')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">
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
    var x = document.forms["myform_add"]["title"].value;
    var y = document.forms["myform_add"]["description"].value;

    if (x == "" ) {
      document.getElementById("title").innerHTML = "Title Can not be empty!";
      return false;
    }

    if (y == "") {
      document.getElementById("description").innerHTML = "link Can not be empty!";
      return false;
    }
    if (z == "") {
      document.getElementById("Description").innerHTML = "Description Can not be empty!";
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
<script src="{{asset('dist/js/pages/datatable/datatable-basic.init.js')}}"></script>

<script>
        CKEDITOR.replace( 'textarea1' );
</script>


<script type="text/javascript">
  /*$('.captain').select2({
        dropdownParent: $('#modal_add'),
         width: '432px' 
    });*/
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

      });
    });
  </script>



<script type="text/javascript">
  
  $( "#default_order" ).delegate( ".edit", "click", function() {
        $('#data_edit_modal').modal("open");
        var id = $(this).attr("id");

        $.ajax({
          url:"edit_feed/"+id,
          type:"get",
          dataType:'html',
          success:function(data){

            $('#data_edit').html(data);
            
          }
        });
      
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

            $('#team_mem').html(data);
            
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
            url: "{{url('del_newsfeed')}}",
            data: {id:id},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal(" Deleted successfully!", {
                        icon: "success",
                        }).then(function(){
                            window.location.href = '{{url('news-feed')}}';                                                  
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
     dropdownParent: $('#modal_add'),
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
     dropdownParent: $('#modal_add'),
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

