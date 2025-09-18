<?php 
$user = $pass = $mail = $dob = $sex = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user   = $_POST["username"]; 
    $pass   = $_POST["password"]; 
    $mail   = $_POST["email"]; 
    $dob    = $_POST["date"]; 
    $sex    = $_POST["gender"]; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<section class="h-100 h-custom" style="background-color: #8fc4b7;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-8 col-xl-6">
        <div class="card rounded-3">
          <div class="card-body p-4 p-md-5">
            <h3 class="mb-4 pb-2 pb-md-0 mb-md-5 px-md-2">Registration Info</h3>

            <form class="px-md-2" method="POST">

              <div class="form-outline mb-4">
                <input type="text" id="usernameField" class="form-control" name="username" required />
                <label class="form-label" for="usernameField">Name</label>
              </div>

              <div class="form-outline mb-4">
                <input type="password" id="passwordField" class="form-control" name="password" required />
                <label class="form-label" for="passwordField">Password</label>
              </div>

              <div class="form-outline mb-4">
                <input type="email" id="emailField" class="form-control" name="email" required />
                <label class="form-label" for="emailField">Email</label>
              </div>

              <div class="row">
                <div class="col-md-6 mb-4">
                  <div class="form-outline datepicker">
                    <input type="date" class="form-control" id="dateField" name="date" required/>
                    <label for="dateField" class="form-label">Select a date</label>
                  </div>
                </div>

                <div class="col-md-6 mb-4">
                  <select class="form-select" name="gender" required>
                    <option value="" selected disabled>Choose Gender</option>
                    <option value="female">Female</option>
                    <option value="male">Male</option>
                    <option value="other">Other</option>
                  </select>
                </div>
              </div>

              <button type="submit" class="btn btn-success btn-lg mb-1">Submit</button>
            </form>

            <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
              <hr>
              <h4 class="mt-3">Your Data:</h4>
              <p><strong>Name:</strong> <?= htmlspecialchars($user) ?></p>
              <p><strong>Password:</strong> <?= htmlspecialchars($pass) ?></p>
              <p><strong>Email:</strong> <?= htmlspecialchars($mail) ?></p>
              <p><strong>Date:</strong> <?= htmlspecialchars($dob) ?></p>
              <p><strong>Gender:</strong> <?= htmlspecialchars($sex) ?></p>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>
