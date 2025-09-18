<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

// ⚠️ Replace this with session user_id in production
$user_id = $_SESSION['user_id'] ?? 1;
$action = $_GET['action'] ?? '';

if ($action === 'add_both') {
    $amount = trim($_POST['amount'] ?? '');
    $type = $_POST['type'] ?? 'expense';
    $category_name = trim($_POST['category_name'] ?? '');
    $note = trim($_POST['note'] ?? '');
    $date = $_POST['date'] ?? date('Y-m-d');

    if (!$amount || !$category_name || !$date) {
        echo json_encode(['status'=>'error','message'=>'Amount, category, and date are required.']);
        exit;
    }

    // Check if category exists
    $stmt = $conn->prepare("SELECT id FROM categories WHERE user_id=? AND name=?");
    $stmt->bind_param("is", $user_id, $category_name);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($category_id);

    if($stmt->num_rows > 0){
        $stmt->fetch();
    } else {
        // Add new category
        $stmt_insert = $conn->prepare("INSERT INTO categories (user_id, name) VALUES (?, ?)");
        $stmt_insert->bind_param("is", $user_id, $category_name);
        if($stmt_insert->execute()){
            $category_id = $stmt_insert->insert_id;
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to add category.']);
            exit;
        }
        $stmt_insert->close();
    }
    $stmt->close();

    // Add transaction
    $stmt_tx = $conn->prepare("INSERT INTO transactions (user_id, category_id, amount, type, note, date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_tx->bind_param("iissss", $user_id, $category_id, $amount, $type, $note, $date);

    if($stmt_tx->execute()){
        echo json_encode(['status'=>'success','message'=>'Transaction added successfully!']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to add transaction.']);
    }
    $stmt_tx->close();
    $conn->close();

} elseif ($action === 'get_all') {
    $sql = "SELECT t.id, t.amount, t.type, t.note, t.date, c.name AS category_name
            FROM transactions t
            JOIN categories c ON t.category_id = c.id
            WHERE t.user_id = ?
            ORDER BY t.date DESC, t.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $transactions = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode($transactions);
    $stmt->close();
    $conn->close();

} elseif ($action === 'get_user') {
    $stmt = $conn->prepare("SELECT id, name, email FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    echo json_encode($user ?: []);
    $stmt->close();
    $conn->close();
}


else {
    echo json_encode(['status'=>'error','message'=>'Invalid action.']);
}
?>
