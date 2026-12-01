-- Demo data (walang totoong personal data). Import AFTER schema.sql.
-- Accounts:
--   admin@ukayukay.test  / Admin@12345
--   buyer@ukayukay.test  / Buyer@12345
USE g5_ukyuky;

INSERT INTO users (full_name,email,password_hash,role,contact_no) VALUES ('Admin User','admin@ukayukay.test','$2y$10$qyBs6E3kQvD1Ox4uruQXouou0LBV1MzfqYqANjllXZdOpFa6S6NIG','admin','09170000000');
INSERT INTO users (full_name,email,password_hash,role,contact_no) VALUES ('Demo Buyer','buyer@ukayukay.test','$2y$10$p9AKZT7GBlZqpb.eElSBQeddWuCufPjUSWwXSZVmqJsGSwBgXCy7K','buyer','09170000000');

INSERT INTO products (item_name,category,price,stock_quantity,size,item_condition,description,image_path,status) VALUES ('Vintage Denim Jacket','Outerwear',650,1,'M','Good','Preloved, cleaned and ready to wear.','/images/item1.jpg','AVAILABLE');
INSERT INTO products (item_name,category,price,stock_quantity,size,item_condition,description,image_path,status) VALUES ('Floral Summer Blouse','Tops',250,1,'S','Like New','Preloved, cleaned and ready to wear.','/images/item2.jpg','AVAILABLE');
INSERT INTO products (item_name,category,price,stock_quantity,size,item_condition,description,image_path,status) VALUES ('High-Waist Mom Jeans','Bottoms',420,1,'L','Good','Preloved, cleaned and ready to wear.','/images/item3.jpg','AVAILABLE');
INSERT INTO products (item_name,category,price,stock_quantity,size,item_condition,description,image_path,status) VALUES ('Leather Crossbody Bag','Bags',780,1,'One Size','Like New','Preloved, cleaned and ready to wear.','/images/item4.jpg','AVAILABLE');
INSERT INTO products (item_name,category,price,stock_quantity,size,item_condition,description,image_path,status) VALUES ('Oversized Graphic Tee','Shirts',180,1,'XL','Fair','Preloved, cleaned and ready to wear.','/images/item5.jpg','AVAILABLE');
INSERT INTO products (item_name,category,price,stock_quantity,size,item_condition,description,image_path,status) VALUES ('Knit Cardigan','Tops',350,1,'M','Like New','Preloved, cleaned and ready to wear.','/images/item6.jpg','AVAILABLE');
INSERT INTO products (item_name,category,price,stock_quantity,size,item_condition,description,image_path,status) VALUES ('Pleated Midi Skirt','Bottoms',300,1,'S','Good','Preloved, cleaned and ready to wear.','/images/item7.jpg','AVAILABLE');
INSERT INTO products (item_name,category,price,stock_quantity,size,item_condition,description,image_path,status) VALUES ('Canvas Tote Bag','Bags',200,1,'One Size','Good','Preloved, cleaned and ready to wear.','/images/item8.jpg','AVAILABLE');
