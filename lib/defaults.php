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
        'logo_full' => 'assets/logo.png',
        'phone' => '+91 6371490862',
        'email' => 'info@sumitrafoundation.online',
        'address' => 'Jajpur, Odisha, India',
        'facebook' => '',
        'instagram' => '',
        'youtube' => '',
        'contact_on' => '0',

        'topbar' => 'Together for education, food and dignity in Jajpur, Odisha',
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

        'seo_title' => 'Sumitra Foundation | Educate, Empower, Elevate',
        'seo_description' => 'Sumitra Foundation, Jajpur, Odisha. Support education, food, women empowerment and elder care.',

        'privacy_policy' => default_privacy(),
        'terms_policy' => default_terms(),
        'refund_policy' => default_refund(),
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
{name} ("we", "us") respects your privacy. This policy explains what we collect on this website and how we use it.

## Information we collect
- Your name, mobile number, email and message when you donate or contact us.
- Donation details such as amount, purpose, date and payment reference.
- Technical data such as IP address, browser type, pages visited and cookies.

## Payments
Online payments are processed by third-party payment gateways such as Razorpay or Cashfree. We do not collect or store your card, UPI PIN or net banking details. The gateway's own privacy policy applies to the payment.

## Cookies, Meta Pixel and Conversions API
We use Meta Pixel and Meta Conversions API to measure and improve our campaigns. Events such as page views, donation starts, completed donations and enquiries may be shared with Meta, together with technical data and, in hashed form, your phone number, email and name. You can control ads in your Facebook or Instagram ad settings and block cookies in your browser.

## How we use information
- To process donations and send acknowledgements.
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

## Use of the website
Please use this website only for lawful purposes. Content and logo belong to {name} unless stated otherwise. Some photographs are illustrative.

## Donations
- Donations are voluntary.
- Funds are used for the charitable activities of {name}. When a specific cause is chosen we try to use the funds for it, and may use any surplus for similar work.
- Please give correct contact details so we can acknowledge your donation.

## Tax benefit
Tax exemption applies only if a valid certificate is stated on your donation receipt.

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
## Donations
Donations made to {name} are voluntary and are generally not refundable.

## Wrong or duplicate payment
If money was deducted twice, or you entered a wrong amount by mistake, contact us within 7 days with your name, mobile number, amount, date and payment reference.

## Processing
After verification, an approved refund is sent to the original payment method, usually within 7 to 10 working days. Bank timelines may differ.

## Failed payments
If a payment failed but money was deducted, your bank or payment gateway normally returns it automatically.

## Contact
Phone: {phone}
Email: {email}
{address}
TXT;
}
