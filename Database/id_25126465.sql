-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 24, 2026 at 08:01 AM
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
-- Database: `id_25126465`
--

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `courseID` int(11) NOT NULL,
  `courseCode` varchar(10) DEFAULT NULL,
  `courseName` varchar(100) DEFAULT NULL,
  `credits` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `maxCapacity` int(11) DEFAULT NULL,
  `departmentID` int(11) DEFAULT NULL,
  `instructorID` int(11) DEFAULT NULL,
  `semesterID` int(11) DEFAULT NULL,
  `prerequisites` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`courseID`, `courseCode`, `courseName`, `credits`, `description`, `maxCapacity`, `departmentID`, `instructorID`, `semesterID`, `prerequisites`) VALUES
(1, 'CS101', 'Introduction to Programming', 4, 'Basic programming concepts', 40, 1, 1, 1, NULL),
(2, 'ENG202', 'Thermodynamics', 3, 'Engineering thermodynamics', 50, 2, 2, 1, NULL),
(3, 'BM301', 'Financial Accounting', 3, 'Introduction to accounting', 60, 3, 3, 1, NULL),
(4, '39309', 'Science', 220, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'BL102', 'Bachelor of Laws (LL.B.)', 200, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'BLPA101', 'Bachelor in Public Administration (UG)', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'DC201', 'Diploma in Corporate Law (Graduate)', 30, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'DHR233', 'Diploma in Human Rights Law (Graduate)', 30, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'MAP302', 'Master in Public Policy (Graduate)', 48, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'MAL601', 'Masters of  Laws (LL.M.) (Graduate)', 48, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 'BAE201', 'Bachelor of Arts in English Literature ', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(12, 'BAH505', 'Bachelor of Arts in History', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 'BAP023', 'Bachelor of Arts in Philosophy', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(14, 'BCL301', 'Bachelor in Cultural Studies', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 'BFA401', 'Bachelor of Fine Arts', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 'MAA901', 'Masters of Arts', 48, NULL, NULL, NULL, NULL, NULL, NULL),
(17, 'BSP201', 'Bachelor of Science in Physics ', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(18, 'BSC650', 'Bachelor of Science in Chemistry', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(19, 'BSB506', 'Bachelor of Science in Biology', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 'BES805', 'Bachelor in Environmental Science', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(21, 'BBT980', 'Bachelor in Biotechnology', 120, NULL, NULL, NULL, NULL, NULL, NULL),
(22, 'MSC805', 'Master of Science', 48, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `departmentID` int(11) NOT NULL,
  `departmentName` varchar(100) DEFAULT NULL,
  `departmentCode` varchar(10) DEFAULT NULL,
  `buildingLocation` varchar(50) DEFAULT NULL,
  `headOfDepartment` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`departmentID`, `departmentName`, `departmentCode`, `buildingLocation`, `headOfDepartment`) VALUES
(1, 'Computer Science & IT', 'CS', 'Block A', 'Dr. Alice Koirala'),
(2, 'Engineering', 'ENG', 'Block B', 'Dr. Bikash Thapa'),
(3, 'Business Management', 'BM', 'Block C', 'Dr. Suman Rana'),
(4, 'Sciences', NULL, NULL, NULL),
(5, 'Arts & Humanities', NULL, NULL, NULL),
(6, 'Law & Governance', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `enrollmentID` int(11) NOT NULL,
  `studentID` int(11) NOT NULL,
  `courseID` int(11) NOT NULL,
  `enrollmentDate` date NOT NULL,
  `semester` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Enrolled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment`
--

INSERT INTO `enrollment` (`enrollmentID`, `studentID`, `courseID`, `enrollmentDate`, `semester`, `year`, `status`) VALUES
(1, 38, 16, '2026-01-24', 'Fall', 2026, 'Enrolled'),
(2, 10, 17, '2026-01-24', 'Fall', 2026, 'Enrolled'),
(3, 1, 21, '2026-01-24', 'Fall', 2026, 'Enrolled'),
(4, 12, 6, '2026-01-24', 'Fall', 2026, 'Enrolled'),
(5, 27, 5, '2026-01-24', 'Fall', 2026, 'Enrolled'),
(6, 2, 16, '2026-01-24', 'Fall', 2026, 'Enrolled'),
(7, 42, 1, '2026-01-24', 'Fall', 2022, 'Enrolled'),
(8, 9, 4, '2026-01-24', 'Fall', 2026, 'Enrolled');

-- --------------------------------------------------------

--
-- Table structure for table `semester`
--

CREATE TABLE `semester` (
  `semesterID` int(11) NOT NULL,
  `semesterName` varchar(20) DEFAULT NULL,
  `startDate` date DEFAULT NULL,
  `endDate` date DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `isActive` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `semester`
--

INSERT INTO `semester` (`semesterID`, `semesterName`, `startDate`, `endDate`, `year`, `isActive`) VALUES
(1, 'Fall 2024', '2024-09-01', '2024-12-20', 2024, 1),
(2, 'Spring 2025', '2025-01-15', '2025-05-10', 2025, 0);

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `studentID` int(11) NOT NULL,
  `firstName` varchar(50) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `dateOfBirth` date DEFAULT NULL,
  `enrollmentDate` date DEFAULT NULL,
  `departmentID` int(11) DEFAULT NULL,
  `currentGPA` decimal(3,2) DEFAULT NULL,
  `academicStatus` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`studentID`, `firstName`, `phone`, `dateOfBirth`, `enrollmentDate`, `departmentID`, `currentGPA`, `academicStatus`) VALUES
(1, 'Aarav Sharma', '+977000000001', '2002-01-15', '2020-08-15', 1, 3.75, 'Active'),
(2, 'Priya Thapa', '+977000000002', '2001-03-22', '2019-08-15', 1, 3.82, 'Active'),
(3, 'Rohan Gurung', '+977000000003', '2002-05-10', '2020-08-15', 1, 3.45, 'Graduated'),
(4, 'Arjun Pandey', '+977000000004', '2002-12-12', '2020-08-15', 1, 3.90, 'Active'),
(5, 'Roshan Silwal', '+977000000005', '2002-04-04', '2020-08-15', 1, 3.25, 'Active'),
(6, 'Niraj Ghimire', '+977000000006', '2002-09-19', '2020-08-15', 1, 3.85, 'Active'),
(7, 'Ashish Rijal', '+977000000007', '2002-01-09', '2020-08-15', 1, 3.65, 'Active'),
(8, 'Suman Karki', '+977000000008', '2000-07-11', '2018-08-15', 2, 3.20, 'Graduated'),
(9, 'Nisha Adhikari', '+977000000009', '2001-09-05', '2019-08-15', 2, 3.60, 'Active'),
(10, 'Bikram Shrestha', '+977000000010', '2002-02-18', '2020-08-15', 2, 3.10, 'Active'),
(11, 'Bina Lama', '+977000000011', '2001-06-06', '2019-08-15', 2, 3.48, 'Active'),
(12, 'Alisha Shakya', '+977000000012', '2001-02-22', '2019-08-15', 2, 3.80, 'Active'),
(13, 'Reena Aryal', '+977000000013', '2000-12-01', '2018-08-15', 2, 3.15, 'Graduated'),
(14, 'Meena Tiwari', '+977000000014', '2000-03-03', '2018-08-15', 2, 3.22, 'Graduated'),
(15, 'Anita Poudel', '+977000000015', '2001-12-02', '2019-08-15', 3, 3.55, 'Active'),
(16, 'Kiran Bista', '+977000000016', '2000-04-19', '2018-08-15', 3, 3.30, 'Graduated'),
(17, 'Sneha Joshi', '+977000000017', '2002-06-23', '2020-08-15', 3, 3.78, 'Active'),
(18, 'Sanjay Oli', '+977000000018', '2000-03-15', '2018-08-15', 3, 3.05, 'Graduated'),
(19, 'Dinesh Yadav', '+977000000019', '2000-06-30', '2018-08-15', 3, 2.90, 'Graduated'),
(20, 'Umesh Thakur', '+977000000020', '2001-04-13', '2019-08-15', 3, 3.50, 'Active'),
(21, 'Rahul Chaulagain', '+977000000021', '2001-10-26', '2019-08-15', 3, 3.58, 'Active'),
(22, 'Ramesh Khadka', '+977000000022', '1999-11-30', '2017-08-15', 4, 3.05, 'Graduated'),
(23, 'Pooja Rana', '+977000000023', '2001-08-14', '2019-08-15', 4, 3.40, 'Active'),
(24, 'Deepak Tamang', '+977000000024', '2002-03-09', '2020-08-15', 4, 2.95, 'Active'),
(25, 'Kusum Koirala', '+977000000025', '2002-08-18', '2020-08-15', 4, 3.70, 'Active'),
(26, 'Karuna KC', '+977000000026', '2002-10-10', '2020-08-15', 4, 3.60, 'Active'),
(27, 'Anju Magar', '+977000000027', '2002-11-11', '2020-08-15', 4, 3.40, 'Active'),
(28, 'Kritika Shrestha', '+977000000028', '2002-06-16', '2020-08-15', 4, 3.90, 'Active'),
(29, 'Manish Shah', '+977000000029', '2000-10-21', '2018-08-15', 5, 3.25, 'Graduated'),
(30, 'Ritu Basnet', '+977000000030', '2001-01-17', '2019-08-15', 5, 3.60, 'Active'),
(31, 'Sagar Rai', '+977000000031', '2002-07-28', '2020-08-15', 5, 3.15, 'Active'),
(32, 'Nabin Acharya', '+977000000032', '2001-11-01', '2019-08-15', 5, 3.35, 'Active'),
(33, 'Pawan Mahato', '+977000000033', '1999-01-25', '2017-08-15', 5, 3.10, 'Graduated'),
(34, 'Bibek Pokhrel', '+977000000034', '1999-08-08', '2017-08-15', 5, 3.00, 'Graduated'),
(35, 'Milan Bohara', '+977000000035', '1999-02-02', '2017-08-15', 5, 3.12, 'Graduated'),
(36, 'Asha Gurung', '+977000000036', '1999-05-05', '2017-08-15', 6, 3.50, 'Graduated'),
(37, 'Prakash KC', '+977000000037', '2000-02-11', '2018-08-15', 6, 3.20, 'Graduated'),
(38, 'Neha Maharjan', '+977000000038', '2001-09-29', '2019-08-15', 6, 3.65, 'Active'),
(39, 'Smriti Bhattarai', '+977000000039', '1999-09-09', '2017-08-15', 6, 3.55, 'Graduated'),
(40, 'Sita Chaudhary', '+977000000040', '2001-07-07', '2019-08-15', 6, 3.45, 'Active'),
(41, 'Sunita Neupane', '+977000000041', '2001-05-20', '2019-08-15', 6, 3.75, 'Active'),
(42, 'Samir Chand', '+977 9804562359', '2005-07-27', '2025-08-15', 2, 4.00, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`) VALUES
(1, 'Kunal', 'Khadka', 'kunalkhadka85@gmail.com', '$2y$10$9BCocWW7U0qBRXuToNnsme4hcS2wxjJTG4L2qYsnohvsag58fxg4K'),
(2, 'Samer', 'Chand', 'dreamsproduction9@gmail.com', '$2y$10$DX0TmBasbdMKGtw6xLTHV.PHXrsENvJXhoWNRD8sCU/Du9aK8GHMm'),
(3, 'tulsi', 'raja', 'sarbesharyal7@gmail.com', '$2y$10$YUDO/otwWGOmgW4FZ/lzUeDvqikON99OktRyNoZmfuquT.ISLkimu'),
(4, 'Kunal', 'Khadka', 'stealthwriter888@outlook.com', '$2y$10$O3aXyMIQqUH4mdUSbHJs0eqI2jtgpYcl/rNgfbAAtbcow.x5Ef2lG');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`courseID`),
  ADD KEY `departmentID` (`departmentID`),
  ADD KEY `instructorID` (`instructorID`),
  ADD KEY `semesterID` (`semesterID`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`departmentID`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`enrollmentID`),
  ADD KEY `studentID` (`studentID`),
  ADD KEY `courseID` (`courseID`);

--
-- Indexes for table `semester`
--
ALTER TABLE `semester`
  ADD PRIMARY KEY (`semesterID`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`studentID`),
  ADD KEY `departmentID` (`departmentID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `courseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `departmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `enrollment`
--
ALTER TABLE `enrollment`
  MODIFY `enrollmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `semester`
--
ALTER TABLE `semester`
  MODIFY `semesterID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `studentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `course_ibfk_1` FOREIGN KEY (`departmentID`) REFERENCES `department` (`departmentID`),
  ADD CONSTRAINT `course_ibfk_2` FOREIGN KEY (`instructorID`) REFERENCES `student_management`.`instructor` (`instructorID`),
  ADD CONSTRAINT `course_ibfk_3` FOREIGN KEY (`semesterID`) REFERENCES `semester` (`semesterID`);

--
-- Constraints for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD CONSTRAINT `enrollment_ibfk_1` FOREIGN KEY (`studentID`) REFERENCES `student` (`studentID`),
  ADD CONSTRAINT `enrollment_ibfk_2` FOREIGN KEY (`courseID`) REFERENCES `course` (`courseID`);

--
-- Constraints for table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `student_ibfk_1` FOREIGN KEY (`departmentID`) REFERENCES `department` (`departmentID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
