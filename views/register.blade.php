<?php require __DIR__ . '/partials/head.blade.php'; ?>
<main class="container"><div class="card"><h2>Register</h2>
<form method="post" action="/api/register">
  <div><input name="email" placeholder="email" required></div>
  <div style="margin-top:.5rem"><input name="password" type="password" placeholder="password" required></div>
  <div style="margin-top:.5rem"><input name="name" placeholder="display name"></div>
  <div style="margin-top:.6rem"><button>Register</button></div>
</form></div></main>
<?php require __DIR__ . '/partials/foot.blade.php'; ?>
