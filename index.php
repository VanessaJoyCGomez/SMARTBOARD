<?php 

session_start(); 

$errors= [ 
  'login' => $_SESSION['login_error'] ?? '', 
  'signup'=> $_SESSION['signup_error'] ?? ''

]; 
$activeForm = $_SESSION['active_form'] ?? 'loginsignup';

session_unset(); 

function showError ($error) { 
  return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}
function isActiveForm($formName, $activeForm) {
  return $formName === $activeForm ? 'active' : '';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartBoard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="form-box  <?= isActiveForm('loginsignup', $activeForm); ?>" id="loginsignup1">
  <div class="landing">
    <div class="content">
        
            <form action ="" method="post">
      <img src="logo.png" alt="SmartBoard Logo" class="logo">
      <h1>SMARTBOARD</h1>
      <div class="buttons">
  <a href="#" class="btn login" onclick="showForm('login-form')">Log In</a>
  <a href="#" class="btn signup" onclick="showForm('signup-form')">Sign Up</a>
  </form>
        </div>
    </div>
  </div>
</div> 

<div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
    <div class="auth-page">
    <div class="auth-container">
      <form action ="login_register.php" method="post">
    <h2>Log In</h2>
     <?= showError($errors['login']); ?>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login">Log In</button>
      <p>Don’t have an account? <a href="#" onclick="showForm('signup-form')">Sign Up</a></p>
    </form>
  </div>
  </div>
  </div>

  <div class="form-box <?= isActiveForm('signup', $activeForm); ?>" id="signup-form">
  <div class="auth-page">
   
   <div class="auth-container">
            <form action ="login_register.php" method="post">
    <h2>Sign Up</h2>
    <?= showError($errors['signup']); ?>
    
      <input type="text" name="name" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="signup">Sign Up</button>
      <p>Already have an account? <a href="#" onclick="showForm('login-form')">Log In</a></p>
    
    </form>
  </div>
  </div>
  </div>

<script src="script.js"></script>
</body>
</html>
