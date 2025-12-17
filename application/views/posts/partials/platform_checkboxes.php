<?php foreach ($platforms as $p): ?>
    <?php $checked = in_array($p['id'], $assignedIds) ? 'checked' : ''; ?>
    <label style='display:block;margin-bottom:5px'>
        <input type='checkbox' name='platforms[]' value='<?= $p['id'] ?>' <?= $checked ?>>
        <?= html_escape($p['name']) ?>
    </label>
<?php endforeach; ?>
