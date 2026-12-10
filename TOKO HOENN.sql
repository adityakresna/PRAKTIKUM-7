CREATE DATABASE tokohoenn
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tokohoenn;

CREATE TABLE Items (
id INT UNSIGNED NOT NULL AUTO_INCREMENT,
namaitem VARCHAR(150) NOT NULL,
kategori VARCHAR(100) NOT NULL,
expired VARCHAR(100) NOT NULL,
stok INT UNSIGNED NOT NULL DEFAULT 0,
PRIMARY KEY (id)
);

TRUNCATE TABLE Items;

INSERT INTO Items (namaitem, kategori, expired, stok)
VALUES ("Nanab Berry", "Berry", "7 Hari", 10),
("Golden Razz Berry", "Berry", "3 Hari", 4),
("Gengarite", "Mega Evolution Stone", "Tidak Ada EXP!", 0),
("Mewtwonite X", "Mega Evolution Stone", "Tidak Ada EXP!", 1),
("Beast Ball", "Pokeball", "Tidak Ada EXP!", 45),
("Ultra Ball", "Pokeball", "Tidak Ada EXP!", 90),
("Terastal Orb", "Terastalize Transformation", "Tidak Ada EXP!", 2);

SELECT * FROM Items;