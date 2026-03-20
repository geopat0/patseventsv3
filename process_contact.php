<?php
/**
 * PATSILIAS EVENTS GROUP - CONTACT FORM PROCESSOR
 * Χρησιμοποιεί PHP mail() function για αποστολή emails
 * 
 * Λειτουργεί σε όλους τους servers με PHP support
 * Δεν χρειάζεται external services
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Set charset
header('Content-Type: text/html; charset=UTF-8');

// Email configuration
$recipient_email = 'geopcbl@gmail.com';
$sender_name = 'Patsilias Events Group';
$sender_email = 'noreply@patsilias-events.com';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validation
    $errors = array();
    
    if (empty($name)) {
        $errors[] = "Το όνομα είναι υποχρεωτικό";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Το email είναι υποχρεωτικό και πρέπει να είναι έγκυρο";
    }
    
    if (empty($message)) {
        $errors[] = "Το μήνυμα είναι υποχρεωτικό";
    }
    
    // If there are errors, return them as JSON
    if (!empty($errors)) {
        header('Content-Type: application/json');
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => implode(' | ', $errors)
        ]);
        exit();
    }
    
    // Sanitize inputs
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    
    // Prepare email to admin
    $admin_subject = "Νέο μήνυμα από " . $name . " - Patsilias Events Group";
    
    $admin_body = "
    <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f5f5f5; border-radius: 10px; }
                .header { background-color: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                .content { background-color: white; padding: 20px; }
                .field { margin: 15px 0; border-bottom: 1px solid #eee; padding-bottom: 10px; }
                .field-label { font-weight: bold; color: #d4a574; }
                .field-value { margin-top: 5px; color: #333; }
                .footer { background-color: #2c3e50; color: white; padding: 15px; text-align: center; border-radius: 0 0 10px 10px; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>📧 Νέο Μήνυμα Contact Form</h2>
                </div>
                <div class='content'>
                    <div class='field'>
                        <div class='field-label'>Όνομα:</div>
                        <div class='field-value'>" . $name . "</div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>Email:</div>
                        <div class='field-value'><a href='mailto:" . $email . "'>" . $email . "</a></div>
                    </div>";
    
    if (!empty($phone)) {
        $admin_body .= "
                    <div class='field'>
                        <div class='field-label'>Τηλέφωνο:</div>
                        <div class='field-value'><a href='tel:" . $phone . "'>" . $phone . "</a></div>
                    </div>";
    }
    
    $admin_body .= "
                    <div class='field'>
                        <div class='field-label'>Μήνυμα:</div>
                        <div class='field-value'>" . nl2br($message) . "</div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>Ώρα Αποστολής:</div>
                        <div class='field-value'>" . date('d/m/Y H:i:s') . "</div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>IP Address:</div>
                        <div class='field-value'>" . $_SERVER['REMOTE_ADDR'] . "</div>
                    </div>
                </div>
                <div class='footer'>
                    <p>Αυτό είναι ένα αυτόματο μήνυμα από το website Patsilias Events Group</p>
                    <p>&copy; 2026 Patsilias Events Group. Όλα τα δικαιώματα δεσμευμένα.</p>
                </div>
            </div>
        </body>
    </html>";
    
    // Email headers for admin
    $admin_headers = "MIME-Version: 1.0" . "\r\n";
    $admin_headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $admin_headers .= "From: " . $sender_email . "\r\n";
    $admin_headers .= "Reply-To: " . $email . "\r\n";
    
    // Send email to admin
    $mail_sent = @mail($recipient_email, $admin_subject, $admin_body, $admin_headers);
    
    if ($mail_sent) {
        // Prepare auto-reply email to user
        $user_subject = "Ευχαριστούμε για το μήνυμά σας - Patsilias Events Group";
        
        $user_body = "
        <html>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body { font-family: Arial, sans-serif; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f5f5f5; border-radius: 10px; }
                    .header { background-color: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                    .content { background-color: white; padding: 20px; line-height: 1.6; }
                    .info-box { background-color: #f0f0f0; padding: 15px; border-radius: 5px; margin: 15px 0; }
                    .footer { background-color: #2c3e50; color: white; padding: 15px; text-align: center; border-radius: 0 0 10px 10px; font-size: 12px; }
                    a { color: #d4a574; text-decoration: none; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>✅ Ευχαριστούμε!</h2>
                    </div>
                    <div class='content'>
                        <p>Καλησπέρα " . $name . ",</p>
                        <p>Ευχαριστούμε που επικοινωνήσατε μαζί μας! Λάβαμε το μήνυμά σας και θα σας απαντήσουμε σύντομα.</p>
                        
                        <div class='info-box'>
                            <p><strong>📞 Τηλέφωνο:</strong> 698 188 5862</p>
                            <p><strong>📧 Email:</strong> geopcbl@gmail.com</p>
                            <p><strong>📍 Πόλη:</strong> Κοζάνη</p>
                        </div>
                        
                        <p>Μπορείτε να επικοινωνήσετε και απευθείας με τα στοιχεία πάνω, ή ανά 24/7.</p>
                        <p>Με κάθε καλό,<br><strong>Patsilias Events Group</strong></p>
                    </div>
                    <div class='footer'>
                        <p>&copy; 2026 Patsilias Events Group. Όλα τα δικαιώματα δεσμευμένα.</p>
                    </div>
                </div>
            </body>
        </html>";
        
        $user_headers = "MIME-Version: 1.0" . "\r\n";
        $user_headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $user_headers .= "From: " . $sender_email . "\r\n";
        
        // Send auto-reply to user
        @mail($email, $user_subject, $user_body, $user_headers);
        
        // Return success as JSON
        header('Content-Type: application/json');
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Το μήνυμά σας στάλθηκε με επιτυχία! Θα σας απαντήσουμε σύντομα.',
            'redirect' => 'success.html'
        ]);
        exit();
    } else {
        // Return error as JSON
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Σφάλμα αποστολής. Παρακαλώ δοκιμάστε ξανά ή επικοινωνήστε απευθείας.'
        ]);
        exit();
    }
    
} else {
    // If not POST request, redirect to home
    header('Location: index.html');
    exit();
}
?>
