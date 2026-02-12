@extends('master')

@section('title','Edit Weekend Winners')

@section('css_js_up')
<style>
#geomap {
    width: 100%;
    height: 400px;
}
	.select-wrapper input.select-dropdown {
  display: none;
}

#event{
  display: block;
}
	.caret{
  display: none;
}
</style>


@endsection

@section('main_content')


<div class="page-wrapper">
            
            <div class="container-fluid">

                @if(Session::get('success_message'))
                    <div class="waves-effect waves-light btn btn-round blue">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{Session::get('success_message')}}
                    </div>
                @endif

                <div class="page-titles">
                    <div class="d-flex align-items-center">
                        <h5 class="font-medium m-b-0">Set Weekend Winners</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">Set Weekend Winners Status</a>
                        </div>
                    </div>
                </div>

                <div class="card" style="padding:41px;">
					<form action="{{route('setting.edit_set_weekend_winner_submit')}}" method="post">
						@csrf
						<input type="hidden" value="{{$weekend_winners->id}}" name="winner_id">
						<div class="row">
							<div class="col m6">
								<label>Pre Selected Event: </label><span style="font-weight:bolder;">{{$weekend_winners->event->event_name}}</span>
								<br>
								<br>
                            	<select name="event" id="event" onchange="getDistance($(this).val())">
							</select>
								<br>
								<br>
								<label>Pre Selected Distance: </label><span style="font-weight:bolder;">{{$weekend_winners->distance}}</span>
								<br>
								<br>
								
								<div class="distance_area">
							  </div>
								<br>
								<label>Pre Selected Athlete: </label><span style="font-weight:bolder;">{{$weekend_winners->athlete->athlete_name}}</span>
								<br>
								<br>
								
								<select name="athlete" id="athlete">
							</select>
								<br>
								 <label>Time</label>
                            <input type="text" name="time" value="{{$weekend_winners->time}}" placeholder="h m' s''">
								<br>
								<button class="btn waves-effect waves-light" type="submit">Update
                      <i class="material-icons right">send</i>
                      </button>
							</div>
						  </div>
						
					</form>
					<br>
                  </div>
            </div>

            <footer class="center-align m-b-30">All Rights Reserved by <a href="https://patrishisports.com/newsite/teams/">Patrishi Sports. Designed and Developed by </a> Developed by RS Software </footer>
</div>


@endsection

@section('css_js_down')

<script type="text/javascript">
         $('#event').select2({
        placeholder: 'Select a Event',
         width: '432px',
        ajax: {
          url: '{{ route('event.get_events') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
	
	  $('#athlete').select2({
        placeholder: 'Select a Athlete',
         width: '432px',
        ajax: {
          url: '{{ route('event.get_athletes') }}',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {

            return {
              results: data
            };
          },
          cache: true
        }
      });
	
	function getDistance(id){
		$.ajax({
            type: "POST",
            url: "{{url('/get-all-distance')}}",
            data: {id:id,"_token":"{{csrf_token()}}"},
            dataType: "json",
            cache: false,
            success:
            function (data) {
				var html = '';
				if(data.length>0){
				 html = '<br><label>Select Distance</label><ul>';
					
					for(var i=0;i<data.length;i++){		
					 html += '<li><label><input type="radio" value="'+data[i]+'" name="distance"/ required><span>'+data[i]+'</span></label></li>';
					}
					html +='</ul>';
					$('.distance_area').html(html);
				}
            }
                });
	}
</script>



@endsection

