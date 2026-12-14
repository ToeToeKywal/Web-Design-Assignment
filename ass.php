<?php
$username = "";
$gmail = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $gmail    = trim($_POST["gmail"] ?? "");
    $password = $_POST["password"] ?? "";

    if (mb_strlen($username) < 2) {
        $errors[] = "Username must be at least 2 characters.";
    }

    if (strpos($gmail, "@") === false) {
        $errors[] = "Gmail must contain '@'.";
    }

    if (mb_strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least 1 number.";
    }

    if (empty($errors)) {
        $success = "Registration successful!";
        $username = "";
        $gmail = "";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            padding-top: 50px;
            margin: 0;
        }
        .form-box {
            background: #ffffff;
            padding: 24px 28px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            width: 360px;
        }
        h2 {
            margin-top: 0;
            margin-bottom: 18px;
            color: #1e293b;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #334155;
        }
        input {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1d4ed8;
        }
        .error-box {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 10px 14px;
            border-radius: 5px;
            margin-bottom: 16px;
        }
        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }
        .success-box {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 10px 14px;
            border-radius: 5px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Register Form</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <div class="success-box">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>">
        </div>

        <div class="form-group">
            <label for="gmail">Gmail</label>
            <input type="text" id="gmail" name="gmail" value="<?= htmlspecialchars($gmail) ?>">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>