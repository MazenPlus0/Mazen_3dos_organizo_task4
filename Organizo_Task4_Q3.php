<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=organizo_task4",
        "root",
        ""
    );
$p_name = $_POST['p_name'];
$user_id = $_POST['user_id'];
$sql = "INSERT INTO projects (p_name, user_id)
VALUES (:p_name, :user_id)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':p_name' => $p_name,
    ':user_id' => $user_id
]);
$p_id = $pdo->lastInsertId();
$name = $_POST['name'];
$description = $_POST['description'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$priority = $_POST['priority'];
$category = $_POST['category'];
$status = $_POST['status'];
$sql2 = "INSERT INTO tasks
(p_id, name, description, start_date, end_date, priority, category, status)
VALUES
(:p_id, :name, :description, :start_date, :end_date, :priority, :category, :status)";
$stmt2 = $pdo->prepare($sql2);
$stmt2->execute([
    ':p_id' => $p_id,
    ':name' => $name,
    ':description' => $description,
    ':start_date' => $start_date,
    ':end_date' => $end_date,
    ':priority' => $priority,
    ':category' => $category,
    ':status' => $status
]);
echo "Project and Task Added successfully";
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>