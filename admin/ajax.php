<?php 
ob_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
$action = $_GET['action'];
include 'admin_class.php';
$crud = new Action();
if($action == 'login'){
	$login = $crud->login();
	if($login)
		echo $login;
}
if($action == 'login2'){
	$login = $crud->login2();
	if($login)
		echo $login;
}
if($action == 'logout'){
	$logout = $crud->logout();
	if($logout)
		echo $logout;
}
if($action == 'logout2'){
	$logout = $crud->logout2();
	if($logout)
		echo $logout;
}
if ($_GET['action'] == 'signup') {
    include 'db_connect.php';

    $firstname = $conn->real_escape_string($_POST['firstname']);
    $middlename = $conn->real_escape_string($_POST['middlename']);
    $lastname = $conn->real_escape_string($_POST['lastname']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $address = $conn->real_escape_string($_POST['address']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['cpass'];

    if ($password !== $confirm_password) {
        echo json_encode(['status' => 'error', 'message' => 'Passwords do not match.']);
        exit;
    }

    $check = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($check && $check->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email already exists.']);
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $insert = $conn->query("INSERT INTO users (firstname, middlename, lastname, contact, address, email, password) VALUES ('$firstname', '$middlename', '$lastname', '$contact', '$address', '$email', '$hashed_password')");

    if ($insert) {
        echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
    }

    exit;
}


if($action == 'save_user'){
	$save = $crud->save_user();
	if($save)
		echo $save;
}

if($action == 'update_user'){
	$save = $crud->update_user();
	if($save)
		echo $save;
}
if($action == 'upload_file'){
	$save = $crud->upload_file();
	if($save)
		echo $save;
	// var_dump($_FILES);
}
if($action == 'remove_file'){
	$delete = $crud->remove_file();
	if($delete)
		echo $delete;
}

if($action == 'save_upload'){
	$save = $crud->save_upload();
	if($save)
		echo $save;
}
if($action == 'delete_file'){
	$delete = $crud->delete_file();
	if($delete)
		echo $delete;
}
if($action == 'delete_user'){
	$save = $crud->delete_user();
	if($save)
		echo $save;
}
if($action == 'delete_cart'){
	$delete = $crud->delete_cart();
	if($delete)
		echo $delete;
}
if($action == 'save_category'){
	$save = $crud->save_category();
	if($save)
		echo $save;
}
if($action == 'delete_category'){
	$delete = $crud->delete_category();
	if($delete)
		echo $delete;
}
if($action == 'save_product'){
	$save = $crud->save_product();
	if($save)
		echo $save;
}
if($action == 'delete_product'){
	$delete = $crud->delete_product();
	if($delete)
		echo $delete;
}
if($action == "add_to_cart"){
	$save = $crud->add_to_cart();
	if($save)
		echo $save;
}
if($action == "update_cart"){
	$save = $crud->update_cart();
	if($save)
		echo $save;
}
if($action == "get_cart_count"){
	$get = $crud->get_cart_count();
	if($get)
		echo $get;
}

if($action == "save_order"){
	$save = $crud->save_order();
	if($save)
		echo $save;
}
if($action == "update_order"){
	$save = $crud->update_order();
	if($save)
		echo $save;
}

if($action == "delete_order"){
	$delsete = $crud->delete_order();
	if($delsete)
		echo $delsete;
}
if ($_GET['action'] == 'cancel_order') {
    include 'db_connect.php';
    $id = $_POST['id'];
    $stmt = $conn->prepare("UPDATE orders SET status = 4 WHERE id = ? AND status = 0");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo 1;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    exit;
}
if($_GET['action'] == 'check_email'){
    $email = $_GET['email'];
    $chk = $conn->query("SELECT id FROM users WHERE email = '$email'");
    echo $chk->num_rows > 0 ? 1 : 0;
    exit;
}


ob_end_flush();
?>
