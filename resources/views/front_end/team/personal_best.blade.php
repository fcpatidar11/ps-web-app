
<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab"> 
      <div class="table-responsive">


			<table class="table table-hover table-striped">
			  <thead>
			    <tr>
			      <th style="font-size: 12px">Record </th>
			      <th style="font-size: 12px">Event Date</th>
			      <th style="font-size: 12px">Event Name</th>
			      <th style="font-size: 12px">Overall Rank</th>
			      <th style="font-size: 12px">Category Rank </th>
			      <th style="font-size: 12px">Bib #</th>
			      <th style="font-size: 12px">Age Category</th>
			      <th style="font-size: 12px">Distance</th>
			      <th style="font-size: 12px">Speed</th>
			      <th style="font-size: 12px">Time</th>
			      <th style="font-size: 12px">Point</th>
			    </tr>
			  </thead>
			  <body>

			  @foreach ($var as $key => $value) 

			    <tr>
			    
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450 ;"> {{ $value['distance'] }} KM </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450 ;"> {{ date('M d, Y', strtotime($value['info']->event_date)) }}  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" > {{ $value['info']->event_name }}  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" >@if($value['info']->overall_rank !=0) {{ $value['info']->overall_rank }} @else N/A @endif  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" >@if($value['info']->category_rank !=0) {{ $value['info']->category_rank }} @else N/A @endif  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" > {{ $value['info']->bib }}  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" > {{ $value['info']->age_category }}  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" > {{ $value['info']->distance }}  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" > {{ $value['info']->speed }}  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" > {{ $value['info']->time }}  </th>
			    <th style="padding: 0.68rem;vertical-align: top;border-top: 1px solid #dee2e6; font-weight: 450" > {{ $value['info']->points }}  </th>
			    </tr>
			    </body>

			    @endforeach

			   </tbody>
			</table>

      </div>
    </div>
 </div>

