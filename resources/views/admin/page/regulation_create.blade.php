@extends('master')

@section('title','Regulation Create')

@section('css_js_up')

<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>

<style type="text/css">
    select {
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
                    <h5 class="font-medium m-b-0">Regulation Create</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Front</a>
                        <a href="#!" class="breadcrumb">Set Regulation</a>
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
                        <div class="card">
                            <a class="btn cyan waves-effect waves-light" style="float:right" href="{{url('/regulation-list-index')}}">See Regulation List
                                            </a>
                            <div class="card-content wizard-content">
                                <form class="h-form" action="{{route('page.regulation_create_form_submit')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="card-content">
                                    @if($errors->any())
                                    <ul>
                                            @foreach ($errors->all() as $error)
                                            <li style="color:red;list-style-type: circle;">{{$error}}</li>
                                            @endforeach
                                    </ul>       
                                    @endif
                                    @if(Session::get('success_message'))
                                            <h4 style="color:green;">{{Session::get('success_message')}}</h4>
                                        @elseif(Session::get('error_message'))    
                                        <h4 style="color:red;">{{Session::get('error_message')}}</h4>
                                        @endif
                                        <!-- <h6 class="font-medium">Personal Info</h6> -->
                                        <div class="row">
                                            <div class="input-field col s9">
                                            <div class="h-form-label">
                                                    <label for="question">Question</label>
                                                </div>
                                                <input id="question" type="text" name="question">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                            <div class="h-form-label">
                                                    <label for="answer">Answer</label>
                                                </div>
                                                <textarea id="editor1"  name="answer" ></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col s9">
                                            <button class="btn cyan waves-effect waves-light" style="float:right" type="submit" name="action">Save
                                            </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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


@endsection

@section('css_js_down')

<script>
        CKEDITOR.replace( 'editor1' );
</script>

@endsection