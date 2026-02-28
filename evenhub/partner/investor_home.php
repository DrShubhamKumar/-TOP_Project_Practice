<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card text-white bg-primary"><div class="card-body"><h5 id="totalInvested">₹0</h5><small>Total Invested</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-success"><div class="card-body"><h5 id="totalDividend">₹0</h5><small>Dividend Received</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-info"><div class="card-body"><h5 id="companyRevenue">₹0</h5><small>Company Revenue</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-warning"><div class="card-body"><h5 id="myShare">0%</h5><small>Your Share %</small></div></div></div>
</div>

<!-- Quick Actions -->
<div class="card shadow-sm">
  <div class="card-header">Quick Actions</div>
  <div class="card-body d-flex gap-2">
    <button class="btn btn-primary" id="addCapitalBtn">+ Add Capital</button>
    <button class="btn btn-success" id="withdrawBtn">- Withdraw Dividend</button>
    <button class="btn btn-info" id="reportBtn">📊 Download Report</button>
  </div>
</div>

<!-- Charts -->
<div class="row mt-4 g-3">
  <div class="col-md-6"><canvas id="revenueChart" height="200"></canvas></div>
  <div class="col-md-6"><canvas id="shareChart" height="200"></canvas></div>
</div>