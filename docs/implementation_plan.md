# User Accounts Table Issue

## Goal Description
The user reports that users are not appearing in the `useraccounts` table. The current codebase uses a `users` table (migration `0001_01_01_000000_create_users_table.php`) and the `User` model points to this table. The `UserController@index` fetches users from the `users` table and the view displays them. There is no `useraccounts` table or model defined.

## User Review Required
> [!IMPORTANT]
> Clarify the intended database schema:
> - Should the existing `users` table be renamed to `useraccounts`?
> - Or should a new `useraccounts` table be created and used alongside the existing `users` table?
> - If a new table is needed, should it have the same columns as `users`?
> - Update the model (`User` or new model) and controller accordingly.

## Open Questions
> [!WARNING]
> - Which table name do you want to use for storing user accounts?
> - Do you need to preserve existing data in the `users` table?
> - Should the `User` model be modified (`protected $table = 'useraccounts'`) or a new `UserAccount` model created?

## Proposed Changes
---
### Migration Adjustments
- **Option A:** Create a migration to rename `users` table to `useraccounts`.
- **Option B:** Create a new migration `create_useraccounts_table.php` mirroring the structure of `users`.

### Model Adjustments
- Update `app/Models/User.php` to set `$table = 'useraccounts'` if using Option A.
- Or create `app/Models/UserAccount.php` with appropriate fillable/hidden attributes for Option B.

### Controller Adjustments
- Modify `UserController` to use the correct model (`User` or `UserAccount`).
- Ensure routes continue to work.

### View Adjustments
- No changes needed if controller passes `$users` correctly.

---
## Verification Plan
### Automated Tests
- Run `php artisan migrate:fresh --seed` and verify the expected table exists.
- Use tinker or a simple route to dump users from the new table.

### Manual Verification
- Visit `/users` page and confirm users are listed.
- Check the database to see records in the `useraccounts` table.
