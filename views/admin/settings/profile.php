<div class="adm-page-header">
  <div>
    <h1>Admin Profile &amp; Security</h1>
    <p>Update your administrator account name, email, and password.</p>
  </div>
</div>

<div class="adm-card" style="max-width:680px;">
  <form method="post">
    <?= Csrf::field() ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Username / Full Name *</label>
        <input class="form-control" type="text" name="name" value="<?= Helper::e($user['name'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Email Address *</label>
        <input class="form-control" type="email" name="email" value="<?= Helper::e($user['email'] ?? '') ?>" required>
      </div>
      <div class="form-group full">
        <label>New Password (leave blank to keep current)</label>
        <input class="form-control" type="password" name="new_password" minlength="6" placeholder="Min 6 characters">
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Update Profile</button>
  </form>
</div>
