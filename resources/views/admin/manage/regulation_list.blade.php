@extends('master')

@section('title','Regulation List')

@section('css_js_up')
<style>
    select {
    display: block;
}
.dataTables_length select {
     display: block; 
}
.swal-button--cancel {
    color: #555;
    background-color: #efefef !important;
}
    </style>
@endsection

@section('main_content')


<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Title and breadcrumb -->
            <!-- ============================================================== -->
            <div class="page-titles">
                <div class="d-flex align-items-center">
                    <h5 class="font-medium m-b-0">Regulation List</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Manage</a>
                        <a href="#!" class="breadcrumb">Regulation List</a>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- Container fluid scss in scafholding.scss -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Sales Summery -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col s12">
                    @if(Session::get('success_message'))
                        <h4 style="color:green;">{{Session::get('success_message')}}</h4>
                    @endif
                        <div class="card">
                            <button class="btn cyan waves-effect waves-light sort" style="float:right">Regulation Sort
                            </button>
                            <div class="card-content">
                                <div id="table_content"></div>
                                <table id="zero_config" class="responsive-table display" style="width:100%">
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- ============================================================== -->
            <!-- Container fluid scss in scafholding.scss -->
            <!-- ============================================================== -->
            <footer class="center-align m-b-30">All Rights Reserved by <a href="{{url('https://patrishisports.com/newsite/teams/')}}">Patrishi Sports. Designed and Developed by </a>RS Software </footer>
</div>

<div id="data_edit_modal" class="modal">
    <div class="modal-content">
        <h2>Update Data</h2>
        <div class="row">
            <form name="myform_add_2" action="{{url('/update_sort')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">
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

@endsection

@section('css_js_down')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script type="text/javascript">
    $(document).ready(function(){
      $('.sort').click(function(){
        $('#data_edit_modal').modal("open");

        $.ajax({
          url:"sort_regulation/",
          type:"get",
          dataType:'html',
          success:function(data){

            $('#data_edit').html(data);
            
          }
        });
      });
    });
  </script>

<script>
$("#table_content").html('<table class="responsive-table display" id="zero_config" style="width:100%"><thead><tr><th>Question</th><th>Answer</th><th>Action</th></tr></thead></table>');

    $(document).ready( function () {
        oTable = $('#zero_config').DataTable({
            "responsive": true,
            "processing": true,
            "serverSide": true,
            "pageLength": 100,
            "ajax": {    
              "url": "{{ route('manage.regulation_list') }}",
            },
            "columns": [
                {data: 'question',  name: 'question'},
                {data: 'answer',  name: 'answer'},
                {data: 'action',  name: 'action'},
            ],


        });  
} );


//delete event
function deleteRegulation(id){
  swal({
  title: "Are you sure?",
  text: "Once deleted, you will not be able to recover this regulation info!",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willDelete) => {
  if (willDelete) {
    $.ajax({
            type: "post",
            url: "{{route('manage.regulation_delete')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal("Regulation deleted successfully!", {
                        icon: "success",
                        }).then(function(){
                            oTable.draw();                                               
                        });
                }
            }
                });
    
  } else {
    swal("The regulation is not deleted!");
  }
});
  }
</script>
@endsection