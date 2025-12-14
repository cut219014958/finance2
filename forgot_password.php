<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>
<link rel="stylesheet" href="css/styles.css">

<!-- bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <title>Login</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:"Inter", sans-serif; }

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

<div class="auth-container">
  <h2 class="headline"><span class="highlight">Forgot</span> Password</h2>

  <form id="forgotForm">
    <div class="auth-input">
      <label>Email</label>
      <input type="email" name="email" required />
    </div>
    <button type="submit" class="auth-tbn">Reset Link</button>
  </form>
</div>

<!-- Toast -->
<div id="toast"></div>

<script>
function showToast(message) {
    const toast = document.getElementById("toast");
    toast.innerHTML = message; // allow HTML links
    toast.className = "show";
    setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 5000);
}

document.getElementById('forgotForm').addEventListener('submit', function(e){
    e.preventDefault();

    

    const formData = new FormData(this);

    fetch('services/forgot_password.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
       const formContainer = this.parentElement; // container holding the form
    formContainer.innerHTML = `
        <div class="d-flex flex-column align-items-center justify-content-center" style="padding:50px;">
            <p class="tagline mb-4">Loading...</p>
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;

        // If local test, show clickable link
        if(data.message.includes('Reset link (test):')) {
            const link = data.message.split('Reset link (test): ')[1];
            showToast(`Click to reset password: <a href="${link}" target="_blank" style="color: rgba(255, 255, 255, 1);">${link}</a>`);
        } else {
            showToast(data.message);
        }
    })
    .catch(err => {
        showToast("Something went wrong!");
        console.error(err);
    });
});
</script>

</body>
</html>
