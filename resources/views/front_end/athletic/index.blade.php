@extends('master_front')

@section('title','')

@section('css_js_up')

<style>
  div#show_loading_image {
    position: fixed;
    background: rgba(0,0,0,0.9);
    left: 0;
    right: 0;
    text-align: center;
    top: 0;
    bottom: 0;
    z-index: 99999;
    display:none;
  }
  #show_loading_image img {
  max-width:120px;
  position: absolute;
  top:50%;
  left:50%
  transform: translate(50%, 50%);
  }
</style>
@endsection



@section('main_content')



<section class="athletes_list">
  <div class="container">
    <h3 class="ss_title"> Athletes  </h3>
    <!-- athlets list -->
    <div class="athletes_list_top">
       <div class="row">
        <div class="col-md-2">
          <div class="form-group">
            <select class="form-control" id="gender">
              <option>Select Gender</option>
              <option value="M ">Male</option>
              <option value="F ">Female</option>
            </select>
          </div> <br>
        </div>
        <div class="col-md-2">
         <div class="form-group">
          <select class="form-control" id="age">
            <option> Age Category</option>
                <option value="4-5">4-5</option>
                <option value="6-7">6-7</option>
                <option value="8-9">8-9</option>
                <option value="10-11">10-11</option>
                <option value="12-13">12-13</option>
                <option value="14-16">14-16</option>
                <option value="17-19">17-19</option>
                <option value="20-29">20-29</option>
                <option value="30-34">30-34</option>
                <option value="35-39">35-39</option>
                <option value="40-44">40-44</option>
                <option value="45-49">45-49</option>
                <option value="50-54">50-54</option>
                <option value="55-59">55-59</option>
                <option value="60+">60+</option>
          </select>
        </div>
      </div>
        <?php //foreach ($age as $key => $value) { ?>
            <!--  <option value=" // $value["group_title"]; ?>"> //$value["group_title"]; ?></option> -->
            <?php //} ?>
      
      
      <div class="col-md-4"></div>

      <div class="col-md-3">
        <input type="text" class="form-control" placeholder="Search Athlete" id="Search">
      </div>
      <div class="col-md-1"> 
        <input type="submit" name="submit" value="Search" class="btn btn-primary filter">
      </div>
    </div>
</div>

<!-- Athletes Total Results  -->
<div class="athletes_total_result">
  <b>Total Results: </b> <b><span style="color: red;" id="total_res"></span></b>
</div>
<p id="data"></p>

</div>
</section>


<div id="show_loading_image">
<img class="lazyload" data-src="{{ url('/').'/assets/front/assets/img/laoding.gif' }}" title="Classical Badge">
</div>

@endsection

@section('css_js_down')

<script> 
        $(document).ready(function() { 
            
            $('#Search').keypress(function(event){
                var keycode = (event.keyCode ? event.keyCode : event.which);
                if(keycode == '13'){
                    
                          var gender =  $("#gender").val();
                          var age =  $("#age").val();
                          var Search =  $("#Search").val();
             
                          var res = gender.concat(age);
                    
                            $.ajax({
                            url:"athletes_filter/"+res+"/"+Search,
                            type:"get",
                            dataType:'html',
                            success:function(data){
                              $('#data').html(data);
                            }
                          });


                }
            });
            
            
            $(".filter").click(function() { 
                $('#show_loading_image').show();
                var gender =  $("#gender").val();
                var age =  $("#age").val();
                var Search =  $("#Search").val();

              var res = gender.concat(age);
			  
                $.ajax({
                url:"athletes_filter/"+res+"/"+Search,
                type:"get",
                dataType:'html',
                success:function(data){

                $('#show_loading_image').hide();
                $('#data').html(data);
                },error:function(err){
                $('#show_loading_image').hide();
                }
              });
            }); 
        }); 
    </script> 

    <script>
    $(document).ready(function(){
      /*$("#Search").keyup(function(){
        var Search =  $("#Search").val();

            $.ajax({
          url:"athletes_filter_2/"+Search,
          type:"get",
          dataType:'html',
          success:function(data){

            $('#data').html(data);
          }
        });
      });*/
    });
  </script>

@endsection