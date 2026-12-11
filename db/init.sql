SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS gyakorlatok (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nev VARCHAR(100) NOT NULL,
    izomcsoport VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS edzesek (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gyakorlat_id INT NOT NULL,
    suly DECIMAL(6,2) NOT NULL DEFAULT 0,
    ismetles INT NOT NULL,
    datum DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (gyakorlat_id) REFERENCES gyakorlatok(id)
);

INSERT INTO gyakorlatok (nev, izomcsoport) VALUES
    ('Fekvenyomás', 'Mell'),
    ('Húzódzkodás', 'Hát'),
    ('Guggolás', 'Láb'),
    ('Bicepszcurl', 'Kar');
