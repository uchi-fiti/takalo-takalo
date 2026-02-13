alter table categories add column description varchar(100);
alter table categories add column photo varchar(100);

insert into categories (nom, description ) values ("Electronics" , "Latest gadgets, smartphones, laptops, and accessories for tech enthusiasts.");
insert into categories (nom, description ) values ("Fashion", "Trendy clothing, shoes, and accessories for men, women, and kids.");
insert into categories (nom, description ) values ("Home & Living", "Furniture, decor, kitchen essentials, and everything for your home.");
insert into categories (nom, description ) values ("Sports", "Equipment, apparel, and accessories for all your favorite sports.");
insert into categories (nom, description ) values ("Beauty", "Skincare, makeup, fragrances, and personal care products.");
insert into categories (nom, description ) values ("Books", "Fiction, non-fiction, textbooks, and more for every reader.");
