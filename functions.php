<?php
function sendConfirmationEmail($to, $name, $service, $date, $time) {
    $subject = "Serenity Spa - Booking Confirmation";
    
    $message = "
    <html>
    <head>
        <title>Booking Confirmation</title>
    </head>
    <body>
        <h2>Thank you for your booking, $name!</h2>
        <p>Your appointment has been confirmed with the following details:</p>
        <table>
            <tr>
                <td><strong>Service:</strong></td>
                <td>{$service['name']}</td>
            </tr>
            <tr>
                <td><strong>Date:</strong></td>
                <td>$date</td>
            </tr>
            <tr>
                <td><strong>Time:</strong></td>
                <td>$time</td>
            </tr>
            <tr>
                <td><strong>Price:</strong></td>
                <td>?{$service['price']}</td>
            </tr>
        </table>
        <p>We look forward to seeing you at Serenity Spa!</p>
        <p><em>Please arrive 15 minutes before your scheduled appointment.</em></p>
    </body>
    </html>
    ";
    
    // For actual email sending, you would use a library like PHPMailer
    // This is just a placeholder function
    return true;
}
?>