PASTIMES - Vintage Clothing Marketplace
========================================

A web prototype built with PHP, HTML, CSS and JavaScript.



INSIDE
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



HOW IT WORKS
------------
- User accounts and listings are stored in JSON files inside data/.
  This keeps the prototype portable - no database needed.
- Passwords are hashed with PHP's password_hash() function.
- Sessions handle login state and the shopping cart.
- All input is escaped before being shown on the page.



NOTES
-----
- This is a learning prototype. Payment, shipping and image upload
  are mocked or simplified.
- For production use you would replace JSON storage with MySQL,
  add CSRF tokens, server-side image upload, and a payment gateway.
- Product photographs are loaded from Unsplash for the prototype.




