# ShopEase (PHP + MySQL)

## Run it
1. Copy this folder to `C:\xampp\htdocs\shopease`.
2. Start **Apache** and **MySQL** in XAMPP.
3. In `http://localhost/phpmyadmin`, use **Import** to load `database.sql`.
4. Open `http://localhost/shopease/index.html`.

Admin demo login: `abc123@gmail.com` / `12345678`

## Demo order
Add products to the cart, check out (CREATE), sign in under **Admin** (READ), edit an order status (UPDATE),
delete an order (DELETE), send a contact message, and switch dark mode.

## Study guide
| Topic | Where |
|---|---|
| POST form handling | `process_order.php`, `process_contact.php` |
| GET | `checkout.php` (coupon), `edit_order.php` (id) |
| Variables, arrays, loops, functions | `includes/functions.php`, `process_order.php` |
| echo and short echo `<?= ?>` | `includes/layout.php` |
| Server-side validation | `validate_customer()` |
| XSS protection | `post_value()`, `e()` |
| SQL injection protection | prepared statements with `bind_param` |
| Sessions, password hashing | `signin.php`, `require_login()` |
| CSRF token | `edit_order.php`, `delete_order.php` |
| JavaScript and localStorage | `script.js`, `theme.js` |

## Viva questions
- **Why recalculate the total in PHP?** The browser's cart can be edited, so its prices cannot be trusted.
- **Why redirect after placing an order?** So refreshing the page does not save it twice.
- **Where is the cart stored?** In the browser's localStorage until checkout saves the order in MySQL.
