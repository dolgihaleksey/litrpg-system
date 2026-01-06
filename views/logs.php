<div style="background: #000; color: #0f0; padding: 20px; font-family: 'Courier New', monospace; height: 400px; overflow-y: auto; border-radius: 5px;">
    <?php foreach ($logs as $log): ?>
        <div style="margin-bottom: 5px; border-bottom: 1px solid #333; padding-bottom: 2px;">
            > <?= $log ?>
        </div>
    <?php endforeach; ?>
</div>