<?php 
session_start();

if(isset($_SESSION['auth']) && $_SESSION['auth'] == 1){
    header("location:index.php");
}

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $pass = $_POST['password'];

    if($id=='admin' && $pass=='admin'){
        $_SESSION['auth'] = 1;
        header("location:index.php");
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            height: 100vh;
        }
        .login-card {
            max-width: 400px;
            margin-top: 80px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            background: white;
        }
        .login-title {
            font-weight: bold;
            text-align: center;
            color: #333;
        }
        .btn-login {
            width: 100%;
            border-radius: 10px;
        }
        .form-control {
            border-radius: 10px;
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center">
    <div class="card login-card p-4">
        <h3 class="login-title mb-4">Login Admin</h3>

        <?php if(!empty($error)): ?>
            <div class="alert alert-danger text-center py-2"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Nama Pengguna</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" class="form-control" id="username" name="id" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-login" name="submit">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
