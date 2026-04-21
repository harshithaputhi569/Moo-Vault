<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "Hari@$311"; // change if needed
$database = "milk_delivery";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect & sanitize inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $rating = (int)$_POST['rating'];
    $comments = trim($_POST['comments']);

    // Validation
    if (!empty($name) && !empty($email) && !empty($rating)) {

        // Prepare SQL
        $stmt = $conn->prepare(
            "INSERT INTO feedback (name, email, rating, message) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssis", $name, $email, $rating, $comments);

        if ($stmt->execute()) {
            // Success page
            echo "
            <!DOCTYPE html>
            <html lang=\"en\">
            <head>
                <title>Feedback Submitted</title>
                <style>
                    body {
                        font-family: 'Segoe UI', Arial, sans-serif;
                        background-image: url('images/fdbk.jpg');
                        background-size: cover; 
                        background-position: center;
                        margin: 0;
                        height: 100vh;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }
                    .success-box {
                        background: rgba(255, 255, 255, 0.95);
                        padding: 40px;
                        width: 400px;
                        border-radius: 12px;
                        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
                        text-align: center;
                        animation: fadeIn 0.5s ease-out;
                    }
                    .icon-container {
                        margin-bottom: 20px;
                    }
                    .checkmark-icon {
                        width: 60px;
                        height: 60px;
                        fill: #605f6eff;
                    }
                    h2 { 
                        color: #605f6eff; 
                        margin: 10px 0;
                        font-size: 24px;
                    }
                    p {
                        color: #605f6eff;
                        margin-bottom: 25px;
                        font-size: 16px;
                    }
                    a {
                        display: inline-block;
                        text-decoration: none;
                        color: white;
                        background: #605f6eff;
                        padding: 12px 25px;
                        border-radius: 8px;
                        font-weight: bold;
                        transition: background 0.3s;
                    }
                    a:hover {
                        background: #605f6eff;
                    }
                    @keyframes fadeIn {
                        from { opacity: 0; transform: translateY(20px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                </style>
            </head>
            <body>
                <div class='success-box'>
                    <div class='icon-container'>
                        <!-- SVG Checkmark -->
                        <svg class='checkmark-icon' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'>
                            <path d='M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm-1.25 17.292l-4.5-4.5 1.762-1.766L10.75 13.75l7.5-7.5 1.766 1.766-9.266 9.276z'/>
                        </svg>
                    </div>
                    <h2>Feedback Submitted!</h2>
                    <p>Thank you, <strong>$name</strong>, for your valuable feedback.</p>
                    <a href='index.html'>Back to Home</a>
                </div>
            </body>
            </html>
            ";
        } else {
            echo "Error submitting feedback.";
        }

        $stmt->close();
    } else {
        echo "Please fill all required fields.";
    }
}

$conn->close();
?>
