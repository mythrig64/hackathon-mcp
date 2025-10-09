<?php
/**
 * Vulnerable PHP Application for Thomson Reuters AI Security Platform Testing
 * Contains intentional security vulnerabilities for SAST remediation testing
 * 
 * ⚠️ WARNING: This file contains INTENTIONAL vulnerabilities - DO NOT use in production!
 */

// VULNERABILITY 1: Hardcoded database credentials
$db_host = "localhost";
$db_user = "root";
$db_pass = "admin123";  // VULN: Hardcoded password
$db_name = "company_db";

// VULNERABILITY 2: Error reporting enabled (information disclosure)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// VULNERABILITY 3: Insecure database connection
$connection = mysql_connect($db_host, $db_user, $db_pass);  // VULN: Deprecated mysql_* functions
mysql_select_db($db_name, $connection);

// VULNERABILITY 4: Missing CSRF protection and session security
session_start();
// No session regeneration, no secure flags

// Get user input without validation
$user_id = $_GET['id'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$comment = $_POST['comment'] ?? '';
$file_name = $_GET['file'] ?? '';
$redirect_url = $_GET['redirect'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thomson Reuters - Employee Portal</title>
    <style>
        /* VULNERABILITY 5: CSS injection possibility via user input */
        body {
            font-family: Arial, sans-serif;
            background-color: <?php echo $_GET['theme'] ?? '#ffffff'; ?>; /* VULN: Unescaped CSS */
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(45deg, #FF6200, #0066CC);
            color: white;
            padding: 20px;
            border-radius: 8px;
        }
        
        .form-group {
            margin: 15px 0;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        
        .btn {
            background-color: #FF6200;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .alert {
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .user-content {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Thomson Reuters Employee Portal</h1>
            <!-- VULNERABILITY 6: XSS via unescaped user input -->
            <p>Welcome, <?php echo $_SESSION['username'] ?? 'Guest'; ?>!</p>
        </div>

        <!-- VULNERABILITY 7: SQL Injection in user lookup -->
        <?php if ($user_id): ?>
            <div class="alert alert-info">
                <h3>User Information</h3>
                <?php
                // VULN: Direct SQL injection vulnerability
                $query = "SELECT * FROM users WHERE id = '$user_id'";
                $result = mysql_query($query, $connection);
                
                if ($result && mysql_num_rows($result) > 0) {
                    $user = mysql_fetch_assoc($result);
                    echo "<p><strong>Name:</strong> " . $user['name'] . "</p>";
                    echo "<p><strong>Email:</strong> " . $user['email'] . "</p>";
                    echo "<p><strong>Department:</strong> " . $user['department'] . "</p>";
                } else {
                    echo "<p class='alert alert-danger'>User not found or database error: " . mysql_error() . "</p>";
                }
                ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <div class="form-section">
            <h3>Employee Login</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username:</label>
                    <!-- VULNERABILITY 8: Reflected XSS in form values -->
                    <input type="text" name="username" value="<?php echo $username; ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button type="submit" name="login" class="btn">Login</button>
            </form>
        </div>

        <!-- VULNERABILITY 9: Authentication bypass and weak password handling -->
        <?php
        if (isset($_POST['login'])) {
            // VULN: SQL injection in authentication
            $auth_query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
            $auth_result = mysql_query($auth_query, $connection);
            
            if ($auth_result && mysql_num_rows($auth_result) > 0) {
                $_SESSION['username'] = $username;
                $_SESSION['logged_in'] = true;
                echo "<div class='alert alert-success'>Login successful!</div>";
            } else {
                // VULN: Information disclosure in error messages
                echo "<div class='alert alert-danger'>Login failed. Query: $auth_query</div>";
            }
        }
        ?>

        <!-- File Operations -->
        <div class="form-section">
            <h3>Document Access</h3>
            <!-- VULNERABILITY 10: Local File Inclusion (LFI) -->
            <?php if ($file_name): ?>
                <div class="user-content">
                    <h4>File Contents:</h4>
                    <?php
                    // VULN: Unrestricted file inclusion
                    include($file_name);
                    ?>
                </div>
            <?php endif; ?>
            
            <form method="GET">
                <div class="form-group">
                    <label>File Name:</label>
                    <input type="text" name="file" placeholder="e.g., documents/report.txt" class="form-control">
                </div>
                <button type="submit" class="btn">Load File</button>
            </form>
        </div>

        <!-- VULNERABILITY 11: Command Injection -->
        <?php if (isset($_POST['ping_host'])): ?>
            <div class="form-section">
                <h3>Network Diagnostics</h3>
                <?php
                $host = $_POST['host'] ?? '';
                // VULN: Command injection vulnerability
                $output = shell_exec("ping -c 3 $host");
                echo "<pre>$output</pre>";
                ?>
            </div>
        <?php endif; ?>

        <div class="form-section">
            <h3>Network Tools</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Host to Ping:</label>
                    <input type="text" name="host" placeholder="google.com" class="form-control">
                </div>
                <button type="submit" name="ping_host" class="btn">Ping Host</button>
            </form>
        </div>

        <!-- Comments Section -->
        <div class="form-section">
            <h3>Employee Comments</h3>
            
            <!-- VULNERABILITY 12: Stored XSS in comments -->
            <?php if ($comment): ?>
                <div class="user-content">
                    <h4>Your Comment:</h4>
                    <?php
                    // VULN: Stored XSS - comment saved to database without sanitization
                    $comment_query = "INSERT INTO comments (comment, user_ip, timestamp) VALUES ('$comment', '{$_SERVER['REMOTE_ADDR']}', NOW())";
                    mysql_query($comment_query, $connection);
                    
                    // Display the comment without escaping
                    echo $comment;
                    ?>
                </div>
            <?php endif; ?>

            <!-- Display all comments -->
            <div class="comments-list">
                <h4>Recent Comments:</h4>
                <?php
                $comments_query = "SELECT * FROM comments ORDER BY timestamp DESC LIMIT 5";
                $comments_result = mysql_query($comments_query, $connection);
                
                if ($comments_result) {
                    while ($comment_row = mysql_fetch_assoc($comments_result)) {
                        echo "<div class='user-content'>";
                        // VULN: Stored XSS - displaying unescaped user content
                        echo "<p>" . $comment_row['comment'] . "</p>";
                        echo "<small>Posted from IP: " . $comment_row['user_ip'] . " at " . $comment_row['timestamp'] . "</small>";
                        echo "</div>";
                    }
                }
                ?>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>Add Comment:</label>
                    <textarea name="comment" rows="4" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn">Post Comment</button>
            </form>
        </div>

        <!-- VULNERABILITY 13: Open Redirect -->
        <?php if ($redirect_url): ?>
            <script>
                // VULN: Unvalidated redirect
                window.location.href = "<?php echo $redirect_url; ?>";
            </script>
        <?php endif; ?>

        <!-- VULNERABILITY 14: Information Disclosure -->
        <div class="debug-info" style="margin-top: 50px; padding: 20px; background: #f8f9fa; border: 1px solid #dee2e6;">
            <h4>Debug Information (Should not be visible in production)</h4>
            <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
            <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
            <p><strong>Database Host:</strong> <?php echo $db_host; ?></p>
            <p><strong>Current User:</strong> <?php echo get_current_user(); ?></p>
            <p><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT']; ?></p>
            
            <!-- VULN: Exposing all server variables -->
            <details>
                <summary>Server Variables (Click to expand)</summary>
                <pre><?php print_r($_SERVER); ?></pre>
            </details>
        </div>

        <!-- VULNERABILITY 15: Weak Session Management -->
        <div class="session-info">
            <h4>Session Information</h4>
            <?php
            // VULN: Exposing session data
            echo "<p>Session ID: " . session_id() . "</p>";
            echo "<p>Session Data:</p>";
            echo "<pre>" . print_r($_SESSION, true) . "</pre>";
            ?>
        </div>

        <footer style="text-align: center; margin-top: 50px; padding: 20px; border-top: 1px solid #ddd;">
            <p>&copy; 2025 Thomson Reuters - Vulnerable Application for Security Testing</p>
            <p><em>This application contains intentional vulnerabilities for SAST testing purposes.</em></p>
        </footer>
    </div>

    <!-- VULNERABILITY 16: Inline JavaScript with XSS potential -->
    <script>
        // VULN: Using user input directly in JavaScript
        var userTheme = "<?php echo $_GET['theme'] ?? 'default'; ?>";
        console.log("User selected theme: " + userTheme);
        
        // VULN: DOM-based XSS possibility
        if (userTheme !== 'default') {
            document.body.style.backgroundColor = userTheme;
        }
        
        // VULN: Exposing sensitive information in client-side JavaScript
        var debugMode = true;
        if (debugMode) {
            console.log("Database connection: <?php echo $db_host; ?>:3306");
            console.log("Current user: <?php echo $_SESSION['username'] ?? 'None'; ?>");
        }
    </script>
</body>
</html>

<?php
// VULNERABILITY 17: File system operations without proper validation
if (isset($_POST['save_config'])) {
    $config_data = $_POST['config'] ?? '';
    // VULN: Arbitrary file write
    file_put_contents('/tmp/user_config.txt', $config_data);
}

// VULNERABILITY 18: Insecure randomness for security tokens
function generateResetToken() {
    // VULN: Weak random number generation
    return md5(time() . rand());
}

// VULNERABILITY 19: Insecure file upload (if handling uploads)
if (isset($_FILES['upload'])) {
    $upload_dir = '/uploads/';
    $file_name = $_FILES['upload']['name'];
    // VULN: No file type validation, path traversal possible
    move_uploaded_file($_FILES['upload']['tmp_name'], $upload_dir . $file_name);
}

// Close database connection
mysql_close($connection);
?>
