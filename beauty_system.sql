-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2025 at 07:25 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `beauty_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_details`
--

CREATE TABLE `admin_details` (
  `ID` int(10) NOT NULL,
  `adName` char(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `UserName` char(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `phoneNumber` varchar(10) DEFAULT NULL,
  `adEmail` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `password` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `adRegisterDate` timestamp NULL DEFAULT current_timestamp(),
  `adNIC` varchar(12) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_details`
--

INSERT INTO `admin_details` (`ID`, `adName`, `UserName`, `phoneNumber`, `adEmail`, `password`, `adRegisterDate`, `adNIC`) VALUES
(1, 'Ashrifa', 'Admin', '0779286363', 'ashr@gmail.com', '1234', '2023-03-16 07:33:18', '345678965V');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `ID` int(10) NOT NULL,
  `aptNumber` varchar(80) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `UserID` int(10) DEFAULT NULL,
  `aptDate` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `aptTime` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `applyDate` timestamp NULL DEFAULT current_timestamp(),
  `remark` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `remarkDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`ID`, `aptNumber`, `UserID`, `aptDate`, `aptTime`, `applyDate`, `remark`, `status`, `remarkDate`) VALUES
(83, '413264372', 21, '2023-09-08', '01:00 PM', '2023-08-31 10:20:07', 'sorry, unfortunately I had a funeral because of that I canceled your appointment.  ', 'Cancelled', '2023-08-31 10:22:35'),
(84, '166119289', 21, '2023-09-05', '04:00 PM', '2023-09-04 14:37:52', 'sorry, Unfortunately I am in sick.\r\nplease book another day.', 'Cancelled', '2023-09-06 15:42:56'),
(85, '489976054', 21, '2023-09-06', '01:00 PM', '2023-09-06 11:41:12', 'I accept your appointment please come your appointment time.', 'Selected', '2023-09-06 15:45:57'),
(96, '141466142', 30, '2025-05-30', '01:00 PM', '2025-05-27 12:34:15', '\r\n    ', 'Selected', '2025-05-27 12:36:24'),
(97, '513106989', 30, '2025-05-29', '01:00 PM', '2025-05-28 17:36:55', NULL, NULL, NULL),
(98, '823933200', 30, '2025-05-29', '02:00 PM', '2025-05-28 17:37:36', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `ID` int(10) NOT NULL,
  `name` varchar(120) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `email` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `phoneNumber` varchar(10) DEFAULT NULL,
  `gender` enum('Female','Male','Transgender') CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `password` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`ID`, `name`, `email`, `phoneNumber`, `gender`, `password`, `creationDate`, `updationDate`) VALUES
(21, 'Fathima Asla', 'mafasla6707@gmail.com', '0715478057', 'Female', '123', '2023-06-09 09:02:25', '2023-08-30 17:59:17'),
(27, 'Asla', 'mafasla1999@gmail.com', '0779286363', 'Female', '1234', '2023-07-03 17:59:17', '2023-07-06 15:06:24'),
(28, 'aslam', 'mamaslam@gmail.com', '1235614521', 'Male', '789', '2023-08-30 15:01:36', NULL),
(29, 'Asena', 'mhsaseena@gmail.com', '0779286365', 'Female', '582', '2023-08-30 17:34:52', '2023-08-30 17:39:25'),
(30, 'ash', 'ash12@gmail.com', '0779286362', 'Male', 'ash12', '2025-05-27 12:32:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `ID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `serviceID` int(11) DEFAULT NULL,
  `BillingID` int(11) DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `ServiceName` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`ID`, `userID`, `serviceID`, `BillingID`, `postingDate`, `ServiceName`) VALUES
(33, 21, 2, 232052904, '2023-09-06 13:45:24', 'Charcoal Facial'),
(34, 21, 5, 232052904, '2023-09-06 13:45:25', 'Hair cutting'),
(35, 28, 5, 477942438, '2023-09-06 13:46:37', 'Hair cutting'),
(36, 30, 5, 909452508, '2025-05-28 20:03:16', 'Deluxe Pedicure'),
(37, 30, 9, 909452508, '2025-05-28 20:03:16', 'Layer Haircut'),
(38, 30, 10, 909452508, '2025-05-28 20:03:16', ' Hair Rebonding');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `pageId` int(10) NOT NULL,
  `pageType` varchar(200) DEFAULT NULL,
  `pageTitle` varchar(100) DEFAULT NULL,
  `pageDescription` varchar(5000) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `mobileNumber` bigint(10) DEFAULT NULL,
  `updationDate` date DEFAULT NULL,
  `Timing` varchar(200) NOT NULL,
  `parlorAddress` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`pageId`, `pageType`, `pageTitle`, `pageDescription`, `Email`, `mobileNumber`, `updationDate`, `Timing`, `parlorAddress`) VALUES
(1, 'aboutUS', 'ABOUT_US', 'Our main focus is on quality and hygiene. Our Parlor is well equipped with advanced technology equipment and provides best quality services. Our staff is well trained and experienced, offering more.....', NULL, NULL, '2023-01-19', '', NULL),
(2, 'ContactUs', 'CONTACT US', NULL, 'beauty@gmail.com', 1234567890, '2023-03-16', '8.00 AM to 9.00 PM', '34/12,\r\nMadawala Bazaar,\r\nkandy.');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `serviceId` int(10) NOT NULL,
  `serviceName` varchar(200) DEFAULT NULL,
  `Cost` int(10) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `ServiceDescription` varchar(1000) DEFAULT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`serviceId`, `serviceName`, `Cost`, `creationDate`, `ServiceDescription`, `image`) VALUES
(1, 'Facial', 2000, '2025-05-17 13:40:42', '                                                        A facial is a family of skin care treatments for the face, including steam, exfoliation (physical and chemical), extraction, creams, lotions, facial masks, peels, and massage.                                                                                    ', '1748424782_b9fb9d37bdf15a699bc071ce49baea531652852364.jpg'),
(2, 'Fruit Facial', 1000, '2025-05-17 13:48:15', '                            ', '1748424794_c362f21370120580f5779a2d019392851652852555.jpg'),
(3, 'Charcoal Facial', 3500, '2025-05-18 04:56:43', '                            Activated charcoal is created from bone char, coconut shells, peat, petroleum coke, coal, olive pits, bamboo, or sawdust. It is in the form of a fine black dust that is produced when regular charcoal is activated by exposing it to very high temperatures. This is done to alter its internal structure and increase its surface area to increase absorbability. The charcoal that you get after it has undergone this process is very porous.                            ', ''),
(4, 'Deluxe Manicure', 4000, '2025-05-18 08:34:19', 'A luxurious treatment including a soak and moisturizing exfoliation, cuticle work, nails clipped and filed, hard skin is removed (pedicure) and a renewing mask is applied. A short massage and your nails are buffed and ready to paint.', ''),
(5, 'Deluxe Pedicure', 5000, '2025-05-19 15:55:03', 'A luxurious treatment including a soak and moisturizing exfoliation, cuticle work, nails clipped and filed, hard skin is removed (pedicure) and a renewing mask is applied. A short massage and your nails are buffed and ready to paint.', ''),
(6, 'Normal Manicure', 2500, '2025-05-20 14:26:36', 'A luxurious treatment including a soak and moisturizing exfoliation, cuticle work, nails clipped and filed, hard skin is removed (pedicure) and a renewing mask is applied. A short massage and your nails are buffed and ready to paint.', ''),
(7, 'Normal pedicure', 2500, '2025-05-20 14:28:29', 'A luxurious treatment including a soak and moisturizing exfoliation, cuticle work, nails clipped and filed, hard skin is removed (pedicure) and a renewing mask is applied. A short massage and your nails are buffed and ready to paint.', ''),
(8, 'U-Shape Hair Cut', 3500, '2025-05-20 14:33:42', 'U-Shape Hair Cut', ''),
(9, 'Layer Haircut', 4500, '2025-05-20 14:33:42', 'Layer Haircut', ''),
(10, ' Hair Rebonding', 8000, '2025-05-20 14:43:19', 'Hair Rebonding is a chemical process that changes your hair\'s natural texture and creates a smooth, straight style. It\'s also called chemical straightening. Hair Rebonding is typically performed by a licensed cosmetologist at your local hair salon.', ''),
(11, 'Loreal Hair Color (full)', 8000, '2023-09-06 14:43:19', 'L\'Oréal Paris permanent hair-dye combines long-lasting color, safety and 100% grey coverage. Our mission is to empower women with hair color and reveal on the outside who they are on the inside, instantly and overtime.', ''),
(12, 'Body Spa', 5000, '2023-09-06 14:46:43', 'It is typically a massage spa therapy that helps reduce pain. The technique involves using fingertips, palm, elbow, or even feet to apply firm pressure on certain body parts or acupoint to encourage blood flow and promote healing.', ''),
(13, 'Aroma Oil Message Therapy.', 7000, '2023-09-06 14:48:41', 'Aroma Oil Massage Therapy Aroma Oil Massage Therapy Aroma Oil Massage Therapy Aroma Oil Massage Therapy Aroma Oil Massage', ''),
(16, 'pink facial', 5250, '2025-05-28 09:15:48', 'pink facial', '366a34c73947f04258264a75efffdced1748423748.jpg'),
(17, 'hair color', 5237, '2025-05-28 17:52:04', 'dfgdghg', 'eaa311cd2d8fde9c3b8b5a244eda582a1748454724.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `service_time`
--

CREATE TABLE `service_time` (
  `seTime_ID` int(10) NOT NULL,
  `serviceTime` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_time`
--

INSERT INTO `service_time` (`seTime_ID`, `serviceTime`) VALUES
(6, '01:00 PM'),
(7, '02:00 PM'),
(8, '03:00 PM'),
(9, '04:00 PM'),
(10, '05:00 PM'),
(11, '06:00 PM'),
(12, '07:00 PM'),
(1, '08:00 AM  '),
(13, '08:00 PM'),
(2, '09:00 AM'),
(3, '10:00 AM'),
(4, '11:00 AM'),
(5, '12:00 PM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_details`
--
ALTER TABLE `admin_details`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `adNIC` (`adNIC`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`pageId`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`serviceId`);

--
-- Indexes for table `service_time`
--
ALTER TABLE `service_time`
  ADD PRIMARY KEY (`seTime_ID`),
  ADD UNIQUE KEY `serviceTime` (`serviceTime`),
  ADD KEY `serviceTime_3` (`serviceTime`);
ALTER TABLE `service_time` ADD FULLTEXT KEY `serviceTime_2` (`serviceTime`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_details`
--
ALTER TABLE `admin_details`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `pageId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `serviceId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `service_time`
--
ALTER TABLE `service_time`
  MODIFY `seTime_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
