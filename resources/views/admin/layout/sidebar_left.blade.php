<aside class="left-sidebar">
            <ul id="slide-out" class="sidenav">
                <li class="side-wrap">
                    <ul class="collapsible">
                        <li class="small-cap"><span class="hide-menu">PERSONAL</span></li>
                        <li>
                            <a href="{{route('home.index')}}" class="collapsible-header has-arrow"><i class="material-icons">dashboard</i><span class="hide-menu"> Dashboard </span></a>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="collapsible-header has-arrow"><i class="material-icons">event</i><span class="hide-menu"> Event</span></a>
                            <div class="collapsible-body">
                                <ul>
                                    <li><a href="{{route('event.event_create_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Create Event</span></a></li>
                                    <!--<li><a href="{{route('event.event_info_create_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Create Event Info</span></a></li>-->
                                    <li><a href="{{route('event.event_schedule_create_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Add Event Schedule</span></a></li>
                                    <li><a href="{{route('event.import_csv_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Import CSV</span></a></li>


                                    {{-- <li><a href="{{route('event.awards_prizes_create_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Add Awards & Prizes</span></a></li>
                                    <li><a href="{{route('event.event_past_create_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Add Past Results</span></a></li> --}}
                                    
                                    <li><a href="{{route('event.import_correct_csv_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Import Correct CSV</span></a></li>
                                    <li><a href="{{route('event.import_international_csv_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Import International CSV</span></a></li>
                                    <li><a href="{{route('event.past_event_create_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Create Past Event</span></a></li>
                                    <li><a href="{{route('event.import_past_csv_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Import Past Event CSV</span></a></li>
                                    <li><a href="{{route('event.import_csv_form_to_validate_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Validate CSV</span></a></li>
                                </ul>
                            </div>
                        </li>
                         <li>
                            <a href="javascript: void(0);" class="collapsible-header has-arrow"><i class="material-icons">control_point</i><span class="hide-menu"> Manage</span></a>
                            <div class="collapsible-body">
                                <ul>
                                    <li><a href="{{route('manage.event_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Event List</span></a></li>
                                                                        <li><a href="{{route('manage.running_event_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Running Event List</span></a></li>

                                    <li><a href="{{route('manage.athlete_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Athlete List</span></a></li>
                                                                        {{-- <li><a href="{{route('manage.award_prize_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Award & Prize List</span></a></li> --}}
                                                            <li><a href="{{route('manage.regulation_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Regulation List</span></a></li>
                                                            
                                                            {{-- <li><a href="{{route('manage.event_location_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Event Location List</span></a></li> --}}
                                                            <li><a href="{{route('manage.event_schedule_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Event Schedule List</span></a></li>
                                    {{-- <li><a href="{{route('manage.past_result_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Past Result List</span></a></li> --}}
                                    <li><a href="{{route('manage_record')}}"><i class="material-icons">adjust</i><span class="hide-menu">Records</span></a></li>
                                    <li><a href="{{route('manage.past_event_list_index')}}"><i class="material-icons">adjust</i><span class="hide-menu">Past Event List</span></a></li>

                                </ul>
                            </div>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="collapsible-header has-arrow"><i class="material-icons">dashboard</i><span class="hide-menu"> Partners </span></a>
                            <div class="collapsible-body">
                                <ul>
                                    <li><a href="{{url('/partners')}}"><i class="material-icons">adjust</i><span class="hide-menu">Partner</span></a></li>
                                    <li><a href="{{url('/follow')}}"><i class="material-icons">adjust</i><span class="hide-menu">Follow</span></a></li>
                                    <li><a href="{{url('/Social')}}"><i class="material-icons">adjust</i><span class="hide-menu">Social Media</span></a></li>
                                </ul>
                            </div>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="collapsible-header has-arrow two-column"><i class="material-icons">move_to_inbox</i><span class="hide-menu"> Team </span></a>
                            <div class="collapsible-body">
                                <ul>
                                    <li><a href="{{url('/team')}}"><i class="material-icons">contact_phone</i><span class="hide-menu">Team</span></a></li>
                                </ul>
                            </div>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="collapsible-header has-arrow two-column"><i class="material-icons">move_to_inbox</i><span class="hide-menu"> Front </span></a>
                            <div class="collapsible-body">
                                <ul>
                                    <li><a href="{{url('/pages')}}"><i class="material-icons">crop_3_2</i><span class="hide-menu">Section</span></a></li>
                                    {{-- <li><a href="{{url('/location')}}"><i class="material-icons">crop_3_2</i><span class="hide-menu">Set Event Location</span></a></li> --}}
                                    <li><a href="{{url('/our-location-update-form')}}"><i class="material-icons">crop_3_2</i><span class="hide-menu">Set Our Location</span></a></li>

                                    <li><a href="{{url('/regulation-create')}}"><i class="material-icons">crop_3_2</i><span class="hide-menu">Set Regulation</span></a></li>

                                    <li><a href="{{url('/news-feed')}}"><i class="material-icons">crop_3_2</i><span class="hide-menu">News Feed </span></a></li>

                                </ul>
                            </div>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="collapsible-header has-arrow"><i class="material-icons">settings</i><span class="hide-menu"> Settings</span></a>
                            <div class="collapsible-body">
                                <ul>
                                    <!--<li><a href="{{route('setting.set_principle_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Principle</span></a></li>-->
                                    <li><a href="{{route('setting.set_home_banner_image_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Home Banner Image</span></a></li>
                                    {{-- <li><a href="{{route('setting.set_schedule_image_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Schedule Bg Image</span></a></li>
									<li><a href="{{route('setting.set_schedule_headers_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Schedule Headers</span></a></li> --}}
                                    <!--<li><a href="{{route('setting.set_result_image_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Result Bg Image</span></a></li>-->
                                    <li><a href="{{route('setting.set_email_form')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Email</span></a></li>
                                    <li><a href="{{url('/set_jersey')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Jersey</span></a></li>
                                    <li><a href="{{url('/set_jersey_players')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Jersey Players</span></a></li>
									<li><a href="{{url('/set_weekend_players')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Weekend Winners </span></a></li>

                                    <li><a href="{{url('/badge_list')}}"><i class="material-icons">crop_3_2</i><span class="hide-menu">Badge Upload </span></a></li>
                                    <li><a href="{{route('setting.set_apikey')}}"><i class="material-icons">adjust</i><span class="hide-menu">Set Api key</span></a></li>

                                </ul>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </aside>