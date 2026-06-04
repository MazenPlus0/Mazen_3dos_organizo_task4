<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=organizo_task4",
        "root",
        ""
    );
$user = $_POST['user_id'];
$sql = "select
projects.p_name,
tasks.name,
tasks.description,
tasks.start_date,
tasks.end_date,
tasks.priority,
tasks.category,
tasks.status
FROM projects INNER JOIN tasks ON projects.p_id = tasks.p_id WHERE projects.user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($results as $row) {
echo "Project Name: " . $row['p_name'] . "<br>";
echo "Task Name: " . $row['name'] . "<br>";
echo "Description: " . $row['description'] . "<br>";
echo "Start Date: " . $row['start_date'] . "<br>";
echo "End Date: " . $row['end_date'] . "<br>";
echo "Priority: " . $row['priority'] . "<br>";
echo "Category: " . $row['category'] . "<br>";
echo "Status: " . $row['status'] . "<br><hr>";
}
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>