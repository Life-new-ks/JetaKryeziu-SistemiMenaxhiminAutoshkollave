<?php

/**
 * Driving School Management System - Backend API Implementation
 * Built with Object-Oriented MySQLi (No PDO)
 */

// ==========================================
// 1. DATABASE CONNECTION CONFIGURATION (db.php)
// ==========================================
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "autoshkolla_db";
    public $conn;

    public function getConnection()
    {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }

            $this->conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "DATABASE_CONNECTION_FAILED",
                "message" => "Lidhja me databazën dështoi: " . $e->getMessage()
            ]);
            exit;
        }
        return $this->conn;
    }
}

// Helper to send JSON responses
function sendJsonResponse($statusCode, $data)
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// ==========================================
// 2. AUTHENTICATION MODULE (api/login.php)
// ==========================================
function handleLogin($db)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendJsonResponse(405, [
            "success" => false,
            "error" => "METHOD_NOT_ALLOWED",
            "message" => "Metoda nuk lejohet."
        ]);
    }

    $input = json_decode(file_get_contents("php://input"), true);
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if (empty($email) || empty($password)) {
        sendJsonResponse(400, [
            "success" => false,
            "error" => "MISSING_FIELDS",
            "message" => "Ju lutem plotësoni të gjitha fushat."
        ]);
    }

    // Using MySQLi Prepared Statement
    $stmt = $db->prepare("SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1");
    if (!$stmt) {
        sendJsonResponse(500, ["success" => false, "error" => "QUERY_PREPARE_ERROR", "message" => $db->error]);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password_hash'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            sendJsonResponse(200, [
                "success" => true,
                "message" => "Autentifikimi u krye me sukses.",
                "user" => [
                    "id" => $user['id'],
                    "name" => $user['full_name'],
                    "email" => $user['email'],
                    "role" => $user['role']
                ]
            ]);
        }
    }

    sendJsonResponse(401, [
        "success" => false,
        "error" => "INVALID_CREDENTIALS",
        "message" => "Email ose fjalëkalim i gabuar."
    ]);
}

// ==========================================
// 3. LESSON MANAGEMENT MODULE (api/lessons.php)
// ==========================================
function handleLessons($db)
{
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'POST') {
        $input = json_decode(file_get_contents("php://input"), true);

        $student_id    = filter_var($input['student_id'] ?? null, FILTER_VALIDATE_INT);
        $instructor_id = filter_var($input['instructor_id'] ?? null, FILTER_VALIDATE_INT);
        $vehicle_id    = filter_var($input['vehicle_id'] ?? null, FILTER_VALIDATE_INT);
        $lesson_date   = $input['lesson_date'] ?? null;
        $start_time    = $input['start_time'] ?? null;
        $end_time      = $input['end_time'] ?? null;

        if (!$student_id || !$instructor_id || !$vehicle_id || !$lesson_date || !$start_time || !$end_time) {
            sendJsonResponse(400, [
                "success" => false,
                "error" => "VALIDATION_ERROR",
                "message" => "Të dhëna të paplota për krijimin e terminit."
            ]);
        }

        // Check for schedule conflict using MySQLi
        $conflictQuery = "
            SELECT id FROM lessons 
            WHERE lesson_date = ? 
              AND (instructor_id = ? OR vehicle_id = ?) 
              AND status = 'scheduled'
              AND ((start_time <= ? AND end_time > ?) OR (start_time < ? AND end_time >= ?))
            LIMIT 1
        ";

        $checkStmt = $db->prepare($conflictQuery);
        if (!$checkStmt) {
            sendJsonResponse(500, ["success" => false, "error" => "QUERY_PREPARE_ERROR", "message" => $db->error]);
        }

        $checkStmt->bind_param("siissss", $lesson_date, $instructor_id, $vehicle_id, $start_time, $start_time, $end_time, $end_time);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            sendJsonResponse(409, [
                "success" => false,
                "error" => "SCHEDULE_CONFLICT",
                "message" => "Automjeti ose instruktori është i zënë në këtë interval kohor."
            ]);
        }

        // Insert new lesson
        $insertQuery = "INSERT INTO lessons (student_id, instructor_id, vehicle_id, lesson_date, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, ?, 'scheduled')";
        $insertStmt = $db->prepare($insertQuery);
        if (!$insertStmt) {
            sendJsonResponse(500, ["success" => false, "error" => "QUERY_PREPARE_ERROR", "message" => $db->error]);
        }

        $insertStmt->bind_param("iiisss", $student_id, $instructor_id, $vehicle_id, $lesson_date, $start_time, $end_time);

        if ($insertStmt->execute()) {
            sendJsonResponse(201, [
                "success" => true,
                "message" => "Termini u krijua me sukses.",
                "lesson_id" => $insertStmt->insert_id
            ]);
        } else {
            sendJsonResponse(500, [
                "success" => false,
                "error" => "INSERT_FAILED",
                "message" => "Dështoi ruajtja e terminit në databazë."
            ]);
        }
    } else if ($method === 'GET') {
        // Fetch all scheduled lessons
        $query = "
            SELECT l.id, u_s.full_name as student_name, u_i.full_name as instructor_name, 
                   v.model as vehicle_model, v.license_plate, l.lesson_date, l.start_time, l.end_time, l.status
            FROM lessons l
            JOIN students s ON l.student_id = s.id
            JOIN users u_s ON s.user_id = u_s.id
            JOIN instructors i ON l.instructor_id = i.id
            JOIN users u_i ON i.user_id = u_i.id
            JOIN vehicles v ON l.vehicle_id = v.id
            ORDER BY l.lesson_date DESC, l.start_time ASC
        ";

        $result = $db->query($query);
        $lessons = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $lessons[] = $row;
            }
        }

        sendJsonResponse(200, [
            "success" => true,
            "count" => count($lessons),
            "data" => $lessons
        ]);
    } else {
        sendJsonResponse(405, ["success" => false, "error" => "METHOD_NOT_ALLOWED", "message" => "Metoda nuk lejohet."]);
    }
}
