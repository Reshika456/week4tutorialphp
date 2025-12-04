<form method="post">
    <input name="name">
    <input name="email">
    <input name="pass">
    <input name="cpass">
    <button>Submit</button>
</form>

<?php
if (!empty($_POST)) {
    if ($_POST['pass'] == $_POST['cpass']) {
        echo "Name: ".$_POST['name']."<br>";
        echo "Email: ".$_POST['email']."<br>";
    } else {
        echo "Password mismatch";
    }
}
?>
