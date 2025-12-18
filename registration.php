<?php
$name = $email = "";
$errors = [];
$successMessage = "";

// JSON file path
$jsonFile = "users.json";

// Step 3: Ensure users.json exists
if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, "[]"); // empty JSON array
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect form data
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (empty($name)) {
        $errors["name"] = "Name is required.";
    }

    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters.";
    } elseif (!preg_match('/[\W]/', $password)) {
        $errors["password"] = "Password must include a special character.";
    }

    if ($password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    if (empty($errors)) {

        // STEP 4: Read users.json
        $jsonContent = file_get_contents($jsonFile);

        if ($jsonContent === false) {
            $errors['file'] = "Error reading users.json file.";
        } else {
            $usersArray = json_decode($jsonContent, true);

            if (!is_array($usersArray)) {
                $usersArray = [];
            }

            // STEP 5: Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // STEP 5: Create user data
            $newUser = [
                "name" => $name,
                "email" => $email,
                "password" => $hashedPassword
            ];

            // STEP 6: Add new user to array
            $usersArray[] = $newUser;

            // STEP 7: Save back to JSON
            $encodedData = json_encode($usersArray, JSON_PRETTY_PRINT);

            if (file_put_contents($jsonFile, $encodedData) === false) {
                $errors['file'] = "Error writing to users.json file.";
            } else {
                // STEP 8: Success feedback
                $successMessage = "Registration successful!";

                // Clear form fields
                $name = $email = "";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body{
            background: sandybrown;
              margin: 0;
    padding: 0;
    background-color: #d69a63; /* keep your background */
    display: flex;
    justify-content: center;   /* centers horizontally */
    align-items: center;       /* centers vertically */
    height: 100vh;             /* full screen height */
    font-family: Arial, sans-serif;
        }

        .form-container {
    background: rgba(255, 255, 255, 0.2); /* semi-transparent box */
    padding: 30px;
    border: 2px solid #e4c4a8;
    border-radius: 10px;
    width: 350px;
}
        .error { color:red; font-size:14px; }
        .success { color:green; font-size:16px; margin-bottom:10px; }
        form { width:350px; padding:20px; border:1px solid #ccc; }
        
    </style>
</head>
<body>

<h2>User Registration</h2>

<?php if (!empty($successMessage)): ?>
    <div class="success"><?php echo $successMessage; ?></div>
<?php endif; ?>

<?php if (isset($errors["file"])): ?>
    <div class="error"><?php echo $errors["file"]; ?></div>
<?php endif; ?>

<form method="POST">

    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"><br>
    <span class="error"><?php echo $errors["name"] ?? ""; ?></span><br><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"><br>
    <span class="error"><?php echo $errors["email"] ?? ""; ?></span><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br>
    <span class="error"><?php echo $errors["password"] ?? ""; ?></span><br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password"><br>
    <span class="error"><?php echo $errors["confirm_password"] ?? ""; ?></span><br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>
