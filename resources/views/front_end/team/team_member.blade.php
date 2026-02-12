@extends('master_front')

@section('title','')

@section('css_js_up')

<style type="text/css">
  .table td, .table th {
    padding: 0.68rem;
    vertical-align: top;
    border-top: 1px solid #dee2e6;
}
	
.arrow-down {
    color: #ff0000;
}
.arrow-up {
    color: #4caf50;
}
.arrow-down,.arrow-up {
    position: relative;
    padding-left: 15px;
}


.arrow-down:before {
    content: "\f0dd";
    color: #ff0000;
}
.arrow-up:before {
    content: "\f0de";
    color: #4caf50;
    top: 14px;
}
.arrow-down:before, .arrow-up:before {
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
.pr_extra {
    background: #000;
    border: 1px solid #000;
}
</style>

@endsection



@section('main_content')

<input type="hidden" id="athlete_name" value="<?= str_replace("/","____", $data['athlete_name'] ) ?>">
@if(isset($yr_val_kid) && count($yr_val_kid) != 0)
<input type="hidden" id="myInput" value="1">
<input type="hidden" id="yr_data_1st" value="<?=$yr_val_kid[0]; ?>">
@endif
@if(isset($yr_val_athlete) && count($yr_val_athlete) != 0)
<input type="hidden" id="yr_data_1st" value="<?=$yr_val_athlete[0]; ?>">
<input type="hidden" id="myInput" value="0">
@endif
@if(isset($yr_val_youth) && count($yr_val_youth) != 0)
<input type="hidden" id="yr_data_1st" value="<?=$yr_val_youth[0]; ?>">
<input type="hidden" id="myInput" value="2">
@endif


<p id="data"></p>
      

@endsection

@section('css_js_down')


<script type="text/javascript">

  function getval(sel)
  {
    var player= $('#athlete_name').val();
    var radio= $('#myInput').val();
        $.ajax({
          url:"athlete_details/"+sel.value+"/"+radio+"/"+player,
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


    var player= $('#athlete_name').val();
    var year = $('#yr_data_1st').val();
    var radio= $('#myInput').val();

    $.ajax({
          url:"athlete_details/"+year+"/"+radio+"/"+player,
          type:"get",
          dataType:'html',
          success:function(data){
            $('#data').html(data);
            //$('.pr_new_class').removeClass('pr_extra');
           // alert(111);
          }
        });
  });
</script>



@endsection