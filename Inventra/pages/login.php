<form method="post">
    <?php csrf() ?>
    <label for="username">Username</label>
    <input class="form-control mb-3" id="username" name="username" required
           autocomplete="username" value="<?= e($old['username'] ?? '') ?>">
    <label for="password">Password</label>
    <input class="form-control mb-4" id="password" type="password" name="password"
           required autocomplete="current-password">
    <button class="btn btn-primary w-100" name="action" value="login">Masuk</button>
</form>
