<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//admin panel

Route::get('/test/{event_id}/{ss}','EventController@overall_rankings');

Route::get('/test-team','EventController@test_team');
Route::get('/backend','LoginController@index')->name('login_index');
Route::post('/login','LoginController@login');
Route::get('/athlete-log','EventController@athlelte_update_from_log');
Route::get('/overall-ranking-update','EventController@overall_ranking_update');
Route::get('/over','EventController@over');
Route::get('/set-overall-ranking','EventController@set_overall_ranking');
Route::get('/set-age-wise-ranking','EventController@set_age_wise_ranking');
Route::get('/age-wise','EventController@age_wise');

Route::get('/athlete_update','TeamController@athlete_log');
Route::group(['middleware'=>['LeaderMiddleware']],function(){
    Route::get('/leader-home','LeaderController@index')->name('leader_home');
    Route::post('/update_team_byleader','LeaderController@update');
});
Route::group(['middleware'=>['authMiddleware']],function(){
	
	Route::get('/logout','LoginController@logout');
	Route::get('/home','HomeController@index')->name('home.index');
	Route::get('/partners','PartnerController@index');
	Route::post('/add_partner','PartnerController@store');
	Route::get('/edit_partner/{id}','PartnerController@edit');
	Route::Post('/update_partner','PartnerController@update');
	Route::get('del_partner','PartnerController@delete');
	Route::get('/follow','PartnerController@follow');
	Route::post('/add_fellow','PartnerController@store_fellow');
	Route::get('/edit_follow/{id}','PartnerController@edit2');
	Route::Post('/update_follow','PartnerController@update2');
	Route::get('del_follow','PartnerController@delete');
	
	Route::get('/location/', 'PageController@location');
    Route::post('/update_location/', 'PageController@location_up');
    
    Route::get('/Social','PartnerController@social');
    Route::get('/Social_edit/{id}','PartnerController@social_edit');
    Route::Post('/update_social','PartnerController@update_social');

    Route::get('/team','TeamController@index');
    Route::post('/add_team','TeamController@store');
    Route::get('/edit_team/{id}','TeamController@edit');
    Route::post('/update_team','TeamController@update');
    Route::get('/team_member/{id}','TeamController@team_member');
    Route::get('/del_team','TeamController@delete');
	Route::get('/set_jersey','SettingController@set_jersey');
    Route::post('/update_jersey','SettingController@update_jersey');
    Route::get('/set_jersey_players','SettingController@jersey_mans');
    Route::post('/update_jersey_man','SettingController@update_jersey_man');
    Route::post('/team_members_order','TeamController@update_sort');
    Route::get('/set_apikey','SettingController@set_apikey')->name('setting.set_apikey');
    Route::post('/update_apikey','SettingController@update_apikey')->name('setting.update_apikey');
    

    Route::get('/pages','PageController@index');
    Route::get('/edit_page/{id}','PageController@edit');
    Route::Post('/update_page','PageController@update');
    Route::get('/event','EventController@index');
	Route::get('/regulation-create','PageController@regulation_create_form')->name('page.regulation_create_form');
    Route::post('/regulation-create','PageController@regulation_create_form_submit')->name('page.regulation_create_form_submit');
	    Route::post('/latitude-longitude','PageController@latitude_longitude')->name('page.latitude_longitude');
	    Route::get('/our-location-update-form','PageController@our_location_update_form')->name('page.our_location_update_form');
	
	Route::get('/sort_regulation','PageController@sort_regulation');
    Route::post('/update_sort','PageController@update_sort');
    
    //mahdi
    Route::get('/event-create','EventController@event_create_form')->name('event.event_create_form');
    Route::get('/past-event-create','EventController@past_event_create_form')->name('event.past_event_create_form');
    Route::post('/past-event-create','EventController@past_event_create_form_submit')->name('event.past_event_create_form_submit');
    Route::post('/event-create','EventController@event_create_form_submit')->name('event.event_create_form_submit');
    Route::get('/event-info-create','EventController@event_info_create_form')->name('event.event_info_create_form');
    Route::post('/event-info-create','EventController@event_info_create_form_submit')->name('event.event_info_create_form_submit');
    Route::get('/event-past-create','EventController@event_past_create_form')->name('event.event_past_create_form');
    Route::post('/event-past-create','EventController@event_past_create_form_submit')->name('event.event_past_create_form_submit');
    Route::get('/import-csv','EventController@import_csv_form')->name('event.import_csv_form');
    Route::get('/past-event-list-index','ManageController@past_event_list_index')->name('manage.past_event_list_index');
    Route::get('/past-event-list','ManageController@past_event_list')->name('manage.past_event_list');
    Route::get('/import-past-csv','EventController@import_past_csv_form')->name('event.import_past_csv_form');
    Route::post('/import-past-csv','EventController@import_past_csv_form_submit')->name('event.import_past_csv_form_submit');
    Route::post('/import-csv','EventController@import_csv_form_submit')->name('event.import_csv_form_submit');
    Route::get('/import-international-csv-form','EventController@import_international_csv_form')->name('event.import_international_csv_form');
    Route::post('/import-international-csv-form','EventController@import_international_csv_form_submit')->name('event.import_international_csv_form_submit');
    Route::get('/import-correct-csv','EventController@import_correct_csv_form')->name('event.import_correct_csv_form');
    Route::post('/import-correct-csv','EventController@import_correct_csv_form_submit')->name('event.import_correct_csv_form_submit');
	Route::get('/get-all-athletes','EventController@get_athletes')->name('event.get_athletes');
	Route::get('/get-all-events','EventController@get_events')->name('event.get_events');
	Route::post('/get-all-distance','EventController@get_distances')->name('event.get_distances');
	
    Route::get('/import-csv-to-validate','EventController@import_csv_form_to_validate_form')->name('event.import_csv_form_to_validate_form');
    Route::post('/import-csv-to-validate','EventController@import_csv_form_to_validate_form_submit')->name('event.import_csv_form_to_validate_form_submit');


    Route::get('/event-schedule-create','EventController@event_schedule_create_form')->name('event.event_schedule_create_form');
    Route::post('/event-schedule-create','EventController@event_schedule_create_form_submit')->name('event.event_schedule_create_form_submit');
    Route::get('/awards-prizes-create','EventController@awards_prizes_create_form')->name('event.awards_prizes_create_form');
    Route::post('/awards-prizes-create','EventController@awards_prizes_create_form_submit')->name('event.awards_prizes_create_form_submit');

	 //manage
    Route::get('/event-list-index','ManageController@event_list_index')->name('manage.event_list_index');
    Route::get('/event-list','ManageController@event_list')->name('manage.event_list');
	    Route::get('/running-event-list-index','ManageController@running_event_list_index')->name('manage.running_event_list_index');
    Route::get('/running-event-list','ManageController@running_event_list')->name('manage.running_event_list');
    Route::get('/athlete-list-index','ManageController@athlete_list_index')->name('manage.athlete_list_index');
    Route::get('/athlete-list','ManageController@athlete_list')->name('manage.athlete_list');
    Route::get('/athlete-details/{id}','ManageController@athlete_details')->name('manage.athlete_details');
    Route::post('/athlete-events','ManageController@athlete_events')->name('manage.athlete_events');
    Route::post('/event-delete','ManageController@event_delete')->name('manage.event_delete');
    Route::post('/past-event-delete','ManageController@past_event_delete')->name('manage.past_event_delete');
    Route::post('/past-event-copy','ManageController@past_event_copy')->name('manage.past_event_copy');
    Route::post('/past-csv-delete','ManageController@past_event_csv_delete')->name('manage.past_event_csv_delete');
    Route::post('/csv-delete','ManageController@csv_delete')->name('manage.csv_delete');
    Route::post('/event-copy','ManageController@event_copy')->name('manage.event_copy');
    Route::get('/event-edit/{id}','ManageController@event_edit_form')->name('manage.event_edit_form');
    Route::get('/past-event-edit/{id}','ManageController@past_event_edit_form')->name('manage.past_event_edit_form');
    Route::post('/event-edit','ManageController@event_edit_form_submit')->name('manage.event_edit_form_submit');
	Route::get('/award-prize-list-index','ManageController@award_prize_list_index')->name('manage.award_prize_list_index');
    Route::get('/award-prize-list','ManageController@award_prize_list')->name('manage.award_prize_list');
    Route::post('/award-delete','ManageController@award_delete')->name('manage.award_delete');
	Route::get('/award-edit/{id}','ManageController@award_edit_form')->name('manage.award_edit_form');
    Route::post('/award-edit','ManageController@award_edit_form_submit')->name('manage.award_edit_form_submit');
	Route::get('/regulation-list-index','ManageController@regulation_list_index')->name('manage.regulation_list_index');
    Route::get('/regulation-list','ManageController@regulation_list')->name('manage.regulation_list');
    Route::post('/regulation-delete','ManageController@regulation_delete')->name('manage.regulation_delete');
    Route::get('regulation-edit/{id}','ManageController@regulation_edit_form')->name('manage.regulation_edit_form');
    Route::post('/regulation-edit','ManageController@regulation_edit_form_submit')->name('manage.regulation_edit_form_submit');
	    Route::get('/event-location-list-index','ManageController@event_location_list_index')->name('manage.event_location_list_index');
    Route::get('/event-location-list','ManageController@event_location_list')->name('manage.event_location_list');
    Route::post('/event-location-delete','ManageController@event_location_delete')->name('manage.event_location_delete');
    Route::get('/event-location-edit/{id}','ManageController@event_location_edit_form')->name('manage.event_location_edit_form');
    Route::post('/event-location-edit','ManageController@event_location_edit_form_submit')->name('manage.event_location_edit_form_submit');
	    Route::post('/athlete-delete','ManageController@athlete_delete')->name('manage.athlete_delete');
	    Route::get('event-schedule-list-index','ManageController@event_schedule_list_index')->name('manage.event_schedule_list_index');
    Route::get('/event-schedule-list','ManageController@event_schedule_list')->name('manage.event_schedule_list');
	Route::get('past-result-list-index','ManageController@past_result_list_index')->name('manage.past_result_list_index');
    Route::get('/past-result-list','ManageController@past_result_list')->name('manage.past_result_list');
    Route::post('/result-delete','ManageController@result_delete')->name('manage.result_delete');
    Route::get('/past-result-edit/{id}','ManageController@past_result_edit_form')->name('manage.past_result_edit_form');
    Route::post('/past_result-edit','ManageController@past_result_edit_form_submit')->name('manage.past_result_edit_form_submit');
    Route::post('/past-result-edit','ManageController@past_event_edit_form_submit')->name('manage.past_event_edit_form_submit');
    Route::post('/schedule-delete','ManageController@schedule_delete')->name('manage.schedule_delete');
    Route::post('/edit-past-result','ManageController@edit_past_result')->name('manage.edit_past_result');
    Route::post('/update-past-result','ManageController@update_past_result')->name('manage.update_past_result');
    Route::get('/event-schedule-edit/{id}','ManageController@event_schedule_edit_form')->name('manage.event_schedule_edit_form');
    Route::post('/event-schedule-edit','ManageController@event_schedule_edit_form_submit')->name('manage.event_schedule_edit_form_submit');
    Route::post('/gallery-delete','ManageController@gallery_delete')->name('manage.gallery_delete');
    Route::post('/delete-past-result','ManageController@delete_past_result')->name('manage.delete_past_result');
    Route::post('/movie-delete','ManageController@movie_delete')->name('manage.movie_delete');
    Route::get('/set-athlete-image/{id}','ManageController@set_athlete_image_form')->name('manage.set_athlete_image_form');
    Route::post('/set-athlete-image','ManageController@set_athlete_image_form_submit')->name('manage.set_athlete_image_form_submit');
    Route::post('set-image','ManageController@set_image')->name('manage.set_image');
    
    Route::post('/set-schedule-headers','ManageController@set_schedule_headers')->name('manage.set_schedule_headers');
    Route::post('/schedule-headers-submit','ManageController@set_schedule_headers_submit')->name('manage.set_schedule_headers_submit');
    Route::post('/visible-event','ManageController@visible_event')->name('manage.visible_event');
    Route::post('/add-record','RecordController@add_record')->name('add_record');
    Route::post('/update-record','RecordController@update')->name('update_record');
    Route::get('manage-record','RecordController@index')->name('manage_record');
    Route::get('delete-image','RecordController@delete_image')->name('delete_image');
    Route::get('delete-records-image','RecordController@delete_records_image')->name('delete_records_image');
	
    //setting
    Route::get('/set-principle','SettingController@set_principle_form')->name('setting.set_principle_form');
    Route::post('/set-principle','SettingController@set_principle_form_submit')->name('setting.set_principle_form_submit');
    Route::get('/set-home-banner-image','SettingController@set_home_banner_image_form')->name('setting.set_home_banner_image_form');
    

    
    Route::post('/set-home-banner-image','SettingController@set_home_banner_image_form_submit')->name('setting.set_home_banner_image_form_submit');
    Route::get('/set-schedule-background-image','SettingController@set_schedule_image_form')->name('setting.set_schedule_image_form');
    Route::post('/set-schedule-background-image','SettingController@set_schedule_image_form_submit')->name('setting.set_schedule_image_form_submit');
    Route::get('/set-schedule-headers','SettingController@set_schedule_headers_form')->name('setting.set_schedule_headers_form');
    Route::get('/set-result-background-image','SettingController@set_result_image_form')->name('setting.set_result_image_form');
    Route::post('/set-result-background-image','SettingController@set_result_image_form_submit')->name('setting.set_result_image_form_submit');
    Route::get('set-email','SettingController@set_email_form')->name('setting.set_email_form');
    Route::post('/set-email','SettingController@set_email_form_submit')->name('setting.set_email_form_submit');
    Route::post('/set-weekend-winner','SettingController@set_weekend_winner')->name('setting.set_weekend_winner');
    Route::get('/edit-set-weekend-winner/{id}','SettingController@edit_set_weekend_winner')->name('setting.edit_set_weekend_winner');
    Route::post('/edit-set-weekend-winner','SettingController@edit_set_weekend_winner_submit')->name('setting.edit_set_weekend_winner_submit');


    //dashboard
    Route::get('/get-athlete-queue','HomeController@get_athlete_queue')->name('home.get_athlete_queue');

    Route::get('/badge_list','TeamController@badge_list');
    Route::post('/update_badge','TeamController@update_badge');

    Route::get('/athlete_name_delete','ManageController@athlete_name_delete');
    Route::get('/athlete_name_delete_final','ManageController@athlete_name_delete_final');
    
    Route::get('/download-athletes','ManageController@download_athletes_csv')->name('manage.download_athletes_csv');
});

Route::get('/error', 'HomeController@err_page');
Route::get('/', 'HomeController@home')->name('home');

Route::get('/contact-us','PageController@front_contract');
Route::post('/send_contract','PageController@store_contract');

Route::get('/request-us','PageController@request_chng');
Route::post('/send_request','PageController@request_send');

Route::get('/event_pages','EventController@pages');
Route::get('/events/{name}','EventController@index');

Route::get('/team_list', 'TeamController@team_list');
Route::get('/team/{id}/{name}','TeamController@team');
Route::get('/athlete_name/{slug?}', 'TeamController@test');

Route::get('/athlete_name/athlete_details/{yr}/{type}/{player}', 'TeamController@detail');
Route::get('/athlete_name/athlete_details_overall/{type}/{player}', 'TeamController@detail_overall');
Route::get('/athlete_name/category_rank/{yr}/{type}/{player}/{age_category}/{event_date}/{mrp}', 'TeamController@category_rank');

Route::get('/athletes', 'TeamController@athletes');
Route::get('/athletes_filter/{slug}/{search?}/{offset?}', 'TeamController@athletes_filter');
Route::get('/athletes_filter_2/{slug}', 'TeamController@athletes_filter_2');
Route::get('/about-us', 'PageController@about_us');
Route::get('/history', 'PageController@history');
Route::get('/record', 'EventController@record');
Route::get('/rankings', 'RankingController@index');
Route::get('/events_filter/{id}', 'RankingController@events_list');
Route::get('/rankings/events_filter/{id}', 'RankingController@events_list');

Route::get('/rankings/events_filter_2/{id}/{nxt_pri}', 'RankingController@events_list_2');
Route::get('/rankings/events_filter/{id}/{nxt_pri}', 'RankingController@events_list_2');
Route::get('/ranking_overall/{event_title}/{year}', 'RankingController@overall_list');

Route::get('/ranking_events/{event_title}/{year}', 'RankingController@ranking_list');
Route::get('/ranking_overall_age_group/{event_title}/{year}/{age_group}', 'RankingController@overall_list_age_group');
Route::get('/ranking_event_age_group/{event_title}/{year}/{age_group}', 'RankingController@event_list_age_group');

Route::get('/rankings/{id}', 'RankingController@index');

Route::get('/rankings/ranking_overall/{event_title}/{year}', 'RankingController@overall_list');
Route::get('/rankings/ranking_events/{event_title}/{year}', 'RankingController@ranking_list');
Route::get('/rankings/ranking_overall_age_group/{event_title}/{year}/{age_group}', 'RankingController@overall_list_age_group');
Route::get('/rankings/ranking_event_age_group/{event_title}/{year}/{age_group}', 'RankingController@event_list_age_group');

Route::get('/ranking_nxt_btn/{event_title}/{year}/{type}', 'RankingController@nxt_btn_overall');
Route::get('/ranking_pre_btn/{event_title}/{year}/{type}', 'RankingController@pre_btn_overall');
Route::get('/rankings/ranking_nxt_btn/{event_title}/{year}/{type}', 'RankingController@nxt_btn_overall');
Route::get('/rankings/ranking_pre_btn/{event_title}/{year}/{type}', 'RankingController@pre_btn_overall');
Route::get('/kids_rankings/ranking_nxt_btn/{event_title}/{year}/{type}', 'RankingController@nxt_btn_overall');
Route::get('/kids_rankings/ranking_pre_btn/{event_title}/{year}/{type}', 'RankingController@pre_btn_overall');

Route::get('/complete_m_rank_list/{type}/{rank}/{id}', 'RankingController@all_list');
Route::get('/complete_m_rank_list/{type}/{rank}/{age_title}/{id}', 'RankingController@all_list_age_group');

Route::get('/complete_m_rank_list_kid/{type}/{rank}/{id}', 'RankingController@all_list_kid');
Route::get('/complete_m_rank_list_kid/{type}/{rank}/{age_title}/{id}', 'RankingController@all_list_age_group_kid');

Route::get('/rankings_kids', 'RankingController@kids');
Route::get('/events_filter_kids/{id}/', 'RankingController@events_list_kids');
Route::get('/kids_rankings/events_filter_kids/{id}/', 'RankingController@events_list_kids');
Route::get('/ranking_overall_kids/{event_title}/{year}', 'RankingController@overall_list_kids');
Route::get('/ranking_events_kids/{event_title}/{year}', 'RankingController@ranking_list_kid');
Route::get('/kids_rankings/{id}', 'RankingController@kids');
Route::get('/kids_rankings/events_filter_2/{id}/{nxt_pri}', 'RankingController@events_list_2_kid');
Route::get('/kids_rankings/ranking_overall_kids/{event_title}/{year}', 'RankingController@overall_list_kids');

Route::get('/kids_rankings/ranking_events_kids/{event_title}/{year}', 'RankingController@ranking_list_kid');
Route::get('/kids_rankings/ranking_overall_age_group/{event_title}/{year}/{age_group}', 'RankingController@overall_list_age_group');
Route::get('/kids_rankings/ranking_overall_age_group_kids/{event_title}/{year}/{age_group}', 'RankingController@overall_list_age_group_kid');
Route::get('/kids_rankings/kids_rankings/ranking_overall_age_group_kids/{event_title}/{year}/{age_group}', 'RankingController@overall_list_age_group_kid');

Route::get('/kids_rankings/ranking_event_age_group_kids/{event_title}/{year}/{age_group}', 'RankingController@eventRank_list_age_group_kid');


Route::get('/regulation/', 'PageController@regulation');

Route::get('/test/{id}', 'EventController@event_rankings');
Route::get('/set_weekend_players', 'SettingController@set_weeks_players')->name('setting.set_week_players');
Route::post('/update_set_weekend_winners', 'SettingController@set_weeks_players_update');

//personal best
Route::get('athlete_name/personal_best/{type}/{player}/{year}', 'TeamController@personal_best');

// champion cup 
Route::get('athlete_name/personal_cup/{type}/{player}/{year}/{cup_type}', 'TeamController@cup_achievment');
Route::get('athlete_name/personal_cup_show/{player}/{type}/{year}', 'TeamController@personal_cup_show');
Route::get('athlete_name/personal_badge_show/{player}/{type}/{year}', 'TeamController@personal_badge_show');

//news feed
Route::get('/news-feed','PageController@news_feed');
Route::get('/edit_feed/{id}','PageController@edit_feed');
Route::get('/add_news','PageController@add_news');
Route::post('/add_news','PageController@news_feed_store');
Route::post('/update_newsfeed','PageController@update_newsfeed');
Route::get('/del_newsfeed','PageController@delete_newsfeed');

Route::get('/leader','LoginController@leader')->name('leader');
Route::post('/leader-login','LoginController@leader_login')->name('leader_login');
Route::get('/leader-logout','LoginController@leader_logout');

Route::get('/news_section/{id}','PageController@news_section');


Route::get('/news_section_interval_img/{id}','PageController@news_section_interval_img');
Route::get('/news_section_interval/{id}','PageController@news_section_interval');

//newly added

Route::get('/youth-rankings','RankingController@youth_ranking');
Route::get('/events_list_young/{id}','RankingController@events_list_young');
Route::get('/overall_list_young/{event_title}/{year}', 'RankingController@overall_list_young');
Route::get('/ranking_events_youth/{event_title}/{year}', 'RankingController@ranking_list_youth');
Route::get('/ranking_overall_age_group_young/{event_title}/{year}/{age_group}', 'RankingController@ranking_overall_age_group_young');
Route::get('/ranking_event_age_group_youth/{event_title}/{year}/{age_group}', 'RankingController@ranking_event_age_group_youth');

Route::get('/complete_m_rank_list_youth/{type}/{rank}/{id}', 'RankingController@all_list_youth');
Route::get('/complete_m_rank_list_youth/{type}/{rank}/{age_title}/{id}', 'RankingController@all_list_age_group_youth');