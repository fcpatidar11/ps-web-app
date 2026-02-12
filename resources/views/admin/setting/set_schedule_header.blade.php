@extends('master')

@section('title','Set Schedule Headers')

@section('css_js_up')
<style>
.select-wrapper input.select-dropdown{
	display: none !important;
}
#event{
	display:block;
}	
.caret{
	display: none;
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
                    <h5 class="font-medium m-b-0">Set Schedule Headers</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Settings</a>
                        <a href="#!" class="breadcrumb">Set Schedule Headers</a>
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
                        <div class="card">
                            <div class="card-content wizard-content">
                                <form class="h-form" action="{{route('manage.set_schedule_headers_submit')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="card-content">
                                    @if(Session::get('header_error'))
                                         <ul>
                                         @foreach(Session::get('header_error') as $h)
                                            <li style="list-style:circle;color:red;">{{$h}}</li>
                                         @endforeach
                                         </ul>
                                    @endif
                                    @if($errors->any())
                                    <ul>
                                            @foreach ($errors->all() as $error)
                                            <li style="color:red;list-style-type: circle;">{{$error}}</li>
                                            @endforeach
                                    </ul>       
                                    @endif
                                    @if(Session::get('success_message'))
                                            <h4 style="color:green;">{{Session::get('success_message')}}</h4>
                                        @elseif(Session::get('error_message'))    
                                        <h4 style="color:red;">{{Session::get('error_message')}}</h4>
                                        @endif
                                        <!-- <h6 class="font-medium">Personal Info</h6> -->
                                        <div class="row">
                                        <div class="input-field col s9">
                                        <div class="file-field input-field">
                                            <select name="event" id="event" onchange="setData($(this).val())">
                                                <option value="">Choose Event</option>
                                               @foreach($events as $e)
                                                 <option value="{{$e->id}}">{{$e->event_name}}</option>
                                               @endforeach
                                            </select>
                                        </div>
                                        </div>
                                            <div class="input-field col s12">
                                                <div class="file-field input-field">
													<div class="schedule_table">
														<div id="header_alert" style="color:red;font-size:20px;"></div>
														<br>
													<table class="table">
      <thead>

        <tr>
          <th class="reg" style="background-color:#6495ED;color:white;">Event Schedule</th>
          <th class="reg" style="background-color:#6495ED;color:white;">Online Registration</th>
          <th class="sta-km" style="background-color:#6495ED;color:white;">Cash Payments</th>
          <th class="sta-km" style="background-color:#6495ED;color:white;">BIB-Pick Up</th>
          <th class="sta-kmrun" style="background-color:#6495ED;color:white;">Start of the Event</th>
          <th class="awd-cer" style="background-color:#6495ED;color:white;">Awards Ceremony</th>
        </tr>
		  <tr>
			  <td><input type="text" name="event_schedule" id="event_schedule"></td>
			  <td><input type="text" name="online_registration" id="online_registration"></td>
			  <td><input type="text" name="cash_payment" id="cash_payment"></td>
			  <td><input type="text" name="bib" id="bib"></td>
			  <td><input type="text" name="start_event" id="start_event"></td>
			  <td><input type="text" name="award_ceremony" id="award_ceremony"></td>
		  </tr>

      </thead>
      <tbody>
        <tr>
          <td class="lg-cl">Date</td>
          <td class="lg-cl"><input type="text" name="date" id="date"></td>
          <td class="lg-cl"></td>
		  <td class="lg-cl"></td>
          <td class="lg-cl"></td>
          <td class="lg-cl"></td>
        </tr>
        <tr>
          <td class="ev-sch">Week Days</td>
          <td class="ev-sch"><input type="text" name="week" id="week"></td>
          <td class="ev-sch"></td>
			<td class="lg-cl"></td>
          <td class="ev-sch"></td>
          <td class="ev-sch"></td>
        </tr>
        <tr>
          <td class="ev-sch">Time</td>
          <td class="ev-sch"><input type="text" name="time" id="time"></td>
          <td class="ev-sch"></td>
			<td class="lg-cl"></td>
          <td class="ev-sch"></td>
          <td class="ev-sch"></td>
        </tr>
        <tr>
          <td class="ev-sch">Location</td>
          <td class="ev-sch"><input type="text" name="location" id="location"></td>
          <td class="ev-sch"></td>
			<td class="lg-cl"></td>
          <td class="ev-sch"></td>
          <td class="ev-sch"></td>
        </tr>
      </tbody>
    </table>
													</div>
                                                </div>
                                       		 </div>
                                        <div class="row">
                                            <div class="col s9">
                                            <button class="btn cyan waves-effect waves-light" style="float:right" type="submit" name="action">Save
                                            </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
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
<script>
 function setData(id){
    $.ajax({
            type: "post",
            url: "{{route('manage.set_schedule_headers')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
		    dataType: "json",
            cache: false,
            success:
            function (data) {
				console.log(data.event_schedule);
                if(data==1){
					$('#header_alert').text("No header set yet !");
				}
				else{
					$('#event_schedule').val(data.event_schedule);
					$('#online_registration').val(data.online_registration);
					$('#cash_payment').val(data.cash_payment);
					$('#bib').val(data.bib);
					$('#start_event').val(data.start_event);
					$('#award_ceremony').val(data.award_ceremony);
					$('#date').val(data.date);
					$('#week').val(data.week);
					$('#time').val(data.time);
					$('#location').val(data.location);
					$('#header_alert').text("");
				}
                
            }
                });
 }
	
	//select 2
	
	$('#event').select2({
         width: '432px' 
    });
</script>
@endsection