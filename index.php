<?php
include 'classes/UserRegistration.php';
include 'nav.php';

$registration = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration = new UserRegistration($_POST, $_FILES);
    $registration->validate();
    $registration->save();
    $errors = $registration->getErrors();
    $success = $registration->getSuccess();
    $data = $registration->getData();
} else {
    $errors = [];
    $success = '';
    $data = [
        'first_name'=>'','last_name'=>'','address'=>'','gender'=>'','country'=>'',
        'email'=>'','password'=>'','confirm_password'=>'','skills'=>[],'department'=>'OpenSource'
    ];
}

// Prefill variables
$fname = $data['first_name'];
$lname = $data['last_name'];
$address = $data['address'];
$country = $data['country'];
$gender = $data['gender'];
$skills = $data['skills'];
$email = $data['email'];
$department = $data['department'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Form</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.error-message { color: red; font-size: 0.875rem; margin-top: 0.25rem; }
.form-check-inline .error-message { display: block; margin-top: 0; }
</style>
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow-lg border-0 mx-auto" style="max-width: 600px;">
<div class="card-body">
<h2 class="text-center text-primary mb-4">Registration Form</h2>

<?php if(!empty($success)): ?>
  <div class="alert alert-success text-center"><?php echo $success; ?></div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
  <div class="mb-3">
    <label class="form-label">First Name:</label>
    <input type="text" name="first_name" class="form-control <?php echo !empty($errors['first_name']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($fname); ?>">
    <?php if (!empty($errors['first_name'])): ?><div class="error-message"><?php echo $errors['first_name']; ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Last Name:</label>
    <input type="text" name="last_name" class="form-control <?php echo !empty($errors['last_name']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($lname); ?>">
    <?php if (!empty($errors['last_name'])): ?><div class="error-message"><?php echo $errors['last_name']; ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Address:</label>
    <textarea name="address" class="form-control <?php echo !empty($errors['address']) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($address); ?></textarea>
    <?php if (!empty($errors['address'])): ?><div class="error-message"><?php echo $errors['address']; ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Country:</label>
    <select name="country" class="form-select <?php echo !empty($errors['country']) ? 'is-invalid' : ''; ?>">
      <option value="">Select Country</option>
      <option value="Egypt" <?php if ($country == 'Egypt') echo 'selected'; ?>>Egypt</option>
      <option value="USA" <?php if ($country == 'USA') echo 'selected'; ?>>USA</option>
      <option value="UK" <?php if ($country == 'UK') echo 'selected'; ?>>UK</option>
    </select>
    <?php if (!empty($errors['country'])): ?><div class="error-message"><?php echo $errors['country']; ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label d-block">Gender:</label>
    <?php $gender_class = !empty($errors['gender']) ? 'is-invalid' : ''; ?>
    <div class="form-check form-check-inline">
      <input type="radio" name="gender" value="Male" class="form-check-input <?php echo $gender_class; ?>" <?php if ($gender == 'Male') echo 'checked'; ?>>
      <label class="form-check-label">Male</label>
    </div>
    <div class="form-check form-check-inline">
      <input type="radio" name="gender" value="Female" class="form-check-input <?php echo $gender_class; ?>" <?php if ($gender == 'Female') echo 'checked'; ?>>
      <label class="form-check-label">Female</label>
    </div>
    <?php if (!empty($errors['gender'])): ?><div class="error-message"><?php echo $errors['gender']; ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label d-block">Skills:</label>
    <?php $skillOptions = ['PHP', 'MySQL', 'JavaScript', 'Node.js']; ?>
    <?php foreach($skillOptions as $skill): ?>
      <div class="form-check form-check-inline">
        <input type="checkbox" name="skills[]" value="<?php echo $skill; ?>" class="form-check-input" <?php if(in_array($skill, $skills)) echo 'checked'; ?>>
        <label class="form-check-label"><?php echo $skill; ?></label>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Email:</label>
    <input type="email" name="email" class="form-control <?php echo !empty($errors['email']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email); ?>">
    <?php if (!empty($errors['email'])): ?><div class="error-message"><?php echo $errors['email']; ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Password:</label>
    <input type="password" name="password" class="form-control <?php echo !empty($errors['password']) ? 'is-invalid' : ''; ?>">
    <?php if (!empty($errors['password'])): ?><div class="error-message"><?php echo $errors['password']; ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Confirm Password:</label>
    <input type="password" name="confirm_password" class="form-control <?php echo !empty($errors['confirm_password']) ? 'is-invalid' : ''; ?>">
    <?php if (!empty($errors['confirm_password'])): ?><div class="error-message"><?php echo $errors['confirm_password']; ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Department:</label>
    <input type="text" name="department" value="<?php echo $department; ?>" readonly class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Profile Image:</label>
    <input type="file" name="profile" class="form-control <?php echo !empty($errors['profile']) ? 'is-invalid' : ''; ?>">
    <?php if (!empty($errors['profile'])): ?><div class="error-message"><?php echo $errors['profile']; ?></div><?php endif; ?>
  </div>

  <div class="d-flex justify-content-between">
    <input type="submit" value="Submit" class="btn btn-primary w-50 me-2">
    <input type="reset" value="Reset" class="btn btn-secondary w-50">
  </div>
</form>
</div>
</div>
</div>
</body>
</html>
