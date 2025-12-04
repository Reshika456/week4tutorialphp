<form method="post">
    <input name="pass">
    <button>Check</button>
</form>

<?php
if (isset($_POST['pass'])) {
    $p = $_POST['pass'];
    $num = preg_match('/[0-9]/', $p);
    $sp = preg_match('/[\W]/', $p);

    if (strlen($p) < 8) echo "Too short<br>";
    if (!$num) echo "Number missing<br>";
    if (!$sp) echo "Special char missing<br>";
}
?>
