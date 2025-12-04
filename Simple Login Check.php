<form method="post">
    <input name="user">
    <input name="pass">
    <button>Login</button>
</form>

<?php
if (!empty($_POST)) {
    if ($_POST['user']=="admin" && $_POST['pass']=="1234@admin") {
        echo "Welcome Admin";
    } else {
        echo "Invalid credentials";
    }
}
?>
