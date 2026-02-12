@extends('master_front')

@section('title','')

@section('css_js_up')


@endsection



@section('main_content')



<section class="team_member_list">
  <div class="container">
    <h3 class="ss_title"> teams  </h3>
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="row align-items-center">
          <?php foreach ($team as $key => $value) { ?>
              <div class="col-sm-4 col-md-3">
                <div class="player_profile">
                  <a href="{{url('/team/'.$value['id'].'/'.preg_replace('/\s+/', '-', $value['name']) )}}">
                    <img data-src="{{asset('assets/img/'.$value['logo'])}}" class="img-fluid lazyload">
                    <span> <?= $value['name'] ?> </span>
                  </a>
                </div>
            </div>

            <?php } ?>
        </div> 
      </div>
    </div>
    
  </div>
</section>



@endsection

@section('css_js_down')

@endsection