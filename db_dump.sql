DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS event;
DROP TABLE IF EXISTS category;

CREATE TABLE category (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

CREATE TABLE event (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    age_rating INTEGER,
    category_id INTEGER REFERENCES category(id),
    date TIMESTAMP,
    location_name VARCHAR(255),
    location_address VARCHAR(255),
    price INTEGER,
    ticket_initial_count INTEGER,
    ticket_current_count INTEGER,
    image_path VARCHAR(255)
);

CREATE TABLE transactions (
    id SERIAL PRIMARY KEY,
    event_id INTEGER REFERENCES event(id),
    email VARCHAR(255) NOT NULL
);

INSERT INTO category (name) VALUES 
    ('Concert'),
    ('Theater'),
    ('Exhibition'),
    ('Sports'),
    ('Conference');

INSERT INTO event (name, description, age_rating, category_id, date, location_name, location_address, price, ticket_initial_count, ticket_current_count, image_path) VALUES
    ('Концерт Классической Музыки', 'Насладитесь великолепным исполнением классических произведений в исполнении симфонического оркестра.', 0, 1, '2025-10-30 19:00:00', 'Филармония', 'ул. Пушкина 45, Москва', 2500, 200, 200, 'static/images/classic_concert.jpg'),
    ('Рок-фестиваль "Осенний Гром"', 'Грандиозный фестиваль с участием лучших рок-групп страны. Живой звук и незабываемая атмосфера!', 16, 1, '2025-10-31 18:00:00', 'Стадион "Энергия"', 'Проспект Ленина 78, Санкт-Петербург', 3500, 5000, 5000, 'static/images/rock_fest.jpg'),
    ('Премьера: "Вишнёвый сад"', 'Новая постановка классической пьесы А.П. Чехова от известного режиссера Ивана Петрова.', 12, 2, '2025-11-01 18:30:00', 'Драматический театр', 'ул. Театральная 12, Москва', 1800, 350, 350, 'static/images/cherry_orchard.jpg'),
    ('Выставка современного искусства', 'Экспозиция работ молодых художников, представляющих новые течения в современном искусстве.', 6, 3, '2025-11-02 10:00:00', 'Галерея "Новое время"', 'Кутузовский проспект 32, Москва', 800, 1000, 1000, 'static/images/modern_art.jpg'),
    ('Чемпионат по футболу: Финал', 'Решающий матч сезона между командами "Динамо" и "Спартак". Не пропустите захватывающую игру!', 0, 4, '2025-11-03 16:00:00', 'Стадион "Лужники"', 'Лужнецкая набережная 24, Москва', 1500, 45000, 45000, 'static/images/football_final.jpg'),
    ('Конференция по IT-технологиям', 'Ежегодная конференция, посвященная инновациям в сфере информационных технологий и искусственном интеллекта.', 18, 5, '2025-11-04 09:00:00', 'Технопарк "Сколково"', 'Инновационный центр Сколково, Москва', 5000, 500, 500, 'static/images/it_conf.jpg'),
    ('Балет "Лебединое озеро"', 'Классический балет П.И. Чайковского в исполнении труппы Большого театра. Великолепные декорации и костюмы.', 6, 2, '2025-11-05 19:00:00', 'Большой театр', 'Театральная площадь 1, Москва', 4000, 800, 800, 'static/images/swan_lake.jpg'),
    ('Джазовый вечер', 'Выступление известного джазового квинтета под руководством Алексея Смирнова. Импровизации на классические темы.', 12, 1, '2025-11-06 20:00:00', 'Джаз-клуб "Синяя птица"', 'ул. Арбат 38, Москва', 1200, 150, 150, 'static/images/jazz_evening.jpg');
