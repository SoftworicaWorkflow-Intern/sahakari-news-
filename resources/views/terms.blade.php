@extends('layouts.app')

@section('title', 'Terms of Use | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-8 text-center">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#0d5c3a]">Terms</p>
            <h1 class="mt-3 font-display text-4xl font-bold text-[#0f2942] dark:text-[#edf5ee]">Terms of Use</h1>
        </div>

        <div class="rounded-[30px] bg-white p-8 shadow-[0_18px_45px_rgba(19,41,26,0.05)] dark:bg-[#17242b] dark:text-[#edf5ee]">
            <div class="space-y-6 text-sm leading-7 text-[#4f5c4f] dark:text-[#dce8dd]">
                <p>{{ $siteName ?? 'सहकारी खबर' }}को वेबसाइटमा प्रवेश गरि सामग्री हेर्नु, पढ्नु, र प्रयोग गर्नु तपाईंको उत्तरदायित्वमा हुनेछ। हामीले यस साइटमा उपलब्ध समाचार, सूचना तथा सामग्रीलाई तथ्यपरक र शैक्षिक प्रयोजनका लागि मात्र उपलब्ध गराउँछौं।</p>
                <p>साइटको सामग्रीलाई पुन:प्रकाशन, पुन:वितरण, वा व्यापारिक प्रयोजनका लागि उपयोग गर्दा स्रोत उल्लेख र सहमति आवश्यक छ।</p>
                <p>हामीले कुनै पनि समयमा वेबसाइटको सामग्री, शैली, सेवा, र सुविधाहरू परिवर्तन, संशोधन, वा स्थगित गर्न सक्ने अधिकार सुरक्षित राख्छौं।</p>
                <p>उपयोगकर्ताले वेबसाइटको साथमा कुनै अन्य पक्षमा हानिकारक, अनुपयुक्त, या गैरकानूनी गतिविधिमा संलग्न हुने छैनन्।</p>
                <p>यस वेबसाइटको उपयोगसँग सम्बन्धित कुनै पनि विवाद, दावी, वा क्षति, हानि जस्ता परिस्थितिमा हामी अवधारणाको सीमित दायित्व मात्र स्वीकार गर्छौं।</p>
            </div>
        </div>
    </section>
@endsection
