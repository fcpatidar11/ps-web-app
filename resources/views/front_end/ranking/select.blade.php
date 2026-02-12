<select  class="form-control" id="current_event_title">
  <?php foreach ($data as $key => $value) { ?>
        <option value="{{$value->event_id}}" <?php if (isset($nxt_pri) && $nxt_pri == $value->event_id ) {
          echo "selected";
        } ?>>{{$value->event_name}}</option>
    <?php  } ?>
</select>

@if(!isset($kids))
 <script>
$(document).ready(function(){
   var year = $( "#myselect" ).val();

   var event_title = $("#current_event_title").val();
   var event_title_2 =$("#current_event_title option:selected").text();

   $('#current_event').html(event_title_2);

   $.ajax({
      url:"ranking_overall/"+event_title+"/"+year,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#tbl_data').html(data);
      }
    });

   $.ajax({
      url:"ranking_nxt_btn/"+event_title+"/"+year+"/0",
      type:"get",
      dataType:'html',
      success:function(data){
        $('#next_event').html(data);
      }
    });

   $.ajax({
      url:"ranking_pre_btn/"+event_title+"/"+year+"/0",
      type:"get",
      dataType:'html',
      success:function(data){
        $('#previous_event').html(data);
      }
    });
});
</script>


<script>
$(document).ready(function(){
  $("#current_event_title").change(function(){
    var event_title = $("#current_event_title").val();
    var year = $( "#myselect" ).val();

    var event_title_2 =$("#current_event_title option:selected").text();


   $('#current_event').html(event_title_2);

    $.ajax({
      url:"ranking_overall/"+event_title+"/"+year,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#tbl_data').html(data);
      }
    });

    $.ajax({
      url:"ranking_nxt_btn/"+event_title+"/"+year+"/0",
      type:"get",
      dataType:'html',
      success:function(data){
        $('#next_event').html(data);
      }
    });

   $.ajax({
      url:"ranking_pre_btn/"+event_title+"/"+year+"/0",
      type:"get",
      dataType:'html',
      success:function(data){
        $('#previous_event').html(data);
      }
    });


  });
});
</script>

@endif

@if(isset($kids))

<script>
$(document).ready(function(){
   var year = $( "#myselect" ).val();

   var event_title = $("#current_event_title").val();
   var event_title_2 =$("#current_event_title option:selected").text();

   $('#current_event').html(event_title_2);

   $.ajax({
      url:"ranking_overall_kids/"+event_title+"/"+year,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#tbl_data').html(data);
      }
    });

   $.ajax({
      url:"ranking_nxt_btn/"+event_title+"/"+year+"/1",
      type:"get",
      dataType:'html',
      success:function(data){
        $('#next_event').html(data);
      }
    });

   $.ajax({
      url:"ranking_pre_btn/"+event_title+"/"+year+"/1",
      type:"get",
      dataType:'html',
      success:function(data){
        $('#previous_event').html(data);
      }
    });
});
</script>


<script>
$(document).ready(function(){
  $("#current_event_title").change(function(){
    var event_title = $("#current_event_title").val();
    var year = $( "#myselect" ).val();

    var event_title_2 =$("#current_event_title option:selected").text();

   $('#current_event').html(event_title_2);

    $.ajax({
      url:"ranking_overall_kids/"+event_title+"/"+year,
      type:"get",
      dataType:'html',
      success:function(data){
        $('#tbl_data').html(data);
      }
    });

    $.ajax({
      url:"ranking_nxt_btn/"+event_title+"/"+year+"/1",
      type:"get",
      dataType:'html',
      success:function(data){
        $('#next_event').html(data);
      }
    });

   $.ajax({
      url:"ranking_pre_btn/"+event_title+"/"+year+"/1",
      type:"get",
      dataType:'html',
      success:function(data){
        $('#previous_event').html(data);
      }
    });


  });
});
</script>



@endif
