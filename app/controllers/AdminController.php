<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Flash.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Section.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Report.php';


class AdminController {

    public function index() {
        Auth::requireAdmin();
        View::render('admin/index');
    }

public function createCourse() {
    Auth::requireAdmin();

    $code = $_POST['code'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $db = Database::getInstance()->pdo;
    $stmt = $db->prepare(
        "INSERT INTO courses (code, title, description)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([$code, $title, $description]);

    Flash::set('success', 'Course created.');
    header("Location: /srs/public/?url=admin/index");
    exit;
}


    public function createSection() {
        Auth::requireAdmin();

        $courseId = $_POST['course_id'];
        $sectionCode = $_POST['section_code'];
        $capacity = $_POST['capacity'];

        $db = Database::getInstance()->pdo;
        $stmt = $db->prepare(
            "INSERT INTO sections (course_id, section_code, capacity)
             VALUES (?, ?, ?)"
        );
        $stmt->execute([$courseId, $sectionCode, $capacity]);

        Flash::set('success', 'Section created.');
        header("Location: /srs/public/?url=admin/index");
        exit;
    }

public function students() {
    Auth::requireAdmin();
    $students = User::students();
    View::render('admin/students', ['students' => $students]);
}

public function editStudent() {
    Auth::requireAdmin();
    $student = User::find($_GET['id']);
    View::render('admin/edit_student', ['student' => $student]);
}

public function updateStudent() {
    Auth::requireAdmin();
    User::update($_POST['id'], $_POST);
    Flash::set('success', 'Student updated.');
    header("Location: /srs/public/?url=admin/students");
    exit;
}

public function disableStudent() {
    Auth::requireAdmin();
    User::disable($_POST['id']);
    Flash::set('success', 'Student disabled.');
    header("Location: /srs/public/?url=admin/students");
    exit;
}

public function enableStudent() {
    Auth::requireAdmin();
    User::enable($_POST['id']);
    Flash::set('success', 'Student enabled.');
    header("Location: /srs/public/?url=admin/students");
    exit;
}

public function dashboard() {
    Auth::requireAdmin();

    $stats = Report::stats();
    $logs = Report::recentLogs(10);

    View::render('admin/dashboard', [
        'stats' => $stats,
        'logs' => $logs
    ]);
}

}
