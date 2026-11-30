<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\News;
use App\Models\Page;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SahakariSampleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Site Settings (Generic, fully configurable)
        SiteSetting::set(SiteSetting::SITE_NAME, 'सहकारी खबर');
        SiteSetting::set(SiteSetting::SITE_NAME_EN, 'Sahakari Khabar');
        SiteSetting::set(SiteSetting::SITE_SLOGAN, 'नेपालको राष्ट्रिय सहकारी, वित्तीय तथा उद्यमशीलता समाचार पोर्टल');
        SiteSetting::set(SiteSetting::SITE_LOGO, 'image/logo-sahakari.jpg');
        SiteSetting::set(SiteSetting::CONTACT_EMAIL, 'contact@sahakarikhabar.com');
        SiteSetting::set(SiteSetting::CONTACT_PHONE, '+९७७-०१-५९०१२३४');
        SiteSetting::set(SiteSetting::CONTACT_ADDRESS, 'अनामनगर, काठमाडौं, नेपाल');
        SiteSetting::set(SiteSetting::FACEBOOK_URL, 'https://www.facebook.com/');
        SiteSetting::set(SiteSetting::TWITTER_URL, 'https://x.com/');
        SiteSetting::set(SiteSetting::YOUTUBE_URL, 'https://www.youtube.com/');
        SiteSetting::set(SiteSetting::BREAKING_TICKER_ENABLED, '1');
        SiteSetting::set(SiteSetting::HOMEPAGE_BIKRAM_SAMBAT_DATE, '1');
        SiteSetting::set(SiteSetting::FOOTER_ABOUT, 'सहकारी क्षेत्रको सुदृढीकरण, पारदर्शी वित्तीय प्रणाली, सदस्य अधिकारको संरक्षण र आर्थिक सशक्तीकरणका लागि समर्पित व्यावसायिक समाचार तथा सूचना माध्यम।');

        // 2. Categories definition
        $categoriesData = [
            ['name' => 'मुख्य समाचार', 'slug' => 'mukhy-samachar', 'order' => 1, 'description' => 'सहकारी तथा वित्तीय क्षेत्रका प्रमुख तथा ताजा घटनाक्रम।'],
            ['name' => 'सहकारी समाचार', 'slug' => 'sahakari-samachar', 'order' => 2, 'description' => 'नेपालभरका सहकारी संस्था, अभियान र गतिविधिबारे विस्तृत समाचार।'],
            ['name' => 'बचत तथा ऋण', 'slug' => 'bachat-rin', 'order' => 3, 'description' => 'बचत तथा ऋण सहकारी, ब्याजदर, तरलता व्यवस्थापन र बचतकर्ता सुरक्षा।'],
            ['name' => 'आर्थिक समाचार', 'slug' => 'aarthik-samachar', 'order' => 4, 'description' => 'राष्ट्रिय अर्थतन्त्र, बजेट, व्यापार, लगानी र उत्पादन क्षेत्रका समाचार।'],
            ['name' => 'बैंकिङ समाचार', 'slug' => 'banking-samachar', 'order' => 5, 'description' => 'नेपाल राष्ट्र बैंक, वाणिज्य बैंक, विकास बैंक र लघुवित्त क्षेत्रका अपडेटहरू।'],
            ['name' => 'सहकारी नीति तथा नियम', 'slug' => 'sahakari-niti-niyam', 'order' => 6, 'description' => 'सहकारी ऐन, नियमावली, सरकारी निर्देशन, मापदण्ड र कानुनी परामर्श।'],
            ['name' => 'सरकारी सूचना', 'slug' => 'sarkari-suchana', 'order' => 7, 'description' => 'सहकारी विभाग, मन्त्रालय तथा नियामक निकायका आधिकारिक सूचना र परिपत्र।'],
            ['name' => 'सहकारी शिक्षा', 'slug' => 'sahakari-shiksha', 'order' => 8, 'description' => 'वित्तीय साक्षरता, सुशासन, सहकारी सिद्धान्त र सदस्य सचेतना सामग्री।'],
            ['name' => 'विचार तथा विश्लेषण', 'slug' => 'bichar-bishleshan', 'order' => 9, 'description' => 'सहकारी विज्ञ, अर्थशास्त्री र अभियानकर्ताहरूका विश्लेषणात्मक लेख र दृष्टिकोण।'],
            ['name' => 'सफलता कथा', 'slug' => 'safalta-katha', 'order' => 10, 'description' => 'सहकारीमार्फत स्वावलम्बी बनेका उद्यमी, कृषक र उदाहरणीय संस्थाका कथाहरू।'],
            ['name' => 'अन्तर्वार्ता', 'slug' => 'antarwarta', 'order' => 11, 'description' => 'सहकारी नेतृत्व, नीति निर्माता र आर्थिक विश्लेषकहरूसँगको विशेष कुराकानी।'],
            ['name' => 'कार्यक्रम तथा गतिविधि', 'slug' => 'karyakram-gatibidhi', 'order' => 12, 'description' => 'वार्षिक साधारण सभा, तालिम, गोष्ठी, अन्तरक्रिया र प्रदर्शनी।'],
            ['name' => 'अन्तर्राष्ट्रिय सहकारी', 'slug' => 'international-cooperative', 'order' => 13, 'description' => 'अन्तर्राष्ट्रिय सहकारी महासंघ (ICA) र विश्वव्यापी सहकारी आन्दोलनका अभ्यास।'],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[$data['slug']] = Category::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'order' => $data['order'],
                    'is_active' => true,
                ]
            );
        }

        // Also ensure backward compatibility categories exist if old tests reference them
        $compatCategories = [
            'forest-conservation' => 'सहकारी संरक्षण तथा दिगो विकास',
            'wildlife' => 'कृषि तथा पशुपालन सहकारी',
            'environment' => 'हरित अर्थतन्त्र तथा साना व्यवसाय',
            'climate-change' => 'जलवायु अनुकूलन तथा ग्रामीण उद्यम',
            'community-forest' => 'सामुदायिक स्रोत तथा सहकारी व्यवस्थापन',
            'national-park' => 'पर्यापर्यटन तथा स्थानीय सहकारी',
        ];

        foreach ($compatCategories as $slug => $name) {
            Category::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => 'सहकारी तथा ग्रामीण विकास सम्बन्धी विषयगत समाचार।', 'order' => 99, 'is_active' => true]
            );
        }

        // 3. Realistic Sahakari News Articles
        $articles = [
            [
                'title' => 'सहकारी क्षेत्रमा स्वनियमन र सुशासन प्रवर्द्धन गर्न नयाँ एकीकृत निर्देशन जारी',
                'title_en' => 'Regulatory Authority Issues Integrated Directives to Strengthen Cooperative Governance',
                'slug' => 'sahakari-integrated-directives-governance',
                'category_slug' => 'sahakari-niti-niyam',
                'excerpt' => 'सहकारी संस्थाहरूमा वित्तीय अनुशासन, पुँजी पर्याप्तता र सदस्यको बचत सुरक्षालाई प्रत्याभूत गर्न नियामक निकायले नयाँ एकीकृत निर्देशन जारी गरेको छ।',
                'content' => 'काठमाडौं — सहकारी क्षेत्रमा सुशासन र वित्तीय अनुशासन कायम राख्न नियामक निकायले विस्तृत एकीकृत निर्देशन जारी गरेको छ। नयाँ निर्देशन अनुसार सबै बचत तथा ऋण सहकारी संस्थाहरूले सदस्यहरूको बचतको शतप्रतिशत सुरक्षा, कर्जा सूचना केन्द्रको अनिवार्य उपयोग, तथा अधिकतम १५ प्रतिशत तरलता कायम गर्नुपर्नेछ।

निर्देशनमा वित्तीय विवरणको नियमित लेखापरीक्षण, सञ्चालकहरूको योग्यता मापदण्ड तथा गैर-वित्तीय सम्पत्तिमा अत्यधिक लगानीमा रोक लगाइएको छ। यस कदमले सर्वसाधारण बचतकर्ताको विश्वास पुनः जागृत गराउन ठोस टेवा पुग्ने विश्वास सहकारी अभियानकर्मीहरूले व्यक्त गरेका छन्।',
                'author' => 'रामशरण श्रेष्ठ',
                'reporter' => 'आर्थिक ब्युरो',
                'tags' => 'सहकारी निर्देशन, सुशासन, बचत सुरक्षा, नीति नियम',
                'featured' => true,
                'is_breaking' => true,
                'views' => 4520,
                'image_url' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'बचत तथा ऋण सहकारीहरूमा तरलता अनुपात सुदृढ: सदस्यको बचत फिर्ता सहज बन्दै',
                'title_en' => 'Liquidity Ratio Strengthens in Saving and Credit Cooperatives',
                'slug' => 'bachat-rin-sahakari-liquidity-strength',
                'category_slug' => 'bachat-rin',
                'excerpt' => 'पछिल्लो त्रैमासिक वित्तीय समीक्षाले अधिकांश बचत तथा ऋण सहकारीहरूको औसत तरलता अनुपात १८ प्रतिशतभन्दा माथि पुगेको देखाएको छ।',
                'content' => 'ललितपुर — बचत तथा ऋण सहकारी संस्थाहरूको वित्तीय स्वास्थ्यमा उल्लेखनीय सुधार देखिएको छ। पछिल्लो त्रैमासिक वित्तीय समीक्षा प्रतिवेदन अनुसार संस्थागत सुधार, खराब कर्जा असुली अभियान र मितव्ययिताका कारण तरलता अनुपात १८.५ प्रतिशतसम्म पुगेको छ।

विशेष गरी साना तथा मझौला बचतकर्ताको माग बमोजिम तत्काल बचत फिर्ता गर्न सक्ने क्षमतामा उल्लेख्य प्रगति भएको संघले जनाएको छ। संस्थाहरूले डिजिटल भुक्तानी प्रणाली जोड्दै पारदर्शितालाई उच्च प्राथमिकता दिएका छन्।',
                'author' => 'सुनिता अधिकारी',
                'reporter' => 'वित्तीय विश्लेषक',
                'tags' => 'बचत ऋण, तरलता, सहकारी, वित्तीय स्वास्थ्य',
                'featured' => true,
                'is_breaking' => true,
                'views' => 3890,
                'image_url' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'सहकारीमार्फत सामूहिक कृषि: पाँच सय किसान परिवारको आम्दानी दोब्बर',
                'title_en' => 'Collective Agriculture via Cooperatives Doubles Income for 500 Farmer Families',
                'slug' => 'collective-agriculture-cooperative-success-story',
                'category_slug' => 'safalta-katha',
                'excerpt' => 'स्थानीय कृषि सहकारीको पहलमा सुरु गरिएको सामूहिक तरकारी खेती र बीउ उत्पादनले गाउँका पाँच सयभन्दा बढी कृषक परिवारको जीवनस्तरमा आमूल परिवर्तन ल्याएको छ।',
                'content' => 'धादिङ — आधुनिक प्रविधि र सहकारी भावनाको सुन्दर संयोजनले कृषकहरूको जीवनमा नयाँ आशा सञ्चार गरेको छ। स्थानीय साना किसान कृषि सहकारीले सुरु गरेको सामूहिक चिस्यान केन्द्र, आधुनिक टनेल खेती र बजार व्यवस्थापनबाट कृषकहरूले बिचौलियाको शोषणबाट मुक्ति पाएका छन्।

सहकारीले समयमै सहुलियत दरमा बीउ, मल र सिँचाइ पूर्वाधार उपलब्ध गराउँदै उत्पादनको उचित मूल्य सुनिश्चित गरेपछि युवाहरू पनि कृषि उद्यमतिर आकर्षित भएका छन्। यो सफलता अन्य ग्रामीण क्षेत्रका लागि समेत उदाहरणीय मोडेल बनेको छ।',
                'author' => 'नवराज खड्का',
                'reporter' => 'कृषि संवाददाता',
                'tags' => 'सफलता कथा, कृषि सहकारी, सामूहिक खेती, ग्रामीण अर्थतन्त्र',
                'featured' => false,
                'is_breaking' => false,
                'views' => 3120,
                'image_url' => 'https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'वित्तीय साक्षरता र सहकारी शिक्षा अभियान ७७ वटै जिल्लामा सञ्चालन गरिने',
                'title_en' => 'Nationwide Financial Literacy and Cooperative Education Campaign Launched',
                'slug' => 'financial-literacy-cooperative-education-nationwide',
                'category_slug' => 'sahakari-shiksha',
                'excerpt' => 'सहकारी सदस्यहरूको वित्तीय ज्ञान बढाउन र ऋणको सदुपयोग सुनिश्चित गर्न राष्ट्रव्यापी सचेतना तथा तालिम कार्यक्रम सुरु भएको छ।',
                'content' => 'काठमाडौं — सहकारी क्षेत्रमा सदस्यहरूको सक्रिय सहभागिता र विवेकपूर्ण वित्तीय निर्णयलाई प्रवर्द्धन गर्ने उद्देश्यले ७७ वटै जिल्लामा सघन वित्तीय साक्षरता अभियान घोषणा गरिएको छ।

अभियानअन्तर्गत घरायसी बजेट निर्माण, नियमित बचतको महत्त्व, ऋण सदुपयोग, डिजिटल बैंकिङ सुरक्षा तथा सहकारी सिद्धान्तबारे सदस्यहरूलाई व्यावहारिक अभिमुखीकरण गराइनेछ। यस कार्यक्रमले विपन्न तथा सीमान्तकृत समुदायको वित्तीय सशक्तीकरणमा महत्त्वपूर्ण योगदान पुग्नेछ।',
                'author' => 'प्रा. डा. गोविन्द पौडेल',
                'reporter' => 'शिक्षा ब्युरो',
                'tags' => 'सहकारी शिक्षा, वित्तीय साक्षरता, सदस्य अधिकार',
                'featured' => false,
                'is_breaking' => false,
                'views' => 2640,
                'image_url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'नेपाल राष्ट्र बैंकद्वारा मौद्रिक नीतिको समीक्षा: उत्पादनशील सहकारी लगानीलाई प्राथमिकता',
                'title_en' => 'Monetary Policy Review Prioritizes Productive Cooperative Lending',
                'slug' => 'monetary-policy-productive-cooperative-lending',
                'category_slug' => 'aarthik-samachar',
                'excerpt' => 'केन्द्रीय बैंकले उत्पादनशील क्षेत्र, साना तथा मझौला उद्यम र स्थानीय रोजगारी सिर्जना गर्ने वित्तीय संयन्त्रलाई सहुलियतपूर्ण पुनर्कर्जाको व्यवस्था गरेको छ।',
                'content' => 'काठमाडौं — नेपाल राष्ट्र बैंकले चालु आर्थिक वर्षको मौद्रिक नीतिको त्रैमासिक समीक्षामार्फत उत्पादनशील र कृषि क्षेत्रमा प्रवाह हुने कर्जालाई सहजीकरण गर्ने नीति लिएको छ।

बजारमा तरलता सहज भएसँगै आधारदर घट्दो क्रममा रहेको र यसले साना उद्यमी तथा वित्तीय सहकारीहरूको लागत घटाउन मद्दत पुग्ने जनाइएको छ। विज्ञहरूका अनुसार यो व्यवस्थाले उत्पादन र रोजगारी वृद्धिमा सकारात्मक योगदान पुग्नेछ।',
                'author' => 'दिनेश खनाल',
                'reporter' => 'अर्थ ब्युरो',
                'tags' => 'मौद्रिक नीति, आर्थिक समाचार, उत्पादनशील कर्जा, ब्याजदर',
                'featured' => false,
                'is_breaking' => true,
                'views' => 3450,
                'image_url' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'अन्तर्राष्ट्रिय सहकारी महासंघ (ICA): जलवायु संकट र दिगो विकासमा सहकारीको भूमिका अग्रणी',
                'title_en' => 'ICA Highlights Cooperative Leadership in Sustainable Development',
                'slug' => 'ica-global-cooperative-sustainable-development',
                'category_slug' => 'international-cooperative',
                'excerpt' => 'अन्तर्राष्ट्रिय सहकारी महासंघले विश्वव्यापी दिगो विकास लक्ष्य हासिल गर्न सदस्यकेन्द्रित सहकारी व्यवसाय उत्कृष्ट माध्यम भएको निष्कर्ष निकालेको छ।',
                'content' => 'जेनेभा — अन्तर्राष्ट्रिय सहकारी महासंघ (ICA) को विश्व सम्मेलनले गरिबी निवारण, समावेशी आर्थिक वृद्धि र जलवायु अनुकूलनमा सहकारी मोडल विश्वमै सबभन्दा भरपर्दो अभ्यास रहेको ठहर गरेको छ।

सम्मेलनमा विश्वभरका ३० लाखभन्दा बढी सहकारी संस्थाहरूले १ अर्बभन्दा बढी मानिसलाई आर्थिक सुरक्षा र रोजगारी प्रदान गरिरहेको तथ्यांक प्रस्तुत गरिएको थियो। नेपालको समुदायमा आधारित सहकारी अभ्यासको अन्तर्राष्ट्रिय मञ्चमा प्रशंसा गरिएको छ।',
                'author' => 'मनिषा थापा',
                'reporter' => 'अन्तर्राष्ट्रिय डेस्क',
                'tags' => 'अन्तर्राष्ट्रिय सहकारी, ICA, दिगो विकास, समावेशी अर्थतन्त्र',
                'featured' => false,
                'is_breaking' => false,
                'views' => 2180,
                'image_url' => 'https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'सहकारीमा आधुनिक प्रविधि र डिजिटलाइजेसन: मोबाइल बैंकिङ र क्युआर भुक्तानी विस्तार',
                'title_en' => 'Modern Technology and Digitization Expand in Cooperatives',
                'slug' => 'cooperative-modern-technology-mobile-banking-qr',
                'category_slug' => 'sahakari-samachar',
                'excerpt' => 'सहकारी संस्थाहरूले आफ्ना सम्पूर्ण वित्तीय सेवाहरूलाई डिजिटल प्रविधिमा रूपान्तरण गर्दै छिटो, सुरक्षित र पारदर्शी कारोबार सुरु गरेका छन्।',
                'content' => 'काठमाडौं — वित्तीय सेवामा प्रविधिको प्रयोग बढेसँगै सहकारीहरूले मोबाइल बैंकिङ एप, अनलाइन खाता सञ्चालन, तथा अन्तर-सहकारी रकम स्थानान्तरण सेवा तीव्र गतिमा विस्तार गरेका छन्।

यसबाट सदस्यहरूले घरमै बसेर बचत जम्मा, किस्ता भुक्तानी र युटिलिटी बिल भुक्तानी गर्न सक्ने भएका छन्। डिजिटल प्रणालीले संस्थाको सञ्चालन खर्च घटाउनुका साथै वित्तीय पारदर्शिता अभिवृद्धि गरेको छ।',
                'author' => 'अशोक मानन्धर',
                'reporter' => 'प्रविधि संवाददाता',
                'tags' => 'डिजिटल सहकारी, मोबाइल बैंकिङ, क्युआर, प्रविधि',
                'featured' => false,
                'is_breaking' => false,
                'views' => 2890,
                'image_url' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'महिला नेतृत्वका सहकारीले आर्थिक आत्मनिर्भरता र नेतृत्व विकासमा फड्को मार्दै',
                'title_en' => 'Women-Led Cooperatives Leap in Economic Independence and Leadership',
                'slug' => 'women-led-cooperatives-economic-empowerment',
                'category_slug' => 'safalta-katha',
                'excerpt' => 'देशभरका महिला सञ्चालित सहकारी संस्थाहरूले घरेलु तथा साना उद्यममा लगानी वृद्धि गरी हजारौँ महिलालाई सफल उद्यमी बनाएका छन्।',
                'content' => 'पोखरा — महिलाहरूद्वारा पूर्ण रूपमा सञ्चालित बचत तथा ऋण सहकारीले ग्रामीण तथा अर्ध-सहरी क्षेत्रमा महिला उद्यमशीलताको नयाँ आयाम स्थापित गरेका छन्।

सस्तो ब्याजदरमा व्यवसायिक कर्जा, व्यवसाय प्रवर्द्धन तालिम, र बजार पहुँच पाएपछि महिलाहरू ढाका कपडा, अर्गानिक तरकारी, बेकरी तथा दुग्ध उत्पादन उद्योगमा सफल बनेका छन्। संस्थाहरूको खराब कर्जा शून्यको हाराहारीमा रहनुले महिलाहरूको वित्तीय अनुशासन पुष्टि गरेको छ।',
                'author' => 'सरला भट्टराई',
                'reporter' => 'महिला तथा समाज',
                'tags' => 'महिला सहकारी, उद्यमशीलता, आत्मनिर्भरता, सफलता कथा',
                'featured' => false,
                'is_breaking' => false,
                'views' => 3110,
                'image_url' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'अन्तर्वार्ता: "सहकारी ऐनको प्रभावकारी कार्यान्वयन र बचतकर्ताको हित नै हाम्रो सर्वोच्च प्राथमिकता"',
                'title_en' => 'Interview: "Effective Implementation of Cooperative Act and Protection of Savers is Priority"',
                'slug' => 'interview-cooperative-act-implementation-savers-interest',
                'category_slug' => 'antarwarta',
                'excerpt' => 'सहकारी क्षेत्रका अग्रज नेतृत्वसँग संस्थागत सुशासन, कानुनी सुधार र आगामी रणनीतिका विषयमा गरिएको विशेष कुराकानी।',
                'content' => 'प्रश्न: हाल सहकारी क्षेत्रमा देखिएका चुनौतीहरूलाई कसरी समाधान गर्न सकिन्छ?

उत्तर: सहकारीको मूल आत्मा भनेको सदस्यको विश्वास र सहकार्य हो। केही ठूला संस्थाहरूको वित्तीय अनुशासनहीनताले सिङ्गो अभियानलाई असर पुर्‍याएको साँचो हो। तर स्वनियमन, कर्जा सुरक्षण कोषको पूर्ण सञ्चालन, र नियामक निकायको सशक्त अनुगमनबाट यो क्षेत्र छिट्टै थप मजबुत भएर आउनेछ।

प्रश्न: बचतकर्ताको रकमको सुरक्षा कसरी सुनिश्चित गरिन्छ?
उत्तर: हामीले बचत ग्यारेन्टी योजना, जोखिम व्यवस्थापन ढाँचा र अनिवार्य तरलता अनुगमन प्रणाली लागू गरिसकेका छौँ। सदस्यहरूले पनि आफ्नो संस्थाको साधारण सभामा सक्रिय भाग लिई सञ्चालकहरूको निर्णयमाथि निगरानी राख्नुपर्छ।',
                'author' => 'सन्तोष दाहाल',
                'reporter' => 'विशेष ब्युरो',
                'tags' => 'अन्तर्वार्ता, सहकारी ऐन, नेतृत्व, बचत सुरक्षा',
                'featured' => false,
                'is_breaking' => false,
                'views' => 2410,
                'image_url' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'सहकारी संस्थाको वार्षिक साधारण सभा (AGM) सञ्चालन सम्बन्धी नयाँ निर्देशिका',
                'title_en' => 'New Guidelines on Conducting Cooperative Annual General Meetings (AGM)',
                'slug' => 'new-guidelines-conducting-cooperative-agm',
                'category_slug' => 'sarkari-suchana',
                'excerpt' => 'सहकारी विभागले वार्षिक साधारण सभालाई मर्यादित, पारदर्शी र सदस्यमैत्री बनाउन नयाँ आचारसंहिता तथा कार्यविधि जारी गरेको छ।',
                'content' => 'काठमाडौं — सहकारी विभागले चालू आर्थिक वर्षको साधारण सभा सम्पन्न गर्नुपर्ने समयतालिका र सञ्चालन सम्बन्धी विशेष कार्यविधि सार्वजनिक गरेको छ।

कार्यविधि अनुसार साधारण सभा हुनुभन्दा कम्तीमा १५ दिन अगावै वार्षिक प्रतिवेदन, लेखापरीक्षण प्रतिवेदन र प्रस्तावित बजेट सदस्यहरूमाझ वितरण गर्नुपर्नेछ। गणपूरक संख्या, निर्वाचन प्रक्रिया र निर्णय प्रमाणीकरणलाई कडाइका साथ अनुगमन गरिने विभागले जनाएको छ।',
                'author' => 'सहकारी विभाग सूचना शाखा',
                'reporter' => 'आधिकारिक सूचना',
                'tags' => 'सरकारी सूचना, साधारण सभा, कार्यविधि, सहकारी विभाग',
                'featured' => false,
                'is_breaking' => false,
                'views' => 1980,
                'image_url' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'सहकारी सिद्धान्त र व्यवहार: सदस्यमैत्री संस्था निर्माणका सात आधारस्तम्भ',
                'title_en' => 'Cooperative Principles and Practices: Seven Pillars of Member-Centric Institutions',
                'slug' => 'cooperative-principles-seven-pillars-member-centric',
                'category_slug' => 'bichar-bishleshan',
                'excerpt' => 'अन्तर्राष्ट्रिय सहकारी गठबन्धनद्वारा प्रतिपादित सात सिद्धान्तलाई नेपाली परिवेशमा व्यावहारिक रूपान्तरण कसरी गर्ने भन्ने गहन विश्लेषणात्मक लेख।',
                'content' => 'सहकारी कुनै व्यापारिक कम्पनी मात्र होइन, यो सामाजिक न्याय र आर्थिक लोकतन्त्रको सुन्दर अभ्यास हो। ऐच्छिक तथा खुला सदस्यता, प्रजातान्त्रिक सदस्य नियन्त्रण, सदस्यको आर्थिक सहभागिता, स्वायत्तता र स्वतन्त्रता, शिक्षा तालिम र सूचना, सहकारीहरूबीच पारस्परिक सहयोग तथा समुदायप्रतिको चासो—यी सात सिद्धान्तलाई व्यवहारमा उतार्दा नै कुनै पनि संस्था संकटमुक्त हुन सक्छ।

जब सञ्चालकहरूले संस्थालाई आफ्नो व्यक्तिगत लाभभन्दा माथि राखेर सदस्यहरूको जीवन उत्थानमा केन्द्रित गर्छन्, त्यहाँ सहकारीले राष्ट्रिय अर्थतन्त्रकै मेरुदण्डको रूपमा काम गर्दछ।',
                'author' => 'चन्द्रमणि सापकोटा',
                'reporter' => 'स्तम्भकार',
                'tags' => 'सहकारी सिद्धान्त, विचार, सुशासन, विश्लेषण',
                'featured' => false,
                'is_breaking' => false,
                'views' => 2750,
                'image_url' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'नेपालका प्रमुख वित्तीय सूचकहरूको ताजा अवस्था र सहकारीमा यसको प्रभाव',
                'title_en' => 'Latest Financial Indicators in Nepal and Their Impact on Cooperatives',
                'slug' => 'nepal-key-financial-indicators-impact-cooperatives',
                'category_slug' => 'banking-samachar',
                'excerpt' => 'शोधनान्तर बचत, विदेशी मुद्रा सञ्चिति र बैंक ब्याजदरमा आएको गिरावटले वित्तीय बजारमा लगानीमैत्री वातावरण बन्दै गएको छ।',
                'content' => 'काठमाडौं — नेपालको वित्तीय बजारमा तरलता अधिक भएसँगै अन्तरबैंक ब्याजदर र मुद्दती निक्षेपको ब्याजदर निरन्तर घट्दो क्रममा छ। यसले सहकारीहरूलाई पनि आफ्नो कर्जा तथा निक्षेपको ब्याजदर पुनरावलोकन गर्न सहज वातावरण बनाएको छ।

बचत तथा ऋण सहकारी संस्थाहरूले सन्दर्भ ब्याजदरको सीमाभित्र रही प्रतिस्पर्धी दरमा उत्पादनमूलक कर्जा प्रवाह गर्न सुरु गरेका छन्। अर्थशास्त्रीहरूका अनुसार यो समय उत्पादन तथा उद्यममा लगानी बढाउने स्वर्णिम अवसर हो।',
                'author' => 'समीक्षा रेग्मी',
                'reporter' => 'बैंकिङ रिपोर्टर',
                'tags' => 'बैंकिङ, वित्तीय सूचक, ब्याजदर, तरलता',
                'featured' => false,
                'is_breaking' => false,
                'views' => 2290,
                'image_url' => 'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        foreach ($articles as $art) {
            $category = $categories[$art['category_slug']] ?? Category::query()->first();

            News::query()->updateOrCreate(
                ['slug' => $art['slug']],
                [
                    'title' => $art['title'],
                    'title_en' => $art['title_en'],
                    'excerpt' => $art['excerpt'],
                    'excerpt_en' => $art['excerpt'],
                    'content' => $art['content'],
                    'category_id' => $category?->id,
                    'status' => 'published',
                    'image_url' => $art['image_url'],
                    'media_type' => 'image',
                    'author' => $art['author'],
                    'reporter' => $art['reporter'],
                    'tags' => $art['tags'],
                    'views' => $art['views'],
                    'featured' => $art['featured'],
                    'is_breaking' => $art['is_breaking'],
                    'seo_title' => $art['title'],
                    'seo_description' => $art['excerpt'],
                ]
            );
        }

        // 4. Seed Static Pages
        $pages = [
            [
                'slug' => 'about-us',
                'title' => 'हाम्रो बारेमा (About Us)',
                'title_en' => 'About Us',
                'content' => 'नेपालको सहकारी आन्दोलन, बचत तथा ऋण प्रणाली, ग्रामीण अर्थतन्त्र र वित्तीय साक्षरताका विषयमा तथ्यपरक र निष्पक्ष समाचार सम्प्रेषण गर्ने उद्देश्यले स्थापित डिजिटल समाचार पोर्टल हो। हामी समुदायमा आधारित स्वावलम्बी अर्थतन्त्र र सदस्य अधिकारको संरक्षणमा प्रतिबद्ध छौँ।',
            ],
            [
                'slug' => 'editorial-policy',
                'title' => 'सम्पादकीय नीति (Editorial Policy)',
                'title_en' => 'Editorial Policy',
                'content' => 'हाम्रो सम्पादकीय नीति सत्यता, निष्पक्षता, वस्तुपरकता र सार्वजनिक उत्तरदायित्वमा आधारित छ। कुनै पनि सहकारी संस्था वा व्यक्तिको विषयमा समाचार सम्प्रेषण गर्दा तथ्यहरूको बहुपक्षीय पुष्टि र व्यावसायिक पत्रकारिताका विश्वव्यापी मान्यतालाई पूर्ण रूपमा पालना गरिन्छ।',
            ],
            [
                'slug' => 'advertise-with-us',
                'title' => 'विज्ञापन सेवा (Advertise With Us)',
                'title_en' => 'Advertise With Us',
                'content' => 'नेपालभरका सहकारी संस्था, बैंक तथा वित्तीय संस्था, बीमा कम्पनी र उत्पादनमूलक उद्यमहरूका सूचना तथा सेवालाई लाखौँ पाठकमाझ पुर्‍याउन प्रभावकारी विज्ञापन स्थानहरू उपलब्ध छन्। थप जानकारीका लागि विज्ञापन विभागमा सम्पर्क गर्नुहोस्।',
            ],
        ];

        foreach ($pages as $p) {
            Page::query()->updateOrCreate(
                ['slug' => $p['slug']],
                $p
            );
        }
    }
}
