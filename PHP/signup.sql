-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 27, 2024 at 04:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `signup`
--

-- --------------------------------------------------------

--
-- Table structure for table `exam`
--

CREATE TABLE `exam` (
  `id` int(11) NOT NULL,
  `questions` varchar(500) NOT NULL,
  `opt_a` varchar(50) NOT NULL,
  `opt_b` varchar(50) NOT NULL,
  `opt_c` varchar(50) NOT NULL,
  `opt_d` varchar(50) NOT NULL,
  `right_answer` varchar(50) NOT NULL,
  `subjects` varchar(50) NOT NULL,
  `topic` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam`
--

INSERT INTO `exam` (`id`, `questions`, `opt_a`, `opt_b`, `opt_c`, `opt_d`, `right_answer`, `subjects`, `topic`) VALUES
(8, '    The main aim of a summary is to', 'None of the above.', 'give away the entire plot.', 'draw the reader’s interest or to recap the importa', 'include all the details of the main literature.', ' draw the reader’s interest or to recap the import', 'English', 'comprehension'),
(9, 'In attempting comprehension questions, it is advisable to', 'go through your questions first before reading the', 'read the passage first before going through the qu', 'skip the questions and read the passage only.', 'none of the above.', ' read the passage first before going through the q', 'English', 'comprehension'),
(10, '   In comprehension, the concept of discourse and its language are within the', 'None of the above.', 'Understanding levels of the examiners.', 'Technical level of the passage.', 'Vocabulary level of the candidates.', ' Technical level of the passage.', 'English', 'comprehension'),
(11, 'Which of the following is not a comprehension question ?', 'Inferential Questions.', 'Literal Questions.', 'Critical Questions.', 'Analytical Questions.', ' Analytical Questions.', 'English', 'comprehension'),
(12, ' What is the first step in drafting a summary ?', ' Draw from your memory to write the story.', 'Review your summary by comparing it to the main wo', 'Identify the main ideas in the article.', 'Thoroughly read through the main text.', ' Thoroughly read through the main text.', 'English', 'comprehension'),
(13, 'The __ should rest in peace according to Ngozi’s explanation', 'Corpse.', 'Personality.', 'Soul of the departed.', 'Body.', ' Soul of the departed.', 'English', 'reading'),
(14, 'What time of day did Natasha insist Salim should visit?', 'Evening.', 'Afternoon.', 'Morning.', 'Night.', ' Night.', 'English', 'reading'),
(15, ' The __ should temper justice with mercy according to salma’s plea.', 'Professor Dabo.', 'Examination Malpractice and Ethics Committee.', 'Dr. Kabir .', 'Vice Chancellor.', ' Examination Malpractice and Ethics Committee.', 'English', 'reading'),
(16, '  Who was the last person to deal with Alhaji Adamu’s son according to the chapter?', 'Zaki.', 'Labaran.', 'Gumuzu.', 'Talle.', ' Zaki.', 'English', 'reading'),
(17, '  What advice did Teemah give to Omar regarding his new smartphone?', 'To play games.', 'To give it to her.', 'To use it carefully.', 'To sell it.', ' To give it to her.', 'English', 'reading'),
(18, 'The __ should not judge a book by it’s cover.', 'Protagonist’s Husband.', 'Hakimi.', 'Quiet one.', 'Omar.', ' Omar.', 'English', 'reading'),
(19, 'What is the acronym for the board that issued Omar’s admission letter?', 'NABTEB.', 'NECO .', 'WAEC.', 'JAMB.', ' JAMB.', 'English', 'reading'),
(20, 'What was the main reason the protagonist’s husband went to Dr. Samjohn?', 'To invite him for dinner.', 'To seek medical advice.', 'To discuss a community issue.', 'To apologize on behalf of his wife.', ' To apologize on behalf of his wife.', 'English', 'reading'),
(21, ' The young lecturer who engaged salma in conversation turned out to be?', 'The registration officer.', 'A policeman.', 'A student.', 'The cleaner.', ' The registration officer.', 'English', 'reading'),
(22, '  Who is the person that Tomiwa replaced on the blind date?', 'Labaran.', 'Ngozi.', 'Salma.', 'Ada.', ' Salma.', 'English', 'reading'),
(23, 'Which of the following is not a form of a verb?', 'Perfect.', 'Infinitive.', 'Progressive.', 'Adjective.', ' Adjective.', 'English', 'verbs'),
(24, 'Which of the following verbs is an auxiliary verb?', 'Play', 'Have ', 'Run', 'Eat', ' Have ', 'English', 'verbs'),
(25, 'Which of the following is not a function of an adverb?', 'Modifying another adverb.', 'Modifying a preposition.', 'Modifying a verb.', 'Modifying an adjective.', ' Modifying a preposition.', 'English', 'verbs'),
(26, '  What is the plural form of the noun ‘child’?', 'Child’s.', 'Childs.', 'Children.', 'Childes.', ' Children.', 'English', 'verbs'),
(27, 'Which of the following is not a type of noun?', 'Action noun.', 'Concrete noun.', 'Abstract noun.', 'Proper noun.', ' Action noun.', 'English', 'verbs'),
(28, 'Which of the following sentences correctly uses a pronoun?', 'They enjoys playing soccer.', 'She is a good writer.', 'It’s is raining.', 'He like’s he’s dog.', ' She is a good writer.', 'English', 'verbs'),
(29, 'Which of the following sentences uses a non-count noun correctly?', 'He gave me some information.', 'I have many advices for you.', 'She has many luggages.', 'The house has new furnitures.', ' He gave me some information.', 'English', 'verbs'),
(30, 'Which of the following sentences is correct due to the omission of a preposition?', 'I am going school.', 'I am going to the market.', 'I am sitting on the chair.', 'I placed the book on the table.', ' I am going school.', 'English', 'verbs'),
(31, '  What is the function of a noun in this sentence: ‘Stacy killed a snake last night.’', 'Object of a verb.', 'Object of a preposition.', 'Subject of a verb.', 'Subject compliment.', ' Subject of a verb.', 'English', 'verbs'),
(32, '  Which of the following sentences is grammatically incorrect due to the addition of ‘-ing’ to a state-of-being verb?', 'I am eating.', 'I am playing.', 'I am knowing you for the first time.', 'I am running.', ' I am knowing you for the first time.', 'English', 'verbs'),
(33, 'The following is true about an adverbial phrase except', 'It is headed by an adverb.', 'It can modify a verb, an adjective, or another adv', 'It is usually premodified by adjectives.', 'It performs the same function of modifying verbs, ', ' It is usually premodified by adjectives.', 'English', 'clauses'),
(35, 'What is a finite clause?', 'A clause that contains a subject and a non-finite ', 'A clause that does not contain a verb.', 'A clause that does not contain a subject.', 'A clause that contains a subject and a finite verb', ' A clause that contains a subject and a finite ver', 'English', 'clauses'),
(36, '  What is a clause in English grammar?', 'A group of words without a subject or predicate.', 'A single word that expresses a complete thought.', 'A group of words that does not express a complete ', 'A group of words with a subject and a predicate.', ' A group of words with a subject and a predicate.', 'English', 'clauses'),
(37, '  Which of the following is a subordinate clause?', 'Because he was involved in the crisis.', 'Joy will go late to school.', 'The football match has ended.', 'Dr Okoro is good at lecturing students.', ' Because he was involved in the crisis.', 'English', 'clauses'),
(38, '  Which of the following is a non-finite clause?', 'The boy failed his exam again.', 'The football match has ended.', 'Dr Okoro is good at lecturing students.', 'Having done my assignment, I went for a stroll.', ' Having done my assignment, I went for a stroll.', 'English', 'clauses'),
(39, '  Which of the following is a main clause?', 'Ever since I bought an umbrella.', 'Because he was involved in the crisis.', 'The boy failed his exam again.', 'When it is four o’clock.', ' The boy failed his exam again.', 'English', 'clauses'),
(40, '  Which of the following is not a function of a Noun phrase?', 'As subject of the verb.', 'As direct object.', 'As indirect object.', 'As verb complement.', ' As indirect object.', 'English', 'clauses'),
(41, '  Which of the following is not a type of phrase?', 'Noun Phrase.', 'Adverbial Phrase.', 'Verb Phrase.', 'Sentence Phrase.', ' Sentence Phrase.', 'English', 'clauses'),
(42, '  What is the headword in a Verb Phrase?', 'A main/lexical verb.', 'An auxiliary verb.', 'A pronoun.', 'A preposition.', ' A main/lexical verb.', 'English', 'clauses'),
(43, ' Which of the following statements about a prepositional phrase is correct?', 'It consists of a preposition, its object, and any ', 'It always ends with a preposition.', 'It cannot function as an adverbial.', 'Nouns and its equivalents cannot function as the p', ' It consists of a preposition, its object, and any', 'English', 'clauses'),
(44, '  Which of the following sentences correctly applies the rule of subject and object concord?', 'Everybody knows their names.', 'Everyone know his or her name.', 'Everyone knows his or her name.', 'Everybody know their names.', ' Everybody knows their names.', 'English', 'concord'),
(45, '  Which of the following sentences correctly applies the rule of the principle of proximity?', 'If james fails his examination, his teachers, his ', 'If james fails his examination, his teachers, his ', 'If james fails his examination, his teachers, his ', 'If james fails his examination, his teachers, his ', ' If james fails his examination, his teachers, his', 'English', 'concord'),
(46, '  Which of the following sentences correctly applies the rule of ‘ many – a concord’?', 'Many a girl are here.', 'Many a candidates speak bad English expressions.', 'Many a girls are here.', 'Many a candidate speaks bad English expressions.', ' Many a girls are here.', 'English', 'concord'),
(47, '  Which of the following sentences correctly applies the rule of accompaniment concord?', 'Mary, as well as her friends, is beautiful.', 'The little kids alongside their parents are here.', 'The little kids alongside their parents is here.', 'Mary, as well as her friends, are beautiful.', ' Mary, as well as her friends, are beautiful.', 'English', 'concord'),
(48, '  Which of the following sentences correctly applies the rule of more than concord?', 'More than one oranges are here.', 'More than two apples are here.', 'More than two apples is here.', 'More than one oranges is here.', ' More than two apples are here.', 'English', 'concord'),
(49, '  Which of the following sentences correctly applies the rule of  subject and verb concord?', 'The girls go to school every day.', 'Everybody knows their name.', 'She go to the market every day.', 'The boys plays football.', ' The girls go to school every day.', 'English', 'concord'),
(50, '  Which of the following sentences correctly applies the rule of parenthesis concord?', 'The manager, not many of his workers, is here now.', 'The teacher, not her students are in the class.', 'The manager, not many of his workers, is here now.', 'The teacher, not her students is in the class.', ' The teacher, not her students are in the class.', 'English', 'concord'),
(51, '  Which of the following sentences correctly applies the rule of mandative subjunctive concord?', 'The board has recommend that the manager resigns.', 'It has been suggested that he go away.', 'It has been suggested that he goes away.', 'I pray that God helps me on my upcoming examinatio', ' It has been suggested that he goes away.', 'English', 'concord'),
(52, '  Which of the following sentences correctly applies the rule of national concord?', 'The audience is partial in their judgement of the ', 'Our club meet ones in a week.', 'The audience are partial in their judgement of the', 'Our club meets ones in a week.', ' The audience is partial in their judgement of the', 'English', 'concord'),
(53, '  Which of the following sentences correctly applies the rule of ‘a pair of’ concord?', 'A pair of scissors lies on the table.', 'A pair of trousers lies on the bed.', 'A pair of trousers lie on the bed.', 'A pair of scissors lie on the table.', ' A pair of scissors lie on the table.', 'English', 'concord'),
(54, '  What is the question tag for the sentence ‘I am the boss here’,?', 'amn’t I?', 'am I?', 'isn’t it?', 'aren’t I?', ' aren’t I?', 'English', 'tags'),
(55, '  What is the question tag for the sentence ‘Collins hasn’t had it fine with his boss today,’?', 'has he?', 'hasn’t he?', 'doesn’t he?', 'does he?', ' has he?', 'English', 'tags'),
(56, ' What does the idiom ‘A bird in the hand is worth two in the bush’ mean?', 'Birds are valuable.', 'It is better to have something small and certain t', 'It is better to have something in the bush than in', 'It is better to have two things than one.', ' It is better to have something small and certain ', 'English', 'tags'),
(57, '  What does the idiom ‘Go down in flames’ mean?', 'To fail dramatically.', 'To be in love.', 'To be angry.', 'To be successful.', ' To fail dramatically.', 'English', 'tags'),
(58, ' What does the idiom ‘A bird in the hand is worth two in the bush’ mean?', 'It is better to have something small and certain t', 'It is better to have something in the bush than in', 'Birds are more valuable in the hand than in the bu', 'It is better to have two things than one.', ' It is better to have something small and certain ', 'English', 'tags'),
(59, '  What does the idiom ‘Throw caution to the wind’ mean?', 'To approach a situation without sense or carefulne', 'To be cautious.', 'To throw something into the wind.', 'To be careful.', ' To approach a situation without sense or carefuln', 'English', 'tags'),
(60, '  What is the question tag for the sentence “The royal family hardly go to the market,”?', 'does they?', 'don’t they?', 'do they?', 'doesn’t they?', ' do they?', 'English', 'tags'),
(61, '  What is the question tag for the sentence “The amateurs are recording their work,”?', 'are they?', 'isn’t it?', 'aren’t we?', 'aren’t they?', ' aren’t they?', 'English', 'tags'),
(62, '  What does the idiom ‘Every cloud has a silver lining’ mean?', 'Both B and C.', 'Every bad situation has a good aspect.', 'Good things can result from bad things.', 'Every cloud is silver.', ' Both B and C.', 'English', 'tags'),
(63, '  What does the idiom ‘Cut corners’ mean?', 'To be precise.', 'To achieve something hastily or inexpensively by o', 'To be careful.', 'To be lazy.', ' To achieve something hastily or inexpensively by ', 'English', 'tags'),
(64, '  Which of the following words is stressed on the ante-penultimate syllable?', 'Absolutism.', 'Communication.', 'Miscellaneous.', 'Inadequate.', ' Absolutism.', 'English', 'orals'),
(65, '  Which of the following words has the vowel sound /i:/?', 'door.', 'sea.', 'fit.', 'cod.', ' sea.', 'English', 'orals'),
(66, 'Which of the following words is stressed on the penultimate syllable?', 'abSURD.', 'comMUnicate.', 'compreHENsion.', 'ACtive.', ' compreHENsion.', 'English', 'orals'),
(67, '  Which of the following words has the consonant sound /d3/?', 'jug', 'tap', 'van', 'man', ' jug', 'English', 'orals'),
(68, '  Which of the following sentences has the emphatic stress on the word ‘EXCITING’?', 'Was last week’s football training very exciting?', 'Was last week’s football match very dull?', 'Was yesterday’s football match very exciting?', 'Was last week’s tennis match very exciting?', ' Was last week’s football match very dull?', 'English', 'orals'),
(69, '  What type of vowel sound is /I∂/? ', 'Diphthong.', 'None of the above.', 'Monophthongs.', 'Consonant.', ' Diphthong.', 'English', 'orals'),
(70, ' Which of the following words has the consonant sound /b/?', 'Bad.', 'Guy.', 'Neat.', 'Doll.', ' Bad.', 'English', 'orals'),
(71, '  What type of vowel sound is /aI/?', 'Both Monophthong and Diphthong.', 'Diphthong.', 'Neither Monophthong and Diphthong.', 'Monophthong.', ' Diphthong.', 'English', 'orals'),
(72, '  Which of the following words has the vowel sound /u/?', 'Book.', 'Far.', 'Sun.', 'Door.', ' Book.', 'English', 'orals'),
(73, '  The stress in the word ‘PROJECT’ changes differs when it is a noun from when it is a verb.', 'True', 'False', 'Nil', 'Nil', ' True', 'English', 'orals'),
(74, '  Which of the following is not an external user of accounting information?', 'Lenders of the company.', 'The Regulatory Authorities.', 'The management of the company.', 'The customers of the company.', ' The customers of the company.', 'Accounting', 'Introduction to Accounting'),
(75, '   The primary aim of Book Keeping is to clearly show how the transactions emanate and how they are recorded in the subsidiary records or books of original entry.', 'True', 'False', 'Nil', 'Nil', ' True', 'Accounting', 'Introduction to Accounting'),
(76, '  What is the first stage of the accounting system?', 'Classifying.', 'Creating.', 'Recording.', 'Summarizing.', ' Creating.', 'Accounting', 'Introduction to Accounting'),
(77, 'Which of the following statements about Financial Accounting is correct?', 'Financial Accounting is not used to make major eco', 'Financial Accounting does not rely on Book-Keeping', 'Financial Accounting was developed in Italy in the', 'Financial Accounting is not concerned with reporti', ' Financial Accounting was developed in Italy in th', 'Accounting', 'Introduction to Accounting'),
(78, 'The underlying purpose of accounting is to Provide financial information True or False?', 'True', 'False', 'Nil', 'Nil', ' True', 'Accounting', 'Introduction to Accounting'),
(79, '    Who introduced the preparation of  profit and loss account(income statement) at yearly interval?', 'Nil', 'Nil', 'Nil', 'Nil', ' Rev Luca Paciolo.', 'Accounting', 'Introduction to Accounting'),
(80, 'What is the primary aim of Book Keeping?', 'To present financial information to external users', 'To record raw basic data in the source documents.', 'To analyze financial data.', 'To make major economic decisions', ' To record raw basic data in the source documents.', 'Accounting', 'Introduction to Accounting'),
(81, '  Who introduced the preparation of  profit and loss account(income statement) at yearly interval?', 'Survey.', 'Simeon Steven.', 'Commune of Genoa.', 'Rev Luca Paciolo.', ' Rev Luca Paciolo.', 'Accounting', 'Introduction to Accounting'),
(82, '  Who is considered as the father of double entry system in accounting?', 'Rev Luca Paciolo.', 'Simeon Steven.', 'Nil', 'Nil', ' Simeon Steven.', 'Accounting', 'Introduction to Accounting');

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `id` int(11) NOT NULL,
  `web_id` varchar(255) NOT NULL,
  `topic` varchar(500) NOT NULL,
  `subject` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `topics`
--

INSERT INTO `topics` (`id`, `web_id`, `topic`, `subject`) VALUES
(1, 'comp', 'Comprehension and Summary', 'English'),
(2, 'text', 'Reading Text', 'English'),
(3, 'word', 'Word Classes', 'English'),
(4, 'phrases', 'Phrases and Clauses', 'English'),
(5, 'concord', 'Concord', 'English'),
(6, 'tags', 'Question Tags', 'English'),
(7, 'oral', 'Oral Forms', 'English'),
(22, 'intro', 'Introduction to Accounting', 'Accounting'),
(23, 'not', 'Account For Not Profit Making', 'Accounting'),
(24, 'error', 'Correction Of Errors', 'Accounting'),
(25, 'fix', 'Depreciation of Fixed Assets', 'Accounting'),
(26, 'entry', 'Principle Of Double Entry', 'Accounting'),
(27, 'stock', 'Stock Valuation', 'Accounting'),
(28, 'trial', 'Trial Balance', 'Accounting'),
(29, 'cash', 'Cash Book', 'Accounting'),
(30, 'data', 'Introduction to Data Processing', 'Accounting'),
(31, 'public', 'Public Sector Accounting', 'Accounting'),
(32, 'purchase', 'Purchase Of Business', 'Accounting'),
(33, 'ledger', 'The Ledger', 'Accounting'),
(34, 'company', 'Company Account', 'Accounting'),
(35, 'issue', 'Issue Of Shares', 'Accounting'),
(36, 'agric', 'Meaning And Importance Of Agriculture', 'Agriculture'),
(37, 'laws', 'Agricultural Laws And Reforms', 'Agriculture'),
(38, 'land', 'Land and Its Use', 'Agriculture'),
(39, 'rock', 'Rock Formation', 'Agriculture'),
(40, 'plant', 'Plant Nutrients And Nutrient Cycle', 'Agriculture'),
(41, 'water', 'Irrigation', 'Agriculture'),
(42, 'drain', 'Drainage', 'Agriculture'),
(43, 'farm', 'Simple Farm Tools', 'Agriculture'),
(44, 'machine', 'Farm Machinery And Implements', 'Agriculture'),
(46, 'power', 'Farm Power', 'Agriculture'),
(47, 'pasture', 'Pasture and Forage Crops', 'Agriculture'),
(48, 'forest', 'Forest Management', 'Agriculture'),
(49, 'flower', 'Floriculture', 'Agriculture'),
(50, 'crops', 'Disease of Crops', 'Agriculture'),
(51, 'pest', 'Pest Of Crops', 'Agriculture'),
(52, 'weed', 'Weeds', 'Agriculture'),
(53, 'class', 'Classification', 'Biology'),
(54, 'life', 'Organization Of Life', 'Biology'),
(55, 'transport', 'Transport System', 'Biology'),
(56, 'respire', 'Respiratory System', 'Biology'),
(57, 'homo', 'Homeostasis', 'Biology'),
(58, 'nerve', 'Nervous Co-ordination', 'Biology'),
(59, 'sense', 'Sense Organs', 'Biology'),
(60, 'produce', 'Reproduction', 'Biology'),
(61, 'p.nutri', 'Plant Nutrition', 'Biology'),
(62, 'a.nutri', 'Animal Nutrition', 'Biology'),
(63, 'habit', 'Habitat', 'Biology'),
(64, 'health', 'Man And Health', 'Biology'),
(65, 'vary', 'Variation', 'Biology'),
(66, 'gene', 'Genetics', 'Biology'),
(67, 'evolve', 'Evolution', 'Biology'),
(68, 'chem', 'Introduction', 'Chemistry'),
(69, 'nature', 'Nature Of Matter', 'Chemistry'),
(70, 'gas', 'Gas Laws', 'Chemistry'),
(71, 'acid', 'Acids', 'Chemistry'),
(72, 'base', 'Bases', 'Chemistry'),
(73, 'salt', 'Salts', 'Chemistry'),
(74, 'oxygen', 'Oxygen', 'Chemistry'),
(75, 'sodium', 'Sodium', 'Chemistry'),
(76, 'flame', 'Air and Flame', 'Chemistry'),
(77, 'radio', 'Radioactivity', 'Chemistry'),
(78, 'c.water', 'Water', 'Chemistry'),
(79, 'carb', 'Carbohydrates', 'Chemistry'),
(80, 'fats', 'Fats and Oils', 'Chemistry'),
(81, 'protein', 'Proteins', 'Chemistry'),
(82, 'organic', 'Organic Chemistry', 'Chemistry'),
(83, 'device I', 'Computing Devices I', 'Computer'),
(84, 'device II', 'Computing Devices II', 'Computer'),
(85, 'ethics', 'Computer Ethics', 'Computer'),
(86, 'hard', 'Computer Hardware', 'Computer'),
(87, 'gates', 'Logic Gates', 'Computer'),
(88, 'software', 'Computer Software', 'Computer'),
(89, 'word', 'Word Processing', 'Computer'),
(90, 'sheet', 'Spreadsheet', 'Computer'),
(91, 'graph', 'Graphics', 'Computer'),
(92, 'files', 'Managing Computer Files', 'Computer'),
(93, 'boot', 'Booting', 'Computer'),
(94, 'ict', 'ICT', 'Computer'),
(95, 'network', 'Networking', 'Computer'),
(96, 'flow', 'Algorithm and Flowchart', 'Computer'),
(97, 'cycle', 'System Development Cycle', 'Computer'),
(98, 'economics', 'Introduction To Economics', 'Economics'),
(99, 'tools', 'Basic Tools For Economic Analysis', 'Economics'),
(100, 'growth', 'Economic Growth And Development', 'Economics'),
(101, 'econ', 'Economic Systems', 'Economics'),
(102, 'theories', 'Factors Of Production and Their Theories', 'Economics'),
(103, 'institution', 'Financial Institution', 'Economics'),
(104, 'industry', 'Industry and Industrialization', 'Economics'),
(105, 'inflation', 'Inflation', 'Economics'),
(106, 'money', 'Money', 'Economics'),
(107, 'income', 'National Income', 'Economics'),
(108, 'resources', 'Natural Resources and The Nigerian Economy', 'Economics'),
(109, 'population', 'Population', 'Economics'),
(110, 'production', 'Production', 'Economics'),
(111, 'finance', 'Public Finance', 'Economics'),
(112, 'business', 'Business Organizations', 'Economics'),
(113, 'geography', 'Introduction To Geography', 'Geography'),
(114, 'earth', 'The Structure Of the Earth', 'Geography'),
(115, 'rocks', 'Rocks', 'Geography'),
(116, 'mountain', 'Mountain', 'Geography'),
(117, 'plateau', 'Plateau', 'Geography'),
(118, 'environment', 'Environment', 'Geography'),
(119, 'weather', 'Weather', 'Geography'),
(120, 'climate', 'Climate', 'Geography'),
(121, 'wind', 'Action Of Wind', 'Geography'),
(122, 'glacial', 'Glacial Actions', 'Geography'),
(123, 'waves', 'Action Of Waves', 'Geography'),
(124, 'volcano', 'Volcanicity', 'Geography'),
(125, 'transport', 'Transportation', 'Geography'),
(126, 'position', 'Nigeria Location and Position', 'Geography'),
(127, 'nigeria', 'Population Of Nigeria', 'Geography'),
(128, 'concept', 'Basic Concepts Of Government', 'Government'),
(129, 'arms', 'Arms Of Government', 'Government'),
(130, 'citizen', 'Citizenship', 'Government'),
(131, 'constitution', 'Constitution', 'Government'),
(132, 'policy', 'Foreign Policy', 'Government'),
(133, 'forms', 'Forms Of Government', 'Government'),
(134, 'intel', 'International Organizations', 'Government'),
(135, 'military', 'Military Rule In Nigeria', 'Government'),
(136, 'parties', 'Political Parties And Systems', 'Government'),
(137, 'pre', 'Pre-Colonial Political Systems', 'Government'),
(138, 'colony', 'Process Of Decolonization', 'Government'),
(139, 'legislation', 'Processes Of Legislation', 'Government'),
(140, 'governance', 'Structure Of Governance', 'Government'),
(141, 'federalism', 'Structure Of Nigerian Federalism', 'Government'),
(142, 'civil', 'The Civil Service', 'Government'),
(143, 'drama', 'Drama Genre', 'Literature'),
(144, 'africa', 'African Drama', 'Literature'),
(145, 'non', 'Non-African Drama', 'Literature'),
(146, 'prose', 'Prose Genre', 'Literature'),
(147, 'heights', 'Wuthering Heights', 'Literature'),
(148, 'man', 'Invisible Man', 'Literature'),
(149, 'genre', 'Poetry Genre', 'Literature'),
(150, 'black', 'Black Woman', 'Literature'),
(151, 'led', 'The Leader and The Led', 'Literature'),
(152, 'bat', 'Bat', 'Literature'),
(153, 'poplars', 'Binsey Poplars', 'Literature'),
(154, 'good', 'The Good Morrow', 'Literature'),
(155, 'bird', 'The Caged Bird', 'Literature'),
(156, 'number', 'Number Bases', 'Mathematics'),
(157, 'fraction', 'Fraction', 'Mathematics'),
(158, 'indices', 'Indices', 'Mathematics'),
(159, 'log', 'Logarithms', 'Mathematics'),
(160, 'sets', 'Sets', 'Mathematics'),
(161, 'surd', 'Surds', 'Mathematics'),
(162, 'poly', 'Polynomials', 'Mathematics'),
(163, 'lines', 'Angle and Lines', 'Mathematics'),
(164, 'loci', 'Loci', 'Mathematics'),
(165, 'trig', 'Trigonometry', 'Mathematics'),
(166, 'differ', 'Differentiation', 'Mathematics'),
(167, 'integer', 'Integration', 'Mathematics'),
(168, 'stats', 'Statistics', 'Mathematics'),
(169, 'combine', 'Permutation And Combination', 'Mathematics'),
(170, 'prob', 'Probability', 'Mathematics'),
(171, 'induction', 'Introduction', 'Physics'),
(172, 'motion', 'Motion', 'Physics'),
(173, 'energy', 'Energy', 'Physics'),
(174, 'solid', 'Solids And Fluids', 'Physics'),
(175, 'astro', 'Astrophysics', 'Physics'),
(176, 'temp', 'Temperature And Heat', 'Physics'),
(177, 'heat', 'Heat Energy', 'Physics'),
(178, 'wave', 'Waves', 'Physics'),
(179, 'sound', 'Sound Waves', 'Physics'),
(180, 'light', 'Light', 'Physics'),
(181, 'gravity', 'Gravitational Field', 'Physics'),
(182, 'electric', 'Electric Field', 'Physics'),
(183, 'current', 'Current Electricity', 'Physics'),
(184, 'fields', 'Magnetic Fields', 'Physics'),
(185, 'parad', 'Wave Particle Paradox', 'Physics');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` text NOT NULL,
  `phone` bigint(11) NOT NULL,
  `email` varchar(200) NOT NULL,
  `pass_word` varchar(9) NOT NULL,
  `Reg_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `phone`, `email`, `pass_word`, `Reg_date`) VALUES
(1, 'kabir Marzooq', 9126626571, ' markabir8@gmail.com', 'marzooq90', '2024-07-04 18:20:15'),
(2, 'Kabir Fadillah', 7055186224, ' kabirfady2@gmail.com', 'fadykifa2', '2024-07-04 18:25:08'),
(3, 'yusuf aliyu', 4056789233, ' alexisviny20.04.23@gmail.com', 'yusuf1234', '2024-07-04 18:39:08'),
(4, 'itopa victor', 9123478456, ' itoaidakoriko@gmail.com', '1top14589', '2024-07-04 18:58:36'),
(5, 'abubakar sani', 9023455893, ' abu123456@gmail.com', 'sani34567', '2024-07-04 22:37:03'),
(6, 'Spongebob', 3045767898, ' sponge@gmail.com', 'pineapple', '2024-07-06 13:23:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `exam`
--
ALTER TABLE `exam`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `pass_word` (`pass_word`),
  ADD UNIQUE KEY `username` (`username`) USING HASH;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `exam`
--
ALTER TABLE `exam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `topics`
--
ALTER TABLE `topics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=186;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
