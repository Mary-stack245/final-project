<?php
/*
 🚪 Logout Page
 Ends session and redirects to login
*/
session_start();
$_SESSION = [];
session_destroy();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Logging Out...</title>
</head>
<body style="margin:0;font-family:'Segoe UI',Arial,sans-serif;background:#f4f6f9;display:flex;align-items:center;justify-content:center;height:100vh;transition:background 0.3s,color 0.3s;">

  <div id="box" style="text-align:center;background:#fff;padding:40px;border-radius:16px;box-shadow:0 6px 20px rgba(0,0,0,0.15);width:350px;transition:background 0.3s,color 0.3s;">
    <!-- Spinner -->
    <div style="margin-bottom:20px;">
      <div style="width:50px;height:50px;border:5px solid #e5e7eb;border-top:5px solid #4f46e5;border-radius:50%;margin:auto;animation:spin 1s linear infinite;"></div>
    </div>
    
    <h2 style="color:#111827;margin-bottom:10px;">Logging you out...</h2>
    <p style="color:#6b7280;margin-bottom:25px;">Please wait, you’ll be redirected shortly.</p>

    <a href="/shuttlesystem/admin/logout.php" 
       style="display:inline-block;background:#4f46e5;color:#fff;text-decoration:none;padding:10px 20px;border-radius:8px;font-weight:600;transition:background 0.3s;"
       onmouseover="this.style.background='#4338ca';"
       onmouseout="this.style.background='#4f46e5';">
       Go to Login Now
    </a>

    <div style="margin-top:25px;">
      <button onclick="toggleTheme()" 
              style="border:none;background:#e5e7eb;padding:8px 16px;border-radius:6px;cursor:pointer;font-size:14px;font-weight:500;">
        🌙 Toggle Dark Mode
      </button>
    </div>
  </div>

  <!-- Inline keyframes -->
  <style>
    @keyframes spin {
      from {transform:rotate(0deg);}
      to {transform:rotate(360deg);}
    }
    body.dark {
      background:#111827;
      color:#f9fafb;
    }
    body.dark #box {
      background:#1f2937;
      color:#f9fafb;
    }
    body.dark a {
      background:#6366f1 !important;
    }
  </style>

  <!-- Auto redirect after 3 seconds -->
  <script>
    setTimeout(function(){
      window.location.href = "/shuttlesystem/login.php";
    }, 3000);

    function toggleTheme() {
      document.body.classList.toggle("dark");
    }
  </script>

</body>
</html>
