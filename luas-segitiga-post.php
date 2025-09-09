<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alas = $_POST['alas'];
    $tinggi = $_POST['tinggi'];
    $luas = 0.5 * $alas * $tinggi;
    echo "<p>Luas segitiga = $luas</p>";
}
?>

<form method="post">
    Alas: <input type="text" name="alas"><br>
    Tinggi: <input type="text" name="tinggi"><br>
    <input type="submit" value="Hitung">
</form>