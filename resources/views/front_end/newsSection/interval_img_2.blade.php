<input type="hidden"  value="{{ $newsfeeds['id'] }}">
        <div ><h5> <a style="color: #F4ECFA;" target="_blank" href="{{ url('/news_section/'.$newsfeeds['id']) }}">{{ $newsfeeds['title'] }}</a>  </h5> </div><br><br>
        <div style="color: #F4ECFA;"> <a style="color: #F4ECFA;" target="_blank"  href="{{ url('/news_section/'.$newsfeeds['id']) }}">{!! substr($newsfeeds['description'] , 0 , 250) !!}</a> </div>
        <a style="color: #F4ECFA;" target="_blank"  href="{{ url('/news_section/'.$newsfeeds['id']) }}">...Read More</a>
        