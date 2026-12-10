<?php

$currentPage = basename($_SERVER['PHP_SELF']);

/*
 |--------------------------------------------------
 | PAGE SEO (STATIC PAGES)
 |--------------------------------------------------
*/

$seoData = [

    "index.php" => [
        "title" => "Aman Hospital – Multispeciality Hospital in Tagore Garden, New Delhi",
        "description" => "Aman Hospital is a trusted multispeciality hospital in Tagore Garden, New Delhi offering Laparoscopic Surgery, General Surgery, Gynecology & Obstetrics, Laser Proctology, and 24/7 Emergency Care.",
        "keywords" => "Aman Hospital, multispeciality hospital Tagore Garden, laparoscopic surgery Delhi, general surgery, gynecology, maternity care",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "about-us.php" => [
        "title" => "About Aman Hospital | Multispeciality Hospital in New Delhi",
        "description" => "Learn about Aman Hospital, a multispeciality hospital in Tagore Garden, New Delhi led by Dr. Anshu Mathur and Dr. Lakshay Rana, offering advanced surgical, medical, and maternity care.",
        "keywords" => "about Aman Hospital, multispeciality hospital Delhi, Dr. Anshu Mathur, Dr. Lakshay Rana",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "doctors.php" => [
        "title" => "Our Doctors | Aman Hospital Multispeciality Hospital",
        "description" => "Meet our experienced specialists at Aman Hospital: Dr. Anshu Mathur (Gynecology & Obstetrics) and Dr. Lakshay Rana (Laparoscopic & General Surgery).",
        "keywords" => "Aman Hospital doctors, Dr. Anshu Mathur, Dr. Lakshay Rana, Tagore Garden specialists",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "all-services.php" => [
        "title" => "Our Services | Aman Hospital Multispeciality Hospital",
        "description" => "Explore multispeciality treatments at Aman Hospital including Laparoscopic Surgery, Gall Stones Treatment, Hernia Surgery, Laser Piles Treatment, Gynecology, and Maternity Care.",
        "keywords" => "multispeciality hospital services, laparoscopic surgery, hernia surgery, gall stones, gynecology",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "international-patients.php" => [
        "title" => "International Patients | Aman Hospital Multispeciality Hospital",
        "description" => "International patient services at Aman Hospital in New Delhi including Medical Visa invitation letters, FRRO registration guidance, and dedicated patient coordination.",
        "keywords" => "international patients Aman Hospital, medical visa India, FRRO registration Delhi, medical tourism New Delhi",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "laparoscopic-surgery.php" => [
        "title" => "Laparoscopic (Keyhole) Surgery | Aman Hospital",
        "description" => "Advanced minimally invasive laparoscopic (keyhole) surgery at Aman Hospital for faster recovery, minimal pain, and shorter hospital stays.",
        "keywords" => "laparoscopic surgery, keyhole surgery, minimally invasive surgery Delhi",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "gall-stones-treatment.php" => [
        "title" => "Gall Stones Treatment | Aman Hospital",
        "description" => "Safe and advanced laparoscopic gall stones treatment at Aman Hospital, Tagore Garden, New Delhi.",
        "keywords" => "gall stones treatment, gallbladder surgery, laparoscopic cholecystectomy",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "hernia-surgery.php" => [
        "title" => "Hernia Surgery | Aman Hospital",
        "description" => "Effective laparoscopic and open hernia repair surgery at Aman Hospital focused on long-term relief and quick recovery.",
        "keywords" => "hernia surgery, laparoscopic hernia repair, general surgery Delhi",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "laser-treatment-for-piles.php" => [
        "title" => "Laser Treatment for Piles | Aman Hospital",
        "description" => "Modern painless laser treatment for piles at Aman Hospital offering quick relief, minimal bleeding, and faster healing.",
        "keywords" => "laser treatment for piles, laser proctology, piles surgery Delhi",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "uterus-removal-hysterectomy.php" => [
        "title" => "Uterus Removal (Hysterectomy) | Aman Hospital",
        "description" => "Safe laparoscopic and abdominal hysterectomy procedures at Aman Hospital with experienced surgical care.",
        "keywords" => "uterus removal, hysterectomy, laparoscopic hysterectomy Delhi",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "gynecology-services.php" => [
        "title" => "Gynecology Services | Aman Hospital",
        "description" => "Comprehensive gynecological care at Aman Hospital for women's health, hormonal disorders, PCOS, and minimally invasive procedures.",
        "keywords" => "gynecology services, women health, gynecologist Tagore Garden",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "obstetrics-maternity-care.php" => [
        "title" => "Obstetrics & Maternity Care | Aman Hospital",
        "description" => "Complete obstetrics and maternity care at Aman Hospital from prenatal checkups to safe delivery and postnatal support.",
        "keywords" => "obstetrics, maternity care, pregnancy care Delhi",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "normal-delivery.php" => [
        "title" => "Normal Delivery | Aman Hospital",
        "description" => "Safe and natural childbirth at Aman Hospital with continuous monitoring and experienced medical supervision.",
        "keywords" => "normal delivery, natural childbirth, maternity hospital Delhi",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "painless-delivery.php" => [
        "title" => "Painless Delivery | Aman Hospital",
        "description" => "Comfortable painless delivery with advanced epidural pain management at Aman Hospital.",
        "keywords" => "painless delivery, epidural delivery, maternity hospital",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "cesarean-delivery.php" => [
        "title" => "Cesarean Delivery (C-Section) | Aman Hospital",
        "description" => "Planned and emergency C-section deliveries performed in modern operation theatres at Aman Hospital.",
        "keywords" => "cesarean delivery, c-section, maternity care Delhi",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "high-risk-pregnancy-care.php" => [
        "title" => "High-Risk Pregnancy Care | Aman Hospital",
        "description" => "Specialized monitoring and medical care for high-risk pregnancies at Aman Hospital.",
        "keywords" => "high-risk pregnancy, obstetrics care, maternal care",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "image-gallery.php" => [
        "title" => "Image Gallery | Aman Hospital Multispeciality Hospital",
        "description" => "View our image gallery showcasing Aman Hospital facilities, operation theatres, patient care, and medical team.",
        "keywords" => "Aman Hospital gallery, hospital facilities, Tagore Garden",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "contact-us.php" => [
        "title" => "Contact Aman Hospital | Multispeciality Hospital, New Delhi",
        "description" => "Contact Aman Hospital in Tagore Garden, New Delhi to book appointments, consult our specialists, or reach 24/7 emergency care.",
        "keywords" => "contact Aman Hospital, book appointment, Tagore Garden hospital",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    "thankyou.php" => [
        "title" => "Thank You | Aman Hospital",
        "description" => "Thank you for contacting Aman Hospital. Our team will get in touch with you shortly.",
        "keywords" => "thank you Aman Hospital, appointment confirmation",
        "canonical" => "",
        "robots" => "noindex, nofollow"
    ],

    "404-error.php" => [
        "title" => "Page Not Found | Aman Hospital",
        "description" => "The page you are looking for could not be found. Explore Aman Hospital's multispeciality services.",
        "keywords" => "404 error, page not found",
        "canonical" => "",
        "robots" => "noindex, nofollow"
    ],
];

/*
 |--------------------------------------------------
 | DEFAULT META
 |--------------------------------------------------
*/

$defaultMeta = [
    "title" => "Aman Hospital – Multispeciality Hospital in Tagore Garden, New Delhi",
    "description" => "Aman Hospital is a trusted multispeciality hospital providing advanced surgical, medical, gynecological, and emergency healthcare.",
    "keywords" => "Aman Hospital, multispeciality hospital, laparoscopic surgery, Tagore Garden Delhi",
    "canonical" => "",
    "robots" => "index, follow"
];

/*
 |--------------------------------------------------
 | META SELECTOR
 |--------------------------------------------------
*/

$pageMeta = $seoData[$currentPage] ?? $defaultMeta;

?>
