<form method="post">
    <input name="email">
    <button>Check</button>
</form>

<?php
if (isset($_POST['email'])) {
    $e = $_POST['email'];

    if (strpos($e, "@") !== false &&
        strpos($e, ".") !== false &&
        strpos($e, "@") != 0) {
        echo "Email OK";
    } else {
        echo "Email format incorrect";
    }
}
?>
