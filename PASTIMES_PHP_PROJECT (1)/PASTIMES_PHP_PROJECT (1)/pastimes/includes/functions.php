<?php
/*
 * Helper functions for the Pastimes marketplace.
 * Handles reading/writing JSON data files and common utilities.
 */

require_once __DIR__ . '/config.php';

/* ----------------------- Data helpers ----------------------- */

function load_json($file) {
    if (!file_exists($file)) {
        return [];
    }
    $contents = file_get_contents($file);
    $data = json_decode($contents, true);
    return is_array($data) ? $data : [];
}

function save_json($file, $data) {
    $dir = dirname($file);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

function get_products() {
    return load_json(PRODUCTS_FILE);
}

function get_product($id) {
    foreach (get_products() as $p) {
        if ((string)$p['id'] === (string)$id) {
            return $p;
        }
    }
    return null;
}

function add_product($product) {
    $products = get_products();
    $product['id'] = 'p' . (count($products) + 1) . '-' . substr(md5(uniqid()), 0, 6);
    $product['created_at'] = date('Y-m-d H:i:s');
    $products[] = $product;
    save_json(PRODUCTS_FILE, $products);
    return $product['id'];
}

function get_users() {
    return load_json(USERS_FILE);
}

function find_user_by_email($email) {
    $email = strtolower(trim($email));
    foreach (get_users() as $u) {
        if (strtolower($u['email']) === $email) {
            return $u;
        }
    }
    return null;
}

function register_user($name, $email, $password, $role = 'buyer') {
    $users = get_users();
    if (find_user_by_email($email)) {
        return false;
    }
    $user = [
        'id' => 'u' . (count($users) + 1),
        'name' => $name,
        'email' => strtolower(trim($email)),
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
        'joined' => date('Y-m-d'),
    ];
    $users[] = $user;
    save_json(USERS_FILE, $users);
    return $user;
}

/* ----------------------- Session / Auth ----------------------- */

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!current_user()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function flash($key, $msg = null) {
    if ($msg === null) {
        $val = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $val;
    }
    $_SESSION['flash'][$key] = $msg;
}

/* ----------------------- Cart helpers ----------------------- */

function get_cart() {
    return $_SESSION['cart'] ?? [];
}

function cart_count() {
    return array_sum(array_column(get_cart(), 'qty'));
}

function cart_total() {
    $total = 0;
    foreach (get_cart() as $item) {
        $total += $item['price'] * $item['qty'];
    }
    return $total;
}

function add_to_cart($product_id, $qty = 1) {
    $product = get_product($product_id);
    if (!$product) return false;

    $cart = get_cart();
    if (isset($cart[$product_id])) {
        $cart[$product_id]['qty'] += $qty;
    } else {
        $cart[$product_id] = [
            'id'    => $product['id'],
            'title' => $product['title'],
            'price' => $product['price'],
            'image' => $product['image'],
            'qty'   => $qty,
        ];
    }
    $_SESSION['cart'] = $cart;
    return true;
}

function remove_from_cart($product_id) {
    $cart = get_cart();
    unset($cart[$product_id]);
    $_SESSION['cart'] = $cart;
}

function clear_cart() {
    $_SESSION['cart'] = [];
}

/* ----------------------- Utilities ----------------------- */

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

function format_price($value) {
    return 'R ' . number_format((float)$value, 2, '.', ' ');
}

function active_page($name) {
    $current = basename($_SERVER['PHP_SELF']);
    return $current === $name ? 'active' : '';
}
