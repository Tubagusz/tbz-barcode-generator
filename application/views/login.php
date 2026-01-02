<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="ZTE Product Management System">
  <meta name="author" content="">

  <title>Login - ZTE Apps</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="<?php echo base_url('assets/') ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Modern Tech Theme -->
  <link href="<?php echo base_url('assets/') ?>css/modern-tech.css" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Inter', sans-serif;
      background: #0a0a0f;
      min-height: 100vh;
      display: flex;
      position: relative;
      overflow: hidden;
    }
    
    /* Split Layout */
    .split-container {
      display: flex;
      width: 100%;
      min-height: 100vh;
    }
    
    /* Left Side - Login Form */
    .left-side {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      position: relative;
      background: linear-gradient(135deg, #0a0a0f 0%, #121218 100%);
    }
    
    /* Animated Background for Left Side */
    .left-side::before {
      content: '';
      position: absolute;
      width: 400px;
      height: 400px;
      background: radial-gradient(circle, rgba(139, 92, 246, 0.15) 0%, transparent 70%);
      top: -100px;
      left: -100px;
      animation: float 8s ease-in-out infinite;
    }
    
    .left-side::after {
      content: '';
      position: absolute;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(168, 85, 247, 0.1) 0%, transparent 70%);
      bottom: -50px;
      right: -50px;
      animation: float 8s ease-in-out infinite 2s;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(3deg); }
    }
    
    /* Right Side - Photo & Quote */
    .right-side {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 3rem;
      background: linear-gradient(135deg, #1a1a24 0%, #0f0f14 100%);
      position: relative;
      overflow: hidden;
    }
    
    .right-side::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(168, 85, 247, 0.05) 100%);
    }
    
    /* Profile Section */
    .profile-section {
      position: relative;
      z-index: 10;
      text-align: center;
      max-width: 450px;
    }
    
    .profile-image-wrapper {
      position: relative;
      width: 280px;
      height: 280px;
      margin: 0 auto 2.5rem;
    }
    
    .profile-image-wrapper::before {
      content: '';
      position: absolute;
      inset: -5px;
      background: linear-gradient(135deg, #8b5cf6, #a855f7, #c084fc, #8b5cf6);
      border-radius: 50%;
      animation: rotateGradient 4s linear infinite;
    }
    
    @keyframes rotateGradient {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    .profile-image {
      position: relative;
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #121218;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }
    
    .quote-text {
      color: #ffffff;
      font-size: 1.75rem;
      font-weight: 600;
      line-height: 1.5;
      margin-bottom: 1.5rem;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    
    .quote-text span {
      background: linear-gradient(135deg, #8b5cf6, #c084fc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .quote-author {
      color: #a1a1aa;
      font-size: 1rem;
      font-style: italic;
    }
    
    .quote-author::before {
      content: '— ';
    }
    
    .tagline {
      margin-top: 2rem;
      padding-top: 2rem;
      border-top: 1px solid rgba(139, 92, 246, 0.2);
      color: #71717a;
      font-size: 0.9rem;
    }
    
    /* Login Container */
    .login-container {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 400px;
    }
    
    /* Login Card */
    .login-card {
      background: rgba(26, 26, 36, 0.9);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(139, 92, 246, 0.2);
      border-radius: 24px;
      padding: 2.5rem 2rem;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6),
                  0 0 0 1px rgba(139, 92, 246, 0.1);
    }
    
    /* Logo Icon */
    .logo-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 50%, #c084fc 100%);
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.25rem;
      box-shadow: 0 10px 40px rgba(139, 92, 246, 0.4);
      animation: iconGlow 3s ease-in-out infinite;
    }
    
    @keyframes iconGlow {
      0%, 100% { box-shadow: 0 10px 40px rgba(139, 92, 246, 0.4); }
      50% { box-shadow: 0 15px 50px rgba(139, 92, 246, 0.6); }
    }
    
    .logo-icon i {
      font-size: 1.75rem;
      color: white;
    }
    
    /* Title */
    .login-title {
      color: #ffffff;
      font-size: 1.5rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 0.4rem;
    }
    
    .login-subtitle {
      color: #a1a1aa;
      font-size: 0.85rem;
      text-align: center;
      margin-bottom: 1.5rem;
    }
    
    /* Alert */
    .alert-modern {
      background: rgba(239, 68, 68, 0.15);
      border-left: 4px solid #ef4444;
      border-radius: 12px;
      color: #ef4444;
      padding: 0.875rem 1rem;
      margin-bottom: 1.25rem;
      font-size: 0.85rem;
    }
    
    /* Form Group */
    .form-group {
      margin-bottom: 1rem;
    }
    
    .input-wrapper {
      position: relative;
    }
    
    .input-wrapper i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #71717a;
      font-size: 0.9rem;
      transition: color 0.3s ease;
    }
    
    .form-input {
      width: 100%;
      background: #121218;
      border: 1px solid rgba(139, 92, 246, 0.2);
      border-radius: 12px;
      color: #ffffff;
      padding: 0.8rem 1rem 0.8rem 2.75rem;
      font-size: 0.9rem;
      font-family: 'Inter', sans-serif;
      transition: all 0.3s ease;
    }
    
    .form-input::placeholder {
      color: #71717a;
    }
    
    .form-input:focus {
      outline: none;
      background: #1a1a24;
      border-color: #8b5cf6;
      box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
    }
    
    .input-wrapper:focus-within i {
      color: #8b5cf6;
    }
    
    /* Checkbox */
    .checkbox-wrapper {
      display: flex;
      align-items: center;
      margin-bottom: 1.25rem;
    }
    
    .checkbox-wrapper input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: #8b5cf6;
      margin-right: 0.6rem;
      cursor: pointer;
    }
    
    .checkbox-wrapper label {
      color: #a1a1aa;
      font-size: 0.85rem;
      cursor: pointer;
    }
    
    /* Button */
    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 50%, #c084fc 100%);
      border: none;
      border-radius: 12px;
      color: white;
      padding: 0.9rem;
      font-size: 0.95rem;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 20px rgba(139, 92, 246, 0.4);
    }
    
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(139, 92, 246, 0.5);
    }
    
    .btn-login:active {
      transform: translateY(0);
    }
    
    /* Footer */
    .login-footer {
      text-align: center;
      margin-top: 1.5rem;
      color: #71717a;
      font-size: 0.8rem;
    }
    
    /* Decorative Elements */
    .floating-shapes {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      pointer-events: none;
    }
    
    .shape {
      position: absolute;
      background: rgba(139, 92, 246, 0.1);
      border-radius: 50%;
    }
    
    .shape-1 {
      width: 100px;
      height: 100px;
      top: 10%;
      right: 10%;
      animation: float 6s ease-in-out infinite;
    }
    
    .shape-2 {
      width: 60px;
      height: 60px;
      bottom: 20%;
      left: 10%;
      animation: float 6s ease-in-out infinite 1s;
    }
    
    .shape-3 {
      width: 40px;
      height: 40px;
      top: 60%;
      right: 20%;
      animation: float 6s ease-in-out infinite 2s;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
      .split-container {
        flex-direction: column;
      }
      
      .left-side {
        order: 2;
        min-height: auto;
        padding: 2rem 1.5rem 3rem;
      }
      
      .right-side {
        order: 1;
        min-height: auto;
        padding: 2rem 1.5rem;
      }
      
      .profile-image-wrapper {
        width: 150px;
        height: 150px;
        margin-bottom: 1.5rem;
      }
      
      .quote-text {
        font-size: 1.25rem;
      }
      
      .login-card {
        padding: 2rem 1.5rem;
      }
    }
    
    @media (max-width: 480px) {
      .profile-image-wrapper {
        width: 120px;
        height: 120px;
      }
      
      .quote-text {
        font-size: 1.1rem;
      }
      
      .login-title {
        font-size: 1.35rem;
      }
    }
  </style>
</head>

<body>
  <div class="split-container">
    <!-- Left Side - Login Form -->
    <div class="left-side">
      <div class="login-container">
        <div class="login-card">
          <!-- Logo -->
          <div class="logo-icon">
            <i class="fas fa-network-wired"></i>
          </div>
          
          <!-- Title -->
          <h1 class="login-title">Balik Lagi Nich!!</h1>
          <p class="login-subtitle">Masuk aja diluar dingin</p>
          
          <!-- Alert -->
          <?php if($this->session->flashdata('failed')): ?>
            <div class="alert-modern">
              <?php echo strip_tags($this->session->flashdata('failed')); ?>
            </div>
          <?php endif; ?>
          
          <!-- Form -->
          <form action="<?php echo site_url('/login/act') ?>" method="post">
            <div class="form-group">
              <div class="input-wrapper">
                <input type="text" name="username" class="form-input" placeholder="Masukin Username" required>
                <i class="fas fa-user"></i>
              </div>
            </div>
            
            <div class="form-group">
              <div class="input-wrapper">
                <input type="password" name="password" class="form-input" placeholder="Inget ga paswordnya?" required>
                <i class="fas fa-lock"></i>
              </div>
            </div>
            
            <div class="checkbox-wrapper">
              <input type="checkbox" id="remember">
              <label for="remember">Mau di inget?</label>
            </div>
            
            <button type="submit" name="login" class="btn-login">
              MASUK JO
            </button>
          </form>
          
          <!-- Footer -->
          <div class="login-footer">
            &copy; <?php echo date('Y') ?> Buatan tebe
          </div>
        </div>
      </div>
    </div>
    
    <!-- Right Side - Photo & Quote -->
    <div class="right-side">
      <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
      </div>
      
      <div class="profile-section">
        <!-- Profile Image -->
        <div class="profile-image-wrapper">
          <img src="<?php echo base_url('assets/img/profile.jpg'); ?>" alt="Profile" class="profile-image">
        </div>
        
        <!-- Quote -->
        <p class="quote-text">
          "Simplicity is the ultimate <span>sophistication</span>. Building systems that just work."
        </p>
        <p class="quote-author">Developer & Creator</p>
        
        <div class="tagline">
          <i class="fas fa-code mr-2"></i> Crafted with passion for efficiency
        </div>
      </div>
    </div>
  </div>

</body>

</html>
