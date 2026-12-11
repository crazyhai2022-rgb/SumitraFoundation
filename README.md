# Sumitra Foundation Website

PHP website with an admin panel. No database server and no build step: it uses SQLite.

**Needs:** PHP 8.1 or newer with `curl`, `pdo_sqlite`, `mbstring`, `fileinfo`; HTTPS; Apache or LiteSpeed (e.g. Hostinger shared hosting).
Static hosting such as GitHub Pages or Netlify will **not** run it.

## Hosting par lagana (Hindi)

1. Saari files `public_html` me upload karein (hidden `.htaccess` files bhi).
2. `data` aur `uploads` folder writable hone chahiye.
3. `https://yourdomain/admin/index.php` kholein. Hosting ke File Manager me `data/setup-code.txt` se code copy karke apna password banayein.
4. Admin me ye bharein:
   - **Site & Contact:** website address, email, social links
   - **Donation & Payments:** Razorpay aur/ya Cashfree keys, ya UPI ID aur QR
   - **Meta Pixel & CAPI:** Pixel ID aur Conversions API access token
5. Admin me dikhaye gaye webhook URL Razorpay / Cashfree dashboard me add karein.
6. `https://yourdomain/data/site.sqlite` kholkar check karein ki **403 Forbidden** aata hai.

Cashfree live karne ke liye mode `Live (production)` karein aur Cashfree dashboard me apni domain whitelist karein.

## Meta events

| Event | Kab | Kahan se |
|---|---|---|
| PageView | har page | Pixel + server |
| ViewContent | donate / payment page | Pixel + server |
| InitiateCheckout | payment shuru | Pixel + server |
| Purchase | gateway ne payment confirm kiya | Pixel + server |
| Lead | contact / volunteer form (jab admin me Contact on ho) | Pixel + server |

Dono taraf same `event_id` jata hai, isliye Meta double count nahi karta.
Seedha UPI (QR) se aaya donation automatically verify nahi hota, isliye uska Purchase event nahi jata.

## Photos

Shuru ki photos (sponsor items samet) Unsplash (free licence) ki hain aur sirf illustration ke liye hain. Admin se apni asli photos upload karein.

## Backup

`data/` aur `uploads/` ka backup rakhein. Ye git me nahi jate.

## Local test

    php -S 127.0.0.1:8080 router.php

## Gita e-book store

Home page ab Bhagavad Gita e-book store hai. Foundation aur donation wala hissa `foundation.php` par hai.

1. Admin → **E-Books**: har book kholo, **E-book PDF** upload karo aur Save karo. PDF ke bina book kharidi nahi ja sakti.
2. Admin → **Payments**: Razorpay ya Cashfree ki keys daalo.
3. Payment confirm hone par customer ko download button milta hai. Admin → **Orders & Donations** me paid order ka "Download page" link hai, jo aap customer ko bhej sakte ho.

PDF files `data/ebooks/` me rehti hain: browser se seedha nahi khulti aur GitHub par nahi jaati. Photos aur text Admin → **Gita Store** se badle ja sakte hain.
