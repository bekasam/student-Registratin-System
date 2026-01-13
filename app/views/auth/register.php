<h2>Register</h2>

<form method="post" action="/srs/public/?url=auth/doRegister">
 <label>Full Name</label><br>
<input name="name" placeholder="Full Name" required>
 <label>User/student ID</label><br>
<input name="student_id" placeholder="User/student ID">
 <label>Department</label><br>
<input name="department" placeholder="Department">
 <!--<label>Year</label><br>
<input name="year" type="number" placeholder="Year"> -->
 <label>Phone No.</label><br>
<input name="phone" placeholder="Phone">
 <label>Email</label><br>
 <input type="email" name="email" placeholder="Email" required><br><br>  
 <label>Password</label><br>
 <input type="password" name="password" placeholder="Password( min 8 values)" minlength="8" required><br><br>

    <button type="submit">Register</button>
<button type = "reset" style="background-color: red; color: white;">Clear</button>
</form>
