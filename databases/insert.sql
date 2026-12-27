--Ajouter des données et s'entraîner
--1. Ajouter 5 utilisateurs, 6 trajets, 8 réservations et 3 avis.

INSERT INTO users (name, email, phone, password, type)
VALUES
('Yassine Alami', 'yassine@gmail.com', '0612345678', 'pass123', 'driver'),
('Amine Amrani', 'amine@gmail.com', '0623456789', 'pass123', 'driver'),
('Sara Idrissi', 'sara@gmail.com', '0634567890', 'pass123', 'passenger'),
('Salma Bennani', 'salma@gmail.com', '0645678901', 'pass123', 'passenger'),
('Omar Alaoui', 'omar@gmail.com', '0656789012', 'pass123', 'passenger');

INSERT INTO trips (departure_city, arrival_city, date, time, price, total_seats, status, driver_id)
VALUES
('Safi', 'Marrakech', '2026-12-25', '08:00:00', 70, 4, 'disponible', 1),
('Marrakech', 'Casablanca', '2026-12-26', '10:00:00', 100, 3, 'disponible', 2),
('Safi', 'Essaouira', '2026-12-27', '09:00:00', 50, 4, 'disponible', 1),
('Casablanca', 'Rabat', '2026-12-28', '14:00:00', 60, 3, 'disponible', 2),
('Safi', 'Agadir', '2026-12-29', '07:30:00', 120, 4, 'disponible', 1),
('Rabat', 'Tanger', '2026-12-30', '11:00:00', 150, 3, 'disponible', 2);

INSERT INTO reservations (passenger_id, trip_id, seats, status)
VALUES
(3, 1, 1, 'confirmed'),
(4, 1, 2, 'confirmed'),
(5, 2, 1, 'pending'),
(3, 3, 2, 'confirmed'),
(4, 4, 1, 'pending'),
(5, 5, 2, 'confirmed'),
(3, 6, 1, 'cancelled'),
(4, 6, 1, 'confirmed');

INSERT INTO reviews (reservation_id, rating, comment)
VALUES
(1, 5, 'Excellent trajet et conducteur sympathique.'),
(2, 4, 'Très bonne expérience.'),
(4, 5, 'Conducteur ponctuel et trajet agréable.');

--2. Afficher les trajets avec le nom du conducteur.

SELECT t.departure_city,t.arrival_city, t.date , t.time , t.price , t.total_seats , t.status , u.name AS driver FROM trips AS t INNER JOIN users AS u ON u.id = t.driver_id;

--3. Compter les trajets de chaque conducteur.
SELECT u.name AS driver, COUNT(t.id) AS total_trajet FROM users AS u LEFT JOIN trips AS t ON u.id = t.driver_id WHERE u.type = 'driver' GROUP BY u.id, u.name;
--4. Additionner les places réservées par trajet.
SELECT t.id, t.departure_city, t.arrival_city, SUM(r.seats), 0 AS totale_places FROM trips AS t LEFT JOIN reservations AS r ON t.id = r.trip_id AND r.status = 'confirmed' GROUP BY t.id, t.departure_city, t.arrival_city;
--5. Modifier un prix, puis supprimer un avis.
UPDATE trips SET price = 100 WHERE id = 3;
DELETE FROM reviews WHERE id = 2;