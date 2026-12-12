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

$questions = [
    [
        "question" => "Which language is used to create web pages?",
        "options" => ["HTML", "Python", "Java", "C"],
        "answer" => "HTML"
    ],
    [
        "question" => "Which is the brain of the computer?",
        "options" => ["RAM", "CPU", "Monitor", "Keyboard"],
        "answer" => "CPU"
    ],
    [
        "question" => "Which language is used for database management?",
        "options" => ["HTML", "CSS", "SQL", "PHP"],
        "answer" => "SQL"
    ],
    [
        "question" => "Which company developed Windows?",
        "options" => ["Google", "Microsoft", "Apple", "IBM"],
        "answer" => "Microsoft"
    ],
    [
        "question" => "Which symbol is used to start a PHP variable?",
        "options" => ["#", "$", "@", "&"],
        "answer" => "$"
    ]
];

$score = null;

if (isset($_POST['submit_quiz'])) {

    $score = 0;

    foreach ($questions as $index => $question) {

        $selected = $_POST['answer'][$index] ?? "";

        if ($selected === $question['answer']) {
            $score++;
        }
    }

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare(
        "INSERT INTO leaderboard (user_id, score) VALUES (?, ?)"
    );

    $stmt->bind_param("ii", $user_id, $score);
    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Online Quiz</title>
</head>

<body>

<h2>Online Quiz System</h2>

<p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

<?php if ($score === null) { ?>

<form method="POST">

<?php foreach ($questions as $index => $question) { ?>

<h3>
<?php echo ($index + 1) . ". " . htmlspecialchars($question['question']); ?>
</h3>

<?php foreach ($question['options'] as $option) { ?>

<input type="radio"
name="answer[<?php echo $index; ?>]"
value="<?php echo htmlspecialchars($option); ?>"
required>

<?php echo htmlspecialchars($option); ?>

<br>

<?php } ?>

<br>

<?php } ?>

<button type="submit" name="submit_quiz">Submit Quiz</button>

</form>

<?php } else { ?>

<h2>Your Quiz Result</h2>

<h3>Your Score: <?php echo $score; ?> / <?php echo count($questions); ?></h3>

<a href="leaderboard.php">View Leaderboard</a>

<br><br>

<a href="quiz.php">Try Again</a>

<?php } ?>

<br><br>

<a href="leaderboard.php">Leaderboard</a>

</body>
</html>