<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Allow: GET, POST, PUT, DELETE, OPTIONS');

const STUDENT_FILE = __DIR__ . '/data/students.json';
const ALLOWED_COURSES = ['MCA', 'BCS', 'BCA', 'MBA'];

class ApiException extends RuntimeException
{
    private array $errors;

    public function __construct(int $statusCode, string $message, array $errors = [])
    {
        parent::__construct($message, $statusCode);
        $this->errors = $errors;
    }

    public function getStatusCode(): int
    {
        return (int) $this->getCode();
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

function sendJson(int $statusCode, array $payload): void
{
    http_response_code($statusCode);

    try {
        echo json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    } catch (JsonException $exception) {
        http_response_code(500);
        echo '{"success":false,"message":"Unable to encode API response"}';
    }
}

function sendSuccess(int $statusCode, string $message, $data = null): void
{
    $payload = [
        'success' => true,
        'message' => $message,
        'data' => $data,
    ];

    sendJson($statusCode, $payload);
}

function sendError(int $statusCode, string $message, array $errors = []): void
{
    $payload = [
        'success' => false,
        'message' => $message,
    ];

    if ($errors !== []) {
        $payload['errors'] = $errors;
    }

    sendJson($statusCode, $payload);
}

function ensureStorage(): void
{
    $directory = dirname(STUDENT_FILE);

    if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
        throw new RuntimeException('Unable to create data directory');
    }

    if (!file_exists(STUDENT_FILE)) {
        if (file_put_contents(STUDENT_FILE, "[]\n", LOCK_EX) === false) {
            throw new RuntimeException('Unable to initialize student storage');
        }
    }
}

function getStudents(): array
{
    $json = file_get_contents(STUDENT_FILE);

    if ($json === false) {
        throw new RuntimeException('Unable to read student storage');
    }

    try {
        $students = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new RuntimeException('Student storage contains invalid JSON', 0, $exception);
    }

    if (!is_array($students)) {
        throw new RuntimeException('Student storage has an invalid format');
    }

    return array_values($students);
}

function saveStudents(array $students): void
{
    try {
        $json = json_encode(
            $students,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    } catch (JsonException $exception) {
        throw new RuntimeException('Unable to encode student storage', 0, $exception);
    }

    if (file_put_contents(STUDENT_FILE, $json . "\n", LOCK_EX) === false) {
        throw new RuntimeException('Unable to save student storage');
    }
}

function getRequestId(): ?int
{
    if (!isset($_GET['id'])) {
        return null;
    }

    $id = filter_var(
        $_GET['id'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id === false) {
        throw new ApiException(400, 'Student ID must be a positive integer');
    }

    return $id;
}

function getRequestBody(): object
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (stripos($contentType, 'application/json') === false) {
        throw new ApiException(415, 'Content-Type must be application/json');
    }

    $body = file_get_contents('php://input');

    if ($body === false || trim($body) === '') {
        throw new ApiException(400, 'Request body is required');
    }

    try {
        $input = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new ApiException(400, 'Request body contains invalid JSON');
    }

    if (!is_object($input)) {
        throw new ApiException(400, 'Request body must be a JSON object');
    }

    return $input;
}

function getStringProperty(object $input, string $property): string
{
    if (!property_exists($input, $property)) {
        return '';
    }

    if (!is_string($input->{$property})) {
        return '';
    }

    return trim($input->{$property});
}

function validateStudent(object $input): array
{
    $student = [
        'name' => getStringProperty($input, 'name'),
        'email' => getStringProperty($input, 'email'),
        'phone' => getStringProperty($input, 'phone'),
        'course' => getStringProperty($input, 'course'),
    ];

    $errors = [];

    if ($student['name'] === '' || mb_strlen($student['name']) > 100) {
        $errors['name'] = 'Name is required and must be 100 characters or fewer';
    }

    if (
        $student['email'] === ''
        || mb_strlen($student['email']) > 254
        || filter_var($student['email'], FILTER_VALIDATE_EMAIL) === false
    ) {
        $errors['email'] = 'A valid email address is required';
    }

    if (!preg_match('/^[0-9]{10}$/', $student['phone'])) {
        $errors['phone'] = 'Phone number must contain exactly 10 digits';
    }

    if (!in_array($student['course'], ALLOWED_COURSES, true)) {
        $errors['course'] = 'Course must be one of: MCA, BCS, BCA, MBA';
    }

    if ($errors !== []) {
        throw new ApiException(422, 'Student details are invalid', $errors);
    }

    return $student;
}

function findStudentIndex(array $students, int $id): ?int
{
    foreach ($students as $index => $student) {
        if (isset($student['id']) && (int) $student['id'] === $id) {
            return $index;
        }
    }

    return null;
}

function emailExists(array $students, string $email, ?int $excludedId = null): bool
{
    foreach ($students as $student) {
        if (
            $excludedId !== null
            && isset($student['id'])
            && (int) $student['id'] === $excludedId
        ) {
            continue;
        }

        if (
            isset($student['email'])
            && strtolower((string) $student['email']) === strtolower($email)
        ) {
            return true;
        }
    }

    return false;
}

function nextStudentId(array $students): int
{
    $nextId = 1;

    foreach ($students as $student) {
        if (isset($student['id'])) {
            $nextId = max($nextId, (int) $student['id'] + 1);
        }
    }

    return $nextId;
}

function handleGet(?int $id): void
{
    $students = getStudents();

    if ($id === null) {
        sendSuccess(200, 'Students retrieved successfully', $students);
        return;
    }

    $index = findStudentIndex($students, $id);

    if ($index === null) {
        throw new ApiException(404, 'Student not found');
    }

    sendSuccess(200, 'Student retrieved successfully', $students[$index]);
}

function handlePost(): void
{
    $input = validateStudent(getRequestBody());
    $students = getStudents();

    if (emailExists($students, $input['email'])) {
        throw new ApiException(409, 'Email already registered');
    }

    $student = [
        'id' => nextStudentId($students),
        ...$input,
    ];

    $students[] = $student;
    saveStudents($students);

    sendSuccess(201, 'Student registered successfully', $student);
}

function handlePut(?int $id): void
{
    if ($id === null) {
        throw new ApiException(400, 'Student ID is required');
    }

    $input = validateStudent(getRequestBody());
    $students = getStudents();
    $index = findStudentIndex($students, $id);

    if ($index === null) {
        throw new ApiException(404, 'Student not found');
    }

    if (emailExists($students, $input['email'], $id)) {
        throw new ApiException(409, 'Email already registered');
    }

    $students[$index] = [
        'id' => $id,
        ...$input,
    ];

    saveStudents($students);

    sendSuccess(200, 'Student updated successfully', $students[$index]);
}

function handleDelete(?int $id): void
{
    if ($id === null) {
        throw new ApiException(400, 'Student ID is required');
    }

    $students = getStudents();
    $index = findStudentIndex($students, $id);

    if ($index === null) {
        throw new ApiException(404, 'Student not found');
    }

    unset($students[$index]);
    saveStudents(array_values($students));

    sendSuccess(200, 'Student deleted successfully', ['id' => $id]);
}

function handleRequest(): void
{
    ensureStorage();

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $id = getRequestId();

    switch ($method) {
        case 'GET':
            handleGet($id);
            break;
        case 'POST':
            handlePost();
            break;
        case 'PUT':
            handlePut($id);
            break;
        case 'DELETE':
            handleDelete($id);
            break;
        case 'OPTIONS':
            http_response_code(204);
            break;
        default:
            throw new ApiException(405, 'Method not allowed');
    }
}

try {
    handleRequest();
} catch (ApiException $exception) {
    sendError(
        $exception->getStatusCode(),
        $exception->getMessage(),
        $exception->getErrors()
    );
} catch (Throwable $exception) {
    sendError(500, 'An unexpected server error occurred');
}
