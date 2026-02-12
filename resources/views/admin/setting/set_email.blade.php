@extends('master')

@section('title','Set Email')

@section('css_js_up')
@endsection

@section('main_content')


<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Title and breadcrumb -->
            <!-- ============================================================== -->
            <div class="page-titles">
                <div class="d-flex align-items-center">
                    <h5 class="font-medium m-b-0">Set Email</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Settings</a>
                        <a href="#!" class="breadcrumb">Set Email</a>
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
                            <div class="card-content wizard-content">
                                <form class="h-form" action="{{route('setting.set_email_form_submit')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="card-content">
                                    @if(Session::get('header_error'))
                                         <ul>
                                         @foreach(Session::get('header_error') as $h)
                                            <li style="list-style:circle;color:red;">{{$h}}</li>
                                         @endforeach
                                         </ul>
                                    @endif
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
                                                    <label for="title">Protocol</label>
                                                </div>
                                                <input id="protocol" type="text" value="{{$email_setting->protocol}}" name="protocol">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                            <div class="h-form-label">
                                                    <label for="host">SMTP Host</label>
                                                </div>
                                                <input id="host" type="text" value="{{$email_setting->host}}" name="host">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                            <div class="h-form-label">
                                                    <label for="port">SMTP Port</label>
                                                </div>
                                                <input id="port" type="text" value="{{$email_setting->port}}" name="port">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                            <div class="h-form-label">
                                                    <label for="username">SMTP Username</label>
                                                </div>
                                                <input id="username" type="text" value="{{$email_setting->username}}" name="username">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                            <div class="h-form-label">
                                                    <label for="password">SMTP Password</label>
                                                </div>
                                                <input id="password" type="text" value="{{$email_setting->password}}" name="password">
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

@endsection