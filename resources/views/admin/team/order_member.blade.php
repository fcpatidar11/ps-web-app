<style type="text/css">
  ul.limited_drop_targets li{

    padding: 15px 0px;
    margin: 15px 0px;
    cursor: move;

  }
</style>

<input type="hidden" name="team_id" id="team_id" value="<?= $team_id; ?>">
<ul class="limited_drop_targets">
  @foreach($members as $key=> $value)
  <li member-id=<?= $value['id']; ?>>
              <h5>{{ $value['athlete_name'] }}</h5>
              <img src="@if(!empty($value->image)) {{url('/'.$value->image)}} @endif @if(empty($value->image)) {{url('/athlete_image/J.J.-Redick-1.png')}} @endif" class="img-responsive" alt="" height="70px" width="70px" style="margin-left: 283px;margin-top: -50px;" />
  </li>
  @endforeach
</ul>

<button class="btn btn-success order_submit">Change Order</button>

