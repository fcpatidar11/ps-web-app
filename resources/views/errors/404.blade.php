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
<section class="event_contact">
      <div class="container">
       <h3 class="ss_title margin-right">404</h3>
       <div class="row">
        <div class="col-md-6 ss_bcontact_ff" >
          <h4 class="ss_sub_title text-left"><span>Page not found</span></h4>
        </div>
      </div>
      </div>
    </section>

@endsection

@section('css_js_down')

@endsection