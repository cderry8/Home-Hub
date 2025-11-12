        CREATE TABLE houses (
            id SERIAL PRIMARY KEY,
            main_image VARCHAR(255) NOT NULL,
            name VARCHAR(100) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            available BOOLEAN NOT NULL,
            location VARCHAR(255) NOT NULL,
            rooms INT NOT NULL,
            bathrooms INT NOT NULL,
            kitchens INT NOT NULL,
            other_images TEXT
        );
