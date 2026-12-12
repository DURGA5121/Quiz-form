<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "quizz_app");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT users.username, leaderboard.score
        FROM leaderboard
        INNER JOIN users
        ON leaderboard.user_id = users.id
        ORDER BY leaderboard.score DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Leaderboard</title>
</head>

<body>

<h2>Quiz Leaderboard</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Rank</th>
    <th>Username</th>
    <th>Score</th>
</tr>

<?php
$rank = 1;

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
?>

<tr>
    <td><?php echo $rank++; ?></td>
    <td><?php echo htmlspecialchars($row['username']); ?></td>
    <td><?php echo $row['score']; ?></td>
</tr>

<?php
    }

} else {
?>

<tr>
    <td colspan="3">No quiz records found.</td>
</tr>

<?php } ?>

</table>

<br>

<a href="quiz.php">Back to Quiz</a>

</body>
</html>