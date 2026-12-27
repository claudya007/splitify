<?php
header('Content-Type: application/json');
require_once 'config/database.php';

$bill_id = 1; // 1 sesi aktif agar langsung seperti tampilan splitify-bill-splitter
$action =$_GET['action'] ?? '';

// Pastikan bill id=1 selalu ada
$check = mysqli_query($conn, "SELECT id FROM bills WHERE id=$bill_id");
if (mysqli_num_rows($check) === 0) {
    mysqli_query($conn, "INSERT INTO bills (id, title, tax_amount, service_amount) VALUES (1, 'Active Bill', 0, 0)");
}

// 1. Ambil semua data
if ($action === 'get_all') {
    $bill = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bills WHERE id=$bill_id"));

    $people = [];
    $res_p = mysqli_query($conn, "SELECT * FROM people WHERE bill_id=$bill_id ORDER BY id ASC");
    while ($p = mysqli_fetch_assoc($res_p)) $people[] =$p;

    $items = [];
    $res_i = mysqli_query($conn, "SELECT * FROM items WHERE bill_id=$bill_id ORDER BY id ASC");
    while ($item = mysqli_fetch_assoc($res_i)) {
        $iid =$item['id'];
        $res_a = mysqli_query($conn, "SELECT person_id FROM item_assignments WHERE item_id=$iid");
        $assigned = [];
        while ($a = mysqli_fetch_assoc($res_a)) $assigned[] = intval($a['person_id']);
        $item['assigned_ids'] =$assigned;
        $items[] =$item;
    }

    echo json_encode(['bill' => $bill, 'people' => $people, 'items' =>$items]);
    exit;
}

// 2. Tambah Orang
if ($action === 'add_person' && $_SERVER['REQUEST_METHOD'] === 'POST') {$data = json_decode(file_get_contents('php://input'), true);
    $name = mysqli_real_escape_string($conn, trim($data['name']));$colors = ['#f97316', '#8b5cf6', '#0ea5e9', '#10b981', '#ec4899', '#eab308'];
    $color = $colors[array_rand($colors)];
    if ($name !== '') {
        mysqli_query($conn, "INSERT INTO people (bill_id, name, color) VALUES ($bill_id, '$name', '$color')");
    }
    echo json_encode(['status' => 'ok']);
    exit;
}

// 3. Hapus Orang
if ($action === 'delete_person') {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM people WHERE id=$id");
    echo json_encode(['status' => 'ok']);
    exit;
}

// 4. Tambah Item
if ($action === 'add_item' &&$_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);$item_name = mysqli_real_escape_string($conn, trim($data['item_name']));
    $price = floatval($data['price']);
    $qty = max(1, intval($data['qty']));
    if ($item_name !== '' &&$price >= 0) {
        mysqli_query($conn, "INSERT INTO items (bill_id, item_name, price, qty) VALUES ($bill_id, '$item_name', '$price', '$qty')");
    }
    echo json_encode(['status' => 'ok']);
    exit;
}

// 5. Hapus Item
if ($action === 'delete_item') {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM items WHERE id=$id");
    echo json_encode(['status' => 'ok']);
    exit;
}

// 6. Toggle Assign Orang ke Item
if ($action === 'toggle_assign' && $_SERVER['REQUEST_METHOD'] === 'POST') {$data = json_decode(file_get_contents('php://input'), true);
    $item_id = intval($data['item_id']);
    $person_id = intval($data['person_id']);

    $exists = mysqli_query($conn, "SELECT id FROM item_assignments WHERE item_id=$item_id AND person_id=$person_id");
    if (mysqli_num_rows($exists) > 0) {
        mysqli_query($conn, "DELETE FROM item_assignments WHERE item_id=$item_id AND person_id=$person_id");
    } else {
        mysqli_query($conn, "INSERT INTO item_assignments (item_id, person_id) VALUES ($item_id,$person_id)");
    }
    echo json_encode(['status' => 'ok']);
    exit;
}
// 7. Update Tax / Service / Discount / Currency / Quick Total
if ($action === 'update_fees' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $tax_percent     = floatval($data['tax_percent'] ?? 0);
    $service_amount  = floatval($data['service_amount'] ?? 0);
    $service_type    = ($data['service_type'] ?? 'flat') === 'percent' ? 'percent' : 'flat';
    $discount_amount = floatval($data['discount_amount'] ?? 0);
    $discount_type   = ($data['discount_type'] ?? 'flat') === 'percent' ? 'percent' : 'flat';
    $currency        = mysqli_real_escape_string($conn, $data['currency'] ?? 'IDR');
    $quick           = floatval($data['quick_total'] ?? 0);

    mysqli_query($conn, "UPDATE bills SET 
        tax_percent='$tax_percent',
        service_amount='$service_amount',
        service_type='$service_type',
        discount_amount='$discount_amount',
        discount_type='$discount_type',
        currency='$currency',
        quick_total='$quick'
        WHERE id=$bill_id");
    echo json_encode(['status' => 'ok']);
    exit;
}

// 8. Reset Semua Data
if ($action === 'reset') {
    mysqli_query($conn, "DELETE FROM people WHERE bill_id=$bill_id");
    mysqli_query($conn, "DELETE FROM items WHERE bill_id=$bill_id");
    mysqli_query($conn, "UPDATE bills SET tax_percent=0, tax_amount=0, service_amount=0, service_type='flat', discount_amount=0, discount_type='flat', currency='IDR', quick_total=0 WHERE id=$bill_id");
    echo json_encode(['status' => 'ok']);
    exit;
}
?>