<!DOCTYPE html>
<html>
    <head>
        <title>
            Teams &#8211; Patrishi Sports @yield('title')
        </title>
        <meta charset="utf-8">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/img/cake.icon.png')}}">   
        <link rel="stylesheet" href="{{asset('assets/libs/chartist/dist/chartist.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.css')}}">
        <link rel="stylesheet" href="{{asset('dist/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('dist/css/pages/dashboard1.css')}}">
        <link rel="stylesheet" href="{{asset('assets/jquery-steps/jquery.steps.css')}}">
        <link rel="stylesheet" href="{{asset('assets/jquery-steps/steps.css')}}">
		<link rel="stylesheet" href="{{asset('assets/datatables/data-table.css')}}">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/css/select2.min.css" rel="stylesheet" />

        
        <script src="{{asset('assets/libs/jquery/dist/jquery.min.js')}}"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>
        <script src="{{asset('assets/jquery-steps/build/jquery.steps.min.js')}}"></script>
        <script src="{{asset('assets/jquery-validation/dist/jquery.validate.min.js')}}"></script>
        <script src="{{asset('dist/js/materialize.min.js')}}"></script>
        <script src="{{asset('assets/libs/perfect-scrollbar/dist/js/perfect-scrollbar.jquery.min.js')}}"></script>
        <script src="{{asset('dist/js/app.js')}}"></script>
        <script src="{{asset('dist/js/app.init.horizontal.js')}}"></script>
        <script src="{{asset('dist/js/app-style-switcher.horizontal.js')}}"></script>
        <script src="{{asset('dist/js/custom.min.js')}}"></script>
        <script src="{{asset('assets/libs/chartist/dist/chartist.min.js')}}"></script>
        <script src="{{asset('assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js')}}"></script>
        <script src="{{asset('assets/extra-libs/sparkline/sparkline.js')}}"></script>
        <script src="{{asset('dist/js/pages/dashboards/dashboard1.js')}}"></script>
        <script src="{{asset('js/sample.js')}}"></script>

        <script src="{{asset('assets/jquery.repeater.lib/jquery.repeater.min.js')}}"></script>
        <script src="{{asset('assets/jquery.repeater.extra/repeater-init.js')}}"></script>
        <script src="{{asset('assets/jquery.repeater.extra/dff.js')}}"></script>
		<script src="{{asset('assets/datatables/datatables.min.js')}}"></script>
        <script src="{{asset('assets/datatables/datatable-basic.init.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/select2.min.js"></script>
        <!--<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>-->
        <!--<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>-->
        <!--<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>-->

<style>
#main-wrapper[data-layout="horizontal"] .sidenav:not(.right-sidenav) .collapsible > li {
    border-right: 1px solid rgba(0, 0, 0, 0.1);
    padding: 3px !important;
}
</style>
        
        @yield('css_js_up')
    </head>
    <body>
        <div class="main-wrapper" id="main-wrapper">
        	<div class="preloader">
            <div class="loader">
                <div class="loader__figure"></div>
                <p class="loader__label">Loading</p>
            </div>
        </div>
            @include('admin.layout.header')

            <div class="inner-wrapper">
                @include('admin.layout.sidebar_left')
                <section class="content-body" role="main">
                    @yield('main_content')
                </section>
               
            </div>

            @include('admin.layout.sidebar_right')
           
        </div>

        
        @yield('css_js_down')
    </body>
</html>
