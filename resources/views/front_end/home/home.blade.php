@extends('master_front')

@section('title','')

@section('css_js_up')

    <style>
        .newsfed_margin{
            margin: 56px;
        }

        .card-image{
            min-height: 532px;
        }
        .social_media_icon{
            width: 60px;
        }
        .like_comment{
            display: inline-flex;
            padding: 0 15px;
        }
        .slick-initialized .slick-slide {
            display: block;
            margin-top: -6px;
        }
        a {
            color: #e8b33b;
            text-decoration: none;
            background-color: transparent;
        }
        .winersoftheday_home_list_left {
            padding: 6px 35px;
        }
        .event_banner_list1 li:nth-child(1){
            position: absolute;
            top: 30%;
            left: 5%;
        }
        .event_banner_list1 li:nth-child(2){
            position: absolute;
            bottom: 20%;
            left: 30%;
        }
        .event_banner_list1 li:nth-child(3){
            position: absolute;
            bottom: 20%;
            right: 30%;
        }
        .event_banner_list1 li:nth-child(4){
            position: absolute;
            top: 30%;
            right: 5%;
        }
        .fb_mobile{
            display:none;
        }
        @media only screen and (max-width: 499px) {
            .fb_mobile{
                display:block;
                margin: auto;
            }
            .fb_desktop{
                display:none;
            }
        }

        .big_image_section{
            padding: 60px 0;
        }

        div.ex3 {
            width: 234px;
            height: 170px;
            overflow: auto;
            font-weight: normal;
            line-height: 1.38;
            padding: 1px 0;
        }

        .winersoftheday_home .ss_title{
         margin-bottom: 0px;
        }
        .winersoftheday_home .ss_sub_title{
            margin: 0px;
            margin-bottom: 10px;
        }
        .honme_jersy_list{
            padding: 0px;
        }
        .honme_jersy_win_list{
            margin: 0px;
        }
        .home_jersy_btn{
            padding-bottom: 10px;
        }

        .honme_jersy_win_list .honme_jersy_list_item .player_name {
        margin-bottom: 0;
        position: absolute;
        left: 5px;
        right: 5px;
        bottom: -25px;
        border-bottom: 1px solid #ff6027;
        background: #fdfdfe;
        box-shadow: 13px 0 62px 0 rgba(0,0,0,.08);
        padding: 10px 5px 7px 5px;
        font-size: 12px;
        text-align: center;
        line-height: 14px;
        font-weight: 600;
        }

</style>


@endsection



@section('main_content')


<input type="hidden" id="abcd" value="0">


<section id="homebanner">
  <div class="homebanner_list" style="display:none;">
    <?php  $i=0; for ($j=0; $j < ceil(count ($comming_event)/4 ) ; $j++) {  ?>
      <div>
        <img class="lazyload" data-src="{{url('/'.$home_banner['value'])}}">
        <div class="event_banner_list1">
          <ul>
            <?php if (!empty($comming_event)) {
            $b = $i; 
             ?>
                <?php for ($i=$b; $i <$b+4 ; $i++) { ?>
                <li>
                  <?php if (!empty($comming_event[$i])) { ?>
                    <div class="evlog"><a href="{{url('/events/'.preg_replace('/\s+/', '-', $comming_event[$i]['event_name']))}}"><img class="lazyload" data-src="{{url('/'.$comming_event[$i]['slider_event_logo'])}}" ></a></div>
                    <div class="evtext"><a href="{{url('/events/'.preg_replace('/\s+/', '-', $comming_event[$i]['event_name']) )}}"> <?= date('M d, Y', strtotime($comming_event[$i]['event_date'])); ?> </a></div>
                  <?php } ?>
                </li>
                <?php } $b=$i; ?>
            <?php } ?>
          </ul>
        </div>
      </div>
    <?php } ?>


  </div>
</section>



@if($status['value'] == 1)
@if(count($distance_wise_athlete)>0)
<section class="winersoftheday_home destop">
  <div class="container">

      <h3 class="ss_title">WINNERS OF THE WEEK</h3>

    @foreach($distance_wise_athlete as $d)  
      <h4 class="ss_sub_title"><span>{{$d[0]->distance}} KM Run</span></h4>
       <div class="winersoftheday_home_list10km">
        

       @foreach($d as $value)
          <div class="winersoftheday_home_list_content">
            <div class="winersoftheday_home_list_left">
              <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value->event['event_name']))}}">
                <h3>{{$value->event['event_name']}}</h3>
                <p>{{$value->athlete['athlete_name']}}</p> 
                <p>{{$value->time}}</p> 
          
              </a> 
            </div>
            <div class="winersoftheday_home_list_img">
              <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name ) ) ) ) }}"><img data-src="@if($value->athlete['image']!=null) {{$value->athlete['image']}} @else {{asset('athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload"></a>

            </div>
          </div>
   @endforeach
    </div>
@endforeach
  </div>
</section>
<section class="winersoftheday_home mobile">
  <div class="container">

      <h3 class="ss_title">WINNERS OF THE WEEK</h3>

    @foreach($distance_wise_athlete as $d)  
      <h4 class="ss_sub_title"><span>{{$d[0]->distance}} KM Run</span></h4>
       <div class="winersoftheday_home_list10k">
        

       @foreach($d as $value)
          <div class="winersoftheday_home_list_content">
            <div class="winersoftheday_home_list_left">
              <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value->event['event_name']))}}">
                <h3>{{$value->event['event_name']}}</h3>
                <p>{{$value->athlete['athlete_name']}}</p> 
                <p>{{$value->time}}</p> 
          
              </a> 
            </div>
            <div class="winersoftheday_home_list_img">
              <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name ) ) ) )  }}"><img data-src="@if($value->athlete['image']!=null) {{$value->athlete['image']}} @else {{asset('athlete_image/J.J.-Redick-1.png')}}   @endif" class="img-fluid lazyload"></a>
            </div>
          </div>
   @endforeach
    </div>
@endforeach
  </div>
</section>
@endif
@endif

@if($jersey_pic['status'] == 1 )

<section class="home_jersy desktop">
  <div class="container">
   <h3 class="ss_title" style="margin-top: 18px">JERSEY WEARERS</h3>
   <div class="honme_jersy_list" >
     <div class="row">
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['orange_male'])}}" class="img-fluid lazyload"></div>
      </div>
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['orange_female'])}}" class="img-fluid lazyload"></div>
      </div>
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['blue_male'])}}" class="img-fluid lazyload"></div>
      </div>
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['blue_female'])}}" class="img-fluid lazyload"></div>
      </div>
         @if($jersey_pic['red_male'] != '' && $jersey['red_male'] != '')
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['red_male'])}}" class="img-fluid lazyload"></div>
      </div>
         @endif
         @if($jersey_pic['red_female'] != '' && $jersey['red_female'] != '')
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['red_female'])}}" class="img-fluid lazyload"></div>
      </div>
         @endif
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['white_male'])}}" class="img-fluid lazyload"></div>
      </div>
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['white_female'])}}" class="img-fluid lazyload"></div>
      </div>


      @if($jersey_pic['yellow_male'] != '' && $jersey['yellow_male'] != '')
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['yellow_male'])}}" class="img-fluid lazyload"></div>
      </div>
         @endif
         @if($jersey_pic['yellow_female'] != '' && $jersey['yellow_female'] != '')
      <div class="col">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['yellow_female'])}}" class="img-fluid lazyload"></div>
      </div>
         @endif



    </div>
  </div>

  <div class="honme_jersy_win_list">
   <div class="row">
      <div class="col">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['orange_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $jersey['orange_male'] )) }}">
          <img data-src=" @if(!empty($male_orange['image'])) {{url('/'.$male_orange['image'])}} @endif @if(empty($male_orange['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#ff6027;"> <?php if ($jersey['orange_male'] !=null) { 
            echo $jersey['orange_male'];
          } ?>   </p>
          </a>
          <?php  } ?>
        </div>
      </div>
      <div class="col">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['orange_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $jersey['orange_female'] )) }}">
          <img data-src=" @if(!empty($female_orange['image'])) {{url('/'.$female_orange['image'])}} @endif @if(empty($female_orange['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#ff6027;"> <?php if ($jersey['orange_male'] !=null) { 
            echo $jersey['orange_female'];
          } ?> </p>
          </a>
          <?php  } ?>
        </div>
      </div>
      <div class="col">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['blue_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $jersey['blue_male']  )) }}">
          <img data-src="@if(!empty($male_blue['image'])) {{url('/'.$male_blue['image'])}} @endif @if(empty($male_blue['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#114493;"> <?php if ($jersey['blue_male'] !=null) {
            echo $jersey['blue_male'];
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
      <div class="col">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['blue_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $jersey['blue_female']  )) }}">
          <img data-src="@if(!empty($female_blue['image'])) {{url('/'.$female_blue['image'])}} @endif @if(empty($female_blue['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#114493;"> <?php if ($jersey['blue_female'] !=null) {
            echo $jersey['blue_female'] ;
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>

       @if($jersey_pic['red_male'] != '' && $jersey['red_male'] != '')
      <div class="col">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['red_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $jersey['red_male']  )) }}">
          <img data-src="@if(!empty($male_red['image'])) {{url('/'.$male_red['image'])}} @endif @if(empty($male_red['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#eb0a0a;"> <?php if ($jersey['red_male'] !=null) {
            echo $jersey['red_male'];
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
       @endif
       @if($jersey_pic['red_female'] != '' && $jersey['red_female'] != '')
      <div class="col">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['red_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $jersey['red_female']  )) }}">
          <img data-src="@if(!empty($female_red['image'])) {{url('/'.$female_red['image'])}} @endif @if(empty($female_red['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#eb0a0a;"> <?php if ($jersey['red_female'] !=null) {
            echo $jersey['red_female'] ;
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
       @endif

      <div class="col">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['white_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'.str_replace("/","____",( preg_replace('/\s+/', '_',  $jersey['white_male']  )))) }}">
          <img data-src=" @if(!empty($male_white['image'])) {{url('/'.$male_white['image'])}} @endif @if(empty($male_white['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:black;"> <?php if ($jersey['white_male'] !=null) { 
            echo $jersey['white_male'] ;
          } ?>
          </p></a>
          <?php  } ?>
        </div>
      </div>
      <div class="col">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['white_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'.str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['white_female']  )))) }}">
          <img data-src="@if(!empty($female_white['image'])) {{url('/'.$female_white['image'])}} @endif @if(empty($female_white['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:black;"> <?php if ($jersey['white_female'] !=null)  { 
            echo $jersey['white_female'];
          } ?>
          </p></a>
          <?php  } ?>
        </div>
      </div>


      @if($jersey_pic['yellow_male'] != '' && $jersey['yellow_male'] != '')
      <div class="col" >
        

        
        <div class="honme_jersy_list_item">
          <?php if ($jersey['yellow_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $jersey['yellow_male']  )) }}">
          <img data-src="@if(!empty($male_yellow['image'])) {{url('/'.$male_yellow['image'])}} @endif @if(empty($male_yellow['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#0aeb11;"> <?php if ($jersey['yellow_male'] !=null) {
            echo $jersey['yellow_male'];
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
       @endif
       @if($jersey_pic['yellow_female'] != '' && $jersey['yellow_female'] != '')
      <div class="col" >
        <div class="honme_jersy_list_item">
          <?php if ($jersey['yellow_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $jersey['yellow_female']  )) }}">
          <img data-src="@if(!empty($female_yellow['image']))  {{url('/'.$female_yellow['image'])}}  @else  {{url('/athlete_image/J.J.-Redick-1.png')}} @endif " class="img-fluid lazyload">
          <p class="player_name" style="color:#0aeb11;"> <?php if ($jersey['yellow_female'] !=null) {
            echo $jersey['yellow_female'] ;
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
       @endif
  </div>
  <div class="home_jersy_btn text-center">
    <div class="home_jersy_btn text-center">
      <a class="btn" href="{{url('/rankings')}}">Overall Rankings</a>
      <a class="btn" href="{{url('/youth-rankings')}}">Youth Rankings</a>
      <a class="btn" href="{{url('/rankings_kids')}}">Kids Rankings</a>
    </div>
  </div>
</div>

</div>
</section>
<section class="home_jersy mobile">
  <div class="container">
   <h3 class="ss_title">JERSEY WEARERS </h3>
   <div class="honme_jersy_list">
     <div class="row">
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['orange_male'])}}" class="img-fluid lazyload"></div>
    <div class="honme_jersy_win_list">
      <div class="honme_jersy_list_item">
          <?php if ($jersey['orange_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['orange_male'] ) ) ) )  }}">
          <img data-src=" @if(!empty($male_orange['image'])) {{url('/'.$male_orange['image'])}} @endif @if(empty($male_orange['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#ff6027;"> <?php if ($jersey['orange_male'] !=null) { 
            echo $jersey['orange_male'];
          } ?>   </p>
          </a>
          <?php  } ?>
        </div>
      </div>
      </div>
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['orange_female'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
         <div class="honme_jersy_list_item">
          <?php if ($jersey['orange_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['orange_female'] ) ) ) )  }}">
          <img data-src=" @if(!empty($female_orange['image'])) {{url('/'.$female_orange['image'])}} @endif @if(empty($female_orange['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#ff6027;"> <?php if ($jersey['orange_male'] !=null) { 
            echo $jersey['orange_female'];
          } ?> </p>
          </a>
          <?php  } ?>
        </div>
      </div>
      </div>
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['blue_male'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
      <div class="honme_jersy_list_item">
          <?php if ($jersey['blue_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['blue_male'] ) ) ) )  }}">
          <img data-src="@if(!empty($male_blue['image'])) {{url('/'.$male_blue['image'])}} @endif @if(empty($male_blue['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#114493;"> <?php if ($jersey['blue_male'] !=null) {
            echo $jersey['blue_male'];
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
      </div>
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['blue_female'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['blue_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['blue_female'] ) ) ) )  }}">
          <img data-src="@if(!empty($female_blue['image'])) {{url('/'.$female_blue['image'])}} @endif @if(empty($female_blue['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#114493;"> <?php if ($jersey['blue_female'] !=null) {
            echo $jersey['blue_female'] ;
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
      </div>
         @if($jersey_pic['red_male'] != '' && $jersey['red_male'] != '')
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['red_male'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
      <div class="honme_jersy_list_item">
          <?php if ($jersey['red_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['red_male'] ) ) ) )  }}">
          <img data-src="@if(!empty($male_red['image'])) {{url('/'.$male_red['image'])}} @endif @if(empty($male_red['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#eb0a0a;"> <?php if ($jersey['red_male'] !=null) {
            echo $jersey['red_male'];
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
      </div>
         @endif
         @if($jersey_pic['red_female'] != '' && $jersey['red_female'] != '')
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['red_female'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['red_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['red_female'] ) ) ) )  }}">
          <img data-src="@if(!empty($female_red['image'])) {{url('/'.$female_red['image'])}} @endif @if(empty($female_blue['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:#eb0a0a;"> <?php if ($jersey['red_female'] !=null) {
            echo $jersey['red_female'] ;
          } ?> </p></a>
          <?php  } ?>
        </div>
      </div>
      </div>
         @endif
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['white_male'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
      <div class="honme_jersy_list_item">
          <?php if ($jersey['white_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['white_male'] ) ) ) )  }}">
          <img data-src=" @if(!empty($male_white['image'])) {{url('/'.$male_white['image'])}} @endif @if(empty($male_white['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:black;"> <?php if ($jersey['white_male'] !=null) { 
            echo $jersey['white_male'] ;
          } ?>
          </p></a>
          <?php  } ?>
        </div>
      </div>
      </div>
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['white_female'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['white_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['white_female'] ) ) ) )  }}">
          <img data-src="@if(!empty($female_white['image'])) {{url('/'.$female_white['image'])}} @endif @if(empty($female_white['image'])) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-fluid lazyload">
          <p class="player_name" style="color:black;"> <?php if ($jersey['white_female'] !=null)  { 
            echo $jersey['white_female'];
          } ?>
          </p></a>
          <?php  } ?>
        </div>
      </div>
      </div>
      
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['yellow_male'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
      <div class="honme_jersy_list_item">
          <?php if ($jersey['yellow_male'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['yellow_male'] ) ) ) )  }}">
          <img data-src=" @if(!empty($male_yellow['image']))  {{url('/'.$male_yellow['image'])}}  @else  {{url('/athlete_image/J.J.-Redick-1.png')}} @endif " class="img-fluid lazyload">
          <p class="player_name" style="color:black;"> <?php if ($jersey['yellow_male'] !=null) { 
            echo $jersey['yellow_male'] ;
          } ?>
          </p></a>
          <?php  } ?>
        </div>
      </div>
      </div>
      <div class="col-6">
        <div class="honme_jersy_list_item"><img data-src="{{url('/'.$jersey_pic['yellow_female'])}}" class="img-fluid lazyload"></div>
      <div class="honme_jersy_win_list">
        <div class="honme_jersy_list_item">
          <?php if ($jersey['yellow_female'] !=null) { ?>
          <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $jersey['yellow_male'] ) ) ) )  }}">
          <img data-src="@if(!empty($female_yellow['image']))  {{url('/'.$female_yellow['image'])}}  @else  {{url('/athlete_image/J.J.-Redick-1.png')}} @endif " class="img-fluid lazyload">
          <p class="player_name" style="color:black;"> <?php if ($jersey['yellow_female'] !=null)  { 
            echo $jersey['yellow_female'];
          } ?>
          </p></a>
          <?php  } ?>
        </div>
      </div>
      </div>
      
      
    </div>
  </div>

  <div class="honme_jersy_win_list">
  
  <div class="home_jersy_btn text-center">
    <div class="home_jersy_btn text-center">
      <a class="btn" href="{{url('/rankings')}}">Overall Rankings</a>
      <a class="btn" href="{{url('/youth-rankings')}}">Youth Rankings</a>
      <a class="btn" href="{{url('/rankings_kids')}}">Kids Rankings</a>
    </div>
  </div>
</div>
</div>
</section>
@endif

@if(count($NewsFeed))

<section class="home_jersy ss_news_home">
<div class="container">
  <h3 class="ss_title">News </h3>
  <div class="honme_jersy_list">
  @if($NewsFeed !='')
  <div class="row">
    <div class="col-md-8">
      <span id="show_interval_div_one">
        <input type="hidden" id="NewsFeed_big_image" attr="{{ $NewsFeed[0]['news_date'] }}" value="{{ $NewsFeed[0]['id'] }}">
        <a  href="{{ url('/news_section/'.$NewsFeed[0]['id']) }}" target="_blank" ><img class="mySlides lazyload" data-src="{{ url('/'.$NewsFeed[0]['image']) }}" style="width:720px; height: 388px"></a>
      </span>
    </div>
  
    <div class="col-md-4" style="background-color: #f57243;" >
      <div class="big_image_section">
        <span id="show_interval_div_two">

        <div ><h5> <a style="color: #F4ECFA;" target="_blank" href="{{ url('/news_section/'.$NewsFeed[0]['id']) }}">{{ $NewsFeed[0]['title'] }}</a>  </h5> </div><br><br>
        <div style="color: #F4ECFA;"> <a style="color: #F4ECFA;" target="_blank"  href="{{ url('/news_section/'.$NewsFeed[0]['id']) }}">{!! substr($NewsFeed[0]['description'] , 0 , 150) !!} </a> </div>
        <a style="color: #F4ECFA;" target="_blank"  href="{{ url('/news_section/'.$NewsFeed[0]['id']) }}">...Read More</a>
        </span>
      <div>
    </div>
      </div>
    </div>
    
    @endif
  </div>
  <br>
@if($NewsFeed !='')
  <div class="row ss_news_btm">
    @foreach($NewsFeed as $key=> $data)
      <div class="col-md-2" >
        <img data-src="{{ url('/'.$data['image']) }}" class="lazyload pr_new" style="width:160px; height: 86px" target="_blank">
        {{-- <div class="truncate"> <span> <b> <a style="color: black" href="{{ $data['url_link'] }}">{{ $data['title'] }}</a>  </b> </span> </div> --}}
        <div class="truncate"> <span> <b> <a style="color:#000;" href="{{ url('/news_section/'.$data['id']) }}" target="_blank">{{ $data['title'] }}  </a>  </b> </span> </div>
      </div>
    @endforeach
  </div>
</div>
@endif
<div>
</section>
@endif

<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v6.0"></script>

@if( isset($fb_data) )
<section class="home_jersy newsfed_margin">
  <div class="container">
   <h3 class="ss_title">SOCIAL MEDIA</h3>
   <div class="honme_jersy_list">
    <div class="row justify-content-center">
      <?php foreach ($fb_data as $key => $val1) { ?>
      @if($key <=2 )
      <div class="col-md-4" style="max-width: 500px;   margin-bottom: 15px;">

        <div class="card" style="width: 100%; height: 792px; margin:auto;">

          
          @if( strpos($val1['url'] , "/videos/" ) && isset($val1['url']  ))
          <div class="facebook_video">
            <div class="fb-video" data-href={{ $val1['url'] }} data-width="295" data-show-text="false"><blockquote cite="https://developers.facebook.com/facebookapp/videos/10153231379946729/" class="fb-xfbml-parse-ignore"></blockquote> </div>
          </div>
          @else


          @if( isset($val1['src']) && $val1['src'] !='')
          <img class="card-img-top card-image lazyload" data-src="{{ $val1['src'] }}" >
          @endif

          @endif

          
          <div class="card-body" style="padding-bottom: 15px;">

            @if(isset($val1['description'] ))
            
            <div class="ex3">
              <p class="card-title" >  {!! $val1['description']  !!} </p>
            </div>
 

            @endif

            @if(isset($val1['message'] ) )
            <!--<div class="ex3">
              <p class="card-title">  {!! $val1['message']  !!} </p>
            </div>-->
            @endif


          </div>
          

          @if(isset($val1['url'] ))

          <span class="like_comment"> 
            <a href="{{ $val1['url'] }}" target="_blank"> <img src="{{ url('/assets/social_media/facebook-like.jpg') }}"></a>
            <a href="{{ $val1['url'] }}" target="_blank"> <img src="{{ url('/assets/social_media/comment.jpg') }}"></a>
            
          </span>

          @endif

        </div>

      </div>
      @endif
      <?php } ?>
    </div>
  </div>
</div>
</section>

@endif

@endsection

@section('css_js_down')

<script type="text/javascript">
    var newsFeed_idsp ="{{ $NewsFeed_idsp }}";
    var newsFeed_id = JSON.parse(newsFeed_idsp);
    var item = 0;



  function makeAlert(){ 
    
     let nid = newsFeed_id[item];
    var x = $('#NewsFeed_big_image').val();
    var vdate = $('#NewsFeed_big_image').attr('attr');
    $.ajax({
          url:"news_section_interval_img/"+nid,
          type:"get",
          dataType:'html',
          success:function(data){
            $('#show_interval_div_one').html('');
            $('#show_interval_div_one').html(data);
          }
        });


    $.ajax({
          url:"news_section_interval/"+nid,
          type:"get",
          dataType:'html',
          success:function(data){
            $('#show_interval_div_two').html('');
            $('#show_interval_div_two').html(data);
          }
        });
        
          item =  item + 1;
          if( item == 6){
             item = 0 
          }
          
};

setInterval(makeAlert, 5000);
</script>


@endsection