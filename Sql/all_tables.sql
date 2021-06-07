CREATE DATABASE `schedine` /*!40100 DEFAULT CHARACTER SET latin1 */ /*!80016 DEFAULT ENCRYPTION='N' */;

CREATE TABLE `analisi` (
  `note` int NOT NULL,
  `commento` mediumtext,
  `segno` varchar(45) DEFAULT NULL,
  `squadra1` varchar(45) DEFAULT NULL,
  `squadra2` varchar(45) DEFAULT NULL,
  `data` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `direttaMatch` varchar(500) DEFAULT NULL COMMENT 'codice diretta del match ',
  `calcolo` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`note`),
  UNIQUE KEY `note_UNIQUE` (`note`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE `commenti` (
  `idcommenti` int NOT NULL AUTO_INCREMENT,
  `testi` varchar(45) DEFAULT NULL,
  `commento` mediumtext,
  `data` datetime DEFAULT CURRENT_TIMESTAMP,
  `advise` varchar(45) DEFAULT NULL,
  `squadra` varchar(45) DEFAULT NULL,
  `squadraId` int NOT NULL,
  PRIMARY KEY (`idcommenti`),
  KEY `fk_commenti_squadre_idx` (`squadraId`),
  CONSTRAINT `fk_commenti_squadre` FOREIGN KEY (`squadraId`) REFERENCES `squadre` (`idnew_table`)
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=latin1;

CREATE TABLE `config` (
  `parametro` varchar(50) CHARACTER SET cp850 COLLATE cp850_general_ci NOT NULL,
  `val_num` double DEFAULT NULL,
  `val_testo` varchar(45) CHARACTER SET latin1 DEFAULT NULL,
  `val_delete` int DEFAULT NULL,
  `Commento` varchar(128) CHARACTER SET latin1 DEFAULT NULL COMMENT 'commento',
  `val_testo1` varchar(128) CHARACTER SET latin1 DEFAULT NULL,
  `squadraStanley` varchar(128) CHARACTER SET latin1 DEFAULT NULL,
  `squadraDiretta` varchar(128) CHARACTER SET latin1 DEFAULT NULL,
  `InizioPartite` date DEFAULT NULL,
  PRIMARY KEY (`parametro`),
  UNIQUE KEY `parametro_UNIQUE` (`parametro`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;

CREATE TABLE `conversione` (
  `index` int NOT NULL AUTO_INCREMENT,
  `squadra` varchar(255) NOT NULL,
  `campionato` varchar(255) DEFAULT NULL,
  `squadraNome` varchar(255) DEFAULT NULL,
  `InCasa1` varchar(45) DEFAULT NULL,
  `InCasaX` varchar(45) DEFAULT NULL,
  `InCasa2` varchar(45) DEFAULT NULL,
  `FuoriCasa1` varchar(255) DEFAULT NULL,
  `FuoriCasax` varchar(255) DEFAULT NULL,
  `FuoriCasa2` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`index`,`squadra`)
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=latin1;

CREATE TABLE `Genius` (
  `idGenius` int NOT NULL AUTO_INCREMENT,
  `evento` varchar(45) DEFAULT NULL,
  `add` decimal(10,4) DEFAULT NULL,
  `segno` varchar(45) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `id_pronostici` int DEFAULT NULL COMMENT 'e lo stesso di idnew table ',
  `GeniusUPdate` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idGenius`),
  UNIQUE KEY `idGenius_UNIQUE` (`idGenius`),
  UNIQUE KEY `id_pronostici_UNIQUE` (`id_pronostici`)
) ENGINE=InnoDB AUTO_INCREMENT=642 DEFAULT CHARSET=latin1 COMMENT='Genius sono gli elementi della tabella che vengono  utilizzate scelti, ma il problem che non possono essere doppi ma solo unici';

CREATE TABLE `giocatori` (
  `idxGiocatori` int NOT NULL AUTO_INCREMENT,
  `squadra` varchar(45) DEFAULT NULL COMMENT 'testo lungo ',
  `nome` varchar(45) DEFAULT NULL,
  `cognome` varchar(45) DEFAULT NULL,
  `datadinascita` date DEFAULT NULL,
  `eta` int DEFAULT NULL,
  `squadraId` int DEFAULT NULL COMMENT 'e il indice  squadra id ',
  `linkDirettait` varchar(266) DEFAULT NULL,
  `ruoloSquadra` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`idxGiocatori`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

CREATE TABLE `Grafico` (
  `index` int NOT NULL AUTO_INCREMENT,
  `squadre` varchar(45) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `giornata` int DEFAULT NULL,
  `punti` int DEFAULT NULL,
  PRIMARY KEY (`index`),
  KEY `sq` (`squadre`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;

CREATE TABLE `Main` (
  `idMain` int NOT NULL AUTO_INCREMENT,
  `idCommenti` int DEFAULT NULL,
  `idPartitaDiretta` int DEFAULT NULL,
  `idGenius` int DEFAULT NULL,
  `idAnalisi` int DEFAULT NULL,
  `idPronostici` int NOT NULL DEFAULT '0',
  `updateDate` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idMain`),
  UNIQUE KEY `idMain_UNIQUE` (`idMain`),
  KEY `fk_Main_1_idx` (`idPronostici`)
) ENGINE=InnoDB AUTO_INCREMENT=968 DEFAULT CHARSET=latin1 COMMENT='Tabella principale di tutte le gestioni dove vengono accordate tutti eventi.\n\n';

CREATE TABLE `PowerSquadra` (
  `idPowerSquadra` int NOT NULL AUTO_INCREMENT,
  `Squadra` varchar(60) DEFAULT NULL,
  `Campionato` varchar(60) DEFAULT NULL,
  `Giocate` int DEFAULT NULL,
  `Vinte` int DEFAULT NULL,
  `Perse` int DEFAULT NULL,
  `Pareggiate` int DEFAULT NULL,
  `GolFatti` int DEFAULT NULL COMMENT 'Gol fatti dall squadra \n',
  `GolSubiti` int DEFAULT NULL COMMENT 'Gol  subiti dalla squadra ',
  `Last10` int DEFAULT NULL,
  `Last5` int DEFAULT NULL,
  `indice` int DEFAULT NULL,
  `mediaGol` double DEFAULT NULL,
  `PuntiTotalizzati` int DEFAULT '0',
  `UpdateDel` datetime DEFAULT CURRENT_TIMESTAMP,
  `stat_over25` float DEFAULT '0' COMMENT 'statistica delle partite finite oltre 3 gol',
  `stat_GolGol` float DEFAULT '0' COMMENT 'questo e la statistica su Gol Gol e indica quanti partite e fintia con entrmbi igol',
  `mediaGolSubiti` double DEFAULT '0',
  `mediaGolFatti` double DEFAULT '0',
  PRIMARY KEY (`idPowerSquadra`),
  UNIQUE KEY `idPowerSquadra_UNIQUE` (`idPowerSquadra`),
  UNIQUE KEY `Squadra_UNIQUE` (`Squadra`),
  KEY `index3` (`Squadra`)
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=latin1;

CREATE TABLE `pronostici` (
  `idnew_table` int NOT NULL AUTO_INCREMENT COMMENT 'indice di valore primario  ',
  `evento` varchar(255) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `time` varchar(45) DEFAULT NULL,
  `note` int DEFAULT NULL,
  `segno1` double NOT NULL DEFAULT '0',
  `segnox` double NOT NULL DEFAULT '0',
  `segno2` double NOT NULL DEFAULT '0',
  `segnoGG` double NOT NULL DEFAULT '0',
  `segnoNoGol` double NOT NULL DEFAULT '0',
  `segnoUO2` double NOT NULL DEFAULT '0',
  `segnoUnder25` double NOT NULL DEFAULT '0',
  `dc1x` double NOT NULL DEFAULT '0',
  `dc2x` double NOT NULL DEFAULT '0',
  `dc12` double NOT NULL DEFAULT '0',
  `SquadraHome` varchar(45) DEFAULT NULL,
  `SquadraFuori` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idnew_table`),
  UNIQUE KEY `idnew_table_UNIQUE` (`idnew_table`),
  UNIQUE KEY `note_UNIQUE` (`note`)
) ENGINE=InnoDB AUTO_INCREMENT=5048 DEFAULT CHARSET=latin1 DELAY_KEY_WRITE=1 COMMENT='Tabella  principale dati StanleyBet\n';

CREATE TABLE `RisDiretta` (
  `idRisDiretta` int NOT NULL AUTO_INCREMENT,
  `squadraA` varchar(255) DEFAULT NULL,
  `squadraB` varchar(255) DEFAULT NULL,
  `risA` int DEFAULT NULL,
  `risB` int DEFAULT NULL,
  `CampionatoOLd` varchar(255) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `RisPrimoTempo` varchar(45) DEFAULT NULL,
  `Campionato` varchar(255) DEFAULT NULL,
  `vittoria` varchar(45) DEFAULT NULL,
  `Giornata` int DEFAULT NULL,
  PRIMARY KEY (`idRisDiretta`),
  UNIQUE KEY `idRisDiretta_UNIQUE` (`idRisDiretta`)
) ENGINE=InnoDB AUTO_INCREMENT=8859 DEFAULT CHARSET=latin1;

CREATE TABLE `Scommesse` (
  `index` int NOT NULL AUTO_INCREMENT,
  `Scommessa` varchar(255) DEFAULT NULL,
  `id` int DEFAULT NULL,
  `SquadraHome` varchar(45) DEFAULT NULL,
  `SquadraOUT` varchar(45) DEFAULT NULL,
  `giorno` date DEFAULT NULL,
  `UltimiRisultati` varchar(255) DEFAULT NULL,
  `segno1` double NOT NULL,
  `segnox` double NOT NULL,
  `segno2` double NOT NULL,
  `GolGolSegno` double NOT NULL,
  `SegnoNoGoal` double NOT NULL,
  `all` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`index`),
  UNIQUE KEY `index_UNIQUE` (`index`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE `Scommessebak` (
  `index` int NOT NULL DEFAULT '0',
  `Scommessa` varchar(255) DEFAULT NULL,
  `id` int DEFAULT NULL,
  `SquadraHome` varchar(45) DEFAULT NULL,
  `SquadraOUT` varchar(45) DEFAULT NULL,
  `giorno` date DEFAULT NULL,
  `UltimiRisultati` varchar(255) DEFAULT NULL,
  `segno1` double NOT NULL,
  `segnox` double NOT NULL,
  `segno2` double NOT NULL,
  `GolGolSegno` double NOT NULL,
  `SegnoNoGoal` double NOT NULL,
  `all` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE `squadre` (
  `idnew_table` int NOT NULL AUTO_INCREMENT,
  `squadra_nome` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `squadra_campionato` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `squadra_note` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `ultimaModifica` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `squadra` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `squadra_valore` int DEFAULT '0',
  `squadra_modulo` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `TipologiaSquadra` varchar(45) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `cod_diretta_it` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `squadraScommessa` int DEFAULT '0',
  `squadraImmagine` varchar(256) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`idnew_table`),
  UNIQUE KEY `idnew_table_UNIQUE` (`idnew_table`),
  UNIQUE KEY `cod_diretta_it_UNIQUE` (`cod_diretta_it`),
  UNIQUE KEY `squadra_nome_UNIQUE` (`squadra_nome`),
  KEY `fk_squadre_1_idx` (`squadra`,`idnew_table`)
) ENGINE=InnoDB AUTO_INCREMENT=212 DEFAULT CHARSET=utf8mb3 CHECKSUM=1;

CREATE TABLE `Storico` (
  `index` int NOT NULL AUTO_INCREMENT,
  `evento` varchar(255) NOT NULL,
  `data` datetime DEFAULT CURRENT_TIMESTAMP,
  `tipo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`index`)
) ENGINE=MyISAM AUTO_INCREMENT=5774 DEFAULT CHARSET=latin1;
