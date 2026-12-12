<?php
$conn = new mysqli("localhost", "root", "", "quizz_app");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $age = (int)$_POST['age'];
    $phone = trim($_POST['phone']);

    if ($username == "" || $password == "" || $age <= 0 || $phone == "") {
        $message = "Please enter all details.";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Username already exists.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (username, password, age, phone)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param("ssis", $username, $hashedPassword, $age, $phone);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $message = "Registration failed.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>
</head>

<body>

<h2>User Registration</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

Username:
<input type="text" name="username" required>
<br><br>

Password:
<input type="password" name="password" required>
<br><br>

Age:
<input type="number" name="age" min="1" required>
<br><br>

Phone:
<input type="text" name="phone" required>
<br><br>

<button type="submit" name="register">Register</button>

</form>

<br>

<a href="login.php">Already Registered? Login</a>

</body>
</html>