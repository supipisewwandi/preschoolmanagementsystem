<?php
require_once "dbconnect.php";

$data = [];

/* TOTAL STUDENTS */
$sql_students = "SELECT COUNT(*) AS total_students FROM student_details";
$result_students = $conn->query($sql_students);
$row_students = $result_students->fetch_assoc();
$data['students'] = $row_students['total_students'];


/* UNREAD CHATS */
$sql_chats = "SELECT COUNT(*) AS unread_chats FROM chats WHERE is_read = 0";
$result_chats = $conn->query($sql_chats);
$row_chats = $result_chats->fetch_assoc();
$data['chats'] = $row_chats['unread_chats'];


/* OVERDUE FEES */
$sql_fees = "SELECT COUNT(*) AS overdue_fees FROM fees_info WHERE Status='Pending'";
$result_fees = $conn->query($sql_fees);
$row_fees = $result_fees->fetch_assoc();
$data['fees'] = $row_fees['overdue_fees'];

echo json_encode($data);
?>