<?php
session_start();
include("db.php");

if(isset($_SESSION['usuario'])){
    header("Location: index.php");
}

if(isset($_POST['login'])){
    $user=$_POST['username'];
    $pass=$_POST['password'];

    if(empty($user) || empty($pass)){
        $error="Campos vacíos";
    }else{
        $q="SELECT * FROM usuarios WHERE username='$user' AND password='$pass'";
        $r=mysqli_query($conn,$q);

        if(mysqli_num_rows($r)>0){
            $_SESSION['usuario']=$user;
            header("Location: index.php");
        }else{
            $error="Datos incorrectos";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container mt-5 col-md-4">

<h2 class="text-center">Login</h2>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">

<input type="text" name="username" class="form-control mb-2" placeholder="Usuario">
<input type="password" name="password" class="form-control mb-2" placeholder="Contraseña">

<button name="login" class="btn btn-primary w-100">Ingresar</button>

</form>

</div>

</body>
</html>