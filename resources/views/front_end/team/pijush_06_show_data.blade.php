<style>
    .insufficient{
        color:#ff6027;
        /*float: right;*/
        margin-left: 50px;
    }
    .insufficient span{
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
        .insufficient span{
            left: 20%;
        }
    }
    @media only screen and (max-width: 990px) {
        .insufficient span{
            left: -6%;
        }
    }
    @media only screen and (max-width: 765px) {
    #personal_over_show{ 
    margin-top:10px;
      display: block;
    }
        .insufficient span{
            left: 35%;
            z-index: 2;
        }
    }
    @media only screen and (max-width: 600px) {
        .insufficient span{
            left: 34%;
        }
    }
    @media only screen and (max-width: 560px) {
        .insufficient span{
            left: 25%;
        }
    }

    /*.athlete_img{
      height: 327px
    }*/

    .personal_badge_show_class{
      margin: 0 14px;
    }
  #personal_over_show img{
  height:35px;
  margin-right:5px;
  }
  .personal_badge_show_class img{
  height:58px;
 margin-right: 5px;
  }
  .hr.dd{
  margin-top:5px;
    margin-bottom:5px;
  }
  #personal_badge_show > div{
  flex-wrap: wrap;
  }
  .under_team_name h3{
    margin-bottom:0px;
    font-size: 1.55rem;
  }  
  .under_team_name .personal_badge_show_class img{
      height:50px;
  }
</style>

<?php 

$tbl_year = "eventdata_". $year . "s";

?>
<section class="athletes_list">
<div class="container">
    <h3 class="ss_title"> Athletes  </h3>
    <?php



    $age_type = isset($blue_light) ? $blue_light : 0;;

    $total_event = DB::table($tbl_year)->groupBy('event_id')->where('age_type', $age_type)->select('event_id', DB::raw('count(*) as total'))->get();
    $count_total_event = count($total_event);
    $divider = 1/2;

    $total_athlete_event = DB::table($tbl_year)->groupBy('event_id')->where('age_type', $age_type)->where('athlete', $name)->select('event_id', DB::raw('count(*) as total'))->get();
    $count_total_athlete_event = count($total_athlete_event);
    $count_total_event_div = round($count_total_event*$divider);
    ?>
    <!-- Athletes Total Results  -->

    <div class="athletes_list_items">
     <div class="athletes_list_item @if( !empty($under_team)) under_team_name @endif">
      <div class="row" >
        <div class="col-md-3">
          <img data-src="@if(!empty($variable[0]->image)) {{url('/'.$variable[0]->image)}} @endif @if(empty($variable[0]->image)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif " class="img-fluid athlete_img lazyload">
          <!--</a>-->
        </div>
        <div class="col-md-9 mbl @if( !empty($under_team)) under_team_name_two @endif ">
          <div class="row">
            <div class="col-md-6">
              <span id="personal_over_show"></span>
              {{-- <img src="{{ url('/assets/icon_player/golden-trophy.jpg') }}"  id="overall_achivment" title="vnfjvnjfdngnbgf" >

              <img src="{{ url('/assets/icon_player/silver-trophy.jpg') }}" onmouseover="bigImg(this)" onmouseout="normalImg(this)" id="category_achivment" > --}}

             <h3 style=" color:#ff6027"><b><?= $name; ?></b><?php if($year >= 2020){ if($count_total_athlete_event < $count_total_event_div){echo '<i class="fa fa-exclamation-triangle insufficient" title="Athlete Does Not Meet ½ Participation Rate"><span>Athlete Does Not Meet ½ Participation Rate</span></i>';}else{ echo '<i class="fa fa-star insufficient" title="Athlete Meets ½ Participation Rate"><span>Athlete Meets ½ Participation Rate</span></i>'; }?> <?php }?></h3>
             @if(isset($under_team_logo) && $under_team_logo !='' && $under_team !='')
             <div style="display:flex;" >
               {{-- <img src="{{ url('/assets/img/'.$under_team_logo) }}" width="80" height="60"> --}}
               <span style="color:#ff6027; font-size: 15px;"><b><?= $under_team; ?></b></span> 
             </div>
             @endif 
           </div>
           <div class="col-md-6 text-right ss_top_searc_a"> 

            <input type="hidden" id="athlete_name" value="<?= $name; ?>">
            <button class="btn personal_best btn-primary ">Personal Records</button>
            @if(isset($yr_val_kid))
            <input type="hidden" id="myInput" value="1">
            <input type="hidden" id="yr_data_1st" value="<?=$yr_name[0]; ?>">
            <button class="btn kids  btn-primary">Kids</button>
            @endif
              @if(isset($yr_val_youth))
            <input type="hidden" id="yr_data_1st" value="<?=$yr_val_youth[0]; ?>">
            <input type="hidden" id="myInput" value="2">
            <button class="btn  youth btn-primary">Youth</button>
            @endif
            @if(isset($yr_val_athlete))
            <input type="hidden" id="yr_data_1st" value="<?=$yr_val_athlete[0]; ?>">
            <input type="hidden" id="myInput" value="0">
            <button class="btn  overall btn-primary">Overall</button>
            @endif

          

            @if(isset($international_event_status) && !empty($international_event_status))
               <button class="btn  overall btn-primary">Global</button>
            @endif
            @if(isset($yr_val_both))
            <input type="hidden" id="yr_data_1st" value="<?=$yr_name[0]; ?>">
            <input type="hidden" id="myInput" value="2">
            <button class="btn kids  btn-primary pr_new_class">Kids</button>
              <button class="btn  youth btn-primary pr_new_class">Youth</button>
            <button class="btn  overall btn-primary pr_new_class">Overall</button>
          
            @endif

            
            <select class="form-control" id="yr_data" onchange="getval(this);">

            <?php foreach ($yr_name as $key => $value) { ?>
              <option value="<?= $value; ?>" <?php if ($selected_yaer == $value ) {
                echo "selected";
              } ?> ><?= $yr_show[$key]; ?></option>
            <?php } ?>
            </select>
          </div>
        </div>

        <hr class="hr dd">

        <input type="hidden" id="age_category_val" value="<?= $variable[0]->age_category; ?>">

<div class="row">
          <div class="col-md-7">
            <div style="margin-right: 12px;">
              <div class="row">

                <div class="col-4  span_style" align="center">
                  <span class="value"> <?php if (!empty($age_category)) {
                    echo $age_category;
                  }  ?> </span>
                  <br>
                  <span class="key"> AGE CATEGORY</span>
                </div>
                <div class="col-4 span_style" align="center">
                  <span class="value"><?= $total_races; ?> </span>
                  <br>
                  <span class="key"> TOTAL RACES</span>
                </div>
                <div class="col-4 span_style" align="center">
                  <span class="value"><?= $overall_wins; ?> </span>
                  <br>
                  <span class="key"> OVERALL WINS</span>
                </div>
              </div>
              <div class="row">

                <div class="col-4 span_style" align="center">
                  <span class="value"> <?= $top3_finishes; ?> </span>
                  <br>
                  <span class="key"> TOP 3 FINISHES</span>
                </div>
                <div class="col-4 span_style" align="center">
                  <span class="value"><?= $top10_finishes; ?></span>
                  <br>
                  <span class="key"> TOP 10 FINISHES</span>
                </div>
                <div class="col-4 span_style" align="center">
                  <span class="value"><?= $category_wins; ?></span>
                  <br>
                  <span class="key">CATEGORY WINS</span>
                </div>

              </div>
            </div>
          </div>

          <div class="col-md-5">
            <div class="row">

              <div class="col-6  span_style text-center pad" id="tab" style=" border-left:1px solid #dad2d0; border-right:1px solid #dad2d0; ">
               <span class="value1">
                @if(!empty($current_overall_rank))
                <?=  $current_overall_rank; ?>
                <?php if ($current_overall_rank_status >0) { ?>
                <sup class="sup">
                  <span class="arrow-up"> <?= abs($current_overall_rank_status);?></span>
                </sup>
                <?php }elseif($current_overall_rank_status < 0){ ?>
                <sup class="sup">
                  <span class="arrow-down"><?= abs($current_overall_rank_status);?></span>
                </sup>
                <?php }else{ ?>
                <sup class="sup">
                  <span>--</span>
                </sup>
                <?php } ?>
                @endif
                </span>
                <br>
                <span id="span1" class="key">CURRENT OVERALL RANK </span>
              </div>

              <div class="col-6 text-center pad span_style" id="tab">
                @if(!empty($current_category_rank))
                    <span class="value1"><?= $current_category_rank; ?>
                      
                    <?php if ($current_category_rank_status > 0) { ?>
                     <sup class="sub"><span class="arrow-up">  <?= abs($current_category_rank_status);?></span></sup>
                     <?php }elseif ($current_category_rank_status < 0){ ?>
                     <sup class="sub"><span class="arrow-down"><?= abs($current_category_rank_status);?> </span></sup>
                     <?php }else{ ?>
                     <sup class="sub"><span>-- </span></sup>
                     <?php } ?>
                     @endif
                    </span>
              <br>
              <span id="span1" class="key">CURRENT CATEGORY RANK</span>
            </div>
            <hr>

            <div class="col-6 span_style text-center pad" id="tab" style=" border-left:1px solid #dad2d0; border-top:1px solid #dad2d0; border-right:1px solid #dad2d0; ">
              <div style="margin-top:5px;">
                <span class="value1">
                  <?=  number_format($mrp , 2); ?>
            
          </span>
                <br>
                <span id="span1" class="key">POINTS (MRP)</span>
              </div>
            </div>
            <div class="col-6 span_style text-center pad" id="tab" style="border-top:1px solid #dad2d0;">
              <div style="margin-top:5px;">
                <span class="value1">
                 <?=  number_format($arp , 2); ?>
                </span>
                <br>
                <span id="span1" class="key">POINTS (ARP)</span>
              </div>
            </div>
            <table class="table">

            </table>

          </div>
        </div>

        <div class="personal_badge_show_class">
          <span id="personal_badge_show" ></span>
        </div>

        
        
      </div>
      <br>
    </div>
  </div>
</div>



</div>

@if(count($variable) != 0)

<div class="athletes_events_results">
 <h3 class="ss_title"> Event Results  </h3>

 <div class="athletes_events_results_list">
   <ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item">
      <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true"><span id="yr"></span></a>
      {{-- <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Personal Records</a> --}}
    </li>

  </ul>
  <div class="tab-content personal_overall_show" id="myTabContent" >
    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab"> 
      <div class="table-responsive">
        

        <table class="table table-hover table-striped" >
          <thead>
            <tr>
              <th>No</th>
              <th>Event Date</th>
              <th>Event Name</th>
              <th>Overall Rank</th>
              <th>Category Rank </th>
              <th>Bib #</th>
              <th>Age Category</th>
              <th>Distance</th>
              <th>Speed</th>
              <th>Time</th>
              <th>Point</th>
              
            </tr>
          </thead>

          <tbody>
            <?php foreach ($variable as $key => $value) { ?>
            <tr>
              <td><?= $total_races - $key; ?></td>
              <td> <?= date('M d, Y', strtotime($value->ev_date)); ?></td>
              <td><?= $value->event_name; ?></td>
              <td> @if($value->overall_rank !=0) {{ $value->overall_rank }} @else N/A @endif </td>
              <td>  @if($value->category_rank !=0) {{ $value->category_rank }} @else N/A @endif </td>
              <td><?= $value->bib; ?></td>
              <td><?= $value->age_category; ?></td>
              <td><?= $value->distance; ?></td>
              <td><?= $value->speed; ?></td>
              <td><?= $value->time; ?></td>
              <td><?= $value->points; ?></td>
              
              
            </tr> 
            <?php } ?>
          </tbody>
        </table>


       

      </div>
    </div>
  </div>



</div>
  </div>
</div>


@endif

<script type="text/javascript">
         $(document).ready(function(){

          var year2 = <?= $year; ?>;           
          $('#yr').html(year2);

          });
       </script>

</section>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <span id="personal_best_data"></span>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php

if(isset($agew ) && $agew  !=''){
  ?>

<div class="row">
<?php foreach ($agew as $key => $value){?>
  <input name="<?php echo $key; ?>" type="hidden" class="age_events" events="<?php echo $value->event_id; ?>" value="<?php echo $value->year; ?>">
  <?php } ?>
</div>



  <?php
}
?>

<script>

  var radio= $('#myInput').val();
  var player= $('#athlete_name').val();
  var year = $('#yr_data').val();
  $.ajax({
      url:"personal_cup_show/"+player+"/"+radio+"/"+year,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#personal_over_show').html(data);
       
       if(data == ''){
        callafterLoad('error');
       }else{
        callafterLoad(1);
       }
        
        
      },
      error:function(error){
        callafterLoad('error')
      }
    });


  $.ajax({
      url:"personal_badge_show/"+player+"/"+radio+"/"+year,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#personal_badge_show').html(data);
      }
    });



  $( ".personal_best" ).click(function() {

    var radio= $('#myInput').val();
    var player= $('#athlete_name').val();
    var year = $('#yr_data').val();

    $.ajax({
          url:"personal_best/"+radio+"/"+player+"/"+year,
          type:"get",
          dataType:'html',
          success:function(data){
            $('.personal_overall_show').html('');
            $('#yr').html('');
            $('#yr').html('Personal Records');
            $('.personal_overall_show').html(data);
          }
        });

    });

function bigImg(x) {

  $('#personal_best_data').html('');

  var radio= $('#myInput').val();
  var player= $('#athlete_name').val();
  var year = $('#yr_data').val();

  $('#exampleModal').modal("show");

  $.ajax({
      url:"personal_cup/"+radio+"/"+player+"/"+year+"/"+x.id,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#personal_best_data').html(data);
      }
    });

  //swal( x.id );
}

function normalImg(x) {
 // swal( x.id );
 // swal.close()
}

  $( ".kids" ).click(function() {
    $("#myInput").val("1");
    var radio= $('#myInput').val();
    var player= $('#athlete_name').val();
    var year = $('#yr_data').val();
    var year2 = $.trim($('#yr_data').text());


    $.ajax({
          url:"athlete_details_overall/"+radio+"/"+player,
          type:"get",
          dataType:'html',
          success:function(data){
            $('#data').html(data);
            $('.pr_new_class').removeClass('pr_extra');
            $( ".kids" ).addClass('pr_extra');
         
          }
        });
    });

    $( ".overall" ).click(function() {
    $("#myInput").val("0");
    var radio= $('#myInput').val();
    var player= $('#athlete_name').val();
    var year = $('#yr_data').val();
    var year2 = $.trim($('#yr_data').text());


    $.ajax({
      url:"athlete_details_overall/"+radio+"/"+player,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#data').html(data);
        $('.pr_new_class').removeClass('pr_extra');
        $( ".overall" ).addClass('pr_extra');

      }
      });
      });

      $( ".youth" ).click(function() {
      $("#myInput").val("2");
      var radio= $('#myInput').val();
      var player= $('#athlete_name').val();
      var year = $('#yr_data').val();
      var year2 = $.trim($('#yr_data').text());


      $.ajax({
      url:"athlete_details_overall/"+radio+"/"+player,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#data').html(data);
        
        $('.pr_new_class').removeClass('pr_extra');
        $( ".youth" ).addClass('pr_extra');

      }
      });
      });

      function callafterLoad(north){
      var player= $('#athlete_name').val();
      var agetype = 0;

      if(north == 'error'){
      var selectedtext = $('.pr_extra').text();
     
      if(selectedtext == 'kids'){
        agetype = 1;
      }else if(selectedtext == 'youth'){
        agetype = 2;
      }
      var i = 1;
      $('.age_events').each(function(){
      var agetypelength =  $('.age_events').length;
      var name = $(this).attr('name');
      var val = $(this).val();
      var events = $(this).attr('events');

      if(selectedtext == '' && agetypelength == 2 && i == 2 || selectedtext == 'Overall' && agetypelength == 2 && i == 2 || selectedtext == 'Youth' && agetypelength == 2 && i == 2  ){
      $.ajax({
        url:"personal_cup_show/"+player+"/"+1+"/"+val,
        type:"get",
        dataType:'html',
        success:function(data){
        $('#personal_over_show').html(data);
        },
        error:function(error){
        }
      });

      }

      i++;
      })

      }


    }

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