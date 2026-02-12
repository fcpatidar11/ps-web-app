<section class="team_vivew_all">
  <div class="container">

    <div class="row align-items-center">
      <div class="col-sm-3">
          <div class="nav-btn pre-btn">
            <?php if (isset($previous_button)) { ?>
            <a href="{{url('/rankings/'.$pre_event['id'])}}"> <span>{{ $pre_event['event_name'] }}</span> </a>
            <?php } ?>
          </div>
      </div>
      <div class=" col-sm-6">
       <h3 class="ss_title"> <span id="current_event"></span></h3> 
     </div>
     <div class="col-sm-3">
        <div class="nav-btn next-btn">
          <?php if ( isset($nxt_button) ) { ?>
          <a href="{{url('/rankings/'.$next_event['id'])}}"> <span>{{ $next_event['event_name'] }}</span> </a>
          <?php  } ?>
        </div>
    </div>
  </div>
</div>
</section>