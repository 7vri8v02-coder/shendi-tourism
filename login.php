<?php
session_start();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple hardcoded check for demo
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['loggedin'] = true;
        header("location: index.php");
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>
<?php include 'includes/header.php'; ?>

<section class="section container">
    <div style="max-width: 400px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <h2 class="section-title" style="font-size: 2rem; margin-bottom: 30px;">تسجيل الدخول</h2>
        
        <?php if($error): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            <div>
                <label for="username" style="display: block; margin-bottom: 8px; font-weight: bold; color: var(--secondary-color);">اسم المستخدم</label>
                <input type="text" id="username" name="username" required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; transition: border-color 0.3s;">
            </div>
            
            <div>
                <label for="password" style="display: block; margin-bottom: 8px; font-weight: bold; color: var(--secondary-color);">كلمة المرور</label>
                <input type="password" id="password" name="password" required
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 12px; font-size: 1.1rem; margin-top: 10px; cursor: pointer;">دخول</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
