@extends('layouts.app')

@section('title', 'सम्पादकीय नीति (Editorial Policy) | ' . ($siteName ?? 'सहकारी खबर'))

@section('content')
<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-8 sm:p-12 shadow-sm dark:border-white/10 dark:bg-slate-900">
        <span class="rounded-full bg-emerald-100 px-3.5 py-1 text-xs font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
            आधिकारिक नीति
        </span>
        <h1 class="mt-4 font-display text-3xl font-black text-slate-900 dark:text-white sm:text-4xl">
            सम्पादकीय नीति (Editorial Policy)
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            अन्तिम अद्यावधिक: २०८१ मंसिर | सहकारी खबर सम्पादकीय मण्डल
        </p>

        <div class="mt-8 space-y-6 text-sm sm:text-base leading-relaxed text-slate-700 dark:text-slate-300">
            <p>
                <strong>१. सत्यता, तथ्यपरकता र वस्तुपरकता:</strong> हाम्रो मूल प्रतिबद्धता सत्य र निष्पक्ष समाचार सम्प्रेषणमा छ। कुनै पनि सहकारी संस्था, वित्तीय कारोबार, वा विवादसँग सम्बन्धित समाचार प्रकाशित गर्दा तथ्यहरूको बहुपक्षीय परीक्षण गरिन्छ।
            </p>
            <p>
                <strong>२. सार्वजनिक हित र बचतकर्ताको सुरक्षा:</strong> सहकारी आन्दोलन लाखौँ साना बचतकर्ताहरूको पसिना र विश्वासमा आधारित छ। यसकारण आम सर्वसाधारणको बचत सुरक्षा, वित्तीय अनुशासन र सुशासन हाम्रो प्राथमिकताका प्रमुख क्षेत्र हुन्।
            </p>
            <p>
                <strong>३. निष्पक्षता र दुवै पक्षको स्थान:</strong> कुनै पनि संस्था वा व्यक्तिविरुद्ध आरोप वा समस्याका विषयमा समाचार तयार पार्दा सम्बन्धित पक्षको आधिकारिक धारणा अनिवार्य रूपमा समावेश गरिन्छ।
            </p>
            <p>
                <strong>४. सच्याउने प्रतिबद्धता:</strong> प्रकाशित सामग्रीमा कुनै तथ्यगत त्रुटि फेला परेमा सम्पादकीय मण्डलले तत्काल खुला रूपमा संशोधन तथा खण्डन प्रकाशित गर्नेछ।
            </p>
        </div>
    </div>
</div>
@endsection
