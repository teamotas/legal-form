<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods,Authorization,X-Requested-With');

// Include your database configuration file if needed
include "config.php";

// Dummy response data for demonstration
$responseData = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get the JSON data sent from the client
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    // or $data=json_decode(file_get_contents("php://input"),true);
    // Check if the JSON data is valid
    if ($data === null) {
        // JSON data is not valid
        $responseData['statusCode'] = 400; // Bad Request
        $responseData['message'] = "Invalid JSON data received";
    } else {
        // Extract data from the JSON object for debugging
        $fname = isset($data['fname']) ? $data['fname'] : "";
        $email = isset($data['email']) ? $data['email'] : "";
        $mobile = isset($data['mobile']) ? $data['mobile'] : "";
        $address = isset($data['address']) ? $data['address'] : "";
        $complaintagainst = isset($data['complaintagainst']) ? $data['complaintagainst'] : "";
        $refundamount = isset($data['refundamount']) ? $data['refundamount'] : "";

        // For debugging: Log the received data
        // file_put_contents('log.txt', "Received Data:\n" . print_r($data, true));

        // Basic validation (You can add more specific validation)
        if (empty($fname) || empty($email) || empty($mobile) || empty($address) || empty($complaintagainst) || empty($refundamount)) {
            // Return error response
            $responseData['statusCode'] = 400; // Bad Request
            $responseData['message'] = "Please fill all required fields";
        } else {
            // Prepare the SQL statement
            $stmt = $conn->prepare("INSERT INTO user_complaints (name, email, mobile, city, complaint, refund_amount) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssd", $fname, $email, $mobile, $address, $complaintagainst, $refundamount);

            // Execute the prepared statement
            if ($stmt->execute()) {
                // Successful insertion
                $responseData['statusCode'] = 200; // OK
                $responseData['message'] = "Complaint submitted successfully";

                // Send email with the details
                $to = "nitishedcil@gmail.com"; // Change this to your email
                $subject = "New Complaint Submitted";
                $message = "
                <html>
                <head>
                <title>New Complaint Details</title>
                </head>
                <body>
                <h2>New Complaint Details:</h2>
                <table border='1'>
                <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Address</th><th>Complaint Against</th><th>Refund Amount</th></tr>
                <tr>
                <td>$fname</td>
                <td>$email</td>
                <td>$mobile</td>
                <td>$address</td>
                <td>$complaintagainst</td>
                <td>$refundamount</td>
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
                $responseData['message'] = "Error inserting complaint";
            }

            // Close the statement and connection
            $stmt->close();
            $conn->close();
        }
    }
} else {
    // Method Not Allowed
    $responseData['statusCode'] = 405;
    $responseData['message'] = "Method Not Allowed";
}

// Send the JSON response
echo json_encode($responseData);
?>
