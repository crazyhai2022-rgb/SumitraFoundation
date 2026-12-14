<?php
// Starting content. Everything here can be changed from the admin panel.
const UNSPLASH = 'https://images.unsplash.com/photo-';

function default_settings(): array
{
    return [
        'site_name' => 'Sumitra Foundation',
        'tagline' => 'Educate • Empower • Elevate',
        'site_url' => '',
        'logo' => 'assets/logo-mark.png',
        'favicon' => 'assets/favicon.png',
        'logo_full' => 'assets/logo.png',
        'phone' => '+91 6371490862',
        'email' => 'info@sumitrafoundation.online',
        'address' => 'Jajpur, Odisha, India',
        'owner_name' => 'Sahil Kumar',
        'facebook' => '',
        'instagram' => '',
        'youtube' => '',
        'contact_on' => '0',
        'ngo_on' => '0',
        'app_on' => '1',
        'app_label' => 'Free App',
        'app_title' => '',
        'app_icon' => '',
        'app_text' => "Get our app for free and keep your books with you.\n\n- Browse all e-books\n- Quick and easy ordering\n- Free to download",
        'app_screen' => '',
        'app_download' => 'Free Download',
        'app_link' => '',
        'app_file' => '',
        'admin_theme' => 'indigo',
        'gita_on' => '1',
        'shop_title' => 'Choose Your Gita',
        'cover_label' => 'श्रीमद्भगवद्गीता',
        'ask_address' => 'off',
        'ask_city' => 'off',
        'ask_state' => 'off',
        'ask_pincode' => 'off',
        'ask_custom' => '',

        'topbar' => 'Bhagavad Gita e-books • Instant download after purchase',
        'store_title' => 'Shrimad Bhagavad Gita',
        'store_text' => 'Timeless wisdom of Shri Krishna in easy to read e-books. Choose a book, order online and download it right away.',
        'store_image' => UNSPLASH . '1667162862361-e2dbce58db05',
        'gita_title' => 'The Song Of The Lord',
        'gita_text' => "The Bhagavad Gita is a conversation between Shri Krishna and Arjuna on the battlefield of Kurukshetra. It is part of the Mahabharata and has 700 verses in 18 chapters.\n\nWhen Arjuna is overcome by doubt, Krishna speaks about duty, action, knowledge, devotion and inner peace. Readers across the world turn to it for clarity in daily life.",
        'gita_image' => UNSPLASH . '1795836077992-48266caab5c8',
        'hero_title' => 'Together, We Rise For A Better Tomorrow',
        'hero_text' => 'Sumitra Foundation works to help children learn, families eat and women and elders live with dignity. Your kindness can change someone’s day.',
        'hero_image' => UNSPLASH . '1524069290683-0457abfe42c3',
        'hero_button' => 'Donate Now',
        'about_title' => 'Turning Compassion Into Action',
        'about_text' => "Sumitra Foundation is a non-profit initiative based in Jajpur, Odisha. We believe every person deserves education, opportunity and dignity.\n\nOur focus is simple and practical: supporting children’s learning, sharing food and essentials, encouraging women to become self-reliant and caring for elders who need help.",
        'about_image' => UNSPLASH . '1692269725911-87697c558be1',
        'mission' => 'To educate children, empower women and families, and elevate communities through direct and respectful support.',
        'vision' => 'A society where no child misses school for want of books and no one sleeps hungry.',
        'donate_title' => 'Choose an Amount to Donate',
        'donate_text' => 'Every contribution, big or small, helps someone in need.',
        'amounts' => '101=2 meals, 251=5 meals, 501=10 meals, 1001=20 meals, 2501=50 meals, 5001=100 meals',
        'min_amount' => '10',
        'india_image' => 'assets/india.jpg',

        'sponsor_label' => 'Sponsor Food Items',
        'sponsor_title' => 'Every Meal You Sponsor Brings Hope',
        'sponsor_text' => 'Choose exactly what your donation buys. Sponsor a full item and it goes into the food we cook and distribute.',
        'sponsor_note' => 'Transparency note: sponsorship contributions are used to buy food items and cover the direct costs of cooking and distributing meals.',

        'cta_title' => 'Can’t donate? Give your time.',
        'cta_text' => 'Join us as a volunteer and help us reach more people.',

        'upi_id' => '',
        'upi_name' => 'Sumitra Foundation',
        'upi_qr' => '',

        'razorpay_on' => '0',
        'razorpay_key' => '',
        'razorpay_secret' => '',
        'razorpay_webhook_secret' => '',
        'cashfree_on' => '0',
        'cashfree_mode' => 'sandbox',
        'cashfree_app_id' => '',
        'cashfree_secret' => '',

        'pixel_id' => '',
        'capi_token' => '',
        'capi_test_code' => '',
        'graph_version' => 'v24.0',
        'domain_verification' => '',

        'seo_title' => 'Bhagavad Gita E-Books | Sumitra Foundation',
        'seo_description' => 'Read the wisdom of Shri Krishna. Bhagavad Gita e-books in Hindi and English with instant download, from Sumitra Foundation.',

        'privacy_policy' => default_privacy(),
        'terms_policy' => default_terms(),
        'refund_policy' => default_refund(),
        'delivery_policy' => default_delivery(),
    ];
}

/** The last value is the target quantity of the progress bar. */
function sponsor_seed(): array
{
    return [
        ['sponsor', 'Rice Bag (25 KG)', 'Helps serve around 150 plates of rice', UNSPLASH . '1645331465778-eb409d112198', 1201, '100'],
        ['sponsor', 'Dal Bag (25 KG)', 'Protein for around 150 meals', UNSPLASH . '1780478238047-13e4e6c07cba', 2801, '100'],
        ['sponsor', 'Cooking Oil (15 L)', 'Helps cook around 300 meals', UNSPLASH . '1552592074-ea7a91b851b3', 2401, '100'],
        ['sponsor', 'Family Ration Kit', 'One month of basics for a family in need', UNSPLASH . '1472141521881-95d0e87e2e39', 901, '100'],
    ];
}

/** type, title, body, image, amount, extra */
function seed_items(): array
{
    return [
        ['program', 'Education For Every Child', 'Books, stationery, uniforms and guidance so children can keep learning.', UNSPLASH . '1692269725827-699e04a11cdf', 0, '📚'],
        ['program', 'Food Support', 'Cooked meals and ration kits for families and people facing hunger.', UNSPLASH . '1662101875545-0b0cb8b7795b', 0, '🍛'],
        ['program', 'Women Empowerment', 'Encouraging women with skills, awareness and support to become self-reliant.', UNSPLASH . '1724737419548-1e733c69efd5', 0, '👩'],
        ['program', 'Care For Elders', 'Food, essentials and companionship for elderly people who need help.', UNSPLASH . '1769013649705-ceb23092c673', 0, '👴'],
        ...sponsor_seed(),
        ['gallery', 'Learning together', '', UNSPLASH . '1569173675610-42c361a86e37', 0, ''],
        ['gallery', 'Classroom', '', UNSPLASH . '1692269725911-87697c558be1', 0, ''],
        ['gallery', 'Community meals', '', UNSPLASH . '1677128912094-36d988ce198b', 0, ''],
        ['gallery', 'Children', '', UNSPLASH . '1542810634-71277d95dcbb', 0, ''],
        ['gallery', 'Women of the community', '', UNSPLASH . '1641749572766-08a4c9dadebd', 0, ''],
        ['gallery', 'Skill and livelihood', '', UNSPLASH . '1724737419548-1e733c69efd5', 0, ''],
    ];
}

function default_privacy(): string
{
    return <<<'TXT'
{name} ("we", "us") respects your privacy. This policy explains what we collect on this website, where you can buy Bhagavad Gita e-books and support our foundation work.

## Information we collect
- Your name, email and mobile number when you place an order, donate or write to us.
- Order and donation details such as items, amount, date and payment reference.
- Technical data such as IP address, browser type, pages visited and cookies.

## Payments
Online payments are processed by third-party payment gateways such as Razorpay or Cashfree. We do not collect or store your card, UPI PIN or net banking details. The gateway's own privacy policy applies to the payment.

## Cookies, local storage, Meta Pixel and Conversions API
Your cart is saved in your own browser. We use Meta Pixel and Meta Conversions API to measure and improve our campaigns. Events such as page views, add to cart, checkout, purchases and enquiries may be shared with Meta, together with technical data and, in hashed form, your phone number, email and name. You can control ads in your Facebook or Instagram ad settings and block cookies in your browser.

## How we use information
- To process your order or donation and give you access to your e-books.
- To reply to your enquiries.
- To measure our campaigns and keep the website secure.
- To meet legal and accounting requirements.

## Sharing
We do not sell your personal information. We share it only with service providers needed to run this website and process payments, or when the law requires it.

## Your choices
You may ask us to see, correct or delete your information, subject to legal record keeping.

## Contact
{name}, {address}
Phone: {phone}
Email: {email}
TXT;
}

function default_terms(): string
{
    return <<<'TXT'
By using this website of {name} you agree to these terms.

## Business owner
Business owner: {owner}
Business name: {name}
Address: {address}

## E-books
- E-books are digital products in PDF form. No printed copy is sent.
- Each purchase is for your personal reading. Please do not copy, resell or share the files.
- The books offer study and reflection on the Bhagavad Gita. They are not a substitute for medical, legal or financial advice.
- Prices are in Indian Rupees and may change. The price shown at checkout applies.

## Donations
- Donations are voluntary and are used for the charitable activities of {name}.
- Tax exemption applies only if a valid certificate is stated on your donation receipt.

## Content
Website content and logo belong to {name} unless stated otherwise. Some photographs are illustrative.

## Liability
We try to keep information accurate, but we are not responsible for interruptions or errors caused by third-party services.

## Law
These terms are governed by the laws of India, with jurisdiction in Odisha.

## Contact
{name}, {address}
Phone: {phone}
Email: {email}
TXT;
}

function default_refund(): string
{
    return <<<'TXT'
## E-books
Because an e-book is delivered as a download, we do not offer a refund or exchange once it has been made available to you.

We will replace the file or refund the amount if:
- You were charged more than once for the same order.
- The file is damaged or is not the book you ordered, and we cannot give you a working copy.
- Money was taken but you did not get access to the book.

## Donations
Donations are voluntary and generally not refundable. A wrong or duplicate donation may be reported within 7 days.

## How to ask
Write or call within 7 days with your name, email, mobile number, amount, date and payment reference.

## Processing
An approved refund is sent to the original payment method, usually within 7 to 10 working days. Bank timelines may differ.

## Contact
Phone: {phone}
Email: {email}
TXT;
}

function default_delivery(): string
{
    return <<<'TXT'
## Digital delivery only
All books sold on this website are e-books (PDF). Nothing is shipped by post or courier and there are no delivery charges.

## When you get your book
After your payment is confirmed, the download button appears on the order confirmation page. This is usually immediate. If your bank takes longer to confirm, refresh the page after a few minutes.

## Keep your link
Save the confirmation page link. You can open it again to download your book.

## Trouble downloading
Contact us with your name, mobile number and payment reference and we will help you.

## Contact
{name}, {address}
Phone: {phone}
Email: {email}
TXT;
}
