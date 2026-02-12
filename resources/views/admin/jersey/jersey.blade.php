@extends('master')

@section('title','')

@section('css_js_up')

<style type="text/css">
    img {
    border-style: none;
    height: 115px;
}
</style>

@endsection

@section('main_content')


<div class="page-wrapper">
            
                <div class="page-titles">
                    <div class="d-flex align-items-center">
                        <h5 class="font-medium m-b-0">Jersey</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">Set Jersey</a>
                        </div>
                    </div>
                </div>

                <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Sales Summery -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col s12">
                        <div class="card">
                            <div class="card-content wizard-content">
                                <form class="h-form" action="{{url('/update_jersey')}}" method="post" enctype="multipart/form-data">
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
                                                <img src="{{url('/'.$jersey['orange_male'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Orange Jersey Male </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="orange_male" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['orange_female'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Orange Jersey Female</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="orange_female" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['blue_male'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Blue Jersey Male </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="blue_male" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['blue_female'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Blue Jersey Female</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="blue_female" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['red_male'])}}">
                                                <div class="h-form-label">
                                                    <label for="con_no">Red Jersey Male </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="red_male" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['red_female'])}}">
                                                <div class="h-form-label">
                                                    <label for="con_no">Red Jersey Female</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="red_female" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['white_male'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">White Jersey Male </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="white_male" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['white_female'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">White Jersey Female</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="white_female" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['yellow_male'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Green Jersey Male </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="yellow_male" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s9">
                                                <img src="{{url('/'.$jersey['yellow_female'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Green Jersey Female</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="yellow_female" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col s9">
                                               <span style="color: red;">All image size is = 833*1000</span> 
                                            <button class="btn cyan waves-effect waves-light" style="float:right" type="submit" name="action">Save
                                            </button>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col m12">
                                                <label>Visibility</label>
                                                
                                                <p>
                                                <label>
                                                    <input name="status" value="1" type="radio" @if($jersey['status'] ==1) checked @endif />
                                                    <span>Active</span>
                                                </label>
                                                </p><p>
                                                <label>
                                                    <input name="status" value="0"  type="radio" @if($jersey['status'] ==0) checked @endif/>
                                                    <span>Inactive</span>
                                                </label>
                                                </p>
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

