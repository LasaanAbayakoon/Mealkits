-- Update meals with image URLs
-- Extract clean URLs from Google image search links

-- Rice and curry
UPDATE meals SET image = 'https://kiyago.lk/wp-content/uploads/2024/05/Ricecurry-chicken.png' WHERE name LIKE '%rice%' OR name LIKE '%curry%';

-- Italian pasta  
UPDATE meals SET image = 'https://www.tasteofhome.com/wp-content/uploads/2024/05/Cacio-e-Pepe_EXPS_TOHcom23_273412_P2_MD_04_26_5b.jpg' WHERE name LIKE '%italian pasta%' OR name LIKE '%pasta%';

-- Beef & Broccoli Stir Fry
UPDATE meals SET image = 'https://feelgoodfoodie.net/wp-content/uploads/2023/04/Beef-and-Broccoli-Stir-Fry-TIMG.jpg' WHERE name LIKE '%beef%broccoli%' OR name LIKE '%stir fry%';

-- Teriyaki Chicken Rice Bowl
UPDATE meals SET image = 'https://somuchfoodblog.com/wp-content/uploads/2023/09/chicken-teriyaki-bowls4.jpg' WHERE name LIKE '%teriyaki%' OR name LIKE '%chicken rice bowl%';

-- Creamy Mushroom Pasta
UPDATE meals SET image = 'https://assets.bonappetit.com/photos/5d4ddd602c815a00080f9771/3:2/w_3131,h_2087,c_limit/BA-0919-Creamy-Pasta-Crispy-Mushroom-Playbook.jpg' WHERE name LIKE '%mushroom pasta%' OR name LIKE '%creamy%mushroom%';

-- Garlic Herb Chicken & Potatoes
UPDATE meals SET image = 'http://www.ashgrovecheese.com.au/cdn/shop/articles/garlic-herb-chicken-and-potatoes-feat.jpg?v=1754616797' WHERE name LIKE '%garlic%herb%chicken%' OR name LIKE '%chicken%potatoes%';

-- Lemon Butter Salmon
UPDATE meals SET image = 'https://cdn.apartmenttherapy.info/image/upload/f_jpg,q_auto:eco,c_fill,g_auto,w_1500,ar_4:3/k%252FPhoto%252FRecipes%252F2024-09-5-ingredient-lemon-butter-salmon%252F5-ingredient-lemon-butter-salmon-562' WHERE name LIKE '%lemon%salmon%' OR name LIKE '%butter salmon%';

-- Classic Mac & Cheese
UPDATE meals SET image = 'https://www.southernliving.com/thmb/zuXDonmzZZ5tApTnZLpkua0KmOw=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/Classic-Baked-Macaroni-and-Cheese_3x2_Audit1929-297-7b63e319c8344e689e77b09456b51eab.jpg' WHERE name LIKE '%mac%cheese%' OR name LIKE '%macaroni%';

-- Mediterranean Chicken Couscous
UPDATE meals SET image = 'https://www.themediterraneandish.com/wp-content/uploads/2021/10/chicken-couscous-recipe-9.jpg' WHERE name LIKE '%mediterranean%' OR name LIKE '%couscous%';

-- Spaghetti Bolognese
UPDATE meals SET image = 'https://www.preciouscore.com/wp-content/uploads/2024/06/Spaghetti-Bolognese-Chicken.jpg' WHERE name LIKE '%spaghetti%bolognese%' OR name LIKE '%bolognese%';

-- Alternative: Update by specific meal_id if you know them
-- UPDATE meals SET image = 'URL_HERE' WHERE meal_id = 1;
-- UPDATE meals SET image = 'URL_HERE' WHERE meal_id = 2;
-- etc...