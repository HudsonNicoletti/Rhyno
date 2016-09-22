/*
Navicat MySQL Data Transfer

Source Server         : 127.0.0.1
Source Server Version : 50617
Source Host           : 127.0.0.1:3306
Source Database       : rhino

Target Server Type    : MYSQL
Target Server Version : 50617
File Encoding         : 65001

Date: 2016-09-22 17:09:23
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for assignments
-- ----------------------------
DROP TABLE IF EXISTS `assignments`;
CREATE TABLE `assignments` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `project` int(10) NOT NULL,
  `member` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of assignments
-- ----------------------------
INSERT INTO `assignments` VALUES ('10', '1', '22');
INSERT INTO `assignments` VALUES ('11', '1', '1');
INSERT INTO `assignments` VALUES ('12', '1', '20');
INSERT INTO `assignments` VALUES ('13', '1', '24');
INSERT INTO `assignments` VALUES ('14', '1', '28');
INSERT INTO `assignments` VALUES ('15', '2', '22');
INSERT INTO `assignments` VALUES ('16', '2', '25');
INSERT INTO `assignments` VALUES ('17', '2', '1');
INSERT INTO `assignments` VALUES ('18', '2', '20');
INSERT INTO `assignments` VALUES ('19', '2', '24');
INSERT INTO `assignments` VALUES ('20', '2', '21');
INSERT INTO `assignments` VALUES ('21', '2', '27');
INSERT INTO `assignments` VALUES ('22', '2', '26');
INSERT INTO `assignments` VALUES ('23', '2', '28');
INSERT INTO `assignments` VALUES ('40', '3', '22');
INSERT INTO `assignments` VALUES ('41', '3', '25');
INSERT INTO `assignments` VALUES ('42', '3', '1');
INSERT INTO `assignments` VALUES ('43', '3', '20');
INSERT INTO `assignments` VALUES ('44', '3', '24');
INSERT INTO `assignments` VALUES ('45', '3', '21');
INSERT INTO `assignments` VALUES ('46', '3', '27');
INSERT INTO `assignments` VALUES ('47', '3', '26');
INSERT INTO `assignments` VALUES ('48', '3', '28');
INSERT INTO `assignments` VALUES ('49', '3', '29');
INSERT INTO `assignments` VALUES ('50', '4', '22');
INSERT INTO `assignments` VALUES ('51', '4', '25');
INSERT INTO `assignments` VALUES ('52', '4', '1');
INSERT INTO `assignments` VALUES ('53', '4', '20');
INSERT INTO `assignments` VALUES ('54', '4', '24');
INSERT INTO `assignments` VALUES ('55', '4', '21');
INSERT INTO `assignments` VALUES ('56', '9013477', '22');
INSERT INTO `assignments` VALUES ('57', '9013477', '25');
INSERT INTO `assignments` VALUES ('58', '9013477', '1');
INSERT INTO `assignments` VALUES ('59', '9013477', '20');
INSERT INTO `assignments` VALUES ('60', '9013477', '24');
INSERT INTO `assignments` VALUES ('61', '9013477', '21');
INSERT INTO `assignments` VALUES ('62', '9013477', '27');
INSERT INTO `assignments` VALUES ('63', '9013477', '26');
INSERT INTO `assignments` VALUES ('64', '9013477', '28');
INSERT INTO `assignments` VALUES ('65', '9013477', '29');
INSERT INTO `assignments` VALUES ('75', '9', '1');
INSERT INTO `assignments` VALUES ('76', '9', '24');

-- ----------------------------
-- Table structure for clients
-- ----------------------------
DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) NOT NULL,
  `name` varchar(60) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `domain` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `country` varchar(60) DEFAULT NULL,
  `city` varchar(60) DEFAULT NULL,
  `state` varchar(60) DEFAULT NULL,
  `image` varchar(60) DEFAULT NULL,
  `vat` varchar(255) DEFAULT NULL,
  `currency` int(1) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of clients
-- ----------------------------
INSERT INTO `clients` VALUES ('3', '13', 'Danielle Sanchez', '+1-202-555-0164', null, '85 3rd Drive  ', '60446', 'US', 'Romeoville', 'IL', 'dd231e9bf8e6.jpg', '1234567WA', '3', 'Sanches Enterprizes', 'CEO');
INSERT INTO `clients` VALUES ('4', '14', 'Kathy Spencer', '+1-202-555-0146', 'afrouk.com', '119 South Circle', '02038', 'US', 'Franklin', 'MA', '12f051bc7dba.jpg', '', '29', '', '');
INSERT INTO `clients` VALUES ('5', '15', 'Bryan Price', '+1-202-555-0155', '', '9885 Parker Ave.  , FL ', '32780', 'US', 'Titusville', 'FL', '14ce802d1367.jpg', '', '29', '', '');
INSERT INTO `clients` VALUES ('6', '16', 'Ethan Parker', '', 'parker.com', '', '', '', '', '', '3f2ba96d856d.jpg', '', '1', 'Prks', 'CFO');
INSERT INTO `clients` VALUES ('7', '18', 'Ethan Hayes', '', '', '', '', '', '', '', '97f61b3f5f79.jpg', '', '29', 'Developer Trade', 'CEO');

-- ----------------------------
-- Table structure for currencies
-- ----------------------------
DROP TABLE IF EXISTS `currencies`;
CREATE TABLE `currencies` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `code` varchar(4) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of currencies
-- ----------------------------
INSERT INTO `currencies` VALUES ('1', 'AUD', 'Australia Dollar');
INSERT INTO `currencies` VALUES ('2', 'BGN', 'Bulgaria Lev');
INSERT INTO `currencies` VALUES ('3', 'BRL', 'Brazil Real');
INSERT INTO `currencies` VALUES ('4', 'CAD', 'Canada Dollar');
INSERT INTO `currencies` VALUES ('5', 'CHF', 'Switzerland Franc');
INSERT INTO `currencies` VALUES ('6', 'CNY', 'China Yuan Renminbi');
INSERT INTO `currencies` VALUES ('7', 'CZK', 'Czech Republic Koruna');
INSERT INTO `currencies` VALUES ('8', 'DKK', 'Denmark Krone');
INSERT INTO `currencies` VALUES ('9', 'EUR', 'Euro Member Countries');
INSERT INTO `currencies` VALUES ('10', 'GBP', 'United Kingdom Pound');
INSERT INTO `currencies` VALUES ('11', 'HKD', 'Hong Kong Dollar');
INSERT INTO `currencies` VALUES ('12', 'HRK', 'Croatia Kuna');
INSERT INTO `currencies` VALUES ('13', 'HUF', 'Hungary Forint');
INSERT INTO `currencies` VALUES ('14', 'IDR', 'Indonesia Rupiah');
INSERT INTO `currencies` VALUES ('15', 'ILS', 'Israel Shekel');
INSERT INTO `currencies` VALUES ('16', 'INR', 'India Rupee');
INSERT INTO `currencies` VALUES ('17', 'JPY', 'Japan Yen');
INSERT INTO `currencies` VALUES ('18', 'KRW', 'Korea (South) Won');
INSERT INTO `currencies` VALUES ('19', 'MXN', 'Mexico Peso');
INSERT INTO `currencies` VALUES ('20', 'MYR', 'Malaysia Ringgit');
INSERT INTO `currencies` VALUES ('21', 'NOK', 'Norway Krone');
INSERT INTO `currencies` VALUES ('22', 'NZD', 'New Zealand Dollar');
INSERT INTO `currencies` VALUES ('23', 'PHP', 'Philippines Peso');
INSERT INTO `currencies` VALUES ('24', 'PLN', 'Poland Zloty');
INSERT INTO `currencies` VALUES ('25', 'RON', 'Romania New Leu');
INSERT INTO `currencies` VALUES ('26', 'RUB', 'Russia Ruble');
INSERT INTO `currencies` VALUES ('27', 'SEK', 'Sweden Krona');
INSERT INTO `currencies` VALUES ('28', 'SGD', 'Singapore Dollar');
INSERT INTO `currencies` VALUES ('29', 'USD', 'American Dollar');

-- ----------------------------
-- Table structure for departments
-- ----------------------------
DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `department` varchar(60) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of departments
-- ----------------------------
INSERT INTO `departments` VALUES ('7', 'All Members');
INSERT INTO `departments` VALUES ('8', 'Backend');
INSERT INTO `departments` VALUES ('9', 'Frontend');
INSERT INTO `departments` VALUES ('10', 'Ui Design');

-- ----------------------------
-- Table structure for department_members
-- ----------------------------
DROP TABLE IF EXISTS `department_members`;
CREATE TABLE `department_members` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `department` int(10) NOT NULL,
  `member` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of department_members
-- ----------------------------
INSERT INTO `department_members` VALUES ('8', '8', '1');
INSERT INTO `department_members` VALUES ('9', '8', '24');
INSERT INTO `department_members` VALUES ('26', '10', '25');
INSERT INTO `department_members` VALUES ('27', '10', '21');
INSERT INTO `department_members` VALUES ('39', '9', '22');
INSERT INTO `department_members` VALUES ('40', '9', '1');
INSERT INTO `department_members` VALUES ('41', '9', '20');
INSERT INTO `department_members` VALUES ('96', '7', '22');
INSERT INTO `department_members` VALUES ('97', '7', '25');
INSERT INTO `department_members` VALUES ('98', '7', '1');
INSERT INTO `department_members` VALUES ('99', '7', '20');
INSERT INTO `department_members` VALUES ('100', '7', '24');
INSERT INTO `department_members` VALUES ('101', '7', '21');
INSERT INTO `department_members` VALUES ('102', '7', '27');
INSERT INTO `department_members` VALUES ('103', '7', '26');
INSERT INTO `department_members` VALUES ('104', '7', '28');
INSERT INTO `department_members` VALUES ('105', '7', '29');

-- ----------------------------
-- Table structure for estimate_items
-- ----------------------------
DROP TABLE IF EXISTS `estimate_items`;
CREATE TABLE `estimate_items` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(255) NOT NULL,
  `estimate` int(10) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `amount` int(10) DEFAULT NULL,
  `price` decimal(10,0) DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of estimate_items
-- ----------------------------
INSERT INTO `estimate_items` VALUES ('6', 'ITM5465465', '8', 'Lacinia unc llam risus', 'Lacinia unc llam risus', '66', '2395');
INSERT INTO `estimate_items` VALUES ('7', 'ITM5465466', '12', 'fadsfadsf', 'adsfsdfa', '10', '230');
INSERT INTO `estimate_items` VALUES ('8', 'ITM5465469', '1974735', 'TEST ITEM', 'HELLO', '9', '100');
INSERT INTO `estimate_items` VALUES ('11', 'ITM5465462', '13', 'sdfhjhj', 'jhjkfhj', '66', '220');
INSERT INTO `estimate_items` VALUES ('13', 'ITM8768143', '15', 'Nislnam ', 'Nislnam egestas laoreet nam entum odiophas iam ibulum aesent rosed. Lacinia conseq convalli tempusp ipsump sed. Maurisin facilis tur magnis mauris massama. Ris duis ras tdonec neque mi ulla ctetur sceleris egesta gsed lacusp.', '7', '777');
INSERT INTO `estimate_items` VALUES ('14', 'ITM17734.4', '12', 'suspendi ', 'Scum lum suspendi oin ipsumnam mstut. Odio ut disse quam quamin proin congued sociis itor. Sapiendo aptent laoreet nulla venenat tempus liquam. Justonul orem vel ctetur pulvinar felisq facilis nas luctus bus auctorpr lobortis.', '15', '199');

-- ----------------------------
-- Table structure for estimate_requests
-- ----------------------------
DROP TABLE IF EXISTS `estimate_requests`;
CREATE TABLE `estimate_requests` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `project` int(10) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `text` text,
  `budget` int(10) DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `date` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of estimate_requests
-- ----------------------------
INSERT INTO `estimate_requests` VALUES ('1', '3', 'dasdasdad', null, '100000', '', '2016-09-21 19:45:27');

-- ----------------------------
-- Table structure for estimate_reviews
-- ----------------------------
DROP TABLE IF EXISTS `estimate_reviews`;
CREATE TABLE `estimate_reviews` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `estimate` int(10) NOT NULL,
  `text` text,
  `date` datetime DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of estimate_reviews
-- ----------------------------
INSERT INTO `estimate_reviews` VALUES ('1', '12', 'Gravida quam disse nulla porta lus volutp enimsed. Lobortis volutpa purusp proin congued pornam dumin. Rfusce urnavest tate lum tristi nislin lus himenaeo lobortis leoetiam idnulla egestas ipsumma adipis imperdie iaculi mauris ulum uis.', '2016-09-20 21:11:43');
INSERT INTO `estimate_reviews` VALUES ('2', '8', 'Waaaaaaaay to pricy', '2016-09-20 21:51:09');
INSERT INTO `estimate_reviews` VALUES ('3', '8', 'Justov ent lacusp quiscras metusd eratetia magnap teger. Liberout tudin ger rutruma vestib sodale metusqui iquam eger. Leo nislae sed tiam miquis lectusa natoque quamut proin liquam diamin leofusce erossed quam snam aliquet conubia.', '2016-09-20 21:55:59');

-- ----------------------------
-- Table structure for invoice_items
-- ----------------------------
DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE `invoice_items` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(255) NOT NULL,
  `invoice` int(10) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `amount` int(10) DEFAULT NULL,
  `price` decimal(10,0) DEFAULT NULL,
  `issued` datetime DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of invoice_items
-- ----------------------------
INSERT INTO `invoice_items` VALUES ('1', 'ITM12356', '4', 'Lacini id inproin teger donec orciut itor lla dis', 'Nec mattisae metussed arcused massased roin molesti erdum maurisd ibulum. Pharetr facili lectusn nislqu teger euismo ulum gravidas. Turpisut eleifen ent naeos pretium ris enim ctetur aesent facili fringi dictumst blandit tempusp commodo sedlorem.', '3', '15000', '2016-09-06 16:41:59');
INSERT INTO `invoice_items` VALUES ('2', 'ITM123567', '4', 'Portad mnulla nuncn', 'Antenull consect isised iennam maurisin et erat dictumst fusce. Quam onec malesuad nequenu sapienv sociis ras. Miquis aesent convall aenean anteduis ger lum etiam magnaqu enean aesent scras rproin eratquis llam massa quamal posuere.', '10', '1500', '2016-09-06 17:39:50');
INSERT INTO `invoice_items` VALUES ('4', 'ITM123569', '4', 'test', 'test', '3', '10000', '2016-09-06 18:02:52');
INSERT INTO `invoice_items` VALUES ('5', 'ITM123564', '3', 'dfsadf', 'agfagdfa', '64', '4700', '2016-09-06 18:05:28');
INSERT INTO `invoice_items` VALUES ('8', 'ITM123563', '8', '123123', '1231321', '88', '630', '2016-09-13 22:16:10');
INSERT INTO `invoice_items` VALUES ('9', 'ITM474.391', '11', 'fadsfadsf', 'adsfsdfa', '10', '230', null);
INSERT INTO `invoice_items` VALUES ('10', 'ITM934471.', '11', 'suspendi ', 'Scum lum suspendi oin ipsumnam mstut. Odio ut disse quam quamin proin congued sociis itor. Sapiendo aptent laoreet nulla venenat tempus liquam. Justonul orem vel ctetur pulvinar felisq facilis nas luctus bus auctorpr lobortis.', '15', '199', null);
INSERT INTO `invoice_items` VALUES ('11', 'ITMFIN', '12', 'fadsfadsf', 'adsfsdfa', '10', '230', null);
INSERT INTO `invoice_items` VALUES ('12', 'ITMINF', '12', 'suspendi ', 'Scum lum suspendi oin ipsumnam mstut. Odio ut disse quam quamin proin congued sociis itor. Sapiendo aptent laoreet nulla venenat tempus liquam. Justonul orem vel ctetur pulvinar felisq facilis nas luctus bus auctorpr lobortis.', '15', '199', null);

-- ----------------------------
-- Table structure for invoice_payments
-- ----------------------------
DROP TABLE IF EXISTS `invoice_payments`;
CREATE TABLE `invoice_payments` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(255) NOT NULL,
  `project` int(10) NOT NULL,
  `invoice` int(10) NOT NULL,
  `amount` int(60) NOT NULL,
  `method` int(10) NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of invoice_payments
-- ----------------------------

-- ----------------------------
-- Table structure for logs
-- ----------------------------
DROP TABLE IF EXISTS `logs`;
CREATE TABLE `logs` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `user` int(10) NOT NULL,
  `project` int(10) DEFAULT NULL,
  `action` int(10) NOT NULL COMMENT '1 = create , 2 = update , 3 = delete , 4 = info',
  `date` datetime DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of logs
-- ----------------------------
INSERT INTO `logs` VALUES ('1', '1', null, '1', '2016-09-13 14:30:58', 'a new client, Ethan Hayes');
INSERT INTO `logs` VALUES ('2', '1', null, '2', '2016-09-14 20:54:48', 'the department, All Members');

-- ----------------------------
-- Table structure for projects
-- ----------------------------
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(255) NOT NULL,
  `type` int(10) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `client` int(10) DEFAULT NULL,
  `created` date DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `finished` date DEFAULT NULL,
  `status` int(10) DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of projects
-- ----------------------------
INSERT INTO `projects` VALUES ('3', 'PRO000001', '1', 'Sanches Website reformulation', '3', '2016-08-24', '2016-09-24', null, '1', 'Natoque pellente portado enimlo eratetia liquam necsed natis lacini disse. Hendre ligulam auris tristi elementu culus. Posuered egestasm ntum liquam ultrices quisque maurisin esque oin mauris turpiset luctus enas quamin mauris hendrer bulum velit.');
INSERT INTO `projects` VALUES ('4', 'PRO000003', '5', 'Egetlor massan sedin', '4', '2016-08-30', '2016-12-31', null, '1', 'Llam sse quamin oin lus liberofu taciti telluss ac. Diampr arcualiq orciut metussed non lectuss eratetia facili nostra magnaqu. Convall est magnis nisimor class tristiq ligulain aliqua seminteg liberout rutrumnu augue eratphas rrased eger.');
INSERT INTO `projects` VALUES ('9', 'PRO3840771', '1', 'dsafdsfd', '5', '2016-09-14', '2016-09-30', null, '1', 'dafdfa');

-- ----------------------------
-- Table structure for project_activities
-- ----------------------------
DROP TABLE IF EXISTS `project_activities`;
CREATE TABLE `project_activities` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `project` int(10) NOT NULL,
  `text` text,
  `user` int(11) NOT NULL COMMENT 'user because client can be here',
  `date` datetime NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of project_activities
-- ----------------------------
INSERT INTO `project_activities` VALUES ('1', '3', 'Testing this out', '13', '2016-08-28 14:33:39');
INSERT INTO `project_activities` VALUES ('2', '3', 'im a member', '1', '2016-08-29 14:33:36');
INSERT INTO `project_activities` VALUES ('3', '3', 'Tdonec atein iam lectusin volutp interdum diam imperdie quispr portamor consequa enean dapibusc convall aenean auctorcr naeos.', '1', '2016-08-30 14:33:33');
INSERT INTO `project_activities` VALUES ('4', '4', 'Lorem faucib nislin morbi at bulum sse quamphas esent nisi que risque uada mnulla llus ullam faucibu.', '1', '2016-08-30 20:42:33');
INSERT INTO `project_activities` VALUES ('5', '3', 'Imperdie nibhnull rhoncus arcused quamsusp mattisae teger semper ent orbi rosed quam noninte orper teger etiam tesque.', '1', '2016-08-30 20:57:38');
INSERT INTO `project_activities` VALUES ('6', '3', 'Itur eratphas purus ssed purusp uis justo tellus onec ent euismo phasel llaut nullam sollici sque quam.', '13', '2016-09-05 20:36:29');
INSERT INTO `project_activities` VALUES ('7', '3', 'Uploaded \'ProjectActivities\' to the project\'s files.', '1', '2016-09-05 21:23:53');
INSERT INTO `project_activities` VALUES ('8', '3', 'Uploaded \'All Members\' to the project\'s files.', '1', '2016-09-05 21:25:17');
INSERT INTO `project_activities` VALUES ('9', '3', 'Uploaded \'fgd\' to the project\'s files.', '1', '2016-09-05 21:28:25');
INSERT INTO `project_activities` VALUES ('10', '3', 'Uploaded \'h\' to the project\'s files.', '1', '2016-09-05 21:43:00');
INSERT INTO `project_activities` VALUES ('11', '3', 'Uploaded \'hgfysrfg\' to the project\'s files.', '1', '2016-09-05 22:06:34');
INSERT INTO `project_activities` VALUES ('12', '3', 'Uploaded \'Roin tristi tesque estnunc maurisma velitsed\' to the project\'s files.', '1', '2016-09-06 14:49:53');
INSERT INTO `project_activities` VALUES ('13', '3', 'Removed \'Roin tristi tesque estnunc maurisma velitsed\' from the project\'s files.', '1', '2016-09-06 14:50:42');
INSERT INTO `project_activities` VALUES ('14', '3', 'Created a new invoice, \'Sit suscip felis aesent liberout arcualiq aesent\' to the project.', '1', '2016-09-06 15:21:49');
INSERT INTO `project_activities` VALUES ('15', '3', 'Created a new invoice item, \'Lacini id inproin teger donec orciut itor lla dis\' to the project invoce \'#INV6834171\'.', '1', '2016-09-06 16:42:00');
INSERT INTO `project_activities` VALUES ('16', '3', 'Created a new invoice item, \'Portad mnulla nuncn\' to the project invoce \'#INV6834171\'.', '1', '2016-09-06 17:39:51');
INSERT INTO `project_activities` VALUES ('17', '3', 'Created a new invoice item, \'\' to the project invoce \'#INV6834171\'.', '1', '2016-09-06 18:01:09');
INSERT INTO `project_activities` VALUES ('18', '3', 'Created a new invoice item, \'test\' to the project invoce \'#INV6834171\'.', '1', '2016-09-06 18:02:53');
INSERT INTO `project_activities` VALUES ('19', '3', 'Updated a invoice item, \'Portad mnulla nuncn\' to the project invoce \'#INV6834171\'.', '1', '2016-09-06 18:03:39');
INSERT INTO `project_activities` VALUES ('20', '3', 'Created a new invoice item, \'dfsadf\' to the project invoce \'#INV2641647\'.', '1', '2016-09-06 18:05:28');
INSERT INTO `project_activities` VALUES ('21', '3', 'Created a new invoice, \'Quamsusp ger natis ullamcor\' to the project.', '1', '2016-09-06 19:11:14');
INSERT INTO `project_activities` VALUES ('22', '3', 'Created a new invoice, \'d\' to the project.', '1', '2016-09-06 19:15:03');
INSERT INTO `project_activities` VALUES ('23', '3', 'Added a new Payment.', '1', '2016-09-06 21:53:40');
INSERT INTO `project_activities` VALUES ('24', '3', 'Created a new estimate, \'Quamsusp ger natis ullamcor\' to the project.', '1', '2016-09-08 15:04:51');
INSERT INTO `project_activities` VALUES ('25', '3', 'Created a new estimate, \'teste\' to the project.', '1', '2016-09-08 15:06:16');
INSERT INTO `project_activities` VALUES ('26', '3', 'Created a new estimate, \'Velit sceleris nislin nibhnull \' to the project.', '1', '2016-09-08 15:07:16');
INSERT INTO `project_activities` VALUES ('27', '3', 'Added a new estimate item, \'Lacinia unc llam risus\' to the project estimate \'#EST4337402\'.', '1', '2016-09-08 20:29:26');
INSERT INTO `project_activities` VALUES ('28', '3', 'Updated a estimate item, \'Lacinia unc llam risus\' to the project estimate \'#EST4337402\'.', '1', '2016-09-08 20:30:08');
INSERT INTO `project_activities` VALUES ('29', '3', 'Created a new estimate, \'Egesta erdum disse msed enas bibendu\' to the project.', '1', '2016-09-08 21:22:04');
INSERT INTO `project_activities` VALUES ('30', '3', 'Added a new estimate item, \'fadsfadsf\' to the project estimate \'#EST1334762\'.', '1', '2016-09-08 21:27:38');
INSERT INTO `project_activities` VALUES ('31', '3', 'Consequa luctus dignis quamve ipsumnam netus turpisp mussed nulla porttito pharetra non class donec naeos necmae velitsed.', '13', '2016-09-08 22:21:35');
INSERT INTO `project_activities` VALUES ('32', '5', 'Egestas uscras pulvina nullam lum nullain vestibu metiam purus cing sfusce et dis tristiq loreme estsusp lectuss.', '1', '2016-09-13 20:36:50');
INSERT INTO `project_activities` VALUES ('33', '5', 'Uploaded \'TEST\' to the project\'s files.', '1', '2016-09-13 21:10:53');
INSERT INTO `project_activities` VALUES ('34', '5', 'Removed \'TEST\' from the project\'s files.', '1', '2016-09-13 21:12:30');
INSERT INTO `project_activities` VALUES ('35', '3', 'Uploaded \'dfgd\' to the project\'s files.', '1', '2016-09-13 21:12:42');
INSERT INTO `project_activities` VALUES ('36', '5', 'Uploaded \'Nec quamsusp setiam dictumst loremn amus lacusnam onec. Conubia nean laoreetc bus orcivest ante varius ras. Quam magnaves liberout tesque aliquete lorem lacini mauris dis llam roin natoque velitsed iennam enimsed itor tur ent.\' to the project\'s files.', '1', '2016-09-13 21:15:12');
INSERT INTO `project_activities` VALUES ('37', '5', 'Removed \'Nec quamsusp setiam dictumst loremn amus lacusnam onec. Conubia nean laoreetc bus orcivest ante varius ras. Quam magnaves liberout tesque aliquete lorem lacini mauris dis llam roin natoque velitsed iennam enimsed itor tur ent.\' from the project\'s files.', '1', '2016-09-13 21:15:23');
INSERT INTO `project_activities` VALUES ('38', '5', 'Uploaded \'adda\' to the project\'s files.', '1', '2016-09-13 21:16:17');
INSERT INTO `project_activities` VALUES ('39', '5', 'Removed \'adda\' from the project\'s files.', '1', '2016-09-13 21:16:23');
INSERT INTO `project_activities` VALUES ('40', '5', 'Uploaded \'dasd\' to the project\'s files.', '1', '2016-09-13 21:16:35');
INSERT INTO `project_activities` VALUES ('41', '5', 'Removed \'dasd\' from the project\'s files.', '1', '2016-09-13 21:17:14');
INSERT INTO `project_activities` VALUES ('42', '5', 'Created a new estimate, \'dsff\' to the project.', '1', '2016-09-13 21:34:42');
INSERT INTO `project_activities` VALUES ('43', '5', 'Added a new estimate item, \'sdasdasd\' to the project estimate \'#EST1974735\'.', '1', '2016-09-13 21:47:19');
INSERT INTO `project_activities` VALUES ('44', '5', 'Updated a estimate item, \'sdasdasd\' to the project estimate \'#EST1974735\'.', '1', '2016-09-13 21:47:37');
INSERT INTO `project_activities` VALUES ('45', '5', 'Added a new estimate item, \'removeme\' to the project estimate \'#EST1974735\'.', '1', '2016-09-13 21:48:27');
INSERT INTO `project_activities` VALUES ('46', '5', 'Updated a estimate item, \'removeme\' to the project estimate \'#EST1974735\'.', '1', '2016-09-13 21:48:48');
INSERT INTO `project_activities` VALUES ('47', '5', 'Updated a estimate item, \'removeme\' to the project estimate \'#EST1974735\'.', '1', '2016-09-13 21:49:59');
INSERT INTO `project_activities` VALUES ('48', '5', 'Added a new estimate item, \'sdfhjhj\' to the project estimate \'#EST1974735\'.', '1', '2016-09-13 21:51:22');
INSERT INTO `project_activities` VALUES ('49', '5', 'Estimate \'#EST1974735\' sent to client.', '1', '2016-09-13 21:51:33');
INSERT INTO `project_activities` VALUES ('50', '5', 'Created a new invoice, \'INVOICE TEST\' to the project.', '1', '2016-09-13 22:03:56');
INSERT INTO `project_activities` VALUES ('51', '5', 'Created a new invoice item, \'dfsfdfsdf\' to the project invoce \'#INV7771394\'.', '1', '2016-09-13 22:06:52');
INSERT INTO `project_activities` VALUES ('52', '5', 'Created a new invoice item, \'dasdasd\' to the project invoce \'#INV7771394\'.', '1', '2016-09-13 22:07:12');
INSERT INTO `project_activities` VALUES ('53', '5', 'Updated a invoice item, \'dasdasd\' to the project invoce \'#INV7771394\'.', '1', '2016-09-13 22:07:21');
INSERT INTO `project_activities` VALUES ('54', '5', 'Created a new invoice, \'sdasdasd\' to the project.', '1', '2016-09-13 22:15:56');
INSERT INTO `project_activities` VALUES ('55', '5', 'Created a new invoice item, \'123123\' to the project invoce \'#INV7397741\'.', '1', '2016-09-13 22:16:10');
INSERT INTO `project_activities` VALUES ('56', '5', 'Added a new Payment.', '1', '2016-09-13 22:16:29');
INSERT INTO `project_activities` VALUES ('57', '5', 'Added a new Payment.', '1', '2016-09-13 22:18:03');
INSERT INTO `project_activities` VALUES ('58', '3', 'fsdfdsfsd', '13', '2016-09-13 22:22:28');
INSERT INTO `project_activities` VALUES ('59', '5', 'Uploaded \'fffffff\' to the project\'s files.', '1', '2016-09-14 15:27:05');
INSERT INTO `project_activities` VALUES ('60', '5', 'Removed \'fffffff\' from the project\'s files.', '1', '2016-09-14 15:30:29');
INSERT INTO `project_activities` VALUES ('61', '5', 'Created a new estimate, \'123456\' to the project.', '1', '2016-09-14 15:48:43');
INSERT INTO `project_activities` VALUES ('62', '5', 'Added a new estimate item, \'11222\' to the project estimate \'#EST1974735\'.', '1', '2016-09-14 16:37:55');
INSERT INTO `project_activities` VALUES ('63', '5', 'Added a new estimate item, \'sadashdgsajhdj\' to the project estimate \'#EST1974735\'.', '1', '2016-09-14 16:39:23');
INSERT INTO `project_activities` VALUES ('64', '5', 'Added a new estimate item, \'dsfadf\' to the project estimate \'#EST1974735\'.', '1', '2016-09-14 17:52:28');
INSERT INTO `project_activities` VALUES ('65', '5', 'Created a new estimate, \'Ornare quam necnunc \' to the project.', '1', '2016-09-14 17:53:27');
INSERT INTO `project_activities` VALUES ('66', '5', 'Added a new estimate item, \'Nislnam \' to the project estimate \'#EST6738841\'.', '1', '2016-09-14 17:53:48');
INSERT INTO `project_activities` VALUES ('67', '5', 'Estimate \'#EST6738841\' sent to client.', '1', '2016-09-14 17:53:58');
INSERT INTO `project_activities` VALUES ('68', '9', 'Ullam faucibu duis sed rfusce sque uam non ulum que lacini itnunc sse sque lum blandit sapienma.', '1', '2016-09-14 18:25:43');
INSERT INTO `project_activities` VALUES ('69', '9', 'Created a new estimate, \'fdgdfg\' to the project.', '1', '2016-09-14 18:51:12');
INSERT INTO `project_activities` VALUES ('70', '9', 'Created a new invoice, \'INVOICE\' to the project.', '1', '2016-09-14 19:01:07');
INSERT INTO `project_activities` VALUES ('71', '9', 'Created a new invoice, \'Sduis tempusp nunc\' to the project.', '1', '2016-09-14 19:02:24');
INSERT INTO `project_activities` VALUES ('72', '9', 'Created a new invoice item, \'mauris \' to the project invoce \'#INV7174823\'.', '1', '2016-09-14 19:23:51');
INSERT INTO `project_activities` VALUES ('73', '9', 'Created a new invoice item, \'Quamsusp ger natis ullamcor\' to the project invoce \'#INV7174823\'.', '1', '2016-09-14 19:24:34');
INSERT INTO `project_activities` VALUES ('74', '9', 'Created a new invoice item, \'fsdf\' to the project invoce \'#INV7174823\'.', '1', '2016-09-14 19:35:22');
INSERT INTO `project_activities` VALUES ('75', '9', 'Created a new invoice item, \'asdasd\' to the project invoce \'#INV7174823\'.', '1', '2016-09-14 19:51:15');
INSERT INTO `project_activities` VALUES ('76', '9', 'Added a new Payment \'#PAY3741877\'.', '1', '2016-09-14 20:29:59');
INSERT INTO `project_activities` VALUES ('77', '3', 'Added a new estimate item, \'suspendi \' to the project estimate \'#EST1334762\'.', '1', '2016-09-20 14:26:18');
INSERT INTO `project_activities` VALUES ('78', '3', 'Estimate \'#EST1334762\' sent to client.', '1', '2016-09-20 20:08:05');
INSERT INTO `project_activities` VALUES ('79', '3', 'Estimate \'#EST4337402\' was accepted and invoiced as \'#\' ', '13', '2016-09-20 21:51:09');
INSERT INTO `project_activities` VALUES ('80', '3', 'Estimate \'#EST1334762\' was accepted and invoiced as \'#INVIFN\' ', '13', '2016-09-20 21:55:26');
INSERT INTO `project_activities` VALUES ('81', '3', 'Estimate \'#EST4337402\' was declined and requested a review.', '13', '2016-09-20 21:56:00');
INSERT INTO `project_activities` VALUES ('82', '3', 'Requested an estimate.', '13', '2016-09-21 19:45:27');

-- ----------------------------
-- Table structure for project_estimates
-- ----------------------------
DROP TABLE IF EXISTS `project_estimates`;
CREATE TABLE `project_estimates` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(60) NOT NULL,
  `project` int(10) NOT NULL,
  `status` int(10) NOT NULL COMMENT 'open , invoiced , reviesd , accepted ',
  `title` varchar(255) DEFAULT NULL,
  `issue` datetime DEFAULT NULL,
  `due` datetime DEFAULT NULL,
  `recurring` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of project_estimates
-- ----------------------------
INSERT INTO `project_estimates` VALUES ('8', 'EST4337402', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('12', 'EST1334762', '3', '3', 'Egesta erdum disse msed enas bibendu', '2016-09-08 00:00:00', '2016-09-30 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('13', 'EST1974735', '5', '2', 'Molest anunc im', '2016-09-13 00:00:00', '2016-09-13 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('15', 'EST6738841', '5', '2', 'Ornare quam necnunc ', '2016-09-14 00:00:00', '2016-09-30 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('16', 'EST1783147', '9', '1', 'fdgdfg', '2016-09-14 00:00:00', '2016-09-30 00:00:00', '0');
INSERT INTO `project_estimates` VALUES ('17', 'EST433740', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('18', 'EST433742', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('19', 'EST433702', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('20', 'EST43402', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('21', 'EST43302', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('22', 'EST37402', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('23', 'EST337402', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('24', 'EST33742', '3', '4', 'Temporse element loreme rhoncus', '2016-09-08 00:00:00', '2016-09-10 00:00:00', '1');

-- ----------------------------
-- Table structure for project_files
-- ----------------------------
DROP TABLE IF EXISTS `project_files`;
CREATE TABLE `project_files` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(255) NOT NULL,
  `project` int(10) NOT NULL,
  `user` int(10) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `file` varchar(60) NOT NULL,
  `uploaded` datetime DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of project_files
-- ----------------------------
INSERT INTO `project_files` VALUES ('2', 'FLS5371495', '3', '1', 'dfgd', 'bc44114ab650.pptx', '2016-09-13 21:12:42');

-- ----------------------------
-- Table structure for project_invoices
-- ----------------------------
DROP TABLE IF EXISTS `project_invoices`;
CREATE TABLE `project_invoices` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(60) NOT NULL,
  `project` int(10) NOT NULL,
  `status` int(10) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `issue` datetime DEFAULT NULL,
  `due` datetime DEFAULT NULL,
  `recurring` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of project_invoices
-- ----------------------------
INSERT INTO `project_invoices` VALUES ('3', 'INV2641647', '3', '4', 'Amet lacusp lum eleifen', '2016-08-31 00:00:00', '2016-08-31 00:00:00', '0');
INSERT INTO `project_invoices` VALUES ('4', 'INV6834171', '3', '4', 'Sit suscip felis aesent liberout arcualiq aesent', '2016-09-06 00:00:00', '2016-09-10 00:00:00', '0');
INSERT INTO `project_invoices` VALUES ('5', 'INV1731841', '3', '4', 'Quamsusp ger natis ullamcor', '2016-09-04 00:00:00', '2016-09-06 00:00:00', '0');
INSERT INTO `project_invoices` VALUES ('6', 'INV2148713', '3', '4', 'd', '2016-09-06 00:00:00', '2016-09-06 00:00:00', '0');
INSERT INTO `project_invoices` VALUES ('8', 'INV7397741', '5', '4', 'sdasdasd', '2016-09-13 00:00:00', '2016-09-13 00:00:00', '1');
INSERT INTO `project_invoices` VALUES ('9', 'INV7174823', '9', '1', 'INVOICE', '2016-09-11 00:00:00', '2016-09-30 00:00:00', '1');
INSERT INTO `project_invoices` VALUES ('11', 'INV4791.43', '3', '1', 'Egesta erdum disse msed enas bibendu', '2016-09-08 00:00:00', '2016-09-30 00:00:00', '1');
INSERT INTO `project_invoices` VALUES ('12', 'INVIFN', '3', '1', 'Egesta erdum disse msed enas bibendu', '2016-09-08 00:00:00', '2016-09-30 00:00:00', '1');

-- ----------------------------
-- Table structure for project_prefixes
-- ----------------------------
DROP TABLE IF EXISTS `project_prefixes`;
CREATE TABLE `project_prefixes` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `type` int(10) NOT NULL,
  `prefix` varchar(255) NOT NULL,
  `description` text,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of project_prefixes
-- ----------------------------
INSERT INTO `project_prefixes` VALUES ('1', '1', 'FBI', 'Falta enviar briefing Inicial');
INSERT INTO `project_prefixes` VALUES ('2', '1', 'BSR', 'Briefing enviando, aguardando retorno');
INSERT INTO `project_prefixes` VALUES ('3', '1', 'OPD', 'Orçamento pendente dZoë');
INSERT INTO `project_prefixes` VALUES ('4', '1', 'AAO', 'Aguardando aprovação do orçamento');
INSERT INTO `project_prefixes` VALUES ('5', '1', 'PAP', 'Projeto aprovado');
INSERT INTO `project_prefixes` VALUES ('6', '1', 'PPR', 'Planejamento do projeto');
INSERT INTO `project_prefixes` VALUES ('7', '1', 'INV', 'Projeto em fase inventário');
INSERT INTO `project_prefixes` VALUES ('8', '1', 'EBC', 'Elaboração do contrato');
INSERT INTO `project_prefixes` VALUES ('9', '1', 'CAS', 'Contrato assinado');
INSERT INTO `project_prefixes` VALUES ('10', '1', 'PEX', 'Projeto em execução');
INSERT INTO `project_prefixes` VALUES ('11', '1', 'AIV', 'Análise do inventário');
INSERT INTO `project_prefixes` VALUES ('12', '1', 'API', 'Aprovação inventário');
INSERT INTO `project_prefixes` VALUES ('13', '1', 'DSR', 'Distribuição dos serviços');
INSERT INTO `project_prefixes` VALUES ('14', '1', 'DRN', 'Diagrama de navegação');
INSERT INTO `project_prefixes` VALUES ('15', '1', 'EST', 'Esboço das telas');
INSERT INTO `project_prefixes` VALUES ('16', '1', 'DIF', 'Design de interface');
INSERT INTO `project_prefixes` VALUES ('17', '1', 'CIW', 'Criação de interface Web');
INSERT INTO `project_prefixes` VALUES ('18', '1', 'CBD', 'Construção do banco de dados');
INSERT INTO `project_prefixes` VALUES ('19', '1', 'PIA', 'Programação de interface área ADM');
INSERT INTO `project_prefixes` VALUES ('20', '1', 'IWD', 'Integração de Web design');
INSERT INTO `project_prefixes` VALUES ('21', '1', 'TIN', 'Testes internos');
INSERT INTO `project_prefixes` VALUES ('22', '1', 'TPA', 'Testes com publico alvo');
INSERT INTO `project_prefixes` VALUES ('23', '1', 'TCF', 'Testes com o cliente');
INSERT INTO `project_prefixes` VALUES ('24', '1', 'PWS', 'Publicação de todo projeto Web');
INSERT INTO `project_prefixes` VALUES ('25', '1', 'AEP', 'Aprovação de etapas do projeto');
INSERT INTO `project_prefixes` VALUES ('26', '1', 'AIP', 'Arquivando informações portfólio');
INSERT INTO `project_prefixes` VALUES ('27', '1', 'PPW', 'Postando portfólio site');
INSERT INTO `project_prefixes` VALUES ('28', '2', 'FBD', 'Falta enviar briefing identidade');
INSERT INTO `project_prefixes` VALUES ('29', '2', 'BSR', 'Briefing enviando, aguardando retorno');
INSERT INTO `project_prefixes` VALUES ('30', '2', 'OPD', 'Orçamento pendente dZoë');
INSERT INTO `project_prefixes` VALUES ('31', '2', 'AAO', 'Aguardando aprovação do orçamento');
INSERT INTO `project_prefixes` VALUES ('32', '2', 'PAP', 'Projeto aprovado');
INSERT INTO `project_prefixes` VALUES ('33', '2', 'PPR', 'Planejamento do projeto');
INSERT INTO `project_prefixes` VALUES ('34', '2', 'INV', 'Projeto em fase inventário');
INSERT INTO `project_prefixes` VALUES ('35', '2', 'EBC', 'Elaboração do contrato');
INSERT INTO `project_prefixes` VALUES ('36', '2', 'CAS', 'Contrato assinado');
INSERT INTO `project_prefixes` VALUES ('37', '2', 'PEX', 'Projeto em execução');
INSERT INTO `project_prefixes` VALUES ('38', '2', 'PII', 'Pesquisa de Imagens/identidade');
INSERT INTO `project_prefixes` VALUES ('39', '2', 'EEC', 'Envio de esboços de criação');
INSERT INTO `project_prefixes` VALUES ('40', '2', 'AIC', 'Aprovação de ideias de criação');
INSERT INTO `project_prefixes` VALUES ('41', '2', 'DSR', 'Distribuição dos serviços');
INSERT INTO `project_prefixes` VALUES ('42', '2', 'CRD', 'Criação / desenvolvimento');
INSERT INTO `project_prefixes` VALUES ('43', '2', 'AEA', 'Artes enviadas para aprovação');
INSERT INTO `project_prefixes` VALUES ('44', '2', 'AJA', 'Ajustes nas artes');
INSERT INTO `project_prefixes` VALUES ('45', '2', 'AFE', 'Arquivos finalizados e entregues');
INSERT INTO `project_prefixes` VALUES ('46', '2', 'AIP', 'Arquivando informações portfólio');
INSERT INTO `project_prefixes` VALUES ('47', '2', 'PPW', 'Postando portfólio site');
INSERT INTO `project_prefixes` VALUES ('48', '3', 'EBM', 'Falta enviar briefing MKT Digital');
INSERT INTO `project_prefixes` VALUES ('49', '3', 'BSR', 'Briefing enviando, aguardando retorno');
INSERT INTO `project_prefixes` VALUES ('50', '3', 'OPD', 'Orçamento pendente dZoë');
INSERT INTO `project_prefixes` VALUES ('51', '3', 'AAO', 'Aguardando aprovação do orçamento');
INSERT INTO `project_prefixes` VALUES ('52', '3', 'PAP', 'Projeto aprovado');
INSERT INTO `project_prefixes` VALUES ('53', '3', 'PPR', 'Planejamento do projeto');
INSERT INTO `project_prefixes` VALUES ('54', '3', 'INV', 'Projeto em fase inventário');
INSERT INTO `project_prefixes` VALUES ('55', '3', 'EBC', 'Elaboração do contrato');
INSERT INTO `project_prefixes` VALUES ('56', '3', 'CAS', 'Contrato assinado');
INSERT INTO `project_prefixes` VALUES ('57', '3', 'PEX', 'Projeto em execução');
INSERT INTO `project_prefixes` VALUES ('58', '3', 'PII', 'Pesquisa de Imagens/identidade');
INSERT INTO `project_prefixes` VALUES ('59', '3', 'EEC', 'Envio de esboços de criação');
INSERT INTO `project_prefixes` VALUES ('60', '3', 'AIC', 'Aprovação de ideias de criação');
INSERT INTO `project_prefixes` VALUES ('61', '3', 'DSR', 'Distribuição dos serviços');
INSERT INTO `project_prefixes` VALUES ('62', '3', 'CRD', 'Criação / desenvolvimento');
INSERT INTO `project_prefixes` VALUES ('63', '3', 'AEA', 'Artes enviadas para aprovação');
INSERT INTO `project_prefixes` VALUES ('64', '3', 'AJA', 'Ajustes nas artes');
INSERT INTO `project_prefixes` VALUES ('65', '3', 'EMH', 'Envio montagem HTML');
INSERT INTO `project_prefixes` VALUES ('66', '3', 'TEV', 'Testes de envio');
INSERT INTO `project_prefixes` VALUES ('67', '3', 'AEM', 'Agenda de envio e-mail MK');
INSERT INTO `project_prefixes` VALUES ('68', '3', 'AFV', 'Arquivos finalizados e enviados');
INSERT INTO `project_prefixes` VALUES ('69', '3', 'AIP', 'Arquivando informações portfólio');
INSERT INTO `project_prefixes` VALUES ('70', '3', 'PPW', 'Postando portfólio site');

-- ----------------------------
-- Table structure for project_types
-- ----------------------------
DROP TABLE IF EXISTS `project_types`;
CREATE TABLE `project_types` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of project_types
-- ----------------------------
INSERT INTO `project_types` VALUES ('1', 'Web Development');
INSERT INTO `project_types` VALUES ('2', 'Graphic Design');
INSERT INTO `project_types` VALUES ('3', 'Marketing');
INSERT INTO `project_types` VALUES ('4', 'Social Media');
INSERT INTO `project_types` VALUES ('5', 'Others');
INSERT INTO `project_types` VALUES ('6', 'Mobile Development');

-- ----------------------------
-- Table structure for request_codes
-- ----------------------------
DROP TABLE IF EXISTS `request_codes`;
CREATE TABLE `request_codes` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `user` int(10) NOT NULL,
  `code` varchar(255) NOT NULL,
  `hash` varchar(255) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of request_codes
-- ----------------------------
INSERT INTO `request_codes` VALUES ('1', '1', '$2y$10$rF1hgOtXkE0I/Imu73f.c.R5C6HRNkYoUVc/AuYqg15ASnL7QESxi', '7465df665712eda3caa31cd1e841f540c9e8cd66');
INSERT INTO `request_codes` VALUES ('2', '1', '$2y$10$xdt9O6X5t7B5uhlnmSdJd.hcOYiHLUDXWBUsx0ZWes8F/bh6j888q', '0ff066e0ec4c51bd1ebbc904d394d84819ab363e');
INSERT INTO `request_codes` VALUES ('3', '1', '$2y$10$ALdldqCNIrnGE7nD6xWATOrhbnuso4jLAEVCm4LzMWckUHbzY45MC', '3ce0dbe2ad910125c6971ad86f50e9b2680a1406');
INSERT INTO `request_codes` VALUES ('4', '1', '$2y$10$5TjQmTryjG3hrifi0fAjnOaTG9/XEIuwxY.OfaOKtWAcYxiDNW5Ly', '20ef9106e31fe7a067ad6360070617a715eabf68');

-- ----------------------------
-- Table structure for tasks
-- ----------------------------
DROP TABLE IF EXISTS `tasks`;
CREATE TABLE `tasks` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(255) NOT NULL,
  `project` int(10) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `deadline` datetime DEFAULT NULL,
  `status` int(10) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `assigned` int(10) DEFAULT NULL,
  `completed` datetime DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tasks
-- ----------------------------
INSERT INTO `tasks` VALUES ('1', 'TSK00001', '3', 'Fusce morbi uam liberout que ', 'Nec varius llam eunulla nibhphas elementu amus malesu eu nunccras. Nisiinte suspendi litora entum ris turpis egesta aliquam. Iennam nislae isised molesti magnapro dapibusc nislqu natoque mauris isque pulvina egestasm ullamcor unc leofusce esent.', '2016-10-10 00:00:00', '2', '2016-08-25 19:23:36', '1', null);
INSERT INTO `tasks` VALUES ('4', 'TSK00002', '3', 'Tesque laut miin ger turpiset ulla', 'Rutruma aenean suscip porttit ullam rutrum nullam ecenas urnaut. Dui curabitu lacusp auris ornareve consequa turpiset dolor. Iam sodale ntum unc iquam natoque arcused feugiatm miproin eget sedinteg malesu ultric pulvina ris teger massama.', '2016-06-09 00:00:00', '1', '2016-08-29 20:16:29', '24', null);
INSERT INTO `tasks` VALUES ('5', 'TSK00003', '3', 'Nequesed turpisn rutruma', 'Condim eget ras orcivest enim in aenean. Justov interdum llus lum asin leosed faucib. Llam leocur conubia odiophas necinte orem duifusce ssed dolorve vulput eu cubilia lum accums convalli sed sse auctorpr erdum phasel.', '2016-09-13 00:00:00', '1', '2016-08-30 18:39:42', '25', null);
INSERT INTO `tasks` VALUES ('6', 'TSK00004', '4', 'Ut tempor dui imperdie ', 'Uam bibendum laciniap necmae uis malesu ibulum ultrici rproin. Aesent lobortis ulum tempor ante facilisi tristiq leopelle lum. Faucibus ipsumnam mus iain vestibu tetiam enimsus sceler molesti bibendu nequeal ac afusce onec faucib convall.', '2016-08-24 00:00:00', '1', '2016-08-30 20:43:52', '21', null);
INSERT INTO `tasks` VALUES ('7', 'TSK4379712', '3', 'test', 'teste', '2016-09-30 00:00:00', '1', '2016-09-13 20:51:59', '1', null);
INSERT INTO `tasks` VALUES ('11', 'TSK7703481', '9', 'maecenas arcuduis ', 'Dum maecenas tur imperd curabitu magnis. Lum oin ulla uisque liberout turpisp dolorve luctus iaculis. Ras anunc mauris ipsum adipisci bibendum vulput sociis volutp lacini oin arcuduis nean onec metiam ridicul nec ornareve ibulum.', '2016-09-30 00:00:00', '1', '2016-09-14 18:29:58', '1', null);

-- ----------------------------
-- Table structure for task_collaborators
-- ----------------------------
DROP TABLE IF EXISTS `task_collaborators`;
CREATE TABLE `task_collaborators` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `task` int(10) NOT NULL,
  `member` int(10) NOT NULL,
  `status` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of task_collaborators
-- ----------------------------
INSERT INTO `task_collaborators` VALUES ('29', '1', '1', '2');
INSERT INTO `task_collaborators` VALUES ('30', '1', '22', '2');
INSERT INTO `task_collaborators` VALUES ('32', '1', '20', '2');
INSERT INTO `task_collaborators` VALUES ('33', '1', '27', '2');
INSERT INTO `task_collaborators` VALUES ('39', '1', '24', '2');
INSERT INTO `task_collaborators` VALUES ('40', '1', '26', '2');
INSERT INTO `task_collaborators` VALUES ('42', '4', '22', '1');
INSERT INTO `task_collaborators` VALUES ('44', '4', '1', '1');
INSERT INTO `task_collaborators` VALUES ('45', '4', '24', '1');
INSERT INTO `task_collaborators` VALUES ('46', '4', '26', '1');
INSERT INTO `task_collaborators` VALUES ('47', '4', '28', '1');
INSERT INTO `task_collaborators` VALUES ('48', '1', '21', '2');
INSERT INTO `task_collaborators` VALUES ('49', '5', '25', '1');
INSERT INTO `task_collaborators` VALUES ('50', '5', '1', '1');
INSERT INTO `task_collaborators` VALUES ('51', '5', '21', '1');
INSERT INTO `task_collaborators` VALUES ('52', '5', '27', '1');
INSERT INTO `task_collaborators` VALUES ('53', '5', '26', '1');
INSERT INTO `task_collaborators` VALUES ('54', '6', '22', '1');
INSERT INTO `task_collaborators` VALUES ('55', '6', '25', '1');
INSERT INTO `task_collaborators` VALUES ('56', '6', '1', '1');
INSERT INTO `task_collaborators` VALUES ('57', '6', '20', '1');
INSERT INTO `task_collaborators` VALUES ('58', '6', '24', '1');
INSERT INTO `task_collaborators` VALUES ('59', '6', '21', '1');
INSERT INTO `task_collaborators` VALUES ('60', '7', '1', '1');
INSERT INTO `task_collaborators` VALUES ('61', '7', '25', '1');
INSERT INTO `task_collaborators` VALUES ('62', '7', '24', '1');
INSERT INTO `task_collaborators` VALUES ('63', '7', '27', '1');
INSERT INTO `task_collaborators` VALUES ('64', '7', '26', '1');
INSERT INTO `task_collaborators` VALUES ('72', '10', '22', '1');
INSERT INTO `task_collaborators` VALUES ('73', '10', '26', '1');
INSERT INTO `task_collaborators` VALUES ('74', '11', '1', '1');
INSERT INTO `task_collaborators` VALUES ('75', '11', '24', '1');

-- ----------------------------
-- Table structure for task_responses
-- ----------------------------
DROP TABLE IF EXISTS `task_responses`;
CREATE TABLE `task_responses` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `task` int(10) NOT NULL,
  `member` int(10) NOT NULL,
  `text` text NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of task_responses
-- ----------------------------
INSERT INTO `task_responses` VALUES ('1', '1', '1', 'Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras ultricies ligula sed magna dictum porta.', '2016-08-26 14:33:25');
INSERT INTO `task_responses` VALUES ('2', '1', '20', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla porttitor accumsan tincidunt. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem.', '2016-08-26 14:33:25');
INSERT INTO `task_responses` VALUES ('3', '1', '22', 'Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem. Curabitur aliquet quam id dui posuere blandit. Sed porttitor lectus nibh. Quisque velit nisi, pretium ut lacinia in, elementum id enim.', '2016-08-26 14:33:25');
INSERT INTO `task_responses` VALUES ('4', '1', '27', 'Donec sollicitudin molestie malesuada. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Donec velit neque, auctor sit amet aliquam vel, ullamcorper sit amet ligula. Donec rutrum congue leo eget malesuada. Quisque velit nisi, pretium ut lacinia in, elementum id enim. Pellentesque in ipsum id orci porta dapibus.', '2016-08-26 15:01:48');
INSERT INTO `task_responses` VALUES ('5', '1', '1', 'Donec sollicitudin molestie malesuada. Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem. Nulla porttitor accumsan tincidunt. Curabitur aliquet quam id dui posuere blandit. Sed porttitor lectus nibh. Quisque velit nisi, pretium ut lacinia in, elementum id enim. Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem. Pellentesque in ipsum id orci porta dapibus. Nulla quis lorem ut libero malesuada feugiat. Pellentesque in ipsum id orci porta dapibus.', '2016-08-26 15:08:43');
INSERT INTO `task_responses` VALUES ('6', '1', '1', 'Non bibend class eratphas lacinia ivamus facili llam iam enimphas. Pretiu portado placerat turpisp adipisci dictumst. Ipsumves tempusp molesti iquam lus sque lobortis egesta etsed maurisin. Teger urient fringi laoreetc semper esent. Imperdie aenean nibhnull vulput massa nascetur etiam cursusp bibendu magna velit laoree magnaqu vallis mauris convall.', '2016-08-29 21:00:11');
INSERT INTO `task_responses` VALUES ('7', '4', '1', 'Ger donec molesti itur ornareve libero ridicul teger risque. Morbi uisque cras convall ac ris bus enean lum. Asin ellus uis tiam mauris iquam leocras porttito. Risusut lus portado erdiet ena http://google.com  vallis que potenti augue. Rutrumnu tiam nibhphas dignis ipsumma necsed facilis ulum risusm ecenas sed idnulla conseq. ', '2016-08-29 21:00:49');
INSERT INTO `task_responses` VALUES ('8', '4', '1', 'Nisiinte turpisn aenean aesent placerat velit cras dapibusc tdonec iaculi. Tate vitaef arcu placerat proin sapienma. Tur iam vulput llam enean risusvi. Loremn disse sed hendrer natis amus.Adipis feugiat uamnam nullap penatib leo felisut. Nec mus tesque ndisse tempusp odioin ulla enimphas iam eratfus nibhphas telluss oin.', '2016-08-29 21:25:28');
INSERT INTO `task_responses` VALUES ('9', '1', '21', 'Natoque pellente portado enimlo eratetia liquam necsed natis lacini disse. Hendre ligulam auris tristi elementu culus. Posuered egestasm ntum liquam ultrices quisque maurisin esque oin mauris turpiset luctus enas quamin mauris hendrer bulum velit.', '2016-08-29 21:41:38');
INSERT INTO `task_responses` VALUES ('10', '4', '1', 'Sed lacinia congued lacini inceptos cing vallis fringi. Sellus magnis metuscra aliquam ndisse ornare felisq oin sedinteg. Eratfus dapibusc estmorbi lobortis vulput roin sque semper praesent. Potent suscipit laoreet eclass quamin at justov nas loremnul ntum. Que auguesed faucibus rsed nequen sedin lus sduis rutruma nulla sduis quamnull.', '2016-09-13 19:35:02');

-- ----------------------------
-- Table structure for team
-- ----------------------------
DROP TABLE IF EXISTS `team`;
CREATE TABLE `team` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of team
-- ----------------------------
INSERT INTO `team` VALUES ('1', '1', 'Hudson Nicoletti', '+55-43-9679-9631', '88b00fc7ac55.jpg');
INSERT INTO `team` VALUES ('20', '3', 'Jhon Doe', '+1-202-555-0148', '092c9d5d8747.jpg');
INSERT INTO `team` VALUES ('21', '5', 'Leandro Onofre', '+1-404-555-0174', '424aa53e5c3d.jpg');
INSERT INTO `team` VALUES ('22', '6', 'Andrew Hughes', '+1-225-555-0149', '14bd12eefd02.jpg');
INSERT INTO `team` VALUES ('24', '8', 'Kyle Freeman', '+1-614-555-0188', 'ad54fe48d8b6.jpg');
INSERT INTO `team` VALUES ('25', '9', 'Dylan Payne', '+1-303-555-0106', '57825c4852a7.jpg');
INSERT INTO `team` VALUES ('26', '10', 'Raymond Harper', '+1-789-346-652', '093ba2d137b8.jpg');
INSERT INTO `team` VALUES ('27', '11', 'Mark Hunter', '+1-614-555-0188', '1bbdbbe4894f.jpg');
INSERT INTO `team` VALUES ('28', '12', 'Timothy Martinez', '+55-43-7777-9876', '064f0769df6d.jpg');
INSERT INTO `team` VALUES ('29', '17', 'Vincent Wells', '', null);

-- ----------------------------
-- Table structure for tickets
-- ----------------------------
DROP TABLE IF EXISTS `tickets`;
CREATE TABLE `tickets` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) NOT NULL,
  `unique` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `status` int(10) DEFAULT NULL,
  `category` int(10) DEFAULT NULL,
  `updated` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tickets
-- ----------------------------
INSERT INTO `tickets` VALUES ('1', '13', 'SUP133709', 'Install problem', '3', '1', '2016-09-13 19:55:53', '2016-09-12 09:54:11');
INSERT INTO `tickets` VALUES ('2', '13', 'SUP4773901', 'Pulvina lacusnam ligulam con', '1', '1', '2016-09-12 21:36:59', '2016-09-12 21:36:59');
INSERT INTO `tickets` VALUES ('3', '15', 'SUP7943107', 'Eget odiophas ultricie ulum blandit integer aduis rhoncusv.', '1', '1', '2016-09-12 21:42:45', '2016-09-12 21:42:45');
INSERT INTO `tickets` VALUES ('4', '15', 'SUP7417039', 'ultricie Eget odiophas ulum blandit integer aduis rhoncusv.', '1', '1', '2016-09-12 21:44:40', '2016-09-12 21:44:40');

-- ----------------------------
-- Table structure for ticket_categories
-- ----------------------------
DROP TABLE IF EXISTS `ticket_categories`;
CREATE TABLE `ticket_categories` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `category` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of ticket_categories
-- ----------------------------
INSERT INTO `ticket_categories` VALUES ('1', 'General');
INSERT INTO `ticket_categories` VALUES ('2', 'Bug Report');

-- ----------------------------
-- Table structure for ticket_responses
-- ----------------------------
DROP TABLE IF EXISTS `ticket_responses`;
CREATE TABLE `ticket_responses` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `ticket` int(10) NOT NULL,
  `uid` int(10) NOT NULL,
  `text` text,
  `date` datetime DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of ticket_responses
-- ----------------------------
INSERT INTO `ticket_responses` VALUES ('1', '1', '1', 'hello!', '2016-09-12 10:40:02');
INSERT INTO `ticket_responses` VALUES ('2', '1', '13', 'HI!', '2016-09-12 10:40:18');
INSERT INTO `ticket_responses` VALUES ('3', '1', '1', 'Iennam himena metuscra itnunc eratfus tcras cidunt ligula ipsumnam. Llam sapienma laoree parturi metusves tfusce antenull. Euismo estmae ac aliquama bibendu lorem. Accumsan iaculis unc sceler liquam oin sque lum.Adipisci oin adipis laut nequen aliqua. Nibhphas eunulla quamve eger ipsum volutpa ligula mus feugiatm iquam rosed rerit.', '2016-09-12 16:02:30');
INSERT INTO `ticket_responses` VALUES ('4', '1', '1', 'Uam arcuduis fusce tempus afusce habitas enas cras montes. Leoetiam nuncsed atein aliquama aliquam lum roin laoreet uada. Illa aliquam dapibusc interdum liberom est enim pulvina seminteg. Esque sapien unc ibulum iaculis quam euismo imperd tincid tate quamnull donec nequesed ecenas ivamus velitsed quamal tristi blandit ipsump imperdie.', '2016-09-12 17:32:58');
INSERT INTO `ticket_responses` VALUES ('5', '1', '13', 'ennam himena metuscra itnunc eratfus tcras cidunt ligula ipsumnam. Llam sapienma laoree parturi metusves tfusce antenull. Euismo estmae ac aliquama bibendu lorem. Accumsan iaculis unc sceler liquam oin sque lum.Adipisci oin adipis laut nequen aliqua. Nib', '2016-09-12 19:23:20');
INSERT INTO `ticket_responses` VALUES ('6', '1', '13', 'Ipsumae molesti enas pellente nislqu sse. Ipsumves tesque nas diampr lum varius necinte uam. Que iquam ntum telluset massacra eratetia massan rhoncus ullam. Egestas eunulla turpisve ger sit mauris bus euismodd ligula enim. Lectus facilis ulum leo nean metusqui vitaef commodo orcivest varius anunc cras urnavest msed justop.', '2016-09-12 21:39:03');
INSERT INTO `ticket_responses` VALUES ('7', '4', '15', 'rhoncusvrhoncusvrhoncusvrhoncusvrhoncusvrhoncusv', '2016-09-12 21:44:41');
INSERT INTO `ticket_responses` VALUES ('8', '1', '1', 'Risus blandit praesent congued molestie tortor litora rhoncus. Musetiam ligulam arcuduis quam ad vitaenul. Morbi imperdie neque justonul teger aliquam pharetr ris leofusce. Enimphas bulum egestas oin ssed ivamus disse itur suscipit. Tiam tempusp justop ntum estnunc utcras turpisut amus tristi sfusce sodales uis enimlo rsed iam teger.', '2016-09-13 19:55:53');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `password` varchar(60) NOT NULL,
  `email` varchar(255) NOT NULL,
  `permission` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES ('1', 'admin', '$2a$10$xIvm9Lf8vcsKpBMjnhpWy.h1YJ7i4P3WCQb52HfAtH5l1zp062lqa', 'hudson19962009@gmail.com', '4');
INSERT INTO `users` VALUES ('5', 'criacao', '$2y$10$03V.McZZr6EsyPhSfDG4a.OQQ6C25Iwg9aOmpE9GbswslSdpC1i9K', 'criacao@dzoe.com.be', '2');
INSERT INTO `users` VALUES ('6', 'hughes', '$2y$10$laNL8N9tDb.Rp3.ZiauyH.3v0avoKv0sdC8eDfXqwMgIioYJNqR3W', 'hughes@hughes.com', '2');
INSERT INTO `users` VALUES ('8', 'freeman', '$2y$10$N57GGtWvbTnqslljBYywyucOxWZfZnF.Iuhq5nKX8awU/jRqiImwK', 'freeman@freeman.com', '2');
INSERT INTO `users` VALUES ('9', 'payne', '$2y$10$0CuixOmblvNYTry/4iBhu..Wj4RQyw/eUokQvVhzkjkjEbgemzNlC', 'payne@payne.com', '2');
INSERT INTO `users` VALUES ('10', 'harper', '$2y$10$89g2QFkwXr0Os4TiRRiz7Op8N9IHFWBqimjX.rJSNr2a5/PZ9sKzO', 'harper@harper.com', '2');
INSERT INTO `users` VALUES ('11', 'hunter', '$2y$10$Zjep56ej4/f/pGe3Utsn9eNt.NnkWbUldDeiqvj5V4ZiUntJCO6Ba', 'mark@hunter.com', '2');
INSERT INTO `users` VALUES ('12', 'martinez', '$2y$10$uBM.5W7fBS8JUbu65OZAn.AIe6UMlJ5.YkIQ/sv8c9Yh.q6sKYWOi', 'timothy@martinez.com', '2');
INSERT INTO `users` VALUES ('13', 'Danielle', '$2y$10$I0L.1302Q2VGjHDZNImdj.60CJ2T2j/vgDe.Ee5eqOHBzKxYsddeK', 'Danielle@Sanchez.com', '1');
INSERT INTO `users` VALUES ('14', 'kathy', '$2y$10$eWUQ6G0KiMEjuuKFeL8tEuF7s3BzBZr8VKsKE9SrZ8YMgt89mwrJW', 'Kathy@gmail.com', '1');
INSERT INTO `users` VALUES ('15', 'bryan', '$2y$10$fM7TikgtMlQwJxpswqDuIOfYWqx.irFKgdy0oPcLlTBwEkQOWXeHu', 'BryanPrice@gmail.com', '1');
INSERT INTO `users` VALUES ('16', 'ethan', '$2y$10$6SR24838MajSB73awPoqP.t08TAkQgAjGYk4EePvDGW3mvXj.vcza', 'EthanParker@parker.com', '1');
INSERT INTO `users` VALUES ('17', 'vincent', '$2y$10$xnG.KXc4nSks0IL2QJcod.qkz6c9iJ3IbMNEci8EmgUFrF7SDsqqy', 'VincentWells@gmail.com', '2');
INSERT INTO `users` VALUES ('18', 'Hayes', '$2y$10$9lyCw5.4M1/6M.Ti8/hz8uZEz12wFesxuTqTxv6kt.d4AaYeVk7yu', 'EthanHayes@gmail.com', '1');
