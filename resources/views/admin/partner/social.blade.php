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
</style>

@endsection

@section('main_content')


<div class="page-wrapper">
            
            <div class="container-fluid">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session::get('msg'))
                    <div class="alert alert-success">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{Session::get('msg')}}
                    </div>
                @endif

                <div class="page-titles">
                    <div class="d-flex align-items-center">
                        <h5 class="font-medium m-b-0">Social</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">Social</a>
                        </div>
                    </div>
                </div>

                <div class="card">
                            <div class="card-content">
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
            <form name="myform_add_2" action="{{url('/update_social')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">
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
      $('.edit').click(function(){
        $('#data_edit_modal').modal("open");
        var id = $(this).attr("id");

        $.ajax({
          url:"Social_edit/"+id,
          type:"get",
          dataType:'html',
          success:function(data){

            $('#data_edit').html(data);
            
          }
        });
      });
    });
  </script>


@endsection

