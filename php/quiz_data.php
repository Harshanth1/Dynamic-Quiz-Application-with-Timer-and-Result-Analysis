<?php
// quiz_data.php - Quiz questions data structure

$quizData = [
    'general' => [
        'easy' => [
            ['question' => 'What is the capital of France?', 'options' => ['London', 'Berlin', 'Paris', 'Madrid'], 'correct' => 2],
            ['question' => 'How many continents are there?', 'options' => ['5', '6', '7', '8'], 'correct' => 2],
            ['question' => 'What color do you get by mixing red and white?', 'options' => ['Pink', 'Orange', 'Purple', 'Brown'], 'correct' => 0],
            ['question' => 'How many days are in a week?', 'options' => ['5', '6', '7', '8'], 'correct' => 2],
            ['question' => 'Which animal is known as the \'King of the Jungle\'?', 'options' => ['Tiger', 'Elephant', 'Lion', 'Bear'], 'correct' => 2],
            ['question' => 'What is 5 + 3?', 'options' => ['6', '7', '8', '9'], 'correct' => 2],
            ['question' => 'Which season comes after summer?', 'options' => ['Spring', 'Winter', 'Autumn', 'Monsoon'], 'correct' => 2],
            ['question' => 'How many legs does a spider have?', 'options' => ['6', '8', '10', '12'], 'correct' => 1],
            ['question' => 'What is the opposite of \'hot\'?', 'options' => ['Warm', 'Cold', 'Cool', 'Freezing'], 'correct' => 1],
            ['question' => 'Which planet is known as the Red Planet?', 'options' => ['Venus', 'Mars', 'Jupiter', 'Saturn'], 'correct' => 1]
        ],
        'medium' => [
            ['question' => 'What is the largest ocean on Earth?', 'options' => ['Atlantic', 'Indian', 'Arctic', 'Pacific'], 'correct' => 3],
            ['question' => 'Who wrote \'Romeo and Juliet\'?', 'options' => ['Charles Dickens', 'William Shakespeare', 'Jane Austen', 'Mark Twain'], 'correct' => 1],
            ['question' => 'What is the chemical symbol for gold?', 'options' => ['Go', 'Gd', 'Au', 'Ag'], 'correct' => 2],
            ['question' => 'How many bones are in the human body?', 'options' => ['186', '206', '226', '246'], 'correct' => 1],
            ['question' => 'What is the smallest prime number?', 'options' => ['0', '1', '2', '3'], 'correct' => 2],
            ['question' => 'In which year did World War II end?', 'options' => ['1943', '1944', '1945', '1946'], 'correct' => 2],
            ['question' => 'What is the capital of Japan?', 'options' => ['Seoul', 'Beijing', 'Tokyo', 'Bangkok'], 'correct' => 2],
            ['question' => 'How many strings does a standard guitar have?', 'options' => ['4', '5', '6', '7'], 'correct' => 2],
            ['question' => 'What is the largest mammal in the world?', 'options' => ['Elephant', 'Blue Whale', 'Giraffe', 'Hippopotamus'], 'correct' => 1],
            ['question' => 'What is H2O commonly known as?', 'options' => ['Oxygen', 'Hydrogen', 'Water', 'Carbon Dioxide'], 'correct' => 2]
        ],
        'hard' => [
            ['question' => 'What is the square root of 144?', 'options' => ['10', '11', '12', '13'], 'correct' => 2],
            ['question' => 'Who painted the Mona Lisa?', 'options' => ['Michelangelo', 'Leonardo da Vinci', 'Raphael', 'Donatello'], 'correct' => 1],
            ['question' => 'What is the speed of light in vacuum?', 'options' => ['299,792 km/s', '300,000 km/s', '299,000 km/s', '298,792 km/s'], 'correct' => 0],
            ['question' => 'What is the smallest country in the world?', 'options' => ['Monaco', 'Vatican City', 'San Marino', 'Liechtenstein'], 'correct' => 1],
            ['question' => 'How many elements are in the periodic table?', 'options' => ['108', '114', '118', '122'], 'correct' => 2],
            ['question' => 'What is the hardest natural substance on Earth?', 'options' => ['Gold', 'Iron', 'Diamond', 'Platinum'], 'correct' => 2],
            ['question' => 'Who developed the theory of relativity?', 'options' => ['Isaac Newton', 'Albert Einstein', 'Galileo Galilei', 'Stephen Hawking'], 'correct' => 1],
            ['question' => 'What is the currency of Switzerland?', 'options' => ['Euro', 'Dollar', 'Franc', 'Pound'], 'correct' => 2],
            ['question' => 'How many chambers does the human heart have?', 'options' => ['2', '3', '4', '5'], 'correct' => 2],
            ['question' => 'What is the largest desert in the world?', 'options' => ['Sahara', 'Arabian', 'Antarctic', 'Gobi'], 'correct' => 2]
        ]
    ],
    'science' => [
        'easy' => [
            ['question' => 'What planet is closest to the Sun?', 'options' => ['Venus', 'Mars', 'Mercury', 'Earth'], 'correct' => 2],
            ['question' => 'What do bees produce?', 'options' => ['Milk', 'Honey', 'Wax', 'Silk'], 'correct' => 1],
            ['question' => 'What gas do plants absorb from the atmosphere?', 'options' => ['Oxygen', 'Nitrogen', 'Carbon Dioxide', 'Hydrogen'], 'correct' => 2],
            ['question' => 'How many teeth does an adult human have?', 'options' => ['28', '30', '32', '34'], 'correct' => 2],
            ['question' => 'What is the center of an atom called?', 'options' => ['Electron', 'Neutron', 'Proton', 'Nucleus'], 'correct' => 3],
            ['question' => 'What is the boiling point of water?', 'options' => ['90°C', '95°C', '100°C', '105°C'], 'correct' => 2],
            ['question' => 'What force keeps us on the ground?', 'options' => ['Magnetism', 'Gravity', 'Friction', 'Tension'], 'correct' => 1],
            ['question' => 'What is the largest organ in the human body?', 'options' => ['Heart', 'Brain', 'Liver', 'Skin'], 'correct' => 3],
            ['question' => 'How many planets are in our solar system?', 'options' => ['7', '8', '9', '10'], 'correct' => 1],
            ['question' => 'What is the chemical formula for water?', 'options' => ['H2O', 'CO2', 'O2', 'H2O2'], 'correct' => 0]
        ],
        'medium' => [
            ['question' => 'What is the powerhouse of the cell?', 'options' => ['Nucleus', 'Ribosome', 'Mitochondria', 'Chloroplast'], 'correct' => 2],
            ['question' => 'What is the study of earthquakes called?', 'options' => ['Meteorology', 'Seismology', 'Geology', 'Oceanography'], 'correct' => 1],
            ['question' => 'What is the atomic number of carbon?', 'options' => ['4', '6', '8', '12'], 'correct' => 1],
            ['question' => 'What type of bond involves sharing electrons?', 'options' => ['Ionic', 'Metallic', 'Covalent', 'Hydrogen'], 'correct' => 2],
            ['question' => 'What is the SI unit of force?', 'options' => ['Joule', 'Newton', 'Watt', 'Pascal'], 'correct' => 1],
            ['question' => 'How long does it take for Earth to orbit the Sun?', 'options' => ['12 months', '365 days', '1 year', 'All of the above'], 'correct' => 3],
            ['question' => 'What is DNA short for?', 'options' => ['Deoxyribonucleic Acid', 'Diribonucleic Acid', 'Deoxyribose Acid', 'Dynamic Nuclear Acid'], 'correct' => 0],
            ['question' => 'What particle has a negative charge?', 'options' => ['Proton', 'Neutron', 'Electron', 'Positron'], 'correct' => 2],
            ['question' => 'What is the most abundant gas in Earth\'s atmosphere?', 'options' => ['Oxygen', 'Carbon Dioxide', 'Nitrogen', 'Argon'], 'correct' => 2],
            ['question' => 'What is photosynthesis?', 'options' => ['Energy from food', 'Light to energy', 'Water to oxygen', 'Sugar production'], 'correct' => 1]
        ],
        'hard' => [
            ['question' => 'What is Avogadro\'s number?', 'options' => ['6.022 × 10²³', '6.022 × 10²²', '6.022 × 10²⁴', '6.022 × 10²¹'], 'correct' => 0],
            ['question' => 'What is the half-life of Carbon-14?', 'options' => ['5,370 years', '5,730 years', '6,370 years', '6,730 years'], 'correct' => 1],
            ['question' => 'What is Planck\'s constant?', 'options' => ['6.626 × 10⁻³⁴ J·s', '6.626 × 10⁻³³ J·s', '6.626 × 10⁻³⁵ J·s', '6.626 × 10⁻³² J·s'], 'correct' => 0],
            ['question' => 'What is the speed of sound in air at 20°C?', 'options' => ['331 m/s', '343 m/s', '355 m/s', '367 m/s'], 'correct' => 1],
            ['question' => 'What is the most electronegative element?', 'options' => ['Oxygen', 'Nitrogen', 'Fluorine', 'Chlorine'], 'correct' => 2],
            ['question' => 'What law states that energy cannot be created or destroyed?', 'options' => ['Newton\'s First Law', 'Law of Conservation of Energy', 'Second Law of Thermodynamics', 'Boyle\'s Law'], 'correct' => 1],
            ['question' => 'What is the pH of pure water?', 'options' => ['6', '7', '8', '9'], 'correct' => 1],
            ['question' => 'What is the mass of an electron?', 'options' => ['9.109 × 10⁻³¹ kg', '9.109 × 10⁻³⁰ kg', '9.109 × 10⁻³² kg', '9.109 × 10⁻²⁹ kg'], 'correct' => 0],
            ['question' => 'What is the first element in the periodic table?', 'options' => ['Helium', 'Hydrogen', 'Lithium', 'Oxygen'], 'correct' => 1],
            ['question' => 'What is absolute zero in Celsius?', 'options' => ['-273.15°C', '-273°C', '-272.15°C', '-274°C'], 'correct' => 0]
        ]
    ],
    'history' => [
        'easy' => [
            ['question' => 'Who was the first President of the United States?', 'options' => ['Abraham Lincoln', 'George Washington', 'Thomas Jefferson', 'John Adams'], 'correct' => 1],
            ['question' => 'In which year did Christopher Columbus discover America?', 'options' => ['1492', '1500', '1520', '1450'], 'correct' => 0],
            ['question' => 'What ancient wonder is located in Egypt?', 'options' => ['Colosseum', 'Great Wall', 'Pyramids of Giza', 'Taj Mahal'], 'correct' => 2],
            ['question' => 'Who was known as the Iron Lady?', 'options' => ['Queen Elizabeth', 'Margaret Thatcher', 'Indira Gandhi', 'Angela Merkel'], 'correct' => 1],
            ['question' => 'Which war was fought between the North and South in the USA?', 'options' => ['World War I', 'Civil War', 'Revolutionary War', 'War of 1812'], 'correct' => 1],
            ['question' => 'What year did World War I begin?', 'options' => ['1912', '1914', '1916', '1918'], 'correct' => 1],
            ['question' => 'Who built the Taj Mahal?', 'options' => ['Akbar', 'Shah Jahan', 'Aurangzeb', 'Babur'], 'correct' => 1],
            ['question' => 'Which country gifted the Statue of Liberty to the USA?', 'options' => ['England', 'Spain', 'France', 'Italy'], 'correct' => 2],
            ['question' => 'What was the name of the ship that brought the Pilgrims to America?', 'options' => ['Santa Maria', 'Mayflower', 'Victoria', 'Endeavour'], 'correct' => 1],
            ['question' => 'Who was the first man on the moon?', 'options' => ['Buzz Aldrin', 'Neil Armstrong', 'Yuri Gagarin', 'John Glenn'], 'correct' => 1]
        ],
        'medium' => [
            ['question' => 'In which year did the Berlin Wall fall?', 'options' => ['1987', '1988', '1989', '1990'], 'correct' => 2],
            ['question' => 'Who was the first female Prime Minister of the UK?', 'options' => ['Margaret Thatcher', 'Theresa May', 'Queen Elizabeth', 'Angela Merkel'], 'correct' => 0],
            ['question' => 'What empire was ruled by Julius Caesar?', 'options' => ['Greek', 'Roman', 'Ottoman', 'Byzantine'], 'correct' => 1],
            ['question' => 'When did India gain independence?', 'options' => ['1945', '1946', '1947', '1948'], 'correct' => 2],
            ['question' => 'Who painted the ceiling of the Sistine Chapel?', 'options' => ['Leonardo da Vinci', 'Michelangelo', 'Raphael', 'Donatello'], 'correct' => 1],
            ['question' => 'What year did the Titanic sink?', 'options' => ['1910', '1911', '1912', '1913'], 'correct' => 2],
            ['question' => 'Who was the leader of Nazi Germany?', 'options' => ['Mussolini', 'Hitler', 'Stalin', 'Churchill'], 'correct' => 1],
            ['question' => 'Which civilization built Machu Picchu?', 'options' => ['Maya', 'Aztec', 'Inca', 'Olmec'], 'correct' => 2],
            ['question' => 'What was the capital of the Byzantine Empire?', 'options' => ['Rome', 'Athens', 'Constantinople', 'Alexandria'], 'correct' => 2],
            ['question' => 'Who discovered penicillin?', 'options' => ['Louis Pasteur', 'Alexander Fleming', 'Marie Curie', 'Robert Koch'], 'correct' => 1]
        ],
        'hard' => [
            ['question' => 'In which year did the French Revolution begin?', 'options' => ['1787', '1788', '1789', '1790'], 'correct' => 2],
            ['question' => 'Who was the first Holy Roman Emperor?', 'options' => ['Constantine', 'Charlemagne', 'Otto I', 'Frederick I'], 'correct' => 1],
            ['question' => 'What treaty ended World War I?', 'options' => ['Treaty of Paris', 'Treaty of Versailles', 'Treaty of Vienna', 'Treaty of Tordesillas'], 'correct' => 1],
            ['question' => 'Who was the longest-reigning British monarch before Elizabeth II?', 'options' => ['Victoria', 'George III', 'Edward III', 'Henry VIII'], 'correct' => 0],
            ['question' => 'In which year was the Magna Carta signed?', 'options' => ['1205', '1215', '1225', '1235'], 'correct' => 1],
            ['question' => 'Who was the first Tsar of Russia?', 'options' => ['Peter the Great', 'Ivan the Terrible', 'Catherine the Great', 'Nicholas I'], 'correct' => 1],
            ['question' => 'What ancient city was destroyed by volcanic eruption in 79 AD?', 'options' => ['Athens', 'Pompeii', 'Carthage', 'Troy'], 'correct' => 1],
            ['question' => 'Who wrote \'The Communist Manifesto\'?', 'options' => ['Lenin', 'Marx and Engels', 'Stalin', 'Trotsky'], 'correct' => 1],
            ['question' => 'When did the Spanish Armada attempt to invade England?', 'options' => ['1568', '1578', '1588', '1598'], 'correct' => 2],
            ['question' => 'Who was the founder of the Mongol Empire?', 'options' => ['Kublai Khan', 'Genghis Khan', 'Timur', 'Attila'], 'correct' => 1]
        ]
    ],
    'geography' => [
        'easy' => [
            ['question' => 'What is the capital of Italy?', 'options' => ['Venice', 'Milan', 'Rome', 'Naples'], 'correct' => 2],
            ['question' => 'Which is the longest river in the world?', 'options' => ['Amazon', 'Nile', 'Yangtze', 'Mississippi'], 'correct' => 1],
            ['question' => 'What is the largest country by area?', 'options' => ['Canada', 'China', 'USA', 'Russia'], 'correct' => 3],
            ['question' => 'Which continent is the Sahara Desert located in?', 'options' => ['Asia', 'Africa', 'Australia', 'South America'], 'correct' => 1],
            ['question' => 'What is the smallest continent?', 'options' => ['Europe', 'Antarctica', 'Australia', 'South America'], 'correct' => 2],
            ['question' => 'Which ocean is between America and Europe?', 'options' => ['Pacific', 'Atlantic', 'Indian', 'Arctic'], 'correct' => 1],
            ['question' => 'What is the capital of Canada?', 'options' => ['Toronto', 'Vancouver', 'Ottawa', 'Montreal'], 'correct' => 2],
            ['question' => 'Which country has the most population?', 'options' => ['India', 'China', 'USA', 'Indonesia'], 'correct' => 1],
            ['question' => 'What is the tallest mountain in the world?', 'options' => ['K2', 'Everest', 'Kilimanjaro', 'Denali'], 'correct' => 1],
            ['question' => 'Which country is known as the Land of the Rising Sun?', 'options' => ['China', 'Korea', 'Japan', 'Thailand'], 'correct' => 2]
        ],
        'medium' => [
            ['question' => 'What is the capital of Australia?', 'options' => ['Sydney', 'Melbourne', 'Canberra', 'Brisbane'], 'correct' => 2],
            ['question' => 'Which river flows through Paris?', 'options' => ['Thames', 'Seine', 'Rhine', 'Danube'], 'correct' => 1],
            ['question' => 'What is the largest lake in the world?', 'options' => ['Lake Superior', 'Caspian Sea', 'Lake Victoria', 'Lake Baikal'], 'correct' => 1],
            ['question' => 'Which country is both in Europe and Asia?', 'options' => ['Russia', 'Turkey', 'Egypt', 'Both A and B'], 'correct' => 3],
            ['question' => 'What is the driest place on Earth?', 'options' => ['Sahara', 'Death Valley', 'Atacama Desert', 'Antarctica'], 'correct' => 2],
            ['question' => 'How many countries are in Africa?', 'options' => ['50', '52', '54', '56'], 'correct' => 2],
            ['question' => 'Which city is known as the Big Apple?', 'options' => ['Los Angeles', 'Chicago', 'New York', 'Boston'], 'correct' => 2],
            ['question' => 'What is the highest capital city in the world?', 'options' => ['Quito', 'La Paz', 'Bogota', 'Addis Ababa'], 'correct' => 1],
            ['question' => 'Which strait separates Africa from Europe?', 'options' => ['Bering', 'Gibraltar', 'Hormuz', 'Malacca'], 'correct' => 1],
            ['question' => 'What is the largest island in the world?', 'options' => ['Madagascar', 'Greenland', 'New Guinea', 'Borneo'], 'correct' => 1]
        ],
        'hard' => [
            ['question' => 'What is the deepest point in the ocean?', 'options' => ['Puerto Rico Trench', 'Java Trench', 'Mariana Trench', 'Tonga Trench'], 'correct' => 2],
            ['question' => 'Which is the only country that spans two continents?', 'options' => ['Russia', 'Turkey', 'Egypt', 'All of the above'], 'correct' => 3],
            ['question' => 'What is the smallest independent country?', 'options' => ['Monaco', 'Vatican City', 'San Marino', 'Liechtenstein'], 'correct' => 1],
            ['question' => 'Which desert is the oldest in the world?', 'options' => ['Sahara', 'Gobi', 'Namib', 'Atacama'], 'correct' => 2],
            ['question' => 'How many time zones does Russia have?', 'options' => ['9', '10', '11', '12'], 'correct' => 2],
            ['question' => 'What is the southernmost capital city?', 'options' => ['Wellington', 'Canberra', 'Buenos Aires', 'Cape Town'], 'correct' => 0],
            ['question' => 'Which African country was never colonized?', 'options' => ['Ethiopia', 'Liberia', 'South Africa', 'Both A and B'], 'correct' => 3],
            ['question' => 'What percentage of Earth\'s surface is covered by water?', 'options' => ['65%', '70%', '71%', '75%'], 'correct' => 2],
            ['question' => 'Which is the longest mountain range in the world?', 'options' => ['Rockies', 'Himalayas', 'Andes', 'Alps'], 'correct' => 2],
            ['question' => 'What is the only sea without any coasts?', 'options' => ['Dead Sea', 'Red Sea', 'Sargasso Sea', 'Black Sea'], 'correct' => 2]
        ]
    ],
    'technology' => [
        'easy' => [
            ['question' => 'What does \'WWW\' stand for?', 'options' => ['World Wide Web', 'Wide World Web', 'Web World Wide', 'World Web Wide'], 'correct' => 0],
            ['question' => 'What is the brain of the computer?', 'options' => ['Monitor', 'CPU', 'RAM', 'Hard Drive'], 'correct' => 1],
            ['question' => 'What does \'USB\' stand for?', 'options' => ['Universal Serial Bus', 'United Serial Bus', 'Universal System Bus', 'United System Bus'], 'correct' => 0],
            ['question' => 'Who is the founder of Microsoft?', 'options' => ['Steve Jobs', 'Bill Gates', 'Mark Zuckerberg', 'Elon Musk'], 'correct' => 1],
            ['question' => 'What does \'AI\' stand for?', 'options' => ['Automated Intelligence', 'Artificial Intelligence', 'Advanced Intelligence', 'Applied Intelligence'], 'correct' => 1],
            ['question' => 'What is the most popular search engine?', 'options' => ['Bing', 'Yahoo', 'Google', 'DuckDuckGo'], 'correct' => 2],
            ['question' => 'What does \'RAM\' stand for?', 'options' => ['Random Access Memory', 'Read Access Memory', 'Rapid Access Memory', 'Real Access Memory'], 'correct' => 0],
            ['question' => 'What symbol is used in email addresses?', 'options' => ['#', '@', '&', '%'], 'correct' => 1],
            ['question' => 'What does \'PDF\' stand for?', 'options' => ['Portable Document Format', 'Personal Document Format', 'Printed Document Format', 'Public Document Format'], 'correct' => 0],
            ['question' => 'Who founded Apple Inc.?', 'options' => ['Bill Gates', 'Steve Jobs', 'Mark Zuckerberg', 'Larry Page'], 'correct' => 1]
        ],
        'medium' => [
            ['question' => 'What programming language is known for web development?', 'options' => ['Python', 'JavaScript', 'C++', 'Swift'], 'correct' => 1],
            ['question' => 'What does \'HTML\' stand for?', 'options' => ['Hyper Text Markup Language', 'High Text Markup Language', 'Hyper Transfer Markup Language', 'Home Text Markup Language'], 'correct' => 0],
            ['question' => 'What is the maximum storage capacity of a standard Blu-ray disc?', 'options' => ['25 GB', '50 GB', '100 GB', '128 GB'], 'correct' => 1],
            ['question' => 'Which company developed the Android OS?', 'options' => ['Apple', 'Microsoft', 'Google', 'Samsung'], 'correct' => 2],
            ['question' => 'What does \'SQL\' stand for?', 'options' => ['Structured Query Language', 'Simple Query Language', 'Standard Query Language', 'System Query Language'], 'correct' => 0],
            ['question' => 'What is the smallest unit of data in a computer?', 'options' => ['Byte', 'Bit', 'Kilobyte', 'Nibble'], 'correct' => 1],
            ['question' => 'What year was Facebook founded?', 'options' => ['2003', '2004', '2005', '2006'], 'correct' => 1],
            ['question' => 'What does \'VPN\' stand for?', 'options' => ['Virtual Private Network', 'Visual Private Network', 'Virtual Public Network', 'Virtual Protocol Network'], 'correct' => 0],
            ['question' => 'Which programming language is used for iOS app development?', 'options' => ['Java', 'Kotlin', 'Swift', 'C#'], 'correct' => 2],
            ['question' => 'What is the binary equivalent of decimal 10?', 'options' => ['1010', '1100', '1001', '1110'], 'correct' => 0]
        ],
        'hard' => [
            ['question' => 'What is the time complexity of binary search?', 'options' => ['O(n)', 'O(log n)', 'O(n log n)', 'O(n²)'], 'correct' => 1],
            ['question' => 'What port does HTTPS use by default?', 'options' => ['80', '443', '8080', '3000'], 'correct' => 1],
            ['question' => 'What does \'REST\' stand for in API design?', 'options' => ['Representational State Transfer', 'Remote State Transfer', 'Representational System Transfer', 'Remote System Transfer'], 'correct' => 0],
            ['question' => 'What is the latest version of HTML?', 'options' => ['HTML4', 'HTML5', 'HTML6', 'XHTML'], 'correct' => 1],
            ['question' => 'Which data structure uses LIFO?', 'options' => ['Queue', 'Stack', 'Array', 'Tree'], 'correct' => 1],
            ['question' => 'What does \'JSON\' stand for?', 'options' => ['JavaScript Object Notation', 'Java Standard Object Notation', 'JavaScript Open Notation', 'Java Script Object Network'], 'correct' => 0],
            ['question' => 'What is the default port for MySQL?', 'options' => ['3306', '5432', '27017', '6379'], 'correct' => 0],
            ['question' => 'What principle does polymorphism follow?', 'options' => ['One interface, multiple implementations', 'Multiple interfaces, one implementation', 'Inheritance', 'Encapsulation'], 'correct' => 0],
            ['question' => 'What is the space complexity of merge sort?', 'options' => ['O(1)', 'O(log n)', 'O(n)', 'O(n²)'], 'correct' => 2],
            ['question' => 'Which protocol is used for secure file transfer?', 'options' => ['FTP', 'HTTP', 'SFTP', 'SMTP'], 'correct' => 2]
        ]
    ]
];
?>