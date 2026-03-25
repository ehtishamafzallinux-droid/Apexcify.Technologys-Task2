<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['student_name'];
    $email = $_POST['email'];
    $roll = $_POST['roll_no'];
    
    echo "<h1 style='color: green; text-align: center;'>✅ FORM SUBMITTED!</h1>";
    echo "<div style='text-align: center; font-size: 18px;'>";
    echo "<p><strong>Student Name:</strong> " . $name . "</p>";
    echo "<p><strong>Email:</strong> " . $email . "</p>";
    echo "<p><strong>Roll No:</strong> " . $roll . "</p>";
    echo "</div>";
    echo "<div style='text-align: center; margin-top: 20px;'>";
    echo "<a href='form.html' style='background: blue; color: white; padding: 10px 20px; text-decoration: none;'>← Back to Form</a>";
    echo "</div>";
} else {
    echo "<h1 style='color: red; text-align: center;'>❌ Invalid Request</h1>";
}
?>