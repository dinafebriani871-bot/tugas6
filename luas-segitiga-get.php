 <?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['alas']) && isset($_GET['tinggi'])) {
    $alas = $_GET['alas'];
    $tinggi = $_GET['tinggi'];
    $luas = 0.5 * $alas * $tinggi;
    echo "Luas segitiga = " . $luas;
}
?>

<form method="get">
    Alas: <input type="text" name="alas"><br>
    Tinggi: <input type="text" name="tinggi"><br>
    <input type="submit" value="Hitung">
</form>