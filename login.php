<?php
session_start();
$errors = $_SESSION['login_errors'] ?? [];

session_unset();

function showError($errors){
    return !empty($errors) ? "<p class='errors-message'>$errors</p>" : '';
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  
</head>
<body>
    <main class="page">
        <aside class="illustration" aria-hidden="true">
            <img src="https://placehold.co/1262x921" alt="">
        </aside>
        <section class="auth active" >
            <div class="card" id="login-form">
                <form action="login_register.php" method="post">
                    <h1 class="title">Login in to YellowRide</h1>
                    <?= showError($errors); ?>
                    <label class="label" for="email">Email</label>
                    <div class="field">
                        <input class="input" id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" />
                    </div>
                    <div style="height: 16px;"></div>
                    
                    <label class="label" for="password">Password</label>
                    <div class="field">
                        <input class="input" id="password" name="password" type="password" autocomplete="current-password" />
                        <button class="eye" id ="togglePwd" type="button" aria-label="Show password" title="Show password">👁️</button>
                    </div>

                    <p class="hint">
                        <a href="#"> Forgot your password?</a>
                    </p>
                    <div class="actions">
                        <button class="btn" type="submit" name="login">Log In</button>
                    </div>
                    <p class="meta">
                        Not on YellowRide? <a href="register.php">Create an account</a>
                    </p>
                </form>
            </div>
        </section>
        
    </main>
    <script src="js/script.js"></script>
</body>
</html>