# Counter Websocket

Ini adalah aplikasi counter dengan laravel reverb, berguna untuk latihan bagaimana laravel reverb bekerja dengan websocket.

Sistem minimum yang di perlukan:
- Ram 1 gb
- Cpu 1 core
- nginx v1.29.5
- Php 8.5
- Db driver (sqlite / mysql / lainnya)
- node v25+
- npm

Installasi laravel:
```bash
composer install
php artisan migrate
```

Installasi frontend client:
```bash
npm i
npm run build
```

untuk dev mode
```bash
npm run dev
```

untuk setting nginx:
```bash
server {
    listen 80;
    server_name vudas.sbs www.vudas.sbs;

    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name vudas.sbs www.vudas.sbs;	# sesuaikan domainnya

	# Install certificate
    ssl_certificate /etc/nginx/ssl/vudas.pem;
    ssl_certificate_key /etc/nginx/ssl/vudas.key;

    # Letak document directory
    root /var/www/vudas.sbs/public;
    index index.php;

    # WebSocket Reverb
    location /app/ {
        proxy_pass http://localhost:8080;	# reverse proxy
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "Upgrade";
        proxy_read_timeout 600s;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.5-fpm.sock; # sesuaikan versi php
    }

    location ~ /\.ht {
        deny all;
    }
}
```

Menjalankan reverb:
```bash
php artisan reverb:start
```
