<?php
require_once __DIR__ . '/../models/Section.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../core/Flash.php';


class CourseController {

    public function index() {
        Auth::requireLogin();
        $courses = Course::availableForStudent(Auth::userId());
 if (Auth::role() === 'admin') {
    $courses = Course::all();
}
       // $courses = Course::all();
        //var_dump($courses); exit;
        View::render('courses/index', ['courses' => $courses]);
    }

    public function search() {
        Auth::requireLogin();
        $q = $_GET['q'] ?? '';
        $courses = Course::search($q);
        View::render('courses/index', [
            'courses' => $courses,
            'q' => $q
        ]);
    }
public function view() {
    Auth::requireLogin();

    $courseId = $_GET['id'];
    $sections = Section::forCourse($courseId);

    View::render('courses/view', [
        'sections' => $sections,
        'courseId' => $courseId
    ]);
}

public function enroll() {
    Auth::requireLogin();

    $sectionId = $_POST['section_id'];
    $userId = Auth::userId();

    try {
        Enrollment::enroll($userId, $sectionId);
        Flash::set('success', 'Enrolled successfully.');
    } catch (Exception $e) {
        Flash::set('error', $e->getMessage());
    }

    header("Location: /srs/public/?url=course/index");
    exit;
}

public function my() {
    Auth::requireLogin();
    $courses = Enrollment::byUser(Auth::userId());
    View::render('courses/my', ['courses' => $courses]);
}

public function drop() {
    Auth::requireLogin();

    $sectionId = $_POST['section_id'];
    $userId = Auth::userId();

    Enrollment::drop($userId, $sectionId);
    Flash::set('success', 'Course dropped successfully.');

    header("Location: /srs/public/?url=course/my");
    exit;
}




}
