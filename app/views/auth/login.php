<h1 class="text-center mb-4">Login</h1>
<form action="/auth/login" method="POST">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary">Login</button>
</form>
<div class="text-center mt-3">
    <a href="/auth/register">Don't have an account? Register here.</a>
</div>
