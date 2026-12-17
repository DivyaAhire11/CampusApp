
<?php

header("Content-Type: application/json");

// JSON storage file
$file = __DIR__ . "/data/students.json";

// Create data directory if it doesn't exist
if (!is_dir(__DIR__ . "/data")) {
    mkdir(__DIR__ . "/data", 0777, true);
}

// Initialize JSON file
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

// Read student records
function getStudents($file) {
    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

// Save student records
function saveStudents($file, $students) {
    file_put_contents(
        $file,
        json_encode($students, JSON_PRETTY_PRINT),
        LOCK_EX
    );
}

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$students = getStudents($file);

// Read JSON request body
$input = json_decode(file_get_contents("php://input"), true) ?? [];

// GET - Retrieve students
if ($method === "GET") {

    if ($id !== null) {
        foreach ($students as $student) {
            if ($student['id'] === $id) {
                echo json_encode($student);
                exit;
            }
        }

        http_response_code(404);
        echo json_encode(["message" => "Student not found"]);
        exit;
    }

    echo json_encode($students);
    exit;
}

// POST - Register new student
if ($method === "POST") {

    $name = trim($input['name'] ?? '');
    $course = trim($input['course'] ?? '');
    $email = trim($input['email'] ?? '');
    $phone = trim($input['phone'] ?? '');

    if ($name === '' || $course === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        http_response_code(400);
        echo json_encode([
            "message" => "Enter valid student details"
        ]);
        exit;
    }

    foreach ($students as $student) {
        if (strtolower($student['email']) === strtolower($email)) {
            http_response_code(409);
            echo json_encode([
                "message" => "Email already registered"
            ]);
            exit;
        }
    }

    $newId = 1;

    foreach ($students as $student) {
        $newId = max($newId, $student['id'] + 1);
    }

    $newStudent = [
        "id" => $newId,
        "name" => $name,
        "course" => $course,
        "email" => $email,
        "phone" => $phone
    ];

    $students[] = $newStudent;

    saveStudents($file, $students);

    http_response_code(201);
    echo json_encode([
        "message" => "Student registered successfully",
        "student" => $newStudent
    ]);
    exit;
}

// PUT - Update student
if ($method === "PUT") {

    if ($id === null) {
        http_response_code(400);
        echo json_encode(["message" => "Student ID required"]);
        exit;
    }

    foreach ($students as &$student) {

        if ($student['id'] === $id) {

            $name = trim($input['name'] ?? '');
            $course = trim($input['course'] ?? '');
            $email = trim($input['email'] ?? '');
            $phone = trim($input['phone'] ?? '');

            if ($name === '' || $course === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)) {

                unset($student);
                http_response_code(400);
                echo json_encode([
                    "message" => "Enter valid student details"
                ]);
                exit;
            }

            $student['name'] = $name;
            $student['course'] = $course;
            $student['email'] = $email;
            $student['phone'] = $phone;

            unset($student);

            saveStudents($file, $students);

            echo json_encode([
                "message" => "Student updated successfully"
            ]);
            exit;
        }
    }

    unset($student);

    http_response_code(404);
    echo json_encode(["message" => "Student not found"]);
    exit;
}

// DELETE - Delete student
if ($method === "DELETE") {

    if ($id === null) {
        http_response_code(400);
        echo json_encode(["message" => "Student ID required"]);
        exit;
    }

    $found = false;

    foreach ($students as $key => $student) {
        if ($student['id'] === $id) {
            unset($students[$key]);
            $found = true;
            break;
        }
    }

    if (!$found) {
        http_response_code(404);
        echo json_encode(["message" => "Student not found"]);
        exit;
    }

    $students = array_values($students);

    saveStudents($file, $students);

    echo json_encode([
        "message" => "Student deleted successfully"
    ]);
    exit;
}

// Unsupported method
http_response_code(405);

echo json_encode([
    "message" => "Method not allowed"
]);

?>
