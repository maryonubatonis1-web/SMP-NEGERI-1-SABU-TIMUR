# TODO List for Login Modification

- [x] Update database.sql to remove email column from users table
- [x] Update login.php to use only username for authentication
- [x] Update register.php to remove email field
- [x] Update populate_database.php to remove email from user inserts and add user 'spenzasatim' with password '2026'
- [x] Update admin/manage_users.php to remove email display
- [x] Update admin/manage_contacts.php if needed (but contact messages use email separately)
- [x] Run setup_database.php to apply schema changes
- [ ] Test login with new username-only system
