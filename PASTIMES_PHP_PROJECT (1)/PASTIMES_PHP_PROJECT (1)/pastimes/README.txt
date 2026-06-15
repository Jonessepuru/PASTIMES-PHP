PASTIMES - Vintage Clothing Marketplace
========================================

A web prototype built with PHP, HTML, CSS and JavaScript.
Created for WEDE6021 - Web Development.


WHAT'S INSIDE
-------------
- index.php          Home page with hero, featured items, philosophy
- shop.php           Browse all listings with filters and search
- product.php        Single product detail page
- cart.php           Shopping cart with checkout
- login.php          Member sign-in
- register.php       Create a new account (buyer or seller)
- logout.php         End the session
- dashboard.php      Account overview and order history
- sell.php           List a new vintage piece for sale
- about.php          Story, philosophy and metrics
- contact.php        Contact form with validation

  includes/          Shared header, footer, config and helpers
  assets/css/        Separated stylesheet (style.css)
  assets/js/         Client-side scripts (script.js)
  data/              JSON files for products, users, orders


HOW TO RUN
----------
You need PHP 7.4 or newer installed.

OPTION 1 - Built-in PHP server (easiest):

    cd pastimes-php-final
    php -S localhost:8000

  Open http://localhost:8000 in your browser.

OPTION 2 - XAMPP / WAMP / MAMP / Laragon:

  1. Copy this folder into your web root
     (htdocs/ for XAMPP, www/ for WAMP).
  2. Start Apache.
  3. Visit http://localhost/pastimes-php-final/

OPTION 3 - Any PHP host:
  Upload the folder via FTP. Make sure the 'data/' directory
  is writable so new accounts and listings can be saved.


HOW IT WORKS
------------
- User accounts and listings are stored in JSON files inside data/.
  This keeps the prototype portable - no database needed.
- Passwords are hashed with PHP's password_hash() function.
- Sessions handle login state and the shopping cart.
- All input is escaped before being shown on the page.


TRY THESE FLOWS
---------------
1. Create an account (Register), then log in.
2. Browse the shop, add a few items to your cart.
3. Open the cart and check out (no real payment is taken).
4. As a registered user, click Sell and list a new item.
5. Refresh the shop and confirm your new listing is visible.


NOTES
-----
- This is a learning prototype. Payment, shipping and image upload
  are mocked or simplified.
- For production use you would replace JSON storage with MySQL,
  add CSRF tokens, server-side image upload, and a payment gateway.
- Product photographs are loaded from Unsplash for the prototype.


FILES YOU CAN EDIT
------------------
- data/products.json    Edit or add product listings.
- assets/css/style.css  All colours, type and spacing.
- assets/js/script.js   Front-end behaviour.
- includes/config.php   Site name, tagline, email.


Have fun.
