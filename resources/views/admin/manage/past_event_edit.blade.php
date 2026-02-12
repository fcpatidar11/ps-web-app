@extends('master')

@section('title','Event Edit')

@section('css_js_up')
<style>
 iframe {
     width:100px !important;
     height:100px !important; 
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
                    <h5 class="font-medium m-b-0">Event Edit</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Event</a>
                        <a href="#!" class="breadcrumb">Event Edit</a>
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
                                <h5 class="card-title">Event Edit Form</h5>
                                <h6 class="card-subtitle"></h6>
                                <form action="{{route('manage.past_event_edit_form_submit')}}" method="post" id="event_form" class="validation-wizard wizard-circle m-t-40" enctype="multipart/form-data">
                                 @csrf    
                                 <input type="hidden" name="event_id" value="{{$event->id}}">
                                <!-- Step 1 -->
                                    <h6>Basic Info</h6>
                                    <section>
                                        @if(Session::get('success_message'))
                                            <h4 style="color:green;">{{Session::get('success_message')}}</h4>
                                        @elseif(Session::get('error_message'))    
                                        <h4 style="color:red;">{{Session::get('error_message')}}</h4>
                                        @elseif(Session::get('header_error'))
                                         <ul>
                                         @foreach(Session::get('header_error') as $h)
                                            <li style="list-style:circle;color:red;">{{$h}}</li>
                                         @endforeach
                                         </ul>
                                        @endif
                                        <br>
                                        <div class="row">
                                            <div class="col m6">
                                                <div class="input-field col s12">
                                                    <input id="event_name" class="required" type="text" value="{{$event->event_name}}" name="event_name">
                                                    <p style="color:red;" id="event_name_error"></p>
                                                    <label for="event_name" class="">Event Name<span style="color:red;"> *</span> :</label>
                                                </div>
                                            </div>
                                            <div class="col m6">
                                                <div class="input-field col s12">
                                                <p>Event Year<span style="color:red;"> *</span> :</p>
                                                    <p>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2010" <?php if($event->event_year==2010) echo 'checked'; ?>>
                                                    <span>2010</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2011" <?php if($event->event_year==2011) echo 'checked'; ?>>
                                                    <span>2011</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2012" <?php if($event->event_year==2012) echo 'checked'; ?>>
                                                    <span>2012</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2013" <?php if($event->event_year==2013) echo 'checked'; ?>>
                                                    <span>2013</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2014" <?php if($event->event_year==2014) echo 'checked'; ?>>
                                                    <span>2014</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2015" <?php if($event->event_year==2015) echo 'checked'; ?>>
                                                    <span>2015</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2016" <?php if($event->event_year==2016) echo 'checked'; ?>>
                                                    <span>2016</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2017" <?php if($event->event_year==2017) echo 'checked'; ?>>
                                                    <span>2017</span>
                                                        </label>
                                                    </p>
                                                    <p style="color:red;" id="event_year_error"></p>
                                                </div>
                                                

                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                        <div class="col m6">
                                                <div class="input-field col s12">
                                                    <input id="event_date" type="text" value="{{$event->event_date}}" class="required validate datepicker" name="event_date">
                                                    <p style="color:red;" id="event_date_error"></p>                                                    
                                                    <label for="event_date">Event Date<span style="color:red;"> *</span> :</label>
                                                </div>
                                            </div>
                                            <div class="col m6">
                                            <div class="input-field col s12">
                                                    <input id="link" class="required" type="text" value="{{$event->link}}" name="link">
                                                    <p style="color:red;" id="link_error"></p>                                                    
                                                    <label for="link" class="">Event Link<span style="color:red;"> *</span> :</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col m6">
                                            <div class="input-field col s12">
												<p style="color:red;">If you write 0KM it will not show the 'KM'.</p>
                                                    <input id="event_distance" type="text" value="{{$event->event_distance}}" placeholder="1-.8-.6-.4-.2-.15" name="event_distance">                                                    
                                                    <label for="event_distance" class="">Event Distance :</label>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                    </section>
                                    <h6>Event Type</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6">
                                            <label>Event Type :</label>
                                            <p>
                                                <label>
                                                    <input name="event_type" value="0" onclick="blockFile($(this).val())" type="radio"  <?php if($event->type==0) echo 'checked'; ?>/>
                                                    <span>Local Event</span>
                                                </label>
                                            </p>
                                            </div>
                                            <div class="col m6">
                                                
                                            </div>
                                        </div>
                                    </section>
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
    //Basic Example
    $("#example-basic").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slideLeft",
        autoFocus: true
    });

    // Basic Example with form
    var form = $("#example-form");
    form.validate({
        errorPlacement: function errorPlacement(error, element) { element.before(error); },
        rules: {
            confirm: {
                equalTo: "#password"
            }
        }
    });
    form.children("div").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slideLeft",
        onStepChanging: function(event, currentIndex, newIndex) {
            form.validate().settings.ignore = ":disabled,:hidden";
            return form.valid();
        },
        onFinishing: function(event, currentIndex) {
            form.validate().settings.ignore = ":disabled";
            return form.valid();
        },
        onFinished: function(event, currentIndex) {
            alert("Submitted!");
        }
    });

    // Advance Example

    var form = $("#example-advanced-form").show();

    form.steps({
        headerTag: "h3",
        bodyTag: "fieldset",
        transitionEffect: "slideLeft",
        onStepChanging: function(event, currentIndex, newIndex) {
            // Allways allow previous action even if the current form is not valid!
            if (currentIndex > newIndex) {
                return true;
            }
            // Forbid next action on "Warning" step if the user is to young
            if (newIndex === 3 && Number($("#age-2").val()) < 18) {
                return false;
            }
            // Needed in some cases if the user went back (clean up)
            if (currentIndex < newIndex) {
                // To remove error styles
                form.find(".body:eq(" + newIndex + ") label.error").remove();
                form.find(".body:eq(" + newIndex + ") .error").removeClass("error");
            }
            form.validate().settings.ignore = ":disabled,:hidden";
            return form.valid();
        },
        onStepChanged: function(event, currentIndex, priorIndex) {
            // Used to skip the "Warning" step if the user is old enough.
            if (currentIndex === 2 && Number($("#age-2").val()) >= 18) {
                form.steps("next");
            }
            // Used to skip the "Warning" step if the user is old enough and wants to the previous step.
            if (currentIndex === 2 && priorIndex === 3) {
                form.steps("previous");
            }
        },
        onFinishing: function(event, currentIndex) {
            form.validate().settings.ignore = ":disabled";
            return form.valid();
        },
        onFinished: function(event, currentIndex) {
            alert("Submitted!");
        }
    }).validate({
        errorPlacement: function errorPlacement(error, element) { element.before(error); },
        rules: {
            confirm: {
                equalTo: "#password-2"
            }
        }
    });

    // Dynamic Manipulation
    $("#example-manipulation").steps({
        headerTag: "h3",
        bodyTag: "section",
        enableAllSteps: true,
        enablePagination: false
    });

    //Vertical Steps

    $("#example-vertical").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slideLeft",
        stepsOrientation: "vertical"
    });

    //Custom design form example
    $(".tab-wizard").steps({
        headerTag: "h6",
        bodyTag: "section",
        transitionEffect: "fade",
        titleTemplate: '<span class="step">#index#</span> #title#',
        labels: {
            finish: "Submit"
        },
        onFinished: function(event, currentIndex) {
            // swal("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");

        }
    });


    var form = $(".validation-wizard").show();
    $(".validation-wizard").steps({
        headerTag: "h6",
        bodyTag: "section",
        transitionEffect: "fade",
        titleTemplate: '<span class="step">#index#</span> #title#',
        labels: {
            finish: "Submit"
        },
        onStepChanging: function(event, currentIndex, newIndex) {
            if($("#event_name").val()==""){
                $("#event_name_error").text("The field is required.");
            }
            if($(".event_year:checked").val()==undefined){               
                $("#event_year_error").text("The field is required.");
                exit();
            }
            if($("#schedule_date").val()==""){
                $("#scheduledate_error").text("The field is required.");
            }
            if($("#schedule_time").val()==""){
                $("#scheduletime_error").text("The field is required.");
            }
            if($("#event_date").val()==""){
                $("#event_date_error").text("The field is required.");
            }
            if($("#link").val()==""){
                $("#link_error").text("The field is required.");
            }
			 if($("#link").val()!=""){		
						if($("#link").val().includes("http")==false){
							$("#link_error").text("Must include with http/https");
							return;
						}
				  }

					if($(".event_year:checked").val()!=undefined && $("#event_date").val()!=""){
				var d = new Date($("#event_date").val());
				if(d.getFullYear()!=$(".event_year:checked").val()){
					alert('Event year and event date are not same');
					return;
				}
			}

            return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
        },
        onFinishing: function(event, currentIndex) {
            return form.validate().settings.ignore = ":disabled", form.valid()
        },
        onFinished: function(event, currentIndex) {
            $("#event_form").submit();
            // swal("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
        }
    }), $(".validation-wizard").validate({
        ignore: "input[type=hidden]",
        errorClass: "text-danger",
        successClass: "text-success",
        highlight: function(element, errorClass) {
            $(element).removeClass(errorClass)
        },
        unhighlight: function(element, errorClass) {
            $(element).removeClass(errorClass)
        },
        errorPlacement: function(error, element) {
            
            // error.insertAfter(element)
        },
        rules: {
            email: {
                email: !0
            }
        }
    })
    $("#event_name").keyup(function(){
        $("#event_name_error").text("");
    });
    $("#event_date").change(function(){
        $("#event_date_error").text("");
    });
    $("#schedule_date").change(function(){
        $("#scheduledate_error").text("");
    });
    $("#schedule_time").change(function(){
        $("#scheduletime_error").text("");
    });
    $("#event_year").click(function(){
        $("#event_year_error").text("");
    });
     $("#link").keyup(function(){
		if($("#link").val().includes("http")==false){
			$("#link_error").text("Must include with http/https");
		}
		else{
        	$("#link_error").text("");
		}
    });
	$("#registration_link").keyup(function(){
		if($("#registration_link").val().includes("http")==false){
			$("#registration_link_error").text("Must include with http/https");
		}
		else{
        	$("#registration_link_error").text("");
		}
    });
    $("#banner_image").change(function(){
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1280 && imgwidth!= 344){
                $("#banner_image_error").text("Image must be 1280X344 dimension");
                $("#banner_image").val('');
                $("#b_image").val('');
            }
            else{
                $("#banner_image_error").text("");

            }
        }
    });
    $("#event_winners").change(function(){
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1366 && imgwidth!= 430 || imgwidth!=1366 && imgwidth!= 570 || imgwidth!=1366 && imgwidth!= 800 || imgwidth!=1366 && imgwidth!= 1600){
                $("#event_winners_error").text("Image must be 1366X430 or 1366X570 or 1366X800 or 1366X1600 dimension");
                $("#event_winners").val('');
                $("#ew_image").val('');
            }
            else{
                $("#event_winners_error").text("");

            }
        }
    });
    $("#coursemap_image").change(function(){
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1366 && imgwidth!= 430){
                $("#coursemap_image_error").text("Image must be 1366X430 dimension");
                $("#coursemap_image").val('');
                $("#c_image").val('');
            }
            else{
                $("#coursemap_image_error").text("");

            }
        }
    });
    $("#racerecords_image").change(function(){
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1366 && imgwidth!= 430){
                $("#racerecords_image_error").text("Image must be 1366X430 dimension");
                $("#racerecords_image").val('');
                $("#r_image").val('');
            }
            else{
                $("#racerecords_image_error").text("");

            }
        }

    });

    $("#event_logo").change(function(){
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=342 && imgwidth!= 188){
                $("#event_logo_error").text("Image must be 342X188 dimension");
                $("#event_logo").val('');
                $("#e_image").val('');
            }
            else{
                $("#event_logo_error").text("");
            }
        }

    });

    // $( "body" ).delegate( ".gallery_image", "change", function() {
    //     var _URL = window.URL || window.webkitURL;
    //     var file = $(this)[0].files[0];
    //     img = new Image();
    //     img.src = _URL.createObjectURL(file);
    //     img.onload = function() {
    //         imgwidth = this.width;
    //         imgheight = this.height;
    //         if(imgwidth!=1360 && imgwidth!= 620){
    //             alert('Image must be 1360X620 dimension');
    //             $('.gallery_image').val('');
    //             $('.gallery_text').val('');
    //         }
    //
    //     }
    // });
    // $(".gallery_image").change(function(){
        
    // });
    // $( "body" ).delegate( ".past_result_bg_image", "change", function() {
    //     console.log('past_result_bg_image_text');
    //     var _URL = window.URL || window.webkitURL;
    //     var file = $(this)[0].files[0];
    //     img = new Image();
    //     img.src = _URL.createObjectURL(file);
    //     img.onload = function() {
    //         imgwidth = this.width;
    //         imgheight = this.height;
    //         if(imgwidth!=1350 && imgwidth!= 497){
    //             alert('Image must be 1350X497 dimension');
    //             $('.past_result_bg_image').val('');
    //             $('.past_result_bg_image_text').val('');
    //         }
    //
    //     }
    // });
    </script>

    <script>
        function blockFile(type){
            if(type==2){
                $("#event_csv").attr('disabled',true);
            }
            else{
                $("#event_csv").attr('disabled',false);
            }
        }


        function deletePastResult(id){
            var cn = confirm('Are you sure to remove the image?');
            if(cn){
                $.ajax({
                    type: "POST",
                    url: "{{route('manage.delete_past_result')}}",
                    data: {id:id,"_token":"{{csrf_token()}}"},
                    dataType: "json",
                    cache: false,
                    success:
                        function (data) {
                            if(data==1){
                                $('#past_result_'+id).remove();
                                alert('Past Result removed successfully!');
                            }
                        }
                });
            }
        }
        function deleteGallery(id){
            var cn = confirm('Are you sure to remove the image?');
            if(cn){
                $.ajax({
                    type: "POST",
                    url: "{{route('manage.gallery_delete')}}",
                    data: {id:id,"_token":"{{csrf_token()}}"},
                    dataType: "json",
                    cache: false,
                    success:
                        function (data) {
                            if(data==1){
                                $('#image'+id).remove();
                                alert('Image removed successfully!');
                            }
                        }
                });
            }
        }

        function deleteMovie(id){
            var cn = confirm('Are you sure to remove the movie?');
            if(cn){
                $.ajax({
                    type: "POST",
                    url: "{{route('manage.movie_delete')}}",
                    data: {id:id,"_token":"{{csrf_token()}}"},
                    dataType: "json",
                    cache: false,
                    success:
                        function (data) {
                            if(data==1){
                                $('#mov'+id).remove();
                                alert('Movie removed successfully!');
                            }
                        }
                });
            }
        }

        function deleteYoutube(id){
            var cn = confirm('Are you sure to remove the youtube video?');
            if(cn){
                $.ajax({
                    type: "POST",
                    url: "{{route('manage.movie_delete')}}",
                    data: {id:id,"_token":"{{csrf_token()}}",youtube:'youtube'},
                    dataType: "json",
                    cache: false,
                    success:
                        function (data) {
                            if(data==1){
                                $('#tube'+id).remove();
                                alert('Youtube video removed successfully!');
                            }
                        }
                });
            }
        }
    </script>
@endsection