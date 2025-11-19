<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= isset($e) ? htmlspecialchars($e['name']) : 'Событие не найдено' ?> - Tickets.ru</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,500,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= getStylesPath() ?>">
    <style>
        .event-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .event-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .event-image {
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: cover;
        }

        .event-header {
            padding: 40px 60px;
        }

        .event-title {
            font-size: 32px;
            margin-bottom: 40px;
            color: #333;
        }

        .event-type {
            color: #666;
            margin-bottom: 15px;
        }

        .event-details {
            display: flex;
            justify-content: space-between;
        }

        .event-info-column {
            flex: 1;
        }
        
        .event-info-column:last-child {
            text-align: right;
        }
        
        .event-info-column:last-child .info-value {
            text-align: right;
        }
        
        .event-info {
            margin-bottom: 30px;
        }

        .info-label {
            color: #666;
            margin-bottom: 10px;
        }

        .info-value {
            font-size: 22px;
            font-weight: 500;
            color: #333;
        }

        .event-price {
            padding: 30px 0px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid #eee;
        }

        .price-value {
            color: #4a90e2;
            font-size: 24px;
            font-weight: bold;
        }

        .age-rating {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            color: #666;
        }

        .tickets-info {
            color: #666;
        }

        .event-description {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 40px 60px;
            margin-bottom: 30px;
        }

        .description-text {
            font-size: 20px;
            line-height: 1.6;
            color: #333;
            margin-bottom: 20px;
        }

        .buy-button {
            background: #4a90e2;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            min-width: 150px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .tickets-counter {
            color: #666;
            font-size: 14px;
        }

        .map-container {
            width: 100%;
            height: 400px;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        .error-message {
            color: #e74c3c;
            margin-bottom: 20px;
            padding: 20px;
            background-color: #fdf2f2;
            text-align: center;
        }
        
        .sold-out {
            background-color: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <div class="logo-text">T</div>
            </div>
            <nav class="nav-menu">
                <a href="/">Главная</a>
                <a href="/events/">События</a>
            </nav>
        </div>
    </header>

    <div class="event-container">
        <?php if (!empty($message)): ?>
            <div class="error-message">
                <h2><?= htmlspecialchars($message) ?></h2>
                <a href="events" class="btn btn-primary">Вернуться к списку событий</a>
            </div>
        <?php elseif (isset($e) && $e): ?>
            <?php
                $ageRating = $e['age_rating'] . '+';
            ?>
            <div class="event-card">
                <img src="<?= htmlspecialchars(getConfig()->get('host') . '/' . $e['image_path']) ?>" alt="<?= htmlspecialchars($e['name']) ?>" class="event-image">
                
                <div class="event-header">
                    <h1 class="event-title"><?= htmlspecialchars($e['name']) ?></h1>
                    
                    <div class="event-details">
                        <div class="event-info-column">
                            <div class="event-info">
                                <div class="info-value"><?= htmlspecialchars($e['category_name']) ?></div>
                            </div>
                            
                            <div class="event-info">
                                <div class="price-value">₽ <?= number_format($e['price'], 0, '.', ' ') ?></div>
                            </div>
                            
                            <div class="event-info">
                                <div class="info-value"><?= $ageRating ?></div>
                            </div>
                        </div>
                        
                        <div class="event-info-column">
                            <div class="event-info">
                                <div class="info-value"><?= $e['date'] ?></div>
                            </div>
                            
                            <div class="event-info">
                                <div class="info-value"><?= htmlspecialchars($e['location_name']) ?></div>
                                <div class="info-value"><?= htmlspecialchars($e['location_address'] ?? '') ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="event-description">
                <p class="description-text">
                    <?= htmlspecialchars($e['description']) ?>
                </p>

                <div class="event-price">
                    <a href="buyout?id=<?= $e['id'] ?>" class="buy-button">Приобрести билет</a>
                </div>
                
                <div class="tickets-counter">Осталось: <?= $e['ticket_current_count'] ?> билетов</div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>