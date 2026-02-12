@extends('master')

@section('title','Event List')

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
                    <h5 class="font-medium m-b-0">Event List</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Manage</a>
                        <a href="#!" class="breadcrumb">Event List</a>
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
$("#table_content").html('<table class="responsive-table display" id="zero_config" style="width:100%"><thead><tr><th>Event Name</th><th>Event Year</th><th >Event Date</th><th>Type</th><th>Action</th></tr></thead></table>');

    $(document).ready( function () {	
        oTable = $('#zero_config').DataTable({
            "responsive": true,
            "processing": true,
            "serverSide": true,
            "pageLength": 100,
            "ajax": {    
              "url": "{{ route('manage.event_list') }}",
            },
            "columns": [
                {data: 'event_name',  name: 'event_name'},
                {data: 'event_year',  name: 'event_year'},
                {data: 'event_date',  name: 'event_date'},
                {data: 'type',  name: 'type'},
                {data: 'action',  name: 'action'},
            ],


        });  
} );

//filter
function filter(event){
 $("#table_content").html("");
	$("#table_content").html('<table class="responsive-table display" id="zero_config" style="width:100%"><thead><tr><th>Event Name</th><th>Event Year</th><th >Event Date</th><th>Type</th><th>Action</th></tr></thead></table>');
  oTable = $('#zero_config').DataTable({
            "responsive": true,
            "processing": true,
            "serverSide": true,
            "pageLength": 100,
            "ajax": {    
              "url": "{{ route('manage.event_list') }}",
			  "data": {event:event,"_token":"{{csrf_token()}}"}	
            },
            "columns": [
                {data: 'event_name',  name: 'event_name'},
                {data: 'event_year',  name: 'event_year'},
                {data: 'event_date',  name: 'event_date'},
                {data: 'type',  name: 'type'},
                {data: 'action',  name: 'action'},
            ],


        });	
}	

//delete event
function deleteEvent(id){
  swal({
  title: "Are you sure?",
  text: "Once deleted, you will not be able to recover this event info!",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willDelete) => {
  if (willDelete) {
    $.ajax({
            type: "post",
            url: "{{route('manage.event_delete')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal("Event deleted successfully!", {
                        icon: "success",
                        }).then(function(){
                            oTable.draw();                                               
                        });
                }
            }
                });
    
  } else {
    swal("The event is not deleted!");
  }
});
  }
	
//delete csv
function deleteCsv(id){
  swal({
  title: "Are you sure?",
  text: "Once deleted, you will not be able to recover this event csv!",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willDelete) => {
  if (willDelete) {
    $.ajax({
            type: "post",
            url: "{{route('manage.csv_delete')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal("CSV deleted successfully!", {
                        icon: "success",
                        }).then(function(){
                            oTable.draw();                                               
                        });
                }
            }
                });
    
  } else {
    swal("The csv is not deleted!");
  }
});
  }	
	
	//copy event
function copyEvent(id){
  swal({
  title: "Are you sure?",
  text: "Are you sure to copy the event?",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willCopy) => {
  if (willCopy) {
    $.ajax({
            type: "post",
            url: "{{route('manage.event_copy')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal("Event copied successfully!", {
                        icon: "success",
                        }).then(function(){
                            oTable.draw();                                               
                        });
                }
            }
                });
    
  } else {
    swal("The event is not copied!");
  }
});
  }
//visible event
function visibleEvent(id){
  swal({
  title: "Are you sure?",
  icon: "warning",
  buttons: true,
  dangerMode: true,
})
.then((willCopy) => {
  if (willCopy) {
    $.ajax({
            type: "post",
            url: "{{route('manage.visible_event')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
            dataType: "json",
            cache: false,
            success:
            function (data) {
                if(data==1){
                    swal("Operation performed successfully!", {
                        icon: "success",
                        }).then(function(){
                            oTable.draw();                                               
                        });
                }
            }
                });
    
  } else {
    swal("The operation is canceled");
  }
});
  }
	
  $('#event').select2({
         width: '432px' 
    });		
</script>
@endsection