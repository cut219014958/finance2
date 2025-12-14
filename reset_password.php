<?php
$token = $_GET['token'] ?? '';
if(!$token) {
    die('Invalid token.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/styles.css" />
  <!-- bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <title>Login</title>
  <title>Login</title>
  <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Inter", sans-serif;
}

body {
  background: #f4f7fa;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}

  .headline { font-size: 28px; margin-bottom: 20px; }
  </style>
</head>
<body>

<div id="toast"></div>
  <div class="auth-container">
<h2 class="headline"><span class="highlight">Reset</span> Password</h2>

  <form id="resetForm">
    <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">


    <div class="auth-input">
      <label>New Password</label>
      <input type="password" name="password" required />
    </div>

     <div class="auth-input">
        <label>Confirm Password</label>
        <input type="password" name="password_confirm" required>
    </div>

    <button type="submit" class="auth-tbn">Reset Password</button>
  </form>
</div>

<script>
    function showToast(message) {
    const toast = document.getElementById("toast");
    toast.innerHTML = message; // allow HTML links
    toast.className = "show";
    setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 6000);
}

document.getElementById('resetForm').addEventListener('submit', function(e){
    e.preventDefault();

   

    const formData = new FormData(this);

    fetch('services/reset_password.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        showToast(data.message);
        if(data.success){
       const formContainer = this.parentElement; // container holding the form
    formContainer.innerHTML = `
        <div class="d-flex flex-column align-items-center justify-content-center" style="padding:50px;">
            <p class="tagline mb-4">Reseting Password...</p>
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
            setTimeout(()=> location.href='login.php', 3000);
        }
    });
});
</script>

</body>
</html>
