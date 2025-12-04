<form method="post">
    <input name="full">
    <input name="email">
    <button>Submit</button>
</form>

<?php
if (!empty($_POST)) {
    if (empty($_POST['full']) || empty($_POST['email'])) {
        echo "<p style='color:red'>Error: Fields required</p>";
    } else {
        echo "<p style='color:green'>All good!</p>";
    }
}
?>
