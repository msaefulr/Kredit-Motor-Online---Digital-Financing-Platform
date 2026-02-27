# Panduan Deployment Laravel ke Ubuntu Server (VirtualBox)

Panduan ini berisi langkah-langkah cepat dan pasti untuk men-deploy aplikasi **Kredit Motor Online** di lingkungan Ubuntu (di dalam VirtualBox) agar dapat diakses oleh jaringan lab.

---

## 1. Konfigurasi Network & IP (Jaringan Lab)
Agar VM dapat terhubung ke jaringan Lab, ubah setting Network di VirtualBox:
- **Settings** > **Network** > **Adapter 1**:
    - Attached to: **Bridged Adapter**
    - Name: (Pilih interface LAN/WiFi yang tersambung ke Lab)
- **Di dalam Ubuntu (Guest)**, atur IP Static (opsional) atau cek IP:
    ```bash
    ip a
    ```
    *Catatan: Pastikan IP satu segmen dengan komputer host/jaringan lab.*

---

## 2. Instalasi & Konfigurasi SSH (Remote Access)
Agar proses deploy lebih mudah melalui terminal host (seperti Putty/VS Code):
```bash
sudo apt update
sudo apt install openssh-server -y
sudo systemctl enable ssh
sudo systemctl start ssh
```

---

## 3. Instalasi Web Server & PHP (LEMP Stack)
Instal Nginx dan PHP 8.3 (versi standar saat ini):
```bash
sudo apt install nginx php8.3-fpm php8.3-mysql php8.3-xml php8.3-curl php8.3-mbstring php8.3-zip -y
```

---

## 4. Konfigurasi Database (MySQL)
Instal dan amankan MySQL:
```bash
sudo apt install mysql-server -y
sudo mysql_secure_installation
```
Buat database untuk project:
```bash
sudo mysql -u root -p
# Di dalam MySQL:
CREATE DATABASE kredit_motor;
CREATE USER 'kredit_user'@'localhost' IDENTIFIED BY 'password_aman';
GRANT ALL PRIVILEGES ON kredit_motor.* TO 'kredit_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 5. Konfigurasi DNS Lokal (Hosts)
Agar dapat diakses dengan nama (misal: `kredit.lan`):
- **Di Ubuntu Server**: Tambahkan di `/etc/hosts`
- **Di Komputer Host (Client)**: 
    - Windows: `C:\Windows\System32\drivers\etc\hosts`
    - Tambahkan baris: `IP_SERVER_UBUNTU  kredit.lan`

---

## 6. Deploy & Manajemen User/Group
Pindahkan file menggunakan FTP (FileZilla) atau Git. Letakkan di `/var/www/kredit-motor`.

**Manajemen User & Hak Akses:**
```bash
# Tambahkan user saat ini ke group www-data
sudo usermod -aG www-data $USER

# Atur kepemilikan direktori
sudo chown -R $USER:www-data /var/www/kredit-motor

# Hak akses khusus folder storage & cache (wajib untuk Laravel)
sudo chmod -R 775 /var/www/kredit-motor/storage
sudo chmod -R 775 /var/www/kredit-motor/bootstrap/cache
```

---

## 7. Konfigurasi Web Server (Nginx)
Buat file konfigurasi baru `/etc/nginx/sites-available/kredit-motor`:
```nginx
server {
    listen 80;
    server_name kredit.lan;
    root /var/www/kredit-motor/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
Aktifkan config:
```bash
sudo ln -s /etc/nginx/sites-available/kredit-motor /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

---

## 8. Konfigurasi FTP (vsftpd)
Instal untuk mempermudah upload file manual:
```bash
sudo apt install vsftpd -y
# Edit /etc/vsftpd.conf:
# Ubah write_enable=YES dan local_enable=YES
sudo systemctl restart vsftpd
```

---

## 9. Finalisasi Laravel
Di dalam folder project (`/var/www/kredit-motor`):
```bash
cp .env.example .env
nano .env # Sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD
composer install --optimize-autoloader --no-dev
php artisan key:generate
php artisan migrate --seed
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 10. Checklist Keamanan
1. Tutup port yang tidak perlu dengan UFW:
   ```bash
   sudo ufw allow 'Nginx Full'
   sudo ufw allow OpenSSH
   sudo ufw enable
   ```
2. Pastikan `APP_DEBUG=false` di file `.env`.

---
*Aplikasi sekarang sudah siap diakses dari jaringan lab melalui http://kredit.lan*
