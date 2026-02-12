
<div class="row">
  @foreach($data as $value)
  <div class="col-sm-4">
    <input id="order_array_id" value="{{ $value['question'] }}" type="text" class="validate" readonly>
    <br>
    <input id="order_array_id" name="oder_array[]" value="{{ $value['s_order'] }}" type="text" class="validate" required>
    <input name="oder_array_id[]" value="{{ $value['id'] }}" type="hidden" class="validate">
  </div>
  @endforeach
</div>