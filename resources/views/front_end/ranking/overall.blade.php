<style>
    .ng-binding i{
        color:#ff6027;
        float: right;
    }
    .ng-binding i span{
        position: absolute;
        font-size: 12px;
        left: 37%;
        color: #595858;
        border: 1px solid #474747;
        padding: 6px;
        background: #fff;
        display: none;
    }
    @media only screen and (max-width: 1200px) {
        .ng-binding i span{
            left: 25%;
        }
    }
    @media only screen and (max-width: 990px) {
        .ng-binding i span{
            left: 2%;
        }
    }
    @media only screen and (max-width: 765px) {
        .ng-binding i span{
            left: -20%;
        }
    }
    @media only screen and (max-width: 600px) {
        .ng-binding i span{
            left: 34%;
        }
    }
    @media only screen and (max-width: 560px) {
        .ng-binding i span{
            left: 25%;
        }
    }
</style>
<?php 

//if ($event_year >= 2020 ) {
	$tbl_year = "eventdata_". $event_year . "s";
//}
?>


@if(!isset($kids))

<?php if ($type == 1) { ?>

   <nav>
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
        <a class="nav-item nav-link <?php if(isset($all)) echo 'active'; ?>" id="nav-home-tab" data-toggle="tab" href="#overall-ranking1" role="tab" aria-controls="nav-home" onclick="overall_age_group('all')" aria-selected="true">overall standings</a>
      <?php foreach ($age_group as $key => $value) { ?>
        <a class="nav-item nav-link <?php if(isset($select_age_group)){ if($value['group_title'] == $select_age_group) echo 'active'; }  ?> " id="nav-profile-tab" data-toggle="tab" onclick="overall_age_group('{{ $value['group_title'] }}')"  href="#overall-ranking2" role="tab" aria-controls="nav-profile" aria-selected="false">AGE GROUP {{ $value['group_title'] }}</a>

      <?php } ?>
    </div>
  </nav>

  <div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="overall-ranking1" role="tabpanel" aria-labelledby="nav-home-tab">
      <div class="gr-table row">

        <div class="col-sm-6">
          <h3><span>Male</span></h3>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Rank</th>
                <th>+/-</th>
                <th>Athlete Name</th>
                <th>Point (MRP) </th>
              </tr>
            </thead>
            <tbody>
              <!-- ngRepeat: (key, item) in tabs[1].content.male -->

              <?php
              $total_event = DB::table($tbl_year)->groupBy('event_id')->where('event_date','<=', $event_date)->where('age_type', 0)->select('event_id', DB::raw('count(*) as total'))->get();
              $count_total_event = count($total_event);
              $divider = 1/2;
              ?>
              <?php foreach ($variable as $key => $value) { ?>
              <?php
              $total_athlete_event = DB::table($tbl_year)->groupBy('event_id')->where('event_date','<=', $event_date)->where('age_type', 0)->where('athlete', $value->athlete_name)->select('event_id', DB::raw('count(*) as total'))->get();
              $count_total_athlete_event = count($total_athlete_event);
              $count_total_event_div = round($count_total_event*$divider);
              ?>
                  <tr class="ng-scope">
                  <td class="ng-binding"> @if(isset($age_group_flag)) <?= $value['age_wise_rank']; ?> @else  <?= $value['rank']; ?> @endif </td>

                  @if(!isset($age_group_flag))

                  <?php if ($value['progress_status'] >0  && !isset($age_group_flag) ) { ?>
                  <td class="arrow-up"><span><?= $value['progress_status']; ?></span></td>
                  <?php }elseif ($value['progress_status'] == 0) { ?>
                   <td> -- </td>
                  <?php }else { ?>
                  <td class="arrow-down"><span><?= str_replace("-","",$value['progress_status']); ?></span></td> 
                  <?php } ?> 
                  @else

                  <?php if ($value['age_wise_progress_status'] >0  ) { ?>
                  <td class="arrow-up"><span><?= $value['age_wise_progress_status']; ?></span></td>
                  <?php }elseif ($value['age_wise_progress_status'] == 0) { ?>
                   <td> -- </td>
                  <?php }else { ?>
                  <td class="arrow-down"><span><?= str_replace("-","",$value['age_wise_progress_status']); ?></span></td> 
                  <?php } ?>

                  @endif
                  <td><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>
                  <td class="ng-binding"><?=  number_format($value['mrp'] , 2); ?>  <?php  if($year >= 2020){ if($count_total_athlete_event < $count_total_event_div){echo '<i class="fa fa-exclamation-triangle insufficient" title="Athlete Does Not Meet ½ Participation Rate"><span>Athlete Does Not Meet ½ Participation Rate</span></i>';}?><?php }?></td>
                </tr>
              <?php } ?>
              
            </tbody>
            <tfoot>
              <tr>
                @if(isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list/1/1/'.$age_title.'/'.$variable[0]['event_id'])}}">View Complete List</a></td>
                @endif
                @if(!isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list/1/1/'.$event_id)}}">View Complete List</a></td>
                @endif
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="col-sm-6">
          <h3><span>Female</span></h3>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Rank</th>
                <th>+/-</th>
                <th>Athlete Name</th>
                <th>Point (MRP) </th>
              </tr>
            </thead>
            <tbody>
              <!-- ngRepeat: (key, item) in tabs[1].content.female -->
              <?php foreach ($variable_f as $key => $value) { ?>

              <?php
              $total_athlete_event = DB::table($tbl_year)->groupBy('event_id')->where('event_date','<=', $event_date)->where('age_type', 0)->where('athlete', $value->athlete_name)->select('event_id', DB::raw('count(*) as total'))->get();
              $count_total_athlete_event = count($total_athlete_event);
              $count_total_event_div = round($count_total_event*$divider);
              ?>
                  <tr class="ng-scope">

                  <td class="ng-binding"> @if(isset($age_group_flag)) <?= $value['age_wise_rank']; ?> @else  <?= $value['rank']; ?> @endif </td>

                  @if(!isset($age_group_flag))

                  <?php if ($value['progress_status'] >0  && !isset($age_group_flag) ) { ?>
                  <td class="arrow-up"><span><?= $value['progress_status']; ?></span></td>
                  <?php }elseif ($value['progress_status'] == 0) { ?>
                   <td> -- </td>
                  <?php }else { ?>
                  <td class="arrow-down"><span><?= str_replace("-","",$value['progress_status']); ?></span></td> 
                  <?php } ?> 
                  @else

                  <?php if ($value['age_wise_progress_status'] >0  ) { ?>
                  <td class="arrow-up"><span><?= $value['age_wise_progress_status']; ?></span></td>
                  <?php }elseif ($value['age_wise_progress_status'] == 0) { ?>
                   <td> -- </td>
                  <?php }else { ?>
                  <td class="arrow-down"><span><?= str_replace("-","",$value['age_wise_progress_status']); ?></span></td> 
                  <?php } ?>

                  @endif
                  <td><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>

                  <td class="ng-binding"><?=  number_format($value['mrp'] , 2); ?> <?php  if($year >= 2020){ if($count_total_athlete_event < $count_total_event_div){echo '<i class="fa fa-exclamation-triangle insufficient" title="Athlete Does Not Meet ½ Participation Rate"><span>Athlete Does Not Meet ½ Participation Rate</span></i>';}?><?php }?></td>

                </tr>
              <?php } ?>

            </tbody>
            <tfoot>
              <tr>
                @if(isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list/2/1/'.$age_title.'/'.$variable[0]['event_id'])}}">View Complete List</a></td>
                @endif
                @if(!isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list/2/1/'.$event_id)}}">View Complete List</a></td>
                @endif
              </tr>
            </tfoot>
          </table>
        </div>
        
      </div>
    </div>
    <div class="tab-pane fade" id="overall-ranking2" role="tabpanel" aria-labelledby="nav-profile-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking3" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking4" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking5" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
  </div>
<?php }else{ ?>

<nav>
  <div class="nav nav-tabs" id="nav-tab" role="tablist">
      <a class="nav-item nav-link <?php if(isset($all)) echo 'active'; ?>" id="nav-home-tab" data-toggle="tab" href="#overall-ranking1" role="tab" aria-controls="nav-home" onclick="event_age_group('all')" aria-selected="true">overall standings</a>
    <?php foreach ($age_group as $key => $value) { ?>
        <a class="nav-item nav-link <?php if(isset($select_age_group) ){ if($value['group_title'] == $select_age_group) echo 'active'; }  ?>" id="nav-profile-tab" data-toggle="tab" onclick="event_age_group('{{ $value['group_title'] }}')"  href="#overall-ranking2" role="tab" aria-controls="nav-profile" aria-selected="false">AGE GROUP {{ $value['group_title'] }}</a>
      <?php } ?>
  </div>
</nav>



<div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="overall-ranking1" role="tabpanel" aria-labelledby="nav-home-tab">
      <div class="gr-table row">

        <div class="col-sm-6">
          <h3><span>Male</span></h3>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Rank</th>
                <th>Athlete Name</th>
                <th>Event Points</th>
              </tr>
            </thead>
            <tbody>
              
              <?php foreach ($variable as $key => $value) { ?>
                  <tr class="ng-scope">
                  <td class="ng-binding"><?= $key + 1; ?></td>
                  <td><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>
                  <td class="ng-binding"><?= $value['event_point']; ?></td>
                </tr>
              <?php } ?>
              
            </tbody>
            <tfoot>
              <tr>
                @if(isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list/1/2/'.$age_title.'/'.$variable[0]['event_id'])}}">View Complete List</a></td>
                @endif
                @if(!isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list/1/2/'.$event_id)}}">View Complete List</a></td>
                @endif
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="col-sm-6">
          <h3><span>Female</span></h3>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Rank</th>
                <th>Athlete Name</th>
                <th>Event Points</th>
              </tr>
            </thead>
            <tbody>
              <!-- ngRepeat: (key, item) in tabs[1].content.female -->
              <?php foreach ($variable_f as $key => $value) { ?>
                  <tr class="ng-scope">
                  <td class="ng-binding"><?= $key + 1; ?></td>
                  <td><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>
                  <td class="ng-binding"><?= $value['event_point']; ?></td>
                </tr>
              <?php } ?>

            </tbody>
            <tfoot>
              <tr>
                @if(isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list/2/2/'.$age_title.'/'.$variable[0]['event_id'])}}">View Complete List</a></td>
                @endif
                @if(!isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list/2/2/'.$event_id)}}">View Complete List</a></td>
                @endif
              </tr>
            </tfoot>
          </table>
        </div>
        
      </div>
    </div>
    <div class="tab-pane fade" id="overall-ranking2" role="tabpanel" aria-labelledby="nav-profile-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking3" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking4" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking5" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
  </div>
<?php } ?>
@endif


@if(isset($kids))

<?php if ($type == 1) { ?>

   <nav>
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
        <a class="nav-item nav-link <?php if(isset($all)) echo 'active'; ?>" id="nav-home-tab" data-toggle="tab" href="#overall-ranking1" role="tab" aria-controls="nav-home" onclick="overall_age_group('all')" aria-selected="true">overall standings</a>
      <?php foreach ($age_group as $key => $value) { ?>
        <a class="nav-item nav-link <?php if(isset($select_age_group)){ if($value['group_title'] == $select_age_group) echo 'active'; }  ?> " id="nav-profile-tab" data-toggle="tab" onclick="overall_age_group('{{ $value['group_title'] }}')"  href="#overall-ranking2" role="tab" aria-controls="nav-profile" aria-selected="false">AGE GROUP {{ $value['group_title'] }}</a>

      <?php } ?>
    </div>
  </nav>

  <div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="overall-ranking1" role="tabpanel" aria-labelledby="nav-home-tab">
      <div class="gr-table row">

        <div class="col-sm-6">
          <h3><span>Male</span></h3>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Rank</th>
                <th>+/-</th>
                <th>Athlete Name</th>
                <th>Point (MRP) </th>
              </tr>
            </thead>
            <tbody>
              <!-- ngRepeat: (key, item) in tabs[1].content.male -->
            
              <?php
              //  DB::connection()->enableQueryLog();
              $total_event = DB::table($tbl_year)->groupBy('event_id')->where('event_date','<=', $event_date)->where('age_type', 1)->select('event_id', DB::raw('count(*) as total'))->get();
            
           // $query = DB::getQueryLog();
            
           // dd($query);
            
            
              $count_total_event = count($total_event);
              $divider = 1/2;
              ?>
              <?php foreach ($variable as $key => $value) { ?>
              <?php
              $total_athlete_event = DB::table($tbl_year)->groupBy('event_id')->where('event_date','<=', $event_date)->where('age_type', 1)->where('athlete', $value->athlete_name)->select('event_id', DB::raw('count(*) as total'))->get();
              $count_total_athlete_event = count($total_athlete_event);
              $count_total_event_div = round($count_total_event*$divider);
              ?>
              
              
              
              
              <?php //foreach ($variable as $key => $value) { ?>
                  <tr class="ng-scope">
                  <td class="ng-binding"> @if(isset($age_group_flag)) <?= $value['age_wise_rank']; ?> @endif @if(!isset($age_group_flag)) <?= $value['rank']; ?> @endif </td>

                  @if(!isset($age_group_flag))

                  <?php if ($value['progress_status'] >0  && !isset($age_group_flag) ) { ?>
                  <td class="arrow-up"><span><?= $value['progress_status']; ?></span></td>
                  <?php }elseif ($value['progress_status'] == 0) { ?>
                   <td> -- </td>
                  <?php }else { ?>
                  <td class="arrow-down"><span><?= str_replace("-","",$value['progress_status']); ?></span></td> 
                  <?php } ?> 
                  @else

                  <?php if ($value['age_wise_progress_status'] >0  ) { ?>
                  <td class="arrow-up"><span><?= $value['age_wise_progress_status']; ?></span></td>
                  <?php }elseif ($value['age_wise_progress_status'] == 0) { ?>
                   <td> -- </td>
                  <?php }else { ?>
                  <td class="arrow-down"><span><?= str_replace("-","",$value['age_wise_progress_status']); ?></span></td> 
                  <?php } ?>

                  @endif



                  <td><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>
                  <td class="ng-binding"><?=  number_format($value['mrp'] , 2); ?> <?php  if($year >= 2020){ if($count_total_athlete_event < $count_total_event_div){echo '<i class="fa fa-exclamation-triangle insufficient" title="Athlete Does Not Meet ½ Participation Rate"><span>Athlete Does Not Meet ½ Participation Rate</span></i>';}?><?php }?></td>
                </tr>
              <?php } ?>
              
            </tbody>
            <tfoot>
              <tr>
                @if(isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list_kid/1/1/'.$age_title.'/'.$variable[0]['event_id'])}}">View Complete List</a></td>
                @endif
                @if(!isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list_kid/1/1/'.$event_id)}}">View Complete List</a></td>
                @endif
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="col-sm-6">
          <h3><span>Female</span></h3>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Rank</th>
                <th>+/-</th>
                <th>Athlete Name</th>
                <th>Point (MRP) </th>
              </tr>
            </thead>
            <tbody>
              <!-- ngRepeat: (key, item) in tabs[1].content.female -->
              <?php foreach ($variable_f as $key => $value) { ?>
                <?php
              $total_athlete_event = DB::table($tbl_year)->groupBy('event_id')->where('event_date','<=', $event_date)->where('age_type', 1)->where('athlete', $value->athlete_name)->select('event_id', DB::raw('count(*) as total'))->get();
              $count_total_athlete_event = count($total_athlete_event);
              $count_total_event_div = round($count_total_event*$divider);
              ?>
                  <tr class="ng-scope">
                  <td class="ng-binding"> @if(isset($age_group_flag)) <?= $value['age_wise_rank']; ?> @endif @if(!isset($age_group_flag)) <?= $value['rank']; ?> @endif </td>

                  @if(!isset($age_group_flag))

                  <?php if ($value['progress_status'] >0  && !isset($age_group_flag) ) { ?>
                  <td class="arrow-up"><span><?= $value['progress_status']; ?></span></td>
                  <?php }elseif ($value['progress_status'] == 0) { ?>
                   <td> -- </td>
                  <?php }else { ?>
                  <td class="arrow-down"><span><?= str_replace("-","",$value['progress_status']); ?></span></td> 
                  <?php } ?> 
                  @else

                  <?php if ($value['age_wise_progress_status'] >0  ) { ?>
                  <td class="arrow-up"><span><?= $value['age_wise_progress_status']; ?></span></td>
                  <?php }elseif ($value['age_wise_progress_status'] == 0) { ?>
                   <td> -- </td>
                  <?php }else { ?>
                  <td class="arrow-down"><span><?= str_replace("-","",$value['age_wise_progress_status']); ?></span></td> 
                  <?php } ?>

                  @endif
                  
                  <td><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>
                 <td class="ng-binding"><?=  number_format($value['mrp'] , 2); ?> <?php  if($year >= 2020){ if($count_total_athlete_event < $count_total_event_div){echo '<i class="fa fa-exclamation-triangle insufficient" title="Athlete Does Not Meet ½ Participation Rate"><span>Athlete Does Not Meet ½ Participation Rate</span></i>';}?><?php }?></td>
                </tr>
              <?php } ?>

            </tbody>
            <tfoot>
              <tr>
                @if(isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list_kid/2/1/'.$age_title.'/'.$variable[0]['event_id'])}}">View Complete List</a></td>
                @endif
                @if(!isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list_kid/2/1/'.$event_id)}}">View Complete List</a></td>
                @endif
              </tr>
            </tfoot>
          </table>
        </div>
        
      </div>
    </div>
    <div class="tab-pane fade" id="overall-ranking2" role="tabpanel" aria-labelledby="nav-profile-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking3" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking4" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking5" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
  </div>
<?php }else{  ?>

<nav>
  <div class="nav nav-tabs" id="nav-tab" role="tablist">
      <a class="nav-item nav-link <?php if(isset($all)) echo 'active'; ?>" id="nav-home-tab" data-toggle="tab" href="#overall-ranking1" role="tab" aria-controls="nav-home" onclick="event_age_group('all')" aria-selected="true">overall standings</a>
    <?php foreach ($age_group as $key => $value) { ?>
        <a class="nav-item nav-link <?php if(isset($select_age_group) ){ if($value['group_title'] == $select_age_group) echo 'active'; }  ?>" id="nav-profile-tab" data-toggle="tab" onclick="event_age_group('{{ $value['group_title'] }}')"  href="#overall-ranking2" role="tab" aria-controls="nav-profile" aria-selected="false">AGE GROUP {{ $value['group_title'] }}</a>
      <?php } ?>
  </div>
</nav>



<div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="overall-ranking1" role="tabpanel" aria-labelledby="nav-home-tab">
      <div class="gr-table row">

        <div class="col-sm-6">
          <h3><span>Male</span></h3>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Rank</th>
                <th>Athlete Name</th>
                <th>Event Points</th>
              </tr>
            </thead>
            <tbody>
              
              <?php foreach ($variable as $key => $value) { ?>
                  <tr class="ng-scope">
                  <td class="ng-binding"><?= $key + 1; ?></td>
                  <td><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>
                  <td class="ng-binding"><?= $value['event_point']; ?></td>
                </tr>
              <?php } ?>
              
            </tbody>
            <tfoot>
              <tr>
                @if(isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list_kid/1/2/'.$age_title.'/'.$variable[0]['event_id'])}}">View Complete List</a></td>
                @endif
                @if(!isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list_kid/1/2/'.$event_id)}}">View Complete List</a></td>
                @endif
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="col-sm-6">
          <h3><span>Female</span></h3>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Rank</th>
                <th>Athlete Name</th>
                <th>Event Points</th>
              </tr>
            </thead>
            <tbody>
              <!-- ngRepeat: (key, item) in tabs[1].content.female -->
              <?php foreach ($variable_f as $key => $value) { ?>
                  <tr class="ng-scope">
                  <td class="ng-binding"><?= $key + 1; ?></td>
                  <td><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>
                  <td class="ng-binding"><?= $value['event_point']; ?></td>
                </tr>
              <?php } ?>

            </tbody>
            <tfoot>
              <tr>
                @if(isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list_kid/2/2/'.$age_title.'/'.$variable[0]['event_id'])}}">View Complete List</a></td>
                @endif
                @if(!isset($age_title))
                <td class="tb-foot" colspan="4"><a target="_blank" href="{{url('/complete_m_rank_list_kid/2/2/'.$event_id)}}">View Complete List</a></td>
                @endif
              </tr>
            </tfoot>
          </table>
        </div>
        
      </div>
    </div>
    <div class="tab-pane fade" id="overall-ranking2" role="tabpanel" aria-labelledby="nav-profile-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking3" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking4" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
    <div class="tab-pane fade" id="overall-ranking5" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
  </div>
<?php } ?>
@endif
<script>
    $(".insufficient").click(function () {
        var has = $(this).hasClass('insufficient-active');
        if (has == true)
        {
            $(this).removeClass('insufficient-active');
            $(this).children("span").hide();
        }else {
            $(this).addClass('insufficient-active');
            $(this).children("span").show();
        }
    });
</script>