@extends('master')

@section('title','Athlete Details')

@section('css_js_up')
<style>
    select {
    display: block;
}
.dataTables_length select {
     display: block; 
}
    </style>
@endsection

@section('main_content')


<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Title and breadcrumb -->
            <!-- ============================================================== -->
            <div class="page-titles">
                <div class="d-flex align-items-center">
                    <h5 class="font-medium m-b-0">Athlete Details</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Manage</a>
                        <a href="#!" class="breadcrumb">Athlete Details</a>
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
                <div class="row">
                    <div class="col s12">
                        <div class="card" style="min-height: 200px;">
                            <div class="card-content">
                              <div class="col s3">
                                <img src="{{url('/')}}/{{$athlete->image}}" style="width: 205px;height: 150px;"/>
                              </div>
                              <div class="col s9">
                                <div class="row">
                                    <div class="col s2">
                                    <p style="font-weight:bolder;font-size:12px;">NAME</p>
                                    <p>{{$athlete->athlete_name}}</p>
                                    </div>
                                    <div class="col s2">
                                    <p style="font-weight:bolder;font-size:12px;">AGE CATEGORY</p>
                                    <p>{{$athlete->age_category}}</p>
                                    </div>
                                    <div class="col s2">
                                    <p style="font-weight:bolder;font-size:12px;">TOTAL RACE</p>
                                    <p>{{$athlete->total_races}}</p>
                                    </div>
                                    <div class="col s2">
                                    <p style="font-weight:bolder;font-size:12px;">OVERALL WINS</p>
                                    <p>{{$athlete->overall_wins}}</p>
                                    </div>
                                    <div class="col s2">
                                    <p style="font-weight:bolder;font-size:12px;">TOP3 FINISHES</p>
                                    <p>{{$athlete->top3_finishes}}</p>
                                    </div>
                                    <div class="col s2">
                                    <p style="font-weight:bolder;font-size:12px;">TOP10 FINISHES</p>
                                    <p>{{$athlete->top10_finishes}}</p>
                                    </div>
                                </div>
                                <div class="row">
                                <div class="col s2">
                                <p style="font-weight:bolder;font-size:12px;">CATEGORY WINS</p>
                                  <p>{{$athlete->category_wins}}</p>
                                </div>
                                <div class="col s3">
                                <p style="font-weight:bolder;font-size:12px;">CURRENT CATEGORY RANK</p>
                                  <p>{{$athlete->current_category_rank}}<sup>@if($athlete->current_category_rank_status<0)<span style="color:red;">{{$athlete->current_category_rank_status}}</span>@else<span style="color:green;font-weight:bolder;">{{$athlete->current_category_rank_status}}</span>@endif</sup></p>
                                </div>
                                <div class="col s3">
                                <p style="font-weight:bolder;font-size:12px;">CURRENT OVERALL RANK</p>
                                  <p>{{$athlete->current_overall_rank}}<sup>@if($athlete->current_overall_rank_status<0)<span style="color:red;">{{$athlete->current_overall_rank_status}}</span>@else<span style="color:green;font-weight:bolder;">{{$athlete->current_overall_rank_status}}</span>@endif</sup></p>
                                </div>
                                <div class="col s2">
                                <p style="font-weight:bolder;font-size:12px;">MRP</p>
                                <p>@php echo strpos($athlete->mrp,'.')>-1?number_format((float)$athlete->mrp, 2, '.', ''):$athlete->mrp; @endphp</p>
                                </div>
                                <div class="col s2">
                                <p style="font-weight:bolder;font-size:12px;">ARP</p>
                                <p>@php echo strpos($athlete->arp,'.')>-1?number_format((float)$athlete->arp, 2, '.', ''):$athlete->arp; @endphp</p>
                                </div>
                                </div>
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col s12">
                        <div class="card">
                            <div class="card-content">
                                <div id="table_content"></div>
                                <table id="zero_config" class="responsive-table display" style="width:100%">
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" value="{{$athlete->id}}" id="athlete_id">
            <!-- ============================================================== -->
            <!-- Container fluid scss in scafholding.scss -->
            <!-- ============================================================== -->
            <footer class="center-align m-b-30">All Rights Reserved by <a href="{{url('https://patrishisports.com/newsite/teams/')}}">Patrishi Sports. Designed and Developed by </a>RS Software </footer>
</div>
@endsection

@section('css_js_down')
<script>
$("#table_content").html('<h4 style="text-align:center;">PERTICIPATE EVENTS</h4><table class="responsive-table display" id="zero_config" style="width:100%"><thead><tr><th>Event Name</th><th >Event Date</th><th>Overall Rank</th><th>Category Rank</th><th>Age Category</th><th>Distance</th><th>Speed</th><th>Time</th><th>Points</th></tr></thead></table>');

    $(document).ready( function () {
        var athlete_id = $("#athlete_id").val();
        oTable = $('#zero_config').DataTable({
            "responsive": true,
            "processing": true,
            "serverSide": true,
            "pageLength": 100,
            order: [ [1, 'desc'] ],
            "ajax": {    
              "url": "{{ route('manage.athlete_events') }}",
              "type": "post",
              "data": {id:athlete_id,"_token":"{{csrf_token()}}"}
            },
            "columns": [
                {data: 'event_name',  name: 'event_name'},
                {data: 'event_date',  name: 'event_date'},
                {data: 'overall_rank',  name: 'overall_rank'},
                {data: 'category_rank',  name: 'category_rank'},
                {data: 'age_category',  name: 'age_category'},
                {data: 'distance',  name: 'distance'},
                {data: 'speed',  name: 'speed'},
                {data: 'time',  name: 'time'},
                {data: 'points',  name: 'points'}
               
            ],


        });  
} );
</script>
@endsection