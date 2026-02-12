@extends('master')

@section('title','Event Schedule Edit')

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
                    <h5 class="font-medium m-b-0">Event Schedule Edit</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Manage</a>
                        <a href="#!" class="breadcrumb">Event Schedule Edit</a>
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
                                <h5 class="card-title">Event Schedule Edit Form</h5>
                                <h6 class="card-subtitle"></h6>
                                <form action="{{route('manage.event_schedule_edit_form_submit')}}" method="post" id="event_form" class="validation-wizard wizard-circle m-t-40" enctype="multipart/form-data">
                                 @csrf  
                                 <input type="hidden" value="{{$event_date->event_id}}" name="event_id">  
                                <!-- Step 1 -->
                                    <h6>Date</h6>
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
                                                    <label for="event">Event<span style="color:red;"> *</span> :</label>
												
                                            <div class="input-field col s12">
                                                    <select id="event" class="required" name="event">
                                                        <option value="" disabled selected>Choose Event</option>
                                                        @foreach($events as $e)
                                                         @if($event_date->event_id==$e->id)
                                                         <option value="{{$e->id}}" selected>{{$e->event_name}}</option>
                                                         @else
                                                         <option value="{{$e->id}}">{{$e->event_name}}</option>
                                                         @endif
                                                        @endforeach
                                                    </select>
                                                  
                                                    <p style="color:red;" id="event_error"></p>
                                                </div>
                                            </div>
                                            <div class="col m6">
                                                <div class="input-field col s12">
                                                    <input id="date_online_registration" class="required" type="text" value="{{$event_date->online_registration}}" name="date_online_registration">
                                                    <p style="color:red;" id="date_online_registration_error"></p>                                                    
                                                    <label for="date_online_registration" class="">Online Registration<span style="color:red;"> *</span> :</label>
                                                </div>
                                                

                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                        <div class="col m6">
                                                <div class="input-field col s12">
                                                    <input id="date_cash_payments" class="required" type="text" value="{{$event_date->cash_payment_bib}}" name="date_cash_payments">
                                                    <p style="color:red;" id="date_cash_payments_error"></p>                                                   
                                                    <label for="date_cash_payments" class="">Cash Payments<span style="color:red;"> *</span> :</label>
                                                </div>
                                        </div>
                                            <div class="col m6">
												<div class="input-field col s12">
												<input id="date_start_event" class="required" type="text" 																		value="{{$event_date->start_of_event}}" name="date_start_event">
                                                    <p style="color:red;" id="date_start_event_error"></p>                                                   
                                                    <label for="date_start_event" class="">Start of the Event<span style="color:red;"> *</span> :</label>
												</div>
                                            </div>
                                        </div>
                                        <div class="row">
											<div class="col m6">
												<div class="input-field col s12">
												<input id="date_bib" class="required" type="text" value="{{$event_date->bib}}" 																		name="date_bib">
                                                    <p style="color:red;" id="date_bib_error"></p>                                                   
                                                    <label for="date_bib" class="">BIB-Pick Up<span style="color:red;"> *</span> :</label>
												</div>
												
											</div>
                                            <div class="col m6">
												<div class="input-field col s12">
												<input id="date_award_ceremony" class="required" type="text" 																		value="{{$event_date->award_ceremony}}" name="date_award_ceremony">
                                                    <p style="color:red;" id="date_award_ceremony_error"></p>                                                   
                                                    <label for="date_award_ceremony" class="">Award Ceremony<span style="color:red;"> *</span> :</label>
												</div>
                                            </div>
                                            
                                        </div>
                                    </section>
                                    <!-- Step 2 -->
                                    <h6>Week Days</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6">
                                            <div class="input-field col s12">
                                            <input id="week_online_registration" class="required" type="text" value="{{$event_week_day->online_registration}}" name="week_online_registration">
                                                    <p style="color:red;" id="week_online_registration_error"></p>                                                    
                                                    <label for="week_online_registration" class="">Online Registration<span style="color:red;"> *</span> :</label>                                                   
                                                </div>
                                            </div>
                                            <div class="col m6">
                                                <div class="input-field col s12">
                                                <input id="week_cash_payments" class="required" type="text" value="{{$event_week_day->cash_payment_bib}}" name="week_cash_payments">
                                                    <p style="color:red;" id="week_cash_payments_error"></p>                                                   
                                                    <label for="week_cash_payments" class="">Cash Payments<span style="color:red;"> *</span> :</label>
                                                </div>
                                                

                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                        <div class="col m6">
                                                <div class="input-field col s12">
                                                <input id="week_start_event" class="required" type="text" value="{{$event_week_day->start_of_event}}" name="week_start_event">
                                                    <p style="color:red;" id="week_start_event_error"></p>                                                   
                                                    <label for="week_start_event" class="">Start of the Event<span style="color:red;"> *</span> :</label>
                                                </div>
                                        </div>
                                            <div class="col m6">
												<div class="input-field col s12">
												<input id="week_award_ceremony" class="required" type="text" 																		value="{{$event_week_day->start_of_event}}" name="week_award_ceremony">
                                                    <p style="color:red;" id="week_award_ceremony_error"></p>                                                   
                                                    <label for="week_award_ceremony" class="">Award Ceremony<span style="color:red;"> *</span> :</label>
												</div>
                                            </div>
                                        </div>
										<div class="row">
											<div class="col m6">
											
												<div class="input-field col s12">
												<input id="week_bib" class="required" type="text" 																		name="week_bib" value="{{$event_week_day->bib}}">
                                                    <p style="color:red;" id="week_bib_error"></p>                                                   
                                                    <label for="week_bib" class="">BIB-Pick Up<span style="color:red;"> *</span> :</label>
												</div>
												
										
											</div>
										</div>
                                    </section>
                                    <!-- Step 3 -->
                                    <h6>Time</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6">
                                            <div class="input-field col s12">
                                            <input id="time_online_registration" class="required" type="text" value="{{$event_time->online_registration}}" name="time_online_registration">
                                                    <p style="color:red;" id="time_online_registration_error"></p>                                                    
                                                    <label for="time_online_registration" class="">Online Registration<span style="color:red;"> *</span> :</label>                                                   
                                                </div>
                                            </div>
                                            <div class="col m6">
                                                <div class="input-field col s12">
                                                <input id="time_cash_payments" class="required" type="text" value="{{$event_time->cash_payment_bib}}" name="time_cash_payments">
                                                    <p style="color:red;" id="time_cash_payments_error"></p>                                                   
                                                    <label for="time_cash_payments" class="">Cash Payments<span style="color:red;"> *</span> :</label>
                                                </div>
                                                

                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                        <div class="col m6">
                                            <div class="input-field col s12">
                                            <input id="time_start_event" class="required" type="text" value="{{$event_time->start_of_event}}" name="time_start_event">
                                                    <p style="color:red;" id="time_start_event_error"></p>                                                   
                                                    <label for="week_start_event" class="">Start of the Event<span style="color:red;"> *</span> :</label>
                                            </div>
                                        </div>
											 <div class="col m6">
												 <div class="input-field col s12">
												<input id="time_award_ceremony" class="required" type="text" 																		value="{{$event_time->award_ceremony}}" name="time_award_ceremony">
                                                    <p style="color:red;" id="time_award_ceremony_error"></p>                                                   
                                                    <label for="time_award_ceremony" class="">Award Ceremony<span style="color:red;"> *</span> :</label>
												</div>
                                            </div>
                                        </div>
										<div class="row">
											<div class="col m6">
											
												<div class="input-field col s12">
												<input id="time_bib" class="required" type="text" 																		name="time_bib" value="{{$event_time->bib}}">
                                                    <p style="color:red;" id="time_bib_error"></p>                                                   
                                                    <label for="time_bib" class="">BIB-Pick Up<span style="color:red;"> *</span> :</label>
												</div>
												
										
											</div>
										</div>
                                    </section>
                                    <!-- Step 4 -->
                                    <h6>Location</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6">
                                            <div class="input-field col s12">
                                                    <input id="location_online_registration" class="required" type="text" value="{{$event_location->online_registration}}" name="location_online_registration">
                                                    <p style="color:red;" id="location_online_registration_error"></p>                                                    
                                                    <label for="location_online_registration" class="">Online Registration<span style="color:red;"> *</span> :</label>                                                   
                                                </div>
                                            </div>
                                            <div class="col m6">
                                                <div class="input-field col s12">
                                                <input id="location_cash_payments" class="required" type="text" value="{{$event_location->cash_payment_bib}}" name="location_cash_payments">
                                                    <p style="color:red;" id="location_cash_payments_error"></p>                                                   
                                                    <label for="location_cash_payments" class="">Cash Payments<span style="color:red;"> *</span> :</label>
                                                </div>
                                                

                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                        <div class="col m6">
                                            <div class="input-field col s12">
                                                    <input id="location_start_event" class="required" type="text" value="{{$event_location->start_of_event}}" name="location_start_event">
                                                    <p style="color:red;" id="location_start_event_error"></p>                                                    
                                                    <label for="location_start_event" class="">Start of the Event<span style="color:red;"> *</span> :</label>                                                   
                                            </div>
                                        </div>
                                            <div class="col m6">
                                                <div class="input-field col s12">
                                                    <input id="location_award_ceremony" class="required" type="text" value="{{$event_location->award_ceremony}}" name="location_award_ceremony">
                                                    <p style="color:red;" id="location_award_ceremony_error"></p>                                                    
                                                    <label for="location_award_ceremony" class="">Award Ceremony<span style="color:red;"> *</span> :</label>                                                   
                                            </div>
                                            </div>
                                        </div>
										<div class="row">
											<div class="col m6">
											
												<div class="input-field col s12">
												<input id="location_bib" class="required" type="text" 																		name="location_bib" value="{{$event_location->bib}}">
                                                    <p style="color:red;" id="location_bib_error"></p>                                                   
                                                    <label for="location_bib" class="">BIB-Pick Up<span style="color:red;"> *</span> :</label>
												</div>
												
										
											</div>
										</div>
                                    </section>
                                     <!-- Step 5 -->
                                     <h6>Additional Info</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m12">
                                            <div class="input-field col s12">
                                                    <textarea id="registration_payment" class="required materialize-textarea" name="registration_payment">{{$event_location->registration_payment}}</textarea>
                                                    <p style="color:red;" id="registration_payment_error"></p>                                                    
                                                    <label for="registration_payment" class="">Online Registration and Store Payment<span style="color:red;"> *</span> :</label>                                                   
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                        <div class="col m12">
                                            <div class="input-field col s12">
                                                    <textarea id="bib_no_confirmation" class="required materialize-textarea" type="text" name="bib_no_confirmation">{{$event_location->bib_no_confirmation}}</textarea>
                                                    <p style="color:red;" id="bib_no_confirmation_error"></p>                                                    
                                                    <label for="bib_no_confirmation" class="">Bib-Number Confirmation<span style="color:red;"> *</span> :</label>                                                   
                                            </div>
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
    var i = 0;
    $(".validation-wizard").steps({
        headerTag: "h6",
        bodyTag: "section",
        transitionEffect: "fade",
        titleTemplate: '<span class="step">#index#</span> #title#',
        labels: {
            finish: "Submit"
        },
        onStepChanging: function(event, currentIndex, newIndex) {
            if($("#event").val()==null){               
                $("#event_error").text("The field is required.");
            }
            if($("#date_award_ceremony").val()==""){
                $("#date_award_ceremony_error").text("The field is required.");
            }
            if($("#date_cash_payments").val()==""){
                $("#date_cash_payments_error").text("The field is required.");
            }
            if($("#date_start_event").val()==""){
                $("#date_start_event_error").text("The field is required.");
            }
            if($("#date_online_registration").val()==""){
                $("#date_online_registration_error").text("The field is required.");
            }
            if(currentIndex==1){
                if($("#week_online_registration").val()==""){

                    $("#week_online_registration_error").text("The field is required.");

                }
                if($("#week_cash_payments").val()==""){
                    $("#week_cash_payments_error").text("The field is required.");
                    
                }
                if($("#week_start_event").val()==""){
                        $("#week_start_event_error").text("The field is required.");
                        
                }
                if($("#week_award_ceremony").val()==""){
                        $("#week_award_ceremony_error").text("The field is required.");
                        
                }
            }
            if(currentIndex==2){
                if($("#time_online_registration").val()==""){

                    $("#time_online_registration_error").text("The field is required.");

                }
                if($("#time_cash_payments").val()==""){
                    $("#time_cash_payments_error").text("The field is required.");

                }
                if($("#time_start_event").val()==""){
                    $("#time_start_event_error").text("The field is required.");

                }
                if($("#time_award_ceremony").val()==""){
                    $("#time_award_ceremony_error").text("The field is required.");

                }
            }
            if(currentIndex==3){
                if($("#location_online_registration").val()==""){  
                    $("#location_online_registration_error").text("The field is required.");

                }
                if($("#location_cash_payments").val()==""){
                    $("#location_cash_payments_error").text("The field is required.");

                }
                if($("#location_start_event").val()==""){
                    $("#location_start_event_error").text("The field is required.");

                }
                if($("#location_award_ceremony").val()==""){
                    $("#location_award_ceremony_error").text("The field is required.");

                }
            }
              
            
            return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
        },
        onFinishing: function(event, currentIndex) {
            if($("#registration_payment").val()==""){
                    $("#registration_payment_error").text("The field is required.");

                }
                if($("#bib_no_confirmation").val()==""){
                    $("#bib_no_confirmation_error").text("The field is required.");

                }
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

    //date
    $("#event_date").change(function(){
        $("#event_date_error").text("");
    });
    $("#date_award_ceremony").keyup(function(){
        $("#date_award_ceremony_error").text("");
    });
    $("#date_start_event").change(function(){
        $("#date_start_event_error").text("");
    });
    $("#event").change(function(){
        $("#event_error").text("");
    });
    $("#date_cash_payments").keyup(function(){
        $("#date_cash_payments_error").text("");
    });
    $("#date_online_registration").keyup(function(){
        $("#date_online_registration_error").text("");
    });

    //week
    $("#week_online_registration").keyup(function(){
        $("#week_online_registration_error").text("");
    });
    $("#week_cash_payments").keyup(function(){
        $("#week_cash_payments_error").text("");
    });
    $("#week_start_event").keyup(function(){
        $("#week_start_event_error").text("");
    });
    $("#week_award_ceremony").keyup(function(){
        $("#week_award_ceremony_error").text("");
    });

    //time
    $("#time_online_registration").keyup(function(){
        $("#time_online_registration_error").text("");
    });
    $("#time_cash_payments").keyup(function(){
        $("#time_cash_payments_error").text("");
    });
    $("#time_start_event").change(function(){
        $("#time_start_event_error").text("");
    });
    $("#time_award_ceremony").keyup(function(){
        $("#time_award_ceremony_error").text("");
    });

    //location
    $("#location_online_registration").keyup(function(){
        $("#location_online_registration_error").text("");
    });
    $("#location_cash_payments").keyup(function(){
        $("#location_cash_payments_error").text("");
    });
    $("#location_start_event").keyup(function(){
        $("#location_start_event_error").text("");
    });
    $("#location_award_ceremony").keyup(function(){
        $("#location_award_ceremony_error").text("");
    });
    $("#registration_payment").keyup(function(){
        $("#registration_payment_error").text("");
    });
    $("#bib_no_confirmation").keyup(function(){
        $("#bib_no_confirmation_error").text("");
    });
	
	//select 2
	
	$('#event').select2({
         width: '432px' 
    });

    </script>
@endsection