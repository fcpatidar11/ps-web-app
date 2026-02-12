@extends('master')

@section('title','Event Location Edit')

@section('css_js_up')
<style>
#geomap {
    width: 100%;
    height: 400px;
}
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
            
            <div class="container-fluid">

                @if ($errors->any())
                    <div class="waves-effect waves-light btn btn-round red">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session::get('msg'))
                    <div class="waves-effect waves-light btn btn-round blue">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{Session::get('msg')}}
                    </div>
                @endif

                <div class="page-titles">
                    <div class="d-flex align-items-center">
                        <h5 class="font-medium m-b-0">Event Location Edit</h5>
                        <div class="custom-breadcrumb ml-auto">
                            <a href="#!" class="breadcrumb">Manage</a>
                            <a href="#!" class="breadcrumb">Event Location Edit</a>
                        </div>
                    </div>
                </div>

                <div class="card">
                      <form action="{{route('manage.event_location_edit_form_submit')}}" method="post" enctype="multipart/form-data" id="myform_add" onsubmit="return validateForm_add()">
                            @csrf
                          <div class="row">
                          <div class="input-field col s12">
                          <input id="search_location" name="address_first" value="{{$event_location->address_first}}" type="text" class="validate">
                                  <b><p style="color: red;" id="address_first"></p></b>
                            <div id="geomap"></div>    
                          </div>
                              <div class="input-field col s6">
                              <select id="event" name="event">
                                    <option value="">Choose Event</option>
                                    @foreach($events as $e)
                                      @if($event_location->event_id==$e->id)  
                                      <option value="{{$e->id}}" selected>{{$e->event_name}}</option>
                                      @else
                                      <option value="{{$e->id}}">{{$e->event_name}}</option>

                                      @endif
                                    @endforeach()
                                  </select>
                              </div>
                              <div class="input-field col s6">
                              <input id="first_name" name="number_one" value="{{$event_location->contract_two}}" type="text" class="validate">
                                  <label for="first_name">Number one</label>
                                  <b><p style="color: red;" id="contract_two"></p></b>
                              </div>
                          </div>
                          <div class="row">
                              <div class="input-field col s6">
                              <input id="last_name" type="text" name="number_two" value="{{$event_location->contract_three}}" class="validate">
                                  <label for="Link">Number two</label>
                                  <b><p style="color: red;" id="contract_three"></p></b>
                              </div>
                              <div class="input-field col s6">
                              <input id="last_name" type="text" name="email" value="{{$event_location->contract_one}}" class="validate">
                                  <label for="Link">Email</label>
                                  <b><p style="color: red;" id="contract_one"></p></b>
                              </div>
                          </div>
                          <input type="hidden" name="event_location_id" value="{{$event_location->id}}">
                          <input type="hidden" name="latitude" value="{{$event_location->latitude}}" id="latitude">
                          <input type="hidden" name="longitude" value="{{$event_location->longitude}}" id="longitude">
                      <button class="btn waves-effect waves-light" type="submit" name="action">Submit
                      <i class="material-icons right">send</i>
                      </button>
                  </form>
                  </div>
            </div>
            <footer class="center-align m-b-30">All Rights Reserved by <a href="https://patrishisports.com/newsite/teams/">Patrishi Sports. Designed and Developed by </a> Developed by RS Software </footer>
</div>


<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAuDW7X6vI2MQo8Jo9k8EkPXT9OWaBmsV8&libraries=places"></script>
   
<script>
        google.maps.event.addDomListener(window,'load',initialize);
        function initialize(){
            var autocomplete = new google.maps.places.Autocomplete(document.getElementById('search_location'));
            // autocomplete.setComponentRestrictions({'country': ['us']});
            google.maps.event.addListener(autocomplete,'place_changed', function(){
                var places = autocomplete.getPlace();
                $.ajax({
                                type: "POST",
                                url: "{{url('/latitude-longitude')}}",
                                data: {place_id: places.place_id,"_token":"{{csrf_token()}}"},
                                dataType: "json",
                                cache:false,
                                success:
                                    function(data){

                                    var latlng = new google.maps.LatLng(data.latitude, data.longitude);
                                    var marker;
                                    var map;
                                    var options = {
                                    zoom: 16,
                                    center: latlng,
                                    mapTypeId: google.maps.MapTypeId.ROADMAP
                                    };

                                    map = new google.maps.Map(document.getElementById("geomap"), options);
                                    marker = new google.maps.Marker({
                                    map: map,
                                    draggable: true,
                                    position: latlng
                                    });
                                        $('#search_location').val(places.formatted_address);
                                        $('#latitude').val(data.latitude);
                                        $('#longitude').val(data.longitude);
                                        set_marker(data.latitude,data.longitude);

                                    }
                            });
            });
 
                                   function set_marker(lat,lng){
                                        
                                    var latlng = new google.maps.LatLng(lat, lng);
                                    var marker;
                                    var map;
                                    var options = {
                                    zoom: 16,
                                    center: latlng,
                                    mapTypeId: google.maps.MapTypeId.ROADMAP
                                    };

                                    map = new google.maps.Map(document.getElementById("geomap"), options);
                                    marker = new google.maps.Marker({
                                    map: map,
                                    draggable: true,
                                    position: latlng
                                    });
                    google.maps.event.addListener(marker, "dragend", function () {
                    var point = marker.getPosition();
                    map.panTo(point);
                    geocoder.geocode({'latLng': marker.getPosition()}, function (results, status) {
                        
                        if (status == google.maps.GeocoderStatus.OK) {
                            map.setCenter(results[0].geometry.location);
                            marker.setPosition(results[0].geometry.location);
                            var place_id = results[1].place_id;
                            $.ajax({
                                type: "POST",
                                url: "{{url('/latitude-longitude')}}",
                                data: {place_id: place_id,"_token":"{{csrf_token()}}"},
                                dataType: "json",
                                cache:false,
                                success:
                                    function(data){
                                        $('#search_location').val(results[0].formatted_address);
                                        $('#latitude').val(data.latitude);
                                        $('#longitude').val(data.longitude);
                                    }
                            });

                        }
                    });
                });
                                      
                                       
                                        }
 
            
        }
    </script>
    <script>
        //google map

        var geocoder = new google.maps.Geocoder();
        var map;
        var marker;

        /*
         * Google Map with marker
         */
        function initialize() {
            var initialLat = $('.search_latitude').val();
            var initialLong = $('.search_longitude').val();
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                alert("Geolocation is not supported by this browser.");
            }

            function showPosition(position) {
                initialLat = initialLat?initialLat: position.coords.latitude;
                initialLong = initialLong?initialLong:position.coords.longitude;
                var latlng = new google.maps.LatLng($("#latitude").val(),$("#longitude").val());
                var options = {
                    zoom: 16,
                    center: latlng,
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                };
                
                map = new google.maps.Map(document.getElementById("geomap"), options);

                geocoder = new google.maps.Geocoder();

                marker = new google.maps.Marker({
                    map: map,
                    draggable: true,
                    position: latlng
                });
                
                google.maps.event.addListener(marker, "dragend", function () {
                    var point = marker.getPosition();
                    map.panTo(point);
                    geocoder.geocode({'latLng': marker.getPosition()}, function (results, status) {
                        
                        if (status == google.maps.GeocoderStatus.OK) {
                            map.setCenter(results[0].geometry.location);
                            marker.setPosition(results[0].geometry.location);
                            var place_id = results[1].place_id;
                            $.ajax({
                                type: "POST",
                                url: "{{url('/latitude-longitude')}}",
                                data: {place_id: place_id,"_token":"{{csrf_token()}}"},
                                dataType: "json",
                                cache:false,
                                success:
                                    function(data){
                                        $('#search_location').val(results[0].formatted_address);
                                        $('#latitude').val(data.latitude);
                                        $('#longitude').val(data.longitude);
                                    }
                            });

                        }
                    });
                });
            }

            //initialLat = initialLat?initialLat:36.169648;
            //initialLong = initialLong?initialLong:-115.141000;

        }

        $(document).ready(function () {
            //load google map
            initialize();          
            $('.get_map').click(function (e) {
                var address = $(PostCodeid).val();
                geocoder.geocode({'address': address}, function (results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                        map.setCenter(results[0].geometry.location);
                        marker.setPosition(results[0].geometry.location);
                        $('.search_addr').val(results[0].formatted_address);
                        $('.search_latitude').val(marker.getPosition().lat());
                        $('.search_longitude').val(marker.getPosition().lng());
                    } else {
                        alert("Geocode was not successful for the following reason: " + status);
                    }
                });
                e.preventDefault();
            });

            // Add listener to marker for reverse geocoding
            google.maps.event.addListener(marker, 'drag', function () {               
                geocoder.geocode({'latLng': marker.getPosition()}, function (results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                        if (results[0]) {
                            $('#search_location').val(results[0].formatted_address);
                            $('#latitude').val(data.latitude);
                            $('#longitude').val(data.longitude);
                        }
                    }
                });
            });
        });



</script>

@endsection

@section('css_js_down')

<script type="text/javascript">
    //select 2
	
	$('#event').select2({
         width: '432px' 
    });
</script>



@endsection

