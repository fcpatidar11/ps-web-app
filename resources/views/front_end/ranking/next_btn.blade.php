
@if(!empty($next_data))
@if($age_type == 0)
<a href="{{url('/rankings/'.$next_data->event_id)}}"> <span> {{ $next_data->event_name }} </span> </a>
@endif
@if($age_type == 1)
<a href="{{url('/kids_rankings/'.$next_data->event_id)}}"> <span> {{ $next_data->event_name }} </span> </a>
@endif
@endif