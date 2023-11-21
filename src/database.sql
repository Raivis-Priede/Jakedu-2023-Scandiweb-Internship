create database scandiweb;

use scandiweb;



CREATE TABLE `products` (
  `sku` varchar(255) COLLATE utf8_bin NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `price` float NOT NULL,
  `type` varchar(255) COLLATE utf8_bin NOT NULL,
  `attribute` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;


INSERT INTO `products` (sku,name,price,type,attribute) VALUES('121','dvd','10.99','dvd','20');
INSERT INTO `products` (sku,name,price,type,attribute) VALUES('3214','Shrek','25.99','dvd','120');