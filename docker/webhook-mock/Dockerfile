FROM php:8.3-cli-alpine

WORKDIR /app

COPY mock-server.php /app/index.php

EXPOSE 8081

CMD ["php", "-S", "0.0.0.0:8081", "/app/index.php"]
