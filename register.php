<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $participant_name = $_POST["participant_name"];
    $usn = $_POST["usn"];
    $department = $_POST["department"];
    $contact_number = $_POST["contact_number"];
    $duration = $_POST["duration"];
    $additional_info = $_POST["additional_info"] ?? "";

    $activities = $_POST["activities"] ?? [];
    $other_activity = $_POST["other_activity"] ?? "";

    if (in_array("Others", $activities) && $other_activity != "") {
        $activities[] = "Others: " . $other_activity;
    }

    $activities_json = json_encode($activities);

    $sql = "INSERT INTO registrations
    (participant_name, usn, department, contact_number, activities, duration, additional_info, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $participant_name,
        $usn,
        $department,
        $contact_number,
        $activities_json,
        $duration,
        $additional_info
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Registration submitted successfully!";
    } else {
        echo "Registration failed: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>