@extends('master_front')

@section('title','')

@section('css_js_up')

<style>
body {
    font-family: 'Open Sans';
    font-size: 13px;
    background: #eee;
}
</style>


@endsection

@section('main_content')


<section class="event_contact">
      <div class="container">
       <h3 class="ss_title">Request Result Changes</h3>
       <div class="row">
        <div class="col-md-6 ss_bcontact_ff">
       
          <h4 class="ss_sub_title text-left"><span>Request Result Changes</span></h4>
			 @if(Session::get('success_message'))
                <h6 style="color:green;">{{Session::get('success_message')}}</h6>
        @endif
          <form name="myform_add_2" action="{{url('/send_request')}}" method="post" onsubmit="return validateForm_update()" enctype="multipart/form-data">

           @csrf
            <!--Grid row-->
            <div class="row">
              <!--Grid column-->
              <div class="col-md-12">
                <div class="md-form mb-0">
                  <input type="text" class="form-control" name="full_name" >
                  <label for="name" class="">Enter Your Full Name</label>
                  <b><p id="full_name" style="color: red;"></p></b>
                </div>
              </div>
              <!--Grid column-->

              <!--Grid column-->
              <div class="col-md-12">
                <div class="md-form mb-0">
                  <input type="email" class="form-control" name="email">
                  <label for="email" class="">Enter Your E-Mail Address</label>
                  <b><p id="email" style="color: red;"></p></b>
                </div>
              </div>
              <!--Grid column-->

            </div>
            <!--Grid row-->

            <!--Grid row-->
            <div class="row">
              <div class="col-md-12">
                <div class="md-form mb-0">
                  <input type="text" class="form-control" name="subject" >
                  <label for="subject" class="">Enter Your Subject</label>
                  <b><p id="subject" style="color: red;"></p></b>
                </div>
              </div>
            </div>
            <!--Grid row-->

            <!--Grid row-->
            <div class="row">

              <!--Grid column-->
              <div class="col-md-12">

                <div class="md-form">
                  <textarea type="text" id="message" name="message" rows="2" class="form-control md-textarea"></textarea>
                  <label for="message">Requested Change</label>
                  <b><p id="message2" style="color: red;"></p></b>
                </div>

              </div>
            </div>
            <!--Grid row-->
            <div class="text-center text-md-left">
              <button class="btn">Send</button>
            </div><br><br>
          </form>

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

        <div class="col-md-6">
          <div class="contact_map">
            <iframe src="https://maps.google.com/maps?q=<?= $address_contact['latitude']; ?>,<?= $address_contact['longitude']; ?>&hl=en&z=14&amp;output=embed" width="600" height="510" frameborder="0" style="border:0;" allowfullscreen=""></iframe>

            <div class="info_contact">
              <div class="address">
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
      </div>
      </div>
    </section>




@endsection

@section('css_js_down')


@endsection