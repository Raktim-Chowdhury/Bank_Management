<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $request_type = $_POST['request_type'];

    if ($request_type == "credit_card") {
        $card_type = $_POST['card_type'];
        $stmt = $conn->prepare("INSERT INTO requests (user_id, type, details) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $request_type, $card_type);
        $stmt->execute();

    } elseif ($request_type == "loan") {
        $amount = $_POST['amount'];
        $tenure = $_POST['tenure'];
        $details = "Amount: $amount, Tenure: $tenure months";
        $stmt = $conn->prepare("INSERT INTO requests (user_id, type, details) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $request_type, $details);
        $stmt->execute();

    } elseif ($request_type == "cheque_book") {
        $leaves = $_POST['leaves'];
        $stmt = $conn->prepare("INSERT INTO requests (user_id, type, details) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $request_type, $leaves);
        $stmt->execute();
    }

    header("Location: requests.php?success=1");
}
