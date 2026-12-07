-- BiasharaHub sample data
-- Run schema.sql first, then this file.

USE biasharahub_db;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE activity_log;
TRUNCATE TABLE performance_metrics;
TRUNCATE TABLE messages;
TRUNCATE TABLE campaigns;
TRUNCATE TABLE expenses;
TRUNCATE TABLE payments;
TRUNCATE TABLE sale_items;
TRUNCATE TABLE sales;
TRUNCATE TABLE products;
TRUNCATE TABLE suppliers;
TRUNCATE TABLE customers;
TRUNCATE TABLE users;
TRUNCATE TABLE businesses;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO businesses
  (id, name, registration_number, email, phone, address, county, business_type)
VALUES
  (1, 'Nairobi Fresh Mart', 'PVT-ABC12345', 'hello@nairobifresh.co.ke',
   '0712345678', 'Biashara Plaza, Moi Avenue', 'Nairobi', 'Retail');

-- Seed password: Password123!
-- Hash: $2y$12$6kNHBt9YrqmNLwy6nzsE.exNKLwdmEm2y0fA6xLYQXc6az74fTehO
INSERT INTO users
  (id, business_id, name, email, phone, password_hash, role, status)
VALUES
  (1, 1, 'Amina Mwangi', 'admin@biasharahub.co.ke', '0712345678',
   '$2y$12$6kNHBt9YrqmNLwy6nzsE.exNKLwdmEm2y0fA6xLYQXc6az74fTehO', 'admin', 'active'),
  (2, 1, 'David Ochieng', 'owner@biasharahub.co.ke', '0723456789',
   '$2y$12$6kNHBt9YrqmNLwy6nzsE.exNKLwdmEm2y0fA6xLYQXc6az74fTehO', 'owner', 'active'),
  (3, 1, 'Faith Njeri', 'staff@biasharahub.co.ke', '0734567890',
   '$2y$12$6kNHBt9YrqmNLwy6nzsE.exNKLwdmEm2y0fA6xLYQXc6az74fTehO', 'staff', 'active');

INSERT INTO customers
  (id, business_id, name, phone, email, location, customer_type, notes, created_at)
VALUES
  (1, 1, 'Peter Kamau', '0701111111', 'peter@example.com', 'Westlands', 'individual', 'Regular customer', '2026-06-05 09:00:00'),
  (2, 1, 'Mary Wanjiku', '0702222222', 'mary@example.com', 'Kilimani', 'individual', 'Prefers M-Pesa', '2026-06-12 10:30:00'),
  (3, 1, 'Green Basket Cafe', '0703333333', 'orders@greenbasket.co.ke', 'CBD', 'business', 'Bulk buyer', '2026-07-03 11:00:00'),
  (4, 1, 'James Omondi', '0704444444', 'james@example.com', 'Kasarani', 'individual', NULL, '2026-07-18 12:15:00'),
  (5, 1, 'Zuri Guest House', '0705555555', 'procurement@zuri.co.ke', 'Upper Hill', 'business', 'Weekly deliveries', '2026-08-08 08:45:00'),
  (6, 1, 'Esther Akinyi', '0706666666', 'esther@example.com', 'Embakasi', 'individual', NULL, '2026-08-21 15:20:00'),
  (7, 1, 'Nourish Deli', '0707777777', 'hello@nourishdeli.co.ke', 'Parklands', 'business', 'Restaurant account', '2026-09-02 09:10:00'),
  (8, 1, 'Brian Kiptoo', '0708888888', 'brian@example.com', 'Roysambu', 'individual', NULL, '2026-09-14 14:00:00'),
  (9, 1, 'Mama Tendo Kiosk', '0709999999', NULL, 'Kawangware', 'business', 'Cash buyer', '2026-10-01 08:30:00'),
  (10, 1, 'Grace Mutheu', '0710101010', 'grace@example.com', 'South C', 'individual', NULL, '2026-10-11 13:40:00'),
  (11, 1, 'Lakeside Foods Ltd', '0711111222', 'accounts@lakeside.co.ke', 'Industrial Area', 'business', 'Credit account', '2026-11-04 10:05:00'),
  (12, 1, 'Kevin Otieno', '0712121212', 'kevin@example.com', 'Mlolongo', 'individual', NULL, '2026-11-12 16:30:00');

INSERT INTO suppliers
  (id, business_id, name, contact_person, phone, email, location, notes)
VALUES
  (1, 1, 'Fresh Kenya Produce', 'Samuel Mutua', '0721000001', 'sales@freshkenya.co.ke', 'Wakulima Market', 'Daily produce supplier'),
  (2, 1, 'Dairy Valley Ltd', 'Ann Chebet', '0721000002', 'orders@dairyvalley.co.ke', 'Kiambu', 'Milk and yoghurt supplier'),
  (3, 1, 'Nairobi Dry Foods', 'Joseph Mwenda', '0721000003', 'info@nairobidryfoods.co.ke', 'Industrial Area', 'Dry goods wholesaler'),
  (4, 1, 'East Africa Beverages', 'Lucy Wambui', '0721000004', 'trade@eabev.co.ke', 'Nairobi', 'Drinks supplier');

INSERT INTO products
  (id, business_id, supplier_id, name, sku, category, cost_price, selling_price, stock_quantity, reorder_level)
VALUES
  (1, 1, 1, 'Tomatoes 1kg', 'PROD-TOM-1KG', 'Fresh Produce', 70.00, 100.00, 32, 15),
  (2, 1, 1, 'Irish Potatoes 2kg', 'PROD-POT-2KG', 'Fresh Produce', 180.00, 250.00, 18, 10),
  (3, 1, 2, 'Fresh Milk 1L', 'PROD-MILK-1L', 'Dairy', 65.00, 90.00, 8, 12),
  (4, 1, 3, 'Maize Flour 2kg', 'PROD-MF-2KG', 'Dry Foods', 145.00, 210.00, 40, 15),
  (5, 1, 3, 'Sugar 1kg', 'PROD-SUG-1KG', 'Dry Foods', 120.00, 165.00, 26, 10),
  (6, 1, 4, 'Orange Soda 500ml', 'PROD-SOD-500', 'Beverages', 48.00, 70.00, 55, 20);

INSERT INTO sales
  (id, business_id, customer_id, created_by, sale_number, sale_date, subtotal, discount, tax, total, paid_amount, payment_status)
VALUES
  (1,1,1,3,'INV-202606-001','2026-06-03',720,20,112,812,812,'paid'),
  (2,1,3,3,'INV-202606-002','2026-06-18',1450,50,224,1624,1624,'paid'),
  (3,1,2,2,'INV-202607-001','2026-07-04',980,30,152,1102,1102,'paid'),
  (4,1,4,3,'INV-202607-002','2026-07-23',1350,50,208,1508,1508,'paid'),
  (5,1,5,2,'INV-202608-001','2026-08-06',1680,80,256,1856,1856,'paid'),
  (6,1,6,3,'INV-202608-002','2026-08-27',1220,20,192,1392,1392,'paid'),
  (7,1,3,2,'INV-202609-001','2026-09-05',2100,100,320,2320,2320,'paid'),
  (8,1,7,3,'INV-202609-002','2026-09-19',1850,50,288,2088,2088,'paid'),
  (9,1,8,3,'INV-202610-001','2026-10-03',2460,60,384,2784,2784,'paid'),
  (10,1,9,2,'INV-202610-002','2026-10-22',2200,100,336,2436,2436,'paid'),
  (11,1,10,3,'INV-202611-001','2026-11-04',2820,120,432,3132,3132,'paid'),
  (12,1,11,2,'INV-202611-002','2026-11-10',3100,100,480,3480,3480,'paid'),
  (13,1,12,3,'INV-202611-003','2026-11-14',1980,80,304,2204,2204,'paid'),
  (14,1,7,2,'INV-202611-004','2026-11-17',3650,150,560,4060,4060,'paid');

INSERT INTO sale_items
  (business_id, sale_id, product_id, product_name, quantity, unit_price, cost_price, line_total)
VALUES
  (1,1,1,'Tomatoes 1kg',3,100,70,300),(1,1,6,'Orange Soda 500ml',6,70,48,420),
  (1,2,4,'Maize Flour 2kg',5,210,145,1050),(1,2,5,'Sugar 1kg',2,165,120,330),(1,2,3,'Fresh Milk 1L',1,90,65,90),
  (1,3,2,'Irish Potatoes 2kg',2,250,180,500),(1,3,5,'Sugar 1kg',3,165,120,495),
  (1,4,4,'Maize Flour 2kg',4,210,145,840),(1,4,6,'Orange Soda 500ml',7,70,48,490),
  (1,5,3,'Fresh Milk 1L',8,90,65,720),(1,5,2,'Irish Potatoes 2kg',3,250,180,750),(1,5,1,'Tomatoes 1kg',2,100,70,200),
  (1,6,1,'Tomatoes 1kg',5,100,70,500),(1,6,5,'Sugar 1kg',4,165,120,660),
  (1,7,4,'Maize Flour 2kg',6,210,145,1260),(1,7,6,'Orange Soda 500ml',12,70,48,840),
  (1,8,2,'Irish Potatoes 2kg',4,250,180,1000),(1,8,3,'Fresh Milk 1L',9,90,65,810),(1,8,1,'Tomatoes 1kg',1,100,70,100),
  (1,9,4,'Maize Flour 2kg',8,210,145,1680),(1,9,6,'Orange Soda 500ml',11,70,48,770),
  (1,10,5,'Sugar 1kg',8,165,120,1320),(1,10,3,'Fresh Milk 1L',10,90,65,900),
  (1,11,4,'Maize Flour 2kg',8,210,145,1680),(1,11,2,'Irish Potatoes 2kg',4,250,180,1000),(1,11,1,'Tomatoes 1kg',1,100,70,100),
  (1,12,3,'Fresh Milk 1L',12,90,65,1080),(1,12,4,'Maize Flour 2kg',6,210,145,1260),(1,12,6,'Orange Soda 500ml',11,70,48,770),
  (1,13,5,'Sugar 1kg',6,165,120,990),(1,13,1,'Tomatoes 1kg',7,100,70,700),
  (1,14,4,'Maize Flour 2kg',10,210,145,2100),(1,14,2,'Irish Potatoes 2kg',4,250,180,1000),(1,14,6,'Orange Soda 500ml',8,70,48,560);

INSERT INTO payments
  (business_id, sale_id, recorded_by, payer_name, phone, method, amount, reference, status, paid_at)
VALUES
  (1,1,3,'Peter Kamau','0701111111','mpesa',812,'QAZ1234ABC','completed','2026-06-03 10:10:00'),
  (1,2,3,'Green Basket Cafe','0703333333','bank',1624,'BANK-JN0602','completed','2026-06-18 13:20:00'),
  (1,3,2,'Mary Wanjiku','0702222222','mpesa',1102,'QBW2345DEF','completed','2026-07-04 11:30:00'),
  (1,5,2,'Zuri Guest House','0705555555','card',1856,'CARD-778899','completed','2026-08-06 09:45:00'),
  (1,9,3,'James Omondi','0704444444','cash',2784,'CASH-1010','completed','2026-10-03 12:15:00'),
  (1,12,2,'Lakeside Foods Ltd','0711111222','bank',3480,'BANK-NOV112','completed','2026-11-10 14:30:00');

INSERT INTO expenses
  (business_id, recorded_by, category, description, amount, expense_date, payment_method)
VALUES
  (1,2,'Rent','Monthly shop rent',12000,'2026-06-01','bank'),
  (1,2,'Transport','Produce transport',4800,'2026-06-12','cash'),
  (1,2,'Utilities','Electricity and water',3500,'2026-07-08','mpesa'),
  (1,2,'Marketing','Facebook and WhatsApp adverts',4200,'2026-08-10','mpesa'),
  (1,2,'Rent','Monthly shop rent',12000,'2026-09-01','bank'),
  (1,2,'Supplies','Packaging and receipts',2600,'2026-09-15','cash'),
  (1,2,'Utilities','Electricity and water',3900,'2026-10-07','mpesa'),
  (1,2,'Marketing','October campaign',5600,'2026-10-16','mpesa'),
  (1,2,'Rent','Monthly shop rent',12000,'2026-11-01','bank'),
  (1,2,'Transport','November supplier transport',5200,'2026-11-12','mpesa'),
  (1,2,'Utilities','Electricity and water',4100,'2026-11-15','mpesa');

INSERT INTO campaigns
  (business_id, created_by, name, platform, objective, budget, start_date, end_date, reach_count, leads_count, conversions_count, revenue_generated, status)
VALUES
  (1,1,'June Fresh Offers','facebook','Increase weekend sales',3500,'2026-06-10','2026-06-30',12500,95,38,28400,'completed'),
  (1,1,'Back to School Groceries','instagram','Generate bulk orders',5000,'2026-08-01','2026-08-31',18400,120,46,35800,'completed'),
  (1,1,'October Stock-Up','whatsapp','WhatsApp repeat sales',2200,'2026-10-01','2026-10-31',9800,82,33,30200,'completed'),
  (1,1,'Festive Essentials','facebook','Pre-festive awareness',6000,'2026-11-10','2026-11-30',22000,150,52,42000,'active');

INSERT INTO messages
  (business_id, sent_by, recipient_type, recipient_id, recipient_name, recipient_contact, channel, subject, body, status, sent_at)
VALUES
  (1,2,'customer',7,'Nourish Deli','0712345001','email','Weekly delivery reminder','Your grocery delivery is scheduled for Friday.','simulated','2026-11-12 09:00:00'),
  (1,2,'customer',9,'Mama Tendo Kiosk','0709999999','sms',NULL,'Thank you for shopping at Nairobi Fresh Mart.','simulated','2026-11-14 10:30:00'),
  (1,2,'supplier',1,'Fresh Kenya Produce','0721000001','sms',NULL,'Please confirm tomorrow morning delivery.','simulated','2026-11-17 15:00:00');

INSERT INTO performance_metrics
  (business_id, metric_month, total_sales, sales_growth_pct, total_customers, new_customers,
   customer_growth_pct, cost_of_goods, total_expenses, profitability, operational_efficiency_pct, overall_growth_index)
VALUES
  (1,'2026-06-01',2436,0,2,2,100,1528,16800,-15892,689.66,0),
  (1,'2026-07-01',2610,7.14,4,2,100,1636,3500,-2526,134.10,35.71),
  (1,'2026-08-01',3248,24.44,6,2,50,2030,4200,-2982,129.31,24.81),
  (1,'2026-09-01',4408,35.71,8,2,33.33,2821,14600,-13013,331.22,23.01),
  (1,'2026-10-01',5220,18.42,10,2,25,3298,9500,-7578,181.99,14.47),
  (1,'2026-11-01',12876,146.67,12,2,20,7892,21300,-16316,165.42,55.56);