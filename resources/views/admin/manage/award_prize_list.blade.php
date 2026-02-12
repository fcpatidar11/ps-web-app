@extends('master')

@section('title','Award & Prize List')

@section('css_js_up')
<style>
    select {
    display: block;
}
	#zero_config_filter{
		display:none;
	}	
.select-wrapper input.select-dropdown{
	display: none !important;
}
.caret{
	display: none;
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
                    <h5 class="font-medium m-b-0">Award & Prize List</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Manage</a>
                        <a href="#!" class="breadcrumb">Award & Prize</a>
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
                            <div class="card-content">
								<select id="event" onchange="filter($(this).val())">
									<option value="">--Select Event--</option>
									@foreach($events as $e)
										<option value="{{$e->id}}">{{$e->event_name}}</option>
									@endforeach
								</select>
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
@endsection

@section('css_js_down')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
$("#table_content").html('<table class="responsive-table display" id="zero_config" style="width:100%"><thead><tr><th>Event</th><th>Award Image</th><th>Title</th><th >Details</th><th>Action</th></tr></thead></table>');

    $(document).ready( function () {
        oTable = $('#zero_config').DataTable({
            "responsive": true,
            "processing": true,
            "serverSide": true,
            "pageLength": 100,
            "ajax": {    
              "url": "{{ route('manage.award_prize_list') }}",
            },
            "columns": [
                {data: 'event',  name: 'event'},
                {data: 'image',  name: 'image'},
                {data: 'title',  name: 'title'},
                {data: 'details',  name: 'details'},
                {data: 'action',  name: 'action'},
            ],


        });  
} );

//filter
function filter(event){
$("#table_content").html("");
$("#table_content").html('<table class="responsive-table display" id="zero_config" style="width:100%"><thead><tr><th>Event</th><th>Award Image</th><th>Title</th><th >Details</th><th>Action</th></tr></thead></table>');
	oTable = $('#zero_config').DataTable({
            "responsive": true,
            "processing": true,
            "serverSide": true,
            "pageLength": 100,
            "ajax": {    
              "url": "{{ route('manage.award_prize_list') }}",
			  "data": {event:event,"_token":"{{csrf_token()}}"}	
            },
            "columns": [
                {data: 'event',  name: 'event'},
                {data: 'image',  name: 'image'},
                {data: 'title',  name: 'title'},
                {data: 'details',  name: 'details'},
                {data: 'action',  name: 'action'},
            ],


        });
}
	
//delete award
function deleteAward(id){
  swal({
  title: "Are you sure?",
  text: "Once deleted, you will not be able to recover this award info!",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willDelete) => {
  if (willDelete) {
    $.ajax({
            type: "post",
            url: "{{route('manage.award_delete')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal("Award deleted successfully!", {
                        icon: "success",
                        }).then(function(){
                            oTable.draw();                                               
                        });
                }
            }
                });
    
  } else {
    swal("The award is not deleted!");
  }
});
  }
	$('#event').select2({
         width: '432px' 
    });
</script>
@endsection