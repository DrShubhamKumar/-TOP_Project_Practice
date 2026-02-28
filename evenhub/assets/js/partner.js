$(function(){
const partnerType = window.partnerType;
const partnerId   = window.partnerId;
/* ---------- INSTRUCTIONS MODAL ---------- */
('#instructionBtn').on('click',function(){
    let body='';
    if(partnerType==='Delivery Partner'){
      body=`<ol>
        <li>Accept orders from “Assigned” list.</li>
        <li>Click “Picked” after collecting from warehouse.</li>
        <li>Click “On the way” when leaving for customer.</li>
        <li>Collect digital signature at doorstep → mark “Delivered”.</li>
        <li>Map refreshes every 15 s – follow shortest route.</li>
      </ol>`;
    }else if(partnerType==='Resource Supplier'){
      body=`<ol>
        <li>Use “Stock In” when new inventory arrives.</li>
        <li>Use “Stock Out” when sending to warehouse.</li>
        <li>Low-stock alerts (< 5) appear automatically.</li>
        <li>Charts update instantly – plan purchase cycles.</li>
      </ol>`;
    }else{
      body=`<ol>
        <li>Add capital via “+ Add Capital” – instant ledger entry.</li>
        <li>Withdraw dividend only when surplus is green.</li>
        <li>Share % = your investment ÷ total investment.</li>
        <li>Monthly PDF report auto-generated – download anytime.</li>
      </ol>`;
    }
    
 
('#instructionBody').html(body);
new bootstrap.Modal('#instructionModal').show();
});
/* ---------- DELIVERY PARTNER ---------- */
if(partnerType==='Delivery Partner'){
loadDelivery();
setInterval(loadDelivery,15000); // 15 s refresh
$('#refreshDelivery').on('click',loadDelivery);
Copy
function loadDelivery(){
  $.post('ajax/delivery.php',{action:'loadAssigned'},r=>{
    $('#assignedToday').text(r.data.filter(x=>!x.status||x.status==='assigned').length);
    $('#pickedToday').text(r.data.filter(x=>x.status==='picked').length);
    $('#onthewayToday').text(r.data.filter(x=>x.status==='ontheway').length);
    $('#deliveredToday').text(r.data.filter(x=>x.status==='delivered').length);
    buildDeliveryList(r.data);
    initMap(r.data);
  },'json');
}

function buildDeliveryList(data){
  let html='';
  data.forEach(o=>{
    let badge='warning';
    if(o.status==='picked') badge='info';
    if(o.status==='ontheway') badge='primary';
    if(o.status==='delivered') badge='success';
    html+=`<div class="card mb-2 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-bold">Order #${o.id}</div>
            <div class="small">${o.fullname} • ${o.mobile}</div>
            <div class="small">${o.address}, ${o.city}</div>
          </div>
          <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-${badge}">${o.status||'Assigned'}</span>
            ${!o.status?`<button class="btn btn-sm btn-success acceptBtn" data-id="${o.id}">Accept</button>`:''}
            ${o.status==='assigned'?`<button class="btn btn-sm btn-warning pickedBtn" data-id="${o.id}">Picked</button>`:''}
            ${o.status==='picked'?`<button class="btn btn-sm btn-primary ontwayBtn" data-id="${o.id}">On the way</button>`:''}
            ${o.status==='ontheway'?`<button class="btn btn-sm btn-success deliveredBtn" data-id="${o.id}">Delivered</button>`:''}
          </div>
        </div>
      </div>
    </div>`;
  });
  $('#deliveryList').html(html||'<div class="alert alert-info">No orders</div>');
}

$(document).on('click','.acceptBtn',function(){
  let id=$(this).data('id');
  $.post('ajax/delivery.php',{action:'accept',order_id:id},r=>{ loadDelivery(); });
});
$(document).on('click','.pickedBtn',function(){
  let id=$(this).data('id');
  $.post('ajax/delivery.php',{action:'picked',order_id:id},r=>{ loadDelivery(); });
});
$(document).on('click','.ontwayBtn',function(){
  let id=$(this).data('id');
  $.post('ajax/delivery.php',{action:'ontheway',order_id:id},r=>{ loadDelivery(); });
});
$(document).on('click','.deliveredBtn',function(){
  let id=$(this).data('id');
  // open signature modal
  let html=`<div class="modal fade" id="signModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header"><h5>Digital Signature</h5></div>
      <div class="modal-body">
        <canvas id="sigCanvas" width="400" height="200" style="border:1px solid #ccc"></canvas>
        <br><button class="btn btn-sm btn-secondary" id="clearSig">Clear</button>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" id="saveSig">Save & Deliver</button>
      </div>
    </div></div>
  </div>`;
  $('body').append(html); new bootstrap.Modal('#signModal').show();

  let canvas=document.getElementById('sigCanvas');
  let ctx=canvas.getContext('2d');
  let drawing=false;
  canvas.onmousedown=()=>drawing=true;
  canvas.onmouseup=()=>drawing=false;
  canvas.onmousemove=(e)=>{
    if(!drawing) return;
    ctx.lineWidth=2; ctx.lineCap='round';
    ctx.lineTo(e.offsetX,e.offsetY); ctx.stroke();
  };
  $('#clearSig').on('click',()=>{ ctx.clearRect(0,0,canvas.width,canvas.height); });
  $('#saveSig').on('click',()=>{
    let data=canvas.toDataURL('image/png');
    $.post('ajax/delivery.php',{action:'delivered',order_id:id,signature:data},r=>{
      bootstrap.Modal.getInstance('#signModal').hide();
      loadDelivery();
    });
  });
});

/* geo location every 10 s */
if(navigator.geolocation){
  setInterval(()=>{
    navigator.geolocation.getCurrentPosition(pos=>{
      $.post('ajax/delivery.php',{action:'updateLocation',lat:pos.coords.latitude,lng:pos.coords.longitude});
      $('#deliverLat').val(pos.coords.latitude);
      $('#deliverLng').val(pos.coords.longitude);
    });
  },10000);
}

let map,markers=[];
function initMap(data){
  let first=data[0]||{lat:20.2961,lng:85.8245};
  map = new google.maps.Map(document.getElementById('map'),{zoom:14,center:{lat:parseFloat(first.lat),lng:parseFloat(first.lng)}});
  markers.forEach(m=>m.setMap(null)); markers=[];
  data.forEach(o=>{
    if(o.lat&&o.lng){
      let m=new google.maps.Marker({
        position:{lat:parseFloat(o.lat),lng:parseFloat(o.lng)},
        map:map,
        title:`Order ${o.id}`
      });
      markers.push(m);
    }
  });
}
}
/* ---------- SUPPLIER ---------- */
if(partnerType==='Resource Supplier'){
loadSupplier();
setInterval(loadSupplier,30000);
Copy
function loadSupplier(){
  $.post('ajax/supplier.php',{action:'loadStock',pid:partnerId},r=>{
    buildStockTable(r.data);
    $('#lowStockCount').text(r.data.filter(x=>x.stock_left<5).length);
    let stockValue=r.data.reduce((s,a)=>s+(a.stock_left*a.price*(1-a.discount/100)),0);
    $('#stockValue').text('₹'+stockValue.toFixed(2));
    $('#totalCats').text([...new Set(r.data.map(x=>x.category))].length);
  },'json');
  // in/out this month
  $.post('ajax/supplier.php',{action:'monthIn',pid:partnerId},r=>{
    $('#monthlyIn').text(r.qty);
  },'json');
}

function buildStockTable(data){
  let html='<table class="table table-sm table-bordered"><thead><tr><th>Product</th><th>Brand</th><th>Stock Left</th><th>Actions</th></tr></thead><tbody>';
  data.forEach(p=>{
    let badge=p.stock_left<5?'<span class="badge bg-danger">Low</span>':'';
    html+=`<tr>
      <td>${p.name} ${badge}</td>
      <td>${p.brand}</td>
      <td>${p.stock_left}</td>
      <td>
        <button class="btn btn-sm btn-success inBtn" data-id="${p.id}">In</button>
        <button class="btn btn-sm btn-warning outBtn" data-id="${p.id}">Out</button>
      </td>
    </tr>`;
  });
  html+='</tbody></table>';
  $('#stockTable').html(html);
}

$(document).on('click','.inBtn',function(){
  let id=$(this).data('id');
  let qty=prompt('Quantity IN:');
  if(!qty||qty<=0) return;
  $.post('ajax/supplier.php',{action:'stockIn',product_id:id,qty:qty},r=>{ loadSupplier(); });
});
$(document).on('click','.outBtn',function(){
  let id=$(this).data('id');
  let qty=prompt('Quantity OUT:');
  if(!qty||qty<=0) return;
  $.post('ajax/supplier.php',{action:'stockOut',product_id:id,qty:qty},r=>{ loadSupplier(); });
});

$('#addStockBtn').on('click',()=> alert('Use Stock-In buttons beside each product'));
}
/* ---------- INVESTOR ---------- */
if(partnerType==='Investor'){
loadInvestor();
function loadInvestor(){post('ajax/investor.php',{action:'dashboard',pid:partnerId},r=>{
        
 
('#totalInvested').text('₹'+parseFloat(r.invested).toFixed(2));
('#totalDividend').text('₹'+parseFloat(r.dividend).toFixed(2));
        
 
('#companyRevenue').text('₹'+parseFloat(r.companyRevenue).toFixed(2));
$('#myShare').text(r.myShare+'%');
Copy
    // charts
    let months=Object.keys(r.revChart);
    let revData=Object.values(r.revChart);
    new Chart(document.getElementById('revenueChart'),{type:'line',data:{labels:months,datasets:[{label:'Revenue ₹',data:revData,borderColor:'#20c997',fill:false}]}});
    new Chart(document.getElementById('shareChart'),{type:'doughnut',data:{labels:['Your Share','Others'],datasets:[{data:[r.myShare,100-r.myShare],backgroundColor:['#ff6600','#e0e0e0']}]}});
  },'json');
}

$('#addCapitalBtn').on('click',()=>{
  let amt=prompt('Amount to invest:');
  if(!amt||amt<=0) return;
  $.post('ajax/investor.php',{action:'addCapital',amount:amt},r=>{ loadInvestor(); toast('Capital added','bg-success'); });
});
$('#withdrawBtn').on('click',()=>{
  let amt=prompt('Amount to withdraw (dividend):');
  if(!amt||amt<=0) return;
  $.post('ajax/investor.php',{action:'withdraw',amount:amt},r=>{ loadInvestor(); toast('Dividend withdrawn','bg-success'); });
});
$('#reportBtn').on('click',()=>{ location.href='ajax/investor.php?action=report'; });
}
function toast(msg,cls){let t=<div class="toast align-items-center text-white ${cls} border-0" role="alert"><div class="d-flex"><div class="toast-body">${msg}</div></div></div>;('.toast−container').append(t);newbootstrapToast(('.toast').last()[0]).show();}});