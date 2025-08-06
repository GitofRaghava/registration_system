<?php
session_start();
$success = "";
$errors = [];

if($_SERVER('REQUEST_METHOD')==='POST'){
    //collecting data
    $firstname = trim($_POST['first_name']);
    $lastname = trim($_POST['last_name']);
    $username = trim($_POST('username'));
    $pass = trim($_POST['password']);
    $confirmpassword = trim($_POST['confirmpassword']);
    $courses = $_POST['courses'] ?? [];
    $educatiion = $_POST['education'];
    $roles = $_POST['roles'];
    //errors
    if(empty($firstname)) $errors[] = "First name is required";
    if(empty($lastname)) $errors[] = "lastname is required";
    if(empty($username)) $errors[] = "username is required";
    if(empty($pass)) $errors[] = "password is required";
    if($pass != $confirmpassword) $errors[] = "password does not match";
    if(empty($educatiion)) $errors[] = "education is required";
    if(empty($roles)) $errors[] = "roles is required";
    //upload a file

    if(isset($_FILES['profile']) && $_FILES['profile']['error']===0){
        $uploadDir = "uplods/";
        if(!file_exists($uploadDir)){
            mkdir($uploadDir,0777,true); //full read/write/execute permission.
        }

        $filename = basename($_FILES['profile']['name']);
        $tmpname = $_FILES['profile']['tmp_name'];
        $unqname = uniqid("profile_",true) . "." . pathinfo($filename,PATHINFO_EXTENSION);
        $uploadpath = $uploadDir . $unqname;

        if(move_uploaded_file($tmpname,$uploadpath)){
            $profilepic = $uploadpath;
        }else{
            $errors[] = "Failed to upload profile picture";
        }
    }else{
            $errors[] = "profile pic is required";
        }
}
?>