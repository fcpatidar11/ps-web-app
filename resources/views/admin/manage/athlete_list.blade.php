@extends('master')

@section('title','Athlete List')

@section('css_js_up')
<style>
    select {
        display: block;
    }

    .dataTables_length select {
        display: block;
    }

    .swal-button--cancel {
        color: #555;
        background-color: #efefef !important;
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
            <h5 class="font-medium m-b-0">Athlete List</h5>
            <div class="custom-breadcrumb ml-auto">
                <a href="#!" class="breadcrumb">Manage</a>
                <a href="#!" class="breadcrumb">Athlete List</a>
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
                @if(Session::get('success_message'))
                <h4 style="color:green;">{{Session::get('success_message')}}</h4>
                @endif
                <div class="card">
                    <div class="card-content">
                        <a href="javascript:;" style="float:right;" onclick="deleteAllAthlete()" class="waves-effect waves-light btn red">Delete All</a>
                        <a href="{{ url('/athlete_name_delete') }}" style="float:right;margin-right:5px;" class="waves-effect waves-light btn btn btn-primary">Delete All with 0 Events</a>
                        <a href="{{route('manage.download_athletes_csv')}}" style="float:right;margin-right:5px;" class="waves-effect waves-light btn green">Download Athletes</a>
                        <div id="table_content"></div>
                        <table id="zero_config" class="responsive-table display" style="width:100%">
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Container fluid scss in scafholding.scss -->
        <!-- ============================================================== -->
        <footer class="center-align m-b-30">All Rights Reserved by <a href="{{url('https://patrishisports.com/newsite/teams/')}}">Patrishi Sports. Designed and Developed by </a>RS Software </footer>
    </div>
    @endsection

    @section('css_js_down')
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        $("#table_content").html('<table class="responsive-table display" id="zero_config" style="width:100%"><thead><tr><th>Athlete Image</th><th>Athlete Name</th><th>Year</th><th >Age Category</th><th>Total Races</th><th>Overall Wins</th><th>MRP</th><th>ARP</th><th>Action</th></tr></thead></table>');

        $(document).ready(function() {
            oTable = $('#zero_config').DataTable({
                "responsive": true,
                "processing": true,
                "serverSide": true,
                "pageLength": 100,
                "ajax": {
                    "url": "{{ route('manage.athlete_list') }}",
                },
                "columns": [{
                        data: 'athlete_image',
                        name: 'athlete_image'
                    },
                    {
                        data: 'athlete_name',
                        name: 'athlete_name'
                    },
                    {
                        data: 'year',
                        name: 'year'
                    },
                    {
                        data: 'age_category',
                        name: 'age_category'
                    },
                    {
                        data: 'total_races',
                        name: 'total_races'
                    },
                    {
                        data: 'overall_wins',
                        name: 'overall_wins'
                    },
                    {
                        data: 'mrp',
                        name: 'mrp'
                    },
                    {
                        data: 'arp',
                        name: 'arp'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },


                ],


            });
        });


        //delete athlete
        function deleteAthlete(id) {
            swal({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this athlete info!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        $.ajax({
                            type: "post",
                            url: "{{route('manage.athlete_delete')}}",
                            data: {
                                id: id,
                                "_token": "{{csrf_token()}}"
                            },
                            dataType: "json",
                            cache: false,
                            success: function(data) {
                                if (data == 1) {
                                    swal("Athlete deleted successfully!", {
                                        icon: "success",
                                    }).then(function() {
                                        oTable.draw();
                                    });
                                }
                            }
                        });

                    } else {
                        swal("The athlete is not deleted!");
                    }
                });
        }

        //delete all athlete
        function deleteAllAthlete() {
            swal({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover all athlete info!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        $.ajax({
                            type: "post",
                            url: "{{route('manage.athlete_delete')}}",
                            data: {
                                id: 'all',
                                "_token": "{{csrf_token()}}"
                            },
                            dataType: "json",
                            cache: false,
                            success: function(data) {
                                if (data == 1) {
                                    swal("All athletes deleted successfully!", {
                                        icon: "success",
                                    }).then(function() {
                                        oTable.draw();
                                    });
                                }
                            }
                        });

                    } else {
                        swal("The athletes are not deleted!");
                    }
                });
        }
    </script>
    @endsection