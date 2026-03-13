-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Авг 27 2025 г., 22:39
-- Версия сервера: 5.7.39-log
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `ZFIT`
--

-- --------------------------------------------------------

--
-- Структура таблицы `club_cards`
--

CREATE TABLE `club_cards` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `access` varchar(100) NOT NULL,
  `type` varchar(100) NOT NULL,
  `duration_days` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `club_cards`
--

INSERT INTO `club_cards` (`id`, `name`, `access`, `type`, `duration_days`) VALUES
(1, 'Smart', 'Light', 'Daily', 91),
(2, 'Smart', 'Light', 'Daily', 180),
(3, 'Smart', 'Light', 'Daily', 365),
(4, 'Smart', 'Light', 'Daily', 450),
(5, 'Neo', 'Full', 'Daily', 90),
(6, 'Neo', 'Full', 'Daily', 180),
(7, 'Neo', 'Full', 'Daily', 365),
(8, 'Neo', 'Full', 'Daily', 450),
(9, 'Black', 'Full', 'Daily', 180),
(10, 'Black', 'Full', 'Individual', 180),
(11, 'Black', 'Full', 'Daily', 180),
(12, 'Black', 'Full', 'Individual', 180),
(13, 'Black', 'Full', 'Daily', 365),
(14, 'Black', 'Full', 'Individual', 365),
(15, 'Black', 'Full', 'Individual', 450);

-- --------------------------------------------------------

--
-- Структура таблицы `sold_cards`
--

CREATE TABLE `sold_cards` (
  `id` int(11) NOT NULL,
  `sale_date` date NOT NULL,
  `card_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `sold_cards`
--

INSERT INTO `sold_cards` (`id`, `sale_date`, `card_id`, `user_id`) VALUES
(35, '2025-08-27', 1, 21);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `full_name` varchar(255) NOT NULL,
  `birth_date` date NOT NULL,
  `gender` varchar(100) NOT NULL,
  `card_type` varchar(100) DEFAULT NULL,
  `card_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `full_name`, `birth_date`, `gender`, `card_type`, `card_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$xXrBMa9Ghis22k9MYY78BunU4B0IshCTcZV7zy.4i/ARCoJAx1SNK', 'admin', 'Admin User', '2001-02-01', 'Male', NULL, NULL, '2025-04-19 05:42:06', '2025-04-19 06:21:36'),
(19, 'twoz', '$2y$10$/9LDrjUY4VjxgzsR.iWqU.jlk4mhU.Yh9PUrYFxfwfvixnflV0DWm', 'user', 'Зуев Захар Владимирович', '2006-02-12', 'Male', 'Individual', 'Black', '2025-04-19 06:15:52', '2025-04-19 06:21:59'),
(20, 'test', '$2y$10$.HMxqIPoGuXrE.CJRWt4hej5FBLMTKyMlLQGStjb9UzHstKqcQZA.', 'user', 'Тестов Тест Тестович', '2025-04-19', 'Male', 'Individual', 'Black', '2025-04-19 06:18:21', '2025-08-27 17:19:18'),
(21, 'twozziey', '$2y$10$IeaPP1bRk.dF/s5pwfdgxOCinop4ddeLnKnbkM33fvygZqD7BfcCC', 'user', 'Zakhar Zuev', '2006-02-12', 'Male', 'Daily', 'Smart', '2025-08-27 17:47:17', '2025-08-27 18:40:44');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `club_cards`
--
ALTER TABLE `club_cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`),
  ADD KEY `name` (`name`);

--
-- Индексы таблицы `sold_cards`
--
ALTER TABLE `sold_cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `card_id` (`card_id`),
  ADD KEY `sold_cards_ibfk_2_cascade` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `card_type` (`card_type`),
  ADD KEY `card_name` (`card_name`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `club_cards`
--
ALTER TABLE `club_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `sold_cards`
--
ALTER TABLE `sold_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `sold_cards`
--
ALTER TABLE `sold_cards`
  ADD CONSTRAINT `sold_cards_ibfk_1` FOREIGN KEY (`card_id`) REFERENCES `club_cards` (`id`),
  ADD CONSTRAINT `sold_cards_ibfk_2_cascade` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
