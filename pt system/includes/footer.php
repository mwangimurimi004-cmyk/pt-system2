    <script src="<?php echo url('assets/js/main.js'); ?>"></script>
    <?php if (isset($extraScripts)): ?>
        <?php foreach ($extraScripts as $script): ?>
        <script src="<?php echo url($script); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
