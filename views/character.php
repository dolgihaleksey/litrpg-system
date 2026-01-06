<div class="profile-container">
    <!-- Аватар и инфо -->
    <div class="profile-avatar-section">
        <div class="avatar-circle">👤</div>
        <h2><?= $hero['name'] ?></h2>
        <p><?= $hero['class'] ?> <small>[Уровень <?= $hero['level'] ?>]</small></p>
        
        <div class="exp-bar-container">
            <div class="exp-bar-fill" style="width: <?= ($hero['exp'] / $hero['exp_next']) * 100 ?>%;"></div>
        </div>
        <small style="color: #888; display: block; margin-top: 5px;"><?= $hero['exp'] ?> / <?= $hero['exp_next'] ?> XP</small>
    </div>

    <!-- Характеристики -->
    <div class="profile-stats-section">
        <h3>Характеристики</h3>
        <p style="margin-bottom: 15px;">Свободные очки: <strong style="color: var(--system-blue); font-size: 1.2em;"><?= $hero['free_points'] ?></strong></p>
        
        <table class="stat-table">
            <?php foreach ($hero['stats'] as $stat => $val): ?>
            <tr>
                <td><?= $stat ?></td>
                <td class="stat-val"><?= $val ?></td>
                <td style="text-align: right;">
                    <?php if($hero['free_points'] > 0): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="upgrade_stat">
                            <input type="hidden" name="stat" value="<?= $stat ?>">
                            <button type="submit" class="stat-btn">+</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
