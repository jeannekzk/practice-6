insert into cities (city, countryid) 
    values  ('Нижний Новгород', (select id from countries where country = 'Россия')),
            ('Самара', (select id from countries where country = 'Россия')),
            ('Пекин', (select id from countries where country = 'Китай')),
            ('Шанхай', (select id from countries where country = 'Китай')),
            ('Тайбэй', (select id from countries where country = 'Китай')),
            ('Токио', (select id from countries where country = 'Япония')),
            ('Осака', (select id from countries where country = 'Япония')),
            ('Канкун', (select id from countries where country = 'Малайзия')),
            ('Маями', (select id from countries where country = 'Малайзия')),
            ('Астана', (select id from countries where country = 'Казахстан')),
            ('Алматы', (select id from countries where country = 'Казахстан')),
            ('Пхукет', (select id from countries where country = 'Таиланд')),
            ('Бангкок', (select id from countries where country = 'Таиланд'))