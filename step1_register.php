<link rel="stylesheet" href="auth.css">

<div class="auth-container">
  <div class="auth-form">
    <form action="step1_process.php" method="POST">
      <h2>Get Started Now</h2>

      <input type="text" name="name" placeholder="Name as per Aadhaar" required>
      <input type="text" name="mobile" placeholder="Mobile Number" required>
      <input type="email" name="email" placeholder="Email address" required>

      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>

      <button type="submit">Send OTP</button>
    </form>
  </div>

  <div class="auth-media">
    <img src="leaf.jpg">
  </div>
</div>
