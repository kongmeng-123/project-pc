<?php include 'header.php'; 
$page_name = str_replace('_', ' ', '${page}');
?>
<div class="top-bar">
    <div class="page-title">
        <i class="fas fa-search"></i>
        <div><h1><?php echo ucwords($page_name); ?></h1></div>
    </div>
</div>
<div class="content-area">
    <h3><?php echo ucwords($page_name); ?></h3>
    <p>Search functionality coming soon...</p>
</div>
<?php include 'footer.php'; ?>
