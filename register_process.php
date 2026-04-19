<?php
include 'db_connect.php';

// Mas maayo gamiton ang $_SERVER['REQUEST_METHOD'] para sigurado nga naay gi-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Siguraduhon nato nga gikan sa Register form ang data
    // Sa HTML nato, 'fullname' ra ang naa sa register side
    if (isset($_POST['fullname'])) {
        $fullname = $_POST['fullname'];
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Check kung exists na ba ang username para dili mag-error ang database
        $checkUser = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $checkUser->bind_param("s", $username);
        $checkUser->execute();
        $result = $checkUser->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Username already exists!'); window.history.back();</script>";
        } else {
            // Proceed sa pag-insert
            $stmt = $conn->prepare("INSERT INTO users (fullname, username, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $fullname, $username, $password);

            if ($stmt->execute()) {
                echo "<script>alert('Registered successfully!'); window.location.href='user_login.php';</script>";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $checkUser->close();
    }
}
?>