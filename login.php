<?php
session_start();
include('db.php');

if(isset($_POST['login_btn'])){
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    
    
    $query = mysqli_query($conn, "SELECT * FROM users WHERE BINARY username='$user' AND password='$pass'");
    
    if(mysqli_num_rows($query) > 0){
        $_SESSION['doctor_auth'] = true; 
        header("Location: ./");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include('meta_icons.php'); ?>
    <title>Dental Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { 
            /* Medical Background Image */
            background: linear-gradient(rgba(0, 97, 242, 0.6), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card { 
            width: 100%; 
            max-width: 400px; 
            padding: 40px; 
            background: rgba(255, 255, 255, 0.95); /* Semi-transparent white */
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(10px); /* Blur effect */
        }

        .brand-logo {
            font-size: 2.5rem;
            color: #0061f2;
            margin-bottom: 5px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            background: #f8f9fa;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(0, 97, 242, 0.2);
            border-color: #0061f2;
        }

        .btn-login {
            background: #0061f2;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #004dbd;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 97, 242, 0.4);
        }

        .system-tag {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #6c757d;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="login-card mx-3 text-center">
        <div class="mb-4">
            <i class="bi bi-shield-lock-fill brand-logo"></i>
            <h3 class="fw-bold text-dark mb-0">DR. ALPHA</h3>
            <p class="system-tag">Private Portal Access</p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 small border-0 mb-4" style="background: #ffe5e5; color: #d9534f;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="text-start">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">USERNAME</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control bg-light border-start-0" required placeholder="Enter username">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">PASSWORD</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
                    <input type="password" name="password" class="form-control bg-light border-start-0" required placeholder="Enter password">
                </div>
            </div>

            <button type="submit" name="login_btn" class="btn btn-primary btn-login w-100 mb-3 text-white">
                UNLOCK SYSTEM <i class="bi bi-arrow-right-short ms-1"></i>
            </button>
            
            <div class="text-center">
                <p class="text-muted" style="font-size: 12px;">Authorized Access Only</p>
            </div>
        </form>
    </div>

</body>
</html>