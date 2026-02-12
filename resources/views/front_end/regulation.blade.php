@extends('master_front')

@section('title','')

@section('css_js_up')
<style>

@import url(https://fonts.googleapis.com/css?family=Open+Sans:300,800);

body {
  background: #eee;
} 
.centerplease {
  margin: 0 auto;
  max-width: 270px;
  font-size: 40px;
}
	.ss_acrodient{
		position:relative;
	}
.question {
    margin-top: 25px;
    font-size: 16px !important;
    color: #666666; 
    padding: 15px 38px;
    border: 1px solid #eeeeee;
    border-radius: 5px;
    box-shadow: 0 3px 7px 0 rgba(220,220,220,0.14); 
    overflow: hidden;
    letter-spacing: 0.7px;
    font-weight: 600;
	position:relative;
	background: #ffffff;
	display:block;
	cursor: pointer;
	 margin-bottom: 0;
}

.answers {
  background: #edeef1;
  margin:0;
  max-height: 0;
  overflow: hidden;
  z-index: -1;
  position: relative;
 display:none;
  transition: .7s ease;
	border-color: #e9e9e9;
    background: #ffffff !important;
    padding: 30px 45px;
    margin-left: 25px;
    margin-right: 25px;
}
.questions:checked ~ .question{
	 color: #ff6027; 
	}
.questions:checked ~ .answers{
  max-height: 500px;
  display:block;
  padding: 15px;
	color: #777777;
    font-size: 14px;
    line-height: 27px;
	font-family: Verdana,Arial,sans-serif;
}

.plus {
	width: 50px;
    height: 50px;
    background: #f8f8fc;
    border-radius: 50%;
    text-align: center;
	  position: absolute;
	right:-15px;
	top:-10px;
	margin-left: 3px;
	z-index: 1;
	font-size: 34px;
	line-height: 50px; 
  user-select: none; 
	    border: 1px solid #eeeeee;
  transition: .3s ease;
}

.questions:checked  ~ .question .plus {
  -webkit-transform: rotate(45deg);
  -moz-transform: rotate(45deg);
  -o-transform: rotate(45deg);
  transform: rotate(45deg);
	color: #fff;
    background: #ff6027;
    border-color: #ff6027;
}

.questions {
  display: none;
}
</style>


@endsection



@section('main_content')


<section class="event_race_course_banner">
  <div class="container">
  <h3 class="ss_title">HOW THE RANKING WORKS</h3>
  <div class="event_race_course_banner_image">
	<div class="content">
		<?php foreach ($Regulation as $key => $value) { ?>
			<div class="ss_acrodient">
			  <input type="checkbox" id="question{{$key}}" name="q"  class="questions">
			 
			  <label for="question{{$key}}" class="question">
				  <div class="plus">+</div>
			    {{ $value['question'] }}
			  </label>
			  <div class="answers">
			    {!! $value['answer'] !!}
			  </div>
			</div>
		<?php } ?>
	</div>

  </div> 
  </div> 
</section>




@endsection

@section('css_js_down')


@endsection