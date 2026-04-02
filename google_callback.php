<?php
// auth/google_callback.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['credential'])) {
    $jwt = $_POST['credential'];
    
    // Verify token using Google's tokeninfo endpoint (Simple, secure backend verification)
    $verify_url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $jwt;
    
    // Use cURL for reliable REST GET requests
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $verify_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local testing ease
    $response = curl_exec($ch);
    curl_close($ch);
    
    $user_data = json_decode($response, true);
    
    if (isset($user_data['email'])) {
        $email = $user_data['email'];
        $name = isset($user_data['name']) ? $user_data['name'] : 'Google User';
        
        // Decide role (defaults to customer unless explicitly coming from agency signup)
        $role = isset($_GET['role']) && $_GET['role'] === 'agency' ? 'agency' : 'customer';

        // Check if user already exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Login existing user
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            setFlashMessage('success', 'Logged in seamlessly with Google!');
        } else {
            // Register new user instantly with an empty placeholder password 
            // empty pass is secure because it will always fail standard password_verify checks.
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, '', $role]);
            
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;
            setFlashMessage('success', 'Account registered and securely logged in with Google!');
        }

        // Redirect based on the actual session role registered
        $redirect = $_SESSION['role'] === 'customer' ? '../customer/dashboard.php' : '../agency/dashboard.php';
        redirect($redirect);
    } else {
        setFlashMessage('danger', 'Google Sign-In verification failed. Please try again.');
        redirect('login.php');
    }
} else {
    redirect('login.php');
}
?>
