
#!/bin/bash
sudo apt update -y && sudo apt upgrade -y
sudo apt install -y apache2 php libapache2-mod-php php-mysql php-curl git
sudo mkdir /var/www/2025RetaCantabriaASIR2Grupo1

# Crear directorio de logs personalizado
sudo mkdir -p /var/log/retoGrupo1
sudo chown www-data:www-data /var/log/retoGrupo1
sudo chmod 750 /var/log/retoGrupo1

# Crear archivo de configuración de VirtualHost para Apache
sudo tee /etc/apache2/sites-available/2025retacantabriaasir2grupo1.conf > /dev/null <<EOF
<VirtualHost *:80>
    ServerAdmin webmaster@localhost
    ServerName www.alisal01.com.es
    DocumentRoot /var/www/2025RetaCantabriaASIR2Grupo1
    ErrorLog /var/log/retoGrupo1/error.log
    CustomLog /var/log/retoGrupo1/access.log combined
    <Directory /var/www/2025RetaCantabriaASIR2Grupo1>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
EOF

sudo a2dissite 000-default.conf
sudo a2ensite 2025retacantabriaasir2grupo1.conf
sudo systemctl reload apache2

# Clonar repo privado de GitHub usando token personal
GITHUB_TOKEN="REDACTED"
REPO_URL="github.com/IESAlisal/2025RetaCantabriaASIR2Grupo1.git"
DEST_DIR="/var/www/2025RetaCantabriaASIR2Grupo1"

git clone https://$GITHUB_TOKEN@$REPO_URL $DEST_DIR
