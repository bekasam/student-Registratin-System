<h2>Edit Student</h2>

<form method="post" action="/srs/public/?url=admin/updateStudent">
    <input type="hidden" name="id" value="<?= $student['id'] ?>">

    <label>Name</label>
    <input name="name" value="<?= htmlspecialchars($student['name']) ?>">

    <label>Student ID</label>
    <input name="student_id" value="<?= htmlspecialchars($student['student_id']) ?>">

    <label>Department</label>
    <input name="department" value="<?= htmlspecialchars($student['department']) ?>">

    <label>Phone</label>
    <input name="phone" value="<?= htmlspecialchars($student['phone']) ?>">

    <button>Save Changes</button>
</form>
