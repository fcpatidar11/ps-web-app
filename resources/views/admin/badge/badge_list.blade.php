@extends('master')

@section('title','')

@section('css_js_up')

<style type="text/css">
img {
    border-style: none;
    height: 30px;
}
</style>

@endsection

@section('main_content')


<div class="page-wrapper">
            
                <div class="page-titles">
                    <div class="d-flex align-items-center">
                        <h5 class="font-medium m-b-0">Badge</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Home</a>
                            <a href="#!" class="breadcrumb">Set Badge</a>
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
                                <form class="h-form" action="{{url('/update_badge')}}" method="post" enctype="multipart/form-data">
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

                                        <label for="con_no"> 1.Champion Badges (overall and category champions)  size = 60*45 </label>
                                        <div class="row">

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['overall'])}}" >
                                            <div class="h-form-label">
                                                    <label for="con_no">Overall Badge  </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="overall" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['category'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Category Badge </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="category" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['youth'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Youth Badge </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="youth" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <label for="con_no">2. Distance Badges size = 80*60 </label> 
                                        
                                        <div class="row">

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['badge_3k'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Badge 3k </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="badge_3k" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['badge_5k'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Badge 5k </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="badge_5k" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['badge_10k'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Badge 10k</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="badge_10k" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['badge_21k'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Badge 21k </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="badge_21k" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['badge_42k'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Badge 42k</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="badge_42k" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['ultra_merathon'])}}">
                                                <div class="h-form-label">
                                                    <label for="con_no">Ultra merathon </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="ultra_merathon" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>

                                        <label for="con_no"> 3. Yearly Badges size = 80*60  </label> 


                                        <div class="row">
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['BadgeConsistency2019'])}}">
                                                <div class="h-form-label">
                                                    <label for="con_no">Badge Consistency 2019</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="BadgeConsistency2019" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['BadgeSuperConsistent'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Badge Super Consistent </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="BadgeSuperConsistent" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['BadgeConsistency2020'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Badge Consistency 2020 </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="BadgeConsistency2020" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['ThreeYearBadge'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Three Year Badge</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="ThreeYearBadge" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <label for="con_no"> 4. Quest Badges size = 80*60  </label> 

                                        <div class="row">
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['ClassicQuest'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Classic Quest</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="ClassicQuest" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['Chasing5KQuest'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Chasing 5K Quest</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="Chasing5KQuest" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['pledgeCampaignBadg'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Pledge Campaign Badge</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="pledgeCampaignBadg" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <label for="con_no"> 5. Event Badges size = 30*17  </label> 

                                        <div class="row">
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['ClassicEvent'])}}" >
                                            <div class="h-form-label">
                                                    <label for="con_no">Classic Event </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="ClassicEvent" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['goldenEvent'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Gold Event </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="goldenEvent" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['SilverEvent'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Silver Event</label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="SilverEvent" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['Young_events'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Young Event </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="Young_events" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['adultEvent'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Overall Ranking </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="adultEvent" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['kidsEvent'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Kids Ranking </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="kidsEvent" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['adult_youth'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Overall + Youth Ranking </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="adult_youth" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['kids_youth'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Kids + Youth Ranking </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="kids_youth" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['kids_adult_Event'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">All Events </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="kids_adult_Event" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['shirtEvent'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Participant Shirts </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="shirtEvent" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="input-field col s2">
                                                <img src="{{url('/'.$jersey['medalEvent'])}}">
                                            <div class="h-form-label">
                                                    <label for="con_no">Finisher's Medals </label>
                                                </div>
                                                <div class="file-field input-field">
                                                    <div class="btn cyan">
                                                        <span>File</span>
                                                        <input type="file" name="medalEvent" accept="image/*">
                                                    </div>
                                                    <div class="file-path-wrapper">
                                                        <input class="file-path validate" type="text" placeholder="Choose File Here">
                                                    </div>
                                                </div>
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

