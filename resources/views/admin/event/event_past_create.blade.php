@extends('master')

@section('title','Past Event Create')

@section('css_js_up')
<style>
.select-wrapper input.select-dropdown{
	display: none !important;
}
#event{
	display:block;
}	
.caret{
	display: none;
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
                    <h5 class="font-medium m-b-0">Past Result Add</h5>
                    <div class="custom-breadcrumb ml-auto">
                        <a href="#!" class="breadcrumb">Home</a>
                        <a href="#!" class="breadcrumb">Add Past Results</a>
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
                                <form class="h-form" action="{{route('event.event_past_create_form_submit')}}" method="post" enctype="multipart/form-data">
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
                                                    <label for="f-nameh">Events</label>
                                                </div>
                                                <select name="event" id="event">
                                                    <option value="" disabled selected>Choose your event</option>
                                                    @foreach($events as $e)
                                                     <option value="{{$e->id}}">{{$e->event_name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                            <div class="h-form-label">
                                                    <label for="con_no">Image</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="image" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
										<div class="row">
											 <div class="input-field col s9">
                                                <div class="file-field input-field">
                                                        <div class="btn blue darken-1">
                                                            <span>File</span>
                                                            <input type="file" id="background_image" name="background_image" accept="image/*">
                                                        </div>
                                                        <div class="file-path-wrapper">
                                                            <input class="file-path validate" type="text" placeholder="Background Image*">
                                                        </div>
                                                </div>
                                                <p style="font-style:italic;color:red;">Image dimenssion 1350X497</p>
                                        </div>
										</div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                            <input id="result_link" class="required" type="text" name="result_link">                                                   
                                                    <label for="result_link" class="">Result Link :</label>
												<p style="color:red;font-style:italic;">Make sure to provide link with http / https</p>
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
	//select 2
	
	$('#event').select2({
         width: '432px' 
    });
</script>
@endsection