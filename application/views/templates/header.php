<!DOCTYPE html>
<html>
<head>
    <title>RSS Social Scheduler</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        var BASE_URL = '<?php echo base_url(); ?>';
    </script>
</head>
<body>
<header>
    <h1>RSS Social Media Scheduler</h1>
    <nav class="nav-buttons">
        <a href="<?php echo base_url('posts'); ?>" class="btn">Posts</a>
        <a href="<?php echo base_url('dashboard'); ?>" class="btn">Social Media</a>
        <a href="<?php echo base_url('rss/import'); ?>" class="btn">Import Posts</a>
    </nav>
</header>
<main>
