SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

USE abelo;

INSERT INTO categories (name, description)
VALUES ('PHP', 'Everything about PHP programming language'),
       ('MySQL', 'Databases and optimisation'),
       ('Frontend', 'HTML, CSS, Javascript');

INSERT INTO posts (title, description, content, image, views, published_at)
VALUES ('Первая статья про PHP', 'Краткое описание...', 'Полный текст статьи...', 'post1.jpg', 15,
        '2026-08-01 10:00:00'),
       ('Оптимизация MySQL', 'Краткое описание...', 'Полный текст...', 'post2.jpg', 42, '2026-08-05 14:30:00'),
       ('Современный CSS', 'Краткое описание...', 'Полный текст...', 'post3.jpg', 8, '2026-08-10 09:15:00');

INSERT INTO post_category (post_id, category_id)
VALUES (1, 1),
       (2, 2),
       (3, 3),
       (1, 2);
