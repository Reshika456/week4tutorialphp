<form method="post">
    <input name="a">
    <input name="b">
    <select name="op">
        <option>add</option>
        <option>subtract</option>
        <option>multiply</option>
        <option>divide</option>
    </select>
    <button>Go</button>
</form>

<?php
if (!empty($_POST)) {
    $a=$_POST['a'];
    $b=$_POST['b'];
    $op=$_POST['op'];

    switch($op){
        case "add": echo $a+$b; break;
        case "subtract": echo $a-$b; break;
        case "multiply": echo $a*$b; break;
        case "divide": echo $a/$b; break;
    }
}
?>
