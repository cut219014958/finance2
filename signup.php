<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="auth.css" />
  <title>Sign Up</title>
  <link rel="stylesheet" href="css/styles.css">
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
   <div id="toast" class="toast">
  <span id="toast-message"></span>
  <span id="toast-close" class="toast-close">&times;</span>
</div>


  <div class="auth-container">
  
    <h2 class="headline"><span class="highlight">Create</span> Account</h2>

    <form id="signupForm">
      <div class="auth-input">
        <label>Full Name</label>
        <input type="text" name="fullname" required />
      </div>

      <div class="auth-input">
        <label>Email</label>
        <input type="email" name="email" required />
      </div>

      <div class="auth-input">
        <label>Password</label>
        <input type="password" name="password" required />
      </div>

      <button type="submit" class="auth-tbn " name="submit">Sign Up</button>
    </form>

    <div class="auth-footer">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>

 <script>
let isSubmitting = false;

document.getElementById('signupForm').addEventListener('submit', function(e){
    e.preventDefault();
    if(isSubmitting) return;
    isSubmitting = true;

    

    const formData = new FormData(this);

    fetch('services/register.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
      
     
        // Show toast at top
        showToast(data.message);


        // Redirect after 3 seconds
        if(data.success && data.redirect){
         const formContainer = this.parentElement; // container holding the form
    formContainer.innerHTML = `
        <div class="d-flex flex-column align-items-center justify-content-center" style="padding:50px;">
            <p class="tagline mb-4">Signing up...</p>
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;

            setTimeout(() => {
                window.location.href = data.redirect;
            }, 3000);
        }
    })
    .catch(err => {
        console.error(err);
        formContainer.innerHTML = `<p style="color:red;">Something went wrong. Please try again.</p>`;
        isSubmitting = false;
    });
});

function showToast(message) {
    const toast = document.getElementById("toast");
    const toastMessage = document.getElementById("toast-message");
    const toastClose = document.getElementById("toast-close");

    toastMessage.textContent = message;
    toast.classList.add("show");

    setTimeout(() => toast.classList.remove("show"), 3000);
    toastClose.onclick = () => toast.classList.remove("show");
}
</script>

</body>
</html>
