@extends('master')

@section('title','')

@section('css_js_up')

<style type="text/css">

.select-wrapper input.select-dropdown {
	display: none;
}

.captain_2{
	display: block;
}

.captain{
	display: block;
}

.caret{
	display: none;
}

#cap{
	display: block;
}#cap_2{
	display: block;
}#cap_3{
	display: block;
}#cap_4{
	display: block;
}#cap_5{
	display: block;
}#cap_6{
	display: block;
}#cap_7{
     display: block;
}#cap_8{
      display: block;
}
#cap_9{
   display: block;
}#cap_10{
    display: block;
}
    
</style>

@endsection

@section('main_content')


<div class="page-wrapper">
            
                <div class="page-titles">
                    <div class="d-flex align-items-center">
                        <h5 class="font-medium m-b-0">Jersey Holders</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">Set Jersey Holder</a>
                        </div>
                    </div>
                </div>

                <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Sales Summery -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col s12">
                        <div class="card">
                            <div class="card-content wizard-content">
                                <form class="h-form" action="{{url('/update_jersey_man')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="card-content">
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
											<p><span style="color:orange;font-weight:bolder;">Pre selected(Male): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->orange_male}}</span></p>
										    <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Orange Jersey Male</label>
										    <div></div>

										    <div class="input-field col s7">
										        <select class="winner" name="orange_male" id="cap" >
										        
										       </select>
										       
										    </div>
										</div>

										<div class="row">
<p><span style="color:orange;font-weight:bolder;">Pre selected(Female): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->orange_female}}</span></p>
										    <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Orange Jersey Female</label>
										    <div></div>

										    <div class="input-field col s7">
										        <select class="winner_2" name="orange_female" id="cap_2" >
										            
										       </select>
										       
										    </div>
										</div>

										<div class="row">
<p><span style="color:blue;font-weight:bolder;">Pre selected(Male): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->blue_male}}</span></p>
										    <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Blue Jersey Male</label>
										    <div></div>

										    <div class="input-field col s7">
										        <select class="winner_3" name="blue_male" id="cap_3" >
										            
										       </select>
										       
										    </div>
										</div>

										<div class="row">
											<p><span style="color:blue;font-weight:bolder;">Pre selected(Female): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->blue_female}}</span></p>
										    <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Blue Jersey Female</label>
										    <div></div>

										    <div class="input-field col s7">
										        <select class="winner_4" name="blue_female" id="cap_4" >
										           
										       </select>
										       
										    </div>
										</div>
                    <div class="row">
                        <p><span style="color:red;font-weight:bolder;">Pre selected(Male): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->red_male}}</span></p>
                        <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Red Jersey Male</label>
                        <div></div>

                        <div class="input-field col s7">
                            <select class="winner_7" name="red_male" id="cap_7" >

                            </select>

                        </div>
                    </div>

                    <div class="row">
                        <p><span style="color:red;font-weight:bolder;">Pre selected(Female): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->red_female}}</span></p>
                        <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Red Jersey Female</label>
                        <div></div>

                        <div class="input-field col s7">
                            <select class="winner_8" name="red_female" id="cap_8" >

                            </select>

                        </div>
                    </div>
										<div class="row">
											<p><span style="color:grey;font-weight:bolder;">Pre selected(Male): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->white_male}}</span></p>
										    <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select WHite Jersey Male</label>
										    <div></div>

										    <div class="input-field col s7">
										        <select class="winner_5" name="white_male" id="cap_5" >
										           
										       </select>
										       
										    </div>
										</div>

                    <div class="row">
											<p><span style="color:grey;font-weight:bolder;">Pre selected(Female): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->white_female}}</span></p>
										    <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select White Jersey Female</label>
										    <div></div>

										    <div class="input-field col s7">
										        <select class="winner_6" name="white_female" id="cap_6" >
										           
										       </select>
										       
										    </div>
										</div>


                    <div class="row">
                      <p><span style="color:#2be836;font-weight:bolder;">Pre selected(Male): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->yellow_male}}</span></p>
                        <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Green Jersey Male</label>
                        <div></div>

                        <div class="input-field col s7">
                            <select class="winner_9" name="yellow_male" id="cap_9" >
                               
                           </select>
                           
                        </div>
                    </div>

                    <div class="row">
                      <p><span style="color:#2be836;font-weight:bolder;">Pre selected(Female): </span><span style="font-size:17px;font-weight:bolder;color:black;">{{$jersey->yellow_female}}</span></p>
                        <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Green Jersey Female</label>
                        <div></div>

                        <div class="input-field col s7">
                            <select class="winner_10" name="yellow_female" id="cap_10" >
                               
                           </select>
                           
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
	   $('#cap').select2({
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
	  $('#cap_2').select2({
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
	  $('#cap_3').select2({
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
	  $('#cap_4').select2({
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
	  $('#cap_5').select2({
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
	  $('#cap_6').select2({
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
       $('#cap_7').select2({
           width: '432px',
           ajax: {
               url: '{{ route('event.get_athletes') }}',
               dataType: 'json',
               delay: 250,
               processResults: function (data) {

                   return {
                       results: data
                   };
               },
               cache: true
           }
       });
       $('#cap_8').select2({
           width: '432px',
           ajax: {
               url: '{{ route('event.get_athletes') }}',
               dataType: 'json',
               delay: 250,
               processResults: function (data) {

                   return {
                       results: data
                   };
               },
               cache: true
           }
       });



       $('#cap_9').select2({
           width: '432px',
           ajax: {
               url: '{{ route('event.get_athletes') }}',
               dataType: 'json',
               delay: 250,
               processResults: function (data) {

                   return {
                       results: data
                   };
               },
               cache: true
           }
       });
       $('#cap_10').select2({
           width: '432px',
           ajax: {
               url: '{{ route('event.get_athletes') }}',
               dataType: 'json',
               delay: 250,
               processResults: function (data) {

                   return {
                       results: data
                   };
               },
               cache: true
           }
       });
</script>
@endsection

