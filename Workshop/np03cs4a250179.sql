-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 10:02 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250179`
--

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `Phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`CustomerID`, `Phone`) VALUES
('C01', '9841000001'),
('C01', '9841000009'),
('C02', '9862000002'),
('C03', '9803000004');

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
('C01', 'Sunita Rai', 'Kathmandu'),
('C02', 'Rajan Thapa', 'Pokhara'),
('C03', 'Anisha Gurung', 'Lalitpur');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C01', 'P01'),
(102, 'C01', 'P02'),
(103, 'C02', 'P01');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`) VALUES
('P01', 'Wireless Mouse', 850.00),
('P02', 'USB-C Cable', 350.00);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_KathmanduOrders` (
`CustomerName` varchar(100)
,`CustomerCity` varchar(50)
,`OrderID` int(11)
,`ProductName` varchar(100)
,`Price` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `wp_Announcements`
--

CREATE TABLE `wp_Announcements` (
  `AnnouncementID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Content` text DEFAULT NULL,
  `PublishedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Announcements`
--

INSERT INTO `wp_Announcements` (`AnnouncementID`, `Title`, `Content`, `PublishedDate`) VALUES
(1, 'New HTML Resources', 'New HTML learning materials are now available.', '2026-12-01'),
(2, 'CSS Course Update', 'New CSS learning materials have been added.', '2026-12-05'),
(3, 'JavaScript Tutorials', 'New JavaScript tutorials are coming soon.', '2026-12-10'),
(4, 'Welcome to EduFlow', 'Start your learning journey with EduFlow.', '2026-12-12');

-- --------------------------------------------------------

--
-- Table structure for table `wp_Courses`
--

CREATE TABLE `wp_Courses` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `AltText` varchar(150) DEFAULT NULL,
  `Category` varchar(150) DEFAULT NULL,
  `Level` varchar(50) DEFAULT NULL,
  `DurationWeeks` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Courses`
--

INSERT INTO `wp_Courses` (`CourseID`, `Title`, `Description`, `Image`, `AltText`, `Category`, `Level`, `DurationWeeks`) VALUES
(1, 'Learn HTML', 'Learn how to structure web pages using HTML.', 'images/Html_Logo.png', 'HTML logo', 'HTML', 'Beginner', 6),
(2, 'Learn CSS', 'Learn website styling, layouts, Flexbox and Grid.', 'images/Css_Logo.png', 'CSS logo', 'CSS', 'Intermediate', 8),
(3, 'Learn JavaScript', 'Learn programming fundamentals and website interactivity.', 'images/Js_Logo.png', 'JavaScript logo', 'JavaScript', 'Advanced', 5),
(4, 'Learn Python', 'Learn Python programming basics.', 'images/python_logo.png', 'Python logo', 'Python', 'Beginner', 7),
(5, 'Learn Python', 'Learn Python programming basics.', 'images/python_logo.png', 'Python logo', 'Python', 'Beginner', 7);

-- --------------------------------------------------------

--
-- Stand-in structure for view `wp_course_resources`
-- (See below for the actual view)
--
CREATE TABLE `wp_course_resources` (
`CourseID` int(11)
,`CourseName` varchar(100)
,`ResourceTitle` varchar(150)
,`ResourceType` varchar(50)
,`ResourceURL` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `wp_Multimedia`
--

CREATE TABLE `wp_Multimedia` (
  `MediaID` int(11) NOT NULL,
  `CourseID` int(11) DEFAULT NULL,
  `MediaTitle` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `MediaType` varchar(50) DEFAULT NULL,
  `FilePath` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Multimedia`
--

INSERT INTO `wp_Multimedia` (`MediaID`, `CourseID`, `MediaTitle`, `Description`, `MediaType`, `FilePath`) VALUES
(1, 1, 'HTML Video Learning', 'Educational video about HTML fundamentals.', 'Video', 'video/demo_video.mp4'),
(2, 2, 'CSS Audio Learning', 'Audio lesson about CSS styling.', 'Audio', 'audio/demo_audio.mp3'),
(3, 3, 'JavaScript Tutorial', 'Educational video about JavaScript basics.', 'Video', 'video/javascript.mp4'),
(4, 1, 'HTML Audio Lesson', 'Audio lesson for HTML revision.', 'Audio', 'audio/html_audio.mp3');

-- --------------------------------------------------------

--
-- Table structure for table `wp_Resources`
--

CREATE TABLE `wp_Resources` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) DEFAULT NULL,
  `ResourceTitle` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `ResourceType` varchar(50) DEFAULT NULL,
  `ResourceURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Resources`
--

INSERT INTO `wp_Resources` (`ResourceID`, `CourseID`, `ResourceTitle`, `Description`, `ResourceType`, `ResourceURL`) VALUES
(1, 1, 'HTML Fundamentals', 'Study notes covering HTML basics.', 'Notes', 'resources/html-notes.pdf'),
(2, 1, 'MDN Web Docs', 'Official HTML documentation.', 'Website', 'https://developer.mozilla.org/'),
(3, 2, 'CSS Properties', 'Study notes covering CSS properties and selectors.', 'Notes', 'resources/css-notes.pdf'),
(4, 2, 'W3Schools', 'CSS tutorials and examples.', 'Website', 'https://www.w3schools.com/'),
(5, 3, 'JavaScript Basics', 'Study notes covering JavaScript fundamentals.', 'Notes', 'resources/javascript-notes.pdf'),
(6, 3, 'freeCodeCamp', 'Interactive JavaScript learning resources.', 'Website', 'https://www.freecodecamp.org/');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`Phone`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `wp_Announcements`
--
ALTER TABLE `wp_Announcements`
  ADD PRIMARY KEY (`AnnouncementID`);

--
-- Indexes for table `wp_Courses`
--
ALTER TABLE `wp_Courses`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `wp_Multimedia`
--
ALTER TABLE `wp_Multimedia`
  ADD PRIMARY KEY (`MediaID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `wp_Resources`
--
ALTER TABLE `wp_Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `wp_Announcements`
--
ALTER TABLE `wp_Announcements`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wp_Courses`
--
ALTER TABLE `wp_Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `wp_Multimedia`
--
ALTER TABLE `wp_Multimedia`
  MODIFY `MediaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wp_Resources`
--
ALTER TABLE `wp_Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- --------------------------------------------------------

--
-- Structure for view `vw_KathmanduOrders`
--
DROP TABLE IF EXISTS `vw_KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250179`@`localhost` SQL SECURITY DEFINER VIEW `vw_KathmanduOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

-- --------------------------------------------------------

--
-- Structure for view `wp_course_resources`
--
DROP TABLE IF EXISTS `wp_course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250179`@`localhost` SQL SECURITY DEFINER VIEW `wp_course_resources`  AS SELECT `wp_Courses`.`CourseID` AS `CourseID`, `wp_Courses`.`Title` AS `CourseName`, `wp_Resources`.`ResourceTitle` AS `ResourceTitle`, `wp_Resources`.`ResourceType` AS `ResourceType`, `wp_Resources`.`ResourceURL` AS `ResourceURL` FROM (`wp_Courses` join `wp_Resources` on(`wp_Courses`.`CourseID` = `wp_Resources`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`);

--
-- Constraints for table `wp_Multimedia`
--
ALTER TABLE `wp_Multimedia`
  ADD CONSTRAINT `wp_Multimedia_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `wp_Courses` (`CourseID`);

--
-- Constraints for table `wp_Resources`
--
ALTER TABLE `wp_Resources`
  ADD CONSTRAINT `wp_Resources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `wp_Courses` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
