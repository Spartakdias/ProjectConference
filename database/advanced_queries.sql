-- Eight advanced SQL examples matching the examination requirements.
USE confhub;
-- 1: JOIN of three tables, filtering by upcoming dates.
SELECT c.title,k.name AS category,v.city,c.starts_at
FROM conferences c JOIN categories k ON k.id=c.category_id JOIN venues v ON v.id=c.venue_id
WHERE c.starts_at>=NOW() AND c.status='published' ORDER BY c.starts_at;

-- 2: LEFT JOIN + COUNT: events even when they have no participants.
SELECT c.title,COUNT(r.id) AS attendees
FROM conferences c LEFT JOIN registrations r ON r.conference_id=c.id AND r.status='active'
GROUP BY c.id,c.title ORDER BY attendees DESC;

-- 3: Subquery: conferences with more participants than the average count.
SELECT c.title,COUNT(r.id) AS attendees FROM conferences c
LEFT JOIN registrations r ON r.conference_id=c.id AND r.status='active'
GROUP BY c.id,c.title
HAVING COUNT(r.id) > (SELECT AVG(z.attendees) FROM
  (SELECT COUNT(r2.id) AS attendees FROM conferences c2
   LEFT JOIN registrations r2 ON r2.conference_id=c2.id AND r2.status='active'
   GROUP BY c2.id) z);

-- 4: JOIN + aggregate + GROUP BY + HAVING: category popularity.
SELECT k.name,COUNT(DISTINCT c.id) AS events,COUNT(r.id) AS bookings
FROM categories k JOIN conferences c ON c.category_id=k.id
LEFT JOIN registrations r ON r.conference_id=c.id AND r.status='active'
GROUP BY k.id,k.name HAVING COUNT(DISTINCT c.id)>=1 ORDER BY bookings DESC;

-- 5: Three related tables + aggregates: registrations by city.
-- Aggregate registrations first to avoid multiplying venue capacity.
SELECT v.city,COUNT(c.id) AS conferences,
       COALESCE(SUM(reg.attendees),0) AS attendees,SUM(c.capacity) AS seats
FROM venues v JOIN conferences c ON c.venue_id=v.id
LEFT JOIN (SELECT conference_id,COUNT(*) AS attendees FROM registrations
           WHERE status='active' GROUP BY conference_id) reg
       ON reg.conference_id=c.id
GROUP BY v.city ORDER BY attendees DESC;

-- 6: JOIN + AVG + MAX + date: review rating by month.
SELECT DATE_FORMAT(c.starts_at,'%Y-%m') AS event_month,
COUNT(DISTINCT c.id) AS events,ROUND(AVG(f.rating),2) AS avg_rating,MAX(f.rating) AS best_rating
FROM conferences c LEFT JOIN feedback f ON f.conference_id=c.id
GROUP BY DATE_FORMAT(c.starts_at,'%Y-%m') ORDER BY event_month;

-- 7: Multiple conditions + sorting + JOIN.
SELECT c.title,v.city,k.name,c.starts_at FROM conferences c
JOIN venues v ON v.id=c.venue_id JOIN categories k ON k.id=c.category_id
WHERE c.status='published' AND c.capacity>=40 AND c.starts_at>=NOW()
ORDER BY v.city ASC,c.starts_at DESC;

-- 8: JOIN + COUNT + HAVING: speakers with at least one event.
SELECT s.full_name,COUNT(cs.conference_id) AS events FROM speakers s
LEFT JOIN conference_speakers cs ON cs.speaker_id=s.id
GROUP BY s.id,s.full_name HAVING COUNT(cs.conference_id)>=1 ORDER BY events DESC;

-- INSERT, SELECT, UPDATE, DELETE are used in the PHP app.
-- Transaction: api/registration.php starts with BEGIN and locks a conference FOR UPDATE.
