@extends('master')

@section('title','Settings')

@section('css_js_up')
<script>

</script>
@endsection

@section('main_content')


<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Title and breadcrumb -->
            <!-- ============================================================== -->
            <div class="page-titles">
                <div class="d-flex align-items-center">
                    <h5 class="font-medium m-b-0">Dashboard</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Home</a>
                        <a href="#!" class="breadcrumb">Dashboard</a>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- Container fluid scss in scafholding.scss -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Sales Summery -->
                <!-- ============================================================== -->
                <div class="row" style="min-height: 63vh;">
                    <div class="col l3 m6 s12">
                        <div class="card danger-gradient card-hover">
                            <div class="card-content">
                                <div class="d-flex no-block align-items-center">
                                    <div>
                                        <h2 class="white-text m-b-5" id="athlete_queue">{{$athletes_count}}</h2>
                                        <h6 class="white-text op-5 light-blue-text">Athletes update in queue</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <!-- <span class="white-text display-6"><i class="material-icons">assignment</i></span> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col l3 m6 s12">
                        <div class="card info-gradient card-hover">
                            <div class="card-content">
                                <div class="d-flex no-block align-items-center">
                                    <div>
                                        <h2 class="white-text m-b-5" id="team_queue">{{$logs->total_teams_queue}}</h2>
                                        <h6 class="white-text op-5">Teams update in queue</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <!-- <span class="white-text display-6"><i class="material-icons">receipt</i></span> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                     
            </div>
            <!-- ============================================================== -->
            <!-- Container fluid scss in scafholding.scss -->
            <!-- ============================================================== -->
            <footer class="center-align m-b-30">All Rights Reserved by <a href="{{url('https://patrishisports.com/newsite/teams/')}}">Patrishi Sports. Designed and Developed by </a> Developed by RS Software </footer>
</div>


@endsection

@section('css_js_down')
<script>
setInterval(function(){ 
    $.ajax({
    url     : '{{route("home.get_athlete_queue")}}',
    success : function(response){
                $('#athlete_queue').text(response['athletes']);
                $('#team_queue').text(response['logs'].total_teams_queue);
        }
    });
  }, 500);
</script>

@endsection