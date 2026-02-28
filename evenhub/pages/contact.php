<?php require_once '../config.php'; ?>
<!doctype html>
<html data-theme="<?= $_SESSION['theme'] ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contact Us – Celebration Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container my-5" style="max-width:600px">
  <h2 class="mb-4">Contact Us</h2>
  <form id="contactForm">
    <div class="mb-3"><label>Name*</label><input type="text" name="name" class="form-control" required></div>
    <div class="mb-3"><label>Email*</label><input type="email" name="email" class="form-control" required></div>
    <div class="mb-3"><label>Subject*</label><input type="text" name="subject" class="form-control" required></div>
    <div class="mb-3"><label>Message*</label><textarea name="message" class="form-control" rows="4" required></textarea></div>
    <button class="btn btn-primary w-100" type="submit">Send Message</button>
  </form>
  <div id="contactResult" class="mt-3"></div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
$('#contactForm').on('submit', function(e){
  e.preventDefault();
  $.post('../api/contact_submit.php', $(this).serialize(), r=>{
    $('#contactResult').html(`<div class="alert alert-${r.ok?'success':'danger'}">${r.msg}</div>`);
    if(r.ok) this.reset();
  },'json');
});
</script>
</body>
</html>