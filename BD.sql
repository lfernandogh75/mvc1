CREATE TABLE country(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) UNIQUE /*  */
);

CREATE TABLE region(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    country_id INT NOT NUll,
    CONSTRAINT uq_region UNIQUE(name,country_id),
    CONSTRAINT fk_region_country FOREIGN KEY(country_id)
    REFERENCES country(id) ON DELETE CASCADE
);

