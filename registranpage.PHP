<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KGASC Student Registration</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
</head>
<body class="bg-gray-100">
  <div class="max-w-3xl mx-auto my-10 p-8 bg-white rounded shadow">
    <h2 class="text-center text-2xl font-bold text-blue-900 mb-6">KGASC STUDENT REGISTRATION</h2>
    <form action="register.php" method="POST">
      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <label>First Name</label>
          <input type="text" name="firstName" class="form-control" required />
        </div>
        <div>
          <label>Last Name</label>
          <input type="text" name="lastName" class="form-control" required />
        </div>
        <div>
          <label>Roll Number</label>
          <input type="text" name="rollNumber" class="form-control" pattern="[A-Za-z0-9]{8,12}" required />
        </div>
        <div>
          <label>Date of Birth</label>
          <input type="date" name="dob" class="form-control" max="2006-12-31" required />
        </div>
        <div>
          <label>Email</label>
          <input type="email" name="email" class="form-control" required />
        </div>
        <div>
          <label>Phone</label>
          <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" required />
        </div>
        <div class="md:col-span-2">
          <label>Address</label>
          <textarea name="address" class="form-control" rows="2" required></textarea>
        </div>
        <div>
          <label>Department</label>
          <select name="department" class="form-control" required>
            <option value="">Select</option>
            <option>Computer Science</option>
            <option>Mathematics</option>
            <option>Commerce</option>
            <option>Physics</option>
            <option>Chemistry</option>
            <option>Tamil</option>
            <option>English</option>
          </select>
        </div>
        <div>
          <label>Year</label>
          <select name="year" class="form-control" required>
            <option value="">Select</option>
            <option>First Year</option>
            <option>Second Year</option>
            <option>Third Year</option>
          </select>
        </div>
        <div class="md:col-span-2">
          <label>Gender</label><br />
          <div class="form-check form-check-inline">
            <input type="radio" name="gender" value="Male" class="form-check-input" required />
            <label class="form-check-label">Male</label>
          </div>
          <div class="form-check form-check-inline">
            <input type="radio" name="gender" value="Female" class="form-check-input" />
            <label class="form-check-label">Female</label>
          </div>
          <div class="form-check form-check-inline">
            <input type="radio" name="gender" value="Other" class="form-check-input" />
            <label class="form-check-label">Other</label>
          </div>
        </div>
      </div>
      <div class="text-center mt-6">
        <button type="submit" class="btn btn-primary px-5 py-2">Register</button>
      </div>
    </form>
  </div>
</body>
</html>
