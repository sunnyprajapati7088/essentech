#!/usr/bin/env bash
# Send the website's emails through a Gmail account. Run on the server:
#   bash /var/www/essentechs/deploy/oracle/set-mail.sh
# Asks for a Google APP PASSWORD (16 letters, from https://myaccount.google.com/apppasswords;
# 2-Step Verification must be on). It is typed hidden and stored only in .env.
set -euo pipefail

GMAIL="${GMAIL:-infoessentechs@gmail.com}"
DIR="${1:-/var/www/essentechs}"
SUDO="${SUDO-sudo}"
cd "$DIR"

read -rsp "Google app password for $GMAIL (hidden while you type): " PASS; echo
PASS="$(tr -d '[:space:]' <<<"$PASS")"
if [[ ! "$PASS" =~ ^[A-Za-z]{16}$ ]]; then
    echo "That is not an app password: it must be exactly 16 letters. Nothing was changed."
    exit 1
fi

# The password goes through stdin, so it never shows up in the process list.
printf '%s' "$PASS" | $SUDO python3 -c '
import re, sys
password, gmail = sys.stdin.read(), sys.argv[1]
new = {"MAIL_MAILER": "smtp", "MAIL_HOST": "smtp.gmail.com", "MAIL_PORT": "587",
       "MAIL_USERNAME": gmail, "MAIL_PASSWORD": password, "MAIL_FROM_ADDRESS": gmail,
       "MAIL_FROM_NAME": "\"EssenTechs\"", "MAIL_ENQUIRIES_TO": gmail}
text = open(".env", encoding="utf-8").read()
for key, value in new.items():
    line = key + "=" + value
    text, n = re.subn(r"(?m)^" + key + r"=.*$", lambda m: line, text)
    if not n:
        text = text.rstrip("\n") + "\n" + line + "\n"
open(".env", "w", encoding="utf-8").write(text)
' "$GMAIL"
unset PASS

[[ -n "${SKIP_APPLY:-}" ]] && exit 0

sudo php artisan config:cache
sudo chown -R www-data:www-data bootstrap/cache
sudo systemctl reload php8.3-fpm

echo "Sending a test email to $GMAIL ..."
sudo -u www-data env HOME=/tmp php artisan tinker --execute='
try {
    Mail::raw("Test from essentechs.com: enquiry emails are working.", fn ($m) => $m->to(config("mail.enquiries_to"))->subject("EssenTechs website: test email"));
    echo "OK: test email sent. Check the inbox (and Spam).";
} catch (\Throwable $e) {
    echo "FAILED: ", substr($e->getMessage(), 0, 200);
}'
echo
