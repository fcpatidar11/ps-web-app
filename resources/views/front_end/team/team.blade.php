@extends('master_front')

@section('title','')

@section('css_js_up')


@endsection



@section('main_content')

<style>
.team_misson_visson{
        text-align: justify;
}
    @media only screen and (max-width:575px) {
        .team_vivew_all{
            position: relative;
        }
      .team_vivew_all .ss_title{
        position: absolute;
        top: 125px;
        width: 100%;
        left: 0;
      }
      .team_vivew_all .rs_top_ar{
          padding-bottom:100px;
      }
    }
</style>

<section class="event_top_reg_banner team-banner">
  <div class="event_banner_image">
    <img data-src="{{url('assets/img/'.$team['banner_img'])}}"class="img-fluid lazyload" width="100%">
  </div>
  <div class="event_banner_button">
    <a href="{{ url('/team/'.$team['id'].'/'.preg_replace('/\s+/', '-', $team['name']) )}}" target="_blank" class="btn">
      <img data-src="{{url('assets/img/'.$team['logo'])}}" class="img-fluid lazyload">
      <p><?= $team['name']; ?> </p>
    </a>
  </div>

</section>



<!-- team leader  -->
<section class="team_leader">
  <div class="container">
    <h3 class="ss_title">Team </h3>
   <div class="home_follow_us">  
     <ul>
      <li> <?php if ($team['instragram_status']) { ?>
        <a href="<?= $team['instragram_link']; ?>" target="_blank"><img class="lazyload" data-src="{{asset('assets/front/assets/img/instra-icon.png')}}"></a>
      <?php  } ?> </li>
      <li> <?php if ($team['fb_status']) { ?>
        <a href="<?= $team['facebook_link']; ?>" target="_blank"><img class="lazyload" data-src="{{asset('assets/front/assets/img/facbook-icon.png')}}"></a>
      <?php  } ?> </li>
      <li> <?php if ($team['youtube_status']) { ?>
        <a href="<?= $team['youtube_link']; ?>" target="_blank"><img class="lazyload" data-src="{{asset('assets/front/assets/img/you-tube-icon.png')}}"></a>
      <?php  } ?> </li>
    </ul>
    <div class="row justify-content-center">
      <div class="col-6 col-sm-4 col-md-3">
        <div class="player_profile">
          <h4 style="font-size: 179.51%;"><b>Team Leader</b></h4>
          <p  style="margin-top: -16px;"> <b style="font-size: 119%;"><center><?= $team['captain_name']; ?></center> </b> </p>
          @if(empty($team['leader_image']))
          <center><img class="lazyload" data-src="{{url('/athlete_image/J.J.-Redick-1.png')}}" width="185px" height="185px"></center>
          @else
          <center><img class="lazyload" data-src="{{url('/'.$team['leader_image'])}}" width="185px" height="185px"></center>
          @endif

        </div>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-6 col-sm-4 col-md-3">
        <div class="player_profile">
          <p > <b style="font-size: 14px;">
            <center>
              @if($team['leader_information_status'] && ( !empty($team['leader_email']) || !empty($team['leader_phone']))  ) 
              @if( $team['leader_email'] )
              @if( $team['leader_email_status'] == 1 )
              <p > <b style="font-size: 12px;"><center> Email:<?= $team['leader_email']; ?></center> </b> </p>
              @endif
              @endif
              @if($team['leader_phone'])
              @if( $team['leader_phone_status'] == 1 )
              <p > <b style="font-size: 12px;"><center> Phone:<?= $team['leader_phone']; ?></center> </b> </p>
              @endif
              @endif
              @endif

            </center> </b> </p>
          

        </div>
      </div>
    </div>


  </div>
</div>
</section>



<section class="team_member_list">
  <div class="container">
    <h3 class="ss_title"><?= $team['name']; ?> Team Members </h3>
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="row align-items-center">


          <?php foreach ($team_members_show as $key => $value) { ?>
          @if($value->athlete_name == $team['captain_name'] && !empty($value->athlete_name))
          <div class="col-6 col-sm-4 col-md-3">
            <div class="player_profile">
              <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $value->athlete_name)) }}  ">
                <img data-src="@if(!empty($value->image)) {{url('/'.$value->image)}} @endif @if(empty($value->image)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif " class="img-fluid lazyload">
                <span><?= $value->athlete_name; ?></span>
              </a>
            </div>
          </div>
          @endif
          <?php } ?>

          <?php foreach ($team_members_show as $key => $value) { ?>
          @if($value->athlete_name != $team['captain_name'])
          <div class="col-6 col-sm-4 col-md-3">
            <div class="player_profile">
              <a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $value->athlete_name)) }}  ">
                <img data-src="@if(!empty($value->image)) {{url('/'.$value->image)}} @endif @if(empty($value->image)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif " class="img-fluid lazyload">
                <span><?= $value->athlete_name; ?></span>
              </a>
            </div>
          </div>
          @endif
          <?php } ?>

        </div> 
      </div>
    </div>
    
  </div>
</section>


<section class="team_misson_visson">
  <div class="container">
   <h3 class="ss_title"><?= $team['name']; ?> Purpose</h3>
   <div class="gr-team-cont">
    <h5> <?= $team['name']; ?>'s Description</h5>
    <p> <?= $team['description']; ?> </p>
    <h5> <?= $team['name']; ?>'s Mission</h5>
    <p> <?= $team['mission']; ?></p>
    <h5>  <?= $team['name']; ?>'s Goals </h5>
    <p><?= $team['goal']; ?></p>
  </div>
</div>
</section>

<section class="team_vivew_all">
  <div class="container">

    <h3 class="ss_title">EDITION <?php echo date("Y"); ?></h3>
    <div class="row align-items-center">
      
        <div class="col-md-2 col-sm-3 rs_top_ar">
          <div class="nav-btn pre-btn"> 
            <?php if (!empty($team_prev)) { ?>
            <a href="{{url('/team/'.$team_prev['id'].'/'.preg_replace('/\s+/', '-', $team_prev['name']) )}}"><span>{{ $team_prev['name']}}</span> </a>
            <?php } ?>
          </div>
        </div>
      
      <div class="col-md-8 col-sm-6">
        <div class="ss_vi_list">
          <div class="vi_seclist text-center">
            <div class="vi_seclist_img"><img class="lazyload" data-src="{{asset('assets/front/assets/img/other_race_won.png')}}"></div>
            <span class="count"><em><?= $team['total_member']; ?></em></span>
            <span class="vi-btn"><span>Team Members</span></span>
          </div>
          <div class="vi_seclist text-center">
            <div class="vi_seclist_img"><img class="lazyload" data-src="{{asset('assets/front/assets/img/stages_victory.png')}}"></div>
            <span class="count"><em><?= $team['overall_wins']; ?></em></span>
            <span class="vi-btn"><span>Overall Wins</span></span>
          </div>
          <div class="vi_seclist text-center">
            <div class="vi_seclist_img"><img class="lazyload" data-src="{{asset('assets/front/assets/img/other_race_won.png')}}"></div>
            <span class="count"><em><?= $team['cat_wins']; ?></em></span>
            <span class="vi-btn"><span>Category Wins</span></span>
          </div>
          <div class="vi_seclist text-center">
            <div class="vi_seclist_img"><img class="lazyload" data-src="{{asset('assets/front/assets/img/yellow_jersey.png')}}"></div>
            <span class="count"><em><?= $team['orange_jersey']; ?></em></span>
            <span class="vi-btn"><span>Orange Jersey</span></span>
          </div>
          <div class="vi_seclist text-center">
            <div class="vi_seclist_img"><img class="lazyload" data-src="{{asset('assets/front/assets/img/yellow_jersey.png')}}"></div>
            <span class="count"><em><?= $team['blue_jersey']; ?></em></span>
            <span class="vi-btn"><span>Blue Jersey</span></span>
          </div>
          <div class="vi_seclist text-center">
            <div class="vi_seclist_img"><img class="lazyload" data-src="{{asset('assets/front/assets/img/yellow_jersey.png')}}"></div>
            <span class="count"><em><?= $team['red_jersey']; ?></em></span>
            <span class="vi-btn"><span>Red Jersey</span></span>
          </div>
          <div class="vi_seclist text-center">
            <div class="vi_seclist_img"><img class="lazyload" data-src="{{asset('assets/front/assets/img/yellow_jersey.png')}}"></div>
            <span class="count"><em><?= $team['white_jersey']; ?></em></span>
            <span class="vi-btn"><span>White Jersey</span></span>
          </div>
        </div>
      </div>
      <?php if (!empty($team_next)) { ?>
      <div class="col-md-2 col-sm-3">
        <div class="nav-btn next-btn"> 
		
          <a href="{{url('/team/'.$team_next['id'].'/'.preg_replace('/\s+/', '-', $team_next['name']) )}}"> <span>{{ $team_next['name']}}</span> </a>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>



@endsection

@section('css_js_down')

@endsection