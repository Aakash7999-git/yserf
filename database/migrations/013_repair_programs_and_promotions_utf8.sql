-- Migration 013: Repair double/triple-encoded CP437/UTF-8 Hindi records in `programs` (8) and `pricing_promotions` (6)
-- Restored directly from canonical UTF-8 source `011_dynamic_pricing_system.sql`
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 1. All 8 Institutional Multi-Course Programs
UPDATE programs SET
  title_hi = 'डिजिटल उत्पादकता एवं कार्यालय लेखा कार्यक्रम',
  description_hi = 'कंप्यूटर आधारभूत ज्ञान, एमएस ऑफिस, एडवांस एक्सेल और टैली प्राइम जीएसटी का समेकित प्रशिक्षण कार्यक्रम।'
WHERE code = 'PRG-IT-PRO';

UPDATE programs SET
  title_hi = 'फुल स्टैक सॉफ्टवेयर, एआई एवं साइबर सुरक्षा कार्यक्रम',
  description_hi = 'पायथन, वेब डेवलपमेंट, फुल स्टैक, आर्टिफिशियल इंटेलिजेंस और साइबर सुरक्षा का उन्नत प्रोग्राम।'
WHERE code = 'PRG-DEV-FS';

UPDATE programs SET
  title_hi = 'क्रिएटिव डिज़ाइन, मल्टीमीडिया एवं डिजिटल ग्रोथ कार्यक्रम',
  description_hi = 'ग्राफिक डिज़ाइनिंग, फोटोशॉप, कोरलड्रॉ, वीडियो एडिटिंग और डिजिटल मार्केटिंग का व्यावहारिक बंडल।'
WHERE code = 'PRG-DES-PRO';

UPDATE programs SET
  title_hi = 'द्विभाषी शिक्षण एवं क्लासरूम एडटेक कार्यक्रम',
  description_hi = 'अंग्रेजी संवाद, प्राथमिक शिक्षा, बाल विकास और शैक्षिक तकनीक का समग्र शिक्षक प्रशिक्षण।'
WHERE code = 'PRG-EDU-PED';

UPDATE programs SET
  title_hi = 'शैक्षणिक अनुसंधान, सांख्यिकी एवं आईपीआर कार्यक्रम',
  description_hi = 'शोध पद्धति, अकादमिक लेखन, एसपीएसएस विश्लेषण, पायथन और शोध नैतिकता का एकीकृत कार्यक्रम।'
WHERE code = 'PRG-RES-SCH';

UPDATE programs SET
  title_hi = 'स्वावलंबी कौशल एवं सूक्ष्म उद्यम कार्यक्रम',
  description_hi = 'सिलाई, उद्यमिता विकास, मोबाइल रिपेयरिंग और स्वरोजगार प्रशिक्षण का रियायती व्यावसायिक कार्यक्रम।'
WHERE code = 'PRG-VOC-EMP';

UPDATE programs SET
  title_hi = 'निःशुल्क सामुदायिक स्वास्थ्य एवं जनकल्याण कार्यक्रम',
  description_hi = 'बाल अधिकार, स्वास्थ्य एवं स्वच्छता तथा पर्यावरण जागरूकता का पूर्णतः निःशुल्क सामुदायिक कार्यक्रम।'
WHERE code = 'PRG-NGO-COM';

UPDATE programs SET
  title_hi = 'संस्थागत संचालन एवं कार्यालय नेतृत्व कार्यक्रम',
  description_hi = 'कार्यालय प्रशासन, कंप्यूटरीकृत लेखा, एचआर और परियोजना प्रबंधन का व्यावसायिक प्रशिक्षण बंडल।'
WHERE code = 'PRG-OFC-MGT';

-- 2. All 6 Pricing Promotions & Scholarships (including ₹ symbol in RESEARCH300 title_en)
UPDATE pricing_promotions SET
  title_hi = 'मेधावी शैक्षणिक छात्रवृत्ति (20% छूट)'
WHERE code = 'MERIT20';

UPDATE pricing_promotions SET
  title_hi = 'महिला सशक्तिकरण रियायत (25% छूट)'
WHERE code = 'SHAKTI25';

UPDATE pricing_promotions SET
  title_hi = 'उ.प्र. ग्रामीण एवं जनजातीय सहायता (15% छूट)'
WHERE code = 'UPRURAL15';

UPDATE pricing_promotions SET
  title_hi = 'सत्र 2026-27 टेक अर्ली-बर्ड (10% छूट)'
WHERE code = 'EARLYTECH10';

UPDATE pricing_promotions SET
  title_en = 'Research Scholar Grant (₹300 Flat Off)',
  title_hi = 'शोधार्थी अनुदान (₹300 की सीधी छूट)'
WHERE code = 'RESEARCH300';

UPDATE pricing_promotions SET
  title_hi = 'प्रोग्राम बंडल अतिरिक्त छूट (5%)'
WHERE code = 'BUNDLEEXTRA5';
