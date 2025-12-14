
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/styles.css" />
  <!-- bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
  </style>
</head>
<body>
 <div id="toast"></div>
  <div class="auth-container">
    <h2 class="headline"><span class="highlight">Welcome</span> Back</h2>

    <form id="loginForm">
      <div class="auth-input">
        <label>Email</label>
        <input type="email" name="email" required />
      </div>

      <div class="auth-input">
        <label>Password</label>
        <input type="password" name="password" required />
      </div>

      <div>
          <a href="forgot_password.php" class="sign-in tagline" style="display: flex; justify-content: end">Forgot Password?</a>
      </div>
     

      <button type="submit" class="auth-tbn"  style="">Login</button>
    </form>



    <div class="auth-footer">
      Don't have an account? <a href="signup.php">Sign up</a>
    </div>
  </div>

  <script>
function showToast(message){
    const toast = document.getElementById('toast');
    toast.innerHTML = message;
    toast.className = 'show';
    setTimeout(()=> toast.className='', 5000);
}
document.getElementById('loginForm').addEventListener('submit', function(e){
    e.preventDefault();

     

    const formData = new FormData(this);

    fetch('services/login_db.php', {
        method: 'POST',
        body: formData
    })
 .then(res => res.json()) 
 .then(data => { showToast(data.message); 
  if(data.success)
    { 
      const formContainer = this.parentElement; // container holding the form
    formContainer.innerHTML = `
        <div class="d-flex flex-column align-items-center justify-content-center" style="padding:50px;">
            <p class="tagline mb-4">Logging in...</p>
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
      setTimeout(()=> 
      location.href='index.php', 1000);
    } 
  }) .catch(err => 
  { console.error(err);
     showToast("Something went wrong. Please try again.");
     });
});



</script>
</body>
</html>
