<?php
session_start();
$errors = $_SESSION['register_errors'] ?? [];

session_unset();

function showError($errors, $field){
    return !empty($errors[$field]) ? "<p class='errors-message'><i>{$errors[$field]}*</i></p>" : '';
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
            <div class="card" id="register-form">
                <form action="login_register.php" method="post">
                    <h1 class="title">Sign Up for YellowRide</h1>
                    <?= showError($errors, 'firstname'); ?>
                    <?= showError($errors, 'lastname'); ?>
                    <?= showError($errors, 'email'); ?>
                    <?= showError($errors, 'password'); ?>
                    <label class="label" for="firstName">First name </label>
                    <div class="field">
                        <input class="input" id="firstName" name="firstName" type="text"  />
                    </div>
                    <label class="label" for="lastName">Last name</label>
                    <div class="field">
                        <input class="input" id="lastName" name="lastName" type="text"  />
                    </div>

                    <label class="label" for="email">Email</label>
                    <div class="field">
                        <input class="input" id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" />
                    </div>
                    <div style="height: 16px;"></div>
                    
                    <label class="label" for="password">Password</label>
                    <div class="field">
                        <input class="input" id="password" name="password" type="password" autocomplete="current-password" />
                        <button class="eye" id="togglePwd" type="button" aria-label="Show password" title="Show password">👁️</button>
                    </div>
                    <div style="height: 16px;"></div>
                    <select class="label" name="role" for="option">
                        <option value="">Select Role</option>
                        <option value="user">User</option>
                        <option value="Admin">Admin</option>
                    </select>
                    <div style="height: 10px;"></div>
                    <div class="actions">
                        <button class="btn" type="submit" name="signup">Sign Up</button>
                    </div>
                    <p class="meta">
                        Already on YellowRide? <a href="login.php">Login</a>
                    </p>
                </form>
            </div>
        </section>
        
    </main>
    <script src="js/script.js"></script>
</body>
</html>