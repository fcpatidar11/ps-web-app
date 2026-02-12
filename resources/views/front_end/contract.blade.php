@extends('master_front')

@section('title','')

@section('css_js_up')

<style>
body {
    font-family: 'Open Sans';
    font-size: 13px;
    background: #fff;
}
.margin-right{
    margin-right: -15px;
}
.error-message{
    color: red;
}
    .contact-field b p{
        margin: 0px;
    }
.event_contact .contact_map iframe
{
    width: 100%;
}
</style>


@endsection



@section('main_content')
    <script src='https://www.google.com/recaptcha/api.js'></script>
<section class="event_contact">
      <div class="container">
       <h3 class="ss_title margin-right">CONTACT US</h3>
          @if ($errors->any())
              <div class="error-message">
                  <ul>
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif
       <div class="row">
        <div class="col-md-6 ss_bcontact_ff" >
          <h4 class="ss_sub_title text-left"><span>Contact Us</span></h4>
          @if(Session::get('success_message'))
                <h6 style="color:green;">{{Session::get('success_message')}}</h6>
          @endif
          <form name="myform_add_2" action="{{url('/send_contract')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">

           @csrf
            <!--Grid row-->
            <div class="row">

              <!--Grid column-->
              <div class="col-md-12 contact-field">
                <div class="md-form mb-0">
                  <input type="text" class="form-control" name="full_name" >
                  <label for="name" class="">Your Name</label>
                  <b><p id="full_name" style="color: red;"></p></b>
                </div>
              </div>
              <!--Grid column-->

              <!--Grid column-->
              <div class="col-md-12 contact-field">
                <div class="md-form mb-0">
                  <input type="email" class="form-control" name="email">
                  <label for="email" class="">Your Email</label>
                  <b><p id="email" style="color: red;"></p></b>
                </div>
              </div>
              <!--Grid column-->

            </div>
            <!--Grid row-->
               <div class="row">
                   <div class="col-md-12 contact-field">
                       <div class="md-form mb-0">
                           <input type="number" class="form-control" name="phone" >
                           <label for="phone" class="">Phone</label>
                           <b><p id="phone" style="color: red;"></p></b>
                       </div>
                   </div>
               </div>
            <!--Grid row-->
            <div class="row">
              <div class="col-md-12 contact-field">
                <div class="md-form mb-0">
                  <input type="text" class="form-control" name="subject" >
                  <label for="subject" class="">Subject</label>
                  <b><p id="subject" style="color: red;"></p></b>
                </div>
              </div>
            </div>
            <!--Grid row-->

            <!--Grid row-->
            <div class="row">

              <!--Grid column-->
              <div class="col-md-12 contact-field">

                <div class="md-form">
                  <textarea type="text" id="message" name="message" rows="2" class="form-control md-textarea"></textarea>
                  <label for="message">Your Message</label>
                  <b><p id="message2" style="color: red;"></p></b>
                </div>

              </div>
            </div>
               <div class="g-recaptcha"
                    data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}">
               </div>
            <!--Grid row-->
            <div class="text-center text-md-left" style="margin:15px; margin-left: 0;">
              <button class="btn">Send</button>
            </div>
          </form>

        </div>

        <div class="col-md-6">
          <div class="contact_map">
            <iframe src="https://maps.google.com/maps?q=<?= $address_contact['latitude']; ?>,<?= $address_contact['longitude']; ?>&hl=en&z=14&amp;output=embed"  height="500" frameborder="0" style="border:0;" allowfullscreen=""></iframe>

            <div class="info_contact">
              <div class="address">
                <h4>ADDRESS</h4>
                <h4><?= $address_contact['address_first']; ?></h4>
              </div>
              <div class="contact">
                <h4>CONTACT</h4>
                <p><?= $address_contact['contract_two']; ?></p>
                <p><?= $address_contact['contract_three']; ?></p>
                <p><?= $address_contact['contract_one']; ?> </p>
              </div>
            </div>
          </div>
        </div>

        <script>
        function validateForm_update() {
          var x = document.forms["myform_add_2"]["full_name"].value;
          var y = document.forms["myform_add_2"]["email"].value;
          var z = document.forms["myform_add_2"]["subject"].value;
          var xy = document.forms["myform_add_2"]["message"].value;

          if (x == "") {
            document.getElementById("full_name").innerHTML = "Name Can not be empty!";
            return false;
          }if (y == "") {
            document.getElementById("email").innerHTML = "Email Can not be empty!";
            return false;
          }if (z == "") {
            document.getElementById("subject").innerHTML = "Subject Can not be empty!";
            return false;
          }if (xy == "") {
            document.getElementById("message2").innerHTML = "Message Can not be empty!";
            return false;
          }
        }
        </script>
      </div>
      </div>
    </section>




@endsection

@section('css_js_down')
{{-- <script src="//maps.googleapis.com/maps/api/js?libraries=places,drawing&amp;key=AIzaSyCWVwtYsL7a8pxq5V2xigxvgtDG25KOwM4" type="text/javascript"></script>
<script>
  var map_options = {
      zoom : 5,
      center : new google.maps.LatLng(40.178342, -98.085937),
      mapTypeId: google.maps.MapTypeId.ROADMAP,
      mapTypeControlOptions : {
         mapTypeIds : ['aerial', google.maps.MapTypeId.ROADMAP],
         style : google.maps.MapTypeControlStyle.DROPDOWN_MENU
      },
      zoomControl : true
};
var my_map = null;
var drawing_instance = {
    markers:[],
    initialize: function(){
      //Map Initialize
      my_map = new google.maps.Map(document.getElementById('map-1'),map_options);
      //Write Line for Marker with Coordinates

      this.create_marker(40.178342, -98.085937,'Marker A');
      this.create_marker(42.178342, -98.085937,'Marker B');
      this.create_marker(42.178342, -97.085937,'Marker C');
    },
    //To CREATE Simple Marker
    create_marker: function(_lat,_lng,_content) {
      var myLatLng = {lat: _lat, lng: _lng};
      var marker_ = new google.maps.Marker({
         position: myLatLng,
         map: my_map
      });
      if(_content)
        this.infoWindow(marker_,_content);
     },
     infoWindow: function(_marker,_content) {
        var infowindow = new google.maps.InfoWindow({
           content: _content
        });
        google.maps.event.addListener(_marker, 'mouseover', function() {
           infowindow.open(my_map, _marker);
        });
        google.maps.event.addListener(_marker, 'mouseout', function() {
           infowindow.close();
        });
     }
};
//This will Load the Map
google.maps.event.addDomListener(window, 'load', function(){
     drawing_instance.initialize();
});

</script> --}}

@endsection