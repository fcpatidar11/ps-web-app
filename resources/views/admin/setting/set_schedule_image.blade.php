@extends('master')

@section('title','Set Schedule Image')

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
                    <h5 class="font-medium m-b-0">Set Schedule Image</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Settings</a>
                        <a href="#!" class="breadcrumb">Set Schedule Bg Image</a>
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
                                <form class="h-form" action="{{route('setting.set_schedule_image_form_submit')}}" method="post" enctype="multipart/form-data">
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
                                            <select name="event" id="event" onchange="setImage($(this).val())">
                                                <option value="">Choose Event</option>
                                               @foreach($events as $e)
                                                 <option value="{{$e->id}}">{{$e->event_name}}</option>
                                               @endforeach
                                            </select>
                                        </div>
                                        </div>
                                            <div class="input-field col s9">
                                            <div id="image_area">
                                            </div>
                                                <div class="file-field input-field">
                                                        <div class="btn blue darken-1">
                                                            <span>File</span>
                                                            <input type="file" id="schedule_image" name="schedule_image" accept="image/*">
                                                        </div>
                                                        <div class="file-path-wrapper">
                                                            <input class="file-path validate" type="text" placeholder="Schedule Image*">
                                                        </div>
                                                </div>
                                                <p style="font-style:italic;color:red;">Image dimenssion 1350X497</p>
                                        </div>
											     <div class="input-field col s9">
													 <p>Heading Color</p>
														<div id="color_area">
													 	</div>
													 <br>
                                            		<input type="color" id="header_color" name="heading_color">
                                        		</div>
											<div class="input-field col s9">
													 <p>Table Header Background Color</p>
														<div id="header_color_area">
													 	</div>
													 <br>
                                            		<input type="color" id="table_header_bg_color" name="table_header_bg_color">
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
 function setImage(id){
    $.ajax({
            type: "post",
            url: "{{route('manage.set_image')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
            cache: false,
            success:
            function (data) {
                if(data.image==null){
                    $("#image_area").text("No image set yet");
                }
				else{
					
                    var html = '';
                    html += '<img src="{{url('/')}}'+'/'+data.image+'" style="height:100px;width:100px;" />';
                    html +='<input type="hidden" value="1" name="has_image">';
                    $("#image_area").html(html);
					
                }
				if(data.color==null){
					$("#color_area").text("No color set yet");
					$("#color_area").css({"background-color":"","width":"","height":""});
                }
				else{
					$("#color_area").css({"background-color":data.color,"width":"50px","height":"50px"});
					$("#header_color").val(data.color);
					$("#color_area").text("");
				}
				if(data.header_bg_color==null){
					$("#header_color_area").text("No color set yet");
					$("#header_color_area").css({"background-color":"","width":"","height":""});
                }
				else{
					$("#header_color_area").css({"background-color":data.header_bg_color,"width":"50px","height":"50px"});
					$("#table_header_bg_color").val(data.header_bg_color);
					$("#header_color_area").text("");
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