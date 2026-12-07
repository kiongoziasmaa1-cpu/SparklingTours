<div class="border rounded p-3 mb-3" data-route-fare>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="h5 mb-0">Vehicle option</h3>
        <button type="button" class="btn btn-outline-danger btn-sm" data-remove-route-fare>Remove</button>
    </div>
    <div class="row">
        <div class="col-md-4"><label class="form-label">Vehicle</label><input class="form-control" name="fares[{{$index}}][vehicle_type_name]" value="{{$fare['vehicle_type_name']??''}}" maxlength="150" required></div>
        <div class="col-md-4"><label class="form-label">Price (TZS, optional)</label><input class="form-control" name="fares[{{$index}}][price]" type="number" step="0.01" min="0" value="{{$fare['price']??''}}"></div>
        <div class="col-md-4"><label class="form-label">Maximum people</label><input class="form-control" name="fares[{{$index}}][maximum_passengers]" type="number" min="1" max="500" value="{{$fare['maximum_passengers']??4}}" required></div>
    </div>
</div>
