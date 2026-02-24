# TODO: Fix Errors in Trimex Archive Project

## Tasks to Complete
- [x] Update `includes/auth.php` to make `session_start()` conditional
- [x] Include `includes/auth.php` in `includes/header.php`
- [x] Change `require_login()` to `require_login_mysql()` in `public/admin.php`
- [x] Update `has_role()` in `includes/roles.php` to use `current_user()['role']`
- [x] Test the application to ensure no errors remain
