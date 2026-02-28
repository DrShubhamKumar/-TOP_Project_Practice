<div class="row g-3 mb-4">
  <!-- Stats Cards -->
  <div class="col-md-3"><div class="card text-white bg-info"><div class="card-body"><h5 id="assignedToday">0</h5><small>Assigned Today</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-warning"><div class="card-body"><h5 id="pickedToday">0</h5><small>Picked Today</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-primary"><div class="card-body"><h5 id="onthewayToday">0</h5><small>On The Way</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-success"><div class="card-body"><h5 id="deliveredToday">0</h5><small>Delivered Today</small></div></div></div>
</div>

<!-- Assigned Orders List -->
<div class="card shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Assigned Orders (auto-refresh 15s)</span>
    <button class="btn btn-sm btn-outline-primary" id="refreshDelivery">🔄</button>
  </div>
  <div class="card-body"><div id="deliveryList"></div></div>
</div>

<!-- Live Map -->
<div class="card shadow-sm mt-4">
  <div class="card-header">Live Navigation</div>
  <div class="card-body p-0"><div id="map" style="height:400px"></div></div>
</div>

<!-- Hidden -->
<input type="hidden" id="deliverLat" value="">
<input type="hidden" id="deliverLng" value="">