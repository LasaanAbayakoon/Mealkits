-- Insert existing data into meal_kits_db

-- Insert users data
INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `is_admin`) VALUES
(1, 'prasad', 'prasad@gmail.com', '$2y$10$hGgZ.wDLRVe/5i4AySJfruNhEp6bXdgxsVT6J3PVYPPYtqmg9u2ZG', 1),
(6, 'Lasaan Abayakoon', 'mouricelasaana@gmail.com', '$2y$10$grAFc.kWPE0L6yVZzqKTZO.Yf/dwTAZRq264XisSWcwGCOib0Hxqu', 1),
(7, 'Achintha De Silva', 'achintha@gmail.com', '$2y$10$weO1pS2kowaY1zIt0XOV7uvek/MHzc8J7DKeUuyrqQ/U/tVXzsP1S', 0),
(8, 'Savindu', 'Savindu@gmail.com', '$2y$10$gAUfOMH1xe7HJ4dt0iRLj.o5aSsR2JD0jhaDhMiwualrDLGP4V0K6', 0),
(9, 'Mavinda De Cruse', 'mavinda@gmail.com', '$2y$10$IZAkx5MPUciPcl..pt6h7eZQ7rHDg3HROkUxsfgVb5RLxj7sdZMAy', 0),
(10, 'Achintha De Silva', 'mouricelasaanapakaya@gmail.com', '$2y$10$mK95F4uotrRK/uDR.06eE.K8RlsxkDVKPW2dgKDrcL/YHN0olRbwO', 0);

-- Insert meals data
INSERT INTO `meals` (`meal_id`, `name`, `description`, `price`, `image`, `quantity`) VALUES
(1, 'Rice and Curry', 'Rice and curry is a staple dish in Sri Lanka', 2500.00, 'images/rice and curry.jpg', 4),
(2, 'Italian Pasta', 'A comforting blend of al dente pasta tossed in a rich tomato sauce', 2499.99, 'images/italianpasta.jpg', 0),
(3, 'Beef & Broccoli Stir Fry', 'Tender beef strips with crisp broccoli in a savory soy-based sauce', 2499.99, 'images\\garlicchiken.jpg', 4),
(4, 'Teriyaki Chicken Rice Bowl', 'Grilled chicken glazed in teriyaki sauce over jasmine rice', 2499.99, 'images\\teriakichiken.jpg', 0),
(5, 'Creamy Mushroom Pasta', 'Fresh pasta tossed in a rich mushroom cream sauce', 2499.99, 'images\\teriakichiken.jpg', 0),
(6, 'Garlic Herb Chicken & Potatoes', 'Juicy chicken breast with roasted baby potatoes and herbs', 2499.99, 'images\\beeffthing.jpg', 5),
(7, 'Lemon Butter Salmon', 'Oven-baked salmon with lemon butter sauce and steamed vegetables', 2499.99, 'images\\lemonbuttersalmon.jpg', 5),
(8, 'Classic Mac & Cheese', 'Creamy cheddar macaroni with a crunchy herb topping', 2499.99, 'images\\macandcheese.jpg', 1),
(9, 'Mediterranean Chicken Couscous', 'Herb-marinated chicken with couscous, olives, and vegetables', 2499.99, 'images\\meditarianchicken.jpg', 5),
(10, 'Spaghetti Bolognese', 'Slow-cooked beef ragu over al dente spaghetti noodles', 2499.99, 'images\\spagete.jpg', 5),
(11, 'Hoppers', 'a traditional Sri Lankan pancake-like dish made from fermented rice flour and coconut milk', 12300.00, 'images\\download.jpg', 14);

-- Insert cart data
INSERT INTO `cart` (`id`, `user_id`, `meal_id`, `quantity`, `added_at`) VALUES
(13, 6, 0, 1, '2025-05-24 08:39:10');

-- Insert orders data
INSERT INTO `orders` (`order_id`, `user_id`, `name`, `email`, `address`, `total`, `created_at`) VALUES
(1, 7, 'Maurice lasaan Abayakoon', 'mouricelasaana@gmail.com', '99/82B OldD.R.9. Road Kandana', 2499.99, '2025-05-24 05:21:32'),
(2, 7, 'Achintha De Silva ', 'achintha@gmail.com', '99/82B OldD.R.9. Road Kandana', 32499.95, '2025-05-25 00:05:33'),
(3, 7, 'Achintha De Silva ', 'achintha@gmail.com', '99/82B OldD.R.9. Road Kandana', 10000.00, '2025-05-25 00:15:03'),
(4, 9, 'Mavinda De Cruse', 'mavinda@gmail.com', '99/82B OldD.R.9. Road Kandana', 12499.95, '2025-05-25 00:19:15'),
(5, 7, 'Maurice lasaan Abayakoon', 'mouricelasaana@gmail.com', '99/82B OldD.R.9. Road Kandana', 2499.99, '2025-05-25 02:18:29'),
(6, 7, 'Achintha De Silva ', 'achintha@gmail.com', '99/82B OldD.R.9. Road Kandana', 496999.98, '2025-05-25 03:05:27');

-- Set AUTO_INCREMENT values to continue from existing data
ALTER TABLE `cart` AUTO_INCREMENT = 29;
ALTER TABLE `meals` AUTO_INCREMENT = 12;
ALTER TABLE `orders` AUTO_INCREMENT = 7;
ALTER TABLE `users` AUTO_INCREMENT = 11;