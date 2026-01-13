<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';
$valid_token = false;
$token = $_GET['token'] ?? '';

// Validate token
if (!empty($token)) {
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()");
        $stmt->execute([$token]);
        $valid_token = $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        $error = 'An error occurred. Please try again.';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $valid_token) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate password
    if (empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long';
    } elseif (!preg_match('/[A-Za-z]/', $password)) {
        $error = 'Password must contain at least one letter';
    } elseif (!preg_match('/[0-9]/', $password)) {
        $error = 'Password must contain at least one number';
    } else {
        try {
            // Update password and clear reset token
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?");
            
            if ($stmt->execute([$hashed_password, $token])) {
                $success = 'Your password has been reset successfully. You can now log in with your new password.';
                $valid_token = false; // Prevent form from being shown again
            } else {
                $error = 'Failed to reset password. Please try again.';
            }
        } catch (PDOException $e) {
            $error = 'An error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - My Awesome Website</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        .btn-primary {
            background-color: #4f46e5;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #4338ca;
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
        }
        .toggle-password:hover {
            color: #4f46e5;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white p-8 rounded-lg shadow-md">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-900">
                    <?php echo $valid_token ? 'Reset Your Password' : 'Invalid or Expired Link'; ?>
                </h1>
                <p class="text-gray-600 mt-2">
                    <?php echo $valid_token ? 'Enter your new password below' : 'The password reset link is invalid or has expired. Please request a new one.'; ?>
                </p>
            </div>
            
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($success); ?>
                </div>
                <div class="text-center mt-4">
                    <a href="login.php" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        Back to Login
                    </a>
                </div>
            <?php elseif ($valid_token): ?>
                <form method="POST" action="" class="space-y-6" id="resetForm">
                    <div class="space-y-4">
                        <div class="password-container">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                            <input type="password" id="password" name="password" required
                                   class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 pr-10"
                                   minlength="8"
                                   pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+\-=\[\]{};':\"\\|,.<>\/?]{8,}$"
                                   title="Password must be at least 8 characters long and contain at least one letter and one number">
                            <span class="toggle-password" onclick="togglePassword('password')">
                                <i class="far fa-eye"></i>
                            </span>
                        </div>
                        
                        <div class="password-container">
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required
                                   class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 pr-10">
                            <span class="toggle-password" onclick="togglePassword('confirm_password')">
                                <i class="far fa-eye"></i>
                            </span>
                        </div>
                        
                        <div class="mt-2 text-xs text-gray-500">
                            <p class="mb-1">Password must contain:</p>
                            <ul class="list-disc list-inside">
                                <li id="length" class="text-red-500">At least 8 characters</li>
                                <li id="letter" class="text-red-500">At least one letter</li>
                                <li id="number" class="text-red-500">At least one number</li>
                            </ul>
                            <p id="match" class="mt-1"></p>
                        </div>
                    </div>
                    
                    <div>
                        <button type="submit" id="submitBtn" class="btn-primary w-full text-white py-2 px-4 rounded-md font-medium">
                            Reset Password
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <div class="text-center">
                    <a href="forgot-password.php" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        Request a new password reset link
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Password validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const length = document.getElementById('length');
        const letter = document.getElementById('letter');
        const number = document.getElementById('number');
        const match = document.getElementById('match');
        const submitBtn = document.getElementById('submitBtn');
        
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Validate password on input
        if (password) {
            password.addEventListener('input', validatePassword);
            confirmPassword.addEventListener('input', validatePassword);
            
            function validatePassword() {
                // Validate length
                if (password.value.length >= 8) {
                    length.classList.remove('text-red-500');
                    length.classList.add('text-green-500');
                } else {
                    length.classList.remove('text-green-500');
                    length.classList.add('text-red-500');
                }
                
                // Validate letter
                if (/[A-Za-z]/.test(password.value)) {
                    letter.classList.remove('text-red-500');
                    letter.classList.add('text-green-500');
                } else {
                    letter.classList.remove('text-green-500');
                    letter.classList.add('text-red-500');
                }
                
                // Validate number
                if (/[0-9]/.test(password.value)) {
                    number.classList.remove('text-red-500');
                    number.classList.add('text-green-500');
                } else {
                    number.classList.remove('text-green-500');
                    number.classList.add('text-red-500');
                }
                
                // Check if passwords match
                if (password.value !== '' && confirmPassword.value !== '') {
                    if (password.value === confirmPassword.value) {
                        match.innerHTML = '<i class="fas fa-check text-green-500"></i> Passwords match';
                        match.className = 'mt-1 text-green-500';
                        submitBtn.disabled = false;
                    } else {
                        match.innerHTML = '<i class="fas fa-times text-red-500"></i> Passwords do not match';
                        match.className = 'mt-1 text-red-500';
                        submitBtn.disabled = true;
                    }
                } else {
                    match.textContent = '';
                    submitBtn.disabled = true;
                }
            }
            
            // Initial validation
            validatePassword();
        }
        
        // Form submission
        if (document.getElementById('resetForm')) {
            document.getElementById('resetForm').addEventListener('submit', function(e) {
                if (password.value !== confirmPassword.value) {
                    e.preventDefault();
                    match.innerHTML = '<i class="fas fa-times text-red-500"></i> Passwords do not match';
                    match.className = 'mt-1 text-red-500';
                }
            });
        }
    </script>
</body>
</html>
