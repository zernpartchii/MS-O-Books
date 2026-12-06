# MS-O-Books

# To run the website
# Download and Uncompressed
# 1. Open the project in the VS Code
# 2. Press ( Ctrl+Shift+` ) to open Terminal in VS Code
# 3. Enter this command: php artisan migrate
# 4. Type ( yes ) and press Enter
# 5. Enter this command: php artisan serve
  
# you can now explore the website

# Storefront features
- Anyone can browse, search (title, author, ISBN, keyword), filter, sort and add books to the cart.
- Sign-in is only required at checkout; the guest cart is kept and merged into the account.
- Checkout with Cash on Delivery. GCash / Bank Transfer appear only when enabled in `.env` (see `.env.example`).
- Customer account: orders with tracking and cancellation, profile, password, saved addresses.
- Sell a book: list, edit and remove your own books. Admins manage all orders at `/homepage/orders`.

# After pulling these changes
1. `php artisan migrate` (adds store fields, order items, reviews, addresses and newsletter tables)
2. For "Forgot password" emails in local development, set `MAIL_MAILER=log` in `.env`
3. Run the tests: `php artisan test`
