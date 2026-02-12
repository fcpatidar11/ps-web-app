@extends('master')

@section('title','Event Edit')

@section('css_js_up')
<style>
 iframe {
     width:100px !important;
     height:100px !important; 
 }
 #geomap {
    width: 100%;
    height: 400px;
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
                                <form action="{{route('manage.event_edit_form_submit')}}" method="post" id="event_form" class="validation-wizard wizard-circle m-t-40" enctype="multipart/form-data">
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
                                                    <input type="radio" class="event_year" name="event_year" value="2018" <?php if($event->event_year==2018) echo 'checked'; ?>>
                                                    <span>2018</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2019" <?php if($event->event_year==2019) echo 'checked'; ?>>
                                                    <span>2019</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2020" <?php if($event->event_year==2020) echo 'checked'; ?>>
                                                    <span>2020</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2021" <?php if($event->event_year==2021) echo 'checked'; ?>>
                                                    <span>2021</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2022" <?php if($event->event_year==2022) echo 'checked'; ?>>
                                                    <span>2022</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2023" <?php if($event->event_year==2023) echo 'checked'; ?>>
                                                    <span>2023</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2024" <?php if($event->event_year==2024) echo 'checked'; ?>>
                                                    <span>2024</span>
                                                    </label>
                                                    <label>
                                                    <input type="radio" class="event_year" name="event_year" value="2025" <?php if($event->event_year==2025) echo 'checked'; ?>>
                                                    <span>2025</span>
                                                    </label>
                                                    
                                                    <label>
                                                        <input type="radio" class="event_year" name="event_year" value="2026" <?php if($event->event_year == 2026) echo 'checked'; ?>>
                                                        <span>2026</span>
                                                    </label>
                                                    
                                                    <label>
                                                        <input type="radio" class="event_year" name="event_year" value="2027" <?php if($event->event_year == 2027) echo 'checked'; ?>>
                                                        <span>2027</span>
                                                    </label>
                                                    
                                                    <label>
                                                        <input type="radio" class="event_year" name="event_year" value="2028" <?php if($event->event_year == 2028) echo 'checked'; ?>>
                                                        <span>2028</span>
                                                    </label>
                                                    
                                                    <label>
                                                        <input type="radio" class="event_year" name="event_year" value="2029" <?php if($event->event_year == 2029) echo 'checked'; ?>>
                                                        <span>2029</span>
                                                    </label>
                                                    
                                                    <label>
                                                        <input type="radio" class="event_year" name="event_year" value="2030" <?php if($event->event_year == 2030) echo 'checked'; ?>>
                                                        <span>2030</span>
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
                                                    <input id="registration_link" type="text" value="{{$event->registration_link}}" name="registration_link"> 
                                                <p style="color:red;" id="registration_link_error"></p>
                                                    <label for="registration_link" class="">Registration Link :</label>
                                                
                                                </div>
                                                
                                            </div>
                                            <div class="col m6">
                                            <div class="input-field col s12">
                                                <p style="color:red;">If you write 0KM it will not show the 'KM'.</p>
                                                    <input id="event_distance" type="text" value="{{$event->event_distance}}" placeholder="1-.8-.6-.4-.2-.15" name="event_distance">                                                    
                                                    <label for="event_distance" class="">Event Distance :</label>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                                          <div class="row">
                                            <div class="col m6">
                                            <div class="input-field col s12">
                                                    <input id="registration_button_text" type="text" value="{{$event->registration_button_text}}" name="registration_button_text">                                                    
                                                    <label for="registration_button_text" class="">Registration Button Text :</label>
                                            </div>
                                                
                                            </div>
                                            <div class="col m6">
                                            <div class="input-field col s12">
                                                    <input id="result_button_text" type="text" value="{{$event->result_button_text}}" name="result_button_text">                                                    
                                                    <label for="result_button_text" class="">Result Button Text :</label>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                                  <div class="row">
                                            <div class="col m6">
                                                    <label for="button_text_color" class="">Button Text Color :</label>
                                                
                                            <div class="input-field col s12">
                                                    <input id="button_text_color" type="color" value="{{$event->button_text_color}}" name="button_text_color">                                                    
                                            </div>
                                                
                                            </div>
                                            
                                        </div>
                                    </section>
                                    {{-- step 2 --}}
                                    <h6>Location</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6" style="padding-bottom: 30px;">
                
                                              <div class="row">
                                                  <div class="input-field col s12">
                                                      <input id="search_location" name="address_first" value="@if($event_location !=null){{ $event_location->address_first }}@endif" type="text" class="validate">
                                                        <div id="geomap"></div>    
                                                  </div>
                                                      <div class="input-field col s6">
                                                      <input id="number_one" name="contract_three" value="@if($event_location !=null){{ $event_location->contract_three }}@endif" type="text" class="validate">
                                                          <label for="first_name">Number one</label>
                                                      </div>
                                              </div>
                                              <div class="row">
                                                  <div class="input-field col s6">
                                                  <input id="number_two" type="text" name="contract_two" value="@if($event_location !=null){{ $event_location->contract_two }}@endif" class="validate">
                                                      <label for="Link">Number two</label>
                                                  </div>
                                                  <div class="input-field col s6">
                                                  <input id="email_loc" type="text" name="contract_one" value="@if($event_location !=null){{ $event_location->contract_one }}@endif" class="validate">
                                                      <label for="Link">Email</label>
                                                  </div>
                                              </div>
                                              
                                              <input type="hidden" name="event_location_id" value="@if($event_location){{$event_location->id}}@endif">
                                              <input type="hidden" name="latitude" value="@if($event_location){{$event_location->latitude}}@endif" id="latitude">
                                              <input type="hidden" name="longitude" value="@if($event_location){{$event_location->longitude}}@endif" id="longitude">
                                              

                                            </div>
                                        </div>
                                        <b><p style="color: red;" id="location_error"></p></b>
                                    </section>

                                    {{-- step 3 --}}
                                    <h6>Award & Prize</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6" style="padding-bottom: 30px;">
                
                                            <div class="row">
                                                <div class="input-field col s9">
                                                <input id="title_award" class="required" type="text" name="title_award" value="@if($event_award_prize !=null){{ $event_award_prize->title }}@endif">                                                   
                                                        <label for="title_award" class="">Title :</label>
                                                </div>
                                            </div>
                                            <div class="row">
                                            <div class="input-field col s9">
                                                <div class="h-form-label">
                                                        
                                                    </div>
                                                    <textarea id="details_award" class="materialize-textarea" name="details_award" style="height: 47px;">@if($event_award_prize !=null){{ $event_award_prize->details }}@endif</textarea>
                                                <label for="details">Details:</label>
                                                </div>
                                            </div>
                                             <div class="input-field col s9">
                                                 <div class="h-form-label">
                                                        <label for="con_no">Image</label>
                                                 </div>
                                                    <div class="file-field input-field">
                                                        <div class="btn cyan">
                                                            <span>File</span>
                                                            <input type="file" name="award_image" accept="image/*" id="award_image">
                                                        </div>
                                                        <div class="file-path-wrapper">
                                                            <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                        </div>
                                                    </div>
                                                    <img src="@if($event_award_prize !=null){{ url('/'.$event_award_prize->image) }}@endif" width="150px" height="100px" >
                                             </div>
                                            </div>
                                        </div>
                                        <b><p style="color: red;" id="Award_error"></p></b>
                                    </section>
                                    {{-- step 4 --}}
                                    <h6>Set Schedule Image</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6" style="padding-bottom: 30px;">
                
                                                  <div class="form-body">
                                                    <div class="card-content">
                                                        <!-- <h6 class="font-medium">Personal Info</h6> -->
                                                        <div class="row">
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

                                                                        <img src="{{ url('/'.$event->event_schedule_image) }}" width="150px" height="100px" >
                                                                </div>
                                                                <p style="font-style:italic;color:red;">Image dimenssion 1350X497</p>
                                                                <b><p style="color: red;" id="schedule_image_error_div"></p></b>
                                                        </div>
                                                                 <div class="input-field col s9">
                                                                     <p>Heading Color</p>
                                                                        <div id="color_area">
                                                                        </div>
                                                                     <br>
                                                                    <input type="color" id="header_color" name="heading_color" value="{{ $event->schedule_text_color }}">
                                                                </div>
                                                            <div class="input-field col s9">
                                                                     <p>Table Header Background Color</p>
                                                                        <div id="header_color_area">
                                                                        </div>
                                                                     <br>
                                                                    <input type="color" id="table_header_bg_color" name="table_header_bg_color" value="{{ $event->table_header_bg_color }}">
                                                            </div>

                                                    </div>
                                                </div>

                                                  <b><p style="color: red;" id="schedule_image_error"></p></b>

                                            </div>
                                        </div>
                                    </section>

                                    {{-- step 5 --}}
                                    <h6>Set Schedule Headers</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6" style="padding-bottom: 30px;">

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
                                                                  <td><input type="text" name="Headers_event_schedule" id="Headers_event_schedule" value="@if($event_schedule_header !=null){{ $event_schedule_header->event_schedule }}@endif" ></td>
                                                                  <td><input type="text" name="Headers_online_registration" id="Headers_online_registration" value="@if($event_schedule_header !=null){{ $event_schedule_header->online_registration }}@endif" ></td>
                                                                  <td><input type="text" name="Headers_cash_payment" id="Headers_cash_payment" value="@if($event_schedule_header !=null){{ $event_schedule_header->cash_payment }}@endif" ></td>
                                                                  <td><input type="text" name="Headers_bib" id="Headers_bib" value="@if($event_schedule_header !=null){{ $event_schedule_header->bib }}@endif" ></td>
                                                                  <td><input type="text" name="Headers_start_event" id="Headers_start_event" value="@if($event_schedule_header !=null){{ $event_schedule_header->start_event }}@endif" ></td>
                                                                  <td><input type="text" name="Headers_award_ceremony" id="Headers_award_ceremony" value="@if($event_schedule_header !=null){{ $event_schedule_header->award_ceremony }}@endif" ></td>
                                                              </tr>

                                                          </thead>
                                                          <tbody>
                                                            <tr>
                                                              <td class="lg-cl">Date</td>
                                                              <td class="lg-cl"><input type="text" name="Headers_date" value="@if($event_schedule_header !=null){{ $event_schedule_header->date }}@endif" id="Headers_date"></td>
                                                              <td class="lg-cl"></td>
                                                              <td class="lg-cl"></td>
                                                              <td class="lg-cl"></td>
                                                              <td class="lg-cl"></td>
                                                            </tr>
                                                            <tr>
                                                              <td class="ev-sch">Week Days</td>
                                                              <td class="ev-sch"><input type="text" name="Headers_week" value="@if($event_schedule_header !=null){{ $event_schedule_header->week }}@endif" id="Headers_week"></td>
                                                              <td class="ev-sch"></td>
                                                                <td class="lg-cl"></td>
                                                              <td class="ev-sch"></td>
                                                              <td class="ev-sch"></td>
                                                            </tr>
                                                            <tr>
                                                              <td class="ev-sch">Time</td>
                                                              <td class="ev-sch"><input type="text" name="Headers_time" value="@if($event_schedule_header !=null){{ $event_schedule_header->time }}@endif" id="Headers_time"></td>
                                                              <td class="ev-sch"></td>
                                                                <td class="lg-cl"></td>
                                                              <td class="ev-sch"></td>
                                                              <td class="ev-sch"></td>
                                                            </tr>
                                                            <tr>
                                                              <td class="ev-sch">Location</td>
                                                              <td class="ev-sch"><input type="text" name="Headers_location" value="@if($event_schedule_header !=null){{ $event_schedule_header->location }}@endif" id="Headers_location"></td>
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

                                                <b><p style="color: red;" id="schedule_image_error"></p></b>

                                            </div>
                                        </div>
                                    </section>

                                    
                                    <!-- Step 2 -->
                                    <h6>Media</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6" style="padding-bottom: 30px;">
                                                <img src="{{url('/')}}/{{$event->event_banner_image}}" style="width:100px;height:100px;"/>
                                                <div class="file-field input-field">
                                                    <div class="btn blue darken-1">
                                                        <span>File</span>
                                                        <input type="file" name="banner_image" id="banner_image" accept="image/*">
                                                        <p style="color:red;" id="banner_image_error"></p>
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" id="b_image" placeholder="Banner Image*">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col m6" style="padding-bottom: 30px;">
                                                <img src="{{url('/')}}/{{$event->event_winners_image}}" style="width:100px;height:100px;"/>
                                                <div class="file-field input-field">
                                                    <div class="btn blue darken-1">
                                                        <span>File</span>
                                                        <input type="file" name="event_winners" id="event_winners" accept="image/*">

                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" id="ew_image" placeholder="Event Winners Image*">
                                                    </div>
                                                </div>
                                                <p style="color:red;" id="event_winners_error"></p>
                                            </div>
                                            <div class="col m6" style="padding-bottom: 30px;">
                                            <img src="{{url('/')}}/{{$event->event_coursemap_image}}" style="width:100px;height:100px;"/>
                                                <div class="file-field input-field">
                                                        <div class="btn blue darken-1">
                                                            <span>File</span>
                                                            <input type="file" id="coursemap_image" id="c_image" name="coursemap_image" accept="image/*">
                                                            <p style="color:red;" id="coursemap_image_error"></p>
                                                        </div>
                                                        <div class="file-path-wrapper">
                                                            <input class="file-path validate" type="text" id="c_image" placeholder="Course Map Image*">
                                                        </div>
                                                </div>
                                            </div>
                                            <div class="col m6" style="padding-bottom: 30px;">
                                                <img src="{{url('/')}}/{{$event->race_records}}" style="width:100px;height:100px;"/>
                                                <div class="file-field input-field">
                                                        <div class="btn blue darken-1">
                                                            <span>File</span>
                                                            <input type="file" id="racerecords_image" name="racerecords_image" accept="image/*">
                                                            <p style="color:red;" id="racerecords_image_error"></p>
                                                        </div>
                                                        <div class="file-path-wrapper">
                                                            <input class="file-path validate" type="text" id="r_image" placeholder="Race Records Image*">
                                                        </div>
                                                </div>
                                            </div>

                            

                                            <div class="col m6" style="padding-bottom: 30px;">
                                                <img src="{{url('/')}}/{{$event->kids_youth_race_records}}" style="width:100px;height:100px;"/>
                                                <div class="file-field input-field">
                                                        <div class="btn blue darken-1">
                                                            <span>File</span>
                                                            <input type="file" id="kids_youth_racerecords_image" name="kids_youth_racerecords_image" accept="image/*">
                                                            <p style="color:red;" id="kids_youth_racerecords_image_error"></p>
                                                        </div>
                                                        <div class="file-path-wrapper">
                                                            <input class="file-path validate" type="text" id="ky_r_image" placeholder="Kids/Youth Race Records Image*">
                                                        </div>
                                                </div>
                                            </div>
                                            <div class="col m6" style="padding-bottom: 30px;">
                                            <img src="{{url('/')}}/{{$event->event_logo}}" style="width:100px;height:100px;"/>
                                                <div class="file-field input-field">
                                                        <div class="btn blue darken-1">
                                                            <span>File</span>
                                                            <input type="file" id="event_logo" name="event_logo" accept="image/*">
                                                            <p style="color:red;" id="event_logo_error"></p>
                                                        </div>
                                                        <div class="file-path-wrapper">
                                                            <input class="file-path validate" type="text" id="e_image" placeholder="Event Logo*">
                                                        </div>
                                                </div>
                                            </div>
                                            <div class="col m6" style="padding-bottom: 30px;">
                                            <img src="{{url('/')}}/{{$event->slider_event_logo}}" style="width:100px;height:100px;"/>
                                                <div class="file-field input-field">
                                                        <div class="btn blue darken-1">
                                                            <span>File</span>
                                                            <input type="file" id="slider_event_logo" name="slider_event_logo" accept="image/*">
                                                            <p style="color:red;" id="slider_event_logo_error"></p>
                                                        </div>
                                                        <div class="file-path-wrapper">
                                                            <input class="file-path validate" type="text" id="e_image" placeholder="Event Logo*">
                                                        </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                    <!-- Step 3 -->
                                    <h6>Gallery & Movies</h6>
                                    <section>
                                        <script>
                                            $( function() {
                                                $( "#last_images" ).sortable();
                                                $( "#last_images" ).disableSelection();
                                            } );
                                        </script>
                                    <div class="row">
                                    
                                    <div class="col m6 file-repeater">
                                    Last Images:
                                    <ul style="list-style: none;" id="last_images">
                                        @if($event_gallery->count()>0)
                                        @foreach($event_gallery as $ad)
                                                <li style="display: inline-block;text-align: center" id="image{{$ad->id}}">
                                                    <input type="hidden" name="gallery_id[]" value="{{$ad->id}}">
                                                    <input type="hidden" name="gallery[]" value="{{$ad->image}}">
                                                <img src="{{url('')}}/{{$ad->image}}" height="50" width="50" style="margin-bottom:3px;">
                                                    <br>
                                                    <a href="javascript:;" class="waves-effect waves-light btn-small red" onclick="deleteGallery({{$ad->id}})">Remove</a>
                                                </li>

                                        @endforeach
                                        @else
                                            (No image found)
                                        @endif
                                        </ul>
                                        <div data-repeater-list="gallery_image">
                                            <div data-repeater-item>
                                                <div class="file-field input-field col s10">
                                                    <div class="btn">
                                                        <span>File</span>
                                                        <input type="file" class="gallery_image" name="gallery_image" accept="image/*">
                                                        <p style="color:red;" id="gallery_image_error"></p>
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate gallery_text" type="text" placeholder="Gallery Image">
                                                    </div>
                                                </div>
                                                <div class="input-field col s2">
                                                    <button data-repeater-delete="" class="btn red waves-effect waves-light" type="button"><i class="material-icons">clear</i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" data-repeater-create="" class="btn teal waves-effect waves-light m-l-10">Add Another File
                                        </button>
                                    </div>
                                    <div class="col m6 file-repeater">
                                    Last Movies:
                                    <ul style="list-style: none;">
                                        @foreach($event_movie as $ad)
                                        @if($ad->movies!=null)
                                                <li style="display: inline-block;text-align: center" id="mov{{$ad->id}}">
                                                    <input type="hidden" name="movies[]" value="{{$ad->movies}}">
                                                   
                                                    <video width="100" height="100" controls>
                                                        <source src="{{url('/')}}/{{$ad->movies}}">
                                                    </video>
                                                    <br>
                                                    <a href="javascript:;" class="waves-effect waves-light btn-small red" onclick="deleteMovie({{$ad->id}})">Remove</a>
                                                </li>
                                        @endif                                       
                                        @endforeach
                                    </ul>
                                        <div data-repeater-list="movie">
                                            <div data-repeater-item>
                                                <div class="file-field input-field col s10">
                                                    <div class="btn">
                                                        <span>File</span>
                                                        <input type="file" name="movie" accept="video/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Movie" >
                                                    </div>
                                                </div>
                                                <div class="input-field col s2">
                                                    <button data-repeater-delete="" class="btn red waves-effect waves-light" type="button"><i class="material-icons">clear</i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" data-repeater-create="" class="btn teal waves-effect waves-light m-l-10">Add Another File
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                <div class="col m6 file-repeater">
                                Last Youtube Videos:
                                <ul style="list-style: none;">
                                        @foreach($event_movie as $ad)
                                        @if($ad->youtube_link!=null)
                                                <li style="display: inline-block;text-align: center" id="tube{{$ad->id}}">
                                                    <input type="hidden" name="youtube[]" value="{{$ad->image}}">
                                                    <?php echo $ad->youtube_link; ?>
                                                    <br>
                                                    <a href="javascript:;" class="waves-effect waves-light btn-small red" onclick="deleteYoutube({{$ad->id}})">Remove</a>
                                                </li>
                                        @endif
                                        @endforeach
                                        </ul>
                                        <div data-repeater-list="youtube_link">
                                            <div data-repeater-item>
                                                <div class="file-field input-field col s10">
                                                        <input class="file-path validate" name="youtube_link" type="text" placeholder="Youtube Link" >      
                                                </div>
                                                <div class="input-field col s2">
                                                    <button data-repeater-delete="" class="btn red waves-effect waves-light" type="button"><i class="material-icons">clear</i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" data-repeater-create="" class="btn teal waves-effect waves-light m-l-10">Add Another File
                                        </button>
                                    </div>
                                </div>

                                        <h4 style="margin: 15px 0px;text-align: center;">Past Result Section</h4>
                                        <div class="row">
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th scope="col">Image</th>
                                                    <th scope="col">Background Image</th>
                                                    <th scope="col">Link</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                                <script>
                                                    $( function() {
                                                        $( "#result_past" ).sortable();
                                                        $( "#result_past" ).disableSelection();
                                                    } );
                                                </script>
                                                </thead>
                                                <tbody id="result_past">
                                                @if($past_event_results->count()>0)
                                                    @foreach($past_event_results as $past_event_result)
                                                        <tr id="past_result_{{$past_event_result->id}}">
                                                            <td>
                                                                <img src="{{url('')}}/{{$past_event_result->image}}" height="80" width="120" style="margin-bottom:3px;">
                                                                <input name="result_order[]" type="hidden" value="{{$past_event_result->id}}">
                                                            </td>
                                                            <td><img src="{{url('')}}/{{$past_event_result->background_image}}" height="80" width="120" style="margin-bottom:3px;"></td>
                                                            <td>{{$past_event_result->result_link}}</td>
                                                            <td>
                                                                <a href="javascript:;" class="waves-effect waves-light btn-small green" onclick="editPastResult({{$past_event_result->id}})">Edit</a>
                                                                <a href="javascript:;" class="waves-effect waves-light btn-small red" onclick="deletePastResult({{$past_event_result->id}})">Remove</a></td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                     (No Result found)
                                                     
                                                @endif
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row">
                                            <div class="col m6 file-repeater">
                                                Past Result Background Images:
                                                <div data-repeater-list="past_result_bg_image">
                                                    <div data-repeater-item>
                                                        <div class="file-field input-field col s10">
                                                            <div class="btn">
                                                                <span>File</span>
                                                                <input type="file" class="past_result_bg_image" name="past_result_bg_image" accept="image/*">
                                                                <p style="color:red;" id="past_result_bg_image_error"></p>
                                                            </div>
                                                            <div class="file-path-wrapper">
                                                                <input class="file-path validate past_result_bg_image_text" type="text" placeholder="Past Result Background">
                                                            </div>
                                                            <p style="font-style:italic;color:red;">Image dimenssion 1350X497</p>
                                                        </div>
                                                        <div class="input-field col s2">
                                                            <button data-repeater-delete="" class="btn red waves-effect waves-light" type="button"><i class="material-icons">clear</i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" data-repeater-create="" class="btn teal waves-effect waves-light m-l-10">Add Another File
                                                </button>
                                            </div>
                                            <div class="col m6 file-repeater">
                                                Past Result Images:
                                                <div data-repeater-list="past_result_file">
                                                    <div data-repeater-item>
                                                        <div class="file-field input-field col s10">
                                                            <div class="btn">
                                                                <span>File</span>
                                                                <input type="file" class="past_result_file" name="past_result_file" accept="image/*">
                                                                <p style="color:red;" id="past_result_image_error"></p>
                                                            </div>
                                                            <div class="file-path-wrapper">
                                                                <input class="file-path validate past_result_image_text" type="text" placeholder="Past Result Image">
                                                            </div>

                                                        </div>
                                                        <div class="input-field col s2">
                                                            <button data-repeater-delete="" class="btn red waves-effect waves-light" type="button"><i class="material-icons">clear</i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" data-repeater-create="" class="btn teal waves-effect waves-light m-l-10">Add Another File
                                                </button>
                                            </div>

                                        </div>
                                        <div class="row" style="margin-top:20px;">
                                            <div class="col m6 file-repeater">
                                                Past Result Link:
                                                <div data-repeater-list="past_result_link">
                                                    <div data-repeater-item>
                                                        <div class="file-field input-field col s10">
                                                            <input class="file-path validate" name="past_result_link" type="text" placeholder="Past Result Link" >
                                                            <p style="color:red;font-style:italic;">Make sure to provide link with http / https</p>
                                                        </div>
                                                        <div class="input-field col s2">
                                                            <button data-repeater-delete="" class="btn red waves-effect waves-light" type="button"><i class="material-icons">clear</i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" data-repeater-create="" class="btn teal waves-effect waves-light m-l-10">Add Another File
                                                </button>
                                            </div>
                                        </div>

                                    </section>
                                    <!-- Step 4 -->
                                    <h6>Setting</h6>
                                    <section style="text-align: center;">
                                        <div class="row">
                                            <div class="col m6">
                                            <label>Banner Image :</label>
                                                    <p>
                                                        <label>
                                                            <input name="banner_image_status" value="1" type="radio" <?php if($event->banner_image_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="banner_image_status" value="0" type="radio" <?php if($event->banner_image_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                        
                                            </div>
                                            <div class="col m6">
                                            <label>Course Image :</label>
                                                    <p>
                                                        <label>
                                                            <input name="course_image_status" value="1" type="radio"  <?php if($event->coursemap_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="course_image_status" value="0" type="radio" <?php if($event->coursemap_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col m6">
                                            <label>Schedule :</label>
                                                    <p>
                                                        <label>
                                                            <input name="schedule_status" value="1" type="radio"  <?php if($event->schedule_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="schedule_status" value="0" type="radio" <?php if($event->schedule_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                        
                                            </div>
                                            <div class="col m6">
                                            <label>Information :</label>
                                                    <p>
                                                        <label>
                                                            <input name="information_status" value="1" type="radio"  <?php if($event->event_information_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="information_status" value="0" type="radio" <?php if($event->event_information_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col m6">
                                            <label>Gallery :</label>
                                                    <p>
                                                        <label>
                                                            <input name="gallery_status" value="1" type="radio"  <?php if($event->event_gallery_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="gallery_status" value="0" type="radio" <?php if($event->event_gallery_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                        
                                            </div>
                                            <div class="col m6">
                                            <label>Movie :</label>
                                                    <p>
                                                        <label>
                                                            <input name="movie_status" value="1" type="radio"  <?php if($event->event_movies_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="movie_status" value="0" type="radio" <?php if($event->event_movies_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col m6">
                                            <label>Past Result :</label>
                                                    <p>
                                                        <label>
                                                            <input name="past_events_status" value="1" type="radio"  <?php if($event->past_events_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="past_events_status" value="0" type="radio" <?php if($event->past_events_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                        
                                            </div>
                                            <div class="col m6">
                                            <label>Adult Race Record :</label>
                                                    <p>
                                                        <label>
                                                            <input name="race_record_status" value="1" type="radio"  <?php if($event->race_records_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="race_record_status" value="0" type="radio" <?php if($event->race_records_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col m6">
                                    
                                            </div>
                                            <div class="col m6">
                                            <label>Kids/Youth Records:</label>
                                                    <p>
                                                        <label>
                                                            <input name="ky_race_record_status" value="1" type="radio"  <?php if($event->ky_race_record_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="ky_race_record_status" value="0" type="radio" <?php if($event->ky_race_record_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col m6">
                                            <label>Award & Prize :</label>
                                                    <p>
                                                        <label>
                                                            <input name="award_prize_show" value="1" type="radio"  <?php if($event->award_prize_show==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="award_prize_show" value="0" type="radio" <?php if($event->award_prize_show==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                        
                                            </div>
                                            <div class="col m6">
                                            <label>Event Location  :</label>
                                                    <p>
                                                        <label>
                                                            <input name="event_location_show" value="1" type="radio"  <?php if($event->event_location_show==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="event_location_show" value="0" type="radio" <?php if($event->event_location_show==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col m6">
                                            <label>Schedule Clickable :</label>
                                            
                                                    <p>
                                                        <label>
                                                            <input name="schedule_clickable" value="1" type="radio" <?php if($event->schedule_clickable==1) echo 'checked'; ?>/>
                                                            <span>Yes</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="schedule_clickable" value="0" type="radio" <?php if($event->schedule_clickable==0) echo 'checked'; ?>/>
                                                            <span>No</span>
                                                        </label>
                                                    </p>
                                        
                                            </div>
                                            <div class="col m6">
                                            <label>Button Show :</label>
                                            
                                                    <p>
                                                        <label>
                                                            <input name="button_show" value="0" type="radio" <?php if($event->button_show==0) echo 'checked'; ?>/>
                                                            <span>Result</span>
                                                        </label>
                                                    </p>
                                                <p>
                                                        <label>
                                                            <input name="button_show" value="1" type="radio" <?php if($event->button_show==1) echo 'checked'; ?>/>
                                                            <span>Registration</span>
                                                        </label>
                                                    </p>
                                        
                                            </div>
                                        </div>
                                            <div class="row">
                                            <div class="col m6">
                                            <label>Result Button :</label>
                                            
                                                <p>
                                                    <label>
                                                        <input name="result_button" value="1" type="radio" <?php if($event->result_button_status==1) echo 'checked'; ?>/>
                                                        <span>Visible</span>
                                                    </label>
                                                </p>
                                                <p>
                                                    <label>
                                                        <input name="result_button" value="0" type="radio" <?php if($event->result_button_status==0) echo 'checked'; ?>/>
                                                        <span>Hidden</span>
                                                    </label>
                                                </p>
                                        
                                            </div>
                                            <div class="col m6">
                                            <label>Event Schedule :</label>
                                                    <p>
                                                        <label>
                                                            <input name="event_schedule_status" value="1" type="radio"  <?php if($event->event_schedule_status==1) echo 'checked'; ?>/>
                                                            <span>Visible</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="event_schedule_status" value="0" type="radio" <?php if($event->event_schedule_status==0) echo 'checked'; ?>/>
                                                            <span>Hidden</span>
                                                        </label>
                                                    </p>
                                        
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col m6">
                                            <label>Event Show :</label>
                                            
                                                <p>
                                                    <label>
                                                        <input name="event_show" value="1" type="radio" <?php if($event->event_show==1) echo 'checked'; ?>/>
                                                        <span>Visible</span>
                                                    </label>
                                                </p>
                                                <p>
                                                    <label>
                                                        <input name="event_show" value="0" type="radio" <?php if($event->event_show==0) echo 'checked'; ?>/>
                                                        <span>Hidden</span>
                                                    </label>
                                                </p>
                                        
                                            </div>
                                            <div class="col m6">
                                                <label>Winners Image :</label>
                                                <p>
                                                    <label>
                                                        <input name="winners_image_status" value="1" type="radio" <?php if($event->winners_image_status==1) echo 'checked'; ?>/>
                                                        <span>Visible</span>
                                                    </label>
                                                </p>
                                                <p>
                                                    <label>
                                                        <input name="winners_image_status" value="0" type="radio" <?php if($event->winners_image_status==0) echo 'checked'; ?>/>
                                                        <span>Hidden</span>
                                                    </label>
                                                </p>

                                            </div>
                                        </div>

                                    </section>

                                    <h6>Event Badge</h6>
                                    <section>
                                        <div class="row">
                                            <div class="col m6">
                                                <p>
                                                    <label>
                                                        <input name="event_badge" value="classical" type="radio" <?php if($event->event_badge=='classical') echo 'checked'; ?>/>
                                                        <span title="Event with 20 editions or more">Classic Event:</span>
                                                    </label>
                                                </p>
                                                <p>
                                                    <label>
                                                        <input name="event_badge" value="golden" type="radio" <?php if($event->event_badge=='golden') echo 'checked'; ?>/>
                                                        <span title="Events with 10 editions or more">Gold Event:</span>
                                                    </label>
                                                </p>

                                                <p>
                                                    <label>
                                                        <input name="event_badge" value="silver" type="radio" <?php if($event->event_badge=='silver') echo 'checked'; ?>/>
                                                        <span title="Event with 20 editions or more">Silver Event:</span>
                                                    </label>
                                                </p>

                                                <p>
                                                    <label>
                                                        <input name="event_badge" value="young" type="radio" <?php if($event->event_badge=='young') echo 'checked'; ?>/>
                                                        <span title="Event with 20 editions or more">Young Event:</span>
                                                    </label>
                                                </p>

                                            </div>
                                            <br><br><br>


                                            <div class="row">

                                            <div class="col m6">
                                                <p>
                                                    <label>
                                                        <input  class="event_badge_type" name="event_badge_type" value="kids" type="radio" <?php if($event->event_badge_type=='kids') echo 'checked'; ?>/>
                                                        <span title="Event kids">Kids Ranking:</span>
                                                    </label>
                                                </p>
                                                
                                                <p>
                                                    <label>
                                                        <input class="event_badge_type" name="event_badge_type" value="adult" type="radio" <?php if($event->event_badge_type=='adult') echo 'checked'; ?>/>
                                                        {{--<span title="Events Adult"> Adult Events :</span>--}}
                                                        <span title="Events Adult"> Overall Ranking :</span>
                                                    </label>
                                                </p>



                                                <p>
                                                    <label>
                                                        <input class="event_badge_type" name="event_badge_type" value="kids_youth" type="radio" <?php if($event->event_badge_type=='kids_youth') echo 'checked'; ?>/>
                                                        <span title="Event kids">Kids + Youth Ranking:</span>
                                                    </label>
                                                </p>
                                                
                                                <p>
                                                    <label>
                                                        <input class="event_badge_type" name="event_badge_type" value="adult_youth" type="radio" <?php if($event->event_badge_type=='adult_youth') echo 'checked'; ?>/>
                                                        {{--<span title="Events Adult"> Adult Events :</span>--}}
                                                        <span title="Events Adult"> Adult + Youth Ranking :</span>
                                                    </label>
                                                </p>


                                                <p>
                                                    <label>
                                                        <input class="event_badge_type" name="event_badge_type" value="all" type="radio" <?php if($event->event_badge_type=='all') echo 'checked'; ?>/>
                                                        <span title="Events Adult"> All Ranking :</span>
                                                    </label>
                                                </p>
                                            </div>
                                                
                                            </div>

                                            <div class="row">

                                                <div class="col m6">
                                                 <p>
                                                    <label>
                                                        <input name="event_badge_shirt" value="1" type="radio" <?php if($event->event_badge_shirt==1) echo 'checked'; ?>/>
                                                        <span title="Events Shirts">Participant Shirts Events (YES) :</span>
                                                    </label>
                                                </p>
                                                <p>
                                                    <label>
                                                        <input name="event_badge_shirt" value="0" type="radio" <?php if($event->event_badge_shirt==0) echo 'checked'; ?>/>
                                                        <span title="Events Shirts">Participant Shirts Events (NO) :</span>
                                                    </label>
                                                </p>
                                                </div>
                                                
                                            </div>


                                            <div class="row">
                                                

                                            <div class="col m6">
                                                <p>
                                                    <label>
                                                        <input name="event_badge_medals" value="1" type="radio" <?php if($event->event_badge_medals==1) echo 'checked'; ?>/>
                                                        <span title="Event Medal">Finisher's Medals (YES) :</span>
                                                    </label>
                                                </p>
                                                <p>
                                                    <label>
                                                        <input name="event_badge_medals" value="0" type="radio" <?php if($event->event_badge_medals==0) echo 'checked'; ?>/>
                                                        <span title="Event Medal">Finisher's Medals  (NO) :</span>
                                                    </label>
                                                </p>
                                            </div>
                                        </div>
                                    </section>

                                    <!--step 5-->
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
                                                    <!-- <p>
                                                        <label>
                                                            <input name="event_type" value="0" onclick="blockFile($(this).val())" type="radio"  <?php if($event->type==0) echo 'checked'; ?>/>
                                                            <span>Overall Ranking</span>
                                                        </label>
                                                    </p>
                                                    <p>
                                                        <label>
                                                            <input name="event_type" value="1" onclick="blockFile($(this).val())" type="radio" <?php if($event->type==1) echo 'checked'; ?>/>
                                                            <span>Kids Ranking</span>
                                                        </label>
                                                    </p> -->
                                                    <p>
                                                        <label>
                                                            <input name="event_type" value="2" onclick="blockFile($(this).val())" type="radio" <?php if($event->type==2) echo 'checked'; ?>/>
                                                            <span>International Event</span>
                                                        </label>
                                                    </p>
                                            </div>
                                            <div class="col m6">
                                                
                                            </div>
                                        </div>
                                    </section>
                                </form>
                                <div class="modal fade " id="past_result_modal" style="min-height: 300px;" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <form id="past_result_form" enctype="multipart/form-data" method="POST">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Past Result Update</h5>
                                                </div>

                                                    @csrf
                                                    <div class="modal-body">

                                                    </div>

                                                <div class="modal-footer">
                                                    <input type="submit" class="btn btn-primary" id="past_result_update" value="Update">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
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
            

            if (currentIndex == 2 && newIndex == 3) {
                // Award & Prize
                if($("#title_award").val()=="" && $("#details_award").val()==""   ){
                    return true;
                }else if ($("#title_award").val() !="" && $("#details_award").val() !=""  ){
                    return true;
                }
                else{
                    $("#Award_error").text("All field Must be filled up or Leave it all in blank");
                    return;
                }
            }

            //schedule headers

            if (currentIndex == 4 && newIndex == 5) {
                // schedule headers
                if($("#Headers_event_schedule").val()=="" && $("#Headers_online_registration").val()=="" && $("#Headers_cash_payment").val()=="" && $("#Headers_bib").val()=="" && $("#Headers_start_event").val()=="" && $("#Headers_award_ceremony").val()=="" && $("#Headers_date").val()==""   && $("#Headers_week").val()=="" && $("#Headers_time").val()=="" && $("#Headers_location").val()=="" ){
                    return true;
                }else if ($("#Headers_event_schedule").val()  !="" && $("#Headers_online_registration").val() !="" && $("#Headers_cash_payment").val() !="" && $("#Headers_bib").val() !="" && $("#Headers_start_event").val() !="" && $("#Headers_award_ceremony").val() !="" && $("#Headers_date").val() !=""   && $("#Headers_week").val() !="" && $("#Headers_time").val() !="" && $("#Headers_location").val() !="" ){
                    return true;
                }
                else{
                    $("#Award_error").text("All field Must be filled up or Leave it all in blank");
                    return;
                }
            }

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
                if($("#registration_link").val()!=""){
                    if($("#registration_link").val().includes("http")==false){
                        $("#registration_link_error").text("Must include with http/https");
                        return;
                    }
                    if($(".event_year:checked").val()!=undefined && $("#event_date").val()!=""){
                var d = new Date($("#event_date").val());
                if(d.getFullYear()!=$(".event_year:checked").val()){
                    alert('Event year and event date are not same');
                    return;
                }
            }
                }

                return true;
            // return currentIndex > newIndex || !(3 === newIndex && Number($("#age-2").val()) < 18) && (currentIndex < newIndex && (form.find(".body:eq(" + newIndex + ") label.error").remove(), form.find(".body:eq(" + newIndex + ") .error").removeClass("error")), form.validate().settings.ignore = ":disabled,:hidden", form.valid())
        },

        onFinishing: function(event, currentIndex) {
            //return form.validate().settings.ignore = ":disabled", form.valid()
            return form.validate().settings.ignore = ":disabled", true
        },
        onFinished: function(event, currentIndex) {
            document.getElementById("event_form").submit();
           // $("#event_form").submit();
         
            // swal("Form Submitted!", "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed.");
        }
    });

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

    $("#schedule_image").change(function(){
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1350 && imgwidth!= 497){
                $("#schedule_image_error_div").text("Error!! Image must be 1350X497 dimension");
                $("#schedule_image").val('');
                $("#b_image").val('');
            }
            else{
                $("#schedule_image_error_div").text("");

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


    $("#adult_racerecords_image").change(function(){
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1366 && imgwidth!= 430){
                $("#adult_racerecords_image_error").text("Image must be 1366X430 dimension");
                $("#adult_racerecords_image").val('');
                $("#a_r_image").val('');
            }
            else{
                $("#adult_racerecords_image_error").text("");

            }
        }

    });



    $("#kids_youth_racerecords_image").change(function(){
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1366 && imgwidth!= 430){
                $("#kids_youth_racerecords_image_error").text("Image must be 1366X430 dimension");
                $("#kids_youth_racerecords_image").val('');
                $("#ky_r_image").val('');
            }
            else{
                $("#kids_youth_racerecords_image_error").text("");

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

    $( "body" ).delegate( ".gallery_image", "change", function() {
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1360 && imgwidth!= 620){
                alert('Image must be 1360X620 dimension');
                $('.gallery_image').val('');
                $('.gallery_text').val('');
            }

        }
    });

    $( "body" ).delegate( ".past_result_bg_image", "change", function() {
        console.log('past_result_bg_image_text');
        var _URL = window.URL || window.webkitURL;
        var file = $(this)[0].files[0];
        img = new Image();
        img.src = _URL.createObjectURL(file);
        img.onload = function() {
            imgwidth = this.width;
            imgheight = this.height;
            if(imgwidth!=1350 && imgwidth!= 497){
                alert('Image must be 1350X497 dimension');
                $('.past_result_bg_image').val('');
                $('.past_result_bg_image_text').val('');
            }

        }
    });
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
function editPastResult(id)
        {
            $.ajax({
                type: "POST",
                url: "{{route('manage.edit_past_result')}}",
                data: {id:id,"_token":"{{csrf_token()}}"},
                dataType: "html",
                cache: false,
                success:
                    function (data) {
                        console.log(data);
                        $("#past_result_modal .modal-body").html(data);
                        $("#past_result_modal").modal('open');
                    }
            });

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
        $("#past_result_form").on('submit', function(e) {
            e.preventDefault();
                $.ajax({
                    type:"POST",
                    url:"{{route('manage.update_past_result')}}",
                    dataType:'json',
                    data:new FormData(this),
                    processData:false,
                    contentType:false,
                    cache:false,
                    success:function(data){
                        console.log(data);
                        $('#past_result_form')[0].reset();
                        if (data == 1)
                        {
                            alert('Successfully Updated.');
                        }
                        if (data == 2)
                        {
                            alert("Update failed!");
                        }
                    }
                });
        });
    </script>

    {{--  location --}}

    <script src="https://maps.googleapis.com/maps/api/js?key={{ $key }}&libraries=places"></script>
   
    <script>
        google.maps.event.addDomListener(window,'load',initialize);
        function initialize(){
            var autocomplete = new google.maps.places.Autocomplete(document.getElementById('search_location'));
            
            //autocomplete.setComponentRestrictions({'country': ['us']});
            google.maps.event.addListener(autocomplete,'place_changed', function(){
                var places = autocomplete.getPlace();
                $.ajax({
                                type: "POST",
                                url: "{{url('/latitude-longitude')}}",
                                data: {place_id: places.place_id,"_token":"{{csrf_token()}}"},
                                dataType: "json",
                                cache:false,
                                success:
                                    function(data){

                                    var latlng = new google.maps.LatLng(data.latitude, data.longitude);
                                    var marker;
                                    var map;
                                    var options = {
                                    zoom: 16,
                                    center: latlng,
                                    mapTypeId: google.maps.MapTypeId.ROADMAP
                                    };

                                    map = new google.maps.Map(document.getElementById("geomap"), options);
                                    marker = new google.maps.Marker({
                                    map: map,
                                    draggable: true,
                                    position: latlng
                                    });
                                        $('#search_location').val(places.formatted_address);
                                        $('#latitude').val(data.latitude);
                                        $('#longitude').val(data.longitude);
                                        set_marker(data.latitude,data.longitude);

                                    }
                            });
            });
 
                                   function set_marker(lat,lng){
                                        
                                    var latlng = new google.maps.LatLng(lat, lng);
                                    var marker;
                                    var map;
                                    var options = {
                                    zoom: 16,
                                    center: latlng,
                                    mapTypeId: google.maps.MapTypeId.ROADMAP
                                    };

                                    map = new google.maps.Map(document.getElementById("geomap"), options);
                                    marker = new google.maps.Marker({
                                    map: map,
                                    draggable: true,
                                    position: latlng
                                    });
                                    google.maps.event.addListener(marker, "dragend", function () {
                                    var point = marker.getPosition();
                                    map.panTo(point);
                                    geocoder.geocode({'latLng': marker.getPosition()}, function (results, status) {
                        
                                    if (status == google.maps.GeocoderStatus.OK) {
                                        map.setCenter(results[0].geometry.location);
                                        marker.setPosition(results[0].geometry.location);
                                        var place_id = results[1].place_id;
                                        $.ajax({
                                            type: "POST",
                                            url: "{{url('/latitude-longitude')}}",
                                            data: {place_id: place_id,"_token":"{{csrf_token()}}"},
                                            dataType: "json",
                                            cache:false,
                                            success:
                                                function(data){
                                                    $('#search_location').val(results[0].formatted_address);
                                                    $('#latitude').val(data.latitude);
                                                    $('#longitude').val(data.longitude);
                                                }
                                        });

                                    }
                    });
                });
                                      
                                       
                                        }
 
            
        }
    </script>
    <script>
        //google map

        var geocoder = new google.maps.Geocoder();
        var map;
        var marker;

        /*
         * Google Map with marker
         */
        function initialize() {
            var initialLat = $('.search_latitude').val();
            var initialLong = $('.search_longitude').val();
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                alert("Geolocation is not supported by this browser.");
            }

            function showPosition(position) {
                initialLat = initialLat?initialLat: position.coords.latitude;
                initialLong = initialLong?initialLong:position.coords.longitude;
                var latlng = new google.maps.LatLng(30.55435, -91.03677);
                var options = {
                    zoom: 16,
                    center: latlng,
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                };
                
                map = new google.maps.Map(document.getElementById("geomap"), options);

                geocoder = new google.maps.Geocoder();

                marker = new google.maps.Marker({
                    map: map,
                    draggable: true,
                    position: latlng
                });
                
                google.maps.event.addListener(marker, "dragend", function () {
                    var point = marker.getPosition();
                    map.panTo(point);
                    geocoder.geocode({'latLng': marker.getPosition()}, function (results, status) {
                        
                        if (status == google.maps.GeocoderStatus.OK) {
                            map.setCenter(results[0].geometry.location);
                            marker.setPosition(results[0].geometry.location);
                            var place_id = results[1].place_id;
                            $.ajax({
                                type: "POST",
                                url: "{{url('/latitude-longitude')}}",
                                data: {place_id: place_id,"_token":"{{csrf_token()}}"},
                                dataType: "json",
                                cache:false,
                                success:
                                    function(data){
                                        $('#search_location').val(results[0].formatted_address);
                                        $('#latitude').val(data.latitude);
                                        $('#longitude').val(data.longitude);
                                    }
                            });

                        }
                    });
                });
            }

            //initialLat = initialLat?initialLat:36.169648;
            //initialLong = initialLong?initialLong:-115.141000;

        }

        $(document).ready(function () {
            //load google map
            initialize();          
            $('.get_map').click(function (e) {
                var address = $(PostCodeid).val();
                geocoder.geocode({'address': address}, function (results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                        map.setCenter(results[0].geometry.location);
                        marker.setPosition(results[0].geometry.location);
                        $('.search_addr').val(results[0].formatted_address);
                        $('.search_latitude').val(marker.getPosition().lat());
                        $('.search_longitude').val(marker.getPosition().lng());
                    } else {
                        alert("Geocode was not successful for the following reason: " + status);
                    }
                });
                e.preventDefault();
            });

            // Add listener to marker for reverse geocoding
            google.maps.event.addListener(marker, 'drag', function () {               
                geocoder.geocode({'latLng': marker.getPosition()}, function (results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                        if (results[0]) {
                            $('#search_location').val(results[0].formatted_address);
                            $('#latitude').val(data.latitude);
                            $('#longitude').val(data.longitude);
                        }
                    }
                });
            });
        });
    </script>

    {{-- award and prize --}}
    <script>
     function setImage({{$event->id}}){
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
     
    </script>
@endsection