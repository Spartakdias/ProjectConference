USE confhub;
INSERT IGNORE INTO categories(id,name) VALUES (1,'Technology'),(2,'Business'),(3,'Science');
INSERT IGNORE INTO venues(id,name,city,address) VALUES
(1,'Tech Hall','Almaty','Abay Avenue 20'),(2,'Expo Center','Astana','Mangilik El 53'),
(3,'Science Center','Shymkent','Tauke Khan 18'),(4,'Digital Hub','Karaganda','Bukhar Zhyrau 12');
INSERT IGNORE INTO speakers(id,full_name,bio) VALUES
(1,'Amina Lee','AI researcher and technology speaker.'),
(2,'Dias Karim','Software engineer specializing in cloud solutions.'),
(3,'Dana Sadyk','Entrepreneur and startup mentor.'),
(4,'Arman Nurlan','Information security specialist.'),
(5,'Aigerim Omar','Researcher in robotics.'),
(6,'Mira Askar','Business analytics consultant.');
INSERT IGNORE INTO conferences(id,title,description,category_id,venue_id,starts_at,capacity,status) VALUES
(1,'AI Future Summit','Explore practical artificial intelligence and the future of technology.',1,1,'2027-02-12 09:00:00',80,'published'),
(2,'Startup Connect','Meet founders, investors and startup mentors.',2,2,'2027-02-18 10:00:00',60,'published'),
(3,'Cyber Security Day','Learn about modern cybersecurity, threats and defense.',1,1,'2027-03-03 09:30:00',50,'published'),
(4,'Science Forum','Discover new scientific research and collaborations.',3,3,'2027-03-09 10:00:00',100,'published'),
(5,'Web Developers Meetup','Talk about PHP, JavaScript and modern web applications.',1,2,'2027-03-15 11:00:00',45,'published'),
(6,'Business Leaders 2027','Leadership and management discussions.',2,1,'2027-04-22 10:00:00',70,'published'),
(7,'Robotics Expo','Student robotics research and live demonstrations.',3,4,'2027-05-06 11:00:00',90,'published'),
(8,'Cloud Tech Conference','Cloud infrastructure and software architecture.',1,2,'2027-05-20 09:00:00',55,'published'),
(9,'Data Analytics Day','Learn how data supports real business decisions.',1,1,'2027-06-04 10:00:00',75,'published'),
(10,'Innovation Forum','Connect research with practical business ideas.',2,3,'2027-06-12 10:00:00',65,'published'),
(11,'Digital Health Summit','Technology and modern healthcare research.',3,2,'2027-06-21 09:30:00',75,'published'),
(12,'Product Design Meetup','Design thinking and product development.',2,1,'2027-07-08 11:00:00',40,'published');
INSERT IGNORE INTO conference_speakers(conference_id,speaker_id) VALUES
(1,1),(2,3),(3,4),(4,5),(5,2),(6,6),(7,5),(8,2),(9,1),(9,6),(10,3),(11,5),(12,3);
INSERT IGNORE INTO sessions(conference_id,title,starts_at) VALUES
(1,'Welcome and Registration','2027-02-12 09:00:00'),(1,'Introduction to AI','2027-02-12 10:00:00'),
(1,'AI in Modern Technology','2027-02-12 11:00:00'),(2,'Startup Pitching','2027-02-18 10:30:00'),
(3,'Threat Intelligence','2027-03-03 10:00:00'),(4,'New Research','2027-03-09 11:00:00'),
(5,'Modern PHP','2027-03-15 12:00:00'),(6,'Managing Teams','2027-04-22 11:00:00'),
(7,'Robotics Demonstration','2027-05-06 12:00:00'),(8,'Cloud Architecture','2027-05-20 10:00:00'),
(9,'Data and Decisions','2027-06-04 11:00:00'),(10,'Innovation Trends','2027-06-12 11:00:00'),
(11,'AI in Healthcare','2027-06-21 10:30:00'),(12,'Product Workshop','2027-07-08 12:00:00');
