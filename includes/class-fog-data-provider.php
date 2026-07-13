<?php
/**
 * Provides realistic American names, addresses, and related fake data.
 *
 * @package WC_Fake_Order_Generator
 * @author  Hossein <hi@hossein.uk>
 */

// Prevent direct file access.
defined( 'ABSPATH' ) || exit;

/**
 * Class FOG_Data_Provider
 *
 * Static helpers used while building fake customer and order details.
 *
 * @author Hossein <hi@hossein.uk>
 */
class FOG_Data_Provider {

	/**
	 * Return a large pool of common American first names.
	 *
	 * @author Hossein <hi@hossein.uk>
	 * @return array
	 */
	public static function get_first_names() {
        return [
            // Male names
            'James', 'John', 'Robert', 'Michael', 'William', 'David', 'Richard',
            'Joseph', 'Thomas', 'Charles', 'Christopher', 'Daniel', 'Matthew',
            'Anthony', 'Mark', 'Donald', 'Steven', 'Paul', 'Andrew', 'Joshua',
            'Kenneth', 'Kevin', 'Brian', 'George', 'Timothy', 'Ronald', 'Edward',
            'Jason', 'Jeffrey', 'Ryan', 'Jacob', 'Gary', 'Nicholas', 'Eric',
            'Jonathan', 'Stephen', 'Larry', 'Justin', 'Scott', 'Brandon',
            'Benjamin', 'Samuel', 'Raymond', 'Gregory', 'Frank', 'Alexander',
            'Patrick', 'Jack', 'Dennis', 'Jerry', 'Tyler', 'Aaron', 'Jose',
            'Adam', 'Henry', 'Nathan', 'Douglas', 'Zachary', 'Peter', 'Kyle',
            'Walter', 'Ethan', 'Jeremy', 'Harold', 'Keith', 'Christian', 'Roger',
            'Noah', 'Gerald', 'Carl', 'Terry', 'Sean', 'Austin', 'Arthur',
            'Lawrence', 'Dylan', 'Jesse', 'Jordan', 'Bryan', 'Billy', 'Joe',
            'Bruce', 'Gabriel', 'Logan', 'Albert', 'Willie', 'Alan', 'Juan',
            'Wayne', 'Elijah', 'Randy', 'Roy', 'Vincent', 'Ralph', 'Eugene',
            'Russell', 'Bobby', 'Mason', 'Philip', 'Louis', 'Liam', 'Oliver',
            // Female names
            'Mary', 'Patricia', 'Jennifer', 'Linda', 'Barbara', 'Elizabeth',
            'Susan', 'Jessica', 'Sarah', 'Karen', 'Lisa', 'Nancy', 'Betty',
            'Margaret', 'Sandra', 'Ashley', 'Dorothy', 'Kimberly', 'Emily',
            'Donna', 'Michelle', 'Carol', 'Amanda', 'Melissa', 'Deborah',
            'Stephanie', 'Rebecca', 'Sharon', 'Laura', 'Cynthia', 'Kathleen',
            'Amy', 'Angela', 'Shirley', 'Anna', 'Brenda', 'Pamela', 'Emma',
            'Nicole', 'Helen', 'Samantha', 'Katherine', 'Christine', 'Debra',
            'Rachel', 'Carolyn', 'Janet', 'Catherine', 'Maria', 'Heather',
            'Diane', 'Julie', 'Joyce', 'Victoria', 'Kelly', 'Christina',
            'Lauren', 'Joan', 'Evelyn', 'Olivia', 'Judith', 'Megan', 'Cheryl',
            'Martha', 'Andrea', 'Frances', 'Hannah', 'Jacqueline', 'Ann',
            'Gloria', 'Jean', 'Kathryn', 'Alice', 'Teresa', 'Sara', 'Janice',
            'Doris', 'Madison', 'Julia', 'Grace', 'Judy', 'Abigail', 'Marie',
            'Denise', 'Beverly', 'Amber', 'Theresa', 'Marilyn', 'Danielle',
            'Diana', 'Brittany', 'Natalie', 'Sophia', 'Rose', 'Isabella',
            'Alexis', 'Kayla', 'Charlotte', 'Ava', 'Mia', 'Ella', 'Alyssa',
        ];
    }

    /**
     * Large pool of common American last names.
     * @author Hossein <hi@hossein.uk>
     */
    public static function get_last_names(): array {
        return [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller',
            'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez',
            'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin',
            'Lee', 'Perez', 'Thompson', 'White', 'Harris', 'Sanchez', 'Clark',
            'Ramirez', 'Lewis', 'Robinson', 'Walker', 'Young', 'Allen', 'King',
            'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill', 'Flores', 'Green',
            'Adams', 'Nelson', 'Baker', 'Hall', 'Rivera', 'Campbell', 'Mitchell',
            'Carter', 'Roberts', 'Turner', 'Phillips', 'Evans', 'Collins', 'Parker',
            'Edwards', 'Stewart', 'Flores', 'Morris', 'Nguyen', 'Murphy', 'Rivera',
            'Cook', 'Rogers', 'Morgan', 'Peterson', 'Cooper', 'Reed', 'Bailey',
            'Bell', 'Gomez', 'Kelly', 'Howard', 'Ward', 'Cox', 'Diaz', 'Richardson',
            'Wood', 'Watson', 'Brooks', 'Bennett', 'Gray', 'James', 'Reyes',
            'Cruz', 'Hughes', 'Price', 'Myers', 'Long', 'Foster', 'Sanders',
            'Ross', 'Morales', 'Powell', 'Sullivan', 'Russell', 'Ortiz', 'Jenkins',
            'Gutierrez', 'Perry', 'Butler', 'Barnes', 'Fisher', 'Henderson',
            'Coleman', 'Simmons', 'Patterson', 'Jordan', 'Reynolds', 'Hamilton',
            'Graham', 'Kim', 'Gonzales', 'Alexander', 'Ramos', 'Wallace', 'Griffin',
            'West', 'Cole', 'Hayes', 'Chavez', 'Gibson', 'Bryant', 'Ellis',
            'Stevens', 'Murray', 'Ford', 'Marshall', 'Owens', 'McDonald', 'Harrison',
            'Ruiz', 'Kennedy', 'Wells', 'Alvarez', 'Woods', 'Mendoza', 'Castillo',
            'Olson', 'Webb', 'Washington', 'Tucker', 'Freeman', 'Burns', 'Henry',
            'Vasquez', 'Snyder', 'Simpson', 'Crawford', 'Jimenez', 'Porter',
            'Mason', 'Shaw', 'Gordon', 'Wagner', 'Hunter', 'Romero', 'Hicks',
        ];
    }

    /**
     * Street name components for realistic US addresses.
     * @author Hossein <hi@hossein.uk>
     */
    public static function get_street_names(): array {
        return [
            'Main', 'Oak', 'Maple', 'Cedar', 'Pine', 'Elm', 'Washington',
            'Lake', 'Hill', 'Park', 'River', 'Sunset', 'Sunrise', 'Forest',
            'Meadow', 'Valley', 'Spring', 'Willow', 'Cherry', 'Birch',
            'Walnut', 'Chestnut', 'Lincoln', 'Jefferson', 'Madison', 'Adams',
            'Franklin', 'Grant', 'Wilson', 'Monroe', 'Jackson', 'Highland',
            'Broad', 'Church', 'Market', 'Mill', 'School', 'College', 'Ridge',
            'Creek', 'Orchard', 'Garden', 'Lakeview', 'Hillside', 'Brookside',
            'Greenwood', 'Fairview', 'Pleasant', 'Diamond', 'Golden', 'Silver',
            'Crystal', 'Harvest', 'Heritage', 'Liberty', 'Freedom', 'Union',
            'Center', 'Central', 'Commerce', 'Industrial', 'Harbor', 'Bay',
            'Ocean', 'Shore', 'Cliff', 'Canyon', 'Prairie', 'Timber',
            'Stonegate', 'Foxwood', 'Clearwater', 'Bluebell', 'Rosewood',
        ];
    }

    /**
     * Street suffixes.
     * @author Hossein <hi@hossein.uk>
     */
    public static function get_street_suffixes(): array {
        return [
            'St', 'Ave', 'Blvd', 'Dr', 'Rd', 'Ln', 'Way', 'Ct',
            'Pl', 'Ter', 'Cir', 'Trail', 'Pass', 'Run', 'Loop',
        ];
    }

    /**
     * US States with cities and ZIP code ranges.
     * @author Hossein <hi@hossein.uk>
     */
    public static function get_states_data(): array {
        return [
            'AL' => [
                'name'  => 'Alabama',
                'cities' => [ 'Birmingham', 'Montgomery', 'Huntsville', 'Mobile', 'Tuscaloosa' ],
                'zip_prefix' => [ '350', '351', '352', '354', '355', '356', '357', '358', '359', '360', '361', '362', '363', '364', '365', '366', '367', '368', '369' ],
            ],
            'AK' => [
                'name'  => 'Alaska',
                'cities' => [ 'Anchorage', 'Fairbanks', 'Juneau', 'Sitka', 'Ketchikan' ],
                'zip_prefix' => [ '995', '996', '997', '998', '999' ],
            ],
            'AZ' => [
                'name'  => 'Arizona',
                'cities' => [ 'Phoenix', 'Tucson', 'Scottsdale', 'Mesa', 'Chandler', 'Gilbert', 'Glendale', 'Peoria', 'Tempe' ],
                'zip_prefix' => [ '850', '851', '852', '853', '855', '856', '857', '859', '860', '863', '864', '865' ],
            ],
            'AR' => [
                'name'  => 'Arkansas',
                'cities' => [ 'Little Rock', 'Fort Smith', 'Fayetteville', 'Springdale', 'Jonesboro' ],
                'zip_prefix' => [ '716', '717', '718', '719', '720', '721', '722', '723', '724', '725', '726', '727', '728', '729' ],
            ],
            'CA' => [
                'name'  => 'California',
                'cities' => [ 'Los Angeles', 'San Francisco', 'San Diego', 'Sacramento', 'San Jose', 'Fresno', 'Long Beach', 'Oakland', 'Bakersfield', 'Anaheim', 'Santa Ana', 'Riverside', 'Stockton', 'Irvine', 'Chula Vista' ],
                'zip_prefix' => [ '900', '901', '902', '903', '904', '905', '906', '907', '908', '910', '911', '912', '913', '914', '915', '916', '917', '918', '919', '920', '921', '922', '923', '924', '925', '926', '927', '928', '930', '931', '932', '933', '934', '935', '936', '937', '938', '939', '940', '941', '942', '943', '944', '945', '946', '947', '948', '949', '950', '951', '952', '953', '954', '955', '956', '957', '958', '959', '960', '961' ],
            ],
            'CO' => [
                'name'  => 'Colorado',
                'cities' => [ 'Denver', 'Colorado Springs', 'Aurora', 'Fort Collins', 'Lakewood', 'Boulder', 'Pueblo', 'Arvada' ],
                'zip_prefix' => [ '800', '801', '802', '803', '804', '805', '806', '807', '808', '809', '810', '811', '812', '813', '814', '815', '816' ],
            ],
            'CT' => [
                'name'  => 'Connecticut',
                'cities' => [ 'Bridgeport', 'New Haven', 'Hartford', 'Stamford', 'Waterbury', 'Norwalk' ],
                'zip_prefix' => [ '060', '061', '062', '063', '064', '065', '066', '067', '068', '069' ],
            ],
            'FL' => [
                'name'  => 'Florida',
                'cities' => [ 'Jacksonville', 'Miami', 'Tampa', 'Orlando', 'St. Petersburg', 'Hialeah', 'Tallahassee', 'Fort Lauderdale', 'Cape Coral', 'Pembroke Pines', 'Boca Raton', 'Naples', 'Gainesville' ],
                'zip_prefix' => [ '320', '321', '322', '323', '324', '325', '326', '327', '328', '329', '330', '331', '332', '333', '334', '335', '336', '337', '338', '339', '341', '342', '344', '346', '347', '349' ],
            ],
            'GA' => [
                'name'  => 'Georgia',
                'cities' => [ 'Atlanta', 'Augusta', 'Columbus', 'Savannah', 'Athens', 'Sandy Springs', 'Macon', 'Roswell', 'Albany' ],
                'zip_prefix' => [ '300', '301', '302', '303', '304', '305', '306', '307', '308', '309', '310', '311', '312', '313', '314', '315', '316', '317', '318', '319' ],
            ],
            'ID' => [
                'name'  => 'Idaho',
                'cities' => [ 'Boise', 'Nampa', 'Meridian', 'Idaho Falls', 'Pocatello', 'Caldwell', 'Coeur d\'Alene' ],
                'zip_prefix' => [ '832', '833', '834', '835', '836', '837', '838' ],
            ],
            'IL' => [
                'name'  => 'Illinois',
                'cities' => [ 'Chicago', 'Aurora', 'Naperville', 'Joliet', 'Rockford', 'Springfield', 'Elgin', 'Peoria', 'Champaign', 'Waukegan' ],
                'zip_prefix' => [ '600', '601', '602', '603', '604', '605', '606', '607', '608', '609', '610', '611', '612', '613', '614', '615', '616', '617', '618', '619', '620', '622', '623', '624', '625', '626', '627', '628', '629' ],
            ],
            'IN' => [
                'name'  => 'Indiana',
                'cities' => [ 'Indianapolis', 'Fort Wayne', 'Evansville', 'South Bend', 'Carmel', 'Fishers', 'Bloomington', 'Hammond' ],
                'zip_prefix' => [ '460', '461', '462', '463', '464', '465', '466', '467', '468', '469', '470', '471', '472', '473', '474', '475', '476', '477', '478', '479' ],
            ],
            'IA' => [
                'name'  => 'Iowa',
                'cities' => [ 'Des Moines', 'Cedar Rapids', 'Davenport', 'Sioux City', 'Iowa City', 'Waterloo', 'Ames' ],
                'zip_prefix' => [ '500', '501', '502', '503', '504', '505', '506', '507', '508', '509', '510', '511', '512', '513', '514', '515', '516', '520', '521', '522', '523', '524', '525', '526', '527', '528' ],
            ],
            'KS' => [
                'name'  => 'Kansas',
                'cities' => [ 'Wichita', 'Overland Park', 'Kansas City', 'Olathe', 'Topeka', 'Lawrence', 'Shawnee' ],
                'zip_prefix' => [ '660', '661', '662', '664', '665', '666', '667', '668', '669', '670', '671', '672', '673', '674', '675', '676', '677', '678', '679' ],
            ],
            'KY' => [
                'name'  => 'Kentucky',
                'cities' => [ 'Louisville', 'Lexington', 'Bowling Green', 'Owensboro', 'Covington', 'Richmond', 'Georgetown' ],
                'zip_prefix' => [ '400', '401', '402', '403', '404', '405', '406', '407', '408', '409', '410', '411', '412', '413', '414', '415', '416', '417', '418' ],
            ],
            'LA' => [
                'name'  => 'Louisiana',
                'cities' => [ 'New Orleans', 'Baton Rouge', 'Shreveport', 'Metairie', 'Lafayette', 'Lake Charles', 'Kenner' ],
                'zip_prefix' => [ '700', '701', '703', '704', '705', '706', '707', '708', '710', '711', '712', '713', '714' ],
            ],
            'ME' => [
                'name'  => 'Maine',
                'cities' => [ 'Portland', 'Lewiston', 'Bangor', 'South Portland', 'Auburn', 'Augusta' ],
                'zip_prefix' => [ '039', '040', '041', '042', '043', '044', '045', '046', '047', '048', '049' ],
            ],
            'MD' => [
                'name'  => 'Maryland',
                'cities' => [ 'Baltimore', 'Frederick', 'Rockville', 'Gaithersburg', 'Bowie', 'Hagerstown', 'Annapolis', 'College Park' ],
                'zip_prefix' => [ '206', '207', '208', '209', '210', '211', '212', '214', '215', '216', '217', '218', '219' ],
            ],
            'MA' => [
                'name'  => 'Massachusetts',
                'cities' => [ 'Boston', 'Worcester', 'Springfield', 'Cambridge', 'Lowell', 'Brockton', 'Quincy', 'Lynn', 'New Bedford', 'Fall River' ],
                'zip_prefix' => [ '010', '011', '012', '013', '014', '015', '016', '017', '018', '019', '020', '021', '022', '023', '024', '025', '026', '027' ],
            ],
            'MI' => [
                'name'  => 'Michigan',
                'cities' => [ 'Detroit', 'Grand Rapids', 'Warren', 'Sterling Heights', 'Ann Arbor', 'Lansing', 'Flint', 'Dearborn', 'Livonia', 'Troy', 'Westland', 'Kalamazoo' ],
                'zip_prefix' => [ '480', '481', '482', '483', '484', '485', '486', '487', '488', '489', '490', '491', '492', '493', '494', '495', '496', '497', '498', '499' ],
            ],
            'MN' => [
                'name'  => 'Minnesota',
                'cities' => [ 'Minneapolis', 'Saint Paul', 'Rochester', 'Duluth', 'Brooklyn Park', 'Plymouth', 'Saint Cloud', 'Eagan' ],
                'zip_prefix' => [ '550', '551', '553', '554', '555', '556', '557', '558', '559', '560', '561', '562', '563', '564', '565', '566', '567' ],
            ],
            'MS' => [
                'name'  => 'Mississippi',
                'cities' => [ 'Jackson', 'Gulfport', 'Southaven', 'Hattiesburg', 'Biloxi', 'Meridian' ],
                'zip_prefix' => [ '386', '387', '388', '389', '390', '391', '392', '393', '394', '395', '396', '397' ],
            ],
            'MO' => [
                'name'  => 'Missouri',
                'cities' => [ 'Kansas City', 'Saint Louis', 'Springfield', 'Columbia', 'Independence', "Lee's Summit", 'O\'Fallon', 'St. Joseph' ],
                'zip_prefix' => [ '630', '631', '633', '634', '635', '636', '637', '638', '639', '640', '641', '644', '645', '646', '647', '648', '649', '650', '651', '652', '653', '654', '655', '656', '657', '658' ],
            ],
            'MT' => [
                'name'  => 'Montana',
                'cities' => [ 'Billings', 'Missoula', 'Great Falls', 'Bozeman', 'Butte', 'Helena', 'Kalispell' ],
                'zip_prefix' => [ '590', '591', '592', '593', '594', '595', '596', '597', '598', '599' ],
            ],
            'NE' => [
                'name'  => 'Nebraska',
                'cities' => [ 'Omaha', 'Lincoln', 'Bellevue', 'Grand Island', 'Kearney', 'Fremont' ],
                'zip_prefix' => [ '680', '681', '683', '684', '685', '686', '687', '688', '689', '690', '691', '692', '693' ],
            ],
            'NV' => [
                'name'  => 'Nevada',
                'cities' => [ 'Las Vegas', 'Henderson', 'Reno', 'North Las Vegas', 'Sparks', 'Carson City' ],
                'zip_prefix' => [ '889', '890', '891', '893', '894', '895', '897', '898' ],
            ],
            'NH' => [
                'name'  => 'New Hampshire',
                'cities' => [ 'Manchester', 'Nashua', 'Concord', 'Derry', 'Dover', 'Rochester', 'Salem' ],
                'zip_prefix' => [ '030', '031', '032', '033', '034', '035', '036', '037', '038' ],
            ],
            'NJ' => [
                'name'  => 'New Jersey',
                'cities' => [ 'Newark', 'Jersey City', 'Paterson', 'Elizabeth', 'Edison', 'Woodbridge', 'Lakewood', 'Toms River', 'Hamilton', 'Trenton' ],
                'zip_prefix' => [ '070', '071', '072', '073', '074', '075', '076', '077', '078', '079', '080', '081', '082', '083', '084', '085', '086', '087', '088', '089' ],
            ],
            'NM' => [
                'name'  => 'New Mexico',
                'cities' => [ 'Albuquerque', 'Las Cruces', 'Rio Rancho', 'Santa Fe', 'Roswell', 'Farmington' ],
                'zip_prefix' => [ '870', '871', '872', '873', '874', '875', '877', '878', '879', '880', '881', '882', '883', '884' ],
            ],
            'NY' => [
                'name'  => 'New York',
                'cities' => [ 'New York City', 'Buffalo', 'Rochester', 'Yonkers', 'Syracuse', 'Albany', 'New Rochelle', 'Mount Vernon', 'Schenectady', 'Utica', 'White Plains', 'Brooklyn' ],
                'zip_prefix' => [ '100', '101', '102', '103', '104', '105', '106', '107', '108', '109', '110', '111', '112', '113', '114', '115', '116', '117', '118', '119', '120', '121', '122', '123', '124', '125', '126', '127', '128', '129', '130', '131', '132', '133', '134', '135', '136', '137', '138', '139', '140', '141', '142', '143', '144', '145', '146', '147', '148', '149' ],
            ],
            'NC' => [
                'name'  => 'North Carolina',
                'cities' => [ 'Charlotte', 'Raleigh', 'Greensboro', 'Durham', 'Winston-Salem', 'Fayetteville', 'Cary', 'Wilmington', 'High Point', 'Concord' ],
                'zip_prefix' => [ '270', '271', '272', '273', '274', '275', '276', '277', '278', '279', '280', '281', '282', '283', '284', '285', '286', '287', '288', '289' ],
            ],
            'ND' => [
                'name'  => 'North Dakota',
                'cities' => [ 'Fargo', 'Bismarck', 'Grand Forks', 'Minot', 'West Fargo', 'Mandan' ],
                'zip_prefix' => [ '580', '581', '582', '583', '584', '585', '586', '587', '588' ],
            ],
            'OH' => [
                'name'  => 'Ohio',
                'cities' => [ 'Columbus', 'Cleveland', 'Cincinnati', 'Toledo', 'Akron', 'Dayton', 'Parma', 'Canton', 'Youngstown', 'Lorain', 'Hamilton', 'Springfield' ],
                'zip_prefix' => [ '430', '431', '432', '433', '434', '435', '436', '437', '438', '439', '440', '441', '442', '443', '444', '445', '446', '447', '448', '449', '450', '451', '452', '453', '454', '455', '456', '457', '458' ],
            ],
            'OK' => [
                'name'  => 'Oklahoma',
                'cities' => [ 'Oklahoma City', 'Tulsa', 'Norman', 'Broken Arrow', 'Lawton', 'Edmond', 'Moore', 'Midwest City' ],
                'zip_prefix' => [ '730', '731', '734', '735', '736', '737', '738', '739', '740', '741', '743', '744', '745', '746', '747', '748', '749' ],
            ],
            'OR' => [
                'name'  => 'Oregon',
                'cities' => [ 'Portland', 'Salem', 'Eugene', 'Gresham', 'Hillsboro', 'Beaverton', 'Bend', 'Medford', 'Springfield', 'Corvallis' ],
                'zip_prefix' => [ '970', '971', '972', '973', '974', '975', '976', '977', '978', '979' ],
            ],
            'PA' => [
                'name'  => 'Pennsylvania',
                'cities' => [ 'Philadelphia', 'Pittsburgh', 'Allentown', 'Erie', 'Reading', 'Scranton', 'Bethlehem', 'Lancaster', 'Harrisburg', 'Altoona', 'York', 'Wilkes-Barre' ],
                'zip_prefix' => [ '150', '151', '152', '153', '154', '155', '156', '157', '158', '159', '160', '161', '162', '163', '164', '165', '166', '167', '168', '169', '170', '171', '172', '173', '174', '175', '176', '177', '178', '179', '180', '181', '182', '183', '184', '185', '186', '187', '188', '189', '190', '191', '192', '193', '194', '195', '196' ],
            ],
            'RI' => [
                'name'  => 'Rhode Island',
                'cities' => [ 'Providence', 'Warwick', 'Cranston', 'Pawtucket', 'East Providence', 'Woonsocket' ],
                'zip_prefix' => [ '028', '029' ],
            ],
            'SC' => [
                'name'  => 'South Carolina',
                'cities' => [ 'Columbia', 'Charleston', 'North Charleston', 'Mount Pleasant', 'Rock Hill', 'Greenville', 'Summerville', 'Goose Creek', 'Hilton Head' ],
                'zip_prefix' => [ '290', '291', '292', '293', '294', '295', '296', '297', '298', '299' ],
            ],
            'SD' => [
                'name'  => 'South Dakota',
                'cities' => [ 'Sioux Falls', 'Rapid City', 'Aberdeen', 'Brookings', 'Watertown', 'Mitchell' ],
                'zip_prefix' => [ '570', '571', '572', '573', '574', '575', '576', '577' ],
            ],
            'TN' => [
                'name'  => 'Tennessee',
                'cities' => [ 'Nashville', 'Memphis', 'Knoxville', 'Chattanooga', 'Clarksville', 'Murfreesboro', 'Jackson', 'Franklin', 'Johnson City' ],
                'zip_prefix' => [ '370', '371', '372', '373', '374', '376', '377', '378', '379', '380', '381', '382', '383', '384', '385' ],
            ],
            'TX' => [
                'name'  => 'Texas',
                'cities' => [ 'Houston', 'San Antonio', 'Dallas', 'Austin', 'Fort Worth', 'El Paso', 'Arlington', 'Corpus Christi', 'Plano', 'Laredo', 'Lubbock', 'Garland', 'Irving', 'Amarillo', 'Grand Prairie', 'McKinney', 'Frisco', 'Waco', 'Killeen', 'Denton' ],
                'zip_prefix' => [ '750', '751', '752', '753', '754', '755', '756', '757', '758', '759', '760', '761', '762', '763', '764', '765', '766', '767', '768', '769', '770', '771', '772', '773', '774', '775', '776', '777', '778', '779', '780', '781', '782', '783', '784', '785', '786', '787', '788', '789', '790', '791', '792', '793', '794', '795', '796', '797', '798', '799' ],
            ],
            'UT' => [
                'name'  => 'Utah',
                'cities' => [ 'Salt Lake City', 'West Valley City', 'Provo', 'West Jordan', 'Orem', 'Sandy', 'Ogden', 'St. George', 'Layton' ],
                'zip_prefix' => [ '840', '841', '842', '843', '844', '845', '846', '847' ],
            ],
            'VT' => [
                'name'  => 'Vermont',
                'cities' => [ 'Burlington', 'Essex', 'South Burlington', 'Colchester', 'Rutland', 'Bennington' ],
                'zip_prefix' => [ '050', '051', '052', '053', '054', '056', '057', '058', '059' ],
            ],
            'VA' => [
                'name'  => 'Virginia',
                'cities' => [ 'Virginia Beach', 'Norfolk', 'Chesapeake', 'Richmond', 'Newport News', 'Alexandria', 'Hampton', 'Roanoke', 'Portsmouth', 'Suffolk', 'Lynchburg' ],
                'zip_prefix' => [ '200', '201', '220', '221', '222', '223', '224', '225', '226', '227', '228', '229', '230', '231', '232', '233', '234', '235', '236', '237', '238', '239', '240', '241', '242', '243', '244', '245', '246' ],
            ],
            'WA' => [
                'name'  => 'Washington',
                'cities' => [ 'Seattle', 'Spokane', 'Tacoma', 'Vancouver', 'Bellevue', 'Kent', 'Everett', 'Renton', 'Kirkland', 'Bellingham', 'Kennewick' ],
                'zip_prefix' => [ '980', '981', '982', '983', '984', '985', '986', '988', '989', '990', '991', '992', '993', '994' ],
            ],
            'WV' => [
                'name'  => 'West Virginia',
                'cities' => [ 'Charleston', 'Huntington', 'Parkersburg', 'Morgantown', 'Wheeling', 'Weirton' ],
                'zip_prefix' => [ '247', '248', '249', '250', '251', '252', '253', '254', '255', '256', '257', '258', '259', '260', '261', '262', '263', '264', '265', '266', '267', '268' ],
            ],
            'WI' => [
                'name'  => 'Wisconsin',
                'cities' => [ 'Milwaukee', 'Madison', 'Green Bay', 'Kenosha', 'Racine', 'Appleton', 'Waukesha', 'Oshkosh', 'Eau Claire', 'Janesville' ],
                'zip_prefix' => [ '530', '531', '532', '534', '535', '537', '538', '539', '540', '541', '542', '543', '544', '545', '546', '547', '548', '549' ],
            ],
            'WY' => [
                'name'  => 'Wyoming',
                'cities' => [ 'Cheyenne', 'Casper', 'Laramie', 'Gillette', 'Rock Springs', 'Sheridan' ],
                'zip_prefix' => [ '820', '821', '822', '823', '824', '825', '826', '827', '828', '829', '830', '831' ],
            ],
        ];
    }

    /**
     * Generate a random American address.
     * @author Hossein <hi@hossein.uk>
     */
    public static function generate_address(): array {
        $states_data  = self::get_states_data();
        $state_code   = array_rand( $states_data );
        $state        = $states_data[ $state_code ];

        $city         = $state['cities'][ array_rand( $state['cities'] ) ];
        $zip_prefix   = $state['zip_prefix'][ array_rand( $state['zip_prefix'] ) ];
        $zip          = $zip_prefix . str_pad( mt_rand( 0, 9999 ), 4, '0', STR_PAD_LEFT );
        $street_num   = mt_rand( 1, 9999 );
        $street_name  = self::get_street_names()[ array_rand( self::get_street_names() ) ];
        $street_suf   = self::get_street_suffixes()[ array_rand( self::get_street_suffixes() ) ];

        // Optionally add apartment/unit number (~30% chance)
        $apt = '';
        if ( mt_rand( 1, 10 ) <= 3 ) {
            $apt_type = [ 'Apt', 'Suite', 'Unit', '#' ][ mt_rand( 0, 3 ) ];
            $apt      = ' ' . $apt_type . ' ' . mt_rand( 1, 999 );
        }

        return [
            'address_1'  => $street_num . ' ' . $street_name . ' ' . $street_suf . $apt,
            'city'       => $city,
            'state'      => $state_code,
            'postcode'   => $zip,
            'country'    => 'US',
        ];
    }

    /**
     * Generate a realistic US phone number.
     * @author Hossein <hi@hossein.uk>
     */
    public static function generate_phone(): string {
        // Common US area codes (non-toll-free, non-premium)
        $area_codes = [
            '201', '202', '203', '205', '206', '207', '208', '209', '210', '212',
            '213', '214', '215', '216', '217', '218', '219', '224', '225', '228',
            '229', '231', '234', '239', '240', '248', '251', '252', '253', '254',
            '256', '260', '262', '267', '269', '270', '272', '276', '281', '301',
            '302', '303', '304', '305', '307', '308', '309', '310', '312', '313',
            '314', '315', '316', '317', '318', '319', '320', '321', '323', '325',
            '330', '331', '334', '336', '337', '339', '347', '351', '352', '360',
            '361', '385', '386', '401', '402', '404', '405', '406', '407', '408',
            '409', '410', '412', '413', '414', '415', '417', '419', '423', '424',
            '425', '430', '432', '434', '435', '440', '442', '443', '458', '469',
            '470', '475', '478', '479', '480', '484', '501', '502', '503', '504',
            '505', '507', '508', '509', '510', '512', '513', '515', '516', '517',
            '518', '520', '530', '540', '541', '551', '559', '561', '562', '563',
            '564', '567', '570', '571', '573', '574', '575', '580', '585', '586',
            '601', '602', '603', '605', '606', '607', '608', '609', '610', '612',
            '614', '615', '616', '617', '618', '619', '620', '623', '626', '628',
            '629', '630', '631', '636', '641', '646', '650', '651', '657', '660',
            '661', '662', '667', '669', '678', '681', '682', '701', '702', '703',
            '704', '706', '707', '708', '712', '713', '714', '715', '716', '717',
            '718', '719', '720', '724', '725', '727', '731', '732', '734', '737',
            '740', '743', '747', '754', '757', '760', '762', '763', '765', '769',
            '770', '772', '773', '774', '775', '779', '781', '785', '786', '787',
            '801', '802', '803', '804', '805', '806', '808', '810', '812', '813',
            '814', '815', '816', '817', '818', '828', '830', '831', '832', '843',
            '845', '847', '848', '850', '856', '857', '858', '859', '860', '862',
            '863', '864', '865', '870', '872', '878', '901', '903', '904', '906',
            '907', '908', '909', '910', '912', '913', '914', '915', '916', '917',
            '918', '919', '920', '925', '928', '929', '931', '936', '937', '938',
            '940', '941', '947', '949', '951', '952', '954', '956', '959', '970',
            '971', '972', '973', '978', '979', '980', '984', '985', '989',
        ];

        $area      = $area_codes[ array_rand( $area_codes ) ];
        $exchange  = str_pad( mt_rand( 200, 999 ), 3, '0', STR_PAD_LEFT );
        $line      = str_pad( mt_rand( 0, 9999 ), 4, '0', STR_PAD_LEFT );

        return "({$area}) {$exchange}-{$line}";
    }

    /**
     * Generate a realistic email address.
     * @author Hossein <hi@hossein.uk>
     */
    public static function generate_email( string $first, string $last ): string {
        $domains = [
            'gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'icloud.com',
            'aol.com', 'comcast.net', 'verizon.net', 'att.net', 'live.com',
            'msn.com', 'me.com', 'mac.com', 'protonmail.com', 'mail.com',
        ];

        $first_lower = strtolower( preg_replace( '/[^a-zA-Z]/', '', $first ) );
        $last_lower  = strtolower( preg_replace( '/[^a-zA-Z]/', '', $last ) );
        $domain      = $domains[ array_rand( $domains ) ];
        $num         = mt_rand( 0, 1 ) ? mt_rand( 1, 9999 ) : '';

        $patterns = [
            $first_lower . '.' . $last_lower . $num,
            $first_lower . $last_lower . $num,
            $first_lower[0] . $last_lower . $num,
            $first_lower . $last_lower[0] . $num,
            $last_lower . '.' . $first_lower . $num,
            $first_lower . '_' . $last_lower . $num,
            $first_lower . $num,
        ];

        $local = $patterns[ array_rand( $patterns ) ];

        return $local . '@' . $domain;
    }

    /**
     * Get customer notes (optional order notes, realistic).
     * @author Hossein <hi@hossein.uk>
     */
    public static function get_order_notes(): array {
        return [
            '',
            '',
            '',
            '', // Most orders have no note
            'Please leave package at front door.',
            'Ring doorbell upon delivery.',
            'Leave at back door if no one answers.',
            'Do not leave outside. Requires signature.',
            'Please call before delivery.',
            'Gift – please do not include price.',
            'Ship as soon as possible, it\'s a gift.',
            'Leave with neighbor if I\'m not home.',
            'Apartment buzzer code: #' . mt_rand( 100, 999 ),
            'Please wrap individually.',
            'This is a birthday gift, please rush.',
        ];
    }

    /**
     * Get weighted random item from array.
     * $items = ['value' => weight, ...]
     * @author Hossein <hi@hossein.uk>
     */
    public static function weighted_random( array $items ) {
        $total = array_sum( $items );
        $rand  = mt_rand( 1, $total );
        foreach ( $items as $item => $weight ) {
            $rand -= $weight;
            if ( $rand <= 0 ) {
                return $item;
            }
        }
        return array_key_first( $items );
    }
}