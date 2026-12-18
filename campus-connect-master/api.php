
<?php
require "db.php";

header("Content-Type: application/json");

$method = $_SERVER["REQUEST_METHOD"];
$resource = $_GET["resource"] ?? "";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$data = json_decode(file_get_contents("php://input"), true) ?? [];

function send($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

// GET STUDENTS
if ($resource == "students" && $method == "GET") {

    if ($id > 0) {
        $stmt = $conn->prepare(
            "SELECT * FROM students WHERE studentId=?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $student = $result->fetch_assoc();

        if (!$student) {
            send(["message" => "Student not found"], 404);
        }

        send($student);
    }

    $result = $conn->query("SELECT * FROM students");
    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    send($students);
}

// ADD STUDENT
elseif ($resource == "students" && $method == "POST") {

    $name = trim($data["name"] ?? "");
    $department = trim($data["department"] ?? "");
    $semester = (int)($data["semester"] ?? 0);

    if ($name == "" || $department == "" ||
        $semester < 1 || $semester > 6) {
        send(["message" => "Enter valid student details"], 400);
    }

    $stmt = $conn->prepare(
        "INSERT INTO students (name, department, semester)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("ssi", $name, $department, $semester);
    $stmt->execute();

    send([
        "message" => "Student registered successfully",
        "studentId" => $conn->insert_id,
        "status" => "success"
    ]);
}

// UPDATE STUDENT
elseif ($resource == "students" && $method == "PUT") {

    $name = trim($data["name"] ?? "");
    $department = trim($data["department"] ?? "");
    $semester = (int)($data["semester"] ?? 0);

    if ($id <= 0 || $name == "" || $department == "" ||
        $semester < 1 || $semester > 6) {
        send(["message" => "Enter valid student details"], 400);
    }

    $stmt = $conn->prepare(
        "UPDATE students
         SET name=?, department=?, semester=?
         WHERE studentId=?"
    );

    $stmt->bind_param("ssii", $name, $department, $semester, $id);
    $stmt->execute();

    if ($stmt->affected_rows == 0) {
        $check = $conn->prepare(
            "SELECT studentId FROM students WHERE studentId=?"
        );
        $check->bind_param("i", $id);
        $check->execute();

        if (!$check->get_result()->fetch_assoc()) {
            send(["message" => "Student not found"], 404);
        }
    }

    send(["message" => "Student details updated successfully"]);
}

// DELETE STUDENT
elseif ($resource == "students" && $method == "DELETE") {

    if ($id <= 0) {
        send(["message" => "Invalid student ID"], 400);
    }

    $stmt = $conn->prepare(
        "DELETE FROM students WHERE studentId=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows == 0) {
        send(["message" => "Student not found"], 404);
    }

    send(["message" => "Student record deleted successfully"]);
}

// GET COURSES
elseif ($resource == "courses" && $method == "GET") {

    $result = $conn->query("SELECT * FROM courses");
    $courses = [];

    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }

    send($courses);
}

// GET ATTENDANCE
elseif ($resource == "attendance" && $method == "GET") {

    if ($id <= 0) {
        send(["message" => "Enter student ID"], 400);
    }

    $stmt = $conn->prepare(
        "SELECT * FROM attendance WHERE studentId=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $records = [];

    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }

    send($records);
}

// GET NOTICES
elseif ($resource == "notices" && $method == "GET") {

    $result = $conn->query("SELECT * FROM notices");
    $notices = [];

    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }

    send($notices);
}

else {
    send(["message" => "Invalid API request"], 404);
}

$conn->close();
?>
