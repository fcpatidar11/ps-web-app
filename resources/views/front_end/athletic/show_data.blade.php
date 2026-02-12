

<?php if (!empty($data)) { ?>

<?php  $count = $total; 
$page = ceil(( $count / 50 )) ; 

 ?>

 <input type="hidden" value="<?= $count; ?>" id="pagesss">

 <input type="hidden" value="<?= $page; ?>" id="page_length">

 <input type="hidden" value="1" id="nxt_pre">
<?php foreach ($data as $key => $value) { ?>
<div class="athletes_list_item" id="show_data_<?= $key; ?>" style="text-align: center;" >
  <div class="row align-items-center" >
    <div class="col-md-3">
      <a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) ) )  }}"><img data-src="@if(!empty($value->image)) {{url('/'.$value->image)}} @endif @if(empty($value->image)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif  " class="img-fluid lazyload" alt="Cinque Terre" ></a>
    </div>
    <div class="col-md-9 mbl">
      <h3 style="text-align: left;"><b><a href="{{ url('athlete_name/'. str_replace("/","____",( preg_replace('/\s+/', '_', $value->athlete_name) ) )  )  }}" style=" color:#ff6027"><?= $value->athlete_name; ?></a></b></h3>

      <hr class="hr">
      <div class="row">
        <div class="col-md-7" style=" margin-right:-14px;">
          <div style="margin-right: 12px;">
            <div class="row">

              <div class="col-4  span_style" align="center">
                <span class="value"> <?= $value->age_category; ?> </span>
                <br>
                <span class="key"> AGE CATEGORY</span>
              </div>
              <div class="col-4 span_style" align="center">
                <span class="value"><?= $value->total_races; ?> </span>
                <br>
                <span class="key"> TOTAL RACES</span>
              </div>
              <div class="col-4 span_style" align="center">
                <span class="value"><?= $value->overall_wins; ?> </span>
                <br>
                <span class="key"> OVERALL WINS</span>
              </div>
            </div>
            <div class="row">

              <div class="col-4 span_style" align="center">
                <span class="value"> <?= $value->top3_finishes; ?> </span>
                <br>
                <span class="key"> TOP 3 FINISHES</span>
              </div>
              <div class="col-4 span_style" align="center">
                <span class="value"><?= $value->top10_finishes; ?></span>
                <br>
                <span class="key"> TOP 10 FINISHES</span>
              </div>
              <div class="col-4 span_style" align="center">
                <span class="value"><?= $value->category_wins; ?></span>
                <br>
                <span class="key">CATEGORY WINS</span>
              </div>
              
            </div>
          </div>
        </div>

        <div class="col-md-5">
          <div class="row">

            <div class="col-6  span_style text-center pad" id="tab" style=" border-left:1px solid #dad2d0; border-right:1px solid #dad2d0; ">
             <span class="value1"> <?= $value->current_overall_rank; ?>
              <?php if ($value->current_overall_rank_status >0) { ?>
              <sup class="sup">
                <span style="color:#3FFF33 ;"> + <?= $value->current_overall_rank_status; ?> </span>
              </sup>
              <?php } if ($value->current_overall_rank_status < 0) { ?> 
              <sup class="sup">
                <span style="color:#ff0000 ;"><?= $value->current_overall_rank_status; ?> </span>
              </sup>
              <?php } ?>
              <?php  if ($value->current_overall_rank_status == 0) { ?>
              <sup class="sup">
                <span style="color:#dad2d0 ;"> --- </span>
              </sup>
              <?php } ?>
              </span>
              <br>
              <span id="span1" class="key">CURRENT OVERALL RANK </span>
            </div>
            
            <div class="col-6 text-center pad span_style" id="tab">
              <span class="value1"> <?= $value->current_category_rank; ?>
              <?php if ($value->current_category_rank_status >0) { ?>
              <sup class="sup">
                <span style="color:#3FFF33 ;"> + <?= $value->current_category_rank_status; ?> </span>
              </sup>
              <?php } if ($value->current_category_rank_status < 0) { ?> 
              <sup class="sup">
                <span style="color:#ff0000 ;"><?= $value->current_category_rank_status; ?> </span>
              </sup>
              <?php } ?>
              <?php  if ($value->current_category_rank_status == 0) { ?>
              <sup class="sup">
                <span style="color:#dad2d0 ;"> ---  </span>
              </sup>
              <?php } ?>
              </span>
              <br>
            <span id="span1" class="key">CURRENT CATEGORY RANK</span>
          </div>

          <hr>
          <div class="col-6 span_style text-center pad" id="tab" style=" border-left:1px solid #dad2d0; border-top:1px solid #dad2d0; border-right:1px solid #dad2d0; ">
            <div style="margin-top:12px;">
              <span class="value1"><?= number_format($value->mrp, 2);  ?></span>
              <br>
              <span id="span1" class="key">POINTS (MRP)</span>
            </div>
          </div>
          <div class="col-6 span_style text-center pad" id="tab" style="border-top:1px solid #dad2d0;">
            <div style="margin-top:12px;">
              <span class="value1"><?=  number_format($value->arp, 2) ?> </span>
              <br>
              <span id="span1" class="key">(ARP)</span>
            </div>
          </div>
          <table class="table">

          </table>

        </div>
      </div>
    </div>
    <br>
  </div>
</div>
</div>
</div>

<?php  } ?>
<?php } ?>

<nav aria-label="Page navigation example">
  <ul class="pagination justify-content-center">
    <li class="page-item">
      <a class="page-link previous_button">Previous</a>
    </li>
    <?php for($i=1; $i<=$page; $i++ ){ ?>
         <li class="page-item tab_<?= $i; ?>"><a class="page-link"  onclick="myFunction('<?= $i; ?>')"><?= $i; ?></a></li>
    <?php  } ?>
    
    <li class="page-item">
      <a class="page-link next_button" >Next</a>
    </li>
  </ul>
</nav>

<script type="text/javascript">
  $(document).ready(function(){

    var count = $('#pagesss').val();

    for (var i = 0; i <= count; i++) {
        $('#show_data_'+i).hide();
        $('.tab_'+i).hide();
      }

      for (var i = 1; i <= 10; i++) {
        $('.tab_'+i).show();
      }

      for (var i = 0; i <= 49; i++) {
        $('#show_data_'+i).show();
      }

  });

  $(document).ready(function(){

     $(".previous_button").click(function(){
      var count = $('#nxt_pre').val();

      var pre = parseInt(count) - 1;

      if (pre == 0) {
        myFunction(pre + 1);
      }else{
        $('#nxt_pre').val(pre);
        myFunction(pre);
      }
      
    });

  });

  $(document).ready(function(){

     $(".next_button").click(function(){
      var count = $('#nxt_pre').val();
      var page_length = $('#page_length').val();

      var nxt = parseInt(count) + 1;

      if (nxt <= page_length) {
        $('#nxt_pre').val(nxt);

        myFunction(nxt);
      }else{
        myFunction(nxt - 1);
      }
      
    });

  });

  function myFunction(id) {
	 var offset = id; 
     var x = Math.trunc( id / 10 );

     var tab_start = x *10 + 1 ;
     var tab_end = tab_start + 9;

      $('#nxt_pre').val(id);


      var count = $('#pagesss').val();

      for (var i = 0; i <= count; i++) {
        $('.tab_'+i).hide();
      } 

     for (var i = tab_start; i <= tab_end; i++) {
        $('.tab_'+i).show();
      }

      var page_from = (id * 50) - 50;

      for (var i = 0; i < count; i++) {
        $('#show_data_'+i).hide();
      }

      for (var i = page_from; i < (id * 50); i++) {
        $('#show_data_'+i).show();
      }
	  
			  var gender =  $("#gender").val();
			  var age =  $("#age").val();
			  var Search =  $("#Search").val();
			  if(Search==""){
			  	Search = 'blank';
			  }	
              var res = gender.concat(age);
			  
                $.ajax({
                url:"athletes_filter/"+res+"/"+Search+"/"+offset,
                type:"get",
                dataType:'html',
                success:function(data){

                  $('#data').html(data);
                }
              });
    }

</script>


<script type="text/javascript">
  $(document).ready(function(){
    var count = <?= $total; ?>;
    $('#total_res').html(count);
  });
</script>