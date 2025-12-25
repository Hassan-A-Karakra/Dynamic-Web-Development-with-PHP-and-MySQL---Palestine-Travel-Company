-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2025 at 09:24 PM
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
-- Database: `travel_company`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `trip_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `num_travelers` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `card_number` varchar(20) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `special_requests` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `trip_id`, `customer_name`, `customer_email`, `customer_phone`, `num_travelers`, `total_amount`, `payment_method`, `card_number`, `booking_date`, `special_requests`) VALUES
(1, 1, 'HASSAN KARAKRA', 'hassankarakra388@gmail.com', '5958786591', 7, 3150.00, 'Master Card', '1111', '2025-12-14 19:16:17', 'hassan karakra');

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `trip_id` int(11) NOT NULL,
  `trip_name` varchar(200) NOT NULL,
  `destination` varchar(200) NOT NULL,
  `duration_days` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `available_seats` int(11) NOT NULL,
  `description` text NOT NULL,
  `itinerary` text NOT NULL,
  `inclusions` text NOT NULL,
  `exclusions` text NOT NULL,
  `requirements` text NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`trip_id`, `trip_name`, `destination`, `duration_days`, `price`, `start_date`, `end_date`, `available_seats`, `description`, `itinerary`, `inclusions`, `exclusions`, `requirements`, `image_url`) VALUES
(1, 'Jerusalem Holy Tour', 'Jerusalem', 3, 450.00, '2025-01-10', '2025-01-12', 13, 'Explore the spiritual and historical landmarks of Jerusalem.', 'Day 1: Arrival and Old City tour|Day 2: Al-Aqsa Mosque and Dome of the Rock|Day 3: Church of the Holy Sepulchre', 'Hotel accommodation|Breakfast|Professional tour guide|Transportation', 'Lunch meals|Personal expenses|Tips', 'Valid passport|Comfortable shoes|Moderate fitness level', 'images/Jerusalem.png'),
(2, 'Bethlehem Cultural Trip', 'Bethlehem', 2, 300.00, '2025-02-05', '2025-02-06', 25, 'Discover the cultural heritage of Bethlehem.', 'Day 1: Church of the Nativity|Day 2: Shepherds Field and local markets', 'Hotel|Breakfast|Transportation|Tour guide', 'Lunch|Souvenirs|Personal expenses', 'Valid ID|Comfortable clothes', 'images/bethlehem.jpg'),
(3, 'Ramallah Modern Life Tour', 'Ramallah', 2, 350.00, '2025-03-01', '2025-03-02', 18, 'Experience the modern life and culture of Ramallah.', 'Day 1: City center and museums|Day 2: Cultural cafes and parks', 'Hotel|Breakfast|Transportation', 'Lunch|Shopping|Tips', 'Valid ID|Walking shoes', 'images/ramallah.jpg'),
(4, 'Jericho and Dead Sea Adventure', 'Jericho', 3, 600.00, '2025-04-10', '2025-04-12', 22, 'Adventure and relaxation at the lowest point on Earth.', 'Day 1: Jericho city tour|Day 2: Dead Sea swim|Day 3: Hiking and departure', 'Hotel|Meals|Transportation|Tour guide', 'Spa services|Personal expenses', 'Fitness level|Swimwear', 'images/jericho.jpg'),
(5, 'Hebron Heritage Tour', 'Hebron', 2, 320.00, '2025-05-05', '2025-05-06', 15, 'Explore the historical city of Hebron.', 'Day 1: Old City markets|Day 2: Abraham Mosque visit', 'Hotel|Breakfast|Transportation', 'Lunch|Souvenirs', 'Valid ID', 'images/hebron.jpg'),
(6, 'Nablus History and Culture', 'Nablus', 3, 400.00, '2025-06-15', '2025-06-17', 20, 'Discover the ancient history of Nablus.', 'Day 1: Old City tour|Day 2: Mount Gerizim|Day 3: Soap factories', 'Hotel|Meals|Transportation', 'Shopping|Tips', 'Comfortable shoes', 'images/nablus.jpg'),
(7, 'Gaza Beach Weekend', 'Gaza', 3, 500.00, '2025-07-01', '2025-07-03', 30, 'Relax at the beautiful Gaza beach.', 'Day 1: Beach leisure|Day 2: Boat trip|Day 3: Shopping', 'Hotel|Meals|Beach access', 'Water sports|Snacks', 'Swimwear|ID', 'images/gaza.jpg'),
(8, 'Palestine Grand Tour', 'Multiple Cities', 10, 1500.00, '2025-08-01', '2025-08-10', 10, 'Complete tour across major Palestinian cities.', 'Day 1: Jerusalem|Day 2: Bethlehem|Day 3: Hebron|Day 4: Jericho|Day 5: Nablus|Day 6: Ramallah|Day 7: Gaza|Day 8: Free day|Day 9: Shopping|Day 10: Departure', 'Hotels|All meals|Transportation|Tour guide|Entrance fees', 'International flights|Personal expenses', 'Valid passport|High fitness level', 'images/palestine.jpg'),
(9, 'Religious Pilgrimage Tour', 'Jerusalem & Bethlehem', 7, 1200.00, '2025-09-10', '2025-09-16', 12, 'Spiritual journey to the most sacred places.', 'Day 1: Arrival|Day 2: Al-Aqsa Mosque|Day 3: Bethlehem|Day 4: Nazareth|Day 5: Jericho|Day 6: Free day|Day 7: Departure', 'Hotels|Meals|Transportation|Religious guide', 'Personal purchases|Tips', 'Valid passport', 'images/religious.jpg'),
(10, 'Winter Cultural Escape', 'Jerusalem & Ramallah', 5, 850.00, '2025-12-05', '2025-12-09', 16, 'Enjoy winter vibes in Jerusalem and Ramallah.', 'Day 1: Arrival|Day 2: Jerusalem tour|Day 3: Ramallah museums|Day 4: Cafes and shopping|Day 5: Departure', 'Hotel|Breakfast|Transportation', 'Lunch|Shopping', 'Warm clothes|Comfortable shoes', 'images/winter.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `fk_trip` (`trip_id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`trip_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `trip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_trip` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`trip_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
