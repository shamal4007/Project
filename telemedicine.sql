-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 27, 2025 at 05:40 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `telemedicine`
--

-- --------------------------------------------------------

--
-- Table structure for table `consultations`
--

CREATE TABLE `consultations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `consultation_method` enum('audio','video') NOT NULL,
  `meeting_link` varchar(255) NOT NULL,
  `notification_status` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `DoctorID` int(11) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `PhoneNumber` varchar(15) DEFAULT NULL,
  `Password` varchar(255) NOT NULL,
  `RegistrationNumber` varchar(50) NOT NULL,
  `Pincode` varchar(10) DEFAULT NULL,
  `ClinicAddress` varchar(255) DEFAULT NULL,
  `City` varchar(50) DEFAULT NULL,
  `State` varchar(50) DEFAULT NULL,
  `Country` varchar(50) DEFAULT NULL,
  `Rating` decimal(2,1) DEFAULT NULL CHECK (`Rating` between 0 and 5),
  `ProfileImageURL` varchar(255) DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `IsVerified` tinyint(1) DEFAULT 0,
  `can_treat` varchar(255) NOT NULL,
  `specialization` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`DoctorID`, `FirstName`, `LastName`, `Email`, `PhoneNumber`, `Password`, `RegistrationNumber`, `Pincode`, `ClinicAddress`, `City`, `State`, `Country`, `Rating`, `ProfileImageURL`, `CreatedAt`, `UpdatedAt`, `IsVerified`, `can_treat`, `specialization`) VALUES
(4, 'Dr Sanika ', 'Bhosale', 'sanikab@gmail.com', '98765432210', '$2y$10$2Xh8TCIj1AUTSR/aQTyXKOqowNsQ6fzKPNq9MxAbRBW16ZPE9g0iy', 'M5453', '410501', 'Katraj', 'pune', 'Maharashtra', 'India', NULL, NULL, '2025-01-27 04:18:06', '2025-01-27 04:38:16', 0, 'fever, cold, cough', 'fever, cold, cough');

-- --------------------------------------------------------

--
-- Table structure for table `doctorspecializations`
--

CREATE TABLE `doctorspecializations` (
  `DoctorID` int(11) NOT NULL,
  `SpecializationID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctorspecializations`
--

INSERT INTO `doctorspecializations` (`DoctorID`, `SpecializationID`) VALUES
(4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `prescription_details` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `doctor_name` varchar(255) NOT NULL,
  `recommendations` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `prescription_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sp_dr_fields`
--

CREATE TABLE `sp_dr_fields` (
  `SpecializationID` int(11) NOT NULL,
  `SpecializationName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sp_dr_fields`
--

INSERT INTO `sp_dr_fields` (`SpecializationID`, `SpecializationName`) VALUES
(1, 'Ayurvedic'),
(2, 'Homepatic');

-- --------------------------------------------------------

--
-- Table structure for table `symptomps`
--

CREATE TABLE `symptomps` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `symptomps`
--

INSERT INTO `symptomps` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Fever', 'A temporary increase in body temperature, often due to an illness.', '2024-10-19 16:55:10'),
(2, 'Cough', 'A sudden, forceful hacking sound to release air and clear an irritation in the throat or airway.', '2024-10-19 16:55:10'),
(3, 'Cold', 'A common viral infection of the nose and throat.', '2024-10-19 16:55:10'),
(4, 'Headache', 'A pain or discomfort in the head, scalp, or neck.', '2024-10-19 16:55:10'),
(5, 'Stomach Pain', 'Pain or discomfort in the abdomen area.', '2024-10-19 16:55:10'),
(6, 'Sore Throat', 'Pain or irritation in the throat that can occur with or without swallowing.', '2024-10-19 16:55:10'),
(7, 'Body Ache', 'General discomfort or pain in muscles and joints.', '2024-10-19 16:55:10'),
(8, 'Fatigue', 'A feeling of tiredness or lack of energy.', '2024-10-19 16:55:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_number` varchar(15) NOT NULL,
  `alternate_contact_number` varchar(15) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `contact_number`, `alternate_contact_number`, `email`, `password`, `address`, `city`, `pincode`, `birthdate`, `created_at`) VALUES
(7, 'Shamal Bhujbal', '9876543210', '', 'shamal111@gmail.com', '$2y$10$6tOrJQITYU./fvA6zYWqDunhW2RB.PKpIdHT/KyL3oabrUpqqaLxe', 'PODIUM 2 BLOCK-A16, MEGAPOLIS SPLENDOUR, Sparklet Internal Rd, फेस 3, हिंजवडी राजिव गांधी इंफोटेक पार्क, हिंजवडी, पिंपरी चिंचवड, महाराष्ट्र 411057, India', 'पिंपरी चिंचवड', '410501', '1999-08-28', '2025-01-27 04:16:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`DoctorID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `RegistrationNumber` (`RegistrationNumber`);

--
-- Indexes for table `doctorspecializations`
--
ALTER TABLE `doctorspecializations`
  ADD PRIMARY KEY (`DoctorID`,`SpecializationID`),
  ADD KEY `SpecializationID` (`SpecializationID`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `sp_dr_fields`
--
ALTER TABLE `sp_dr_fields`
  ADD PRIMARY KEY (`SpecializationID`);

--
-- Indexes for table `symptomps`
--
ALTER TABLE `symptomps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `consultations`
--
ALTER TABLE `consultations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `DoctorID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sp_dr_fields`
--
ALTER TABLE `sp_dr_fields`
  MODIFY `SpecializationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `symptomps`
--
ALTER TABLE `symptomps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `consultations`
--
ALTER TABLE `consultations`
  ADD CONSTRAINT `consultations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `consultations_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`DoctorID`);

--
-- Constraints for table `doctorspecializations`
--
ALTER TABLE `doctorspecializations`
  ADD CONSTRAINT `doctorspecializations_ibfk_1` FOREIGN KEY (`DoctorID`) REFERENCES `doctors` (`DoctorID`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctorspecializations_ibfk_2` FOREIGN KEY (`SpecializationID`) REFERENCES `sp_dr_fields` (`SpecializationID`) ON DELETE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`DoctorID`),
  ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
