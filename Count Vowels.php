<form method="post">
    <input type="text" name="text">
    <button>Count</button>
</form>

<?php
if (isset($_POST['text'])) {
    $t = strtolower($_POST['text']);
    $count = 0;
    $v = ['a','e','i','o','u'];
    for ($i=0; $i<strlen($t); $i++) {
        if (in_array($t[$i], $v)) {
            $count++;
        }
    }
    echo $count;
}
?>
