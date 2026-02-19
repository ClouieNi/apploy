<?php
session_start();

$page = $_GET["page"] ?? "login";
$error = "";
$success = "";

$users = [];
if (isset($_COOKIE["users"])) {
    $users = json_decode($_COOKIE["users"], true) ?? [];
}

if (!isset($_SESSION["user"]) && isset($_COOKIE["remember_user"])) {
    $_SESSION["user"] = $_COOKIE["remember_user"];
}

if ($page === "logout") {
    session_destroy();
    header("Location: apploy.php?page=login");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["action"] === "register") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (isset($users[$username])) {
        $error = "Username already exists.";
        $page = "register";
    } else {
        $users[$username] = password_hash($password, PASSWORD_DEFAULT);
        setcookie("users", json_encode($users), time() + (86400 * 7), "/");
        $success = "Registered successfully. You can login.";
        $page = "login";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["action"] === "login") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (isset($users[$username]) && password_verify($password, $users[$username])) {
        $_SESSION["user"] = $username;
        setcookie("remember_user", $username, time() + (86400 * 7), "/");
        header("Location: apploy.php?page=profile");
        exit();
    } else {
        $error = "Invalid login.";
        $page = "login";
    }
}

if ($page === "profile" && !isset($_SESSION["user"])) {
    header("Location: apploy.php?page=login");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>apploy da bes</title>
</head>
<body>

<?php if($page === "register"): ?>

    <h2>Register</h2>
    <?php if($error) echo "<p>$error</p>"; ?>
    <?php if($success) echo "<p>$success</p>"; ?>

    <form method="POST">
        <input name="username" placeholder="Username" required><br><br>
        <input name="password" type="password" placeholder="Password" required><br><br>
        <input type="hidden" name="action" value="register">
        <button type="submit">Register</button>
    </form>

    <p><a href="apploy.php?page=login">Already have account? Login</a></p>

<?php elseif($page === "profile"): ?>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["user"]); ?></h2>
    <p>You are logged in.</p>
    <p><a href="apploy.php?page=logout">Logout</a></p>

<?php else: ?>

    <h2>Login</h2>
    <?php if($error) echo "<p>$error</p>"; ?>

    <form method="POST">
        <input name="username" placeholder="Username" required><br><br>
        <input name="password" type="password" placeholder="Password" required><br><br>
        <input type="hidden" name="action" value="login">
        <button type="submit">Login</button>
    </form>

    <p><a href="apploy.php?page=register">Create account</a></p>

<?php endif; ?>

</body>
</html>
