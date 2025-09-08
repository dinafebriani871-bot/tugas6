<?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['sisi'])) {
    $sisi = $_GET['sisi'];
    $volume = $sisi * $sisi * $sisi;
    echo "<p>Volume kubus = $volume</p>";
}
?>

<form method="get">
    Sisi: <input type="text" name="sisi"><br>
    <input type="submit" value="Hitung">
</form>