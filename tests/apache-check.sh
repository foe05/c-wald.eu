#!/usr/bin/env bash
# End-to-end check of the AI fact page in Apache with PHP (like the Hetzner webspace).
# Run: bash tests/apache-check.sh   (from the repo root; needs Docker)
set -u
HIER="$(cd "$(dirname "$0")/.." && pwd)"
PORT=18090
NAME=cwald-ai-info-check
docker rm -f $NAME >/dev/null 2>&1
docker run -d --rm --name $NAME -p 127.0.0.1:$PORT:80 \
  -v "$HIER/public_html/c-wald.eu:/var/www/html:ro" php:8.3-apache \
  sh -c 'a2enmod rewrite headers >/dev/null && sed -i "s/AllowOverride None/AllowOverride All/g" /etc/apache2/apache2.conf && apache2-foreground' >/dev/null
for i in $(seq 1 30); do curl -s -o /dev/null "http://127.0.0.1:$PORT/robots.txt" && break; sleep 1; done
fehler=0
pruefe() {  # pruefe <beschreibung> <ist> <soll>
  if [ "$2" = "$3" ]; then echo "ok   $1"; else echo "FAIL $1: '$2' != '$3'"; fehler=1; fi
}
U="http://127.0.0.1:$PORT"
code() { curl -s -o /dev/null -w '%{http_code}' "$U$1"; }
typ() { curl -s -o /dev/null -w '%{content_type}' "$U$1"; }
ziel() { curl -s -o /dev/null -w '%{redirect_url}' "$U$1"; }
pruefe "/ai-info/ 200" "$(code /ai-info/)" 200
pruefe "/ai-info/ one JSON-LD" "$(curl -s $U/ai-info/ | grep -c 'application/ld+json')" 1
pruefe "/ai-info/ status line" "$(curl -s $U/ai-info/ | grep -c 'first portfolio planned for 2027')" 1
pruefe "/ai-info 301" "$(code /ai-info)" 301
pruefe "/llms.txt 200" "$(code /llms.txt)" 200
pruefe "/llms.txt type" "$(typ /llms.txt)" "text/plain; charset=utf-8"
pruefe "/llms.txt head" "$(curl -s $U/llms.txt | head -1)" "# C-Wald"
pruefe "/robots.txt 200" "$(code /robots.txt)" 200
pruefe "/sitemap.xml 200" "$(code /sitemap.xml)" 200
pruefe "/lib/ai-info.php 403" "$(code /lib/ai-info.php)" 403
pruefe "/rostock/ 301" "$(code /rostock/)" 301
pruefe "/rostock/ target" "$(ziel /rostock/)" "https://c-wald.eu/"
for s in / /impressum.html /datenschutz.html /ai-info/; do
  pruefe "$s footer link" "$(curl -s $U$s | grep -c 'href="/ai-info/"')" 1
done
docker stop $NAME >/dev/null
exit $fehler
