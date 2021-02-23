CREATE TABLE `mk5` (
  `index` int NOT NULL AUTO_INCREMENT,
  `squadre` varchar(45) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `giornata` int DEFAULT NULL,
  `punti` int DEFAULT NULL,
  PRIMARY KEY (`index`),
  KEY `sq` (`squadre`)
) ENGINE=InnoDB AUTO_INCREMENT=187 DEFAULT CHARSET=latin1;
