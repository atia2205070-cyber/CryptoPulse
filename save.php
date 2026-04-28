<?php
include 'db.php';

if (isset($_POST['from'])) {
    $from = $_POST['from'];
    $amount = $_POST['amount'];
    $bdt = $_POST['bdt'];

    $sql = "INSERT INTO history (currency_from, amount_input, bdt_output)
            VALUES ('$from', '$amount', '$bdt')";

    mysqli_query($conn, $sql);
}
?>