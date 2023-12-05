#!/bin/bash
# ps aux | grep asyncQueue:start | wc -l
j=$(ps aux | grep "asyncQueue:start" | wc -l)
for ((i=j;i<20;i++)); do
    nohup /usr/bin/php /var/www/html/sandbox-rad-api/artisan asyncQueue:start --verbose --no-interaction &
    echo "$i"
done
