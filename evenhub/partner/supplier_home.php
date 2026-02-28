<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card text-white bg-success"><div class="card-body"><h5 id="totalCats">0</h5><small>Categories Supplied</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-warning"><div class="card-body"><h5 id="lowStockCount">0</h5><small>Low Stock Alerts</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-info"><div class="card-body"><h5 id="stockValue">₹0</h5><small>Total Stock Value</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-primary"><div class="card-body"><h5 id="monthlyIn">0</h5><small>This Month In</small></div></div></div>
</div>

<!-- Stock Table -->
<div class="card shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Your Stock Summary</span>
    <button class="btn btn-sm btn-primary" id="addStockBtn">+ Stock In</button>
  </div>
  <div class="card-body"><div id="stockTable"></div></div>
</div>

<!-- Charts -->
<div class="row mt-4 g-3">
  <div class="col-md-6"><canvas id="inOutChart" height="200"></canvas></div>
  <div class="col-md-6"><canvas id="valueChart" height="200"></canvas></div>
</div>