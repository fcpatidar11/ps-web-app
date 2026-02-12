@extends('master_front')

@section('title','')

@section('css_js_up')

<style type="text/css">
  .gr-table table tr td.arrow-down {
    color: #ff0000;
}
.gr-table table tr td.arrow-up {
    color: #4caf50;
}
.gr-table table tr td.arrow-down, .gr-table table tr td.arrow-up {
    position: relative;
    padding-left: 15px;
}
.gr-table table tr td {
    color: #444444;
    text-align: left;
}
.gr-table table tr th, .gr-table table tr td {
    padding: 10px 10px;
    font-size: 13px;
    letter-spacing: 0.5px;
}

.gr-table table tr td.arrow-down:before {
    content: "\f0dd";
    color: #ff0000;
}
.gr-table table tr td.arrow-up:before {
    content: "\f0de";
    color: #4caf50;
    top: 14px;
}
.gr-table table tr td.arrow-down:before, .gr-table table tr td.arrow-up:before {
    position: absolute;
    left: 0px;
    top: 8px;
    font-size: 13px;
    font-family: FontAwesome;
    bottom: 0;
    margin: auto;
    vertical-align: middle;
    display: inline-block;
}
  @media only screen and (max-width: 1200px) {
	  #example_filter {
		  margin-left: 310px !important;
	  }
  }
  @media only screen and (max-width: 990px) {
	  #example_filter {
		  margin-left: 195px !important;
	  }
	  #example_wrapper {
		  margin-top: -6%;
	  }
  }
  @media only screen and (max-width: 765px) {
	  #example_filter {
		  margin-left: 362px !important;
	  }
	  #example_wrapper {
		  margin-top: -10%;
	  }
  }
  @media only screen and (max-width: 540px) {
	  #example_filter {
		  margin-left: 0 !important;
	  }
  }
</style>



<style type="text/css">
	#example_length{
		display: none;
	}

	.page-link:hover {
		padding: 3px 5px !important;
	    width: auto;
	    min-width: 25px;
	    height: 32px;
	    background: #ff6027 !important;
	    color: #fff !important;
	    text-align: center;
	    display: inline-block;
	    margin: 0 1px;
	    border-radius: 5px;
	    vertical-align: middle;
	    line-height: 26px;
	    font-size: 12px !important;
	}

	.page-item.active .page-link {
	    color: #fff !important;
	    font-weight: bold;
	    background: #000 !important;
	}
	.paginate_button  {
	    width: auto;
	    min-width: 25px;
	    height: 32px;
	    background: #ff6027 !important;
	    color: #fff !important;
	    text-align: center;
	    display: inline-block;
	    margin: 0 1px;
	    border-radius: 5px;
	    vertical-align: middle;
	    line-height: 26px;
	    font-size: 12px !important;
	}
	.ng-binding i{
		color:#ff6027;
		float: right;
	}
	.ng-binding i{
		color:#ff6027;
		float: right;
	}
	.ng-binding i span{
		position: absolute;
		font-size: 12px;
		left: 68%;
		color: #595858;
		border: 1px solid #474747;
		padding: 6px;
		background: #fff;
		display: none;
	}
	@media only screen and (max-width: 1200px) {
		.ng-binding i span{
			left: 62%;
		}
	}
	@media only screen and (max-width: 990px) {
		.ng-binding i span{
			left: 50%;
		}
	}
	@media only screen and (max-width: 765px) {
		.ng-binding i span{
			left: 33%;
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


@endsection

<?php 

if ($year->event_year >= 2020 ) {
	$tbl_year = "eventdata_". $year->event_year . "s";
}

// Check if table exists, if not try without 's'
try {
	DB::table($tbl_year)->limit(1)->get();
} catch (\Exception $e) {
	// Try without the 's' suffix
	try {
		$tbl_year_without_s = "eventdata_". $year->event_year;
		DB::table($tbl_year_without_s)->limit(1)->get();
		$tbl_year = $tbl_year_without_s;
	} catch (\Exception $e2) {
		// Table doesn't exist, set to original name to handle gracefully in queries
		$tbl_year = "eventdata_". $year->event_year . "s";
	}
}

?>

@section('main_content')
<br><br>
<div class="container" >
	<h3 class="ss_title">@if($flag=='overall') OVERALL RANKING @elseif($flag=='kid') KIDS RANKING @endif @if(isset($Age_group))- Age Group({{$Age_group}}) @endif</h3>
	<div class="row">
		<div class="col-md-8">
			<h4><?= $event_name['event_name']; ?></h4>
		</div>
		<div class="col-md-4">
		</div>
	</div>
<div class="gr-table row">
	

	@if(!isset($event))
		<div class="col-sm-12">
			<h3><span><?php if (isset($male)) {
				echo "Male";
			}else{
				echo "Female";
			} ?></span></h3>
			
		  <table class="table table-striped" id="example">
		    <thead>
		      <tr>
		        <th>Rank</th>
		        <th>+/-</th>
		        <th>Athlete Name</th>
		        <th>Point (MRP) </th>
		      </tr>
		    </thead>
		    <tbody>
            <?php
         $agetype = 0;
         if($flag == 'kid'){
          $agetype = 1;   
         }
        
        try {
            $total_event = DB::table($tbl_year)->groupBy('event_id')->where('event_date','<=', $event_date)->where('age_type', $agetype)->select('event_id', DB::raw('count(*) as total'))->get();
        } catch (\Exception $e) {
            $total_event = [];
        }
   
            $count_total_event = count($total_event);
             $divider = 1/2;
           
            ?>
		      <!-- ngRepeat: (key, item) in tabs[1].content.male -->
		      <?php foreach ($variable as $key => $value) { ?>

              <?php
        try {
            $total_athlete_event = DB::table($tbl_year)->groupBy('event_id')->where('event_date','<=', $event_date)->where('age_type', $agetype)->where('athlete', $value->athlete_name)->select('event_id', DB::raw('count(*) as total'))->get();
        } catch (\Exception $e) {
            $total_athlete_event = [];
        }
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
		            
		          </td>
		          <td><a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $value['athlete_name'])) }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>

		          <td class="ng-binding"><?=  number_format($value['mrp'] , 2); ?><?php  if($year['event_year'] >= 2020){ if($count_total_athlete_event < $count_total_event_div){echo '<i class="fa fa-exclamation-triangle insufficient" title="Athlete Does Not Meet ½ Participation Rate"><span>Athlete Does Not Meet ½ Participation Rate</span></i>';}?><?php }?></td>

		        </tr>
		      <?php } ?>
		      
		    </tbody>
		    <tfoot>
		      <tr>
		      </tr>
		    </tfoot>
		  </table>
		</div>

@endif
@if(isset($event))

		<div class="col-sm-12">
			<h3><span><?php if (!isset($male)) {
				echo "Female";
			}else{
				echo "Male";
			} ?></span></h3>
		  <table class="table table-striped" id="example">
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
                  <td class="ng-binding"><?= $key+1; ?></td>
                  <td><a href="{{ url('athlete_name/'.preg_replace('/\s+/', '_', $value['athlete_name'])) }}" class="ng-binding"><?= $value['athlete_name']; ?></a></td>
                  <td class="ng-binding"><?= $value['event_point']; ?></td>
                </tr>
              <?php } ?>
              
            </tbody>
          </table>
		</div>
@endif

</div>

</div>

@endsection

@section('css_js_down')


<script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>

<script type="text/javascript">
	$(document).ready(function() {
    $('#example').DataTable({
    	"pageLength": 50
    });

} );
</script>

<script type="text/javascript">
	var style = document.createElement('style');
		  style.innerHTML = `
		  #example_filter {
           margin-left: 362px;
		  }
		  #example_wrapper{
		  	margin-top: -5%;
		  }
		  `;
    
    document.head.appendChild(style);		  
</script>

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
@endsection