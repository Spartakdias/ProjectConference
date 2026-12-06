# ConfHub — 20 manual test cases

Run after importing `database/schema.sql`, `database/seed.sql`, and generating demo users.

| # | Test / steps | Expected result |
|---|---|---|
| 1 | Open `index.php` | Upcoming conferences from MySQL appear |
| 2 | Register a new user with valid values | Account is created, redirect to login |
| 3 | Register with an existing email | Error about duplicate email, no duplicate database row |
| 4 | Register with mismatched passwords | Form prevents submission (JS), PHP also rejects |
| 5 | Register with a 7-character password | Client and server validation reject it |
| 6 | Login with correct details | Session created, profile appears |
| 7 | Login with wrong password | Generic error, no login |
| 8 | Edit first name in profile | Updated data saved to MySQL |
| 9 | Search conference by title or filter category | AJAX results change, no full reload |
| 10 | Search for a random impossible title | Clear empty-results message |
| 11 | Use next page on Conferences | Another subset of results appears |
| 12 | Join a conference as student | AJAX success, seats decrement, My tickets updates |
| 13 | Join same conference twice | Second request denied; no double booking |
| 14 | Cancel registration | AJAX success and available seats increment |
| 15 | Access `admin.php` as student | HTTP 403, admin tools unavailable |
| 16 | POST to `admin_delete.php` as student | HTTP 403, nothing deleted |
| 17 | Submit join without valid CSRF token | HTTP 419; database unchanged |
| 18 | Submit capacity 0 from admin form | Input rejected by server |
| 19 | Create/edit/delete a conference as admin | All three actions persist in database |
| 20 | Submit review with rating 6 or empty comment | HTTP 422; no review saved |

## Three edge cases to demonstrate during defense

1. **Wrong password**: PHP uses `password_verify()` and shows a generic error.
2. **Conference is full or already joined**: server returns HTTP 409 and JSON error; database transaction prevents overselling.
3. **Normal user visits admin endpoint**: `require_admin()` responds HTTP 403.

