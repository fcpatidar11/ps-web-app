<input type="hidden" id="NewsFeed_big_image" attr="{{ $newsfeed['news_date'] }}" value="{{ $newsfeed['id'] }}">

  <a  href="{{ url('/news_section/'.$newsfeed['id']) }}" target="_blank"><img class="mySlides lazyload" data-src="{{ url('/'.$newsfeed['image']) }}" style="width:720px; height: 388px"></a>
  
  

