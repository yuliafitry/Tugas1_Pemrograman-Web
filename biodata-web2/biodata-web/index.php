<?php
session_start();
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container mt-4">
    <div class="row">

        <!-- SIDEBAR: 3 grid -->
        <div class="col-md-3">
            <?php include 'sidebar.php'; ?>
        </div>

        <!-- MAIN CONTENT: 9 grid (halaman dinamis) -->
        <div class="col-md-9">
            <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            $allowed_pages = ['home', 'about', 'contact'];

            if (in_array($page, $allowed_pages)) {
                include 'pages/' . $page . '.php';
            } else {
                include 'pages/home.php';
            }
            ?>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
