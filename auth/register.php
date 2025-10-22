<?php require_once __DIR__ . '/../init.php'; 
if(is_logged_in()) redirect('index.php');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    if($password !== $confirm){
        $_SESSION['flash'] = ['type'=>'danger','msg'=>'Passwords do not match'];
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try{
            $stmt = $pdo->prepare("INSERT INTO users(name,email,password,is_admin) VALUES(?,?,?,0)");
            $stmt->execute([$name,$email,$hash]);
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Registration successful. Please login.'];
            redirect('auth/login.php');
        } catch(PDOException $e){
            $_SESSION['flash'] = ['type'=>'danger','msg'=>'Email already exists'];
        }
    }
}
include __DIR__ . '/../includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Register</h1>
        <form method="post">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="confirm" class="form-control" required>
            </div>
          </div>
          <button class="btn btn-primary mt-3 w-100">Create Account</button>
        </form>
        <p class="mt-3 small">Have an account? <a href="../auth/login.php">Login</a></p>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
