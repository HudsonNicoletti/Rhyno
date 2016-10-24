/*
Navicat MySQL Data Transfer

Source Server         : 127.0.0.1
Source Server Version : 50617
Source Host           : 127.0.0.1:3306
Source Database       : rhino

Target Server Type    : MYSQL
Target Server Version : 50617
File Encoding         : 65001

Date: 2016-10-24 17:28:53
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
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of assignments
-- ----------------------------
INSERT INTO `assignments` VALUES ('38', '3', '1');
INSERT INTO `assignments` VALUES ('39', '3', '21');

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of clients
-- ----------------------------
INSERT INTO `clients` VALUES ('1', '19', 'Douglas Fowler', '+1-202-555-0164', 'Premsuite.com', ' 14 av , 1003 ', '1055020', 'USA', 'New', 'NYC', 'f536eab2b448.jpg', 'US', '29', 'Premsuite', 'CEO');
INSERT INTO `clients` VALUES ('2', '20', 'Katherine Pena', '+1-202-555-0164', '', '83 av , 1003', '660145', 'USA', 'Miami', 'FL', 'b300b0a27f36.jpg', 'US766318813721', '29', '', '');
INSERT INTO `clients` VALUES ('3', '21', 'Daniel Newman', '077 4438 7096', null, '54 Great North Road', 'PL152YG', 'UK', 'HAYTON', 'LANDFORD', '7b762721b320.jpg', 'UKSP52YN', '10', 'Knockout Kickboxing', 'Caster');
INSERT INTO `clients` VALUES ('4', '22', 'Dominic Müller', '', '', '', '', '', '', '', null, '', '3', '', '');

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

-- ----------------------------
-- Table structure for department_members
-- ----------------------------
DROP TABLE IF EXISTS `department_members`;
CREATE TABLE `department_members` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `department` int(10) NOT NULL,
  `member` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=110 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of department_members
-- ----------------------------
INSERT INTO `department_members` VALUES ('8', '8', '1');
INSERT INTO `department_members` VALUES ('9', '8', '24');
INSERT INTO `department_members` VALUES ('26', '9', '25');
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
INSERT INTO `department_members` VALUES ('106', '9', '22');
INSERT INTO `department_members` VALUES ('107', '9', '1');
INSERT INTO `department_members` VALUES ('108', '9', '20');
INSERT INTO `department_members` VALUES ('109', '9', '21');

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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of estimate_items
-- ----------------------------
INSERT INTO `estimate_items` VALUES ('6', 'ITM5465465', '8', 'Lacinia unc llam risus', 'Lacinia unc llam risus', '66', '2395');
INSERT INTO `estimate_items` VALUES ('7', 'ITM5465466', '12', 'fadsfadsf', 'adsfsdfa', '10', '230');
INSERT INTO `estimate_items` VALUES ('8', 'ITM5465469', '1974735', 'TEST ITEM', 'HELLO', '9', '100');
INSERT INTO `estimate_items` VALUES ('11', 'ITM5465462', '13', 'sdfhjhj', 'jhjkfhj', '66', '220');
INSERT INTO `estimate_items` VALUES ('13', 'ITM8768143', '15', 'Nislnam ', 'Nislnam egestas laoreet nam entum odiophas iam ibulum aesent rosed. Lacinia conseq convalli tempusp ipsump sed. Maurisin facilis tur magnis mauris massama. Ris duis ras tdonec neque mi ulla ctetur sceleris egesta gsed lacusp.', '7', '777');
INSERT INTO `estimate_items` VALUES ('14', 'ITM17734.4', '12', 'suspendi ', 'Scum lum suspendi oin ipsumnam mstut. Odio ut disse quam quamin proin congued sociis itor. Sapiendo aptent laoreet nulla venenat tempus liquam. Justonul orem vel ctetur pulvinar felisq facilis nas luctus bus auctorpr lobortis.', '15', '199');
INSERT INTO `estimate_items` VALUES ('16', 'ITM48c65c3', '3', 'dasdsadasdas', 'dasdasdsa', '5', '5134');
INSERT INTO `estimate_items` VALUES ('17', 'ITMcf0eb98', '4', 'item 01', 'Mus viverr laciniap nullam ipsumin lectusn.', '7', '1499');
INSERT INTO `estimate_items` VALUES ('19', 'ITMfc7a4a8', '4', 'dfdsf', 'dsf', '7', '66');

-- ----------------------------
-- Table structure for estimate_requests
-- ----------------------------
DROP TABLE IF EXISTS `estimate_requests`;
CREATE TABLE `estimate_requests` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(255) DEFAULT NULL,
  `project` int(10) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `text` text,
  `budget` int(10) DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `date` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `status` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of estimate_requests
-- ----------------------------
INSERT INTO `estimate_requests` VALUES ('1', 'sadas', '3', 'dasdasdad', null, '100000', '', '2016-10-21 16:37:53', '2');
INSERT INTO `estimate_requests` VALUES ('2', 'asdasd', '3', 'Faucibus temporin', 'Faucibus temporin aliquama massan sodalesm aesent nunc. Ante rutrumnu lum quispr enean massama isque quam semper enean. Egetal egestas lus laoreet facilis eratphas ras himena lectuss liquam pretiu lacusaen ulum sodales sapienma tur lacinia.', '150000', '', '2016-10-21 16:37:53', '2');
INSERT INTO `estimate_requests` VALUES ('3', 'sdaasdddd', '3', 'senectus', 'Nas pellente aliquet tfusce ac ris naeos faucibus. Primis nunc snam nulla seminteg nunc ris turpiset feugiat. Aliquama diampr nislae molest nislsed nean imperdie turpis magnap senectus uisque justo nec viverr egestas turpisn aliquam.', '76800', '', '2016-10-21 16:37:55', '1');
INSERT INTO `estimate_requests` VALUES ('4', 'dds', '3', 'TEST', 'teste', '76800', '', '2016-10-21 16:37:57', '2');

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of estimate_reviews
-- ----------------------------
INSERT INTO `estimate_reviews` VALUES ('1', '12', 'Gravida quam disse nulla porta lus volutp enimsed. Lobortis volutpa purusp proin congued pornam dumin. Rfusce urnavest tate lum tristi nislin lus himenaeo lobortis leoetiam idnulla egestas ipsumma adipis imperdie iaculi mauris ulum uis.', '2016-09-20 21:11:43');
INSERT INTO `estimate_reviews` VALUES ('2', '8', 'Waaaaaaaay to pricy', '2016-09-20 21:51:09');
INSERT INTO `estimate_reviews` VALUES ('3', '8', 'Justov ent lacusp quiscras metusd eratetia magnap teger. Liberout tudin ger rutruma vestib sodale metusqui iquam eger. Leo nislae sed tiam miquis lectusa natoque quamut proin liquam diamin leofusce erossed quam snam aliquet conubia.', '2016-09-20 21:55:59');
INSERT INTO `estimate_reviews` VALUES ('4', '3', 'Curae accumsan laut quam cusut torquent congue accumsan. Metusd nec nisiinte oin laoreet elitphas. Entum ent quamnunc llaut uam amus lacusp ellus maurisve turpisp volutp msed faucibus tur disse iain dictumst aenean onec llus.', '2016-09-28 20:12:25');
INSERT INTO `estimate_reviews` VALUES ('5', '3', 'Isse enimlo suscip sed massacra bus abitur. Eroscu quamin ullam naeos rutruma adipis liberout. Sque sodale ras ssed nas donec sapiendo ornare liquam etsed bibendu disse esent dignis egesta nullap tsed proin vel ultrici.', '2016-09-28 20:28:49');

-- ----------------------------
-- Table structure for expenses
-- ----------------------------
DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `unique` varchar(255) NOT NULL,
  `amount` int(60) NOT NULL,
  `date` datetime NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `text` text,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of expenses
-- ----------------------------
INSERT INTO `expenses` VALUES ('2', 'test', '25000', '2016-09-01 16:14:13', 'test', 'test');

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
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of invoice_items
-- ----------------------------
INSERT INTO `invoice_items` VALUES ('1', 'ITM12356', '4', 'Lacini id inproin teger donec orciut itor lla dis', 'Nec mattisae metussed arcused massased roin molesti erdum maurisd ibulum. Pharetr facili lectusn nislqu teger euismo ulum gravidas. Turpisut eleifen ent naeos pretium ris enim ctetur aesent facili fringi dictumst blandit tempusp commodo sedlorem.', '3', '15000', '2016-09-06 16:41:59');
INSERT INTO `invoice_items` VALUES ('2', 'ITM123567', '4', 'Portad mnulla nuncn', 'Antenull consect isised iennam maurisin et erat dictumst fusce. Quam onec malesuad nequenu sapienv sociis ras. Miquis aesent convall aenean anteduis ger lum etiam magnaqu enean aesent scras rproin eratquis llam massa quamal posuere.', '10', '1500', '2016-09-06 17:39:50');
INSERT INTO `invoice_items` VALUES ('4', 'ITM123569', '4', 'test', 'test', '3', '10000', '2016-09-06 18:02:52');
INSERT INTO `invoice_items` VALUES ('5', 'ITM123564', '3', 'dfsadf', 'agfagdfa', '64', '4700', '2016-09-06 18:05:28');
INSERT INTO `invoice_items` VALUES ('11', 'ITMFIN', '12', 'fadsfadsf', 'adsfsdfa', '10', '230', null);
INSERT INTO `invoice_items` VALUES ('12', 'ITMINF', '12', 'suspendi ', 'Scum lum suspendi oin ipsumnam mstut. Odio ut disse quam quamin proin congued sociis itor. Sapiendo aptent laoreet nulla venenat tempus liquam. Justonul orem vel ctetur pulvinar felisq facilis nas luctus bus auctorpr lobortis.', '15', '199', null);
INSERT INTO `invoice_items` VALUES ('14', 'ITMad92a74', '5', 'sdfdfaadsf', 'Tur phasel sapienna disse ntum tortor. Posuered odioin loremnul tellus eroscu lacusp lacusp elemen turpisut. Oin himena quam sdonec necinte tristi tortor. Maurisd tcras uisque lla mauris rutrumnu ndisse liberoa elit egestas varius auctorpr.', '17', '195', '2016-09-28 21:19:50');
INSERT INTO `invoice_items` VALUES ('29', 'ITMb5bbfcf', '24', 'fadsfadsf', 'adsfsdfa', '10', '230', '2016-09-30 19:45:34');
INSERT INTO `invoice_items` VALUES ('30', 'ITMcfb5bbf', '24', 'suspendi ', 'Scum lum suspendi oin ipsumnam mstut. Odio ut disse quam quamin proin congued sociis itor. Sapiendo aptent laoreet nulla venenat tempus liquam. Justonul orem vel ctetur pulvinar felisq facilis nas luctus bus auctorpr lobortis.', '15', '199', '2016-09-30 19:45:34');
INSERT INTO `invoice_items` VALUES ('31', 'ITM0eeeab8', '25', 'item 01', 'Mus viverr laciniap nullam ipsumin lectusn.', '7', '1499', null);
INSERT INTO `invoice_items` VALUES ('32', 'ITM0ea8bee', '25', 'dfdsf', 'dsf', '7', '66', null);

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
  `payer` int(10) NOT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of invoice_payments
-- ----------------------------
INSERT INTO `invoice_payments` VALUES ('2', 'PAYfdef13c', '3', '12', '5565', '3', '2016-10-24 20:12:39', '21');
INSERT INTO `invoice_payments` VALUES ('3', 'PAY0d957f1', '3', '4', '93960', '3', '2016-10-24 20:26:54', '21');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of logs
-- ----------------------------
INSERT INTO `logs` VALUES ('1', '1', null, '1', '2016-09-13 14:30:58', 'a new client, Ethan Hayes');
INSERT INTO `logs` VALUES ('2', '1', null, '2', '2016-09-14 20:54:48', 'the department, All Members');
INSERT INTO `logs` VALUES ('3', '1', null, '2', '2016-09-26 14:19:39', 'Douglas Fowler\'s client information');

-- ----------------------------
-- Table structure for notifications
-- ----------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `modifier` int(10) NOT NULL,
  `receiver` int(10) NOT NULL,
  `text` text,
  `date` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `href` varchar(255) DEFAULT NULL,
  `new` int(10) DEFAULT NULL,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of notifications
-- ----------------------------
INSERT INTO `notifications` VALUES ('1', '1', '22', 'You are now assigned to a project!', '2016-10-17 15:02:07', '/project/PRO474019/overview', '1');
INSERT INTO `notifications` VALUES ('2', '1', '1', 'You are now assigned to a project!', '2016-10-17 15:02:08', '/project/PRO474019/overview', '0');
INSERT INTO `notifications` VALUES ('3', '1', '24', 'You are now assigned to a project!', '2016-10-17 15:02:08', '/project/PRO474019/overview', '1');
INSERT INTO `notifications` VALUES ('4', '1', '26', 'You are now assigned to a project!', '2016-10-17 15:02:08', '/project/PRO474019/overview', '1');
INSERT INTO `notifications` VALUES ('5', '1', '1', 'You are now assigned to a project!', '2016-10-17 15:05:52', '/project/PRO474019/overview', '0');
INSERT INTO `notifications` VALUES ('6', '1', '1', 'You are now assigned to a project!', '2016-10-17 15:10:32', '/project/PRO474019/overview', '0');
INSERT INTO `notifications` VALUES ('7', '1', '1', 'You are now assigned to a project!', '2016-10-17 15:11:35', '/project/PRO474019/overview', '0');
INSERT INTO `notifications` VALUES ('8', '1', '1', 'You are now assigned to a project!', '2016-10-17 15:26:29', '/project/PRO474019/overview', '0');
INSERT INTO `notifications` VALUES ('9', '1', '1', 'You are now assigned to a project!', '2016-10-17 15:27:11', '/project/PRO474019/overview', '0');

-- ----------------------------
-- Table structure for paypal_payments
-- ----------------------------
DROP TABLE IF EXISTS `paypal_payments`;
CREATE TABLE `paypal_payments` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `user` int(10) NOT NULL,
  `invoice` int(10) NOT NULL,
  `ppid` varchar(255) NOT NULL,
  `value` int(60) DEFAULT NULL,
  `date` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of paypal_payments
-- ----------------------------
INSERT INTO `paypal_payments` VALUES ('1', '21', '5', 'PAY-07U578769X4658432LAEMFKA', '3461', '2016-10-20 15:10:31');
INSERT INTO `paypal_payments` VALUES ('2', '21', '5', 'PAY-8DY828108X816904TLAEMHYQ', '3461', '2016-10-20 15:15:45');
INSERT INTO `paypal_payments` VALUES ('3', '21', '5', 'PAY-1P077810LS4081915LAEPHKY', '3461', '2016-10-20 18:39:38');
INSERT INTO `paypal_payments` VALUES ('4', '21', '4', 'PAY-77U45652YW223140TLAEPQMQ', '93600', '2016-10-20 18:58:57');
INSERT INTO `paypal_payments` VALUES ('5', '21', '4', 'PAY-7A950633H1476950ULAEPROQ', '93600', '2016-10-20 19:01:14');
INSERT INTO `paypal_payments` VALUES ('6', '21', '4', 'PAY-9MW37527T90157301LAEPTAI', '93600', '2016-10-20 19:04:33');
INSERT INTO `paypal_payments` VALUES ('7', '21', '24', 'PAY-5BD342031T581944RLAEQAGA', '5285', '2016-10-20 19:32:39');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of projects
-- ----------------------------
INSERT INTO `projects` VALUES ('1', 'PRO.974410', '1', 'Sportmart Website', '2', '2016-09-26', '2017-01-03', null, '1', 'Rfusce nequeal modnam sodale justov imperd ullamcor magnaves. Arcu erossed euismodd tristi neque liberos llaut egesta. Habitant orcivest musfusce lum ligulain lus. Necsed feugiat tortor oin tempusp sim ntum nislqu roin laut feugiatm tetiam.');
INSERT INTO `projects` VALUES ('3', 'PRO474019', '1', 'Knockout Kickboxing E-Commerce', '3', '2016-09-26', '2016-12-31', null, '1', 'Tempusp id ulla dolorma purusp nullam lus lum iam porttito. Enimphas ac daut condim ulum ipsumae lorem miin. Nec porttit pretium leofusce aliquete cing volutp semper quisut ut turpisp duinulla uscras hac ris noninte.');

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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of project_activities
-- ----------------------------
INSERT INTO `project_activities` VALUES ('8', '3', 'Varius musetiam sed placerat malesu montes ent mattis esent mauris porttit ris feugiatn element sapien aliquama arcused.', '21', '2016-09-26 20:53:16');
INSERT INTO `project_activities` VALUES ('9', '3', 'Requested an estimate.', '21', '2016-09-26 20:54:21');
INSERT INTO `project_activities` VALUES ('10', '3', 'Requested an estimate.', '21', '2016-09-28 19:56:47');
INSERT INTO `project_activities` VALUES ('11', '3', 'Requested an estimate.', '21', '2016-09-28 19:59:03');
INSERT INTO `project_activities` VALUES ('12', '3', 'Created a new estimate, \'Nam justop diamin condim vitae ris nuncsed. Tudin adipis turpisn scras nislae enimsus lum leo pharetra eduis. Isque dolornu temporin ornare facili eratphas uisque etiam eleifend ntum ornareve rutruma iam portad purusd lus euismo.\' to the project.', '1', '2016-09-28 20:10:43');
INSERT INTO `project_activities` VALUES ('13', '3', 'Added a new estimate item, \'dasdsadasdas\' to the project estimate \'#EST05a0377\'.', '1', '2016-09-28 20:11:47');
INSERT INTO `project_activities` VALUES ('14', '3', 'Estimate \'#EST05a0377\' sent to client.', '1', '2016-09-28 20:11:52');
INSERT INTO `project_activities` VALUES ('15', '3', 'Estimate \'#EST05a0377\' was declined and requested a review.', '21', '2016-09-28 20:12:26');
INSERT INTO `project_activities` VALUES ('16', '3', 'Estimate \'#EST05a0377\' sent to client.', '1', '2016-09-28 20:28:23');
INSERT INTO `project_activities` VALUES ('17', '3', 'Estimate \'#EST05a0377\' was declined and requested a review.', '21', '2016-09-28 20:28:49');
INSERT INTO `project_activities` VALUES ('18', '3', 'Estimate \'#EST05a0377\' sent to client.', '1', '2016-09-28 20:29:40');
INSERT INTO `project_activities` VALUES ('19', '3', 'Estimate \'#EST05a0377\' was declined.', '21', '2016-09-28 20:29:57');
INSERT INTO `project_activities` VALUES ('20', '3', 'Created a new invoice item, \'sdfdfaadsf\' to the project invoce \'#INV1731841\'.', '1', '2016-09-28 21:19:50');
INSERT INTO `project_activities` VALUES ('21', '3', 'Estimate \'#EST05a0377\' sent to client.', '1', '2016-09-28 21:21:22');
INSERT INTO `project_activities` VALUES ('22', '3', 'Added a new Payment \'#PAY0492fc6\'.', '1', '2016-09-29 21:52:16');
INSERT INTO `project_activities` VALUES ('23', '3', 'Added a new Payment \'#PAY06c7f32\'.', '1', '2016-09-29 21:52:49');
INSERT INTO `project_activities` VALUES ('24', '3', 'Created a new invoice, \'TEST\' to the project.', '1', '2016-09-30 16:28:03');
INSERT INTO `project_activities` VALUES ('25', '3', 'Created a new invoice item, \'sadasd\' to the project invoce \'#INVb850248\'.', '1', '2016-09-30 16:28:40');
INSERT INTO `project_activities` VALUES ('26', '3', 'Created a new invoice item, \'fasfdffasfdsaf\' to the project invoce \'#INVb850248\'.', '1', '2016-09-30 17:12:41');
INSERT INTO `project_activities` VALUES ('27', '3', 'Updated a invoice item, \'sadasd\' to the project invoce \'#INVb850248\'.', '1', '2016-09-30 19:37:46');
INSERT INTO `project_activities` VALUES ('28', '3', 'Created a new estimate, \'Tiam hac lectusin puru\' to the project.', '1', '2016-09-30 20:23:41');
INSERT INTO `project_activities` VALUES ('29', '3', 'Updated a estimate item, \'item 01\' to the project estimate \'#EST26ced60\'.', '1', '2016-09-30 20:27:31');
INSERT INTO `project_activities` VALUES ('30', '3', 'Estimate \'#EST26ced60\' sent to client.', '1', '2016-09-30 20:28:10');
INSERT INTO `project_activities` VALUES ('31', '3', 'Estimate \'#EST26ced60\' was accepted and invoiced as \'#INVfd306d3\' ', '21', '2016-09-30 20:29:33');
INSERT INTO `project_activities` VALUES ('32', '3', 'Estimate \'#EST26ced60\' was accepted and invoiced as \'#INV5c56265\' ', '21', '2016-09-30 20:32:35');
INSERT INTO `project_activities` VALUES ('33', '3', 'Uploaded \'teste\' to the project\'s files.', '1', '2016-09-30 20:54:46');
INSERT INTO `project_activities` VALUES ('34', '3', 'Removed \'teste\' from the project\'s files.', '1', '2016-09-30 20:55:04');
INSERT INTO `project_activities` VALUES ('35', '3', 'Added a new Payment \'#PAY7d41b04\'.', '1', '2016-09-30 21:42:16');
INSERT INTO `project_activities` VALUES ('36', '3', 'Updated project status!', '5', '2016-10-07 19:45:33');
INSERT INTO `project_activities` VALUES ('37', '3', 'Updated project status!', '5', '2016-10-07 19:45:41');
INSERT INTO `project_activities` VALUES ('38', '3', '', '21', '2016-10-18 14:49:56');
INSERT INTO `project_activities` VALUES ('39', '3', 'Vitaef sapiendo telluss afusce quis justop oin oin duifusce liberout sellus uis bibendum dis convalli hendre quat.', '1', '2016-10-21 14:29:39');
INSERT INTO `project_activities` VALUES ('40', '3', 'Requested an estimate.', '21', '2016-10-21 21:12:09');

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of project_estimates
-- ----------------------------
INSERT INTO `project_estimates` VALUES ('3', 'EST05a0377', '3', '2', 'Ger sapien nostra', '2016-09-28 00:00:00', '2016-09-30 00:00:00', '1');
INSERT INTO `project_estimates` VALUES ('4', 'EST26ced60', '3', '3', 'Tiam hac lectusin puru', '2016-09-27 00:00:00', '2016-09-30 00:00:00', '0');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of project_files
-- ----------------------------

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
  `last_recursion` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of project_invoices
-- ----------------------------
INSERT INTO `project_invoices` VALUES ('3', 'INV2641647', '3', '5', 'Amet lacusp lum eleifen', '2016-08-31 00:00:00', '2016-08-27 00:00:00', '0', null);
INSERT INTO `project_invoices` VALUES ('4', 'INV6834171', '3', '3', 'Sit suscip felis aesent liberout arcualiq aesent', '2016-09-06 00:00:00', '2016-09-10 00:00:00', '0', null);
INSERT INTO `project_invoices` VALUES ('5', 'INV1731841', '3', '4', 'Quamsusp ger natis ullamcor', '2016-09-04 00:00:00', '2016-09-06 00:00:00', '0', null);
INSERT INTO `project_invoices` VALUES ('6', 'INV2148713', '3', '4', 'Volutpat estmorbi lacus nas', '2016-09-06 00:00:00', '2016-09-06 00:00:00', '0', null);
INSERT INTO `project_invoices` VALUES ('12', 'INVIFN', '3', '3', 'Egesta erdum disse msed enas bibendu', '2016-08-08 00:00:00', '2016-09-01 00:00:00', '1', '2016-09-30 19:45:34');
INSERT INTO `project_invoices` VALUES ('24', 'RECbbfbf5c', '3', '1', 'Recursion from #INVIFN ', '2016-09-30 19:45:34', '2016-10-30 19:45:34', '0', '2016-09-30 19:45:34');
INSERT INTO `project_invoices` VALUES ('25', 'INV5c56265', '3', '4', 'Tiam hac lectusin puru', '2016-09-27 00:00:00', '2016-09-30 00:00:00', '0', '2016-09-30 00:00:00');

-- ----------------------------
-- Table structure for project_recursions
-- ----------------------------
DROP TABLE IF EXISTS `project_recursions`;
CREATE TABLE `project_recursions` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `project` int(10) NOT NULL,
  `invoice` int(10) NOT NULL,
  `status` int(10) NOT NULL,
  `due` datetime NOT NULL ON UPDATE CURRENT_TIMESTAMP,
  `last_recursion` datetime NOT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of project_recursions
-- ----------------------------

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
  `expires` datetime NOT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of request_codes
-- ----------------------------

-- ----------------------------
-- Table structure for stripe_payments
-- ----------------------------
DROP TABLE IF EXISTS `stripe_payments`;
CREATE TABLE `stripe_payments` (
  `_` int(10) NOT NULL AUTO_INCREMENT,
  `user` int(10) NOT NULL,
  `invoice` int(10) NOT NULL,
  `spid` varchar(255) NOT NULL,
  `value` int(60) DEFAULT NULL,
  `date` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`_`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of stripe_payments
-- ----------------------------
INSERT INTO `stripe_payments` VALUES ('1', '21', '25', 'ch_196kNsF1kx10X3ORae0Mzmb6', '11174', '2016-10-20 19:29:40');
INSERT INTO `stripe_payments` VALUES ('2', '21', '12', 'ch_196klCF1kx10X3OR5JK8ytZZ', '5544', '2016-10-20 19:53:46');
INSERT INTO `stripe_payments` VALUES ('3', '21', '12', 'ch_196kqPF1kx10X3ORunyxx8Lb', '5544', '2016-10-20 19:59:09');
INSERT INTO `stripe_payments` VALUES ('4', '21', '12', 'ch_1971BAF1kx10X3ORKU9OYe0q', '5549', '2016-10-21 13:25:38');
INSERT INTO `stripe_payments` VALUES ('5', '21', '12', 'ch_1971JDF1kx10X3OR730gNRvy', '5549', '2016-10-21 13:33:56');
INSERT INTO `stripe_payments` VALUES ('6', '21', '5', 'ch_1971j8F1kx10X3ORundMfIDa', '3464', '2016-10-21 14:00:44');
INSERT INTO `stripe_payments` VALUES ('7', '21', '24', 'ch_1972d7F1kx10X3ORboRKXIQI', '5285', '2016-10-21 14:58:34');
INSERT INTO `stripe_payments` VALUES ('8', '21', '4', 'ch_1988c9F1kx10X3OR8AfYXU0m', '93960', '2016-10-24 15:34:02');
INSERT INTO `stripe_payments` VALUES ('9', '21', '12', 'ch_198BrwF1kx10X3ORWcI7BBjB', '5565', '2016-10-24 19:02:34');
INSERT INTO `stripe_payments` VALUES ('10', '21', '12', 'ch_198CxkF1kx10X3ORGSDXyXVu', '5565', '2016-10-24 20:12:38');
INSERT INTO `stripe_payments` VALUES ('11', '21', '4', 'ch_198DBYF1kx10X3ORuH8Skbvf', '93960', '2016-10-24 20:26:54');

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tasks
-- ----------------------------
INSERT INTO `tasks` VALUES ('2', 'TSKcfcea86', '3', 'Orcivest ris ris nulla', 'Massacra ultric onec metusdo nulla ulum vulput. Orcivest ris ris nulla ligulain cursus uam. Maecenas nislae mus convall egetlor mauris quam varius sapien eroscu cursusve llam sodale massa orem ris llam nislnam convall magnis.', '2016-10-05 00:00:00', '1', '2016-09-30 22:07:50', '1', null);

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of task_collaborators
-- ----------------------------
INSERT INTO `task_collaborators` VALUES ('8', '2', '1', '1');
INSERT INTO `task_collaborators` VALUES ('9', '2', '20', '1');
INSERT INTO `task_collaborators` VALUES ('10', '2', '24', '1');
INSERT INTO `task_collaborators` VALUES ('11', '2', '21', '1');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of task_responses
-- ----------------------------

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
INSERT INTO `team` VALUES ('1', '1', 'Hudson Nicoletti', '+55-43-9679-9631', 'd2c0474dd10c.jpg');
INSERT INTO `team` VALUES ('20', '3', 'Jhon Doe', '+1-202-555-0148', '092c9d5d8747.jpg');
INSERT INTO `team` VALUES ('21', '5', 'Leandro Onofre', '+1-404-555-0174', '031595e25efe.jpg');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tickets
-- ----------------------------
INSERT INTO `tickets` VALUES ('1', '21', 'SUP00083ff', 'Egestasm lectusn', '4', '1', '2016-10-24 17:16:03', '2016-10-04 21:45:47');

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of ticket_responses
-- ----------------------------
INSERT INTO `ticket_responses` VALUES ('1', '1', '21', 'Augueph tincid oin nec faucibus aesent eratquis ent. Cursusve luctus egesta leocras liquam faucibus. Ullam loremnul arcualiq nullam montes lum cras potent sodale egestasm lectusn uam duis nostra nibhnul aliquet arcused sedlorem dumin tur.', '2016-10-04 21:45:47');
INSERT INTO `ticket_responses` VALUES ('2', '1', '1', 'Erat ridicul orciduis turpisp egetlor vivamus iquam natoque congue. Naeos sque utcras leopelle duis mauris. Malesu molesti nas diam consequa lisis puruscra. Acum rhoncusv in lus turpisve nec. Vulput congue magnapro porta metuscra oin. Quis metusqui egestasm sceler magnap nec onec ullamco portamor nibhphas felis morbi ndisse viverr.', '2016-10-04 21:48:35');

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
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES ('1', 'admin', '$2y$10$gabEFku4DUe48sMZBAQnd.q0jxa4W1FBvtbBgYk04RTKgbsu6Tk4q', 'desenvolvimento@dzoe.com.br', '3');
INSERT INTO `users` VALUES ('5', 'criacao', '$2y$10$VaNrAuzM.bCZSO2EhlPGgOmGKBjnc7cWN3QJJpgCsiPR1L2QXGOhq', 'criacao@dzoe.com.brd', '2');
INSERT INTO `users` VALUES ('6', 'hughes', '$2y$10$laNL8N9tDb.Rp3.ZiauyH.3v0avoKv0sdC8eDfXqwMgIioYJNqR3W', 'hughes@hughes.com', '2');
INSERT INTO `users` VALUES ('8', 'freeman', '$2y$10$N57GGtWvbTnqslljBYywyucOxWZfZnF.Iuhq5nKX8awU/jRqiImwK', 'freeman@freeman.com', '2');
INSERT INTO `users` VALUES ('9', 'payne', '$2y$10$0CuixOmblvNYTry/4iBhu..Wj4RQyw/eUokQvVhzkjkjEbgemzNlC', 'payne@payne.com', '2');
INSERT INTO `users` VALUES ('10', 'harper', '$2y$10$89g2QFkwXr0Os4TiRRiz7Op8N9IHFWBqimjX.rJSNr2a5/PZ9sKzO', 'harper@harper.com', '2');
INSERT INTO `users` VALUES ('11', 'hunter', '$2y$10$Zjep56ej4/f/pGe3Utsn9eNt.NnkWbUldDeiqvj5V4ZiUntJCO6Ba', 'mark@hunter.com', '2');
INSERT INTO `users` VALUES ('12', 'martinez', '$2y$10$uBM.5W7fBS8JUbu65OZAn.AIe6UMlJ5.YkIQ/sv8c9Yh.q6sKYWOi', 'timothy@martinez.com', '3');
INSERT INTO `users` VALUES ('13', 'Danielle', '$2y$10$I0L.1302Q2VGjHDZNImdj.60CJ2T2j/vgDe.Ee5eqOHBzKxYsddeK', 'Danielle@Sanchez.com', '1');
INSERT INTO `users` VALUES ('14', 'kathy', '$2y$10$eWUQ6G0KiMEjuuKFeL8tEuF7s3BzBZr8VKsKE9SrZ8YMgt89mwrJW', 'Kathy@gmail.com', '1');
INSERT INTO `users` VALUES ('15', 'bryan', '$2y$10$fM7TikgtMlQwJxpswqDuIOfYWqx.irFKgdy0oPcLlTBwEkQOWXeHu', 'BryanPrice@gmail.com', '1');
INSERT INTO `users` VALUES ('16', 'ethan', '$2y$10$6SR24838MajSB73awPoqP.t08TAkQgAjGYk4EePvDGW3mvXj.vcza', 'EthanParker@parker.com', '1');
INSERT INTO `users` VALUES ('17', 'vincent', '$2y$10$xnG.KXc4nSks0IL2QJcod.qkz6c9iJ3IbMNEci8EmgUFrF7SDsqqy', 'VincentWells@gmail.com', '2');
INSERT INTO `users` VALUES ('18', 'Hayes', '$2y$10$9lyCw5.4M1/6M.Ti8/hz8uZEz12wFesxuTqTxv6kt.d4AaYeVk7yu', 'EthanHayes@gmail.com', '1');
INSERT INTO `users` VALUES ('19', 'Douglas', '$2y$10$9gXMJUvlt24Y6DuWPI5KPeY/Gq6R8z/zOYsyMGQCTBJOGNY3ytHVS', 'DouglasFowler@gmail.com', '1');
INSERT INTO `users` VALUES ('20', 'Katherine', '$2y$10$Ou1sTfvka8RsLE64Ux3XFO9rtVyUfiVXktzRuSYCEUdIoqTtGnn7.', 'KatherinePena@gmail.com', '1');
INSERT INTO `users` VALUES ('21', 'Daniel', '$2y$10$vQ0.xaShu1JnvrVY4YVRl.F1Pug8O0oqWJI74Cs5Zj/rT7AlqZNOq', 'DanielNewman@gmail.com', '1');
INSERT INTO `users` VALUES ('22', 'Dominic', '$2y$10$LZEeUnPstnSh4JEZ.kok8OEbJLdpehjg8d2p2R9sJPUgqWFZkoiJG', 'DominicMuller@yahoo.com', '1');

-- ----------------------------
-- Event structure for Check Project Recursions
-- ----------------------------
DROP EVENT IF EXISTS `Check Project Recursions`;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` EVENT `Check Project Recursions` ON SCHEDULE EVERY 1 DAY STARTS '2016-09-29 14:26:41' ON COMPLETION NOT PRESERVE ENABLE DO INSERT INTO project_recursions (invoice,project,status,due,last_recursion) SELECT _,project,status,due,last_recursion from project_invoices where recurring = 1 and  NOW() >= last_recursion + INTERVAL 1 MONTH
;;
DELIMITER ;

-- ----------------------------
-- Event structure for Request Codes Reset
-- ----------------------------
DROP EVENT IF EXISTS `Request Codes Reset`;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` EVENT `Request Codes Reset` ON SCHEDULE EVERY 1 MINUTE STARTS '2016-09-26 16:28:15' ON COMPLETION NOT PRESERVE ENABLE DO DELETE FROM request_codes WHERE NOW() <= expires
;;
DELIMITER ;
