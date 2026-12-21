-- Migration 012: Complete Hindi localization for courses (73), departments (13), institutions (5), and events (3)
SET NAMES utf8mb4;

-- =========================================================================
-- 1. ALL 73 COURSES: Natural Hindi titles & domain-accurate descriptions
-- =========================================================================
UPDATE courses SET
  title_hi = 'बुनियादी कंप्यूटर प्रमाणपत्र पाठ्यक्रम',
  description_hi = 'कंप्यूटर संचालन, फ़ाइल प्रबंधन, इंटरनेट सुरक्षा और डिजिटल दस्तावेज़ीकरण का व्यावहारिक प्रशिक्षण।'
WHERE code = 'CRS-1-01';

UPDATE courses SET
  title_hi = 'उन्नत कंप्यूटर अनुप्रयोग (एडीसीए)',
  description_hi = 'कार्यालय स्वचालन, डेटाबेस प्रबंधन, इंटरनेट उपकरण और व्यावसायिक अनुप्रयोगों का समग्र अभ्यास।'
WHERE code = 'CRS-1-02';

UPDATE courses SET
  title_hi = 'सी.सी.सी. परीक्षा तैयारी पाठ्यक्रम',
  description_hi = 'डिजिटल साक्षरता, ई-गवर्नेंस सेवाओं, लिब्रेऑफ़िस/एमएस ऑफ़िस और डिजिटल वित्तीय उपकरणों की परीक्षा-उन्मुख तैयारी।'
WHERE code = 'CRS-1-03';

UPDATE courses SET
  title_hi = 'एमएस ऑफ़िस (वर्ड, एक्सेल, पॉवरपॉइंट)',
  description_hi = 'दस्तावेज़ निर्माण, स्प्रेडशीट गणना, चार्टिंग और प्रभावी प्रस्तुति डिज़ाइन का व्यावहारिक प्रशिक्षण।'
WHERE code = 'CRS-1-04';

UPDATE courses SET
  title_hi = 'उन्नत एक्सेल एवं डेटा विश्लेषण',
  description_hi = 'पिवट टेबल, डैशबोर्ड निर्माण, उन्नत फ़ॉर्मूला और डेटा रिपोर्टिंग तकनीकों का गहन प्रशिक्षण।'
WHERE code = 'CRS-1-05';

UPDATE courses SET
  title_hi = 'टैली प्राइम एवं जीएसटी लेखांकन',
  description_hi = 'कंप्यूटरीकृत बहीखाता, वाउचर प्रविष्टि, इनवॉइसिंग, इन्वेंट्री और जीएसटी रिटर्न दाखिल करने का प्रशिक्षण।'
WHERE code = 'CRS-1-06';

UPDATE courses SET
  title_hi = 'कंप्यूटर टाइपिंग (हिन्दी एवं अंग्रेज़ी)',
  description_hi = 'मंगल/इनस्क्रिप्ट और कृतिदेव हिन्दी तथा अंग्रेज़ी टच टाइपिंग गति व शुद्धता विकास प्रशिक्षण।'
WHERE code = 'CRS-1-07';

UPDATE courses SET
  title_hi = 'डेस्कटॉप पब्लिशिंग (डीटीपी)',
  description_hi = 'पुस्तक, पत्रिका, ब्रोशर, बहुभाषी टाइपसेटिंग और प्रिंट-रेडी लेआउट तैयार करने का व्यावसायिक कौशल।'
WHERE code = 'CRS-1-08';

UPDATE courses SET
  title_hi = 'पायथन प्रोग्रामिंग',
  description_hi = 'तर्क निर्माण, डेटा संरचनाएँ, फ़ाइल हैंडलिंग, ऑटोमेशन और प्रोजेक्ट विकास के साथ पायथन प्रशिक्षण।'
WHERE code = 'CRS-2-01';

UPDATE courses SET
  title_hi = 'सी एवं सी++ प्रोग्रामिंग',
  description_hi = 'प्रोग्रामिंग की नींव, पॉइंटर्स, मेमोरी प्रबंधन और ऑब्जेक्ट-ओरिएंटेड सॉफ़्टवेयर डिज़ाइन का अभ्यास।'
WHERE code = 'CRS-2-02';

UPDATE courses SET
  title_hi = 'जावा प्रोग्रामिंग',
  description_hi = 'कोर जावा, ऑब्जेक्ट-ओरिएंटेड आर्किटेक्चर, एक्सेप्शन हैंडलिंग और डेटाबेस कनेक्टिविटी आधारित प्रोजेक्ट्स।'
WHERE code = 'CRS-2-03';

UPDATE courses SET
  title_hi = 'वेब विकास (HTML, CSS, JavaScript)',
  description_hi = 'रिस्पॉन्सिव वेबसाइट निर्माण, आधुनिक लेआउट, इंटरैक्टिव जावास्क्रिप्ट और फ्रंटएंड विकास कौशल।'
WHERE code = 'CRS-2-04';

UPDATE courses SET
  title_hi = 'फुल स्टैक वेब डेवलपमेंट',
  description_hi = 'फ्रंटएंड यूज़र इंटरफ़ेस से लेकर बैकएंड एपीआई, डेटाबेस और लाइव परिनियोजन तक संपूर्ण प्रशिक्षण।'
WHERE code = 'CRS-2-05';

UPDATE courses SET
  title_hi = 'कृत्रिम बुद्धिमत्ता (AI)',
  description_hi = 'एआई सिद्धांतों, समस्या-समाधान मॉडल, बुद्धिमान अनुप्रयोगों और नैतिक डिजिटल प्रणालियों का प्रशिक्षण।'
WHERE code = 'CRS-2-06';

UPDATE courses SET
  title_hi = 'मशीन लर्निंग (ML)',
  description_hi = 'सुपरवाइज़्ड व अनसुपरवाइज़्ड एल्गोरिदम, मॉडल मूल्यांकन और वास्तविक डेटासेट पर पूर्वानुमान विश्लेषण।'
WHERE code = 'CRS-2-07';

UPDATE courses SET
  title_hi = 'डेटा साइंस एवं एनालिटिक्स',
  description_hi = 'डेटा सफ़ाई, सांख्यिकीय अन्वेषण, विज़ुअलाइज़ेशन और निर्णय-सहायक डेटा मॉडलिंग का प्रशिक्षण।'
WHERE code = 'CRS-2-08';

UPDATE courses SET
  title_hi = 'साइबर सुरक्षा (Cyber Security)',
  description_hi = 'नेटवर्क सुरक्षा, जोखिम आकलन, सुरक्षित प्रमाणीकरण और डिजिटल प्रणाली संरक्षण का व्यावहारिक ज्ञान।'
WHERE code = 'CRS-2-09';

UPDATE courses SET
  title_hi = 'ग्राफ़िक डिज़ाइनिंग',
  description_hi = 'विज़ुअल पहचान, लोगो, पोस्टर, टाइपोग्राफी और डिजिटल प्रकाशन डिज़ाइन के व्यावहारिक प्रोजेक्ट्स।'
WHERE code = 'CRS-3-01';

UPDATE courses SET
  title_hi = 'एडोब फ़ोटोशॉप (Adobe Photoshop)',
  description_hi = 'फोटो रीटचिंग, रंग सुधार, लेयर कंपोज़िटिंग और प्रचार ग्राफ़िक्स निर्माण का गहन अभ्यास।'
WHERE code = 'CRS-3-02';

UPDATE courses SET
  title_hi = 'कोरलड्रॉ (CorelDRAW)',
  description_hi = 'वेक्टर इलस्ट्रेशन, प्रिंट मीडिया लेआउट, साइनेज, ब्रोशर और पैकेजिंग डिज़ाइन प्रशिक्षण।'
WHERE code = 'CRS-3-03';

UPDATE courses SET
  title_hi = 'वीडियो संपादन (Video Editing)',
  description_hi = 'शैक्षणिक एवं मीडिया वीडियो के लिए टाइमलाइन एडिटिंग, ऑडियो सिंक, मोशन टाइटल और निर्यात कौशल।'
WHERE code = 'CRS-3-04';

UPDATE courses SET
  title_hi = 'डिजिटल मार्केटिंग',
  description_hi = 'सर्च इंजन ऑप्टिमाइज़ेशन (SEO), डिजिटल अभियान, सामग्री रणनीति और विश्लेषण उपकरणों का प्रशिक्षण।'
WHERE code = 'CRS-3-05';

UPDATE courses SET
  title_hi = 'सोशल मीडिया प्रबंधन',
  description_hi = 'संस्थागत संचार, सामग्री कैलेंडर, समुदाय जुड़ाव और डिजिटल पहुँच बढ़ाने की रणनीतियाँ।'
WHERE code = 'CRS-3-06';

UPDATE courses SET
  title_hi = 'कैनवा डिज़ाइनिंग',
  description_hi = 'तेज़ एवं आकर्षक पोस्टर, प्रस्तुतियाँ, इन्फ़ोग्राफ़िक्स और डिजिटल संचार सामग्री तैयार करने का कौशल।'
WHERE code = 'CRS-3-07';

UPDATE courses SET
  title_hi = 'एआई टूल्स एवं प्रॉम्प्ट इंजीनियरिंग',
  description_hi = 'शिक्षा, शोध और कार्यालय उत्पादकता बढ़ाने के लिए प्रभावी एआई प्रॉम्प्टिंग और कार्यप्रवाह स्वचालन।'
WHERE code = 'CRS-3-08';

UPDATE courses SET
  title_hi = 'वेबसाइट डिज़ाइनिंग',
  description_hi = 'यूज़र एक्सपीरियंस (UX), वायरफ़्रेमिंग, आधुनिक वेब इंटरफ़ेस और मोबाइल-अनुकूल पेज डिज़ाइन।'
WHERE code = 'CRS-3-09';

UPDATE courses SET
  title_hi = 'अंग्रेज़ी संभाषण प्रमाणपत्र पाठ्यक्रम',
  description_hi = 'दैनिक व शैक्षणिक संवाद, व्याकरण, शब्दावली और आत्मविश्वासपूर्ण उच्चारण विकास कार्यक्रम।'
WHERE code = 'CRS-4-01';

UPDATE courses SET
  title_hi = 'स्पोकन इंग्लिश प्रशिक्षण',
  description_hi = 'साक्षात्कार, कक्षा शिक्षण और कार्यस्थल संवाद के लिए धाराप्रवाह अंग्रेज़ी बोलने का अभ्यास।'
WHERE code = 'CRS-4-02';

UPDATE courses SET
  title_hi = 'बुनियादी गणित (Basic Mathematics)',
  description_hi = 'अंकगणित, तार्किक गणना, प्रतिशत, अनुपात और प्रतियोगी तथा शैक्षणिक आधार सुदृढ़ करने वाला पाठ्यक्रम।'
WHERE code = 'CRS-4-03';

UPDATE courses SET
  title_hi = 'प्राथमिक शिक्षा आधार पाठ्यक्रम',
  description_hi = 'बुनियादी साक्षरता, संख्यात्मक कौशल, बाल-केंद्रित शिक्षण विधियाँ और विद्यालयी शिक्षा सुदृढ़ीकरण।'
WHERE code = 'CRS-4-04';

UPDATE courses SET
  title_hi = 'बाल विकास एवं शिक्षण अधिगम',
  description_hi = 'प्रारंभिक बाल्यावस्था मनोविज्ञान, सीखने के चरण और समावेशी कक्षा वातावरण निर्माण का अध्ययन।'
WHERE code = 'CRS-4-05';

UPDATE courses SET
  title_hi = 'शिक्षण कौशल विकास कार्यक्रम',
  description_hi = 'पाठ योजना निर्माण, प्रभावी कक्षा प्रस्तुति, मूल्यांकन तकनीक और विद्यार्थी सहभागिता कौशल।'
WHERE code = 'CRS-4-06';

UPDATE courses SET
  title_hi = 'कक्षा प्रबंधन प्रशिक्षण',
  description_hi = 'सकारात्मक अनुशासन, समय प्रबंधन, गतिविधि-आधारित शिक्षण और सहभागी कक्षा संचालन रणनीतियाँ।'
WHERE code = 'CRS-4-07';

UPDATE courses SET
  title_hi = 'शैक्षणिक प्रौद्योगिकी (EdTech)',
  description_hi = 'स्मार्ट कक्षा उपकरण, डिजिटल सामग्री निर्माण, ऑनलाइन मूल्यांकन और मिश्रित शिक्षण विधियाँ।'
WHERE code = 'CRS-4-08';

UPDATE courses SET
  title_hi = 'सामान्य विज्ञान एवं सामान्य ज्ञान',
  description_hi = 'दैनिक विज्ञान, भारतीय संविधान, भूगोल, समसामयिकी और तार्किक समझ का आधारभूत पाठ्यक्रम।'
WHERE code = 'CRS-4-09';

UPDATE courses SET
  title_hi = 'सिलाई एवं फ़ैशन डिज़ाइनिंग',
  description_hi = 'माप लेना, ड्राफ़्टिंग, कटिंग, आधुनिक परिधान सिलाई और स्वरोज़गार हेतु बुटीक संचालन प्रशिक्षण।'
WHERE code = 'CRS-5-01';

UPDATE courses SET
  title_hi = 'ब्यूटीशियन एवं वेलनेस प्रशिक्षण',
  description_hi = 'त्वचा एवं केश देखभाल, स्वच्छता मानक, मेकअप तकनीक और स्थानीय उद्यम स्थापना मार्गदर्शन।'
WHERE code = 'CRS-5-02';

UPDATE courses SET
  title_hi = 'उद्यमिता विकास कार्यक्रम',
  description_hi = 'व्यवसाय योजना निर्माण, लागत गणना, बाज़ार पहचान और सूक्ष्म उद्यम प्रबंधन कौशल।'
WHERE code = 'CRS-5-03';

UPDATE courses SET
  title_hi = 'मोबाइल रिपेयरिंग प्रशिक्षण',
  description_hi = 'स्मार्टफ़ोन हार्डवेयर जांच, टूल संचालन, फ़ॉल्ट निवारण और सॉफ़्टवेयर रखरखाव कौशल।'
WHERE code = 'CRS-5-04';

UPDATE courses SET
  title_hi = 'इलेक्ट्रिकल प्रशिक्षण',
  description_hi = 'घरेलू वायरिंग, सुरक्षा उपकरण, लोड गणना, मोटर रखरखाव और विद्युत दोष निवारण।'
WHERE code = 'CRS-5-05';

UPDATE courses SET
  title_hi = 'प्लंबिंग कौशल प्रशिक्षण',
  description_hi = 'पाइप फिटिंग, जल आपूर्ति प्रणाली, स्वच्छता फिटिंग और जल संरक्षण आधारित मरम्मत कार्य।'
WHERE code = 'CRS-5-06';

UPDATE courses SET
  title_hi = 'खाद्य प्रसंस्करण प्रशिक्षण',
  description_hi = 'सुरक्षित खाद्य संरक्षण, पैकेजिंग मानक, स्वच्छता नियम और ग्रामीण मूल्य संवर्धित उत्पाद निर्माण।'
WHERE code = 'CRS-5-07';

UPDATE courses SET
  title_hi = 'हस्तशिल्प एवं पारंपरिक कला प्रशिक्षण',
  description_hi = 'स्थानीय शिल्प उत्पादन, उत्पाद परिष्करण, गुणवत्ता मानक और स्व-सहायता समूह विपणन कौशल।'
WHERE code = 'CRS-5-08';

UPDATE courses SET
  title_hi = 'स्वरोज़गार एवं आजीविका प्रशिक्षण',
  description_hi = 'स्थानीय संसाधनों पर आधारित आजीविका मॉडल, वित्तीय अनुशासन और लघु व्यवसाय संचालन मार्गदर्शन।'
WHERE code = 'CRS-5-09';

UPDATE courses SET
  title_hi = 'अनुसंधान पद्धति (Research Methodology)',
  description_hi = 'शोध प्रश्न निर्धारण, परिकल्पना निर्माण, शोध डिज़ाइन और वैज्ञानिक विश्लेषण पद्धतियों का प्रशिक्षण।'
WHERE code = 'CRS-6-01';

UPDATE courses SET
  title_hi = 'शैक्षणिक लेखन (Academic Writing)',
  description_hi = 'स्पष्ट, तार्किक एवं प्रामाणिक शोध लेख, रिपोर्ट, निबंध और संपादकीय प्रारूपण कौशल।'
WHERE code = 'CRS-6-02';

UPDATE courses SET
  title_hi = 'शोध पत्र लेखन एवं प्रकाशन',
  description_hi = 'पीयर-रिव्यू जर्नल मानकों के अनुरूप पांडुलिपि तैयारी, सार लेखन और प्रकाशन प्रक्रिया।'
WHERE code = 'CRS-6-03';

UPDATE courses SET
  title_hi = 'साहित्य समीक्षा (Literature Review)',
  description_hi = 'शोध अंतराल की पहचान, शैक्षणिक डेटाबेस खोज और व्यवस्थित साहित्य संश्लेषण तकनीक।'
WHERE code = 'CRS-6-04';

UPDATE courses SET
  title_hi = 'सांख्यिकीय विश्लेषण (SPSS)',
  description_hi = 'SPSS के माध्यम से डेटा प्रविष्टि, परिकल्पना परीक्षण, सहसंबंध, प्रतिगमन और परिणाम व्याख्या।'
WHERE code = 'CRS-6-05';

UPDATE courses SET
  title_hi = 'अनुसंधान के लिए पायथन',
  description_hi = 'वैज्ञानिक डेटा विश्लेषण, विज़ुअलाइज़ेशन, सर्वे डेटा प्रोसेसिंग और शोध स्वचालन के लिए पायथन।'
WHERE code = 'CRS-6-06';

UPDATE courses SET
  title_hi = 'डेटा संग्रह एवं क्षेत्र विश्लेषण',
  description_hi = 'प्रश्नावली निर्माण, क्षेत्र सर्वेक्षण पद्धति, सैंपलिंग तकनीक और विश्वसनीय डेटा संकलन।'
WHERE code = 'CRS-6-07';

UPDATE courses SET
  title_hi = 'संदर्भ प्रबंधन (Mendeley, Zotero)',
  description_hi = 'APA/MLA/IEEE उद्धरण शैलियों, ग्रंथसूची निर्माण और डिजिटल संदर्भ लाइब्रेरी प्रबंधन का अभ्यास।'
WHERE code = 'CRS-6-08';

UPDATE courses SET
  title_hi = 'बौद्धिक संपदा अधिकार (IPR)',
  description_hi = 'पेटेंट, कॉपीराइट, ट्रेडमार्क, नवाचार संरक्षण और शैक्षणिक तकनीकी हस्तांतरण का ज्ञान।'
WHERE code = 'CRS-6-09';

UPDATE courses SET
  title_hi = 'अनुसंधान एवं प्रकाशन नैतिकता',
  description_hi = 'साहित्यिक चोरी रोकथाम, डेटा अखंडता, सह-लेखन मानदंड और नैतिक समीक्षा दिशानिर्देश।'
WHERE code = 'CRS-6-10';

UPDATE courses SET
  title_hi = 'महिला सशक्तिकरण प्रशिक्षण',
  description_hi = 'नेतृत्व क्षमता, विधिक जागरूकता, आत्मनिर्भर कौशल और सामुदायिक सहभागिता सशक्तिकरण।'
WHERE code = 'CRS-7-01';

UPDATE courses SET
  title_hi = 'बाल अधिकार एवं संरक्षण जागरूकता',
  description_hi = 'बाल शिक्षा अधिकार, पोषण, सुरक्षा कानून और समुदाय-आधारित बाल कल्याण संवेदनशीलता।'
WHERE code = 'CRS-7-02';

UPDATE courses SET
  title_hi = 'ग्रामीण विकास प्रशिक्षण',
  description_hi = 'ग्रामीण आजीविका योजनाएँ, पंचायत समन्वय, संसाधन मानचित्रण और सतत ग्राम विकास मॉडल।'
WHERE code = 'CRS-7-03';

UPDATE courses SET
  title_hi = 'स्वास्थ्य एवं स्वच्छता जागरूकता',
  description_hi = 'निवारक स्वास्थ्य देखभाल, मातृ-शिशु स्वच्छता, पोषण और सामुदायिक स्वास्थ्य शिविर समन्वय।'
WHERE code = 'CRS-7-04';

UPDATE courses SET
  title_hi = 'पर्यावरण संरक्षण एवं जागरूकता',
  description_hi = 'वृक्षारोपण, जल संरक्षण, प्लास्टिक-मुक्त पहल और जलवायु-संवेदनशील सामुदायिक आचरण।'
WHERE code = 'CRS-7-05';

UPDATE courses SET
  title_hi = 'आपदा प्रबंधन एवं सुरक्षा जागरूकता',
  description_hi = 'प्राथमिक उपचार, बाढ़/अग्नि सुरक्षा तैयारी, आपातकालीन प्रतिक्रिया और सामुदायिक सहनशीलता।'
WHERE code = 'CRS-7-06';

UPDATE courses SET
  title_hi = 'वित्तीय साक्षरता प्रशिक्षण',
  description_hi = 'बचत, बैंकिंग सेवाएँ, डिजिटल भुगतान सुरक्षा, बजट निर्माण और सरकारी कल्याण योजनाओं का लाभ।'
WHERE code = 'CRS-7-07';

UPDATE courses SET
  title_hi = 'स्व-सहायता समूह (SHG) प्रशिक्षण',
  description_hi = 'समूह गठन, बहीखाता लेखन, सूक्ष्म ऋण प्रबंधन और सामूहिक ग्रामीण उद्यम संचालन।'
WHERE code = 'CRS-7-08';

UPDATE courses SET
  title_hi = 'एनजीओ प्रबंधन एवं नेतृत्व',
  description_hi = 'परियोजना प्रस्ताव लेखन, अनुपालन (12AB/80G/CSR), प्रभाव मूल्यांकन और पारदर्शी प्रशासन।'
WHERE code = 'CRS-7-09';

UPDATE courses SET
  title_hi = 'सामाजिक उद्यमिता प्रशिक्षण',
  description_hi = 'सामाजिक समस्याओं के टिकाऊ आर्थिक समाधान, सामुदायिक नवाचार और प्रभाव-आधारित मॉडल निर्माण।'
WHERE code = 'CRS-7-10';

UPDATE courses SET
  title_hi = 'कार्यालय प्रशासन (Office Administration)',
  description_hi = 'दस्तावेज़ प्रबंधन, पत्र व्यवहार, बैठक समन्वय, अभिलेख संरक्षण और पेशेवर कार्यालय संचालन।'
WHERE code = 'CRS-8-01';

UPDATE courses SET
  title_hi = 'कंप्यूटरीकृत लेखांकन',
  description_hi = 'डिजिटल बहीखाता, खाता-बही, कर अनुपालन, बैंक समाधान और वित्तीय विवरण तैयारी।'
WHERE code = 'CRS-8-02';

UPDATE courses SET
  title_hi = 'मानव संसाधन (HR) प्रबंधन',
  description_hi = 'भर्ती प्रक्रिया, उपस्थिति व वेतन अभिलेख, प्रशिक्षण समन्वय और कार्यस्थल नीतियों का अध्ययन।'
WHERE code = 'CRS-8-03';

UPDATE courses SET
  title_hi = 'परियोजना प्रबंधन (Project Management)',
  description_hi = 'परियोजना योजना, समय-सीमा निर्धारण, संसाधन आवंटन, जोखिम नियंत्रण और प्रगति रिपोर्टिंग।'
WHERE code = 'CRS-8-04';

UPDATE courses SET
  title_hi = 'एनजीओ संचालन एवं प्रबंधन',
  description_hi = 'गैर-लाभकारी संस्थाओं के कार्यक्रम संचालन, स्वयंसेवक समन्वय और दाता रिपोर्टिंग प्रणाली।'
WHERE code = 'CRS-8-05';

UPDATE courses SET
  title_hi = 'कार्यालय हेतु उन्नत एक्सेल',
  description_hi = 'व्यावसायिक रिपोर्टिंग, स्वचालित शीट्स, डैशबोर्ड और प्रशासनिक डेटा प्रबंधन कौशल।'
WHERE code = 'CRS-8-06';

UPDATE courses SET
  title_hi = 'डेटा एंट्री ऑपरेटर प्रशिक्षण',
  description_hi = 'तेज़ एवं सटीक डेटा प्रविष्टि, स्प्रेडशीट सत्यापन, फ़ॉर्म डिजिटलीकरण और ई-ऑफ़िस दक्षता।'
WHERE code = 'CRS-8-07';

UPDATE courses SET
  title_hi = 'संचार एवं व्यक्तित्व विकास',
  description_hi = 'प्रभावी प्रस्तुति, समूह चर्चा, कार्यस्थल शिष्टाचार, आत्मविश्वास और साक्षात्कार कौशल।'
WHERE code = 'CRS-8-08';

UPDATE courses SET
  title_hi = 'नेतृत्व क्षमता विकास कार्यक्रम',
  description_hi = 'टीम प्रबंधन, निर्णय क्षमता, नैतिक नेतृत्व और संस्थागत समन्वय कौशल विकास।'
WHERE code = 'CRS-8-09';

-- =========================================================================
-- 2. ALL 13 DEPARTMENTS: Complete Hindi summaries
-- =========================================================================
UPDATE departments SET summary_hi = 'सुलभ शैक्षणिक कार्यक्रम, शिक्षक प्रशिक्षण, सेतु विद्यालयी शिक्षा और क्यूआर-सत्यापित विद्यार्थी प्रमाणपत्र।' WHERE code = 'DEPT-01';
UPDATE departments SET summary_hi = 'मुक्त-पहुँच अकादमिक जर्नल, शोध प्रबंध संग्रह, अध्याय 54 प्रयोगशालाएँ, डीओआई इंडेक्सिंग, एफडीपी और सम्मेलन।' WHERE code = 'DEPT-02';
UPDATE departments SET summary_hi = 'रोज़गार-उन्मुख व्यावसायिक प्रशिक्षण — सिलाई, ब्यूटीशियन, मोबाइल रिपेयरिंग, इलेक्ट्रिकल, प्लंबिंग एवं हस्तशिल्प।' WHERE code = 'DEPT-03';
UPDATE departments SET summary_hi = 'महिला सशक्तिकरण प्रशिक्षण, बाल अधिकार जागरूकता, मातृ एवं शिशु पोषण तथा स्व-सहायता समूह (SHG) सहयोग।' WHERE code = 'DEPT-04';
UPDATE departments SET summary_hi = 'निवारक स्वास्थ्य शिविर, योग एवं ध्यान कल्याण, स्वास्थ्य-स्वच्छता जागरूकता और स्वास्थ्य अनुसंधान।' WHERE code = 'DEPT-05';
UPDATE departments SET summary_hi = 'सामुदायिक भोजन वितरण अभियान, शीतकालीन वस्त्र एवं कंबल बैंक तथा ज़रूरतमंद परिवारों को राशन सहायता।' WHERE code = 'DEPT-06';
UPDATE departments SET summary_hi = 'वृक्षारोपण अभियान, जल संरक्षण केंद्र, पर्यावरण जागरूकता और जलवायु-अनुकूल सामुदायिक अभ्यास।' WHERE code = 'DEPT-07';
UPDATE departments SET summary_hi = 'किसान प्रशिक्षण, जैविक खेती, मृदा परीक्षण प्रयोगशालाएँ, ग्राम संसाधन केंद्र और स्मार्ट ग्राम विकास।' WHERE code = 'DEPT-08';
UPDATE departments SET summary_hi = 'जनजातीय समुदायों के लिए शिक्षा तक समान पहुँच, सांस्कृतिक संरक्षण, स्वास्थ्य सेवाएँ और आजीविका जुड़ाव।' WHERE code = 'DEPT-09';
UPDATE departments SET summary_hi = 'इन्क्यूबेशन एवं स्टार्टअप केंद्र, सूक्ष्म-उद्यम मार्गदर्शन, वित्तीय साक्षरता और युवा नेतृत्व विकास।' WHERE code = 'DEPT-10';
UPDATE departments SET summary_hi = 'समेकित सीएसआर साझेदारी, नागरिक जागरूकता, स्वयंसेवक समन्वय और पारदर्शी 80G/12AB प्रभाव रिपोर्टिंग।' WHERE code = 'DEPT-11';
UPDATE departments SET summary_hi = 'क्यूआर-सत्यापित प्रमाणपत्रों के साथ राष्ट्रीय, अंतर्राष्ट्रीय, शोध, शिक्षक, विद्यार्थी एवं समाज सेवा पुरस्कार।' WHERE code = 'DEPT-12';
UPDATE departments SET summary_hi = 'कंप्यूटर एवं आईटी, प्रोग्रामिंग (पायथन, जावा, एआई, डेटा साइंस, साइबर सुरक्षा), ग्राफ़िक डिज़ाइन और डिजिटल पोर्टल।' WHERE code = 'DEPT-13';

-- =========================================================================
-- 3. ALL 5 INSTITUTIONS: Complete Hindi descriptions
-- =========================================================================
UPDATE institutions SET description_hi = 'समाचार पत्र (अंग्रेज़ी एवं हिन्दी), वेब टीवी, ऑनलाइन रेडियो, पॉडकास्ट, डिजिटल लाइब्रेरी एवं प्रकाशन प्रभाग (20 इकाइयाँ)।' WHERE pillar = 'media';
UPDATE institutions SET description_hi = 'विशिष्ट शोध संस्थान, एआई एवं रोबोटिक्स प्रयोगशालाएँ, डेटा साइंस, साइबर सुरक्षा, पेटेंट व इन्क्यूबेशन केंद्र (20 इकाइयाँ)।' WHERE pillar = 'chapter54';
UPDATE institutions SET description_hi = 'किसान प्रशिक्षण, जैविक खेती, मृदा परीक्षण प्रयोगशालाएँ, बीज बैंक, जल संरक्षण एवं स्मार्ट ग्राम विकास केंद्र (14 केंद्र)।' WHERE pillar = 'agriculture';
UPDATE institutions SET description_hi = 'राष्ट्रीय व अंतर्राष्ट्रीय पुरस्कार, फ़ेलोशिप, छात्रवृत्ति एवं व्यावसायिक विकास प्रमाणपत्र अकादमी (17 सम्मान)।' WHERE pillar = 'honours';
UPDATE institutions SET description_hi = 'भारतीय ज्ञान प्रणाली, संस्कृत, नैतिक शिक्षा, योग, ध्यान, भजन-कीर्तन एवं आध्यात्मिक प्रवचन केंद्र (9 पहलें)।' WHERE pillar = 'culture';

-- =========================================================================
-- 4. ALL 3 EVENTS: Complete Hindi descriptions
-- =========================================================================
UPDATE events SET description_hi = 'परिणाम-आधारित शिक्षा (OBE), आधुनिक एआई शिक्षण उपकरणों और शोध पद्धति पर संकाय सदस्यों एवं शोधकर्ताओं हेतु 5-दिवसीय राष्ट्रीय प्रशिक्षण।' WHERE id = 1;
UPDATE events SET description_hi = 'शैक्षणिक डेटा विश्लेषण, साइंटोमेट्रिक्स और जन-कल्याण नीति निर्माण पर केंद्रित वार्षिक राष्ट्रीय संगोष्ठी एवं शोध पत्र प्रस्तुति।' WHERE id = 2;
UPDATE events SET description_hi = 'कौशल भारत, महिला उद्यमिता और ग्रामीण आजीविका सशक्तिकरण पर आधारित राष्ट्रीय सम्मेलन एवं शोध सार आमंत्रण।' WHERE id = 3;
