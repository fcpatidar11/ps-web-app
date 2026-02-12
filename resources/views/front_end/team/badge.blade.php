
<div style="display: inline-flex;">

          @if($badge_3k)
          <img class="lazyload" data-src="{{url('/'.$jersey['badge_3k'])}}"  title="3 KM Badge">
          @endif

	     @if($badge_5k)
          <img class="lazyload" data-src="{{url('/'.$jersey['badge_5k'])}}"  title="5 KM Badge">
          @endif
          @if($badge_10k)
          <img class="lazyload" data-src="{{url('/'.$jersey['badge_10k'])}}" title="10 KM Badge">
          @endif
          @if($badge_21k)
          <img class="lazyload" data-src="{{url('/'.$jersey['badge_21k'])}}"  title="21.1K KM Badge">
          @endif
          @if($badge_42k)
          <img class="lazyload" data-src="{{url('/'.$jersey['badge_42k'])}}" title="Full Marathon Badge">
          @endif
          @if($ultra_merathon)
          <img class="lazyload" data-src="{{url('/'.$jersey['ultra_merathon'])}}"  title="Ultra Marathon Badge">
          @endif

          @if($BadgeConsistency2019)
          <img class="lazyload" data-src="{{url('/'.$jersey['BadgeConsistency2019'])}}"  title="Consistency Badge – Ran 67% of races in previous year">
          @endif
          @if($BadgeSuperConsistent)
          <img class="lazyload" data-src="{{url('/'.$jersey['BadgeSuperConsistent'])}}" title="Super Consistency Badge – Ran 80% of races in previous year">
          @endif
          @if($BadgeConsistency2020)
          <img class="lazyload" data-src="{{url('/'.$jersey['BadgeConsistency2020'])}}" title="Consistency Badge 2020 – Ran 12 races in a year">
          @endif
          @if($ThreeYearBadge)
          <img class="lazyload" data-src="{{url('/'.$jersey['ThreeYearBadge'])}}" title="3 Year Badge – Ran in 3 consecutive years">
          @endif
          @if($ClassicQuest)
          <img class="lazyload" data-src="{{url('/'.$jersey['ClassicQuest'])}}" title="Classic Quest - Run 6 classic Events ">
          @endif
          @if($Chasing5KQuest)
          <img class="lazyload" data-src="{{url('/'.$jersey['Chasing5KQuest'])}}" title="Chasing5KQuest">
          @endif
          {{-- @if($Chasing5KQuest)
          <img src="{{ url('/assets/icon_player/three.jpg') }}"  title="">
          @endif --}}
          @if($pledgeCampaignBadg)
          <img class="lazyload" data-src="{{url('/'.$jersey['pledgeCampaignBadg'])}}" title="Pledge Campaign Badge">
          @endif
          
        </div>