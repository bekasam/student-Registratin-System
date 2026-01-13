<h2>Admin Panel</h2>

<h3>Create Course</h3>
<form method="post" action="/srs/public/?url=admin/createCourse">
    <label>Course Code</label>
    <input name="code" required>

    <label>Course Title</label>
    <input name="title" required>

    <label>Description</label>
    <textarea name="description" rows="4"></textarea>

    <button type="submit">Create Course</button>
</form>

<hr>

<h3>Create Section</h3>
<form method="post" action="/srs/public/?url=admin/createSection">
    <input name="course_id" placeholder="Course ID" required>
    <input name="section_code" placeholder="Section Code" required>
    <input name="capacity" type="number" value="30" required>
    <button type="submit">Create Section</button>
</form>
