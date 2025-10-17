<?php
// Replace with your Brevo API key
$apiKey = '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';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and get the form data
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);

    // Prepare email data
    $data = [
        'sender' => ['email' => 'your-email@example.com', 'name' => 'Your Name'], // Set your sender email
        'to' => [['email' => 'recipient-email@example.com', 'name' => 'Recipient Name']], // Set the recipient
        'subject' => 'New Contact Form Submission',
        'htmlContent' => "
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Message:</strong></p>
            <p>$message</p>",
    ];

    // Send the email using Brevo's API
    $ch = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'api-key: ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Check if the email was sent successfully
    if ($httpCode == 201) {
        echo "Email sent successfully!";
    } else {
        echo "Failed to send email. Please try again.";
    }
} else {
    echo "Invalid request method.";
}
?>
