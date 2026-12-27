<?php
require_once 'config/database.php';

// 1. Buat Tagihan Baru
if (isset($_POST['create_bill'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $tax = floatval($_POST['tax_percent']);
    $service = floatval($_POST['service_percent']);
    
    $query = "INSERT INTO bills (title, tax_percent, service_percent) VALUES ('$title', '$tax', '$service')";
    if (mysqli_query($conn, $query)) {
        $bill_id = mysqli_insert_id($conn);
        header("Location: detail.php?id=$bill_id");
        exit;
    }
}

// 2. Hapus Tagihan
if (isset($_GET['delete_bill'])) {
    $id = intval($_GET['delete_bill']);
    mysqli_query($conn, "DELETE FROM bills WHERE id=$id");
    header("Location: index.php");
    exit;
}

// 3. Tambah Orang
if (isset($_POST['add_person'])) {
    $bill_id = intval($_POST['bill_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    mysqli_query($conn, "INSERT INTO people (bill_id, name) VALUES ('$bill_id', '$name')");
    header("Location: detail.php?id=$bill_id");
    exit;
}

// 4. Hapus Orang
if (isset($_GET['delete_person']) && isset($_GET['bill_id'])) {
    $person_id = intval($_GET['delete_person']);
    $bill_id = intval($_GET['bill_id']);
    mysqli_query($conn, "DELETE FROM people WHERE id=$person_id");
    header("Location: detail.php?id=$bill_id");
    exit;
}

// 5. Tambah Item & Pembagian Orang
if (isset($_POST['add_item'])) {
    $bill_id = intval($_POST['bill_id']);
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $price = floatval($_POST['price']);
    $qty = intval($_POST['qty']);
    $assigned_people = isset($_POST['people']) ? $_POST['people'] : [];

    $query = "INSERT INTO items (bill_id, item_name, price, qty) VALUES ('$bill_id', '$item_name', '$price', '$qty')";
    if (mysqli_query($conn, $query)) {
        $item_id = mysqli_insert_id($conn);
        foreach ($assigned_people as $person_id) {
            $pid = intval($person_id);
            mysqli_query($conn, "INSERT INTO item_assignments (item_id, person_id) VALUES ('$item_id', '$pid')");
        }
    }
    header("Location: detail.php?id=$bill_id");
    exit;
}

// 6. Hapus Item
if (isset($_GET['delete_item']) && isset($_GET['bill_id'])) {
    $item_id = intval($_GET['delete_item']);
    $bill_id = intval($_GET['bill_id']);
    mysqli_query($conn, "DELETE FROM items WHERE id=$item_id");
    header("Location: detail.php?id=$bill_id");
    exit;
}
?>