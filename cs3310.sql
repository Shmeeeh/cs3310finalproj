-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: p:24.233.108.129
-- Generation Time: Dec 03, 2026 at 08:03 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cs3310`
--

-- --------------------------------------------------------

--
-- Table structure for table `Book`
--

CREATE TABLE `Book` (
  `BookID` int(11) NOT NULL,
  `Name` text NOT NULL,
  `ISBN` varchar(13) DEFAULT NULL,
  `Genre` varchar(30) NOT NULL,
  `Author` text DEFAULT NULL,
  `Copies` int(11) NOT NULL,
  `Available` int(11) NOT NULL DEFAULT `Copies`,
  `Restricted` tinyint(1) NOT NULL DEFAULT 0,
  `Date` date DEFAULT NULL,
  `ProviderID` int(11) NOT NULL,
  `Location` varchar(50) NOT NULL
) ;

--
-- Dumping data for table `Book`
--

INSERT INTO `Book` (`BookID`, `Name`, `ISBN`, `Genre`, `Author`, `Copies`, `Available`, `Restricted`, `Date`, `ProviderID`, `Location`) VALUES
(1, 'Dune', '9780441172719', 'Science Fiction', 'Frank Herbert', 3, 3, 0, '1965-10-01', 2, 'S1'),
(2, 'Dracula', '9798217136452', 'Horror', 'Bram Stoker', 2, 2, 0, '1897-05-26', 9, 'B4'),
(3, 'Faust', '', 'Tragedy', 'Johann Wolfgang von Goethe', 1, 1, 1, '1831-01-01', 10, 'R4'),
(4, 'Awakenings', '9780375704055', 'Case History', 'Oliver Sacks', 1, 1, 0, '1973-01-01', 1, 'N26'),
(5, 'Circe', '9780316556323', 'Fantasy', 'Madeline Miller', 2, 2, 0, '2018-04-10', 2, 'F9'),
(6, 'Emma', '9780143107712', 'Romance', 'Jane Austen', 4, 4, 0, '1815-12-23', 7, 'B38'),
(7, 'Misery', '9780670813643', 'Thriller', 'Stephen King', 2, 2, 0, '1987-06-08', 2, 'T6'),
(8, 'Moo!', '9780802734099', 'Children\'s Fiction', 'David LaRochelle', 1, 1, 0, '2013-10-08', 10, 'C6'),
(9, 'Macbeth', '9780143128564', 'Drama', 'William Shakespeare', 2, 1, 0, '1623-01-01', 12, 'D7'),
(10, 'Neuromancer', '9780441569564', 'Science Fiction', 'William Gibson', 1, 1, 0, '1984-07-01', 7, 'S8');

-- --------------------------------------------------------

--
-- Table structure for table `BookLog`
--

CREATE TABLE `BookLog` (
  `TransactionID` int(11) NOT NULL,
  `BookID` int(11) NOT NULL,
  `LibraryID` int(11) NOT NULL DEFAULT 0,
  `MemberID` int(11) NOT NULL,
  `EmployeeID` int(11) NOT NULL,
  `TransactionDate` date NOT NULL DEFAULT curdate(),
  `DueDate` date NOT NULL DEFAULT (curdate() + interval 14 day),
  `TimesRenewed` int(11) NOT NULL DEFAULT 0,
  `DateReturned` date DEFAULT NULL,
  `InterLoan` tinyint(1) NOT NULL DEFAULT 0
) ;

--
-- Dumping data for table `BookLog`
--

INSERT INTO `BookLog` (`TransactionID`, `BookID`, `LibraryID`, `MemberID`, `EmployeeID`, `TransactionDate`, `DueDate`, `TimesRenewed`, `DateReturned`, `InterLoan`) VALUES
(1, 5, 0, 2, 5, '2025-11-14', '2025-12-12', 1, '2025-12-06', 0),
(2, 7, 12, 1, 6, '2025-11-24', '2026-01-05', 2, '2026-03-26', 1),
(3, 9, 0, 4, 7, '2026-05-15', '2026-05-29', 0, NULL, 0),
(4, 10, 0, 7, 1, '2026-05-08', '2025-06-05', 1, '2025-08-12', 0),
(5, 2, 6, 3, 8, '2026-10-01', '2026-10-15', 0, '2026-10-13', 1),
(6, 4, 0, 10, 6, '2026-08-24', '2025-10-05', 2, '2025-09-25', 0),
(7, 6, 0, 5, 4, '2026-08-15', '2026-09-12', 1, '2026-08-26', 0),
(8, 8, 0, 5, 4, '2026-08-15', '2026-09-12', 1, '2026-09-04', 0),
(9, 1, 0, 8, 2, '2026-08-29', '2026-10-10', 2, '2026-10-05', 0),
(10, 1, 0, 2, 3, '2026-03-23', '2026-04-20', 1, '2026-04-12', 0);

--
-- Triggers `BookLog`
--
DELIMITER $$
CREATE TRIGGER `check_available` BEFORE INSERT ON `BookLog` FOR EACH ROW IF 
(SELECT Available 
FROM Book 
WHERE BookID = NEW.BookId) < 1 THEN
    SIGNAL SQLSTATE '45000' 
    SET MESSAGE_TEXT = 'No copies of book available.';
END IF
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `check_fines` BEFORE INSERT ON `BookLog` FOR EACH ROW IF 
(SELECT Fines 
FROM Member 
WHERE MemberID = NEW.MemberID) > 0 THEN
    SIGNAL SQLSTATE '45000' 
    SET MESSAGE_TEXT = 'Member has unpaid fines';
END IF
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `check_member` BEFORE INSERT ON `BookLog` FOR EACH ROW IF 
(SELECT Outstanding 
FROM Member 
WHERE MemberID = NEW.MemberID) >= 5 THEN
    SIGNAL SQLSTATE '45000' 
    SET MESSAGE_TEXT = 'Member has the maximum number of books';
END IF
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `check_provider_type` BEFORE INSERT ON `BookLog` FOR EACH ROW IF 
(SELECT Type 
FROM Provider 
WHERE ProviderID = NEW.LibraryID)<> "Library" THEN
    SIGNAL SQLSTATE '45000' 
    SET MESSAGE_TEXT = 'LibraryID does not belong to a library';
END IF
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `check_restricted` BEFORE INSERT ON `BookLog` FOR EACH ROW IF 
(SELECT Restricted 
FROM Book 
WHERE BookID = NEW.BookId) = 1 THEN
    SIGNAL SQLSTATE '45000' 
    SET MESSAGE_TEXT = 'Book is restricted';
END IF
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `decrease_available` AFTER INSERT ON `BookLog` FOR EACH ROW UPDATE Book 
SET Available = Available - 1
WHERE BookID = NEW.BookId
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `decrease_outstanding` AFTER UPDATE ON `BookLog` FOR EACH ROW IF NEW.DateReturned IS NOT NULL 
AND OLD.DateReturned IS NULL THEN
    UPDATE Member
    SET Outstanding = Outstanding - 1
    WHERE MemberID = NEW.MemberID;
END IF
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `increase_available` AFTER UPDATE ON `BookLog` FOR EACH ROW IF NEW.DateReturned IS NOT NULL 
AND OLD.DateReturned IS NULL THEN
    UPDATE Book
    SET Available = Available + 1
    WHERE BookID = NEW.BookID;
END IF
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `increase_outstanding` AFTER INSERT ON `BookLog` FOR EACH ROW UPDATE Member 
SET Outstanding = Outstanding + 1
WHERE MemberID = NEW.MemberID
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `BookView`
-- (See below for the actual view)
--
CREATE TABLE `BookView` (
`BookID` int(11)
,`Name` text
,`ISBN` varchar(13)
,`Genre` varchar(30)
,`Author` text
,`Copies` int(11)
,`Available` int(11)
,`Restricted` tinyint(1)
,`Date` date
,`ProviderID` int(11)
,`Location` varchar(50)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `BorrowedCount`
-- (See below for the actual view)
--
CREATE TABLE `BorrowedCount` (
`BookId` int(11)
,`BookName` text
,`Author` text
,`TimesBorrowed` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `CurrentBooks`
-- (See below for the actual view)
--
CREATE TABLE `CurrentBooks` (
`MemberId` int(11)
,`MemberName` text
,`Email` varchar(50)
,`BookName` text
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `CurrentILL`
-- (See below for the actual view)
--
CREATE TABLE `CurrentILL` (
`LibraryId` int(11)
,`Name` text
,`BookId` int(11)
,`BookName` text
);

-- --------------------------------------------------------

--
-- Table structure for table `Employee`
--

CREATE TABLE `Employee` (
  `EmployeeID` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(20) NOT NULL,
  `Address` text NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Position` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Employee`
--

INSERT INTO `Employee` (`EmployeeID`, `Name`, `Email`, `Password`, `Address`, `Phone`, `Position`) VALUES
(1, 'Kameron Chang', 'LChang@gmail.com', 'Password1', '1 Merril St.,Plymouth,NH,03264', '111-111-1111', 'Librarian'),
(2, 'Francis Stephenson', 'FStephenson@gmail.com', 'Password1', '34 Merril St.,Plymouth,NH,03264', '111-111-1112', 'Librarian'),
(3, 'Briar Ho', 'BHo@gmail.com', 'Password1', '12 Page St.,Plymouth,NH,03264', '111-111-1123', 'Librarian'),
(4, 'Koa Case', 'KCase@gmail.com', 'Password1', '12 Elm St.,Plymouth,NH,03264', '111-111-1231', 'Assistant Librarian'),
(5, 'Phoenix Spears', 'PSpears@gmail.com', 'Password1', '897 Elm St.,Plymouth,NH,03264', '111-222-1111', 'Assistant Librarian'),
(6, 'Rivka Cardenas', 'RCardenas@gmail.com', 'Password1', '9898 Warrent St.,Plymouth,NH,03264', '111-333-1111', 'Librarian'),
(7, 'Liberty Holloway', 'LHolloway@gmail.com', 'Password1', '12 Winter St.,Plymouth,NH,03264', '111-444-1111', 'Librarian'),
(8, 'Livia Foley', 'LFoley@gmail.com', 'Password1', '4 Hawthorn St.,Plymouth,NH,03264', '111-555-1111', 'Librarian'),
(9, 'Lilly Tucker', 'LTucker@gmail.com', 'Password1', 'Cooper Rd.,Plymouth,NH,03264', '111-666-1111', 'Technician'),
(10, 'Izabella Gill', 'IGill@gmail.com', 'Password1', 'Texas Hill Rd.,Plymouth,NH,03264', '111-777-1111', 'Technician');

-- --------------------------------------------------------

--
-- Table structure for table `Member`
--

CREATE TABLE `Member` (
  `MemberID` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Address` text NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Fines` float NOT NULL DEFAULT 0,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(30) NOT NULL,
  `Outstanding` int(11) NOT NULL DEFAULT 0
) ;

--
-- Dumping data for table `Member`
--

INSERT INTO `Member` (`MemberID`, `Name`, `Address`, `Phone`, `Fines`, `Email`, `Password`, `Outstanding`) VALUES
(1, 'Alison Gray', '2 Snow st.,Plymouth,NH', '603-111-111', 20, 'Alison1@gmail.com', 'password', 0),
(2, 'Tommy Sardin', '12 Bent Ln.,Plymouth,NH', '603-111-1112', 0, 'Tommy2@gmail.com', 'password2', 0),
(3, 'Lilah Hernandez', '9 North Wood Rd,Plymouth,NH,03264', '603-111-1123', 0, 'lilah3@gmail.com', 'password3', 0),
(4, 'Axl Miller', '1 Mill Rd.,Plymouth,NH,03264', '603-111-2222', 5, 'Axl12@gmail.com', 'password4', 1),
(5, 'Jade Arroyo', '2 Oak St.,Plymouth,NH,03264', '603-111-2131', 0, 'Jade6@gmail.com', 'password5', 0),
(6, 'Violet Davis', '9 Flower Ln.,Plymouth,NH,03264', '603-222-1111', 0, 'Violet56@gmail.com', 'password6', 0),
(7, 'Sterling Small', '43 Snail St.,Plymouth,NH,03264', '603-333-111', 10, 'Small12@gmail.com', 'password7', 0),
(8, 'Yasmin Rubio', '2 Meadow Ave.,Plymouth,NH,03264', '603-444-1111', 0, 'Yasmin12@gmail.com', 'password8', 0),
(9, 'Faith York', '7 High St.,Plymouth,NH,03264', '603-555-1111', 0, 'Faith2006@gmail.com', 'password9', 0),
(10, 'Denise Frost', '134 Main St.,Plymouth,NH,03264', '603-666-1111', 0, '23Frost@gmail.com', 'password10', 0);

-- --------------------------------------------------------

--
-- Stand-in structure for view `MemberBorrowCount`
-- (See below for the actual view)
--
CREATE TABLE `MemberBorrowCount` (
`MemberId` int(11)
,`MemberName` text
,`Email` varchar(50)
,`Borrowed` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `OverdueBooks`
-- (See below for the actual view)
--
CREATE TABLE `OverdueBooks` (
`MemberId` int(11)
,`MemberName` text
,`Email` varchar(50)
,`BookName` text
);

-- --------------------------------------------------------

--
-- Table structure for table `Provider`
--

CREATE TABLE `Provider` (
  `ProviderID` int(11) NOT NULL,
  `Type` varchar(20) NOT NULL,
  `Name` text NOT NULL,
  `Address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Provider`
--

INSERT INTO `Provider` (`ProviderID`, `Type`, `Name`, `Address`) VALUES
(0, 'Maple', 'Maple Tree Library', '1 Maple Street, Plymouth, NH, 03264'),
(1, 'Library', 'Lamson Library', '29 Highland St, Plymouth, NH 03264'),
(2, 'Bookstore', 'Gibson\'s Bookstore', '45 S Main St, Concord, NH 03301'),
(3, 'Donor', 'John Smith', '17 Russel St, Plymouth, NH, 03264'),
(4, 'Donor', 'Emma Miller', '209 Ellsworth Hill Rd, Campton, NH, 03223'),
(5, 'Library', 'Concord Public Library', '45 Green St, Concord, NH 03301\r\n'),
(6, 'Library', 'UNH Manchester Library', '88 Commercial Street, 2nd Floor, Manchester, NH 03101'),
(7, 'Bookstore', 'Barnes & Noble', '235 Daniel Webster Highway, Nashua, NH 03060'),
(8, 'Library', 'Pease Public Librayr', '1 Russell Street, Plymouth, NH 03264'),
(9, 'Donor', 'Samuel Boyd', '54 Fairgrounds Rd, Rumney, NH, 03266'),
(10, 'Donor', 'Harold Hyde', '6 Merrill Way, Plymouth, NH, 03264'),
(11, 'Library', 'Brookline Public Library\r\n', '75 Hobbit Avenue, Brookline, NH, 03033'),
(12, 'Library', 'Keene Library', '85 Main St, Keene, NH, 03952'),
(13, 'Library', 'Portsmouth Public Library', '64 Ligen St, Portsmouth, NH, 03546'),
(14, 'Library', 'Open Nature Library', '75 Rose Avenue, Holderness, NH, 03886'),
(15, 'Library', 'Anybooks Library', '65 Lichen Rd, Lincoln, NH, 03210');

-- --------------------------------------------------------

--
-- Stand-in structure for view `TotalILL`
-- (See below for the actual view)
--
CREATE TABLE `TotalILL` (
`LibraryId` int(11)
,`Name` text
,`Count` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `TransactionHistory`
-- (See below for the actual view)
--
CREATE TABLE `TransactionHistory` (
`MemberName` text
,`BookName` text
,`TransactionDate` date
,`TimesRenewed` int(11)
,`DateReturned` date
);

-- --------------------------------------------------------

--
-- Structure for view `BookView`
--
DROP TABLE IF EXISTS `BookView`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `BookView`  AS SELECT `Book`.`BookID` AS `BookID`, `Book`.`Name` AS `Name`, `Book`.`ISBN` AS `ISBN`, `Book`.`Genre` AS `Genre`, `Book`.`Author` AS `Author`, `Book`.`Copies` AS `Copies`, `Book`.`Available` AS `Available`, `Book`.`Restricted` AS `Restricted`, `Book`.`Date` AS `Date`, `Book`.`ProviderID` AS `ProviderID`, `Book`.`Location` AS `Location` FROM `Book` ;

-- --------------------------------------------------------

--
-- Structure for view `BorrowedCount`
--
DROP TABLE IF EXISTS `BorrowedCount`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `BorrowedCount`  AS SELECT `B`.`BookID` AS `BookId`, `B`.`Name` AS `BookName`, `B`.`Author` AS `Author`, count(0) AS `TimesBorrowed` FROM (`Book` `B` join `BookLog` `BL`) WHERE `B`.`BookID` = `BL`.`BookID` GROUP BY `B`.`BookID` ;

-- --------------------------------------------------------

--
-- Structure for view `CurrentBooks`
--
DROP TABLE IF EXISTS `CurrentBooks`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `CurrentBooks`  AS SELECT `M`.`MemberID` AS `MemberId`, `M`.`Name` AS `MemberName`, `M`.`Email` AS `Email`, `B`.`Name` AS `BookName` FROM ((`Member` `M` join `BookLog` `BL`) join `Book` `B`) WHERE `M`.`MemberID` = `BL`.`MemberID` AND `B`.`BookID` = `BL`.`BookID` AND `BL`.`DateReturned` is null ;

-- --------------------------------------------------------

--
-- Structure for view `CurrentILL`
--
DROP TABLE IF EXISTS `CurrentILL`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `CurrentILL`  AS SELECT `P`.`ProviderID` AS `LibraryId`, `P`.`Name` AS `Name`, `B`.`BookID` AS `BookId`, `B`.`Name` AS `BookName` FROM ((`Book` `B` join `Provider` `P`) join `BookLog` `BL`) WHERE `B`.`BookID` = `BL`.`BookID` AND `P`.`ProviderID` = `BL`.`LibraryID` AND `BL`.`LibraryID` <> 0 AND `BL`.`DateReturned` is null ;

-- --------------------------------------------------------

--
-- Structure for view `MemberBorrowCount`
--
DROP TABLE IF EXISTS `MemberBorrowCount`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `MemberBorrowCount`  AS SELECT `M`.`MemberID` AS `MemberId`, `M`.`Name` AS `MemberName`, `M`.`Email` AS `Email`, count(0) AS `Borrowed` FROM (`Member` `M` join `BookLog` `BL`) WHERE `M`.`MemberID` = `BL`.`MemberID` GROUP BY `M`.`MemberID` ;

-- --------------------------------------------------------

--
-- Structure for view `OverdueBooks`
--
DROP TABLE IF EXISTS `OverdueBooks`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `OverdueBooks`  AS SELECT `M`.`MemberID` AS `MemberId`, `M`.`Name` AS `MemberName`, `M`.`Email` AS `Email`, `B`.`Name` AS `BookName` FROM ((`Member` `M` join `BookLog` `BL`) join `Book` `B`) WHERE `M`.`MemberID` = `BL`.`MemberID` AND curdate() > `BL`.`DueDate` AND `BL`.`DateReturned` is null AND `B`.`BookID` = `BL`.`BookID` ;

-- --------------------------------------------------------

--
-- Structure for view `TotalILL`
--
DROP TABLE IF EXISTS `TotalILL`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `TotalILL`  AS SELECT `P`.`ProviderID` AS `LibraryId`, `P`.`Name` AS `Name`, count(0) AS `Count` FROM (`Provider` `P` join `BookLog` `BL`) WHERE `P`.`ProviderID` = `BL`.`LibraryID` AND `BL`.`LibraryID` <> 0 GROUP BY `BL`.`LibraryID` ;

-- --------------------------------------------------------

--
-- Structure for view `TransactionHistory`
--
DROP TABLE IF EXISTS `TransactionHistory`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `TransactionHistory`  AS SELECT `M`.`Name` AS `MemberName`, `B`.`Name` AS `BookName`, `BL`.`TransactionDate` AS `TransactionDate`, `BL`.`TimesRenewed` AS `TimesRenewed`, `BL`.`DateReturned` AS `DateReturned` FROM ((`Member` `M` join `BookLog` `BL`) join `Book` `B`) WHERE `M`.`MemberID` = `BL`.`MemberID` AND `B`.`BookID` = `BL`.`BookID` AND `B`.`BookID` = `BL`.`BookID` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Book`
--
ALTER TABLE `Book`
  ADD PRIMARY KEY (`BookID`),
  ADD UNIQUE KEY `Location` (`Location`),
  ADD KEY `provider_foreign_key` (`ProviderID`);

--
-- Indexes for table `BookLog`
--
ALTER TABLE `BookLog`
  ADD PRIMARY KEY (`TransactionID`),
  ADD KEY `member_foreign_key` (`MemberID`),
  ADD KEY `book_foreign_key` (`BookID`),
  ADD KEY `empoyee_foreign_key` (`EmployeeID`),
  ADD KEY `library_foreign_key` (`LibraryID`);

--
-- Indexes for table `Employee`
--
ALTER TABLE `Employee`
  ADD PRIMARY KEY (`EmployeeID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `Member`
--
ALTER TABLE `Member`
  ADD PRIMARY KEY (`MemberID`);

--
-- Indexes for table `Provider`
--
ALTER TABLE `Provider`
  ADD PRIMARY KEY (`ProviderID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Book`
--
ALTER TABLE `Book`
  MODIFY `BookID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `BookLog`
--
ALTER TABLE `BookLog`
  MODIFY `TransactionID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Employee`
--
ALTER TABLE `Employee`
  MODIFY `EmployeeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `Member`
--
ALTER TABLE `Member`
  MODIFY `MemberID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Book`
--
ALTER TABLE `Book`
  ADD CONSTRAINT `provider_foreign_key` FOREIGN KEY (`ProviderID`) REFERENCES `Provider` (`ProviderID`);

--
-- Constraints for table `BookLog`
--
ALTER TABLE `BookLog`
  ADD CONSTRAINT `book_foreign_key` FOREIGN KEY (`BookID`) REFERENCES `Book` (`BookID`),
  ADD CONSTRAINT `employee_foreign_key` FOREIGN KEY (`EmployeeID`) REFERENCES `Employee` (`EmployeeID`),
  ADD CONSTRAINT `library_foreign_key` FOREIGN KEY (`LibraryID`) REFERENCES `Provider` (`ProviderID`),
  ADD CONSTRAINT `member_foreign_key` FOREIGN KEY (`MemberID`) REFERENCES `Member` (`MemberID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
