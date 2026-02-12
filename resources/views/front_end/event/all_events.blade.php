<!DOCTYPE html>
<html>
<head>
	<title>Events</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

</head>
<body>

<div class="container">
    <div class="alert alert-dark" role="alert">
	  <center>Events</center>
	</div>
	<table class="table table-striped">
	  <thead>
	    <tr>
	      <th scope="col">No</th>	
	      <th scope="col">Name</th>
	      <th scope="col">Year</th>
	      <th scope="col">Date</th>
	      <th scope="col">Enter</th>
	    </tr>
	  </thead>
	  <tbody>
	  	<?php foreach ($data as $key => $value) { ?>
	  		<tr>
	  			<th scope="col">{{$key+1}}</th>
		      <td>{{$value->event_name}}</td>
		      <td>{{$value->event_year}}</td>
		      <td>{{$value->event_date}}</td>
		      <td> <a href="{{url('/events/'.$value->id)}}">Enter</a> </td>
		    </tr>
	  	<?php } ?>
	  </tbody>
	</table>
</div>

<script src="{{asset('assets/libs/jquery/dist/jquery.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>