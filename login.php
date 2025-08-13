<?php include("includes/header.php"); ?>
<div class="container mt-5">
    <h2>Login</h2>
    <form action="actions/login_user.php" method="POST">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-success" type="submit">Login</button>
    </form>
</div>
<?php include("includes/footer.php"); ?>
