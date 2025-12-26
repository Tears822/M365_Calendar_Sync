#!/bin/bash

echo "=== Database Setup Script ==="
echo "This script will create the database and import the table structure."
echo ""

DB_NAME="bcApplication"
SQL_FILE="../bc_customer_clients_visits.sql"

read -p "Do you want to create a new database user? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]
then
    read -p "Enter database username: " DB_USER
    read -sp "Enter database password: " DB_PASS
    echo
    read -sp "Confirm database password: " DB_PASS_CONFIRM
    echo
    
    if [ "$DB_PASS" != "$DB_PASS_CONFIRM" ]; then
        echo "Passwords do not match!"
        exit 1
    fi
    
    echo "Creating database and user..."
    sudo mysql <<EOF
CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8 COLLATE utf8_general_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
EOF
    
    echo "Importing table structure..."
    mysql -u "${DB_USER}" -p"${DB_PASS}" "${DB_NAME}" < "${SQL_FILE}"
    
    echo ""
    echo "=== Database Setup Complete ==="
    echo "Database: ${DB_NAME}"
    echo "Username: ${DB_USER}"
    echo ""
    echo "Update your config/config.php with these credentials."
else
    echo "Using root user (via sudo)..."
    echo "Creating database..."
    sudo mysql <<EOF
CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8 COLLATE utf8_general_ci;
EOF
    
    echo "Importing table structure..."
    sudo mysql "${DB_NAME}" < "${SQL_FILE}"
    
    echo ""
    echo "=== Database Setup Complete ==="
    echo "Database: ${DB_NAME}"
    echo "Using root user (via sudo)"
    echo "Note: For production, use a dedicated database user."
fi

echo ""
echo "Verifying setup..."
mysql -u "${DB_USER:-root}" ${DB_PASS:+-p"${DB_PASS}"} "${DB_NAME}" -e "SHOW TABLES;" 2>/dev/null || sudo mysql "${DB_NAME}" -e "SHOW TABLES;"

echo ""
echo "Setup complete!"

