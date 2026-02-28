$(function(){

  /* ---------- Normal Login ---------- */
  $('form[id^=formL]').on('submit',function(e){
    e.preventDefault();
    let form=$(this)[0];
    if(!form.checkValidity()){e.stopPropagation(); form.classList.add('was-validated'); return;}

    let data=$(this).serialize()+'&type='+$(this).find('input[name=type]').val();
    $.post('ajax/login_check.php',data,function(r){
      toast(r.msg,r.success?'bg-success':'bg-danger');
      if(r.success) showOTPModal();
    },'json');
  });

  /* ---------- Forgot Click ---------- */
  $('.fp-link').on('click',function(){
    let html=`<div class="modal fade" id="fpModal" tabindex="-1">
      <div class="modal-dialog"><form class="modal-content" id="fpForm">
        <div class="modal-header"><h5 class="modal-title">Reset ID/Password</h5></div>
        <div class="modal-body">
          <p class="small text-muted">Enter registered email & mobile (both)</p>
          <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
          <div class="mb-3"><input type="tel" name="mobile" class="form-control" placeholder="Mobile" pattern="[0-9]{10}" required></div>
        </div>
        <div class="modal-footer"><button class="btn btn-warning w-100">Send Dual OTP</button></div>
      </form></div>
    </div>`;
    $('body').append(html); new bootstrap.Modal('#fpModal').show();
    handleFP();
  });

  function handleFP(){
    $('#fpForm').on('submit',function(e){
      e.preventDefault();
      $.post('ajax/forgot_send_dual_otp.php',$(this).serialize(),function(r){
        toast(r.msg,r.success?'bg-success':'bg-danger');
        if(r.success) showDualOTPModal();
      },'json');
    });
  }

  function showDualOTPModal(){
    $('#fpModal').remove();
    let html=`<div class="modal fade" id="dualModal" tabindex="-1">
      <div class="modal-dialog"><form class="modal-content" id="dualForm">
        <div class="modal-header"><h5 class="modal-title">Verify Both OTPs</h5></div>
        <div class="modal-body">
          <div class="mb-3"><label>Email OTP</label><input type="text" name="otp_email" class="form-control" maxlength="6" pattern="[0-9]{6}" required></div>
          <div class="mb-3"><label>Mobile OTP</label><input type="text" name="otp_mobile" class="form-control" maxlength="6" pattern="[0-9]{6}" required></div>
          <div class="mb-3"><label>New UserID</label><input type="text" name="new_uid" class="form-control" required></div>
          <div class="mb-3"><label>New Password</label><input type="password" name="new_pwd" class="form-control" minlength="6" required></div>
        </div>
        <div class="modal-footer"><button class="btn btn-success w-100">Reset & Login</button></div>
      </form></div>
    </div>`;
    $('body').append(html); new bootstrap.Modal('#dualModal').show();

    $('#dualForm').on('submit',function(e){
      e.preventDefault();
      $.post('ajax/forgot_reset.php',$(this).serialize(),function(r){
        toast(r.msg,r.success?'bg-success':'bg-danger');
        if(r.success) setTimeout(()=>location.href=r.goto,1500);
      },'json');
    });
  }

  /* ---------- OTP Modal After Password OK ---------- */
  function showOTPModal(){
    let html=`<div class="modal fade" id="loModal" tabindex="-1">
      <div class="modal-dialog"><form class="modal-content" id="loForm">
        <div class="modal-header"><h5 class="modal-title">Enter Login OTP</h5></div>
        <div class="modal-body">
          <input type="text" name="otp" class="form-control" placeholder="6-digit OTP" maxlength="6" pattern="[0-9]{6}" required>
          <div class="text-center mt-3"><button type="button" class="btn btn-sm btn-link" id="resendBtn">Resend OTP</button><span id="countdown" class="ms-2"></span></div>
        </div>
        <div class="modal-footer"><button class="btn btn-primary w-100">Verify & Enter</button></div>
      </form></div>
    </div>`;
    $('body').append(html); new bootstrap.Modal('#loModal').show();
    startCountdown();
    $('#loForm').on('submit',function(e){
      e.preventDefault();
      $.post('ajax/verify_login_otp.php',$(this).serialize(),function(r){
        toast(r.msg,r.success?'bg-success':'bg-danger');
        if(r.success) setTimeout(()=>location.href=r.goto,1200);
      },'json');
    });
    $('#resendBtn').on('click',function(){ resendOTP(); });
  }

  function startCountdown(){
    let t=30;
    $('#resendBtn').hide();
    let x=setInterval(()=>{
      $('#countdown').text(t+'s'); t--;
      if(t<0){ clearInterval(x); $('#countdown').text(''); $('#resendBtn').show(); }
    },1000);
  }

  function resendOTP(){
    $.post('ajax/login_check.php',$('form:visible').serialize(),function(r){
      toast(r.msg,r.success?'bg-success':'bg-danger');
      if(r.success) startCountdown();
    },'json');
  }

  function toast(msg,cls){
    let t=`<div class="toast align-items-center text-white ${cls} border-0" role="alert"><div class="d-flex"><div class="toast-body">${msg}</div></div></div>`;
    $('.toast-container').append(t);
    new bootstrap.Toast($('.toast').last()[0]).show();
  }
});