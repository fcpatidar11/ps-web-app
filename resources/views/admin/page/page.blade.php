@extends('master')

@section('title','')

@section('css_js_up')

<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>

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
                                <table class="striped"> 
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($data as $key => $value) { ?>
                                        <tr>
                                            <td><?= $value['title']; ?></td>
                                            <td><?= $value['text']; ?></td>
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
            <form name="myform_add_2" action="{{url('/update_page')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
              <p id="data_edit"></p>
            </div>
            <div class="modal-footer" oninput >
              <a href="#!" class="modal-action modal-close waves-effect waves-green btn-flat">Close</a>
              <button type="submit" class="btn btn-sm btn-primary">Update</button>
            </div>
           </form>
        </div>
    </div>
</div>

  <script>
  function validateForm_update() {
    var y = document.forms["myform_add_2"]["title"].value;

    if (y == "") {
      document.getElementById("title").innerHTML = "Title Can not be empty!";
      return false;
    }
  }
  </script>




@endsection

@section('css_js_down')


<script type="text/javascript">
    $(document).ready(function(){
      $('.edit').click(function(){
        $('#data_edit_modal').modal("open");
        var id = $(this).attr("id");

        $.ajax({
          url:"edit_page/"+id,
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

