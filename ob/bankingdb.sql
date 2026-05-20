
SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


create database bankingdb;
use bankingdb;

CREATE TABLE IF NOT EXISTS `accounts` (
  `acc_type` varchar(50) NOT NULL,
  `minbalance` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`acc_type`, `minbalance`) VALUES
('A', '35');

-- --------------------------------------------------------

--
-- Table structure for table `complaint`
--

CREATE TABLE IF NOT EXISTS `complaint` (
  `slno` int(250) NOT NULL,
  `comp_to` varchar(20) NOT NULL,
  `comp_from` varchar(50) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `complaint` varchar(750) NOT NULL,
  `comp_date` datetime NOT NULL,
  PRIMARY KEY (`comp_to`,`comp_from`,`subject`,`complaint`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `complaint`
--


-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE IF NOT EXISTS `customer` (
  `custid` varchar(200) NOT NULL,
  `first_name` varchar(200) NOT NULL,
  `last_name` varchar(200) NOT NULL,
  `age` varchar(3) NOT NULL,
  `address` varchar(200) NOT NULL,
  `country` varchar(15) NOT NULL,
  `email` varchar(200) NOT NULL,
  `sex` varchar(15) NOT NULL,
  `contact_number` varchar(200) NOT NULL,
  `acc_number` varchar(200) NOT NULL,
  `balance` float NOT NULL,
  `acc_type` varchar(200) NOT NULL,
  `opendate` date NOT NULL,
  PRIMARY KEY (`custid`,`acc_number`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`custid`, `first_name`, `last_name`, `age`, `address`, `country`, `email`, `sex`, `contact_number`, `acc_number`, `balance`, `acc_type`, `opendate`) VALUES
('10001', 'Nischitha', 'Udupa', '20', 'Mangalore', 'Dfgd', 'nischitha@yahoo.co.in', 'Female', '234234', '600001', -48, 'A', '2009-04-04'),
('10002', 'Elam', 'P', '21', 'Mangalore', 'Dfgd', 'elam_jp@yahoo.com', 'Male', '4537565', '600002', 6035.5, 'A', '2013-06-10');

-- --------------------------------------------------------

--
-- Table structure for table `found_tran`
--

CREATE TABLE IF NOT EXISTS `found_tran` (
  `deb_acct_no` varchar(50) NOT NULL,
  `cre_acct_no` int(20) NOT NULL,
  `date` datetime NOT NULL,
  `balance` int(50) NOT NULL,
  `deb_amount` int(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `found_tran`
--

INSERT INTO `found_tran` (`deb_acct_no`, `cre_acct_no`, `date`, `balance`, `deb_amount`) VALUES
('', 10002, '0000-00-00 00:00:00', 6000, 66),
('', 10002, '0000-00-00 00:00:00', 89, 89),
('', 10002, '0000-00-00 00:00:00', 5656, 56),
('10001', 10002, '0000-00-00 00:00:00', 9000, 7000),
('10001', 10002, '0000-00-00 00:00:00', 9000, 7000),
('10001', 10002, '0000-00-00 00:00:00', 5000, 3000),
('10001', 10002, '0000-00-00 00:00:00', 5000, 3000),
('10001', 10002, '0000-00-00 00:00:00', 5000, 900),
('10001', 0, '0000-00-00 00:00:00', 4100, 100),
('10001', 0, '0000-00-00 00:00:00', 4000, 100),
('10001', 10002, '0000-00-00 00:00:00', 3900, 100),
('10001', 10002, '0000-00-00 00:00:00', 3800, 100),
('10001', 10002, '0000-00-00 00:00:00', 3700, 100),
('10001', 10002, '0000-00-00 00:00:00', 3700, 100),
('10001', 10002, '0000-00-00 00:00:00', 3600, 100),
('10001', 10004, '0000-00-00 00:00:00', 9420, 5),
('10001', 10004, '0000-00-00 00:00:00', 9420, 5),
('10001', 10004, '0000-00-00 00:00:00', 9420, 5),
('10001', 10002, '0000-00-00 00:00:00', 9415, 5),
('10001', 0, '0000-00-00 00:00:00', 4798, 25),
('10001', 10002, '0000-00-00 00:00:00', 4773, 200),
('10001', 10002, '0000-00-00 00:00:00', 4773, 200),
('10001', 0, '2013-10-18 00:00:00', 3743, 0),
('10001', 0, '2013-10-18 00:00:00', 3743, 0),
('10001', 0, '2013-10-18 00:00:00', 3577, 542),
('10001', 10002, '2013-10-18 00:00:00', 3035, 3000),
('10001', 10002, '2013-10-24 00:00:00', 35, 0);

-- --------------------------------------------------------

--
-- Table structure for table `interest`
--

CREATE TABLE IF NOT EXISTS `interest` (
  `acc_num` int(20) NOT NULL,
  `date` date NOT NULL,
  `old_bal` float NOT NULL,
  `interest` float NOT NULL,
  `tot_bal` float NOT NULL,
  PRIMARY KEY (`acc_num`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `interest`
--

INSERT INTO `interest` (`acc_num`, `date`, `old_bal`, `interest`, `tot_bal`) VALUES
(600001, '2014-04-05', 3738, 226, 3964),
(600002, '2014-06-10', 35, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `loan`
--

CREATE TABLE IF NOT EXISTS `loan` (
  `custid` int(20) NOT NULL,
  `loan_type` varchar(50) NOT NULL,
  `loan_amount` int(20) NOT NULL,
  `duration` int(4) NOT NULL,
  `name` varchar(25) NOT NULL,
  `address` varchar(150) NOT NULL,
  `profession` varchar(20) NOT NULL,
  `income` int(20) NOT NULL,
  `tele` int(25) NOT NULL,
  `email` varchar(30) NOT NULL,
  `requestdate` date NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`custid`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `loan`
--

INSERT INTO `loan` (`custid`, `loan_type`, `loan_amount`, `duration`, `name`, `address`, `profession`, `income`, `tele`, `email`, `requestdate`, `status`) VALUES
(0, 'Sb', 500, 12, '', '', 'Salaried', 3252345, 0, '', '2013-06-10', 'pending'),
(10001, 'Sb', 500, 12, 'Nischitha', 'Mangalore', 'Salaried', 768768, 234234, 'nischitha@yahoo.co.in', '2013-06-10', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `loan_accept`
--

CREATE TABLE IF NOT EXISTS `loan_accept` (
  `cust_id` int(20) NOT NULL,
  `loan_id` int(20) NOT NULL,
  `type` varchar(100) NOT NULL,
  `amount` int(50) NOT NULL,
  `duration` int(20) NOT NULL,
  `start_date` date NOT NULL,
  `monthly_inst` int(20) NOT NULL,
  PRIMARY KEY (`cust_id`,`loan_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `loan_accept`
--

INSERT INTO `loan_accept` (`cust_id`, `loan_id`, `type`, `amount`, `duration`, `start_date`, `monthly_inst`) VALUES
(10001, 20000, 'Other', 1000, 12, '2013-04-05', 83);

-- --------------------------------------------------------

--
-- Table structure for table `loan_paid`
--

CREATE TABLE IF NOT EXISTS `loan_paid` (
  `cust_id` int(20) NOT NULL,
  `loan_id` int(20) NOT NULL,
  `insta_date` date NOT NULL,
  `pay_date` date NOT NULL,
  `due_amount` int(20) NOT NULL,
  `inst_amount` int(20) NOT NULL,
  `balance` int(50) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `loan_paid`
--

INSERT INTO `loan_paid` (`cust_id`, `loan_id`, `insta_date`, `pay_date`, `due_amount`, `inst_amount`, `balance`, `status`) VALUES
(10001, 20000, '2013-07-10', '2013-06-10', 0, 83, 170, 11),
(10001, 20000, '2013-07-10', '2013-06-10', 0, 83, 253, 10),
(10001, 20000, '2013-07-10', '2013-06-10', 0, 83, 336, 9),
(10001, 20000, '2013-07-10', '2013-06-10', 0, 83, 419, 8),
(10001, 20000, '2013-07-10', '2013-06-10', 0, 83, 502, 7),
(10001, 20000, '2013-07-10', '2013-06-10', 0, 83, 585, 6),
(10001, 20000, '2013-07-10', '2013-06-10', 0, 83, 668, 5),
(10001, 20000, '2013-05-05', '2013-06-06', 0, 83, 1000, 1),
(10001, 20000, '2013-02-06', '2013-06-10', 0, 83, 834, 3),
(10001, 20000, '2013-07-06', '2013-06-06', 0, 83, 917, 2),
(10001, 20000, '2013-02-10', '2013-06-10', 0, 83, 751, 4),
(10001, 20000, '2013-07-10', '2013-06-10', 0, 83, 87, 12),
(10001, 20000, '2013-07-10', '2013-10-18', 0, 83, 4, 13),
(10001, 20000, '2013-11-17', '2013-10-18', 0, 83, -79, 14),
(10001, 20000, '2013-11-17', '2013-10-24', 0, 83, -162, 15),
(10001, 20000, '2013-11-23', '0000-00-00', 0, 0, -245, 16);

-- --------------------------------------------------------

--
-- Table structure for table `loan_type`
--

CREATE TABLE IF NOT EXISTS `loan_type` (
  `loan_type` varchar(100) NOT NULL,
  `duration` varchar(20) NOT NULL,
  `loan_amount` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `loan_type`
--

INSERT INTO `loan_type` (`loan_type`, `duration`, `loan_amount`) VALUES
('Sb', '12', '500');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE IF NOT EXISTS `login` (
  `user_name` varchar(200) NOT NULL DEFAULT '0',
  `user_password` varchar(200) NOT NULL DEFAULT '0',
  `user_type` varchar(200) DEFAULT '0',
  `question` varchar(200) NOT NULL,
  `ans` varchar(50) NOT NULL,
  PRIMARY KEY (`user_name`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`user_name`, `user_password`, `user_type`, `question`, `ans`) VALUES
('10001', 'nish', 'Customer', 'What Make Was Your First Car Or Bike ?', 'Pep'),
('10002', '266603', 'Customer', 'What Make Was Your First Car Or Bike ?', 'Car'),
('Admin', 'admin', 'Administrator', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `rejected_information`
--

CREATE TABLE IF NOT EXISTS `rejected_information` (
  `cust_id` varchar(20) NOT NULL,
  `information` varchar(500) NOT NULL,
  PRIMARY KEY (`cust_id`,`information`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rejected_information`
--


-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE IF NOT EXISTS `transactions` (
  `tranid` varchar(200) NOT NULL,
  `trantype` varchar(200) NOT NULL,
  `tranmethod` varchar(200) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `cheque_num` varchar(25) NOT NULL,
  `acc_num` varchar(200) NOT NULL,
  `amount` varchar(200) NOT NULL,
  `current_balance` float NOT NULL,
  `remarks` varchar(200) NOT NULL,
  `custid` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`tranid`, `trantype`, `tranmethod`, `date`, `cheque_num`, `acc_num`, `amount`, `current_balance`, `remarks`, `custid`) VALUES
('9007', 'Deposit', 'Cash', '2013-04-05 00:00:00', '', '600001', '500', 3737.59, '', '10001'),
('9006', 'Deposit', 'Cash', '2012-04-05 00:00:00', '', '600001', '500', 3237.59, '', '10001'),
('9005', 'Deposit', 'Cash', '2012-04-05 00:00:00', '', '600001', '500', 2737.59, '', '10001'),
('9004', 'Deposit', 'Cash', '2011-04-05 00:00:00', '', '600001', '700', 2237.59, '', '10001'),
('9003', 'Deposit', 'Cash', '2010-04-05 00:00:00', '', '600001', '400', 1437.45, '', '10001'),
('9002', 'Deposit', 'Cash', '2010-04-05 00:00:00', '', '600001', '1000', 1037.45, '', '10001'),
('9001', 'Deposit', 'Cash', '2009-04-04 00:00:00', '', '600001', '500', 2537.45, '', '10001'),
('9000', 'Deposit', 'Cash', '2009-04-04 00:00:00', '', '600001', '2000', 2037.45, '', '10001');
