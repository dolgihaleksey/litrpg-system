<h2>Рюкзак <small>(Золото: <?= $gold ?> 💰)</small></h2>

<div class="inventory-grid">
    <?php foreach ($items as $item): ?>
    <div class="item-card">
        <div class="item-icon">
            <?php 
                echo match($item['type']) {
                    'weapon' => '⚔️',
                    'potion' => '🧪',
                    default => '📦'
                }; 
            ?>
        </div>
        <span class="item-name"><?= $item['name'] ?></span>
        <span class="item-type"><?= $item['type'] ?></span>
    </div>
    <?php endforeach; ?>
    
    <!-- Пустые слоты -->
    <?php for($i=0; $i<5; $i++): ?>
    <div class="empty-slot">
        Пусто
    </div>
    <?php endfor; ?>
</div>