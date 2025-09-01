<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>store</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?=PATH."/public/assets/css/bootstrap.min.css";?>">
    <link rel="stylesheet" href="<?=PATH."/public/assets/css/docs.css";?>"></head>
<body>

    <!-- Bootstrap Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="">MyApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo PATH."/users";?>">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=PATH."/users/create";?>">Create User</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about">About</a>
                    </li>  
                     <li class="nav-item">
                     <a class="nav-link active" aria-current="page" href="<?php echo PATH."/products";?>">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=PATH."/products/create";?>">Create Product</a>
                    </li>

                    <li class="nav-item">
                     <a class="nav-link active" aria-current="page" href="<?php echo PATH."/category";?>">Category</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=PATH."/category/create";?>">Create Category</a>
                    </li>
                    <!-- Add more links as needed -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content of the page -->
    <div class="container mt-4">
        <!-- The content will be rendered here -->
        <!-- <?php echo $content; ?> -->

