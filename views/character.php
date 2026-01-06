<div style="display: flex; gap: 20px;">
    <!-- Аватар и инфо -->
    <div style="flex: 1; text-align: center; border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
        <div style="width: 100px; height: 100px; background: #ddd; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 40px;">👤</div>
        <h2><?= $hero['name'] ?></h2>
        <p>Уровень: <strong><?= $hero['level'] ?></strong></p>
        
        <div style="background: #eee; height: 10px; border-radius: 5px; overflow: hidden; margin-top: 10px;">
            <div style="background: #3498db; width: <?= ($hero['exp'] / $hero['exp_next']) * 100 ?>%; height: 100%;"></div>
        </div>
        <small><?= $hero['exp'] ?> / <?= $hero['exp_next'] ?> XP</small>
    </div>

    <!-- Характеристики -->
    <div style="flex: 2; border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
        <h3>Характеристики</h3>
        <p>Свободные очки: <strong style="color: #e67e22;"><?= $hero['free_points'] ?></strong></p>
        
        <table style="width: 100%;">
            <?php foreach ($hero['stats'] as $stat => $val): ?>
            <tr>
                <td style="padding: 5px;"><?= $stat ?></td>
                <td style="padding: 5px; font-weight: bold;"><?= $val ?></td>
                <td style="padding: 5px;">
                    <?php if($hero['free_points'] > 0): ?>
                        <button style="background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer;">+</button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>