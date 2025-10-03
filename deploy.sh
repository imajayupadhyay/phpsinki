#!/bin/bash

# Deployment script for Sinki.io
# Usage: ./deploy.sh [server-ip]

if [ -z "$1" ]; then
    echo "Usage: ./deploy.sh [server-ip]"
    echo "Example: ./deploy.sh 3.15.123.45"
    exit 1
fi

SERVER_IP=$1
SERVER_USER="ubuntu"  # Change if different
DOMAIN="www.sinki.io"
PROJECT_NAME="SInki"

echo "🚀 Starting deployment to $SERVER_IP for $DOMAIN"

# Create deployment package (excluding dev files)
echo "📦 Creating deployment package..."
tar -czf sinki-deploy.tar.gz \
    --exclude='node_modules' \
    --exclude='.git' \
    --exclude='*.md' \
    --exclude='deploy.sh' \
    --exclude='.env' \
    .

# Upload to server
echo "📤 Uploading files to server..."
scp sinki-deploy.tar.gz $SERVER_USER@$SERVER_IP:/tmp/

# Execute deployment on server
echo "🔧 Executing deployment on server..."
ssh $SERVER_USER@$SERVER_IP << 'EOF'
    # Navigate to web directory
    cd /var/www/

    # Backup existing deployment if it exists
    if [ -d "sinki" ]; then
        sudo mv sinki sinki.backup.$(date +%Y%m%d_%H%M%S)
    fi

    # Create new directory and extract
    sudo mkdir -p sinki
    cd sinki
    sudo tar -xzf /tmp/sinki-deploy.tar.gz

    # Set proper permissions
    sudo chown -R www-data:www-data /var/www/sinki
    sudo chmod -R 755 /var/www/sinki
    sudo chmod -R 644 /var/www/sinki/*.php

    # Setup environment
    if [ ! -f .env ]; then
        sudo cp .env.production .env
        echo "⚠️  Please update /var/www/sinki/.env with your production database credentials"
    fi

    # Clean up
    rm /tmp/sinki-deploy.tar.gz

    echo "✅ Files deployed successfully to /var/www/sinki"
EOF

# Clean up local temp file
rm sinki-deploy.tar.gz

echo "🎉 Deployment completed!"
echo "Next steps:"
echo "1. Configure your database credentials in /var/www/sinki/.env on the server"
echo "2. Setup the database using the SQL files"
echo "3. Configure Nginx to serve from /var/www/sinki"
echo "4. Test the deployment"