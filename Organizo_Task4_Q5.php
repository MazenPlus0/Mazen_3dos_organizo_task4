<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=organizo_task4",
        "root",
        ""
    );
$user = $_POST['user_id'];
$priority = $_POST['priority'];
$sql = "select
tasks.name,
tasks.description,
tasks.priority,
tasks.status
FROM projects INNER JOIN tasks ON projects.p_id = tasks.p_id WHERE projects.user_id = :user_id AND tasks.priority = :priority
AND tasks.archived = 0";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user, 
':priority' => $priority]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($results as $row) {
echo "Task Name: " . $row['name'] . "<br>";
echo "Description: " . $row['description'] . "<br>";
echo "Priority: " . $row['priority'] . "<br>";
echo "Status: " . $row['status'] . "<br><hr>";
}
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>