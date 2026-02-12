@extends('master_front')

@section('title','')

@section('css_js_up')


<style type="text/css">

.iframe_video {
    margin: auto;
    width: 100% !important;
}
		@media only screen and (max-width: 1170px) {
			.iframe_video{
					width:100% !important;
					
				}
			}
		 .main-slider .slick-slide{
		     opacity: 0;
		 }
		 .main-slider .slick-slide.slick-active{
		     opacity: 1;
		 }
	.iframe_video{
					margin: auto;
				}
 .ss_bcontact_ff b p {
    margin: 0px;
}
	.event_video_gallery .slick-slide{
   //	float:none;
	text-align:center;
	}
      .event_a_p p {
          background: #ffffff;
          padding: 10px;
          font-weight: 700;
          font-size: 15px;
      }

      .event_schedule {
		  background: url("{{url('/')}}/{{$data['event_schedule_image']}}") no-repeat center;
		  background-size: 100% 100%;
      }

      .event_result_list_bottom .slick-prev, .event_result_list_bottom .slick-next{
        width: 130px;
    height: 100%;
      }
      .event_result_list_bottom .slick-prev{
        left: -17%;
      }
        .event_result_list_bottom .slick-next{
        right: -17%;
      }
     .event_result_list_bottom .slick-list{
      max-height: 206px;
      overflow: hidden;
     }
     .event_result_list_bottom .slick-slide img {
margin: 10px;
 transition: all 300ms ease;
 }

.event_result_list_bottom .slick-slide.slick-center img{
   margin: 0;
	
   /*transform: scale(1.15);*/

}
#rs_slidr {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    margin: 0;
}
#rs_slidr .slick-prev {
    left: -14px !important;
}
#rs_slidr .slick-next {
    right: -14px !important;
}
#rs_slidr .slick-prev, #rs_slidr .slick-next {
    font-size: 0;
    line-height: 0;
    position: absolute;
    top: 50%;
    display: block;
    width: 20px;
    height: 20px;
    padding: 0;
    -webkit-transform: translate(0, -50%);
    -ms-transform: translate(0, -50%);
    transform: translate(0, -50%);
    cursor: pointer;
    color: transparent;
    border: none;
    outline: none;
    background: transparent;
}
#rs_slidr .slick-prev:before, #rs_slidr .slick-next:before{
        color: #fff;
}

.event_result_list_bottom .slick-prev:before, .event_result_list_bottom .slick-next:before{
  font-size: 47px;
}
        .main-slider-thumb .item.youtube{
            position: relative;
        }
        .main-slider-thumb .item.youtube .iframe_video
        {
            width: 100% !important;
            height: 100px !important;
        }
        .akta-class{
            position: absolute;
            top: 0px;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 111;
        }
        .margin-right{
            margin-right: -15px;
        }
        .main-slider-thumb .slick-list{
            padding: 0px !important;
        }
        .main-slider-thumb .iframe_video{
            width:100% !important;
        }
        .event_result_list_bottom{
            max-width: 788px!important;
        }
        
        .pr_event_result_list_bottom {
    position: absolute;
    left: 0;
    right: 0;
    text-align: center;
    margin: 0 auto;
    top: 35%;
}

    .slider {
        width: 50%;
        margin: 100px auto;
    }

    .slick-slide {
      margin: 0px 20px;
    }

    .slick-slide img {
      width: 100%;
    }

    .slick-prev:before,
    .slick-next:before {
      color: black;
    }


    .slick-slide {
      transition: all ease-in-out .3s;
      opacity: .2;
    }
    
    .slick-active {
      opacity: .5;
    }

    .slick-current {
      opacity: 1;
    }
  </style>
@endsection



@section('main_content')

    <script src='https://www.google.com/recaptcha/api.js'></script>
<!-- event banner -->
<?php if($data['banner_image_status'] == 1){ ?>

<section class="event_top_reg_banner">
  <div class="event_banner_image">
    <img data-src="{{ url($data['event_banner_image']) }}" class="img-fluid lazyload" width="100%">
  </div>
  <div class="event_banner_button">
    
    <?php if($data['button_show'] == 1  ){ ?>

      <a href="{{$data['registration_link']}}" target="_blank" class="btn" style="color: <?= $data['button_text_color']; ?>!important"><?= $data['registration_button_text']; ?></a>

    <?php } ?>
    <?php if($data['button_show'] == 0){  ?>
      <a href="{{$data['registration_link']}}" target="_blank" class="btn" style="color: <?= $data['button_text_color']; ?>!important"><?= $data['result_button_text']; ?></a>
    <?php  } ?>
    
    
  </div>
</section>

<?php } ?>

<?php if($data['coursemap_status'] == 1){ ?>
@if(!empty($data['event_coursemap_image']))
<!--RACE COURCE  -->
<section class="event_race_course_banner" style="padding:30px 0px 0px 0px;">
  <h3 class="ss_title">RACE COURSE</h3>
  <div class="event_race_course_banner_image">
	  <center><img data-src="{{ url($data['event_coursemap_image']) }}" class="img-fluid lazyload" width="100%"></center>
  </div> 
</section>
@endif
<!-- awards and prizes -->
<?php } ?>


@if(count($AwardsPrize) != 0 && $data['award_prize_show'] == 1 )

<section class="event_a_p" style="margin-top: -30px;">
  <div class="container">
    <h3 class="ss_title">awards and prizes</h3>
    <?php foreach ($AwardsPrize as $key => $value) { ?>
      <div class="row">
        <div class="col-md-6"> 
          <p><?= $value['title']; ?></p>
        </div>
        <div class="col-md-6"> 
          <p><?= $value['details']; ?></p>
        </div>
      </div>
    <?php } ?>
  </div>
  
</section>

@endif

@if( $data['event_schedule_status'] == 1 && $event_location !=null)
<!-- SCHEDULE -->
<h3 class="ss_title" style="margin-top:46px">SCHEDULE</h3>
<section class="event_schedule">


 <div class="container" style="padding: 30px 0px 0px;">
  <div class="schedule_table table-responsive">
    <table class="table" >
      <thead>

        <tr>
		  @if($schedule_header!=null)	
		  <th class="reg" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header->event_schedule!=null)     {{$schedule_header->event_schedule}} @else Event Shedule @endif</th>
          <th class="reg" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header->online_registration!=null)     {{$schedule_header->online_registration}} @else Online Registration @endif</th>
          <th class="sta-km" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header->cash_payment!=null)     {{$schedule_header->cash_payment}} @else Cash Payments @endif</th>
          <th class="sta-km" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header->bib!=null) {{$schedule_header->bib}} @else BIB-Pick Up @endif</th>
          <th class="sta-kmrun" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header->start_event!=null) {{$schedule_header->start_event}} @else Start of the Event @endif</th>
          <th class="awd-cer" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header->award_ceremony!=null) {{$schedule_header->award_ceremony}} @else Awards Ceremony @endif</th>
		  @else
          <th class="reg" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">Event Shedule</th>
          <th class="reg" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">Online Registration</th>
          <th class="sta-km" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">Cash Payments</th>
          <th class="sta-km" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">BIB-Pick Up</th>
          <th class="sta-kmrun" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">Start of the Event</th>
          <th class="awd-cer" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">Awards Ceremony</th>
		  @endif	
        </tr>

      </thead>
      <tbody>
        <tr>
          @if($event_date !='')
          <td class="lg-cl" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;"> @if($schedule_header!=null) @if($schedule_header->date!=null) {{$schedule_header->date}} @else Date @endif @else Date @endif</td>
          <td class="lg-cl" >{{ $event_date['online_registration'] }}</td>
          <td class="lg-cl">{{ $event_date['cash_payment_bib'] }}</td>
          <td class="lg-cl">{{ $event_date['bib'] }}</td>
          <td class="lg-cl">{{ $event_date['start_of_event'] }}</td>
          <td class="lg-cl">{{ $event_date['award_ceremony'] }}</td>
        </tr>
        <tr>
          <td class="ev-sch" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header!=null) @if($schedule_header->week!=null) {{$schedule_header->week}} @else Week Days @endif @else Week Days @endif</td>
          <td class="ev-sch">{{ $week_days['online_registration'] }}</td>
          <td class="ev-sch">{{ $week_days['cash_payment_bib'] }}</td>
          <td class="lg-cl">{{ $week_days['bib'] }}</td>
          <td class="ev-sch">{{ $week_days['start_of_event'] }}</td>
          <td class="ev-sch">{{ $week_days['award_ceremony'] }}</td>
        </tr>
        <tr>
          <td class="ev-sch" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header!=null) @if($schedule_header->time!=null) {{$schedule_header->time}} @else Time @endif @else Time @endif</td>
          <td class="ev-sch">{{ $event_time['online_registration'] }}</td>
          <td class="ev-sch">{{ $event_time['cash_payment_bib'] }}</td>
          <td class="lg-cl">{{ $event_time['bib'] }}</td>
          <td class="ev-sch">{{ $event_time['start_of_event'] }}</td>
          <td class="ev-sch">{{ $event_time['award_ceremony'] }}</td>
        </tr>
        <tr>
          <td class="ev-sch" style="@if($data['table_header_bg_color']!=null)background-color:{{$data['table_header_bg_color']}}; @else background-color:#6495ED; @endif color:white;">@if($schedule_header!=null) @if($schedule_header->location!=null) {{$schedule_header->location}} @else Location @endif @else Location @endif</td>

          {{-- <td class="ev-sch">{{ $event_location['online_registration'] }}</td> --}}
          <td class="ev-sch">
            <a href="{{ $data['registration_link'] }}" target="_blank" class="btn" style="color: <?= $data['button_text_color']; ?>!important">
              {{ $event_location['online_registration'] }}
            </a>
          </td>
          <td class="ev-sch">{{ $event_location['cash_payment_bib'] }}</td>
          <td class="lg-cl">{{ $event_location['bib'] }}</td>
          <td class="ev-sch">{{ $event_location['start_of_event'] }}</td>
          <td class="ev-sch">{{ $event_location['award_ceremony'] }}</td>
          @endif
        </tr>
      </tbody>
    </table>
  </div>
  <div class="sec-content">

    <h4 @if($data['schedule_text_color'] !='' ) style="color: <?= $data['schedule_text_color'] ?>" @endif @if($data['schedule_text_color'] =='' ) style="color: #000000" @endif > Online Registration and Store Payment </h4>

    <p @if($data['schedule_text_color'] !='' ) style="color: <?= $data['schedule_text_color'] ?>" @endif @if($data['schedule_text_color'] =='' ) style="color: #000000" @endif> <?= $event_location['registration_payment']; ?></p>

    <h4 @if($data['schedule_text_color'] !='' ) style="color: <?= $data['schedule_text_color'] ?>" @endif @if($data['schedule_text_color'] =='' ) style="color: #000000" @endif>Bib-Number Confirmation </h4>
    <p @if($data['schedule_text_color'] !='' ) style="color: <?= $data['schedule_text_color'] ?>" @endif @if($data['schedule_text_color'] =='' ) style="color: #000000" @endif><?= $event_location['bib_no_confirmation']; ?></p>
  </div>
  
</div>


</section>
@endif

<!-- race records -->

<?php if($data['race_records_status'] == 1){ ?>

@if(!empty($data['race_records']))

<section class="event_race_course_banner" style="padding:30px 0px 0px 0px;">
  <h3 class="ss_title">Adult race records</h3>
  <div class="event_race_course_banner_image">
	  <center><img data-src="{{ url($data['race_records']) }}" class="img-fluid lazyload" width="100%"> </center>
  </div> 
</section>

@endif

<!-- gallery -->

<?php } ?>



<!-- race records -->

<?php if($data['youth_race_records_status'] == 1){ ?>

@if(!empty($data['youth_race_records']))

<section class="event_race_course_banner" style="padding:30px 0px 0px 0px;">
  <h3 class="ss_title">Kids & Youth race records</h3>
  <div class="event_race_course_banner_image">
	  <center><img data-src="{{ url($data['youth_race_records']) }}" class="img-fluid lazyload" width="100%"> </center>
  </div> 
</section>

@endif

<!-- gallery -->

<?php } ?>






<!-- race records -->

<?php if($data['ky_race_record_status'] == 1){ ?>

@if(!empty($data['kids_youth_race_records']))

<section class="event_race_course_banner" style="padding:30px 0px 0px 0px;">
  <h3 class="ss_title">Kids/Youth Race Records</h3>
  <div class="event_race_course_banner_image">
	  <center><img data-src="{{ url($data['kids_youth_race_records']) }}" class="img-fluid lazyload" width="100%"> </center>
  </div> 
</section>

@endif

<!-- gallery -->

<?php } ?>


<?php if($data['winners_image_status'] == 1){ ?>
    @if(!empty($data['event_winners_image']))
        <!--RACE COURCE  -->
        <section class="event_race_course_banner" style="padding:30px 0px 0px 0px;">
            <h3 class="ss_title">Event Winners</h3>
            <div class="event_race_course_banner_image">
                <center><img data-src="{{ url($data['event_winners_image']) }}" class="img-fluid lazyload" width="100%"></center>
            </div>
        </section>
    @endif

    <?php } ?>

<?php if($data['event_gallery_status'] == 1){ ?>

@if(count($gallery) !=0)

<section class="events_gallery" style="padding:30px 0px 0px 0px;">
  <div class="container">
   <h3 class="ss_title">gallery</h3>
   <div class="event_gallery_list">
     <div class="event_gallery_large">

      <?php foreach ($gallery as $key => $value) { ?>
           <img data-src="{{ url($value['image']) }}"  class="lazyload" width="100%">
    <?php } ?>

    </div>
    <div class="event_gallery_small">
      <?php foreach ($gallery as $key => $value) { ?>
           <img data-src="{{ url($value['image']) }}" class="lazyload" width="100%">
    <?php } ?>
    </div>
  </div>
</div>
</section>

@endif

<!-- video -->
<!-- 
<section class="event_video_gallery">
  <div class="container">
    <h3 class="ss_title">Video</h3>
    <div id="event_video_gallery">
     <div>
      <div class="video-wrapper">
        <iframe  src="https://www.youtube.com/embed/oICIHrDF_bE?controls=1">
        </iframe>

      </div>
    </div>
    <div>
      <div class="video-wrapper">
        <iframe src="https://www.youtube.com/embed/hePYQfjXhpU?controls=1">
        </iframe>

      </div>
    </div> 
    <div>
      <div class="video-wrapper">
        <iframe  src="https://www.youtube.com/embed/ufo97Tkn8jY?controls=1">
        </iframe>

      </div>
    </div>
  </div>
</div> 
</section>
-->

<?php  } ?>

<?php if($data['event_movies_status'] == 1){ ?>

@if(count($video) != 0)

    <section  class="event_video_gallery" style="padding:30px 0px 0px 0px;">
        <div class="container">
            <h3 class="ss_title">Videos</h3>
            <div class="row">
                <div class="col-md-9">
                    <div class="main-slider">
                        <?php foreach ($video as $key => $value) { ?>
                        <?php if ($value['movies'] ==null) {?>

                        <div class="item youtube">
                            <?= $value['youtube_link']; ?>
                        </div>
                        <?php }else{?>
                        <video  controls>
                            <source src="{{url('/'.$value['movies'])}}" type="video/mp4">
                            <source src="movie.ogg" type="video/ogg">
                        </video>
                        <?php } ?>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="main-slider-thumb">
                        <?php foreach ($video as $key => $value) { ?>

                        <?php if ($value['movies'] ==null) {?>

                        <div class="item youtube">
                            <?= $value['youtube_link']; ?>
                            <div class="akta-class"></div>
                        </div>
                        <?php }else{?>
                        <video  controls>
                            <source src="{{url('/'.$value['movies'])}}" type="video/mp4">
                            <source src="movie.ogg" type="video/ogg">
                        </video>
                        <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
<!-- result -->
<?php } ?>

<?php if($data['past_events_status'] == 1){ ?>
@if(count($past_event) !=0 )
<section class="event_result" style="padding:30px 0px 0px 0px;">
 <h3 class="ss_title">results</h3>

 <div class="event_result_list">
  <div class="event_result_list_top">

    <?php foreach ($past_event as $key => $value) { ?>
    <img data-src="@if(!empty($value->background_image)){{ url('/'.$value->background_image)}}@else {{ url('/result_bg_image/past-result-default.jpg')}} @endif"  class="img-fluid lazyload" width="100%">
   <?php } ?>
    
  </div>
  
  @if(count($past_event) > 2 )
    <section class="regular slider" id="rs_slidr">
  <?php foreach ($past_event as $key => $value) { ?>
    <div>
    <a href="{{$value->result_link}}" target="_blank">
      <img  data-src="{{ url($value->image) }}"  class="lazyload">
    </a>
    </div>
     <?php } ?>
    
  </section>
 
     
  </div>
  
  @else
    <div class="pr_event_result_list_bottom">
    <?php foreach ($past_event as $key => $value) { ?>
    <a href="{{$value->result_link}}" target="_blank">
      <img  data-src="{{ url($value->image) }}"  class="lazyload">
    </a>
     <?php } ?>
  </div>
  
  @endif
  

  
  
</div>
</section>


@endif

<?php } ?>



<!-- contact form -->

<section class="event_contact">
  <div class="container">
   <h3 class="ss_title margin-right">CONTACT US</h3>
   <div class="row">
    <div class="col-md-6 ss_bcontact_ff">
      <h4 class="ss_sub_title text-left"><span>Contact Us</span></h4>
      <form name="myform_add_2" action="{{url('/send_contract')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">

       @csrf
        <!--Grid row-->
        <div class="row">

          <!--Grid column-->
          <div class="col-md-12">
            <div class="md-form mb-0">
              <input type="text" class="form-control" name="full_name" >
              <label for="name" class="">Your Name</label>
              <b><p id="full_name" style="color: red;"></p></b>
            </div>
          </div>
          <!--Grid column-->

          <!--Grid column-->
          <div class="col-md-12">
            <div class="md-form mb-0">
              <input type="email" class="form-control" name="email">
              <label for="email" class="">Your Email</label>
              <b><p id="email" style="color: red;"></p></b>
            </div>
          </div>
          <!--Grid column-->
        </div>
        <!--Grid row-->
           <div class="row">
               <div class="col-md-12 contact-field">
                   <div class="md-form mb-0">
                       <input type="number" class="form-control" name="phone" >
                       <label for="phone" class="">Phone</label>
                       <b><p id="phone" style="color: red;"></p></b>
                   </div>
               </div>
           </div>
        <!--Grid row-->
        <div class="row">
          <div class="col-md-12">
            <div class="md-form mb-0">
              <input type="text" class="form-control" name="subject" >
              <label for="subject" class="">Subject</label>
              <b><p id="subject" style="color: red;"></p></b>
            </div>
          </div>
        </div>
        <!--Grid row-->

        <!--Grid row-->
        <div class="row">

          <!--Grid column-->
          <div class="col-md-12">

            <div class="md-form">
              <textarea type="text" id="message" name="message" rows="2" class="form-control md-textarea"></textarea>
              <label for="message">Your Message</label>
              <b><p id="message2" style="color: red;"></p></b>
            </div>

          </div>
        </div>
           <div class="g-recaptcha"
                data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}">
           </div>
        <!--Grid row-->
        <div class="text-center text-md-left" style="margin:15px 0px;">
          <button class="btn">Send</button>
        </div>
      </form>

    </div>

    
    <div class="col-md-6">
      <div class="contact_map">
        @if($locations != null && $data['event_location_show'] == 1)
        
        <iframe src="https://maps.google.com/maps?q=<?= $locations['latitude']; ?>,<?= $locations['longitude']; ?>&hl=en&z=14&amp;output=embed" width="600" height="500" frameborder="0" style="border:0;" allowfullscreen=""></iframe>

        <div class="info_contact">
          <div class="address">
            <h4>ADDRESS</h4>
            <p><?= $locations['address_first']; ?></p>
          </div>
          <div class="contact">
            <h4>CONTACT</h4>
            <p><?= $locations['contract_two']; ?> </p>
            <p><?= $locations['contract_three']; ?></p>
            <p><?= $locations['contract_one']; ?></p>
          </div>
        </div>

         @endif
      </div>
    </div>
  </div>
</div>
</section>


@endsection

@section('css_js_down')

<script>
    function validateForm_update() {
      var x = document.forms["myform_add_2"]["full_name"].value;
      var y = document.forms["myform_add_2"]["email"].value;
      var z = document.forms["myform_add_2"]["subject"].value;
      var xy = document.forms["myform_add_2"]["message"].value;

      if (x == "") {
        document.getElementById("full_name").innerHTML = "Name Can not be empty!";
        return false;
      }if (y == "") {
        document.getElementById("email").innerHTML = "Email Can not be empty!";
        return false;
      }if (z == "") {
        document.getElementById("subject").innerHTML = "Subject Can not be empty!";
        return false;
      }if (xy == "") {
        document.getElementById("message2").innerHTML = "Message Can not be empty!";
        return false;
      }
    }
</script>

@endsection