-- Reconstructed schema for the `songs` table used by Oefeningen/index.php
-- (no songs dump was present in the project; columns inferred from index.php and includes/*.inc.php)
CREATE TABLE `songs` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Title` text NOT NULL,
  `Artist` text NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
