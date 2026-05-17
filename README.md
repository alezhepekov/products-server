# Products server

This project contains logic for working with product data.
There is support for pagination. There is also logic for uploading an Excel file to the server, followed by filling the database based on the transferred data.

The web service listens by default at `http://localhost:80`
The config file used is config.php, which specifies the parameters for connecting to the database.

Technologies: PHP, Slim, Doctrine ORM, PHPOffice.
