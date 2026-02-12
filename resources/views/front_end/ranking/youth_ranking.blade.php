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

</style>

@endsection

@section('main_content')


@if(isset($empty))


@endif()

@if(!isset($empty))

<!-- ranking top filter -->
<section class="ranking_top_filter">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="row">
          <div class="col-sm-4">
            <select name="event_year" class="form-control" id="myselect">
              <?php foreach ($year as $key => $value) { ?>

                <option value="{{ $value['event_year'] }}" @if(isset($selected_year)) @if($selected_year['event_year']  == $value['event_year'])selected  @endif @endif >{{ $value['event_year'] }}</option> 
              <?php } ?>
            </select>
          </div>
          <div class="col-sm-8">
              <p id="select_event"></p>
          </div>
        </div> 
      </div>
    </div> 
  </div>
</section>

@if(isset($hidden_id))
<input type="hidden" id="hidden_id" value="<?= $hidden_id; ?>">
@endif

<section class="team_vivew_all">
  <div class="container">

    <div class="row align-items-center">
      <div class="col-sm-3">
          <div class="nav-btn pre-btn">
            <span id="previous_event"></span>
          </div>
      </div>
      <div class=" col-sm-6">
       <h3 class="ss_title"> <span id="current_event"></span></h3> 
     </div>
     <div class="col-sm-3">
        <div class="nav-btn next-btn">
          <span id="next_event"></span>
        </div>
    </div>
  </div>
</div>
</section>

<section class="ranking_list">
  <div class="container">
    <nav class="ranking_list_top_tab">
      <div class="nav nav-tabs" id="nav-tab" role="tablist">
        <a class="nav-item nav-link active" id="nav-overall-ranking" data-toggle="tab" href="#overall_ranking" role="tab" aria-controls="nav-home" aria-selected="true">Overall Ranking</a>
        <a class="nav-item nav-link" id="nav-event-ranking" data-toggle="tab" href="#event_ranking" role="tab" aria-controls="nav-profile" aria-selected="false">Event Points</a>

      </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
      <div class="tab-pane fade show active" id="overall_ranking" role="tabpanel" aria-labelledby="nav-overall-ranking">
        <div class="ranking_all_data_list">
          <p id="tbl_data"></p>

        </div>
      </div>
      <div class="tab-pane fade" id="event_ranking" role="tabpanel" aria-labelledby="nav-event-ranking">

        <div class="ranking_all_data_list">

          <p id="tbl_data2"></p>
          
        </div>
      </div>
    </div>
  </div>
</section>

@endif

@endsection

@section('css_js_down')

<script>


$(document).ready(function(){
   var year = $( "#myselect" ).val();
   var nxt_pri = $( "#hidden_id" ).val();

   if (nxt_pri ==undefined) {
    $('#next_event').html('');
    $.ajax({
      url:"events_list_young/"+year,
      type:"get",
      dataType:'html',
      success:function(data){

        $('#select_event').html(data);
      }
    });

   }else{

    $.ajax({
      url:"events_filter_2/"+year+"/"+nxt_pri,
      type:"get",
      dataType:'html',
      success:function(data){

        $('#select_event').html(data);
      }
    });
   }

});
</script>

<script>

$(document).ready(function(){
   

   $("#nav-event-ranking").click(function(){

    var year = $("#myselect").val();
    var event_title = $("#current_event_title").val();


      $.ajax({
      url:"ranking_events_youth/"+event_title+"/"+year,
      type:"get",
      dataType:'html',
      success:function(data){

        $('#tbl_data2').html(data);
      }
    });
});

});
</script>

<script>

$(document).ready(function(){
   $("#nav-event-ranking").click(function(){
   $("#current_event_title").change(function(){

    alert(2)

      var event_title_2 = $("#current_event_title").val();
      var year_event = $( "#myselect" ).val();

      var event_title_2_event =$("#current_event_title option:selected").text();

     $('#current_event').html(event_title_2_event);

    $.ajax({
      url:"ranking_events/"+event_title_2+"/"+year_event,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#tbl_data2').html(data);
      }
    });

  });
});

});
</script>

<script>
function overall_age_group(age_group) {
  var year = $("#myselect").val();
  var event_title = $("#current_event_title").val();

    $.ajax({
      url:"ranking_overall_age_group_young/"+event_title+"/"+year+"/"+age_group,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#tbl_data').html(data);
      }
    });
  
}
</script>

<script>
function event_age_group(age_group) {
  var year = $("#myselect").val();
  var event_title = $("#current_event_title").val();

    $.ajax({
      url:"ranking_event_age_group_youth/"+event_title+"/"+year+"/"+age_group,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#tbl_data2').html(data);
      }
    });
  
}
</script>

<script>

$(document).ready(function(){
   
$("#myselect").change(function(){
  var year = $( "#myselect" ).val();
  
  $.ajax({
      url:"events_filter/"+year,
      type:"get",
      dataType:'html',
      success:function(data){

        $('#select_event').html(data);
      }
    });
});

});
</script>

@endsection