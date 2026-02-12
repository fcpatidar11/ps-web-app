<div class="row">
    <div class="input-field col s6">
        <input  id="first_name" placeholder="name" name="name" value="<?= $data['name']; ?>" type="text" class="validate">
        <b><p style="color: red;" id="name2"></p></b>
    </div> 
 </div> 

 <input type="hidden" name="id" value="<?= $data['id'];  ?>">

 
<div class="row">
    <div class="input-field col s6">
        <input  id="leader_password" placeholder="Leader password" autocomplete="off" name="leader_password" value="<?= $data['leader_password']; ?>" type="text" class="validate">
        <b><p style="color: red;" id="leader_password_msg"></p></b>
    </div>
</div>

<div class="row">
    <div class="input-field col s6">
        <input  id="leader_email" placeholder="Leader email" autocomplete="off" name="leader_email" value="<?= $data['leader_email']; ?>" type="email" class="validate">
        <b><p style="color: red;" id="leader_email_msg"></p></b>
    </div>
</div>

<div class="row">
  <div class="input-field col s6">
      <input  name="leader_phone" placeholder="Leader Phone" type="text" class="validate" value="<?= $data['leader_phone']; ?>">
  </div>
 </div>

 <div class="col m6">
    <p>
    <label>
        <input name="leader_email_status" value="1" type="radio"   class="radio_button" @if($data['leader_email_status'] ==  1) checked @endif/>
        <span>Active Leader Email</span>
    </label>
    </p>
</div>
<div class="col m6">
    <p>
    <label> 
        <input name="leader_email_status" value="0"  type="radio" class="radio_button" @if($data['leader_email_status'] == 0) checked @endif/>
        <span>Decative Leader Email</span>
    </label>
    </p>
</div>

 <div class="col m6">
    <p>
    <label>
        <input name="leader_phone_status" value="1" type="radio"   class="radio_button" @if($data['leader_phone_status'] == 1) checked @endif />
        <span>Active Leader Phone</span>
    </label>
    </p>
</div>
<div class="col m6">
    <p>
    <label> 
        <input name="leader_phone_status" value="0"  type="radio" class="radio_button" @if($data['leader_phone_status'] == 0) checked @endif/>
        <span>Decative Leader Phone</span>
    </label>
    </p>
</div>

 <div class="col m6">
    <p>
    <label>
        <input name="leader_information_status" value="1" type="radio" @if($data['leader_information_status'] == 1) checked @endif class="radio_button" />
        <span>Active Leader Information</span>
    </label>
    </p>
</div>
<div class="col m6">
    <p>
    <label> 
        <input name="leader_information_status" value="0"  type="radio" class="radio_button" @if($data['leader_information_status'] == 0) checked @endif />
        <span>Decative Leader Information</span>
    </label>
    </p>
</div>
 
<div class="row">

    <label for="first_name" style="margin-left: 16px; font-size: 14px;">Select Team Members</label>
    <div></div>

    <div class="input-field col s6">
        <select class="captain_21111" name="team_members[]"  multiple>
            <?php foreach ($captain as $key => $value) { ?>
                <option value="<?php echo $value->id; ?>" <?php foreach ($members as $key => $member_2) {
                    if ($member_2 == $value->id) {
                        echo "selected";
                    }
                }  ?> ><?php echo $value->athlete_name; ?></option>
            <?php  } ?>
       </select>
   </div>

    <div class="input-field col s7 drpdown">
        <select class="captain_22222 " name="captain" id="cap_2yt" >
          <?php  

          if (is_numeric($selected_captain))
              { ?>
              <?php foreach ($captain as $key => $val) { ?>
                  <option value="<?php echo $val->id; ?>" <?php if ($selected_captain == $val->id) {
                      echo "selected";
                  } ?> ><?php echo $val->athlete_name; ?></option>
              <?php  } ?>
            <?php   }
              else
              { ?>
                <option value="">--</option>
              <?php foreach ($captain as $key => $val) { ?>
                  <option value="<?php echo $val->id; ?>"><?php echo $val->athlete_name; ?></option>
              <?php  } ?>
            <?php  }

          ?>
            
       </select>
       <b><p style="color: red;" id="captain2"></p></b>
    </div>
</div>

<div class="row">
  <div class="input-field input_field" style="display: none;">
      <input  id="Team_captain_text" name="Team_captain_text" value="<?= $data['Team_captain_text']; ?>" type="text" class="validate">
  </div>
  <label for="first_name">Team Captain</label>
  <b><p style="color: red;" id="captain2_up"></p></b>
      <div class="col m6">
        <p>
        <label>
            <input name="radio_checked" value="1" type="radio" @if(empty($data['Team_captain_text'])) checked @endif   class="radio_button" />
            <span>Select Captain From Dropdown</span>
        </label>
        </p>
    </div>
    <div class="col m6">
        <p>
        <label>
            <input name="radio_checked" value="0"  type="radio" @if(!empty($data['Team_captain_text'])) checked @endif class="radio_button" />
            <span>Select Captain From Text</span>
        </label>
        </p>
    </div>
</div>

<div class="row">
    <label> Description </label><br><br>
    <div class="input-field">
        <textarea id="textarea_description2" class="materialize-textarea" placeholder="description"  name="description"  type="text"><?= $data['description']; ?></textarea>
    </div>
    <b><p style="color: red;" id="description2"></p></b>
    </div>
    
    <div class="row">
    <label>Mission</label><br><br>
    <div class="input-field">
        <textarea id="textarea_mission2" class="materialize-textarea" placeholder="mission"  name="mission"  type="text"><?= $data['mission']; ?></textarea>
    </div>
    <b><p style="color: red;" id="mission2"></p></b>
<div class="row">
    <label>Goal</label><br><br>
    <div class="input-field">
        <textarea id="textarea_goal2" class="materialize-textarea" placeholder="goal"  name="goal"><?= $data['goal']; ?></textarea>
    </div>
    <b><p style="color: red;" id="goal2"></p></b>

    <label>Team Link</label>
    <div class="input-field">
        <input  id="first_name" placeholder="name" name="link" value="<?= $data['link']; ?>" type="text" class="validate">
        <b><p style="color: red;" id="name2"></p></b>
    </div>

      <label>Facebook Link</label>
      <div class="input-field">
          <input  id="link" name="facebook_link" type="text" value="<?= $data['facebook_link']; ?>" class="validate">
      </div>
      <label for="first_name">Instragram Link</label>
      <div class="input-field">
          <input  id="link" name="instragram_link" type="text" value="<?= $data['instragram_link']; ?>" class="validate">
          
      </div>
      <label for="first_name">Youtube Link</label>
      <div class="input-field">
          <input  id="link" name="youtube_link" type="text" value="<?= $data['youtube_link']; ?>" class="validate">
      </div> 

</div>

<p>
    <label>
        <input type="checkbox"  value="1" <?php if ($data['fb_status']) { ?> checked="checked" <?php } ?>  name="fb_status" />
          
        <span>Facebook Status</span>
    </label>
</p>
<p>
    <label>
        <input type="checkbox"  value="1" <?php if ($data['instragram_status']) { ?> checked="checked" <?php } ?> name="instragram_status"/>
          
        <span>Instragram Status</span>
    </label>
</p>
<p>
    <label>
        <input type="checkbox"  value="1" <?php if ($data['youtube_link']) { ?> checked="checked" <?php } ?>  name="youtube_status"/>
          
        <span>Youtube Status</span>
    </label>
</p>
<div class="row">
					<div class="file-field input-field">
						Visibility
						 <p>
                    <label>
                        <input type="radio"  value="1" <?php if ($data['visibility']==1) { ?> checked="checked" <?php } ?>    name="visibility"/>
                        <span>Yes</span>
                    </label>
                </p>
                <p>
                    <label>
                        <input type="radio" value="0" <?php if ($data['visibility']==0) { ?> checked="checked" <?php } ?>  name="visibility"/>
                        <span>No</span>
                    </label>
                </p>
					</div>
</div>
<div class="row">
    <div class="file-field input-field">
        <div class="btn blue darken-1">
            <span>Leader Image</span>
            <input type="file" name="leader_image" id="leader_image"  accept="image/*">
        </div>
        <div class="file-path-wrapper">
            <input class="file-path validate"  type="text" placeholder="Upload one  files">
        </div>
        <p style="color: red;">Image size should be 240*270</p>
        <b><p style="color: red;" id="leader_image"></p></b>
    </div>
</div>

<div class="row">
    <div class="file-field input-field">
        <div class="btn blue darken-1">
            <span>Banner Image</span>
            <input type="file" name="banner_img" id="banner_img" id="myFileInput" accept="image/*">
        </div>
        <div class="file-path-wrapper">
            <input class="file-path validate"  type="text" placeholder="Upload one  files">
        </div>
        <p style="color: red;">Image size should be 1350*462</p>
        <b><p style="color: red;" id="banner_img2"></p></b>
    </div>
</div>
<div class="row">
    <div class="file-field input-field">
        <div class="btn blue darken-1">
            <span>Logo</span>
            <input type="file" name="logo" id="myFileInput" accept="image/*">
        </div>
        <div class="file-path-wrapper">
            <input class="file-path validate"  type="text" placeholder="Upload one  files">
        </div>
        <b><p style="color: red;" id="image"></p></b>
    </div>
</div>

<div class="row">
    <div class="file-field input-field">
        <div class="btn blue darken-1">
            <span>Logo</span>
            <input type="file" name="logo" id="myFileInput" accept="image/*">
        </div>
        <div class="file-path-wrapper">
            <input class="file-path validate"  type="text" placeholder="Upload one  files">
        </div>
        <b><p style="color: red;" id="image"></p></b>
    </div>
</div>

<div class="row">
  @foreach($teams as $value)
  <div class="col col-sm-2">
    <img src="{{ url('assets/img/'.$value->logo) }}" class="img-responsive" alt="" height="70px" width="70px" />
    <br>
    <input id="order_array_id" name="oder_array[]" value="{{ $value['order_field'] }}" type="text" class="validate" required>
    <input name="oder_array_id[]" value="{{ $value['id'] }}" type="hidden" class="validate">
  </div>
  @endforeach
</div>

<script>
    $(document).ready(function(){
            var radioValue = $("input[name='radio_checked']:checked").val();
            if(radioValue == 0){
                $(".drpdown").css("display", "none");
                $(".input_field").css("display", "block");
            }else{
                $(".drpdown").css("display", "block");
                $(".input_field").css("display", "none");
            }
    });
</script>

<script>
    $(document).ready(function(){
        $(".radio_button").click(function(){
            var radioValue = $("input[name='radio_checked']:checked").val();
            if(radioValue == 0){
                $(".drpdown").css("display", "none");
                $(".input_field").css("display", "block");
            }else{
                $(".drpdown").css("display", "block");
                $(".input_field").css("display", "none");
            }
        });
    });
</script>

<script>
  function validateForm_update() {
    var x = document.forms["myform_add_2"]["name"].value;
    var xx = document.forms["myform_add_2"]["mission"].value;
    var xy = document.forms["myform_add_2"]["goal"].value;
    var xya = document.forms["myform_add_2"]["description"].value;

    var team_captain_text_up = document.forms["myform_add_2"]["Team_captain_text"].value;

    var y_up = document.getElementById('cap_2yt').value;

    if (team_captain_text_up == "" && y_up =="" ) {
      document.getElementById("captain2_up").innerHTML = "Captain Can not be empty!";
      return false;
    }

    if (xya == "") {
      document.getElementById("description2").innerHTML = "Description Can not be empty!";
      return false;
    }

    if (xx == "") {
      document.getElementById("mission2").innerHTML = "Mission Can not be empty!";
      return false;
    }

    if (xy == "") {
      document.getElementById("goal2").innerHTML = "Goal Can not be empty!";
      return false;
    }

    if (x == "") {
      document.getElementById("name2").innerHTML = "Name Can not be empty!";
      return false;
    }

    
    
  }
  </script>

<script type="text/javascript">
    $('.captain_22222').select2({
         width: '432px' 
    });
</script>

<script type="text/javascript">
    $('.captain_21111').select2({
         width: '432px' 
    });
</script>