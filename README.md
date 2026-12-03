# KrishnaHound.
# KrishnaHound

A clean, local-first cybersecurity learning dashboard inspired by the general idea of a security information panel.

## Features
- Responsive dark dashboard
- Browser/device information displayed locally in your browser
- Location demonstration that runs only after the visitor presses the button and grants browser permission
- Local activity messages (not uploaded or stored)
- Offline FAQ chat panel
- No tracking, hidden payloads, IP logging, webhook forwarding, or remote data collection

## Requirements
- PHP 8.0+ (PHP 7.4 may work)
- A modern browser

## Run on Kali Linux
```bash
cd KrishnaHound
php -S 127.0.0.1:8000
```
Open http://127.0.0.1:8000

Stop the server with `Ctrl+C`.

## Files
- `index.php` – main dashboard
- `template.php` – shared page layout
- `style.css` – responsive styling
- `script.js` – browser-only interactions
- `index_chat.html` – standalone offline FAQ chat
- `ip.php` – privacy-safe status endpoint; it does not read or store visitor IP addresses
- `webhook.php` – intentionally disabled; accepts no data
- `hound.sh` – safe local development launcher
- `data.txt` – sample, non-personal demo data
- `payload` – harmless project information, not executable
- `saved.ip.txt` – intentionally empty; no IP addresses are saved

## Privacy
Device details are read by JavaScript in the visitor's browser and displayed on that same page. Location is requested only after a visitor clicks **Share my location** and approves the browser prompt. Coordinates are displayed locally and are not sent to this PHP server.

Use location sharing only on your own device or with explicit, informed consent. Do not deploy this demo as a tracking service.

## License and attribution
This is a new educational implementation. If you reuse code, assets, or ideas from another repository, check its license and provide the required attribution.
