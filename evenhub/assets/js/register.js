$(function(){
  /* unify submit for all forms */
  $('form[id^=form]').on('submit',function(e){
    e.preventDefault();
    let form=$(this)[0];
    if(!form.checkValidity()){e.stopPropagation(); form.classList.add('was-validated'); return;}

    let type=$(this).attr('id').replace('form','').toLowerCase();
    let data=$.param($(this).serializeArray())+'&type='+type;

    $.post('send_otp.php',data,function(r){
      toast(r.msg,r.success?'bg-success':'bg-danger');
      if(r.success) showOTPModal(type);
    },'json');
  });

  function showOTPModal(type){
    let html=`<div class="modal fade" id="otpModal" tabindex="-1">
      <div class="modal-dialog"><form class="modal-content" id="otpForm">
        <div class="modal-header"><h5 class="modal-title">Enter OTP</h5></div>
        <div class="modal-body"><input type="text" name="otp" class="form-control" placeholder="6-digit OTP" maxlength="6" pattern="[0-9]{6}" required></div>
        <div class="modal-footer"><button class="btn btn-primary w-100">Verify & Register</button></div>
      </form></div>
    </div>`;
    $('body').append(html);
    let modal=new bootstrap.Modal('#otpModal').show();

    $('#otpForm').on('submit',function(e){
      e.preventDefault();
      $.post('verify_otp.php',$(this).serialize(),function(r){
        toast(r.msg,r.success?'bg-success':'bg-danger');
        if(r.success) setTimeout(()=>location.href=r.goto,1500);
      },'json');
    });
  }

  function toast(msg,cls){
    let t=`<div class="toast align-items-center text-white ${cls} border-0" role="alert"><div class="d-flex"><div class="toast-body">${msg}</div></div></div>`;
    $('.toast-container').append(t);
    new bootstrap.Toast($('.toast').last()[0]).show();
  }
});