@if($type == 2)

@if($over == 1 || $category== 1)

<div style="display:flex">
  @foreach($title_over as $value)
  <img class="lazyload" data-src="{{url('/'.$jersey['overall'])}}"  title="{{ $value  }}">
  @endforeach
  
</div>

@endif

@else


@if($over == 1 && $category== 1)

<div style="display:flex">
  @foreach($title_over as $value)
  <img class="lazyload" data-src="{{url('/'.$jersey['overall'])}}"  title="{{ $value  }}">
  @endforeach

   @foreach($title_category as $value)
  <img class="lazyload" data-src="{{url('/'.$jersey['category'])}}" title="{{ $value  }}">
  @endforeach
  
</div>

@endif

@if($over == 1 && $category == 0 )
@foreach($title_over as $value)
  <img class="lazyload" data-src="{{url('/'.$jersey['overall'])}}" title="{{ $value  }}">
  @endforeach
@endif

@if($over == 0 && $category == 1 )
@foreach($title_category as $value)
  <img class="lazyload" data-src="{{url('/'.$jersey['category'])}}"  title="{{ $value  }}">
  @endforeach
@endif


@endif
