$(function(){

  /* auto refresh orders every 30 s */
  setInterval(()=> {
    $('#orderTable tbody').load(location.href+' #orderTable tbody');
    $('#orderCount').load(location.href+' #orderCount');
  },30000);

  /* order status change */
  $(document).on('change','.status-select',function(){
    let id=$(this).closest('tr').data('id');
    let status=$(this).val();
    $.post('ajax/order_status.php',{id,status},r=>{});
  });

  /* product add / edit modal */
  $('#addProdBtn').on('click',()=> showProdModal());
  $(document).on('click','.edit-prod',function(){
    let id=$(this).closest('tr').data('id');
    fetch('ajax/get_product.php?id='+id).then(r=>r.json()).then(d=> showProdModal(d));
  });
  $(document).on('click','.del-prod',function(){
    if(!confirm('Delete product?')) return;
    let id=$(this).closest('tr').data('id');
    $.post('ajax/product_crud.php',{action:'delete',id},r=>{
      location.reload();
    },'json');
  });

  function showProdModal(data={}){
    let html=`<div class="modal fade" id="prodModal" tabindex="-1">
      <div class="modal-dialog modal-lg"><form class="modal-content" id="prodForm" enctype="multipart/form-data">
        <div class="modal-header"><h5 class="modal-title">${data.id?'Edit':'Add'} Product</h5></div>
        <div class="modal-body">
          <input type="hidden" name="id" value="${data.id||''}">
          <div class="row g-2">
            <div class="col-md-6"><label>Name*</label><input class="form-control" name="name" value="${data.name||''}" required></div>
            <div class="col-md-6"><label>Brand*</label><input class="form-control" name="brand" value="${data.brand||''}" required></div>
            <div class="col-md-4"><label>Price*</label><input type="number" step="0.01" class="form-control" name="price" value="${data.price||''}" required></div>
            <div class="col-md-4"><label>Discount %</label><input type="number" step="0.01" class="form-control" name="discount" value="${data.discount||''}"></div>
            <div class="col-md-4"><label>Stock*</label><input type="number" class="form-control" name="quantity" value="${data.quantity||''}" required></div>
            <div class="col-md-6"><label>Category*</label><input class="form-control" name="category" value="${data.category||''}" required></div>
            <div class="col-md-6"><label>Delivery Charge</label><input type="number" step="0.01" class="form-control" name="delivery_charge" value="${data.delivery_charge||''}"></div>
            <div class="col-12"><label>Description</label><textarea class="form-control" name="description" rows="2">${data.description||''}</textarea></div>
            <div class="col-md-6"><label>Product Image</label><input type="file" class="form-control" name="image" accept="image/*"></div>
            <div class="col-md-6"><label><input type="checkbox" name="emi_available" ${data.emi_available?'checked':''}> EMI Available</label></div>
          </div>
        </div>
        <div class="modal-footer"><button class="btn btn-primary w-100">Save Product</button></div>
      </form></div>
    </div>`;
    $('body').append(html); new bootstrap.Modal('#prodModal').show();
    $('#prodForm').on('submit',function(e){
      e.preventDefault();
      let formData=new FormData(this);
      formData.append('action',data.id?'edit':'add');
      $.ajax({url:'ajax/product_crud.php',type:'POST',data:formData,contentType:false,processData:false,success:r=> location.reload()});
    });
  }

  /* block/unblock users / partners */
  $(document).on('click','.block-btn',function(){
    let tr=$(this).closest('tr');
    let id=tr.data('id');
    let cur=tr.find('td').eq(5).hasClass('text-danger')?1:0;
    $.post('ajax/block_unblock.php',{id,current:cur},r=>{
      if(r.new){
        tr.find('td').eq(5).removeClass('text-success').addClass('text-danger').text('Blocked');
        $(this).removeClass('btn-warning').addClass('btn-success').text('Unblock');
      }else{
        tr.find('td').eq(5).removeClass('text-danger').addClass('text-success').text('Active');
        $(this).removeClass('btn-success').addClass('btn-warning').text('Block');
      }
    },'json');
  });

  /* reports load */
  $('#loadReportBtn').on('click',function(){
    let range=$('#rangeSelect').val();
    $.post('ajax/reports.php',{range},r=>{
      renderCharts(r.sales,r.tax);
    },'json');
  });

  function renderCharts(sales,tax){
    let labels=Object.keys(sales);
    let salesData=Object.values(sales);
    let taxData  =Object.values(tax);

    new Chart(document.getElementById('salesChart'),{
      type:'line',
      data:{
        labels:labels,
        datasets:[{label:'Sales ₹',data:salesData,borderColor:'#ff6600',fill:false}]
      }
    });
    new Chart(document.getElementById('taxChart'),{
      type:'bar',
      data:{
        labels:labels,
        datasets:[{label:'Tax ₹',data:taxData,backgroundColor:'#20c997'}]
      }
    });
  }

  /* settings save */
  $('#settingsForm').on('submit',function(e){
    e.preventDefault();
    $.post('ajax/save_settings.php',$(this).serialize(),r=>{
      toast('Settings saved','bg-success');
    });
  });

  function toast(msg,cls){
    let t=`<div class="toast align-items-center text-white ${cls} border-0" role="alert"><div class="d-flex"><div class="toast-body">${msg}</div></div></div>`;
    $('.toast-container').append(t);
    new bootstrap.Toast($('.toast').last()[0]).show();
  }
});