@extends('master')

@section('title','')

@section('css_js_up')

  <link rel="stylesheet" href="{{asset('dist/css/pages/data-table.css')}}">
  <script type="text/javascript" src="{{asset('assets/jquery-sortable/jquery-sortable.js')}}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}" />


@endsection

@section('main_content')


<div class="page-wrapper">
            
            <div class="container-fluid">

                <div class="page-titles">
                    <div class="d-flex align-items-center">
                        <h5 class="font-medium m-b-0">Manage</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Athlete</a>
                            <a href="#!" class="breadcrumb">Zero Events</a>
                        </div>
                    </div>
                </div>

                <div class="card">
                            <div class="card-content">
                                <br>
                                <a class="waves-effect waves-light btn btn-round red delete" href="javascript:;" onclick="deleteE_w_ques()">Delete These all Athlete having 0 event </a>
                                <table id="default_order" class="responsive-table display" style="width:100%"> 
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($total_athlete as $key => $value) { ?>
                                        <tr>
                                            <td> <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $value)) }}  "> <?= $value; ?> </a>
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


@endsection

@section('css_js_down')

<script src="{{asset('assets/extra-libs/Datatables/datatables.min.js')}}"></script>
<script src="{{asset('dist/js/pages/datatable/datatable-basic.init.js')}}"></script>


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
            url: "{{url('athlete_name_delete_final')}}",
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal(" Deleted successfully!", {
                        icon: "success",
                        }).then(function(){
                            window.location.href = '{{url('athlete_name_delete')}}';                                                  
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

