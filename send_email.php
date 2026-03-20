<?php
// PATSILIAS EVENTS GROUP - CONTACT FORM EMAIL HANDLER
// Ρυθμίσεις

header('Content-Type: application/json');

// Email address to receive messages
$recipient_email = 'geopcbl@gmail.com';

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get the JSON data from the request
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    if (!isset($data['name']) || !isset($data['email']) || !isset($data['message'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Λείπουν απαιτούμενα πεδία']);
        exit;
    }
    
    // Sanitize input
    $name = sanitize_input($data['name']);
    $email = sanitize_input($data['email']);
    $message = sanitize_input($data['message']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Μη έγκυρο email']);
        exit;
    }
    
    // Prepare email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: " . $email . "\r\n";
    
    // Email subject
    $subject = "Νέο μήνυμα από " . $name . " - Patsilias Events Group";
    
    // Email body with HTML formatting
    $email_body = "
    <html>
        <head>
            <title>Νέο Μήνυμα Contact Form</title>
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
                        <div class='field-value'>" . htmlspecialchars($name) . "</div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>Email:</div>
                        <div class='field-value'><a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a></div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>Μήνυμα:</div>
                        <div class='field-value'>" . nl2br(htmlspecialchars($message)) . "</div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>Ώρα Αποστολής:</div>
                        <div class='field-value'>" . date('d/m/Y H:i:s') . "</div>
                    </div>
                </div>
                <div class='footer'>
                    <p>Αυτό είναι ένα αυτόματο μήνυμα από το website Patsilias Events Group</p>
                    <p>&copy; 2026 Patsilias Events Group. Όλα τα δικαιώματα δεσμευμένα.</p>
                </div>
            </div>
        </body>
    </html>
    ";
    
    // Send the email
    $mail_sent = mail($recipient_email, $subject, $email_body, $headers);
    
    if ($mail_sent) {
        // Send automatic reply to the user
        $reply_subject = "Ευχαριστούμε για το μήνυμά σας - Patsilias Events Group";
        $reply_body = "
        <html>
            <head>
                <title>Επιβεβαίωση λήψης μηνύματος</title>
                <style>
                    body { font-family: Arial, sans-serif; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f5f5f5; border-radius: 10px; }
                    .header { background-color: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                    .content { background-color: white; padding: 20px; line-height: 1.6; }
                    .footer { background-color: #2c3e50; color: white; padding: 15px; text-align: center; border-radius: 0 0 10px 10px; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>✅ Ευχαριστούμε!</h2>
                    </div>
                    <div class='content'>
                        <p>Καλησπέρα " . htmlspecialchars($name) . ",</p>
                        <p>Ευχαριστούμε που επικοινωνήσατε μαζί μας! Λάβαμε το μήνυμά σας και θα σας απαντήσουμε σύντομα.</p>
                        <p><strong>Στοιχεία Επικοινωνίας:</strong></p>
                        <ul>
                            <li>📞 Τηλέφωνο: 698 188 5862</li>
                            <li>📧 Email: geopcbl@gmail.com</li>
                            <li>📍 Πόλη: Κοζάνη</li>
                        </ul>
                        <p>Με χαρά ή στο τηλέφωνό μας οποιαδήποτε ώρα!</p>
                        <p>Με κάθε καλό,<br><strong>Patsilias Events Group</strong></p>
                    </div>
                    <div class='footer'>
                        <p>&copy; 2026 Patsilias Events Group. Όλα τα δικαιώματα δεσμευμένα.</p>
                    </div>
                </div>
            </body>
        </html>
        ";
        
        $reply_headers = "MIME-Version: 1.0" . "\r\n";
        $reply_headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $reply_headers .= "From: noreply@patsilias-events.com" . "\r\n";
        
        mail($email, $reply_subject, $reply_body, $reply_headers);
        
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Το μήνυμά σας στάλθηκε με επιτυχία! Θα σας απαντήσουμε σύντομα.']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Αποτυχία αποστολής μηνύματος. Παρακαλώ προσπαθήστε ξανά.']);
    }
    
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Μόνο POST requests επιτρέπονται']);
}

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
