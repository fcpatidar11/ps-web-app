@extends('master')

@section('title','Manage Record')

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
        .record_field{

        }
        .record-table th{
            border: 1px solid #909ab9;
            text-align: center;
        }
        .record-table td{
            border: 1px solid #909ab9;
            text-align: center;
        }
        .select-wrapper input.select-dropdown {
            display: none;
        }
        .captain_2{
            display: block;
        }
        .captain{
            display: block;
        }
        .caret{
            display: none;
        }
        
        .record-img-li{
            width: 23%;
            float: left;
            height: 253px;
            background: #eef5f9;
            margin: 10px 5px;
            overflow: hidden;
        }
        .record-img-li img{
            width: 100%;
            height: 230px;
        }
        #sortable{
            overflow: hidden;
        }
        #event_winner{
            overflow: hidden;
        }
        .records-images{
            position: absolute;
            bottom:0px;
            padding: 6px 10px;
            right: 0px;
            color: #ef0000;
            font-size: 20px;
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
                <h5 class="font-medium m-b-0">Manage Records</h5>
                <div class="custom-breadcrumb ml-auto">
                    <a href="#!" class="breadcrumb">Manage</a>
                    <a href="#!" class="breadcrumb">Manage Records</a>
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
				<div class="modal fade " id="img_delete_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                                </div>
                                <div class="modal-body">
                                    Are you sure delete this image?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" id="delete_img" img="" name="">Yes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade " id="records_img_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                                </div>
                                <div class="modal-body">
                                    Are you sure delete this image?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" id="record-delete" order="" name="" record-type="">Yes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($errors->any())
                        <div class="alert alert-danger" style="text-align: center;color: red;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(Session::get('success_message'))
                        <h4 style="color:green;">{{Session::get('success_message')}}</h4>
                    @endif
                    <div class="card">
                        <div class="card-content" id="record_content">
                            <form action="{{route('update_record')}}" method="post" enctype="multipart/form-data" id="myform_add" onsubmit="return validateForm_add()">
                                @csrf
                                <div class="row">
                                    <input type="hidden" id="record_id" name="record_id" value="{{$record['id']}}">
                                    <div class="input-field col s6">
                                        <input  id="title" name="title" type="text" class="validate" value="@if(isset($record['title'])){{$record['title']}}@endif">
                                        <label for="title" @if(isset($record['title']))class="active"@endif >Title</label>
                                        <b><p style="color: red;" id="title2"></p></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="file-field input-field col s6">
                                        <div class="btn blue darken-1">
                                            <span>Banner Image</span>
                                            <input type="file" name="banner_img" id="banner_img" id="myFileInput"  accept="image/*">
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate"  type="text" placeholder="Upload one  files">
                                        </div>
                                        <p style="color: red;">Image size should be 1280 x 344</p>
                                        <b><p style="color: red;" id="banner_img2"></p></b>
                                    </div>
                                    <div class="col s6">
                                        @if(isset($record['banner_img']) && $record['banner_img'] != '')
                                            <button type="button" class="trash" name="banner_img" img="{{$record['banner_img']}}" ><i class="fa fa-trash-alt"></i></button>
                                            <img src="{{ url('assets/img/'.$record['banner_img']) }}" class="img-fluid" width="100%" height="100">
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="file-field input-field col s6">
                                        <div class="btn blue darken-1">
                                            <span>National Records Image</span>
                                            <input type="file" name="national_record_img" id="n_record_img" id="myFileInput"  accept="image/*">
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate"  type="text" placeholder="Upload one  files">
                                        </div>
                                        <p style="color: red;">Image size should be 1366 x 430</p>
                                        <b><p style="color: red;" id="n_record_img2"></p></b>
                                    </div>
                                    <div class="col s6">
                                        @if(isset($record['national_record_img']) && $record['national_record_img'] != '')
                                            <button type="button" class="trash" name="national_record_img" img="{{$record['national_record_img']}}" ><i class="fa fa-trash-alt"></i></button>
                                            <img src="{{ url('assets/img/'.$record['national_record_img']) }}" class="img-fluid" width="100%" height="100">
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="file-field input-field col s6">
                                        <div class="btn blue darken-1">
                                            <span>Event Records Image</span>
                                            <input type="file" name="event_record_img" id="e_record_img" id="myFileInput"  accept="image/*">
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate"  type="text" placeholder="Upload one  files">
                                        </div>
                                        <p style="color: red;">Image size should be 788 x 940</p>
                                        <b><p style="color: red;" id="e_record_img2"></p></b>
                                    </div>
                                    <div class="col s6">

                                        @if(isset($record['event_record_img']) && $record['event_record_img'] != '')
                                            <button type="button" name="event_record_img" class="trash" img="{{$record['event_record_img']}}" ><i class="fa fa-trash-alt"></i></button>
                                            <img src="{{ url('assets/img/'.$record['event_record_img']) }}" class="img-fluid" width="100%" height="100">
                                        @endif
                                    </div>
                                </div>
                                <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
                                <script>
                                    $( function() {
                                        $( "#sortable" ).sortable();
                                        $( "#sortable" ).disableSelection();
                                    } );
                                </script>
                                <div class="row">
                                    <h5 style="padding-left: 10px;">Event Records</h5>
                                    <ul id="sortable">
                                        @foreach($event_records as $key=>$value)
                                            <li class="record-img-li " style="position: relative">
                                                <input type="file" name="event_records_img_{{$key}}" >
                                                @if($value->file_name != '')
                                                    <img src="{{url('assets/img/'.$value->file_name)}}" style="width: 100%;">
                                                @endif
                                                <input type="hidden" name="event_records_img_name[]" value="{{$value->file_name}}">
                                                <input type="hidden" name="event_records_order[]" value="{{$value->order}}">
                                                @if(!empty($value->file_name))
                                                    <span class="records-images" order="{{$value->order}}" img-src="{{$value->file_name}}" img-type="records" ><i class="fa fa-trash-alt"></i></span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                    <p style="padding-left: 10px;">
                                        <label>
                                            <input type="checkbox" @if($record['event_records_status'] == 1) checked="checked" @endif value="1" name="show_event_record" />
                                            <span>Event Records Status</span>
                                        </label>
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="file-field input-field col s6">
                                        <div class="btn blue darken-1">
                                            <span>Event Winner Image</span>
                                            <input type="file" name="event_winner_img" id="e_w_record_img" id="myFileInput"  accept="image/*">
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate"  type="text" placeholder="Upload one  files">
                                        </div>
                                        <p style="color: red;">Image size should be 788 x 940</p>
                                        <b><p style="color: red;" id="e_w_record_img2"></p></b>
                                    </div>
                                    <div class="col s6">
                                        @if(isset($record['event_winner_img']) && $record['event_winner_img'] != '')
                                            <button type="button" name="event_winner_img" class="trash" img="{{$record['event_winner_img']}}" ><i class="fa fa-trash-alt"></i></button>
                                            <img src="{{ url('assets/img/'.$record['event_winner_img']) }}" class="img-fluid" width="100%" height="100">
                                        @endif
                                    </div>
                                </div>
                                <script>
                                    $( function() {
                                        $( "#event_winner" ).sortable();
                                        $( "#event_winner" ).disableSelection();
                                    } );
                                </script>
                                <div class="row">
                                    <h5 style="padding-left: 10px;">Event Winners</h5>
                                    <ul id="event_winner">
                                        @foreach($event_winners as $key=>$value)
                                            <li class="record-img-li " style="position: relative">
                                                <input type="file" name="event_winners_img_{{$key}}" >
                                                @if($value->file_name != '')
                                                    <img src="{{url('assets/img/'.$value->file_name)}}" style="width: 100%;">
                                                @endif
                                                <input type="hidden" name="event_winners_img_name[]" value="{{$value->file_name}}">
                                                <input type="hidden" name="event_winners_order[]" value="{{$value->order}}">
                                                @if(!empty($value->file_name))
                                                    <span class="records-images" order="{{$value->order}}" img-src="{{$value->file_name}}" img-type="winners" ><i class="fa fa-trash-alt"></i></span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                    <p style="padding-left: 10px;">
                                        <label>
                                            <input type="checkbox" @if($record['event_winners_status'] == 1) checked="checked" @endif value="1" name="show_event_winner" />
                                            <span>Event Winners Status</span>
                                        </label>
                                    </p>
                                </div>

                                <br>
                                <button class="btn waves-effect waves-light" type="submit" name="action">Submit
                                    <i class="material-icons right">send</i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
            <!-- ============================================================== -->
            <!-- Container fluid scss in scafholding.scss -->
            <!-- ============================================================== -->
            <footer class="center-align m-b-30">All Rights Reserved by <a href="{{url('https://patrishisports.com/newsite/teams/')}}">Patrishi Sports. Designed and Developed by </a>RS Software </footer>
        </div>
        <script type="text/javascript">
            $('.captain_21111').select2({
                dropdownParent: $('#record_content'),
                width: '432px'
            });
        </script>
        <script>
            function validateForm_add() {

                var title = document.forms["myform_add"]["title"].value;
                // var banner_img = document.getElementById('banner_img').value;
                // var n_record_img = document.getElementById('n_record_img').value;
                // var e_record_img = document.getElementById('e_record_img').value;

                // console.log(banner_img);
                // console.log(n_record_img);
                // console.log(e_record_img);
                var check = 1;
                console.log(title);
                if (title == '') {
                    document.getElementById("title2").innerHTML = "Title Can not be empty!";
                    check = 0;
                }else {
                    document.getElementById("title2").innerHTML = "";
                    check = 1;
                }
                // if (banner_img == "") {
                //     document.getElementById("banner_img2").innerHTML = "Banner Can not be empty!";
                //     check = 0;
                // }else {
                //     document.getElementById("banner_img2").innerHTML = "";
                //     check = 1;
                // }
                // if (n_record_img == "") {
                //     document.getElementById("n_record_img2").innerHTML = "National Record Can not be empty!";
                //     check = 0;
                // }else {
                //     document.getElementById("n_record_img2").innerHTML = "";
                //     check = 1;
                // }
                // if (e_record_img == "") {
                //     document.getElementById("e_record_img2").innerHTML = "Event Record Image Can not be empty!";
                //     check = 0;
                // }else {
                //     document.getElementById("e_record_img2").innerHTML = "";
                //     check = 1;
                // }
                if (check == 0)
                {
                    return false;
                }
            }
            $('#team_members').select2({
                //placeholder: 'Select a Student',
                dropdownParent: $('#record_content'),
                width: '432px',
                ajax: {
                    url: '{{ route('event.get_athletes') }}',
                    dataType: 'json',
                    delay: 250,
                    processResults: function (data) {

                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });

            $(".trash").click(function()
            {
                var img = $(this).attr('img');
                var name = $(this).attr('name');
                console.log(img);
                console.log(name);
                $("#delete_img").attr("img",img);
                $("#delete_img").attr("name",name);
                $("#img_delete_modal").modal('open');
            });
           
            $("#delete_img").click(function () {
                var img = $(this).attr('img');
                var name = $(this).attr('name');
                var record_id = $("#record_id").val();
                var url = '{{route('delete_image')}}';
                $.ajax({
                    type:'get',
                    url:url,
                    data: {record_id:record_id,img:img,name:name},
                    dataType:'json',
                    success:function(response){
                        if (response.msg == true)
                        {
                            window.location.reload();
                        }
                    },
                    error: function(data){
                        console.log(data);
                    }
                });
            });
            $(".records-images").click(function () {
                
                var order = $(this).attr('order');
                var img_src = $(this).attr('img-src');
                var img_type = $(this).attr('img-type');
                console.log(order);
                console.log(img_src);
                console.log(img_type);
                $("#record-delete").attr("order",order);
                $("#record-delete").attr("name",img_src);
                $("#record-delete").attr("record-type",img_type);
                $("#records_img_modal").modal('open');
            });
            
            $("#record-delete").click(function () {
                var order = $(this).attr('order');
                var img_src = $(this).attr('name');
                var img_type = $(this).attr('record-type');
                var record_id = $("#record_id").val();
                var url = '{{route('delete_records_image')}}';
                $.ajax({
                    type:'get',
                    url:url,
                    data: {record_id:record_id,order:order,img_src:img_src,img_type:img_type},
                    dataType:'json',
                    success:function(response){
                        if (response.msg == true)
                        {
                            window.location.reload();
                        }
                    },
                    error: function(data){
                        console.log(data);
                    }
                });
            });
        </script>
        @endsection

        @section('css_js_down')
            <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
@endsection