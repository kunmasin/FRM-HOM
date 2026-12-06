<?php
include "connections.php";

$email = "";
$password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["pass_word"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password === "") {
        $error = "Please enter your password.";
    } else {
        $safeEmail = $conn->real_escape_string($email);
        $safePassword = $conn->real_escape_string($password);
        $result = $conn->query("SELECT * FROM `registered` WHERE email='$safeEmail' AND pass_word='$safePassword' LIMIT 1");

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            setcookie("farm_user", $row["email"], time() + 840, "/");
            header("Location: stocks.php");
            exit;
        }

        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Farm to Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="modern-ui.css">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-panel auth-story">
            <a class="brand auth-brand" href="Front_page.php"><span class="brand-mark"><i class="fa-solid fa-leaf"></i></span><span><strong>Farm</strong> to Home</span></a>
            <div>
                <span class="eyebrow"><i class="fa-solid fa-arrow-right-to-bracket"></i> Welcome back</span>
                <h1>Fresh from the farm,<br>ready for your table.</h1>
                <p>Sign in to browse local produce and manage your farm-to-home orders.</p>
            </div>
            <div class="auth-benefits">
                <span><i class="fa-solid fa-seedling"></i> Fresh selection</span>
                <span><i class="fa-solid fa-truck-fast"></i> Fast delivery</span>
            </div>
        </section>

        <section class="auth-panel auth-form-panel">
            <a class="back-link" href="Front_page.php"><i class="fa-solid fa-arrow-left"></i> Back to home</a>
            <form class="auth-form" action="Account_create_log.php" method="post" novalidate>
                <header><span class="eyebrow">Account access</span><h2>Log in</h2><p>Enter your registered details.</p></header>

                <?php if ($error): ?><div class="form-alert" role="alert"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

                <label for="email">Email address</label>
                <div class="form-input"><i class="fa-regular fa-envelope"></i><input id="email" name="email" type="email" value="<?= htmlspecialchars($email) ?>" placeholder="you@example.com" autocomplete="email" required></div>

                <label for="password">Password</label>
                <div class="form-input"><i class="fa-solid fa-lock"></i><input id="password" name="pass_word" type="password" value="<?= htmlspecialchars($password) ?>" placeholder="Enter your password" autocomplete="current-password" required><button type="button" class="password-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div>

                <div class="form-options"><label><input type="checkbox" name="remember"> Remember me</label><a href="#">Forgot password?</a></div>
                <button class="auth-submit" type="submit">Log in <i class="fa-solid fa-arrow-right"></i></button>
                <p class="auth-switch">New to Farm to Home? <a href="Acoount_create.php">Create an account</a></p>
            </form>
        </section>
    </main>

    <script>
        const toggle = document.querySelector('.password-toggle');
        const password = document.querySelector('#password');
        toggle.addEventListener('click', () => {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            toggle.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });

        document.querySelector('.auth-form').addEventListener('submit', event => {
            const email = document.querySelector('#email');
            if (!email.checkValidity() || !password.value.trim()) {
                event.preventDefault();
                event.currentTarget.reportValidity();
            }
        });
    </script>
</body>
</html>
