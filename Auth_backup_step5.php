<?php
// SCENTORA customer registration page
// Database connection is stored in models/db.php
require_once __DIR__ . "/models/db.php";

// Keep form values if validation fails
$fullName = "";
$email = "";
$phone = "";

// Registration error messages
$registerErrors = array(
    "name" => "",
    "email" => "",
    "phone" => "",
    "password" => "",
    "confirm" => ""
);

$registerMessage = "";
$registrationSuccess = false;

// Show a message after successful registration
if (isset($_GET["registered"]) && $_GET["registered"] == "1") {
    $registerMessage = "Account created successfully! You can now log in.";
    $registrationSuccess = true;
}

// Process the registration form only
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register"])) {

    // Receive form values
    $fullName = isset($_POST["fullName"]) ? trim($_POST["fullName"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirmPassword = isset($_POST["confirmPassword"]) ? $_POST["confirmPassword"] : "";

    // Validate full name
    if ($fullName == "") {
        $registerErrors["name"] = "Your full name is missing.";
    } elseif (strlen($fullName) > 100) {
        $registerErrors["name"] = "Full name must not exceed 100 characters.";
    } elseif (!preg_match("/^[A-Za-z ]+$/", $fullName)) {
        $registerErrors["name"] = "Use English letters and spaces only.";
    } elseif (strlen(str_replace(" ", "", $fullName)) < 3) {
        $registerErrors["name"] = "Full name must contain at least 3 letters.";
    }

    // Validate email
    if ($email == "") {
        $registerErrors["email"] = "Email cannot be left empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registerErrors["email"] = "Enter a valid email address.";
    } elseif (strlen($email) > 150) {
        $registerErrors["email"] = "Email is too long.";
    }

    // Validate Bangladeshi mobile number (013-019, 11 digits)
    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $registerErrors["phone"] = "Enter a valid 11-digit mobile number starting with 013 to 019.";
    }

    // Validate password (same basic rules as the original frontend)
    if (strlen($password) < 8) {
        $registerErrors["password"] = "Use a password of 8 or more characters.";
    } elseif (!preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $registerErrors["password"] = "Password needs at least one capital letter and one digit.";
    }

    // Confirm password
    if ($confirmPassword != $password) {
        $registerErrors["confirm"] = "The two passwords are not the same.";
    }

    // Check whether the email is already registered
    if (!array_filter($registerErrors)) {
        $checkSql = "SELECT id FROM users WHERE email = ?";
        $checkStmt = mysqli_prepare($conn, $checkSql);

        if ($checkStmt) {
            mysqli_stmt_bind_param($checkStmt, "s", $email);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);

            if (mysqli_stmt_num_rows($checkStmt) > 0) {
                $registerErrors["email"] = "This email is already registered.";
            }

            mysqli_stmt_close($checkStmt);
        } else {
            $registerMessage = "Could not check the email right now. Please try again.";
        }
    }

    // Insert the customer if there are no validation errors
    if (!array_filter($registerErrors) && $registerMessage == "") {

        // Never store the original password; store its secure hash
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $insertSql = "INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)";
        $insertStmt = mysqli_prepare($conn, $insertSql);

        if ($insertStmt) {
            mysqli_stmt_bind_param($insertStmt, "ssss", $fullName, $email, $phone, $hashedPassword);

            if (mysqli_stmt_execute($insertStmt)) {
                mysqli_stmt_close($insertStmt);
                header("Location: Auth.php?registered=1");
                exit();
            } else {
                $registerMessage = "Registration failed. Please try again.";
                mysqli_stmt_close($insertStmt);
            }
        } else {
            $registerMessage = "Could not process registration right now. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCENTORA - Login and Register</title>
    <link rel="stylesheet" href="Common.css">
    <link rel="stylesheet" href="Auth.css">
</head>
<body>
    <div id="header">
        <h1>SCENTORA</h1>
        <div id="menu">
            <button onclick="goPage('Main.html')">Home</button>
            <button onclick="goShop()">Shop</button>
            <button onclick="goDecants()">Decants</button>
            <button onclick="goPage('Suggest.html')">Suggest by Notes</button>
            <button onclick="goPage('Quiz.html')">Quiz</button>
            <button onclick="goPage('Feed.html')">Fragrance Feed</button>
            <button onclick="goOrders()">Orders</button>
            <button id="loginButton" onclick="window.location.href='Auth.php'">Log in</button>
            <button id="cartButton" onclick="goPage('Cart.html')">Cart (0)</button>
        </div>
    </div>

    <div id="backBar">
        <button onclick="goBack()">&#8592; Back</button>
    </div>

    <br><br>

    <table id="authLayout">
        <tr>
            <td>
                <!-- Login will be connected to the database in the next step -->
                <form id="loginForm" onsubmit="return false;" novalidate>
                    <h2>Log In</h2><br>
                    <fieldset>
                        <h3>Your Account</h3>
                        <div>
                            <label for="loginEmail">Email:</label><br>
                            <input type="email" id="loginEmail" placeholder="you@example.com">
                        </div>
                        <div id="loginEmailError" class="error"></div>
                        <br>
                        <div>
                            <label for="loginPassword">Password:</label><br>
                            <input type="password" id="loginPassword" placeholder="Your password">
                        </div>
                        <div id="loginPasswordError" class="error"></div>
                        <br>
                    </fieldset><br>
                    <button type="button" onclick="alert('Database login will be implemented in the next step.')">Log In</button>
                    <button type="button" onclick="forgotPassword()">Forgot Password?</button>
                    <div id="loginMessage" class="error"></div><br><br>
                </form>
            </td>

            <td>
                <!-- Registration form submits to this PHP page -->
                <form id="registerForm" method="post" action="Auth.php" novalidate>
                    <h2>Create Account</h2><br>
                    <fieldset>
                        <h3>Your Details</h3>

                        <div>
                            <label for="fullName">Full Name:</label><br>
                            <input type="text" id="fullName" name="fullName"
                                value="<?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>"
                                placeholder="Your name">
                        </div>
                        <div id="nameError" class="error">
                            <?php echo htmlspecialchars($registerErrors["name"], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <br>

                        <div>
                            <label for="regEmail">Email:</label><br>
                            <input type="email" id="regEmail" name="email"
                                value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                                placeholder="you@example.com">
                        </div>
                        <div id="regEmailError" class="error">
                            <?php echo htmlspecialchars($registerErrors["email"], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <br>

                        <div>
                            <label for="phone">Phone:</label><br>
                            <input type="text" id="phone" name="phone"
                                value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>"
                                placeholder="01XXXXXXXXX">
                        </div>
                        <div id="phoneError" class="error">
                            <?php echo htmlspecialchars($registerErrors["phone"], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <br>

                        <div>
                            <label for="regPassword">Password:</label><br>
                            <input type="password" id="regPassword" name="password"
                                placeholder="Create a password">
                        </div>
                        <div id="passwordError" class="error">
                            <?php echo htmlspecialchars($registerErrors["password"], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <br>

                        <div>
                            <label for="confirmPassword">Confirm Password:</label><br>
                            <input type="password" id="confirmPassword" name="confirmPassword"
                                placeholder="Repeat password">
                        </div>
                        <div id="confirmError" class="error">
                            <?php echo htmlspecialchars($registerErrors["confirm"], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <br>
                    </fieldset><br>

                    <button type="submit" name="register" value="1">Register</button>
                    <div id="registerMessage" style="margin: 12px 20px; color: <?php echo $registrationSuccess ? 'green' : '#390002'; ?>; font-weight: bold;">
                        <?php echo htmlspecialchars($registerMessage, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <br><br>
                </form>
            </td>
        </tr>
    </table>

    <br><br>

    <script src="Common.js"></script>
    <script>
        function forgotPassword() {
            alert("Password reset will be available after database login is implemented.");
        }
    </script>
</body>
</html>