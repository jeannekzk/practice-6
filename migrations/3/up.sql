insert into hotels (hotel, cityid, countryid, starts, cost, info) values
('Hotel 1', (select id from cities where city = 'Пекин'), (select id from cities where city = 'Пекин' limit1), 4, 1000, 'Info 1'),
('Hotel 2', (select id from cities where city = 'Нижний Новгород'), (select id from cities where city = 'Нижний Новгород' limit 1), 5, 1500, 'Info 2'),
('Hotel 3', (select id from cities where city = 'Самара'), (select id from cities where city = 'Самара' limit 1), 3, 800, 'Info 3'),
('Hotel 4', (select id from cities where city = 'Шанхай'), (select id from cities where city = 'Шанхай' limit 1), 4, 1200, 'Info 4'),
('Hotel 5', (select id from cities where city = 'Пекин'), (select id from cities where city = 'Пекин' limit 1), 5, 1800, 'Info 5');