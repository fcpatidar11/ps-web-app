@extends('master_front')

@section('title','')

@section('css_js_up')

    <link rel="stylesheet" type="text/css" href="{{asset('/assets\front\assets\css')}}/jquery.fancybox.min.css">
    <style type="text/css">
	.ss_col{
			min-width:150px;
		}
        @media only screen and (max-width: 1170px) {
            .iframe_video{
                width:100% !important;

            }
        }
        .iframe_video{
            margin: auto;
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
            background: url("{{url('/')}}/assets/img/{{$record['event_record_img']}}") no-repeat center;
            background-size: 100% 100%;
        }
        @if($record['event_winner_img'] != '')
        .event_winner {
            background: url("{{url('/')}}/assets/img/{{$record['event_winner_img']}}") no-repeat center;
            background-size: 100% 100%;
        }
        @endif
        .event_result_list_bottom .slick-prev, .event_result_list_bottom .slick-next{
            width: 130px;
            height: 100%;
        }
        .event_result_list_bottom .slick-prev{
            left: 0;
        }
        .event_result_list_bottom .slick-next{
            right: 0;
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
        .event_result_list_bottom .slick-prev:before, .event_result_list_bottom .slick-next:before{
            font-size: 0;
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
        .margin-top{
            margin-top: 20px;
        }
        .winner-name{
            text-align: center;
            text-align: center;
            background: #fff;
            padding: 10px;
            font-size: 16px;
            border-bottom: 1px solid #ff6027;
        }
        .event_race_course_banner{
            padding: 0px;
        }
    .records-hover-icon{
        position: absolute;
        bottom: 20px;
        right: 26px;
        background: rgba(118, 118, 118, .6);
        padding: 4px 8px;
        color: #ff6027;
        font-size: 15px;
    }
    </style>

@endsection



@section('main_content')


    <!-- event banner -->
    <?php if(!empty($record['banner_img'])){ ?>
    <section class="event_top_reg_banner">
        <div class="event_banner_image">
            <img data-src="{{ url('assets/img/'.$record['banner_img']) }}" class="img-fluid lazyload" width="100%">
        </div>
        <div class="event_banner_button">

        </div>
    </section>

    <?php } ?>

    @if(!empty($record['national_record_img']))
        <!--RACE COURCE  -->
        <section class="event_race_course_banner">
            <h3 class="ss_title margin-top">NATIONAL RECORDS</h3>
            <div class="event_race_course_banner_image">
                <center><img data-src="{{ url('assets/img/'.$record['national_record_img']) }}" class="img-fluid lazyload" width="100%"></center>
            </div>
        </section>
    @endif

    @if($record['event_records_status'] == 1)
        <!-- SCHEDULE -->
        <h3 class="ss_title margin-top">EVENT RECORDS</h3>
        <section class="event_schedule">


            <div class="container" style="padding: 30px 0px 0px;">
                <div class="schedule_table">

                    <?php
                    $event_records = json_decode($record['event_records']);
                    $rows = array();
                    $rows[0] =1;
                    $rows[1] =2;
                    $rows[2] =3;
                    $rows[3] =4;
                    $rows[4] =5;
                    $rows[5] =6;
                    $rows[6] =7;
                    ?>
                    @php
                        $i = 0;
                        $check = 0;
                    @endphp
                    @for($f = 0;$f<count($rows);$f++)
                        @php
                            $column = 0;
                        @endphp
                        @for($d =0;$d<4;$d++)
                            @if(empty($event_records[$check]->file_name))
                                @php
                                    $column++;
                                @endphp
                            @endif
                            @php
                                $check++;
                            @endphp
                        @endfor
                        <div class="row " style="<?php if($column == 4) echo 'display:none;' ;?>">
                            @for($j =0;$j<4;$j++)
                                <div class="col-md-3">
                                    <div class="honme_jersy_list_item" style="background: none;text-align: center;">
                                        @if(!empty($event_records[$i]->file_name))
                                            <a href="@if(!empty($event_records[$i]->file_name)) {{url('/assets/img/'.$event_records[$i]->file_name)}} @endif @if(empty($event_records[$i]->file_name)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" data-fancybox="gallery" data-caption="">
                                            <img data-src=" @if(!empty($event_records[$i]->file_name)) {{url('/assets/img/'.$event_records[$i]->file_name)}} @endif @if(empty($event_records[$i]->file_name)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload @if(!empty($event_records[$i]->file_name)) details @endif ">
                                            <span class="records-hover-icon"><i class="fa fa-eye"></i></span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                @php
                                    $i++;
                                @endphp
                            @endfor
                        </div>
                    @endfor
                    {{--<div class="row">--}}
                        {{--@foreach($event_records as $event_record)--}}
                            {{--<div class="col-md-3">--}}
                                {{--<div class="honme_jersy_list_item" style="background: none;text-align: center;">--}}
                                    {{--<a href="@if(!empty($event_record->file_name)) {{url('/assets/img/'.$event_record->file_name)}} @endif @if(empty($event_record->file_name)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" data-fancybox="gallery" data-caption="">--}}
                                        {{--<img src=" @if(!empty($event_record->file_name)) {{url('/assets/img/'.$event_record->file_name)}} @endif @if(empty($event_record->file_name)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid @if(!empty($event_record->file_name)) details @endif ">--}}
                                        {{--<span class="hover-icon"><i class="fa fa-eye"></i></span>--}}
                                    {{--</a>--}}
                                {{--</div>--}}
                            {{--</div>--}}
                        {{--@endforeach--}}
                    {{--</div>--}}
                </div>
            </div>


        </section>
    @endif
    @if($record['event_winners_status'] == 1)
        <!-- SCHEDULE -->
        <h3 class="ss_title margin-top">EVENT WINNERS</h3>
        <section class="event_winner">


            <div class="container" style="padding: 30px 0px 0px;">
                <div class="schedule_table">

                    <?php
                    $event_winners = json_decode($record['event_winner']);
                    $rows = array();
                    $rows[0] =1;
                    $rows[1] =2;
                    $rows[2] =3;
                    $rows[3] =4;
                    $rows[4] =5;
                    $rows[5] =6;
                    $rows[6] =7;
                    ?>
                    @php
                        $i = 0;
                        $check = 0;
                    @endphp
                    @for($f = 0;$f<count($rows);$f++)
                        @php
                            $column = 0;
                        @endphp
                        @for($d =0;$d<4;$d++)
                            @if(empty($event_winners[$check]->file_name))
                                @php
                                    $column++;
                                @endphp
                            @endif
                            @php
                                $check++;
                            @endphp
                        @endfor
                        <div class="row " style="<?php if($column == 4) echo 'display:none;' ;?>">
                            @for($j =0;$j<4;$j++)
                                <div class="col-md-3">
                                    <div class="honme_jersy_list_item" style="background: none;text-align: center;">
                                        @if(!empty($event_winners[$i]->file_name))
                                            <a href="@if(!empty($event_winners[$i]->file_name)) {{url('/assets/img/'.$event_winners[$i]->file_name)}} @endif @if(empty($event_winners[$i]->file_name)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" data-fancybox="gallery" data-caption="">
                                            <img data-src=" @if(!empty($event_winners[$i]->file_name)) {{url('/assets/img/'.$event_winners[$i]->file_name)}} @endif @if(empty($event_winners[$i]->file_name)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload @if(!empty($event_winners[$i]->file_name)) details @endif ">
                                            <span class="records-hover-icon"><i class="fa fa-eye"></i></span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                @php
                                    $i++;
                                @endphp
                            @endfor
                        </div>
                    @endfor
                    {{--<div class="row">--}}
                        {{--@foreach($event_winners as $event_winner)--}}
                            {{--<div class="col-md-3">--}}
                                {{--<div class="honme_jersy_list_item" style="background: none;text-align: center;">--}}
                                    {{--<a href="@if(!empty($event_winner->file_name)) {{url('/assets/img/'.$event_winner->file_name)}} @endif @if(empty($event_winner->file_name)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" data-fancybox="gallery" data-caption="">--}}
                                        {{--<img src=" @if(!empty($event_winner->file_name)) {{url('/assets/img/'.$event_winner->file_name)}} @endif @if(empty($event_winner->file_name)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid @if(!empty($event_winner->file_name)) details @endif ">--}}
                                        {{--<span class="hover-icon"><i class="fa fa-eye"></i></span>--}}
                                    {{--</a>--}}

                                {{--</div>--}}
                            {{--</div>--}}
                        {{--@endforeach--}}
                    {{--</div>--}}
                </div>
            </div>


        </section>
    @endif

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
    <script src="{{asset('/assets\front\assets\js')}}/jquery.fancybox.min.js"></script>
    <script>
        $('.event_schedule [data-fancybox="gallery"]').fancybox({
            closeExisting: false,
            infobar: true,
            buttons: [
                "close"
            ],
            protect: true,
            preload: true
        });
        $('.event_winner [data-fancybox="gallery"]').fancybox({
            closeExisting: false,
            infobar: true,
            buttons: [
                "close"
            ],
            protect: true,
            preload: true
        });
    </script>

@endsection
