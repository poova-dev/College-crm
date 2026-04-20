<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>KGASC - Student Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
</head>
<body class="bg-gray-100">
  <div class="max-w-md mx-auto mt-20 bg-white p-6 rounded shadow">
    <h2 class="text-xl text-center font-bold text-blue-800 mb-6">KGASC STUDENT LOGIN</h2>
    <form action="login.php" method="POST">
      <div class="mb-4">
        <label>Roll Number</label>
        <input type="text" name="rollNumber" class="form-control" required />
      </div>
      <div class="mb-4">
        <label>Date of Birth</label>
        <input type="date" name="dob" class="form-control" required />
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-primary px-4 py-2">Login</button>
      </div>
    </form>
  </div>
</body>
</html>
