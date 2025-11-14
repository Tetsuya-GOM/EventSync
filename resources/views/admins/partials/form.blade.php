<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <div class="input-group">
        <input type="password" name="password" id="admin-password" class="form-control">
        <button class="btn btn-outline-secondary" type="button" id="toggle-admin-password" aria-label="Show password">
            <i class="bi bi-eye"></i>
        </button>
    </div>
    @if($admin->exists)
        <small class="text-muted">Leave blank to keep current password.</small>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <div class="input-group">
        <input type="password" name="password_confirmation" id="admin-password-confirm" class="form-control">
        <button class="btn btn-outline-secondary" type="button" id="toggle-admin-password-confirm" aria-label="Show password">
            <i class="bi bi-eye"></i>
        </button>
    </div>
</div>

<script>
  (function(){
    function wireToggle(inputId, btnId){
      const input = document.getElementById(inputId);
      const btn = document.getElementById(btnId);
      const icon = btn ? btn.querySelector('i') : null;
      if(!input || !btn) return;
      btn.addEventListener('click', function(){
        const isPwd = input.getAttribute('type') === 'password';
        input.setAttribute('type', isPwd ? 'text' : 'password');
        if(icon){
          icon.classList.toggle('bi-eye', !isPwd);
          icon.classList.toggle('bi-eye-slash', isPwd);
        }
        btn.setAttribute('aria-label', isPwd ? 'Hide password' : 'Show password');
      });
    }
    wireToggle('admin-password','toggle-admin-password');
    wireToggle('admin-password-confirm','toggle-admin-password-confirm');
  })();
</script>
