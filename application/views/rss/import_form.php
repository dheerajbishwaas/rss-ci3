<?php if ($this->session->flashdata('error')): ?>
    <p style="color:red"><?= $this->session->flashdata('error') ?></p>
<?php endif; ?>

<?php if ($this->session->flashdata('success')): ?>
    <p style="color:green"><?= $this->session->flashdata('success') ?></p>
<?php endif; ?>

<form method="post" action="<?php echo base_url('rss/fetch'); ?>">
    <label>RSS Feed URL</label><br>
    <input type="text" name="rss_url" style="width:300px" required><br><br>

    <label>Sort Mode</label><br>
    <select name="sort_mode" required>
        <option value="asc">ASC (Oldest → Newest)</option>
        <option value="desc">DESC (Newest → Oldest)</option>
    </select><br><br>

    <button type="submit">Import Feed</button>
</form>