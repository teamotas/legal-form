<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods,Authorization,X-Requested-With');

// Include your database configuration file if needed
include "config.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Dummy response data for demonstration
$responseData = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get the JSON data sent from the client
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Check if the JSON data is valid
    if ($data === null) {
        // JSON data is not valid
        $responseData['statusCode'] = 400; // Bad Request
        $responseData['message'] = "Invalid JSON data received";
    } else {
        // Extract data from the JSON object
        $name = isset($data['name']) ? $data['name'] : "";
        $email = isset($data['email']) ? $data['email'] : "";
        $mobile = isset($data['mobile']) ? $data['mobile'] : "";
        $message = isset($data['message']) ? $data['message'] : "";

        // Basic validation
        if (empty($name) || empty($email) || empty($mobile) || empty($message)) {
            // Return error response
            $responseData['statusCode'] = 400; // Bad Request
            $responseData['message'] = "Please fill all required fields";
        } else {
            // Prepare the SQL statement
            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, mobile, message) VALUES (?, ?, ?, ?)");
            if (!$stmt) {
                // Error preparing statement
                $responseData['statusCode'] = 500; // Internal Server Error
                $responseData['message'] = "Error preparing statement: " . $conn->error;
            } else {
                // Bind parameters
                $stmt->bind_param("ssss", $name, $email, $mobile, $message);
                
                // Execute the prepared statement
                if ($stmt->execute()) {
                    // Successful insertion
                    $responseData['statusCode'] = 200; // OK
                    $responseData['message'] = "Message received successfully";
                    // Send email with the details
                    $to = "nitishkeshari92@gmail.com"; // Change this to your email
                    $subject = "New Contact Submitted";
                    $message = "
                    <html>
                    <head>
                    <title>New Contact Details</title>
                    </head>
                    <body>
                    <h2>New Contact Details:</h2>
                    <table border='1'>
                    <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Message</th></tr>
                    <tr>
                    <td>$name</td>
                    <td>$email</td>
                    <td>$mobile</td>
                    <td>$message</td>
                    </tr>
                    </table>
                    </body>
                    </html>
                    ";

                    // Headers for HTML email
                    $headers = "MIME-Version: 1.0" . "\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                    $headers .= 'From: Your Website <noreply@mishraassociate.in>' . "\r\n";

                    // Send the email
                    mail($to, $subject, $message, $headers);
                } else {
                    // Failed to insert
                    $responseData['statusCode'] = 500; // Internal Server Error
                    $responseData['message'] = "Error inserting message: " . $stmt->error;
                }

                // Close the statement
                $stmt->close();
            }
        }
    }
} else {
    // Method Not Allowed
    $responseData['statusCode'] = 405;
    $responseData['message'] = "Method Not Allowed";
}

// Send the JSON response
echo json_encode($responseData);
exit; // Stop further execution
?>

