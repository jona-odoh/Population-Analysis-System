<?php require_once __DIR__ . '/../init.php'; 
if(is_logged_in()) redirect('index.php');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id,name,email,password,is_admin FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if($user && password_verify($password, $user['password'])){
        unset($user['password']);
        $_SESSION['user'] = $user;
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Welcome back!'];
        redirect('index.php');
    } else {
        $_SESSION['flash'] = ['type'=>'danger','msg'=>'Invalid credentials'];
    }
}
include __DIR__ . '/../includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Login</h1>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
        <p class="mt-3 small">No account? <a href="../auth/register.php">Register</a></p>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
