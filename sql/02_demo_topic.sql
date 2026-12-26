-- Пример для MySQL / MariaDB. Сначала выполните php artisan migrate --seed.
USE kirill_english_forum;
SET NAMES utf8mb4;

-- Добавить тему от имени демонстрационного участника, только если её ещё нет.
INSERT INTO topics (user_id, category, title, body, visible, pinned, locked, views, created_at, updated_at)
SELECT u.id, 'vocabulary', 'Когда лучше сказать could вместо can?',
       'Хочу попросить соседа закрыть окно. Чем отличаются Can you close the window? и Could you close the window?',
       1, 0, 0, 0, UTC_TIMESTAMP(), UTC_TIMESTAMP()
FROM users AS u
WHERE u.email = 'anna.volkova@example.com'
  AND NOT EXISTS (
      SELECT 1 FROM topics AS t
      WHERE t.user_id = u.id AND t.title = 'Когда лучше сказать could вместо can?'
  );

SELECT t.id, u.name, t.category, t.title, t.created_at
FROM topics AS t
JOIN users AS u ON u.id = t.user_id
WHERE u.email = 'anna.volkova@example.com' AND t.title = 'Когда лучше сказать could вместо can?';
