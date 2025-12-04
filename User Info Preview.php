<form method="post">
    <input name="name">
    <input name="age">
    <input name="lang">
    <button>Submit</button>
</form>

<?php
if (!empty($_POST)) {
    echo "Name: ".$_POST['name']."<br>";
    echo "Age: ".$_POST['age']."<br>";
    echo "Language: ".$_POST['lang'];
}
?>
