-- ============================================================
-- FitFlow Wellness Studio - DML  (dati di esempio)
-- ============================================================
USE fitflow;

-- Admin (password: Admin@1234)
INSERT INTO utenti (nome, email, password, ruolo) VALUES
('Admin FitFlow', 'admin@fitflow.it',
 '$2y$12$KIXq0JE3YlGkDAcTW0ql3.VxWQY0K.pqPKe6GHJknJVxmBZ0nH8hy', 'admin');

-- Utenti normali (password: User@1234)
INSERT INTO utenti (nome, email, password, ruolo) VALUES
('Mario Rossi',    'mario@example.com',
 '$2y$12$5HkFKOKqjWqF4p7GxJH2i.eqMdaZ1HhBkVl0c5eHHVZ6OkZJkY4Ou', 'utente'),
('Laura Bianchi',  'laura@example.com',
 '$2y$12$5HkFKOKqjWqF4p7GxJH2i.eqMdaZ1HhBkVl0c5eHHVZ6OkZJkY4Ou', 'utente'),
('Giulia Verdi',   'giulia@example.com',
 '$2y$12$5HkFKOKqjWqF4p7GxJH2i.eqMdaZ1HhBkVl0c5eHHVZ6OkZJkY4Ou', 'utente');

-- Prodotti / Corsi
INSERT INTO prodotti (nome, descrizione, prezzo, istruttore, orari, intensita, immagine_url) VALUES
('Morning Yoga',
 'Risveglio muscolare per iniziare la giornata con il piede giusto. Sessioni mattutine pensate per attivare il corpo e la mente prima del lavoro o dello studio.',
 29.90, 'Spinella Cristian', 'Lun/Mer/Ven - 07:00', 'media',
 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&q=80'),

('Meditation & Relax',
 'Sessioni dedicate al rilassamento profondo e alla respirazione consapevole. Ideale per ridurre lo stress e migliorare la qualità del sonno.',
 19.90, 'Matteo Versuraro', 'Mar/Gio - 19:00', 'bassa',
 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&q=80'),

('Power Yoga',
 'Workshop intensivo focalizzato sulla forza e la resistenza fisica. Per chi vuole portare la propria pratica yoga a un livello superiore.',
 39.90, 'Dlia Abdessamad', 'Sabato - 10:00', 'alta',
 'https://images.unsplash.com/photo-1588286840104-8957b019727f?w=600&q=80'),

('Hatha Yoga',
 'Approccio tradizionale allo yoga con posizioni statiche e respirazione controllata. Adatto a tutti i livelli, perfetto per i principianti.',
 24.90, 'Spinella Cristian', 'Lun/Gio - 18:00', 'bassa',
 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?w=600&q=80'),

('Vinyasa Flow',
 'Sequenze dinamiche sincronizzate con il respiro. Un percorso fluido che unisce movimento e meditazione in un\'esperienza coinvolgente.',
 34.90, 'Matteo Versuraro', 'Mar/Ven - 08:00', 'media',
 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=600&q=80'),

('Yin Yoga',
 'Pratica passiva con posizioni tenute a lungo per stirare i tessuti connettivi profondi. Perfetto per il recupero muscolare e la flessibilità.',
 22.90, 'Dlia Abdessamad', 'Mer/Sab - 20:00', 'bassa',
 'https://images.unsplash.com/photo-1552196563-55cd4e45efb3?w=600&q=80');

-- Acquisti di esempio
INSERT INTO acquisti (utente_id, prodotto_id, quantita) VALUES
(2, 1, 1),
(2, 3, 1),
(3, 2, 1);
