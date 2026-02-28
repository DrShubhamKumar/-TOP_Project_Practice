$(function(){

  /* ----- Profile Photo ----- */
  $('#picBtn').on('click',()=> $('#picInput').click());
  $('#picInput').on('change',function(){
    let file=this.files[0];
    if(!file) return;
    let fd=new FormData();
    fd.append('pic',file);
    fetch('api/upload_profile.php',{method:'POST',body:fd})
      .then(r=>r.json()).then(d=>{
        toast(d.msg,d.ok?'bg-success':'bg-danger');
        if(d.ok) $('#profImg').attr('src',d.url+'?t='+Date.now());
      });
  });

  /* ----- Address CRUD ----- */
  $('#addAddrBtn').on('click',()=> showAddrModal());
  $(document).on('click','.edit-addr',function(){
    let id=$(this).data('id');
    fetch('api/get_address.php?id='+id).then(r=>r.json()).then(d=>{
      showAddrModal(d);
    });
  });
  $(document).on('click','.del-addr',function(){
    if(!confirm('Delete this address?')) return;
    let id=$(this).data('id');
    fetch('api/del_address.php',{method:'POST',body:$.param({id})},{}).then(r=>r.json()).then(d=>{
      toast(d.msg,d.ok?'bg-success':'bg-danger');
      if(d.ok) location.reload();
    });
  });

  function showAddrModal(data={}){
    let html=`<div class="modal fade" id="addrModal" tabindex="-1">
      <div class="modal-dialog"><form class="modal-content" id="addrForm">
        <div class="modal-header"><h5 class="modal-title">${data.id?'Edit':'Add'} Address</h5></div>
        <div class="modal-body">
          <input type="hidden" name="id" value="${data.id||''}">
          <div class="row g-2">
            <div class="col-md-6"><label>Full Name</label><input class="form-control" name="fullname" value="${data.fullname||''}" required></div>
            <div class="col-md-6"><label>Mobile</label><input class="form-control" name="mobile" pattern="[0-9]{10}" value="${data.mobile||''}" required></div>
            <div class="col-12"><label>Address</label><textarea class="form-control" name="address" rows="2" required>${data.address||''}</textarea></div>
            <div class="col-md-4"><label>City</label><input class="form-control" name="city" value="${data.city||''}" required></div>
            <div class="col-md-4"><label>State</label><input class="form-control" name="state" value="${data.state||''}" required></div>
            <div class="col-md-4"><label>PIN</label><input class="form-control" name="pincode" pattern="[0-9]{6}" value="${data.pincode||''}" required></div>
            <div class="col-12"><label><input type="checkbox" name="is_default" ${data.is_default?'checked':''}> Set as default</label></div>
          </div>
        </div>
        <div class="modal-footer"><button class="btn btn-primary w-100">Save</button></div>
      </form></div>
    </div>`;
    $('body').append(html); new bootstrap.Modal('#addrModal').show();
    $('#addrForm').on('submit',function(e){
      e.preventDefault();
      fetch('api/save_address.php',{method:'POST',body:new FormData(this)})
        .then(r=>r.json()).then(d=>{
          toast(d.msg,d.ok?'bg-success':'bg-danger');
          if(d.ok) location.reload();
        });
    });
  }

  /* ----- Password Change ----- */
  $('#pwdForm').on('submit',function(e){
    e.preventDefault();
    if($('[name=new]',this).val() !== $('[name=conf]',this).val()){
      toast('New passwords do not match','bg-warning'); return;
    }
    fetch('api/change_pwd.php',{method:'POST',body:new FormData(this)})
      .then(r=>r.json()).then(d=>{
        toast(d.msg,d.ok?'bg-success':'bg-danger');
        if(d.ok) this.reset();
      });
  });
  $('#newPwd').on('input',function(){
    let s=strength($(this).val());
    $('#strength').text(s.text).removeClass().addClass('form-text '+s.cls);
  });
  function strength(p){
    if(p.length<6) return {text:'Weak',cls:'text-danger'};
    if(/[A-Z]/.test(p)&&/[0-9]/.test(p)&&/[^A-Za-z0-9]/.test(p)) return {text:'Strong',cls:'text-success'};
    return {text:'Medium',cls:'text-warning'};
  }

  /* ----- Cart Qty / Remove ----- */
  $(document).on('click','.qty-btn',function(){
    let id=$(this).data('id'), act=$(this).data('act');
    fetch('api/cart.php',{method:'POST',body:$.param({action:act,id})},{}).then(r=>r.json()).then(d=>{
      if(d.ok) location.reload(); else toast(d.msg,'bg-danger');
    });
  });
  $(document).on('click','.rm-btn',function(){
    let id=$(this).data('id');
    fetch('api/cart.php',{method:'POST',body:$.param({action:'remove',id})},{}).then(r=>r.json()).then(d=>{
      if(d.ok) location.reload(); else toast(d.msg,'bg-danger');
    });
  });

  function toast(msg,cls){
    let t=`<div class="toast align-items-center text-white ${cls} border-0" role="alert"><div class="d-flex"><div class="toast-body">${msg}</div></div></div>`;
    $('.toast-container').append(t);
    new bootstrap.Toast($('.toast').last()[0]).show();
  }
});