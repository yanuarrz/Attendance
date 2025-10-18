<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Processing</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .result-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .success {
            color: #10b981;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        .error {
            color: #ef4444;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="result-container">
        <?php
        // Database configuration
        $server = "localhost";
        $username = "root";
        $password = "";
        $database = "attendance_system";

        // Create connection using MySQLi
        $conn = new mysqli($server, $username, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("<div class='error'>❌ Connection failed: " . $conn->connect_error . "</div>");
        }

        // Check if form was submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Sanitize and validate input data
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $confirm_password = trim($_POST['confirm_password'] ?? '');
            $status = trim($_POST['status'] ?? '');

            // Validation
            $errors = [];
            
            if (empty($name)) $errors[] = "Name is required";
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
            if (empty($username)) $errors[] = "Username is required";
            if (empty($password)) $errors[] = "Password is required";
            if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
            if ($password !== $confirm_password) $errors[] = "Passwords do not match";
            if (empty($status)) $errors[] = "Status is required";

            if (!empty($errors)) {
                echo "<div class='error'>❌ Registration Failed</div>";
                echo "<ul style='text-align: left; color: #ef4444;'>";
                foreach ($errors as $error) {
                    echo "<li>" . htmlspecialchars($error) . "</li>";
                }
                echo "</ul>";
                echo "<a href='../../register.html' class='btn'>← Back to Registration</a>";
            } else {
                // Check if username or email already exists
                $check_query = "SELECT id FROM users WHERE username = ? OR email = ?";
                $stmt = $conn->prepare($check_query);
                $stmt->bind_param("ss", $username, $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo "<div class='error'>❌ Username or email already exists!</div>";
                    echo "<a href='../../register.html' class='btn'>← Back to Registration</a>";
                } else {
                    // Hash the password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // Insert new user
                    $insert_query = "INSERT INTO users (name, email, username, password, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
                    $stmt = $conn->prepare($insert_query);
                    $stmt->bind_param("sssss", $name, $email, $username, $hashed_password, $status);

                    if ($stmt->execute()) {
                        echo "<div class='success'>✅ Registration Successful!</div>";
                        echo "<p>Welcome to our attendance management system, " . htmlspecialchars($name) . "!</p>";
                        echo "<p>Your account has been created successfully.</p>";
                        echo "<a href='../../register.html' class='btn'>← Back to Registration</a>";
                    } else {
                        echo "<div class='error'>❌ Registration failed: " . $conn->error . "</div>";
                        echo "<a href='../../register.html' class='btn'>← Back to Registration</a>";
                    }
                }
                $stmt->close();
            }
        } else {
            echo "<div class='error'>❌ No form data received</div>";
            echo "<a href='../../register.html' class='btn'>← Back to Registration</a>";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>