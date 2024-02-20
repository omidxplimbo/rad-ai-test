#!/bin/bash
j=$(ps aux | grep "readWebhook:start" | wc -l)
for ((i=j;i<20;i++)); do
    nohup /usr/bin/php /var/www/html/sandbox-rad-api/artisan readWebhook:start  --verbose --no-interaction &
    echo "$i"
done
