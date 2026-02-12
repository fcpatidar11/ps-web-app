<style>
    .partner_list .slick-initialized .slick-slide{margin-top: 0; }
    .slick-initialized .slick-slide{
        margin-top: 0px;
    }
</style>
<section class="home_follow_us">
  <div class="container">
   <h3 class="ss_title">FOLLOW US</h3>
   <h4>Receive exclusive news about Patrishi Sports</h4>
   <ul>
    <?php if( isset($follow) && $follow && !empty($follow) ) { ?>
    <?php foreach ($follow as $key => $val1) { ?>
        <li><a href="{{ $val1['link'] }}" target="_blank"><img class="lazyload" data-src="{{asset('assets/img/'.$val1['image'])}}" style="height: 100px" style="width: 100px" ></a></li>
    <?php } ?>
    <?php } ?>
  </ul>
</div>
</section>

<section class="home_partner">
  <div class="container">
   <h3 class="ss_title">PARTNERS OF PATRISHI NATIONAL RANKING</h3>
    <div class="partner_list">
    <?php if( isset($partner) && $partner && !empty($partner) ) { ?>
    <?php foreach ($partner as $key => $val1) { ?>
    
     <div class="partner_item">
      <a href="{{ $val1['link'] }}" target="_blank"><img data-src="{{asset('assets/img/'.$val1['image'])}}" class="img-fluid lazyload"></a>
    </div>
    <?php } ?>
    <?php } ?>
  </div>
</div>
</section>

<footer>
  <div class="footer_top">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-sm-3 col-md-2">
          <img data-src="{{asset('assets/front/assets/img/footer-logo.png')}}" class="img-fluid lazyload">
        </div>
        <div class="col-sm-9 col-md-10">
          <ul> 
            <!--<li><a href="{{url('/rankings')}}">RANKINGS</a></li>-->
            <!--<li><a href="{{url('/rankings_kids')}}"> KIDS RANKINGS</a></li>-->
            <!--<li><a href="{{url('/athletes')}} ">ATHLETES</a></li>-->
            <!--<li><a href="{{url('/team_list')}}">TEAMS</a></li>-->
            <!--<li><a href="{{url('/history')}}">HISTORY</a></li>-->
            <!--<li><a href="{{url('/regulation')}}">Regulation</a></li>-->
            <!--<li><a href="{{url('/contact-us')}}">CONTACT US</a></li>-->
            <!--<li><a href="{{url('/request-us')}}">Request Changes</a></li>-->
            <li><a href="{{url('/rankings')}}">Overall Rankings</a></li>
            <li><a href="{{url('/youth-rankings')}}">Youth Rankings</a></li>
            <li><a href="{{url('//rankings_kids')}}">Kids Rankings</a></li>
            <li><a href="{{url('/athletes')}} ">ATHLETES</a></li>
            <li><a href="{{url('/team_list')}}">TEAMS</a></li>
            <li><a href="{{url('/rankings')}}">RECORDS</a></li>
            <li><a href="{{url('/history')}}"> HISTORY</a></li>
 
            
            
          </ul>
        </div>
      </div>
    </div>
  </div>
  <div class="copy-right text-center">
    <div class="site-info">
		<p><a href="{{url('/')}}">© Copyright Patrishi Sports 2021-2022. All rights Reserved</a></p>
    </div>
  </div>
</footer>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-161686257-1"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-161686257-1');
</script>