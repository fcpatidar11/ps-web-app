@extends('master_front')

@section('title','News Section')

@section('css_js_up')

<style type="text/css">
.small_news{
margin-top: 21%;
}
</style>

<script charset="utf-8" src="//cdn.iframe.ly/embed.js?api_key=1bc6d01ecd6aeba19b505c"></script>

@endsection



@section('main_content')


<section class="event_race_course_banner">
  <div class="container">
  
  <div class="row">
  	<div class="col-md-1">
  	</div>
  	<div class="col-md-8">
      <h3 class="ss_title"> {{ $newsfeed['title'] }}</h3>
  		<center><img class="lazyload" data-src="{{ url('/'.$newsfeed['image']) }}" style="width:720px; height: 388px"></center><br>
  		<center> <div style="padding: 0 3px">   {!! $newsfeed['description'] !!}    </div> </center> 
  	</div>
  	<div class="col-md-3 ">
      <div class="small_news">
        @foreach($NewsFeed_small as $key=> $data)
        <div class="col-md-9 ">
          <a href="{{ url('/news_section/'.$data['id']) }}"><img class="lazyload" data-src="{{ url('/'.$data['image']) }}" style="width:160px; height: 86px" ></a>  
          <div class="truncate"> <span> <b> <a style="color:#000;" href="{{ url('/news_section/'.$data['id']) }}">{{ $data['title'] }}</a>  </b> </span> </div>
        </div>
        <br>
      @endforeach
      </div>
  	</div>
  	
  </div> 
  </div> 
</section>


@endsection

@section('css_js_down')

<script>
    document.querySelectorAll( 'oembed[url]' ).forEach( element => {
        iframely.load( element, element.attributes.url.value );
    } );
</script>

@endsection