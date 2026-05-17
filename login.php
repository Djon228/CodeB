<?php
require "db.php";

if ($_POST) {
    $u = one("SELECT * FROM users WHERE email=? OR phone=?", [$_POST['login'], $_POST['login']]);

    if ($u && $u['password']==$_POST['password'] && $u['role']=="moderator") {
        $_SESSION['user_id']=$u['id'];
        $_SESSION['role']=$u['role'];
        $_SESSION['name']=$u['name'];
        header("Location: home.php");
        exit;
    }

    $e="Invalid username or password";
}
?>

<h2>Login</h2>
<?= $e ?? '' ?>

<form method="post">
    <input name="login" placeholder="email or phone">
    <input name="password" type="password">
    <button>Login</button>
</form>