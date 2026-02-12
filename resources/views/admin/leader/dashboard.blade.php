@extends('admin.leader.master')

@section('title','Settings')

@section('css_js_up')
<script>

</script>
@endsection

@section('main_content')


<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Title and breadcrumb -->
            <!-- ============================================================== -->
            <div class="page-titles">
                <div class="d-flex align-items-center">
                    <h5 class="font-medium m-b-0"><span ><a target="_blank" href="{{url('/team/'.$team['id'].'/'.preg_replace('/\s+/', '-', $team['name']) )}}" >Click Here to Review Current Team Page: {{$team['name']}}</a></span> </h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Team Name</a>
                        <a href="{{url('/team/'.$team['id'].'/'.preg_replace('/\s+/', '-', $team['name']) )}}" class="breadcrumb">{{$team['name']}}</a>
                    </div>
                </div>
            </div>
    <style>
        .leader-form{
            width: 741px;
            margin: auto;
            border: 1px solid;
            padding: 10px;
            background: #fff;
        }
        .select-wrapper input.select-dropdown {
            display: none;
        }

        .captain_2{
            display: block;
        }

        .captain{
            display: block;
        }

        .caret{
            display: none;
        }
    </style>
            <!-- ============================================================== -->
            <!-- Container fluid scss in scafholding.scss -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="waves-effect waves-light btn btn-round red">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session::get('msg'))
                    <div class="waves-effect waves-light btn btn-round blue">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{Session::get('msg')}}
                    </div>
                @endif

                <div class="row">

                    <div class="leader-form">
                    <form action="{{url('/update_team_byleader')}}" method="post" enctype="multipart/form-data" id="myform_add_2" onsubmit="return validateForm_update()">
                        @csrf

                        <input type="hidden" name="id" value="<?= $team['id'];  ?>">

                        <div class="row">
                            <div class="input-field input_field">
                                <input  name="leader_email" type="text" class="validate" value="{{ $team->leader_email  }}">
                                <label >Team Leader Email</label>
                            </div>
                            <div class="input-field input_field">
                                <input  name="leader_phone" type="text" class="validate" value="{{ $team->leader_phone }}">
                                <label >Team Leader Phone</label>
                            </div>

                            <div class="input-field input_field">
                                <input  id="leader_password" name="leader_password" type="password" class="validate" value="{{ $team->leader_password }}">
                                <label for="leader_password">Team Leader Password</label>
                            </div>
                            <img src="@if(!empty($team->leader_image)){{ url('/'.$team->leader_image) }}@endif @if(empty($team->leader_image)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" height="150px" width="150px" >
                            <div class="file-field input-field" id="leader_img_display_edit">
                                <div class="btn blue darken-1">
                                    <span>Leader Image</span>
                                    <input type="file" name="leader_image"  id="leader_image"  accept="image/*">
                                </div>
                                <div class="file-path-wrapper">
                                    <input class="file-path validate"  type="text" placeholder="Upload one  files">
                                </div>
                                <p style="color: red;">Image size should be 240*270</p>
                                <b><p style="color: red;" id="leader_image"></p></b>
                            </div>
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
                        </div>

                        <div class="row">
                            <label> Description </label>
                            <div class="input-field">
                                <textarea id="textarea1" class="materialize-textarea" placeholder="description"  name="description"  type="text"><?= $team['description']; ?></textarea>
                            </div>
                            <b><p style="color: red;" id="description2"></p></b>

                            <label>Mission</label>
                            <div class="input-field">
                                <textarea id="textarea1" class="materialize-textarea" placeholder="mission"  name="mission"  type="text"><?= $team['mission']; ?></textarea>
                            </div>
                            <b><p style="color: red;" id="mission2"></p></b>

                            <label>Goal</label>
                            <div class="input-field">
                                <textarea id="textarea1" class="materialize-textarea" placeholder="goal"  name="goal"><?= $team['goal']; ?></textarea>
                            </div>
                            <b><p style="color: red;" id="goal2"></p></b>
                        </div>


                        <div class="row">
                            <img src="{{ url('assets/img/'.$team->banner_img) }}" height="150px" width="150px" >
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
                            <img src="{{ url('assets/img/'.$team->logo) }}" height="150px" width="150px" >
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

                        <button class="btn waves-effect waves-light" type="submit" name="action">Submit
                            <i class="material-icons right">send</i>
                        </button>
                    </form>
                    </div>
                 </div>
            </div>
            <!-- ============================================================== -->
            <!-- Container fluid scss in scafholding.scss -->
            <!-- ============================================================== -->
            <footer class="center-align m-b-30">All Rights Reserved by <a href="{{url('https://patrishisports.com/newsite/teams/')}}">Patrishi Sports. Designed and Developed by </a> Developed by RS Software </footer>
</div>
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
@endsection

@section('css_js_down')

<script type="text/javascript">
    $('.captain_21111').select2({
         width: '432px' 
    });
</script>

@endsection