<div class="map-container">
    <div class="location-icon">🏰</div>
    <h2><?= $location ?></h2>
    <p style="font-style: italic; color: #7f8c8d;"><?= $description ?></p>
    
    <form method="post" action="index.php">
        <input type="hidden" name="action" value="move">
        <div class="map-controls">
            <div class="map-spacer"></div>
            <button type="submit" name="direction" value="north" class="map-btn">Север</button>
            <div class="map-spacer"></div>
            
            <button type="submit" name="direction" value="west" class="map-btn">Запад</button>
            <div class="map-spacer">📍</div>
            <button type="submit" name="direction" value="east" class="map-btn">Восток</button>
            
            <div class="map-spacer"></div>
            <button type="submit" name="direction" value="south" class="map-btn">Юг</button>
            <div class="map-spacer"></div>
        </div>
    </form>
</div>