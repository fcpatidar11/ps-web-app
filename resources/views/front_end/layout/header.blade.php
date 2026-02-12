<style type="text/css">
  .icon_schedule{ overflow: hidden; }
  .icon_schedule img { float: right; width: 25px;}
  .header_bottom_top .navbar .dropdown-menu #comapany_event_list a{
  padding: 6px 0px;
    font-size: 10px;
  }
  #comapany_event_list{

  }
    .hover-icon{
        position: absolute;
        right: 115px;
        width: 1px;
        height: 13px;
        background: #666;
    }
</style>


<?php 

$a = 0;
if( isset($current_schedule) && $current_schedule ) {
    $a = count($current_schedule);
}
$b = 100;

 ?>

<header>
   <div id="header_top">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="{{url('/')}}"><img data-src="{{asset('assets/front/assets/img/Logo.png')}}" class="img-fluid lazyload"></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ">
            <li class="nav-item ss_small_logo">
              <a class="nav-link" href="{{url('/')}}"><img data-src="{{asset('assets/front/assets/img/top-logo-2.png')}}" class="img-fluid lazyload" ></a>
            </li> 
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Running Events 
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">


                <div class="container">
                  <div class="row" id="comapany_event_logo">
                    <?php if( isset($comming_event) && $comming_event && !empty($comming_event) ) { ?>
                      <?php foreach ($comming_event as $key => $value) { ?>
                        <div class="col col-md-2">
                          <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value['event_name']) )}}">
                            <div class="event_com_ogo">
                              <img data-src="{{asset($value['event_logo'])}}" class="img-fluid lazyload" style="height: 100px;">
                            </div>
                            <p class="text-center"> <?= date('M d, Y', strtotime($value['event_date'])); ?></p>
                          </a>
                        </div>
                      <?php } ?>
                    <?php } ?>
                  
                  </div>
                </div>
                <!--  /.container  -->


              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Official Partners
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">

                <div class="container">
                  <div class="row" id="comapany_event_logo">
                    <?php if( isset($partner) && $partner && !empty($partner) ) { ?>
                        <?php foreach ($partner as $key => $val1) { ?>
                            <div class="col col-sm-2">
                              <a href="#">
                                <div class="event_com_ogo">
                                  <a href="<?= $val1['link']; ?>" target = "_blank"><img data-src="{{asset('assets/img/'.$val1['image'])}}" class="img-fluid lazyload" style="height: 100px;" ></a>
                                </div>
                              </a>
                            </div>
                        <?php } ?>
                    <?php } ?>
                  </div>
                </div>
                <!--  /.container  -->


              </div>
            </li>
            <li class="nav-item ">
              <a class="nav-link " href="{{url('/regulation')}}">
                Regulations
              </a>

            </li>
            <li class="nav-item ">
              <a class="nav-link " href="{{url('/about-us/')}}">
                About Us
              </a>

            </li>

          </ul>

          <ul class="navbar-nav mx-auto ss_social_menu">
            <li> 
              <a href="https://www.facebook.com/patrishisports" target="_blank">
                <i class="fa fa-facebook">&nbsp;</i>
              </a>
            </li>
            <li> 
              <a href="https://www.instagram.com/patrishi_sports/" target="_blank">
                <i class="fa fa-instagram">&nbsp;</i>
              </a>
            </li>
            <li> 
              <a href="https://www.youtube.com/channel/UCpAugmklEVejnQlXujfoOwA/videos?view_as=subscribe" target="_blank">
                <i class="fa fa-youtube-play">&nbsp;</i>
              </a>
            </li> 
          </ul>

          <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="{{url('/record')}}">Records  </a></li>
            <li class="nav-item"><a class="nav-link" href="{{url('/history')}}">HISTORY  </a></li>

            <li class="nav-item"><a class="nav-link" href="{{url('/contact-us/')}}">Contact us</a></li>
            <li class="nav-item"><a class="nav-link" href="{{url('/request-us/')}}">Request Result Changes</a></li>
          </ul>
        </div>


      </nav>
    </div>
  </div>
  <div id="header_bottom">
    <div class="header_bottom_top">
      <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark">

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ">

              <li class="nav-item dropdown">
                <?php if( isset($current_year) && $current_year ) { ?>
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                 SCHEDULE <?= $current_year; ?>
                </a>
                <?php } else { ?>
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                 SCHEDULE <?= date('Y'); ?>
                </a>
                <?php } ?>
               <div class="dropdown-menu" aria-labelledby="navbarDropdown">


                <div class="container" id="comapany_event_list">
                  <div class="row">

                      <div class="col-md-6">
                        <?php if( isset($current_schedule) && $current_schedule && !empty($current_schedule) ) { ?>
                        <?php foreach ($current_schedule as $key => $value) { ?>

                        @if($key <= 13)
                       
                        @if($value['schedule_clickable'] == 1)
                        <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value['event_name']) )}}" class="icon_schedule">
                          <span style="margin-left:4px;"><b style="max-width: 67px; display: inline-block; font-size: 9px; font-weight: 7450"><?= date('M d, Y', strtotime($value['event_date'])); ?></b></span> <span ><b style="min-width: 105px; display: inline-block; font-size: 9px; font-weight: 7450"><?php if (!empty($value['event_distance'])){

                          if(strpos($value['event_distance'],'0KM')>-1){
                            $text = explode('0KM',$value['event_distance']);
                            echo $text[0];
                          }
                          else{
                            echo $value['event_distance']." "."KM";
                          
                          }

                        } ?> </b> </span > <span><?= $value['event_name'];  ?> <span class="hover-icon"></span>

                        @if($value['event_badge'] == 'classical')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['ClassicEvent'] }}" title="Classic Event">
                        @endif
                        
                        @if($value['event_badge'] == 'golden')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['goldenEvent'] }}" title="Gold Event">
                        @endif
                        @if($value['event_badge'] == 'silver')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['SilverEvent'] }}"title="Silver Event" >
                        @endif

                        @if($value['event_badge'] == 'young')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['Young_events'] }}"title="Young Event" >
                        @endif

                        @if($value['event_badge_type'] == 'adult')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adultEvent'] }}" title="Overall Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kidsEvent']  }}"title="Kids Ranking" >
                        @endif

                        @if($value['event_badge_type'] == 'adult_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adult_youth'] }}" title="Adult & Youth Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_youth']  }}"title="Kids & Youth Ranking" >
                        @endif

                        @if($value['event_badge_type'] == 'all')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_adult_Event']  }}"title="All Ranking" >
                        @endif

                        @if($value['event_badge_shirt'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['shirtEvent']  }}"title="Participant Shirt" >
                        @endif
                        @if($value['event_badge_medals'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['medalEvent']  }}" title="Finisher’s Medal">
                        @endif

                        </span> 

                        

                        
                        </a>
                        @endif

                        @if($value['schedule_clickable'] == 0)
                        <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value['event_name']) )}}" class="icon_schedule">
                          <span><b style="max-width: 67px; display: inline-block; font-size: 9px; font-weight: 7450"><?= date('M d, Y', strtotime($value['event_date'])); ?></b></span> <span ><b style="min-width: 105px; display: inline-block; font-size: 9px; font-weight: 7450"><?php if (!empty($value['event_distance'])){

                        if(strpos($value['event_distance'],'0KM')>-1){
                          $text = explode('0KM',$value['event_distance']);
                          echo $text[0];
                        }
                        else{
                          echo $value['event_distance']." "."KM";
                        
                        }

                      } ?> </b> </span> <span> <?= $value['event_name'].'|';   ?><span class="hover-icon"></span>

                        @if($value['event_badge'] == 'classical')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['ClassicEvent'] }}" title="Classical Badge">
                        @endif
                        
                        @if($value['event_badge'] == 'golden')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['goldenEvent'] }}" title="Gold Event">
                        @endif
                        @if($value['event_badge'] == 'silver')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['SilverEvent'] }}"title="Silver Event" >
                        @endif

                        @if($value['event_badge'] == 'young')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['Young_events'] }}"title="Young Event" >
                        @endif

                        @if($value['event_badge_type'] == 'adult')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adultEvent'] }}" title="Overall Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kidsEvent']  }}"title="Kids Ranking" >
                        @endif
                        
                        @if($value['event_badge_type'] == 'adult_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adult_youth'] }}" title="Adult & Youth Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_youth']  }}"title="Kids & Youth Ranking" >
                        @endif

                        @if($value['event_badge_type'] == 'all')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_adult_Event']  }}"title="All Ranking" >
                        @endif

                        @if($value['event_badge_shirt'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['shirtEvent']  }}"title="Participant Shirt" >
                        @endif
                        @if($value['event_badge_medals'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['medalEvent']  }}" title="Finisher’s Medal">
                        @endif
                            </span>
                        </a>
                        @endif

                        </a>
                        @endif
                    
                        <?php } ?>
                        <?php } ?>
                      </div>

                      <div class="col-md-6">
                        <?php if( isset($current_schedule) && $current_schedule && !empty($current_schedule) ) { ?>
                        <?php foreach ($current_schedule as $key => $value) { ?>

                        @if($key > 13)
                      
                        @if($value['schedule_clickable'] == 1)


                        <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value['event_name']) )}}" class="icon_schedule">
                          <span style="margin-left:4px;"><b style="max-width: 67px; display: inline-block; font-size: 9px; font-weight: 7450"><?= date('M d, Y', strtotime($value['event_date'])); ?></b></span> <span ><b style="min-width: 105px; display: inline-block; font-size: 9px; font-weight: 7450"><?php if (!empty($value['event_distance'])){

                          if(strpos($value['event_distance'],'0KM')>-1){
                            $text = explode('0KM',$value['event_distance']);
                            echo $text[0];
                          }
                          else{
                            echo $value['event_distance']." "."KM";
                          
                          }

                        } ?> </b> </span> <span> <?= $value['event_name'];  ?><span class="hover-icon"></span></span>

                        @if($value['event_badge'] == 'classical')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['ClassicEvent'] }}" title="Classical Badge">
                        @endif
                        
                        @if($value['event_badge'] == 'golden')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['goldenEvent'] }}" title="Gold Event">
                        @endif
                        @if($value['event_badge'] == 'silver')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['SilverEvent'] }}"title="Silver Event" >
                        @endif

                        @if($value['event_badge'] == 'young')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['Young_events'] }}"title="Young Event" >
                        @endif

                        @if($value['event_badge_type'] == 'adult')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adultEvent'] }}" title="Overall Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kidsEvent']  }}"title="Kids Ranking" >
                        @endif
                        
                        @if($value['event_badge_type'] == 'adult_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adult_youth'] }}" title="Adult & Youth Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_youth']  }}"title="Kids & Youth Ranking" >
                        @endif

                        @if($value['event_badge_type'] == 'all')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_adult_Event']  }}"title="All Ranking" >
                        @endif

                        @if($value['event_badge_shirt'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['shirtEvent']  }}"title="Participant Shirt" >
                        @endif
                        @if($value['event_badge_medals'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['medalEvent']  }}" title="Finisher’s Medal">
                        @endif

                        </a>
                        @endif

                        </a>


                        @endif
                        @if($value['schedule_clickable'] == 0)
                        <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value['event_name']) )}}" class="icon_schedule">
                          <span><b style="max-width: 67px; display: inline-block; font-size: 9px; font-weight: 7450"><?= date('M d, Y', strtotime($value['event_date'])); ?></b></span> <span ><b style="min-width: 105px; display: inline-block; font-size: 9px; font-weight: 7450"><?php if (!empty($value['event_distance'])){

                          if(strpos($value['event_distance'],'0KM')>-1){
                            $text = explode('0KM',$value['event_distance']);
                            echo $text[0];
                          }
                          else{
                            echo $value['event_distance']." "."KM";
                          
                          }

                        } ?> </b> </span> <span> <?= $value['event_name'].'|';  ?></span>

                        @if($value['event_badge'] == 'classical')
                        <img src="{{ url('/').'/'.$badge['ClassicEvent'] }}" title="Classical Badge">
                        @endif
                        
                        @if($value['event_badge'] == 'golden')
                        <img src="{{ url('/').'/'.$badge['goldenEvent'] }}" title="Gold Event">
                        @endif
                        @if($value['event_badge'] == 'silver')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['SilverEvent'] }}"title="Silver Event" >
                        @endif

                        @if($value['event_badge'] == 'young')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['Young_events'] }}"title="Young Event" >
                        @endif

                        @if($value['event_badge_type'] == 'adult')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adultEvent'] }}" title="Overall Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kidsEvent']  }}"title="Kids Ranking" >
                        @endif
                        
                        @if($value['event_badge_type'] == 'adult_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adult_youth'] }}" title="Adult & Youth Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_youth']  }}"title="Kids & Youth Ranking" >
                        @endif

                        @if($value['event_badge_type'] == 'all')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_adult_Event']  }}"title="All Ranking" >
                        @endif

                        @if($value['event_badge_shirt'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['shirtEvent']  }}"title="Participant Shirt" >
                        @endif
                        @if($value['event_badge_medals'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['medalEvent']  }}" title="Finisher’s Medal">
                        @endif
                        </a>

                        </a>
                        @endif
                      
                        <?php } ?>
                        <?php } ?>
                      </div>


                  </div>
                </div>
                <!--  /.container  -->


              </div>
            </li>
            <li class="nav-item ">
              <a class="nav-link " href="{{url('/rankings')}}">
               Overall RANKINGS
              </a>

            </li>

            <li class="nav-item ">
              <a class="nav-link " href="{{url('/youth-rankings')}}">
               YOUTH RANKINGS
              </a>

            </li>
            
            <li class="nav-item ">
              <a class="nav-link " href="{{url('/rankings_kids')}}">
                KIDS RANKINGS  
              </a>

            </li>
            

          </ul>
          <div class="ss_logo">
            <a href="{{url('/')}}"><img data-src="{{asset('assets/front/assets/img/Logo.png')}}" class="img-fluid lazyload"></a>
          </div>
          <ul class="navbar-nav ml-auto">
            <li class="nav-item ">
              <a class="nav-link " href="{{url('/athletes')}}">
                ATHLETES
              </a>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                TEAMS
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">


                <div class="container">
                  <div class="row" id="comapany_event_logo">

                    <?php if (isset($teams)) { ?>
                      <?php foreach ($teams as $key => $value) { ?>
             <?php if($value['visibility']==1){ ?>
                        <div class="col col-sm-2">
                          <a href="#">
                            <div class="event_com_ogo">
                             <a href="{{url('/team/'.$value['id'].'/'.preg_replace('/\s+/', '-', $value['name']) )}}"> <img data-src="{{asset('assets/img/'.$value['logo'])}}" class="img-fluid lazyload" class="img-fluid" style="height: 100px;"> </a>
                            </div>
                            <p class="text-center"> <?= $value['name'] ?></p>
                          </a>
                        </div>
        <?php } ?>
                      <?php } ?>
                    <?php }else{?>
                    <?php if( isset($team) && $team && !empty($team) ) { ?>
                    <?php foreach ($team as $key => $value) { ?>
            <?php if($value['visibility']==1){ ?>
                        <div class="col col-sm-2">
                          <a href="#">
                            <div class="event_com_ogo">
                             <a href="{{url('/team/'.$value['id'].'/'.preg_replace('/\s+/', '-', $value['name']) )}}"> <img data-src="{{asset('assets/img/'.$value['logo'])}}" class="img-fluid lazyload" class="img-fluid" style="height: 100px;"> </a>
                            </div>
                            <p class="text-center"> <?= $value['name'] ?></p>
                          </a>
                        </div>
            <?php } ?>
                      <?php } ?>

                    <?php } ?>
                    <?php } ?>

                    
                  </div>
                </div>
                <!--  /.container  -->


              </div>
            </li>
            {{-- <li class="nav-item"><a class="nav-link" href="#">VIDEOS AND PHOTOS</a></li> --}}
            

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                 International 
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">


                <div class="container">
                  <div class="row" id="comapany_event_logo">
                    <?php if (!empty($international_event)) { ?>
                      <?php foreach ($international_event as $key => $value) { ?>
            <?php if($value['event_visibility']==1){ ?>
                        <div class="col">
                          <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value['event_name']) )}}">
                            <div class="event_com_ogo">
                              <img data-src="{{asset($value['event_logo'])}}" class="img-fluid lazyload" style="height: 100px;">
                            </div>
                            <p class="text-center"> <?= date('M d, Y', strtotime($value['event_date'])); ?></p>
                          </a>
                        </div>
            <?php } ?>
                      <?php } ?>
                    <?php } ?>
                  </div>
                </div>
                <!--  /.container  -->


              </div>
            </li>


            <li class="nav-item dropdown">
              <?php if( isset($next_year) && $next_year ) { ?>
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
               SCHEDULE <?= $next_year; ?>
              </a>
              <?php } else { ?>
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
               SCHEDULE <?= date('Y') + 1; ?>
              </a>
              <?php } ?>
             <div class="dropdown-menu" aria-labelledby="navbarDropdown">


              <div class="container" id="comapany_event_list">
                <div class="row" >



                  <div class="col-md-6">
                                        
                                        
                    <?php
                    //echo '<pre>';
                   // print_r($next_year_schedule);
                    
                    if( isset($next_year_schedule) && $next_year_schedule && !empty($next_year_schedule) ) {
                    foreach ($next_year_schedule as $key => $value) { ?>

                    @if($key <= 13)
                   
                    @if($value['schedule_clickable'] == 1)
                    <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value['event_name']) )}}" class="icon_schedule">
                      <span style="margin-left:4px;"><b style="max-width: 67px;display: inline-block;font-size: 9px;font-weight: 7450;"><?= date('M d, Y', strtotime($value['event_date'])); ?></b></span> <span ><b style="min-width: 105px; display: inline-block; font-size: 9px; font-weight: 7450"> @if($key != $b-1 ) <?= $value['event_distance']; ?> @else 0 @endif 

                        <?php if (!empty($value['event_distance'])) echo "KM"; ?> </b> </span>



                       <span> <?= $value['event_name'];  ?><span class="hover-icon"></span></span>

                        @if($value['event_badge'] == 'classical')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['ClassicEvent'] }}" title="Classical Badge">
                        @endif
                        
                        @if($value['event_badge'] == 'golden')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['goldenEvent'] }}" title="Gold Event">
                        @endif
                        @if($value['event_badge'] == 'silver')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['SilverEvent'] }}"title="Silver Event" >
                        @endif

                        @if($value['event_badge'] == 'young')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['Young_events'] }}"title="Young Event" >
                        @endif

                        @if($value['event_badge_type'] == 'adult')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adultEvent'] }}" title="Overall Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kidsEvent']  }}"title="Kids Ranking" >
                        @endif
                        
                          @if($value['event_badge_type'] == 'adult_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adult_youth'] }}" title="Adult & Youth Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_youth']  }}"title="Kids & Youth Ranking" >
                        @endif
                        
                        @if($value['event_badge_type'] == 'all')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_adult_Event']  }}"title="Kids + Overall Ranking" >
                        @endif

                        @if($value['event_badge_shirt'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['shirtEvent']  }}"title="Participant Shirt" >
                        @endif
                        @if($value['event_badge_medals'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['medalEvent']  }}" title="Finisher’s Medal">
                        @endif
                        </a>
                        @endif
                    </a>


                    @endif
                    @if($value['schedule_clickable'] == 0)
                    <a title="Event information are not full complete" class="icon_schedule">
                      <span style="margin-left:4px;"><b style="max-width: 67px;display: inline-block;font-size: 9px;font-weight: 7450;"><?= date('M d, Y', strtotime($value['event_date'])); ?></b></span> <span><b style="min-width: 105px; display: inline-block; font-size: 9px; font-weight: 7450"> @if($key != $b-1 ) <?= $value['event_distance']; ?> @else 0 @endif <?php if (!empty($value['event_distance'])) echo "KM"; ?> </b> </span>


                       <span> <?= $value['event_name'].'|';  ?><span class="hover-icon"></span>
                         
                        @if($value['event_badge'] == 'classical')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['ClassicEvent'] }}" title="Classical Badge">
                        @endif
                        
                        @if($value['event_badge'] == 'golden')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['goldenEvent'] }}" title="Gold Event">
                        @endif
                        @if($value['event_badge'] == 'silver')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['SilverEvent'] }}"title="Silver Event" >
                        @endif

                        @if($value['event_badge'] == 'young')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['Young_events'] }}"title="Young Event" >
                        @endif

                        @if($value['event_badge_type'] == 'adult')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adultEvent'] }}" title="Overall Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kidsEvent']  }}"title="Kids Ranking" >
                        @endif
                          @if($value['event_badge_type'] == 'adult_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adult_youth'] }}" title="Adult & Youth Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids_youth')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_youth']  }}"title="Kids & Youth Ranking" >
                        @endif
                        @if($value['event_badge_type'] == 'all')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_adult_Event']  }}"title="Kids + Overall Ranking" >
                        @endif

                        @if($value['event_badge_shirt'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['shirtEvent']  }}"title="Participant Shirt" >
                        @endif
                        @if($value['event_badge_medals'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['medalEvent']  }}" title="Finisher’s Medal">
                        @endif
                        </a>
                        @endif


                       </span> 

                    </a>

                    <?php } ?>
                    <?php } ?>
                  </div>

                  <div class="col-md-6">
                    <?php if( isset($next_year_schedule) && $next_year_schedule && !empty($next_year_schedule) ) { ?>
                    <?php foreach ($next_year_schedule as $key => $value) { ?>

                    @if($key > 13)
                  
                    @if($value['schedule_clickable'] == 1)


                    <a href="{{url('/events/'.preg_replace('/\s+/', '-', $value['event_name']) )}}" class="icon_schedule">
                      <span><b style="max-width: 67px;display: inline-block;font-size: 9px;font-weight: 7450;"><?= date('M d, Y', strtotime($value['event_date'])); ?></b></span> <span ><b style="min-width: 105px; display: inline-block; font-size: 9px; font-weight: 7450"> @if($key != $b-1 ) <?= $value['event_distance']; ?> @else 0 @endif


                       <?php if (!empty($value['event_distance'])) echo "KM"; ?> </b> </span>


                       <span> <?= $value['event_name'];  ?><span class="hover-icon"></span>
                         
                         @if($value['event_badge'] == 'classical')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['ClassicEvent'] }}" title="Classical Badge">
                        @endif
                        
                        @if($value['event_badge'] == 'golden')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['goldenEvent'] }}" title="Gold Event">
                        @endif
                        @if($value['event_badge'] == 'silver')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['SilverEvent'] }}"title="Silver Event" >
                        @endif

                        @if($value['event_badge'] == 'young')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['Young_events'] }}"title="Young Event" >
                        @endif

                        @if($value['event_badge_type'] == 'adult')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adultEvent'] }}" title="Overall Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kidsEvent']  }}"title="Kids Ranking" >
                        @endif
                        @if($value['event_badge_type'] == 'all')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_adult_Event']  }}"title="Kids + Overall Ranking" >
                        @endif

                        @if($value['event_badge_shirt'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['shirtEvent']  }}"title="Participant Shirt" >
                        @endif
                        @if($value['event_badge_medals'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['medalEvent']  }}" title="Finisher’s Medal">
                        @endif
                          </a>
                          @endif

                       </span>
                        
                    </a>


                    @endif
                    @if($value['schedule_clickable'] == 0)
                    <a title="Event information are not full complete" class="icon_schedule">
                      <span><b style="max-width: 67px;display: inline-block;font-size: 9px;font-weight: 7450;"><?= date('M d, Y', strtotime($value['event_date'])); ?></b></span> <span><b style="min-width: 105px; display: inline-block; font-size: 9px; font-weight: 7450"> @if($key != $b-1 ) <?= $value['event_distance']; ?> @else 0 @endif 

                        <?php if (!empty($value['event_distance'])) echo "KM"; ?> </b> </span>

                         <span> <?= $value['event_name'].'|';  ?>
                           
                           @if($value['event_badge'] == 'classical')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['ClassicEvent'] }}" title="Classical Badge">
                        @endif
                        
                        @if($value['event_badge'] == 'golden')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['goldenEvent'] }}" title="Gold Event">
                        @endif
                        @if($value['event_badge'] == 'silver')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['SilverEvent'] }}"title="Silver Event" >
                        @endif

                        @if($value['event_badge'] == 'young')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['Young_events'] }}"title="Young Event" >
                        @endif

                        @if($value['event_badge_type'] == 'adult')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['adultEvent'] }}" title="Overall Ranking">
                        @endif
                        @if($value['event_badge_type'] == 'kids')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kidsEvent']  }}"title="Kids Ranking" >
                        @endif
                        @if($value['event_badge_type'] == 'all')
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['kids_adult_Event']  }}"title="Kids + Overall Ranking" >
                        @endif

                        @if($value['event_badge_shirt'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['shirtEvent']  }}"title="Participant Shirt" >
                        @endif
                        @if($value['event_badge_medals'] == 1)
                        <img class="lazyload" data-src="{{ url('/').'/'.$badge['medalEvent']  }}" title="Finisher’s Medal">
                        @endif

                         </span>
                        
                        </a>
                        @endif
                    </a>
                    <?php } ?>
                    <?php } ?>
                  </div>

                </div>
              </div>
            </li>
        </ul>
      </div>


    </nav>
  </div>
</div>





<div class="header_bottom_bottom">
  <div class="container">
    <div class="row latest_header_event">
      <div class="col-6">
        <?php
      
        
        if (isset($comming_event_third_bar[0])) { ?>
          <a href="{{url('/events/'.preg_replace('/\s+/', '-', $comming_event_third_bar[0]['event_name']) ) }}">
            <span><?= date('M d, Y', strtotime($comming_event_third_bar[0]['event_date'])); ?> |</span> <b><?= $comming_event_third_bar[0]['event_name']; ?></b>
          </a>
        <?php } ?>
      </div>
      <div class="col-6 float-right text-right">
        <?php if (isset($comming_event_third_bar[1])) { ?>
          <a href="{{url('/events/'.preg_replace('/\s+/', '-', $comming_event_third_bar[1]['event_name']) )}}">
            <span><?= date('M d, Y', strtotime($comming_event_third_bar[1]['event_date'])); ?> |</span> <b><?= $comming_event_third_bar[1]['event_name']; ?></b>
          </a>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
</div>
</header>