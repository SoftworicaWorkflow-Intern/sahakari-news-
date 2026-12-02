<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\ArticleComment;
use App\Models\Author;
use App\Models\Category;
use App\Models\News;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PageController extends Controller
{
    private const MEDIA_TYPES = ['image', 'video', 'audio', 'document'];

    private const MEDIA_EXTENSIONS = [
        'image' => ['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'avif', 'bmp', 'ico'],
        'video' => ['mp4', 'webm', 'mov', 'm4v', 'avi', 'mkv', 'ogv'],
        'audio' => ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'flac'],
        'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv', 'zip'],
    ];

    /**
     * Authentic fallback Sahakari news items.
     *
     * @return array<int, array<string, mixed>>
     */
    private function newsItems(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'sahakari-integrated-directives-governance',
                'title' => 'सहकारी क्षेत्रमा स्वनियमन र सुशासन प्रवर्द्धन गर्न नयाँ एकीकृत निर्देशन जारी',
                'excerpt' => 'सहकारी संस्थाहरूमा वित्तीय अनुशासन, पुँजी पर्याप्तता र सदस्यको बचत सुरक्षालाई प्रत्याभूत गर्न नियामक निकायले नयाँ एकीकृत निर्देशन जारी गरेको छ।',
                'body' => 'सहकारी क्षेत्रमा सुशासन र वित्तीय अनुशासन कायम राख्न नियामक निकायले विस्तृत एकीकृत निर्देशन जारी गरेको छ। नयाँ निर्देशन अनुसार सबै बचत तथा ऋण सहकारी संस्थाहरूले सदस्यहरूको बचतको शतप्रतिशत सुरक्षा, कर्जा सूचना केन्द्रको अनिवार्य उपयोग, तथा अधिकतम १५ प्रतिशत तरलता कायम गर्नुपर्नेछ।',
                'category' => 'सहकारी नीति तथा नियम',
                'category_slug' => 'sahakari-niti-niyam',
                'category_icon' => '📜',
                'author' => 'रामशरण श्रेष्ठ',
                'published_at' => 'आज ७:१५ बजे',
                'date' => '२०८१ मंसिर १८',
                'reading_time' => '५ मिनेट',
                'views' => 4520,
                'image' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=1200&q=80',
                'featured' => true,
                'badge' => 'मुख्य समाचार',
            ],
            [
                'id' => 2,
                'slug' => 'bachat-rin-sahakari-liquidity-strength',
                'title' => 'बचत तथा ऋण सहकारीहरूमा तरलता अनुपात सुदृढ: सदस्यको बचत फिर्ता सहज बन्दै',
                'excerpt' => 'पछिल्लो त्रैमासिक वित्तीय समीक्षाले अधिकांश बचत तथा ऋण सहकारीहरूको औसत तरलता अनुपात १८ प्रतिशतभन्दा माथि पुगेको देखाएको छ।',
                'body' => 'बचत तथा ऋण सहकारी संस्थाहरूको वित्तीय स्वास्थ्यमा उल्लेखनीय सुधार देखिएको छ। संस्थागत सुधार, खराब कर्जा असुली अभियान र मितव्ययिताका कारण तरलता अनुपात १८.५ प्रतिशतसम्म पुगेको छ।',
                'category' => 'बचत तथा ऋण',
                'category_slug' => 'bachat-rin',
                'category_icon' => '💰',
                'author' => 'सुनिता अधिकारी',
                'published_at' => 'आज ६:३० बजे',
                'date' => '२०८१ मंसिर १७',
                'reading_time' => '४ मिनेट',
                'views' => 3890,
                'image' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=1200&q=80',
                'featured' => true,
                'badge' => 'बचत ऋण',
            ],
            [
                'id' => 3,
                'slug' => 'collective-agriculture-cooperative-success-story',
                'title' => 'सहकारीमार्फत सामूहिक कृषि: पाँच सय किसान परिवारको आम्दानी दोब्बर',
                'excerpt' => 'स्थानीय कृषि सहकारीको पहलमा सुरु गरिएको सामूहिक तरकारी खेती र बीउ उत्पादनले गाउँका पाँच सयभन्दा बढी कृषक परिवारको जीवनस्तरमा आमूल परिवर्तन ल्याएको छ।',
                'body' => 'आधुनिक प्रविधि र सहकारी भावनाको सुन्दर संयोजनले कृषकहरूको जीवनमा नयाँ आशा सञ्चार गरेको छ। स्थानीय साना किसान कृषि सहकारीले सुरु गरेको सामूहिक चिस्यान केन्द्र, आधुनिक टनेल खेती र बजार व्यवस्थापनबाट कृषकहरूले बिचौलियाको शोषणबाट मुक्ति पाएका छन्।',
                'category' => 'सफलता कथा',
                'category_slug' => 'safalta-katha',
                'category_icon' => '🌟',
                'author' => 'नवराज खड्का',
                'published_at' => 'आज ५:५० बजे',
                'date' => '२०८१ मंसिर १६',
                'reading_time' => '५ मिनेट',
                'views' => 3120,
                'image' => 'https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'सफलता कथा',
            ],
            [
                'id' => 4,
                'slug' => 'financial-literacy-cooperative-education-nationwide',
                'title' => 'वित्तीय साक्षरता र सहकारी शिक्षा अभियान ७७ वटै जिल्लामा सञ्चालन गरिने',
                'excerpt' => 'सहकारी सदस्यहरूको वित्तीय ज्ञान बढाउन र ऋणको सदुपयोग सुनिश्चित गर्न राष्ट्रव्यापी सचेतना तथा तालिम कार्यक्रम सुरु भएको छ।',
                'body' => 'सहकारी क्षेत्रमा सदस्यहरूको सक्रिय सहभागिता र विवेकपूर्ण वित्तीय निर्णयलाई प्रवर्द्धन गर्ने उद्देश्यले ७७ वटै जिल्लामा सघन वित्तीय साक्षरता अभियान घोषणा गरिएको छ।',
                'category' => 'सहकारी शिक्षा',
                'category_slug' => 'sahakari-shiksha',
                'category_icon' => '📚',
                'author' => 'प्रा. डा. गोविन्द पौडेल',
                'published_at' => 'आज ४:२० बजे',
                'date' => '२०८१ मंसिर १५',
                'reading_time' => '४ मिनेट',
                'views' => 2640,
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'शिक्षा',
            ],
            [
                'id' => 5,
                'slug' => 'monetary-policy-productive-cooperative-lending',
                'title' => 'नेपाल राष्ट्र बैंकद्वारा मौद्रिक नीतिको समीक्षा: उत्पादनशील सहकारी लगानीलाई प्राथमिकता',
                'excerpt' => 'केन्द्रीय बैंकले उत्पादनशील क्षेत्र, साना तथा मझौला उद्यम र स्थानीय रोजगारी सिर्जना गर्ने वित्तीय संयन्त्रलाई सहुलियतपूर्ण पुनर्कर्जाको व्यवस्था गरेको छ।',
                'body' => 'नेपाल राष्ट्र बैंकले चालु आर्थिक वर्षको मौद्रिक नीतिको त्रैमासिक समीक्षामार्फत उत्पादनशील र कृषि क्षेत्रमा प्रवाह हुने कर्जालाई सहजीकरण गर्ने नीति लिएको छ।',
                'category' => 'आर्थिक समाचार',
                'category_slug' => 'aarthik-samachar',
                'category_icon' => '📈',
                'author' => 'दिनेश खनाल',
                'published_at' => 'आज ११:०० बजे',
                'date' => '२०८१ मंसिर १४',
                'reading_time' => '६ मिनेट',
                'views' => 3450,
                'image' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'अर्थतन्त्र',
            ],
            [
                'id' => 6,
                'slug' => 'ica-global-cooperative-sustainable-development',
                'title' => 'अन्तर्राष्ट्रिय सहकारी महासंघ (ICA): जलवायु संकट र दिगो विकासमा सहकारीको भूमिका अग्रणी',
                'excerpt' => 'अन्तर्राष्ट्रिय सहकारी महासंघले विश्वव्यापी दिगो विकास लक्ष्य हासिल गर्न सदस्यकेन्द्रित सहकारी व्यवसाय उत्कृष्ट माध्यम भएको निष्कर्ष निकालेको छ।',
                'body' => 'अन्तर्राष्ट्रिय सहकारी महासंघ (ICA) को विश्व सम्मेलनले गरिबी निवारण, समावेशी आर्थिक वृद्धि र जलवायु अनुकूलनमा सहकारी मोडल विश्वमै सबभन्दा भरपर्दो अभ्यास रहेको ठहर गरेको छ।',
                'category' => 'अन्तर्राष्ट्रिय सहकारी',
                'category_slug' => 'international-cooperative',
                'category_icon' => '🌐',
                'author' => 'मनिषा थापा',
                'published_at' => 'हिजो',
                'date' => '२०८१ मंसिर १३',
                'reading_time' => '५ मिनेट',
                'views' => 2180,
                'image' => 'https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'अन्तर्राष्ट्रिय',
            ],
            [
                'id' => 7,
                'slug' => 'cooperative-modern-technology-mobile-banking-qr',
                'title' => 'सहकारीमा आधुनिक प्रविधि र डिजिटलाइजेसन: मोबाइल बैंकिङ र क्युआर भुक्तानी विस्तार',
                'excerpt' => 'सहकारी संस्थाहरूले आफ्ना सम्पूर्ण वित्तीय सेवाहरूलाई डिजिटल प्रविधिमा रूपान्तरण गर्दै छिटो, सुरक्षित र पारदर्शी कारोबार सुरु गरेका छन्।',
                'body' => 'वित्तीय सेवामा प्रविधिको प्रयोग बढेसँगै सहकारीहरूले मोबाइल बैंकिङ एप, अनलाइन खाता सञ्चालन, तथा अन्तर-सहकारी रकम स्थानान्तरण सेवा तीव्र गतिमा विस्तार गरेका छन्।',
                'category' => 'सहकारी समाचार',
                'category_slug' => 'sahakari-samachar',
                'category_icon' => '🤝',
                'author' => 'अशोक मानन्धर',
                'published_at' => 'हिजो',
                'date' => '२०८१ मंसिर १२',
                'reading_time' => '४ मिनेट',
                'views' => 2890,
                'image' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'प्रविधि',
            ],
            [
                'id' => 8,
                'slug' => 'women-led-cooperatives-economic-empowerment',
                'title' => 'महिला नेतृत्वका सहकारीले आर्थिक आत्मनिर्भरता र नेतृत्व विकासमा फड्को मार्दै',
                'excerpt' => 'देशभरका महिला सञ्चालित सहकारी संस्थाहरूले घरेलु तथा साना उद्यममा लगानी वृद्धि गरी हजारौँ महिलालाई सफल उद्यमी बनाएका छन्।',
                'body' => 'महिलाहरूद्वारा पूर्ण रूपमा सञ्चालित बचत तथा ऋण सहकारीले ग्रामीण तथा अर्ध-सहरी क्षेत्रमा महिला उद्यमशीलताको नयाँ आयाम स्थापित गरेका छन्।',
                'category' => 'सफलता कथा',
                'category_slug' => 'safalta-katha',
                'category_icon' => '🌟',
                'author' => 'सरला भट्टराई',
                'published_at' => 'पछिल्लो',
                'date' => '२०८१ मंसिर ११',
                'reading_time' => '४ मिनेट',
                'views' => 3110,
                'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'उद्यमशीलता',
            ],
            [
                'id' => 9,
                'slug' => 'interview-cooperative-act-implementation-savers-interest',
                'title' => 'अन्तर्वार्ता: "सहकारी ऐनको प्रभावकारी कार्यान्वयन र बचतकर्ताको हित नै हाम्रो सर्वोच्च प्राथमिकता"',
                'excerpt' => 'सहकारी क्षेत्रका अग्रज नेतृत्वसँग संस्थागत सुशासन, कानुनी सुधार र आगामी रणनीतिका विषयमा गरिएको विशेष कुराकानी।',
                'body' => 'सहकारीको मूल आत्मा भनेको सदस्यको विश्वास र सहकार्य हो। हामीले बचत ग्यारेन्टी योजना, जोखिम व्यवस्थापन ढाँचा र अनिवार्य तरलता अनुगमन प्रणाली लागू गरिसकेका छौँ।',
                'category' => 'अन्तर्वार्ता',
                'category_slug' => 'antarwarta',
                'category_icon' => '🎙️',
                'author' => 'सन्तोष दाहाल',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर १०',
                'reading_time' => '५ मिनेट',
                'views' => 2410,
                'image' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'अन्तर्वार्ता',
            ],
            [
                'id' => 10,
                'slug' => 'new-guidelines-conducting-cooperative-agm',
                'title' => 'सहकारी संस्थाको वार्षिक साधारण सभा (AGM) सञ्चालन सम्बन्धी नयाँ निर्देशिका',
                'excerpt' => 'सहकारी विभागले वार्षिक साधारण सभालाई मर्यादित, पारदर्शी र सदस्यमैत्री बनाउन नयाँ आचारसंहिता तथा कार्यविधि जारी गरेको छ।',
                'body' => 'सहकारी विभागले चालू आर्थिक वर्षको साधारण सभा सम्पन्न गर्नुपर्ने समयतालिका र सञ्चालन सम्बन्धी विशेष कार्यविधि सार्वजनिक गरेको छ।',
                'category' => 'सरकारी सूचना',
                'category_slug' => 'sarkari-suchana',
                'category_icon' => '📢',
                'author' => 'सहकारी विभाग सूचना शाखा',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ९',
                'reading_time' => '४ मिनेट',
                'views' => 1980,
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'सूचना',
            ],
            [
                'id' => 11,
                'slug' => 'cooperative-principles-seven-pillars-member-centric',
                'title' => 'सहकारी सिद्धान्त र व्यवहार: सदस्यमैत्री संस्था निर्माणका सात आधारस्तम्भ',
                'excerpt' => 'अन्तर्राष्ट्रिय सहकारी गठबन्धनद्वारा प्रतिपादित सात सिद्धान्तलाई नेपाली परिवेशमा व्यावहारिक रूपान्तरण कसरी गर्ने भन्ने गहन विश्लेषणात्मक लेख।',
                'body' => 'सहकारी कुनै व्यापारिक कम्पनी मात्र होइन, यो सामाजिक न्याय र आर्थिक लोकतन्त्रको सुन्दर अभ्यास हो। ऐच्छिक तथा खुला सदस्यता र प्रजातान्त्रिक सदस्य नियन्त्रण यसका मुख्य मर्म हुन्।',
                'category' => 'विचार तथा विश्लेषण',
                'category_slug' => 'bichar-bishleshan',
                'category_icon' => '💡',
                'author' => 'चन्द्रमणि सापकोटा',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ८',
                'reading_time' => '६ मिनेट',
                'views' => 2750,
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'विचार',
            ],
            [
                'id' => 12,
                'slug' => 'nepal-key-financial-indicators-impact-cooperatives',
                'title' => 'नेपालका प्रमुख वित्तीय सूचकहरूको ताजा अवस्था र सहकारीमा यसको प्रभाव',
                'excerpt' => 'शोधनान्तर बचत, विदेशी मुद्रा सञ्चिति र बैंक ब्याजदरमा आएको गिरावटले वित्तीय बजारमा लगानीमैत्री वातावरण बन्दै गएको छ।',
                'body' => 'नेपालको वित्तीय बजारमा तरलता अधिक भएसँगै अन्तरबैंक ब्याजदर र मुद्दती निक्षेपको ब्याजदर निरन्तर घट्दो क्रममा छ। यसले सहकारीहरूलाई पनि आफ्नो कर्जा तथा निक्षेपको ब्याजदर पुनरावलोकन गर्न सहज वातावरण बनाएको छ।',
                'category' => 'बैंकिङ समाचार',
                'category_slug' => 'banking-samachar',
                'category_icon' => '🏦',
                'author' => 'समीक्षा रेग्मी',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ७',
                'reading_time' => '५ मिनेट',
                'views' => 2290,
                'image' => 'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'बैंकिङ',
            ],
            [
                'id' => 101,
                'slug' => 'ratuwamai-ban-ko-samrachyan',
                'title' => 'रातुमाईमा वन संरक्षणका लागि नयाँ राष्ट्रिय अभियान सुरु',
                'excerpt' => 'वन्यजन्तु संरक्षण र वातावरणीय लचिलोपनलाई मजबूती दिने उद्देश्यले सरकारी र स्थानीय समुदायले साझा कार्यक्रममा सहभागी भएको छ।',
                'body' => 'वन संरक्षण र वातावरणीय लचिलोपनलाई मजबूती दिने उद्देश्यले...',
                'category' => 'वन संरक्षण',
                'category_slug' => 'forest-conservation',
                'category_icon' => '🌲',
                'author' => 'प्रभा घिमिरे',
                'published_at' => 'आज ७:१५ बजे',
                'date' => '२०८१ मंसिर १८',
                'reading_time' => '५ मिनेट',
                'views' => 2450,
                'image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
                'badge' => 'संरक्षण',
            ],
            [
                'id' => 102,
                'slug' => 'chitwan-royal-bengal-tiger',
                'title' => 'चितवनमा कोसी नदा क्षेत्रमा बाघको बसाइँ बढ्यो',
                'excerpt' => 'पर्यावरणविद्हरूका अनुसार जलवायु परिवर्तनले वन्यजन्तुको आवास क्षेत्रलाई असर गरिरहेको बताइएपछि संरक्षणमा जोड दिइरहेको छ।',
                'body' => 'चितवनमा वन्यजन्तु संरक्षण...',
                'category' => 'वन्यजन्तु',
                'category_slug' => 'wildlife',
                'category_icon' => '🦏',
                'author' => 'सूर्य थापा',
                'published_at' => 'आज ६:३० बजे',
                'date' => '२०८१ मंसिर १७',
                'reading_time' => '४ मिनेट',
                'views' => 1890,
                'image' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'वन्यजन्तु',
            ],
            [
                'id' => 103,
                'slug' => 'wildlife-camera-trap-network',
                'title' => 'वन्यजन्तुको बासस्थान जोगाउन क्यामेरा ट्र्याप विस्तार',
                'excerpt' => 'वन क्षेत्रमा क्यामेरा ट्र्याप थपेर वन्यजन्तुको आवागमन र बासस्थानको अवस्था अध्ययन गरिँदैछ।',
                'body' => 'वन्यजन्तुको आवागमन र बासस्थानबारे भरपर्दो जानकारी संकलन...',
                'category' => 'वन्यजन्तु',
                'category_slug' => 'wildlife',
                'category_icon' => '🦏',
                'author' => 'रमेश थापा',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ८',
                'reading_time' => '५ मिनेट',
                'views' => 1730,
                'image' => 'https://images.unsplash.com/photo-1561731216-c3a4d99437d5?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'वन्यजन्तु',
            ],
            [
                'id' => 104,
                'slug' => 'chitwan-rhino-census',
                'title' => 'चितवन क्षेत्रमा गैँडाको गणना सुरु',
                'excerpt' => 'चितवन राष्ट्रिय निकुञ्जमा गैँडाको पछिल्लो अवस्था पत्ता लगाउन गणना सुरु गरिएको छ।',
                'body' => 'गैँडाको संरक्षण र बासस्थानको मूल्याङ्कन...',
                'category' => 'वन्यजन्तु',
                'category_slug' => 'wildlife',
                'category_icon' => '🦏',
                'author' => 'सुमन अधिकारी',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ७',
                'reading_time' => '४ मिनेट',
                'views' => 1520,
                'image' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'वन्यजन्तु',
            ],
            [
                'id' => 105,
                'slug' => 'himalayan-glacier-retreat',
                'title' => 'हिमाली ग्लेशियर घट्दै जाँदा नदी प्रवाहमा परिवर्तन',
                'excerpt' => 'पुर्वी नेपालका नदी स्रोत क्षेत्रमा ग्लेशियर घट्नाले कृषि र जलस्रोतमा पर्ने प्रभाव माथि अध्ययन जारी छ।',
                'body' => 'हिमाली क्षेत्रमा तापमान वृद्धिका कारण...',
                'category' => 'जलवायु परिवर्तन',
                'category_slug' => 'climate-change',
                'category_icon' => '🌦️',
                'author' => 'अमृता राणा',
                'published_at' => 'आज ५:५० बजे',
                'date' => '२०८१ मंसिर १६',
                'reading_time' => '७ मिनेट',
                'views' => 3320,
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'जलवायु',
            ],
            [
                'id' => 106,
                'slug' => 'climate-lakes-risk',
                'title' => 'जलवायु परिवर्तनले हिमाली तालको जोखिम बढायो',
                'excerpt' => 'तापक्रम वृद्धि र अनियमित हिमपातले हिमाली तालको जलस्तरमा पार्ने असरबारे स्थानीय विज्ञहरूले अध्ययन गरिरहेका छन्।',
                'body' => 'तापक्रम वृद्धि र अनियमित हिमपातले...',
                'category' => 'जलवायु परिवर्तन',
                'category_slug' => 'climate-change',
                'category_icon' => '🌦️',
                'author' => 'सरिता भण्डारी',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर १०',
                'reading_time' => '५ मिनेट',
                'views' => 1860,
                'image' => 'https://images.unsplash.com/photo-1433086966358-54859d0ed716?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'जलवायु',
            ],
            [
                'id' => 107,
                'slug' => 'monsoon-shift-agriculture',
                'title' => 'मनसुन चक्रमा परिवर्तनले खेतीपातीमा असर',
                'excerpt' => 'वर्षाको समय र मात्रामा आएको फेरबदलले परम्परागत बाली चक्रमा चुनौती थपेको छ।',
                'body' => 'अनियमित वर्षा र खडेरीका कारण...',
                'category' => 'जलवायु परिवर्तन',
                'category_slug' => 'climate-change',
                'category_icon' => '🌦️',
                'author' => 'कमल अधिकारी',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ९',
                'reading_time' => '४ मिनेट',
                'views' => 1430,
                'image' => 'https://images.unsplash.com/photo-1473448912268-2022ce9509d8?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'जलवायु',
            ],
            [
                'id' => 108,
                'slug' => 'nepal-rivers-water-quality',
                'title' => 'नेपालका प्रमुख नदीहरूमा पानीको गुणस्तर परीक्षण बढ्यो',
                'excerpt' => 'वातावरण विभागले नदी प्रणालीको स्वच्छता मापनका लागि स्वचालित स्टेसन स्थापना गरेको छ।',
                'body' => 'प्रमुख नदीहरूमा प्रदूषण रोकथाम र पानीको गुणस्तर परीक्षण...',
                'category' => 'वातावरण',
                'category_slug' => 'environment',
                'category_icon' => '🌱',
                'author' => 'सुरेश खनाल',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ११',
                'reading_time' => '५ मिनेट',
                'views' => 1650,
                'image' => 'https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'वातावरण',
            ],
            [
                'id' => 109,
                'slug' => 'riverbank-waste-control',
                'title' => 'नदी किनारका बस्तीमा फोहोरमैला नियन्त्रण अभियान',
                'excerpt' => 'स्थानीय समूहहरूले नदी किनारमा फोहोर संकलन र व्यवस्थापन सुधार्न अभियान थालेका छन्।',
                'body' => 'नदी किनारका बस्तीमा फोहोरमैला व्यवस्थापन...',
                'category' => 'वातावरण',
                'category_slug' => 'environment',
                'category_icon' => '🌱',
                'author' => 'सविता पौडेल',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ८',
                'reading_time' => '४ मिनेट',
                'views' => 1240,
                'image' => 'https://images.unsplash.com/photo-1437482078695-73f5ca6c96e2?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'वातावरण',
            ],
            [
                'id' => 110,
                'slug' => 'urban-air-monitoring-centres',
                'title' => 'सहरी क्षेत्रमा वायु प्रदूषण मापन केन्द्र विस्तार',
                'excerpt' => 'सहरी क्षेत्रमा हावाको गुणस्तर प्रत्यक्ष अनुगमन गर्न थप तीन स्टेसन थपिएका छन्।',
                'body' => 'सहरी वायु प्रदूषण न्यूनीकरणका लागि...',
                'category' => 'वातावरण',
                'category_slug' => 'environment',
                'category_icon' => '🌱',
                'author' => 'दीपक जोशी',
                'published_at' => 'गत साता',
                'date' => '२०८१ मंसिर ६',
                'reading_time' => '३ मिनेट',
                'views' => 1380,
                'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80',
                'featured' => false,
                'badge' => 'वातावरण',
            ],
        ];
    }

    private function categoryCards(): array
    {
        return [
            ['name' => 'सहकारी समाचार', 'slug' => 'sahakari-samachar', 'icon' => '🤝', 'count' => 28, 'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'बचत तथा ऋण', 'slug' => 'bachat-rin', 'icon' => '💰', 'count' => 24, 'image' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'आर्थिक समाचार', 'slug' => 'aarthik-samachar', 'icon' => '📈', 'count' => 22, 'image' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'नीति तथा नियम', 'slug' => 'sahakari-niti-niyam', 'icon' => '📜', 'count' => 18, 'image' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'सहकारी शिक्षा', 'slug' => 'sahakari-shiksha', 'icon' => '📚', 'count' => 19, 'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'सफलता कथा', 'slug' => 'safalta-katha', 'icon' => '🌟', 'count' => 16, 'image' => 'https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'वन संरक्षण', 'slug' => 'forest-conservation', 'icon' => '🌲', 'count' => 12, 'image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'वन्यजन्तु', 'slug' => 'wildlife', 'icon' => '🦏', 'count' => 10, 'image' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'वातावरण', 'slug' => 'environment', 'icon' => '🌱', 'count' => 8, 'image' => 'https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=900&q=80'],
            ['name' => 'जलवायु परिवर्तन', 'slug' => 'climate-change', 'icon' => '🌦️', 'count' => 9, 'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80'],
        ];
    }

    private function galleryItems(): array
    {
        return [
            ['title' => 'हिमाली वन', 'category' => 'वन संरक्षण', 'image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=900&q=80'],
            ['title' => 'सहकारी वार्षिक साधारण सभा', 'category' => 'कार्यक्रम तथा गतिविधि', 'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=80'],
            ['title' => 'ग्रामीण महिला साक्षरता तालिम', 'category' => 'सहकारी शिक्षा', 'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=900&q=80'],
            ['title' => 'सामूहिक कृषि परियोजना अवलोकन', 'category' => 'सफलता कथा', 'image' => 'https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=900&q=80'],
            ['title' => 'सहकारी नेतृत्व गोष्ठी', 'category' => 'सहकारी समाचार', 'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80'],
            ['title' => 'डिजिटल बैंकिङ अभिमुखीकरण', 'category' => 'बचत तथा ऋण', 'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=900&q=80'],
            ['title' => 'उत्कृष्ट सहकारी उद्यमी सम्मान', 'category' => 'सफलता कथा', 'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=900&q=80'],
        ];
    }

    private function homeHighlights(): array
    {
        return [
            ['title' => 'वन निगरानी', 'slug' => 'forest-conservation', 'label' => 'Field Report', 'icon' => '🌲', 'image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=600&q=80', 'description' => 'वन क्षेत्रको दृश्य स्थिति र नवाचार'],
            ['title' => 'प्रकृति पर्यटन', 'slug' => 'national-park', 'label' => 'Travel Guide', 'icon' => '🦌', 'image' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=600&q=80', 'description' => 'पर्यटन र संरक्षण बीचको संतुलन'],
            ['title' => 'जल संरक्षण', 'slug' => 'environment', 'label' => 'Water Watch', 'icon' => '💧', 'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=600&q=80', 'description' => 'नदी र जलाशयको स्थिरता'],
            ['title' => 'वन्यजन्तु', 'slug' => 'wildlife', 'label' => 'Wildlife', 'icon' => '🦏', 'image' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=600&q=80', 'description' => 'जीवविविधता र आवास संरक्षण'],
        ];
    }

    private function teamMembers(): array
    {
        return [
            ['name' => 'माधवप्रसाद दाहाल', 'role' => 'प्रधान सम्पादक (Chief Editor)', 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'सुनिता श्रेष्ठ', 'role' => 'वरिष्ठ वित्तीय रिपोर्टर (Senior Reporter)', 'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'अनिल खड्का', 'role' => 'सहकारी अनुसन्धान तथा विश्लेषण प्रमुख', 'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80'],
        ];
    }

    public function home()
    {
        $publishedStories = News::query()
            ->with(['category', 'authorProfile'])
            ->where('status', 'published')
            ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
            ->latest()
            ->get();

        $fallbackNews = collect($this->newsItems());

        if ($publishedStories->isNotEmpty()) {
            $dbCards = $publishedStories->map(fn (News $story): array => $this->newsCardData($story));
            $existingSlugs = $dbCards->pluck('slug')->all();
            $mergedStories = $dbCards->concat(
                $fallbackNews->reject(fn (array $item): bool => in_array($item['slug'], $existingSlugs, true))
            )->values();

            $featuredStory = $dbCards->firstWhere('featured', true)
                ?? $dbCards->sortByDesc('views')->first()
                ?? $fallbackNews->firstWhere('featured', true);
        } else {
            $mergedStories = $fallbackNews;
            $featuredStory = $fallbackNews->firstWhere('featured', true) ?? $fallbackNews->first();
        }

        $latestStories = $mergedStories
            ->reject(fn (array $story): bool => $featuredStory !== null && $story['slug'] === $featuredStory['slug'])
            ->values();

        $featured = $featuredStory;
        $sideFeatures = $latestStories->take(3)->all();
        $latestItems = $latestStories->take(6)->all();
        $trending = $mergedStories
            ->sortByDesc('views')
            ->take(5)
            ->values()
            ->all();

        $breakingNews = $mergedStories
            ->where('is_breaking', true)
            ->pluck('title')
            ->all();

        if (empty($breakingNews)) {
            $breakingNews = $mergedStories->take(5)->pluck('title')->all();
        }

        // Section slices for homepage
        $cooperativeNews = $mergedStories->filter(function (array $s) {
            return in_array($s['category_slug'], ['sahakari-samachar', 'bachat-rin', 'sahakari-niti-niyam'], true);
        })->take(4)->values()->all();

        $financialNews = $mergedStories->filter(function (array $s) {
            return in_array($s['category_slug'], ['aarthik-samachar', 'banking-samachar'], true);
        })->take(4)->values()->all();

        $policyNews = $mergedStories->filter(function (array $s) {
            return in_array($s['category_slug'], ['sahakari-niti-niyam', 'sarkari-suchana'], true);
        })->take(3)->values()->all();

        $educationNews = $mergedStories->filter(function (array $s) {
            return in_array($s['category_slug'], ['sahakari-shiksha'], true);
        })->take(3)->values()->all();

        $successStories = $mergedStories->filter(function (array $s) {
            return in_array($s['category_slug'], ['safalta-katha'], true);
        })->take(3)->values()->all();

        $opinions = $mergedStories->filter(function (array $s) {
            return in_array($s['category_slug'], ['bichar-bishleshan', 'antarwarta'], true);
        })->take(3)->values()->all();

        $heroSliderStories = $mergedStories->take(3)->all();

        $currentTime = now();
        $homeAdvertisements = Advertisement::query()
            ->where('active', true)
            ->where(function ($query) use ($currentTime) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $currentTime);
            })
            ->where(function ($query) use ($currentTime) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', $currentTime);
            })
            ->latest()
            ->get()
            ->groupBy('position');

        $homeVideos = News::query()
            ->where('status', 'published')
            ->where('media_type', 'video')
            ->whereNotNull('image_url')
            ->latest()
            ->limit(3)
            ->get(['title', 'image_url']);

        return view('home', [
            'featured' => $featured,
            'sideFeatures' => $sideFeatures,
            'latest' => $latestItems,
            'trending' => $trending,
            'categories' => $this->homeCategoryCards($publishedStories),
            'breakingNews' => $breakingNews,
            'gallery' => array_slice($this->galleryItems(), 0, 6),
            'homeAdvertisements' => $homeAdvertisements,
            'insights' => $this->homeHighlights(),
            'cooperativeNews' => $cooperativeNews,
            'financialNews' => $financialNews,
            'policyNews' => $policyNews,
            'educationNews' => $educationNews,
            'successStories' => $successStories,
            'opinions' => $opinions,
            'heroSliderStories' => $heroSliderStories,
            'homeVideos' => $homeVideos,
        ]);
    }

    private function newsCardData(News $story): array
    {
        $categorySlug = $story->category?->slug ?: 'sahakari-samachar';
        $mediaType = in_array($story->media_type, self::MEDIA_TYPES, true) ? $story->media_type : 'image';
        $mediaUrl = $this->resolveStoryImage($story->image_url, $categorySlug);

        return [
            'id' => $story->id,
            'slug' => $story->slug,
            'title' => $story->title,
            'title_en' => $story->title_en ?? '',
            'excerpt' => $story->excerpt ?? '',
            'body' => $story->content ?? '',
            'category' => $story->category?->name ?? 'सहकारी समाचार',
            'category_slug' => $categorySlug,
            'category_icon' => $this->categoryIcon($categorySlug),
            'author' => $story->authorProfile?->name ?? $story->author ?? 'सम्पादकीय समूह',
            'author_photo' => $story->authorProfile?->photo_path
                ? Storage::disk('public')->url($story->authorProfile->photo_path)
                : null,
            'reporter' => $story->reporter ?? '',
            'published_at' => $story->created_at?->format('M d, Y') ?? '',
            'date' => $story->created_at?->format('M d, Y') ?? '',
            'reading_time' => $story->readTime(),
            'views' => (int) $story->views,
            'image' => $mediaType === 'video' ? $this->defaultStoryImage($categorySlug) : $mediaUrl,
            'media_type' => $mediaType,
            'media_url' => $mediaUrl,
            'featured' => (bool) $story->featured,
            'is_breaking' => (bool) $story->is_breaking,
            'badge' => $story->category?->name ?? 'समाचार',
        ];
    }

    private function resolveStoryImage(?string $imageUrl, string $categorySlug): string
    {
        if ($imageUrl && ! str_contains($imageUrl, 'fev icon.png') && ! str_contains($imageUrl, '/image/samples/')) {
            return str_starts_with($imageUrl, 'http://') || str_starts_with($imageUrl, 'https://')
                ? $imageUrl
                : asset(ltrim($imageUrl, '/'));
        }

        return $this->defaultStoryImage($categorySlug);
    }

    private function defaultStoryImage(string $categorySlug): string
    {
        return match ($categorySlug) {
            'bachat-rin' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=1200&q=80',
            'aarthik-samachar', 'banking-samachar' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1200&q=80',
            'sahakari-niti-niyam', 'sarkari-suchana' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=1200&q=80',
            'sahakari-shiksha' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
            'safalta-katha' => 'https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=1200&q=80',
            'bichar-bishleshan', 'antarwarta' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
            default => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=80',
        };
    }

    private function homeCategoryCards(Collection $publishedStories): array
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['news as published_news_count' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('order')
            ->orderBy('id')
            ->take(6)
            ->get();

        if ($categories->isEmpty()) {
            return $this->categoryCards();
        }

        $storiesByCategory = $publishedStories->groupBy('category_id');

        return $categories->map(function (Category $category) use ($storiesByCategory): array {
            $categoryStories = $storiesByCategory->get($category->id, collect());
            $representativeStory = $categoryStories->sortByDesc('views')->first();

            return [
                'name' => $category->name,
                'slug' => $category->slug,
                'icon' => $this->categoryIcon($category->slug),
                'count' => (int) $category->published_news_count,
                'image' => $representativeStory ? $this->resolveStoryImage($representativeStory->image_url, $category->slug) : $this->defaultStoryImage($category->slug),
            ];
        })->all();
    }

    private function categoryIcon(string $slug): string
    {
        return match ($slug) {
            'sahakari-samachar' => '🤝',
            'bachat-rin' => '💰',
            'aarthik-samachar' => '📈',
            'banking-samachar' => '🏦',
            'sahakari-niti-niyam' => '📜',
            'sarkari-suchana' => '📢',
            'sahakari-shiksha' => '📚',
            'bichar-bishleshan' => '💡',
            'safalta-katha' => '🌟',
            'antarwarta' => '🎙️',
            'karyakram-gatibidhi' => '📅',
            'international-cooperative' => '🌐',
            default => '📰',
        };
    }

    public function showNews(string $slug)
    {
        $story = News::query()
            ->with(['category', 'authorProfile'])
            ->where('status', 'published')
            ->where('slug', $slug)
            ->first();

        if ($story) {
            if ($story->media_type === 'video') {
                return redirect()->to(route('home').'#videos');
            }

            // Increment view count
            $story->increment('views');

            $article = $this->newsCardData($story);
            $related = News::query()
                ->with(['category', 'authorProfile'])
                ->where('status', 'published')
                ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
                ->where('category_id', $story->category_id)
                ->whereKeyNot($story->id)
                ->latest()
                ->take(3)
                ->get()
                ->map(fn (News $relatedStory): array => $this->newsCardData($relatedStory))
                ->all();
            $mostRead = News::query()
                ->with(['category', 'authorProfile'])
                ->where('status', 'published')
                ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
                ->whereKeyNot($story->id)
                ->orderByDesc('views')
                ->take(6)
                ->get()
                ->map(fn (News $popularStory): array => $this->newsCardData($popularStory))
                ->all();

            // 1. तपाईंलाई मन पर्न सक्छ (6 related articles by category, tags, and topic)
            $tagKeywords = collect(explode(',', (string) ($story->tags ?? '')))
                ->map(fn (string $tag): string => trim($tag))
                ->filter()
                ->values();

            $recommendedCollection = News::query()
                ->with(['category', 'authorProfile'])
                ->where('status', 'published')
                ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
                ->whereKeyNot($story->id)
                ->where(function ($query) use ($story, $tagKeywords): void {
                    if ($story->category_id) {
                        $query->where('category_id', $story->category_id);
                    }
                    foreach ($tagKeywords as $tag) {
                        $query->orWhere('tags', 'like', "%{$tag}%")
                            ->orWhere('title', 'like', "%{$tag}%");
                    }
                })
                ->latest()
                ->take(6)
                ->get();

            if ($recommendedCollection->count() < 6) {
                $existingIds = $recommendedCollection->pluck('id')->push($story->id)->all();
                $fillers = News::query()
                    ->with(['category', 'authorProfile'])
                    ->where('status', 'published')
                    ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
                    ->whereNotIn('id', $existingIds)
                    ->latest()
                    ->take(6 - $recommendedCollection->count())
                    ->get();
                $recommendedCollection = $recommendedCollection->concat($fillers);
            }

            $recommendedForYou = $recommendedCollection
                ->map(fn (News $item): array => $this->newsCardData($item))
                ->all();

            // 2. छुटाउनुभयो कि ? (6 popular/latest articles excluding current & recommended)
            $excludedIds = $recommendedCollection->pluck('id')->push($story->id)->unique()->values()->all();
            $missedStories = News::query()
                ->with(['category', 'authorProfile'])
                ->where('status', 'published')
                ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
                ->whereNotIn('id', $excludedIds)
                ->orderByDesc('views')
                ->latest()
                ->take(6)
                ->get()
                ->map(fn (News $item): array => $this->newsCardData($item))
                ->all();
        } else {
            $news = $this->newsItems();
            $article = collect($news)->firstWhere('slug', $slug) ?? $news[0];
            $related = collect($news)
                ->where('category', $article['category'])
                ->reject(fn ($item) => $item['id'] === $article['id'])
                ->take(3)
                ->values()
                ->all();
            $mostRead = collect($news)
                ->reject(fn (array $item): bool => $item['slug'] === $article['slug'])
                ->sortByDesc('views')
                ->take(6)
                ->values()
                ->all();

            $otherNews = collect($news)->reject(fn (array $item): bool => $item['slug'] === $article['slug']);
            $recommendedPool = $otherNews
                ->where('category', $article['category'])
                ->take(6);
            if ($recommendedPool->count() < 6) {
                $usedSlugs = $recommendedPool->pluck('slug')->all();
                $recommendedPool = $recommendedPool->concat(
                    $otherNews->reject(fn (array $item): bool => in_array($item['slug'], $usedSlugs, true))
                        ->take(6 - $recommendedPool->count())
                );
            }
            $recommendedForYou = $recommendedPool->values()->all();

            $recommendedSlugs = collect($recommendedForYou)->pluck('slug')->all();
            $missedStories = $otherNews
                ->reject(fn (array $item): bool => in_array($item['slug'], $recommendedSlugs, true))
                ->sortByDesc('views')
                ->take(6)
                ->values()
                ->all();
        }

        $comments = ArticleComment::query()
            ->where('article_slug', $article['slug'])
            ->where('is_approved', true)
            ->latest()
            ->get();

        return view('news.show', [
            'article' => $article,
            'related' => $related,
            'mostRead' => $mostRead,
            'recommendedForYou' => $recommendedForYou,
            'missedStories' => $missedStories,
            'comments' => $comments,
        ]);
    }

    public function storeNewsComment(Request $request, string $slug)
    {
        $isPublishedArticle = News::query()
            ->where('status', 'published')
            ->where('slug', $slug)
            ->exists();
        $isFallbackArticle = collect($this->newsItems())
            ->contains(fn (array $article): bool => $article['slug'] === $slug);

        abort_unless($isPublishedArticle || $isFallbackArticle, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        ArticleComment::create([
            'article_slug' => $slug,
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'body' => $validated['body'],
            'is_approved' => true, // default approved or awaiting moderation
        ]);

        return redirect()->to(route('news.show', $slug).'#comments')->with('success', 'तपाईंको प्रतिक्रिया सफलतापूर्वक दर्ता भयो। धन्यवाद!');
    }

    public function subscribeNewsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        NewsletterSubscriber::query()->firstOrCreate(
            ['email' => strtolower(trim($validated['email']))],
            ['is_active' => true]
        );

        return back()->with('newsletter_success', 'धन्यवाद! तपाईं सहकारी खबरको नियमित सूचना तथा न्युजलेटरमा जोडिनुभएको छ।');
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->input('q', ''));
        $category = $request->input('category', 'all');
        $normalizedQuery = strtolower($query);

        $publishedStories = News::query()
            ->with(['category', 'authorProfile'])
            ->where('status', 'published')
            ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
            ->latest()
            ->get();

        $fallbackItems = collect($this->newsItems());

        if ($publishedStories->isNotEmpty()) {
            $dbItems = $publishedStories->map(fn (News $story): array => $this->newsCardData($story));
            $existingSlugs = $dbItems->pluck('slug')->all();
            $pool = $dbItems->concat(
                $fallbackItems->reject(fn (array $item): bool => in_array($item['slug'], $existingSlugs, true))
            )->values();
        } else {
            $pool = $fallbackItems;
        }

        if ($normalizedQuery !== '') {
            $pool = $pool->filter(function (array $item) use ($normalizedQuery): bool {
                $searchableText = implode(' ', [
                    $item['title'],
                    $item['excerpt'],
                    $item['category'],
                    $item['category_slug'],
                    $item['author'],
                ]);

                return str_contains(strtolower($searchableText), $normalizedQuery);
            })->values();
        }

        if ($category !== 'all' && $category !== '') {
            $pool = $pool->filter(function (array $item) use ($category): bool {
                return $item['category'] === $category
                    || $item['category_slug'] === $category;
            })->values();
        }

        $allCategories = Category::query()->where('is_active', true)->orderBy('name')->pluck('name')->all();
        if (empty($allCategories)) {
            $allCategories = collect($this->categoryCards())->pluck('name')->all();
        }

        return view('search', [
            'query' => $query,
            'category' => $category,
            'results' => $pool->all(),
            'categories' => $allCategories,
        ]);
    }

    public function about()
    {
        $aboutPage = Page::query()->where('slug', 'about-us')->first();

        return view('about', [
            'team' => $this->teamMembers(),
            'aboutContent' => $aboutPage?->content,
            'stats' => [
                ['label' => 'नेपालभरका सहकारी संस्था', 'value' => '३०,०००+'],
                ['label' => 'आबद्ध सदस्य संख्या', 'value' => '७३ लाख+'],
                ['label' => 'कुल बचत परिचालन', 'value' => '४.७ खर्ब'],
                ['label' => 'ऋण लगानी तथा उद्यम', 'value' => '४.२ खर्ब'],
            ],
        ]);
    }

    public function contact()
    {
        return view('contact');
    }

    public function editorialPolicy()
    {
        $page = Page::query()->where('slug', 'editorial-policy')->first();

        return view('editorial-policy', [
            'page' => $page,
        ]);
    }

    public function advertise()
    {
        $page = Page::query()->where('slug', 'advertise-with-us')->first();

        return view('advertise', [
            'page' => $page,
        ]);
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function terms()
    {
        return view('terms');
    }

    public function support()
    {
        return view('support');
    }

    public function gallery()
    {
        $allMedia = News::query()
            ->whereNotNull('image_url')
            ->where('status', 'published')
            ->where('media_type', 'image')
            ->latest()
            ->take(24)
            ->get();

        $items = $allMedia->isNotEmpty()
            ? $allMedia->map(fn (News $n) => [
                'title' => $n->title,
                'category' => $n->category?->name ?? 'सहकारी गतिविधि',
                'image' => $n->image_url,
            ])->all()
            : $this->galleryItems();

        return view('gallery', [
            'galleryItems' => $items,
            'categories' => collect($this->categoryCards())->pluck('name')->all(),
        ]);
    }

    public function category(string $slug)
    {
        $articlesPerPage = 2;
        $slug = in_array($slug, ['wildlife', 'mukhy-samachar'], true)
            ? 'sahakari-samachar'
            : $slug;

        $categoriesMap = [
            'sahakari-samachar' => [
                'title' => 'सहकारी समाचार',
                'description' => 'नेपालभरका सहकारी संस्था, अभियान, महासंघ र स्थानीय विकासका गतिविधिबारे ताजा समाचार।',
                'hero' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=80',
            ],
            'bachat-rin' => [
                'title' => 'बचत तथा ऋण',
                'description' => 'बचत तथा ऋण सहकारी, ब्याजदर, तरलता व्यवस्थापन, बचतकर्ता सुरक्षा र वित्तीय विश्लेषण।',
                'hero' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=1200&q=80',
            ],
            'aarthik-samachar' => [
                'title' => 'आर्थिक समाचार',
                'description' => 'राष्ट्रिय अर्थतन्त्र, बजेट, व्यापार, लगानी, उत्पादन तथा उद्यमशीलताका मुख्य खबरहरू।',
                'hero' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=1200&q=80',
            ],
            'banking-samachar' => [
                'title' => 'बैंकिङ समाचार',
                'description' => 'नेपाल राष्ट्र बैंक, वाणिज्य बैंक, विकास बैंक र वित्तीय बजारका नीतिगत अपडेटहरू।',
                'hero' => 'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?auto=format&fit=crop&w=1200&q=80',
            ],
            'sahakari-niti-niyam' => [
                'title' => 'सहकारी नीति तथा नियम',
                'description' => 'सहकारी ऐन, नियमावली, सरकारी निर्देशन, मापदण्ड र कानुनी सुधारका विषयहरू।',
                'hero' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=1200&q=80',
            ],
            'sarkari-suchana' => [
                'title' => 'सरकारी सूचना',
                'description' => 'सहकारी विभाग, मन्त्रालय तथा नियामक निकायका आधिकारिक सूचना तथा परिपत्रहरू।',
                'hero' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80',
            ],
            'sahakari-shiksha' => [
                'title' => 'सहकारी शिक्षा',
                'description' => 'वित्तीय साक्षरता, सुशासन, सहकारी सिद्धान्त र सदस्य सचेतना सम्बन्धी ज्ञानवर्धक सामग्री।',
                'hero' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
            ],
            'safalta-katha' => [
                'title' => 'सफलता कथा',
                'description' => 'सहकारीको माध्यमबाट आत्मनिर्भर बनेका उद्यमी, कृषक र उदाहरणीय संस्थाका वास्तविक कथाहरू।',
                'hero' => 'https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=1200&q=80',
            ],
            'bichar-bishleshan' => [
                'title' => 'विचार तथा विश्लेषण',
                'description' => 'सहकारी विज्ञ, अर्थशास्त्री र अभियानकर्मीहरूका विश्लेषणात्मक लेख, धारणा र स्तम्भ।',
                'hero' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        // Fallback for old slugs
        $fallbackCategory = $categoriesMap[$slug] ?? [
            'title' => 'सहकारी समाचार',
            'description' => 'सहकारी तथा वित्तीय क्षेत्रका ताजा समाचार तथा सूचनाहरू।',
            'hero' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=80',
        ];

        $databaseCategory = Category::query()->where('slug', $slug)->first();

        if ($databaseCategory) {
            $databaseStories = $databaseCategory->news()
                ->with(['category', 'authorProfile'])
                ->where('status', 'published')
                ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
                ->latest()
                ->paginate($articlesPerPage)
                ->withQueryString();
            $databaseStories->setCollection(
                $databaseStories->getCollection()->map(fn (News $story): array => $this->newsCardData($story))
            );
            $heroImage = $this->resolveStoryImage(
                $databaseCategory->news()
                    ->where('status', 'published')
                    ->where(function ($query) {
                        $query->where('media_type', 'image')->orWhereNull('media_type');
                    })
                    ->orderByDesc('views')
                    ->value('image_url'),
                $databaseCategory->slug
            );

            $categoryData = [
                'title' => $databaseCategory->name,
                'description' => $databaseCategory->description ?: ($fallbackCategory['description'] ?? 'ताजा समाचार - '.$databaseCategory->name),
                'hero' => $heroImage,
            ];

            $filteredFallback = array_values(array_filter($this->newsItems(), fn ($item) => ($item['category_slug'] ?? '') === $slug));
            $articles = $databaseStories->total() > 0
                ? $databaseStories
                : $this->paginateArray(! empty($filteredFallback) ? $filteredFallback : $this->newsItems(), $articlesPerPage);

            return view('category', [
                'category' => $categoryData,
                'articles' => $articles,
            ]);
        }

        $filtered = array_values(array_filter($this->newsItems(), fn ($item) => ($item['category_slug'] ?? '') === $slug));
        if (empty($filtered)) {
            $filtered = $this->newsItems();
        }
        $articles = $this->paginateArray($filtered, $articlesPerPage);

        return view('category', [
            'category' => $fallbackCategory,
            'articles' => $articles,
        ]);
    }

    // ==========================================
    // ADMIN NEWSROOM CONTROLLER METHODS
    // ==========================================

    public function adminDashboard()
    {
        $now = now();
        $from = $now->copy()->subMonths(11)->startOfMonth();
        $monthlyRows = News::query()
            ->whereBetween('created_at', [$from, $now])
            ->selectRaw("strftime('%Y-%m', created_at) AS month_key, COUNT(*) AS article_count, COALESCE(SUM(views), 0) AS total_views")
            ->groupBy('month_key')
            ->get()
            ->keyBy('month_key');

        $monthlyNews = collect(range(0, 11))->map(function (int $offset) use ($from, $monthlyRows): array {
            $month = $from->copy()->addMonths($offset);
            $row = $monthlyRows->get($month->format('Y-m'));

            return [
                'label' => $month->format('M'),
                'articles' => (int) ($row?->article_count ?? 0),
                'views' => (int) ($row?->total_views ?? 0),
            ];
        })->all();

        $publishedToday = News::query()->where('status', 'published')->whereDate('created_at', $now->toDateString());
        $totalViews = (int) News::query()->sum('views');
        $categoryStats = Category::query()
            ->withCount(['news as published_count' => fn ($query) => $query->where('status', 'published')])
            ->withSum(['news as total_views' => fn ($query) => $query->where('status', 'published')], 'views')
            ->orderByDesc('published_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'newsCount' => News::query()->count(),
            'publishedCount' => News::query()->where('status', 'published')->count(),
            'userCount' => User::query()->count(),
            'categoryCount' => Category::query()->count(),
            'viewCount' => $totalViews,
            'publishedToday' => $publishedToday->count(),
            'todayViews' => (int) News::query()->where('status', 'published')->whereDate('created_at', $now->toDateString())->sum('views'),
            'subscribersCount' => NewsletterSubscriber::query()->count(),
            'commentsCount' => ArticleComment::query()->count(),
            'monthlyNews' => $monthlyNews,
            'categoryStats' => $categoryStats,
            'maxMonthlyNews' => max(1, max(array_column($monthlyNews, 'articles'))),
            'maxCategoryViews' => max(1, (int) $categoryStats->max('total_views')),
            'userName' => Auth::user()->name ?? 'Admin User',
            'lastLogin' => Auth::user()?->last_login_at?->format('M d, Y, h:i A') ?? 'No record yet',
        ]);
    }

    private const ARTICLE_SORT_COLUMNS = ['title', 'category', 'author', 'status', 'read_time', 'views'];

    public function adminArticles()
    {
        $search = trim((string) request('search', ''));
        $categoryId = request('category_id');
        $statusFilter = (string) request('status', '');
        $authorFilter = trim((string) request('author', ''));
        $perPage = (int) request('per_page', 10);

        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $sortKey = (string) request('sort', '');
        $sortKey = in_array($sortKey, self::ARTICLE_SORT_COLUMNS, true) ? $sortKey : '';
        $sortDirection = request('dir') === 'asc' ? 'asc' : 'desc';

        $query = News::query()
            ->with(['category', 'authorProfile'])
            ->where(fn ($query) => $query->whereNull('news.media_type')->orWhere('news.media_type', '!=', 'video'))
            ->select('news.*');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('news.title', 'like', '%'.$search.'%')
                    ->orWhere('news.slug', 'like', '%'.$search.'%')
                    ->orWhere('news.author', 'like', '%'.$search.'%');
            });
        }

        if ($categoryId !== null && $categoryId !== '') {
            $query->where('news.category_id', $categoryId);
        }

        if (in_array($statusFilter, ['draft', 'published', 'pending'], true)) {
            $query->where('news.status', $statusFilter);
        }

        if ($authorFilter !== '') {
            $query->where('news.author', $authorFilter);
        }

        if ($sortKey === 'category') {
            $query->leftJoin('categories', 'categories.id', '=', 'news.category_id')
                ->orderBy('categories.name', $sortDirection)
                ->orderBy('news.id', 'desc');
        } elseif ($sortKey === 'read_time') {
            $query->orderByRaw(
                '(LENGTH(news.title) + LENGTH(COALESCE(news.excerpt, \'\')) + LENGTH(COALESCE(news.content, \'\'))) '.$sortDirection
            )->orderBy('news.id', 'desc');
        } elseif ($sortKey !== '') {
            $query->orderBy('news.'.$sortKey, $sortDirection)->orderBy('news.id', 'desc');
        } else {
            $query->latest();
        }

        $items = $query->paginate($perPage)->withQueryString();

        $sortLinks = [];
        foreach (self::ARTICLE_SORT_COLUMNS as $column) {
            $nextDirection = ($column === $sortKey && $sortDirection === 'asc') ? 'desc' : 'asc';
            $sortLinks[$column] = request()->fullUrlWithQuery([
                'sort' => $column,
                'dir' => $nextDirection,
                'page' => null,
            ]);
        }

        $authors = News::query()
            ->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))
            ->whereNotNull('author')
            ->where('author', '!=', '')
            ->distinct()
            ->orderBy('author')
            ->pluck('author');

        return $this->adminSection('Articles', 'Newsroom content and publishing pipeline', [
            ['label' => 'Total articles', 'value' => (string) News::query()->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))->count(), 'meta' => 'all time'],
            ['label' => 'Drafts', 'value' => (string) News::query()->where(fn ($query) => $query->whereNull('media_type')->orWhere('media_type', '!=', 'video'))->where('status', 'draft')->count(), 'meta' => 'awaiting review'],
        ], $items, 'articles', [
            'tableColumns' => ['Thumbnail', 'Title', 'Category', 'Author', 'Status', 'Read Time', 'Views', 'Actions'],
            'categories' => Category::query()->orderBy('name')->get(),
            'authors' => $authors,
            'authorProfiles' => Author::query()->orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'category_id' => (string) $categoryId,
                'status' => $statusFilter,
                'author' => $authorFilter,
            ],
            'activeFilters' => $search !== ''
                || ($categoryId !== null && $categoryId !== '')
                || in_array($statusFilter, ['draft', 'published', 'pending'], true)
                || $authorFilter !== '',
            'sortKey' => $sortKey,
            'sortDirection' => $sortDirection,
            'sortLinks' => $sortLinks,
            'perPage' => $perPage,
        ]);
    }

    public function createArticle()
    {
        return $this->adminSection('Add article', 'Write a new story. The article list stays on its own page.', [], collect(), 'article-create', [
            'categories' => Category::query()->orderBy('name')->get(),
            'authorProfiles' => Author::query()->orderBy('name')->get(),
        ]);
    }

    public function editArticle(int $id)
    {
        return $this->adminSection('Edit article', 'Update the story details and publishing status', [], collect(), 'article-edit', [
            'article' => News::query()->with(['category', 'authorProfile'])->findOrFail($id),
            'categories' => Category::query()->orderBy('name')->get(),
            'authorProfiles' => Author::query()->orderBy('name')->get(),
        ]);
    }

    public function storeArticle(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:news'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'status' => ['required', 'in:draft,published,pending'],
            'image_url' => ['nullable', 'url'],
            'author' => ['nullable', 'string', 'max:255'],
            'reporter' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'string', 'max:255'],
            'featured' => ['nullable', 'boolean'],
            'is_breaking' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string'],
        ]);

        $authorId = $validated['author_id'] ?? null;
        $authorName = $authorId !== null
            ? Author::findOrFail($authorId)->name
            : ($validated['author'] ?? Auth::user()->name);

        News::create([
            ...$validated,
            'author_id' => $authorId,
            'author' => $authorName,
            'featured' => $request->boolean('featured'),
            'is_breaking' => $request->boolean('is_breaking'),
            'views' => 0,
        ]);

        return redirect()->route('admin.articles')->with('success', 'Article created successfully.');
    }

    public function updateArticle(Request $request, int $id)
    {
        $article = News::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:news,slug,'.$article->id],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'status' => ['required', 'in:draft,published,pending'],
            'image_url' => ['nullable', 'url'],
            'author' => ['nullable', 'string', 'max:255'],
            'reporter' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string'],
        ]);

        $authorId = array_key_exists('author_id', $validated)
            ? $validated['author_id']
            : $article->author_id;
        $authorName = $authorId !== null
            ? Author::findOrFail($authorId)->name
            : ($validated['author'] ?? $article->author);

        $article->update([
            ...$validated,
            'author_id' => $authorId,
            'author' => $authorName,
            'featured' => $request->boolean('featured'),
            'is_breaking' => $request->boolean('is_breaking'),
        ]);

        return redirect()->back()->with('success', 'Article updated successfully.');
    }

    public function toggleArticleStatus(int $id)
    {
        $article = News::findOrFail($id);
        $article->update([
            'status' => $article->status === 'published' ? 'draft' : 'published',
        ]);

        return redirect()->back()->with('success', 'Article marked as '.$article->status.'.');
    }

    public function toggleArticleFeatured(int $id)
    {
        $article = News::findOrFail($id);
        $article->update(['featured' => ! $article->featured]);

        return redirect()->back()->with('success', $article->featured ? 'Article featured on homepage.' : 'Article removed from featured.');
    }

    public function toggleArticleBreaking(int $id)
    {
        $article = News::findOrFail($id);
        $article->update(['is_breaking' => ! $article->is_breaking]);

        return redirect()->back()->with('success', $article->is_breaking ? 'Article marked as breaking news.' : 'Article removed from breaking news.');
    }

    public function deleteArticle(int $id)
    {
        $article = News::findOrFail($id);
        $article->delete();

        return redirect()->route('admin.articles')->with('success', 'Article deleted.');
    }

    public function adminCategories(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        $items = Category::query()->withCount('news')->orderBy('order')->orderBy('id')->paginate($perPage)->withQueryString();

        return $this->adminSection('Categories', 'Editorial sections and topic coverage', [], $items, 'categories', [
            'tableColumns' => ['Name', 'News count', 'Status', 'Actions'],
        ]);
    }

    public function createCategory()
    {
        return $this->adminSection('Add category', 'Create a category on its own page.', [], collect(), 'category-create');
    }

    public function editCategory(int $id)
    {
        return $this->adminSection('Edit category', 'Update the category name and description', [], collect(), 'category-edit', [
            'category' => Category::query()->findOrFail($id),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories'],
            'description' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
        ]);

        Category::create([
            ...$validated,
            'order' => $validated['order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, int $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug,'.$category->id],
            'description' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories')->with('success', 'Category updated.');
    }

    public function deleteCategory(int $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories')->with('success', 'Category deleted.');
    }

    public function adminGallery(Request $request)
    {
        $requestedType = (string) request('type', '');
        $typeFilter = in_array($requestedType, self::MEDIA_TYPES, true) ? $requestedType : '';
        $perPage = $this->resolveAdminPerPage($request, 6);

        $mediaCounts = News::query()
            ->whereNotNull('image_url')
            ->selectRaw('media_type, COUNT(*) AS total')
            ->groupBy('media_type')
            ->pluck('total', 'media_type');

        $items = News::query()
            ->whereNotNull('image_url')
            ->when($typeFilter !== '', fn ($query) => $query->where('media_type', $typeFilter))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $otherMedia = (int) ($mediaCounts['audio'] ?? 0) + (int) ($mediaCounts['document'] ?? 0);

        return $this->adminSection('Gallery', 'Upload, preview, filter, and delete media', [
            ['label' => 'Photos', 'value' => (string) ($mediaCounts['image'] ?? 0), 'meta' => 'image files'],
            ['label' => 'Videos', 'value' => (string) ($mediaCounts['video'] ?? 0), 'meta' => 'video files'],
            ['label' => 'Other media', 'value' => (string) $otherMedia, 'meta' => 'audio and documents'],
        ], $items, 'gallery', [
            'tableColumns' => ['Title', 'Category', 'Image', 'Status'],
            'categories' => Category::query()->orderBy('name')->get(),
            'mediaTypes' => self::MEDIA_TYPES,
            'mediaCounts' => $mediaCounts,
            'mediaTotal' => (int) array_sum($mediaCounts->all()),
            'typeFilter' => $typeFilter,
            'filters' => ['type' => $typeFilter],
            'activeFilters' => $typeFilter !== '',
        ]);
    }

    public function createGallery()
    {
        return $this->adminSection('Add media', 'Upload a file on its own page.', [], collect(), 'gallery-create', [
            'categories' => Category::query()->orderBy('name')->get(),
            'mediaTypes' => self::MEDIA_TYPES,
        ]);
    }

    public function storeGallery(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:news'],
            'media' => ['nullable', 'file', 'max:20480'],
            'image_url' => ['nullable', 'string', 'max:2048', 'url'],
            'media_type' => ['nullable', 'in:'.implode(',', self::MEDIA_TYPES)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'status' => ['nullable', 'in:draft,published,pending'],
        ]);

        $file = $request->file('media');
        $mediaUrl = $validated['image_url'] ?? null;
        $selectedMediaType = $validated['media_type'] ?? null;

        if (! $file && ! $mediaUrl) {
            return back()->withErrors(['media' => 'Choose a file to upload or paste a media URL.'])->withInput();
        }

        if ($file) {
            $path = $file->store('media', 'public');
            $mediaUrl = '/storage/'.$path;
            $mediaType = $selectedMediaType
                ?? $this->mediaTypeFromMime($file->getMimeType())
                ?? $this->mediaTypeFromExtension($file->getClientOriginalExtension())
                ?? 'document';
        } else {
            $mediaType = $selectedMediaType ?? $this->mediaTypeFromUrl($mediaUrl);
        }

        unset($validated['media']);

        News::create([
            ...$validated,
            'image_url' => $mediaUrl,
            'media_type' => $mediaType,
            'status' => $validated['status'] ?? 'published',
            'views' => 0,
            'author' => Auth::user()?->name ?? 'Admin',
        ]);

        return redirect()->route('admin.gallery')->with('success', 'Media uploaded to gallery.');
    }

    public function deleteGallery(int $id)
    {
        $photo = News::findOrFail($id);
        $photo->delete();

        return redirect()->route('admin.gallery')->with('success', 'Media deleted from gallery.');
    }

    public function adminAdvertisements(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 10);
        $editingAdvertisement = $request->filled('edit')
            ? Advertisement::findOrFail($request->integer('edit'))
            : null;

        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $items = Advertisement::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('position', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Advertisement $advertisement): array => [
                'id' => $advertisement->id,
                'title' => $advertisement->title,
                'position' => Advertisement::POSITIONS[$advertisement->position] ?? $advertisement->position,
                'active' => $advertisement->active,
                'starts_at' => $advertisement->starts_at?->format('Y-m-d') ?? 'Immediately',
                'ends_at' => $advertisement->ends_at?->format('Y-m-d') ?? 'No end date',
                'banner' => '/storage/'.$advertisement->banner_path,
                'click_url' => $advertisement->click_url,
            ]);

        return $this->adminSection('Advertisement', 'Promote campaigns, featured stories, and sponsor placements.', [], $items, 'advertisements', [
            'filters' => ['search' => $search],
            'activeFilters' => $search !== '',
            'perPage' => $perPage,
            'editingAdvertisement' => $editingAdvertisement,
        ]);
    }

    public function storeAdvertisement(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'position' => ['required', 'in:'.implode(',', array_keys(Advertisement::POSITIONS))],
            'banner' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
            'click_url' => ['nullable', 'url', 'max:2048'],
            'active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'save_behavior' => ['nullable', 'in:create,another'],
        ]);

        $bannerPath = $request->file('banner')->store('advertisements', 'public');

        Advertisement::create([
            'title' => $validated['title'],
            'position' => $validated['position'],
            'banner_path' => $bannerPath,
            'click_url' => $validated['click_url'] ?? null,
            'active' => $request->boolean('active'),
            'starts_at' => isset($validated['starts_at']) ? Carbon::parse($validated['starts_at'])->toDateTimeString() : null,
            'ends_at' => isset($validated['ends_at']) ? Carbon::parse($validated['ends_at'])->toDateTimeString() : null,
        ]);

        if (($validated['save_behavior'] ?? 'create') === 'another') {
            return redirect()->route('admin.advertisements', ['create' => 1])
                ->with('success', 'Advertisement saved. You can create another.');
        }

        return redirect()->route('admin.advertisements')->with('success', 'Advertisement created.');
    }

    public function updateAdvertisement(Request $request, Advertisement $advertisement)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'position' => ['required', 'in:'.implode(',', array_keys(Advertisement::POSITIONS))],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
            'click_url' => ['nullable', 'url', 'max:2048'],
            'active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        if ($request->hasFile('banner')) {
            $oldBannerPath = $advertisement->banner_path;
            $validated['banner_path'] = $request->file('banner')->store('advertisements', 'public');
            Storage::disk('public')->delete($oldBannerPath);
        }

        $advertisement->update([
            'title' => $validated['title'],
            'position' => $validated['position'],
            'banner_path' => $validated['banner_path'] ?? $advertisement->banner_path,
            'click_url' => $validated['click_url'] ?? null,
            'active' => $request->boolean('active'),
            'starts_at' => isset($validated['starts_at']) ? Carbon::parse($validated['starts_at'])->toDateTimeString() : null,
            'ends_at' => isset($validated['ends_at']) ? Carbon::parse($validated['ends_at'])->toDateTimeString() : null,
        ]);

        return redirect()->route('admin.advertisements')->with('success', 'Advertisement updated.');
    }

    public function toggleAdvertisementStatus(Advertisement $advertisement)
    {
        $advertisement->update(['active' => ! $advertisement->active]);

        return redirect()->route('admin.advertisements')->with(
            'success',
            $advertisement->active ? 'Advertisement activated.' : 'Advertisement deactivated.'
        );
    }

    public function deleteAdvertisement(Advertisement $advertisement)
    {
        Storage::disk('public')->delete($advertisement->banner_path);
        $advertisement->delete();

        return redirect()->route('admin.advertisements')->with('success', 'Advertisement deleted.');
    }

    public function adminUsers(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $users = User::query()->latest()->paginate($perPage)->withQueryString();

        return $this->adminSection('Users', 'Registered accounts, roles, and access records', [
            ['label' => 'Total users', 'value' => (string) User::query()->count(), 'meta' => 'all accounts'],
            ['label' => 'Admins', 'value' => (string) User::query()->where('role', 'admin')->count(), 'meta' => 'full permissions'],
            ['label' => 'Staff / Editors', 'value' => (string) User::query()->whereIn('role', ['editor', 'reporter'])->count(), 'meta' => 'newsroom team'],
        ], $users, 'users', [
            'tableColumns' => ['Name', 'Email', 'Role', 'Registered', 'Last login'],
        ]);
    }

    public function adminAuthors(Request $request): View
    {
        $perPage = $this->resolveAdminPerPage($request, 10);
        $authors = Author::query()
            ->withCount('news')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return $this->adminSection('Authors', 'Manage author names and profile photos', [
            ['label' => 'Author profiles', 'value' => (string) Author::query()->count(), 'meta' => 'available for articles'],
        ], $authors, 'authors', [
            'perPage' => $perPage,
        ]);
    }

    public function createAuthor(): View
    {
        return $this->adminSection('Add author', 'Create an author profile on its own page.', [], collect(), 'author-create');
    }

    public function editAuthor(int $id): View
    {
        return $this->adminSection('Edit author', 'Update an author profile used by published articles', [], collect(), 'author-edit', [
            'authorProfile' => Author::findOrFail($id),
        ]);
    }

    public function storeAuthor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:authors,name'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photo = $request->file('photo');
        $photoPath = $photo?->store('authors', 'public');

        if ($photo !== null && $photoPath === false) {
            return back()->withErrors(['photo' => 'The profile photo could not be saved.'])->withInput();
        }

        Author::create([
            'name' => $validated['name'],
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('admin.authors')->with('success', 'Author profile created.');
    }

    public function updateAuthor(Request $request, int $id): RedirectResponse
    {
        $author = Author::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:authors,name,'.$author->id],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photo = $request->file('photo');
        $photoPath = $photo?->store('authors', 'public');

        if ($photo !== null && $photoPath === false) {
            return back()->withErrors(['photo' => 'The profile photo could not be saved.'])->withInput();
        }

        $previousPhotoPath = $author->photo_path;
        DB::transaction(function () use ($author, $validated, $photoPath, $previousPhotoPath): void {
            $author->update([
                'name' => $validated['name'],
                'photo_path' => $photoPath ?? $previousPhotoPath,
            ]);
            $author->news()->update(['author' => $validated['name']]);
        });

        if ($photoPath !== null && $previousPhotoPath !== null) {
            Storage::disk('public')->delete($previousPhotoPath);
        }

        return redirect()->route('admin.authors')->with('success', 'Author profile updated.');
    }

    public function adminComments(Request $request)
    {
        $perPage = (int) $request->input('per_page', 15);
        $comments = ArticleComment::query()->latest()->paginate($perPage)->withQueryString();

        return $this->adminSection('Reader Comments', 'Review and moderate reader discussions and comments', [
            ['label' => 'Total comments', 'value' => (string) ArticleComment::query()->count(), 'meta' => 'all reader feedback'],
            ['label' => 'Approved', 'value' => (string) ArticleComment::query()->where('is_approved', true)->count(), 'meta' => 'live on articles'],
        ], $comments, 'comments', [
            'tableColumns' => ['Article', 'Reader', 'Comment', 'Status', 'Date', 'Actions'],
        ]);
    }

    public function toggleCommentApproval(int $id)
    {
        $comment = ArticleComment::findOrFail($id);
        $comment->update(['is_approved' => ! $comment->is_approved]);

        return back()->with('success', $comment->is_approved ? 'Comment approved.' : 'Comment unapproved.');
    }

    public function deleteComment(int $id)
    {
        $comment = ArticleComment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }

    public function adminSubscribers(Request $request)
    {
        $perPage = (int) $request->input('per_page', 15);
        $subscribers = NewsletterSubscriber::query()->latest()->paginate($perPage)->withQueryString();

        return $this->adminSection('Newsletter Subscribers', 'Audience email subscriptions and newsletter reader records', [
            ['label' => 'Total subscribers', 'value' => (string) NewsletterSubscriber::query()->count(), 'meta' => 'subscribed emails'],
            ['label' => 'Active', 'value' => (string) NewsletterSubscriber::query()->where('is_active', true)->count(), 'meta' => 'active status'],
        ], $subscribers, 'subscribers', [
            'tableColumns' => ['Email', 'Subscribed date', 'Status', 'Actions'],
        ]);
    }

    public function deleteSubscriber(int $id)
    {
        $sub = NewsletterSubscriber::findOrFail($id);
        $sub->delete();

        return back()->with('success', 'Subscriber removed.');
    }

    public function adminReports(Request $request)
    {
        $now = now();
        $from = $now->copy()->subMonths(11)->startOfMonth();
        $monthlyRows = News::query()
            ->whereBetween('created_at', [$from, $now])
            ->selectRaw("strftime('%Y-%m', created_at) AS month_key, COUNT(*) AS article_count, COALESCE(SUM(views), 0) AS total_views")
            ->groupBy('month_key')
            ->get()
            ->keyBy('month_key');

        $monthlyReports = collect(range(0, 11))->map(function (int $offset) use ($from, $monthlyRows): array {
            $month = $from->copy()->addMonths($offset);
            $row = $monthlyRows->get($month->format('Y-m'));
            $articleCount = (int) ($row?->article_count ?? 0);

            return [
                'title' => $month->format('F Y').' newsroom summary',
                'status' => 'Generated',
                'meta' => number_format($articleCount).' articles · '.number_format((int) ($row?->total_views ?? 0)).' story views',
                'articles' => $articleCount,
                'views' => (int) ($row?->total_views ?? 0),
            ];
        })->all();

        $topStories = News::query()
            ->with('category')
            ->where('status', 'published')
            ->orderByDesc('views')
            ->take(8)
            ->get();

        $topCategories = Category::query()
            ->withCount(['news as published_articles' => fn ($query) => $query->where('status', 'published')])
            ->withSum(['news as published_story_views' => fn ($query) => $query->where('status', 'published')], 'views')
            ->orderByDesc('published_story_views')
            ->take(5)
            ->get();

        $totalViews = (int) News::query()->sum('views');
        $publishedCount = News::query()->where('status', 'published')->count();

        $reportSections = [
            ['label' => 'Total story views', 'value' => number_format($totalViews), 'meta' => 'all-time article view count'],
            ['label' => 'Published articles', 'value' => number_format($publishedCount), 'meta' => 'currently published'],
            ['label' => 'Registered users', 'value' => number_format(User::query()->count()), 'meta' => 'all account roles'],
            ['label' => 'Categories', 'value' => number_format(Category::query()->count()), 'meta' => 'editorial sections'],
        ];

        $businessGrowth = [
            ['label' => 'All articles', 'value' => number_format(News::query()->count()), 'meta' => 'stored in newsroom'],
            ['label' => 'Draft articles', 'value' => number_format(News::query()->where('status', 'draft')->count()), 'meta' => 'not yet published'],
            ['label' => 'Views on new stories', 'value' => number_format((int) News::query()->where('status', 'published')->whereBetween('created_at', [$now->copy()->startOfMonth(), $now])->sum('views')), 'meta' => 'for stories published this month'],
            ['label' => 'New accounts this month', 'value' => number_format(User::query()->whereBetween('created_at', [$now->copy()->startOfMonth(), $now])->count()), 'meta' => 'created this month'],
        ];

        $items = $this->paginateArray($monthlyReports, $this->resolveAdminPerPage($request, 4));

        return $this->adminSection('Reports', 'Analytics, engagement, and summaries', $reportSections, $items, 'reports', [
            'tableColumns' => ['Report', 'Status', 'Updated'],
            'businessGrowth' => $businessGrowth,
            'maxMonthlyNews' => max(1, max(array_column($monthlyReports, 'articles'))),
            'monthlyReports' => $monthlyReports,
            'topStories' => $topStories,
            'topCategories' => $topCategories,
            'maxCategoryViews' => max(1, (int) $topCategories->max('published_story_views')),
        ]);
    }

    public function adminPassword()
    {
        $user = Auth::user();

        return $this->adminSection('Change password', 'Protect your administrator account with a new password', [], collect(), 'password', [
            'lastPasswordChanged' => $user?->password_changed_at?->format('Y-m-d H:i') ?? 'Never',
        ]);
    }

    public function adminGeneralSettings()
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        return $this->adminSection('Website Settings', 'Manage organization branding, name, slogan, contact details, and social links', [], collect(), 'general-settings', [
            'siteName' => SiteSetting::siteName(),
            'siteNameEn' => SiteSetting::siteNameEn(),
            'siteSlogan' => SiteSetting::siteSlogan(),
            'contactEmail' => SiteSetting::contactEmail(),
            'contactPhone' => SiteSetting::contactPhone(),
            'contactAddress' => SiteSetting::contactAddress(),
            'facebookUrl' => SiteSetting::facebookUrl(),
            'twitterUrl' => SiteSetting::twitterUrl(),
            'youtubeUrl' => SiteSetting::youtubeUrl(),
            'breakingTickerEnabled' => SiteSetting::breakingTickerEnabled(),
            'homepageBikramSambatDateEnabled' => SiteSetting::homepageBikramSambatDateEnabled(),
            'footerAbout' => SiteSetting::get(SiteSetting::FOOTER_ABOUT, ''),
        ]);
    }

    public function updateAdminGeneralSettings(Request $request)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'site_name_en' => ['nullable', 'string', 'max:255'],
            'site_slogan' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:255'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'breaking_ticker_enabled' => ['sometimes', 'boolean'],
            'footer_about' => ['nullable', 'string', 'max:1000'],
        ]);

        SiteSetting::set(SiteSetting::SITE_NAME, $validated['site_name']);
        SiteSetting::set(SiteSetting::SITE_NAME_EN, $validated['site_name_en'] ?? '');
        SiteSetting::set(SiteSetting::SITE_SLOGAN, $validated['site_slogan'] ?? '');
        SiteSetting::set(SiteSetting::CONTACT_EMAIL, $validated['contact_email'] ?? '');
        SiteSetting::set(SiteSetting::CONTACT_PHONE, $validated['contact_phone'] ?? '');
        SiteSetting::set(SiteSetting::CONTACT_ADDRESS, $validated['contact_address'] ?? '');
        SiteSetting::set(SiteSetting::FACEBOOK_URL, $validated['facebook_url'] ?? '');
        SiteSetting::set(SiteSetting::TWITTER_URL, $validated['twitter_url'] ?? '');
        SiteSetting::set(SiteSetting::YOUTUBE_URL, $validated['youtube_url'] ?? '');
        SiteSetting::set(SiteSetting::BREAKING_TICKER_ENABLED, ($validated['breaking_ticker_enabled'] ?? false) ? '1' : '0');
        SiteSetting::set(SiteSetting::FOOTER_ABOUT, $validated['footer_about'] ?? '');

        return redirect()->route('admin.settings.general')->with('success', 'Website settings updated successfully.');
    }

    public function adminHomepageHeader()
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        return $this->adminSection('Homepage header', 'Manage the Bikram Sambat date; active header advertisements take priority and display in the masthead.', [], collect(), 'homepage-header', [
            'homepageBikramSambatDateEnabled' => SiteSetting::homepageBikramSambatDateEnabled(),
        ]);
    }

    public function adminAdmins(Request $request)
    {
        $perPage = $this->resolveAdminPerPage($request, 5);
        $items = User::query()
            ->whereIn('role', ['admin', 'editor', 'reporter'])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return $this->adminSection('Create admin', 'Add administrators and editorial team accounts', [
            ['label' => 'Admin accounts', 'value' => (string) User::query()->where('role', 'admin')->count(), 'meta' => 'current admin role records'],
            ['label' => 'Editorial accounts', 'value' => (string) User::query()->whereIn('role', ['editor', 'reporter'])->count(), 'meta' => 'editors and reporters'],
        ], $items, 'admins', [
            'tableColumns' => ['Account', 'Role', 'Created', 'Last login'],
        ]);
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,editor,reporter'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.settings.admins')->with('success', 'Account created.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (! $user || ! Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($request->input('password'));
        $user->password_changed_at = now();
        $user->save();

        return redirect()->route('admin.settings.password')->with('success', 'Password updated.');
    }

    public function updateAdminHomepageHeader(Request $request)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $validated = $request->validate([
            'show_bikram_sambat_date' => ['sometimes', 'boolean'],
        ]);

        SiteSetting::query()->updateOrCreate(
            ['key' => SiteSetting::HOMEPAGE_BIKRAM_SAMBAT_DATE],
            ['value' => ($validated['show_bikram_sambat_date'] ?? false) ? '1' : '0'],
        );

        return redirect()->route('admin.settings.homepage-header')->with('success', 'Homepage header settings updated.');
    }

    private function mediaTypeFromMime(?string $mimeType): ?string
    {
        $mimeType = strtolower((string) $mimeType);

        if (in_array($mimeType, ['', 'application/octet-stream', 'application/x-empty', 'application/x-unknown'], true)) {
            return null;
        }

        return match (substr($mimeType, 0, 6)) {
            'image/' => 'image',
            'video/' => 'video',
            'audio/' => 'audio',
            default => 'document',
        };
    }

    private function mediaTypeFromUrl(?string $url): string
    {
        $extension = strtolower(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));

        return $this->mediaTypeFromExtension($extension) ?? 'image';
    }

    private function mediaTypeFromExtension(string $extension): ?string
    {
        $extension = strtolower($extension);

        foreach (self::MEDIA_EXTENSIONS as $type => $extensions) {
            if (in_array($extension, $extensions, true)) {
                return $type;
            }
        }

        return null;
    }

    private function paginateArray(array $rows, int $perPage): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();
        $total = count($rows);

        return new LengthAwarePaginator(
            array_slice($rows, ($page - 1) * $perPage, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
    }

    private function resolveAdminPerPage(Request $request, int $default): int
    {
        $perPage = (int) $request->query('per_page', $default);

        return in_array($perPage, [2, 4, 5, 6, 10, 25, 50, 100], true) ? $perPage : $default;
    }

    private function adminSection(string $title, string $subtitle, array $stats, $items, string $pageType = 'dashboard', array $meta = [])
    {
        return view('admin.page', [
            'pageTitle' => $title,
            'subtitle' => $subtitle,
            'stats' => $stats,
            'items' => $items,
            'pageType' => $pageType,
            'tableColumns' => $meta['tableColumns'] ?? [],
            'userName' => Auth::user()->name ?? 'Admin User',
            'lastLogin' => $meta['lastLogin'] ?? (Auth::user()?->last_login_at?->format('M d, Y, h:i A') ?? 'No record yet'),
            'lastPasswordChanged' => $meta['lastPasswordChanged'] ?? 'Never',
            'businessGrowth' => $meta['businessGrowth'] ?? [],
            'categories' => $meta['categories'] ?? [],
            'authors' => $meta['authors'] ?? collect(),
            'authorProfiles' => $meta['authorProfiles'] ?? collect(),
            'filters' => $meta['filters'] ?? [],
            'activeFilters' => $meta['activeFilters'] ?? false,
            'sortKey' => $meta['sortKey'] ?? '',
            'sortDirection' => $meta['sortDirection'] ?? 'desc',
            'sortLinks' => $meta['sortLinks'] ?? [],
            'perPage' => $meta['perPage'] ?? 10,
            'mediaTypes' => $meta['mediaTypes'] ?? [],
            'mediaCounts' => $meta['mediaCounts'] ?? [],
            'mediaTotal' => $meta['mediaTotal'] ?? 0,
            'typeFilter' => $meta['typeFilter'] ?? '',
            'editingAdvertisement' => $meta['editingAdvertisement'] ?? null,
            'article' => $meta['article'] ?? null,
            'authorProfile' => $meta['authorProfile'] ?? null,
            'category' => $meta['category'] ?? null,
            'maxMonthlyNews' => $meta['maxMonthlyNews'] ?? 1,
            'monthlyReports' => $meta['monthlyReports'] ?? [],
            'topStories' => $meta['topStories'] ?? collect(),
            'topCategories' => $meta['topCategories'] ?? collect(),
            'maxCategoryViews' => $meta['maxCategoryViews'] ?? 1,
            'homepageBikramSambatDateEnabled' => $meta['homepageBikramSambatDateEnabled'] ?? true,
            'cards' => $items,
            // Extra settings variables
            'siteName' => $meta['siteName'] ?? SiteSetting::siteName(),
            'siteNameEn' => $meta['siteNameEn'] ?? SiteSetting::siteNameEn(),
            'siteSlogan' => $meta['siteSlogan'] ?? SiteSetting::siteSlogan(),
            'contactEmail' => $meta['contactEmail'] ?? SiteSetting::contactEmail(),
            'contactPhone' => $meta['contactPhone'] ?? SiteSetting::contactPhone(),
            'contactAddress' => $meta['contactAddress'] ?? SiteSetting::contactAddress(),
            'facebookUrl' => $meta['facebookUrl'] ?? SiteSetting::facebookUrl(),
            'twitterUrl' => $meta['twitterUrl'] ?? SiteSetting::twitterUrl(),
            'youtubeUrl' => $meta['youtubeUrl'] ?? SiteSetting::youtubeUrl(),
            'breakingTickerEnabled' => $meta['breakingTickerEnabled'] ?? SiteSetting::breakingTickerEnabled(),
            'footerAbout' => $meta['footerAbout'] ?? '',
        ]);
    }
}
