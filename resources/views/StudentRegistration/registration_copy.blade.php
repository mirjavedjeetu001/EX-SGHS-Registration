@extends('Home.app')
@section('title') Member Card @endsection
@section('content')
@push('header')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<style>
@media print {
    body * { visibility: hidden; }
    #printArea, #printArea * { visibility: visible; }
    #printArea { position: absolute; left: 50%; top: 0; transform: translateX(-50%); }
    .no-print { display: none !important; }
}
</style>
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-6xl mx-auto px-4 py-6 sm:py-8">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Membership Card</h1>
        <p class="text-sm text-gray-500 mt-1">Your official EX-SGHS membership credentials</p>
    </div>

    {{-- Tab Navigation --}}
    <div class="flex flex-wrap gap-2 mb-6 no-print">
        <button id="tabDigital" onclick="showTab('digital')" class="tab-btn active px-4 py-2 text-sm font-semibold rounded-lg transition-all">
            Digital Card
        </button>
        @if($idCardPath)
        <button id="tabOfficial" onclick="showTab('official')" class="tab-btn px-4 py-2 text-sm font-semibold rounded-lg transition-all">
            Official ID Card
        </button>
        @endif
    </div>

    {{-- Digital Card Section --}}
    <div id="digitalSection" class="card-section">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Digital Membership Card</h2>
                    <p class="text-sm text-gray-500">Preview and download your digital card</p>
                </div>
                <div class="flex flex-wrap gap-2 no-print">
                    <button id="previewBtn" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Preview
                    </button>
                    <button id="downloadBtn" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg hover:from-blue-700 hover:to-indigo-700 shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download PNG
                    </button>
                    <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Print
                    </button>
                </div>
            </div>

            {{-- Digital Card --}}
            <div class="flex justify-center" id="printArea">
                <div id="card" class="relative bg-gradient-to-b from-indigo-900 via-indigo-800 to-indigo-700 rounded-2xl shadow-2xl overflow-hidden" style="width:320px; height:520px;">
                    {{-- Header band --}}
                    <div class="absolute top-0 left-0 right-0 h-20 bg-white/10 backdrop-blur-sm flex items-center justify-center">
                        <div class="text-center">
                            <p class="text-white font-bold text-lg tracking-widest">EX-SGHS</p>
                            <p class="text-indigo-200 text-xs font-medium tracking-wider">MEMBERSHIP CARD</p>
                        </div>
                    </div>

                    {{-- Photo --}}
                    <div class="absolute top-24 left-1/2 -translate-x-1/2">
                        <img loading="lazy" src="{{ asset('Uploads/'.$loginginfo->FilePath) }}" class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-xl" alt="Photo" onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                    </div>

                    {{-- Name + Batch --}}
                    <div class="absolute top-56 left-0 right-0 text-center px-6">
                        <h3 class="text-white font-bold text-xl leading-tight">{{ $loginginfo->FullName }}</h3>
                        <p class="text-indigo-200 text-sm mt-1">Batch {{ $loginginfo->Batch }}</p>
                    </div>

                    {{-- Details --}}
                    <div class="absolute top-72 left-0 right-0 px-8 space-y-2 text-sm">
                        <div class="flex justify-between border-b border-white/20 pb-2">
                            <span class="text-indigo-200">Member ID</span>
                            <span class="text-white font-semibold">{{ $loginginfo->UserId }}</span>
                        </div>
                        <div class="flex justify-between border-b border-white/20 pb-2">
                            <span class="text-indigo-200">Mobile</span>
                            <span class="text-white font-semibold">{{ $loginginfo->PhoneNumber }}</span>
                        </div>
                        <div class="flex justify-between border-b border-white/20 pb-2">
                            <span class="text-indigo-200">Profession</span>
                            <span class="text-white font-semibold text-right max-w-[140px] leading-tight">{{ $loginginfo->Profession }}</span>
                        </div>
                    </div>

                    {{-- Footer logo --}}
                    <div class="absolute bottom-6 left-0 right-0 flex justify-center">
                        <img loading="lazy" src="/Uploads/registrationcopy/Logo PNG (1).png" class="h-10 opacity-80" alt="Logo">
                    </div>
                </div>
            </div>

            {{-- Preview area --}}
            <div id="preview" class="flex justify-center mt-6 no-print"></div>
        </div>
    </div>

    {{-- Official ID Card Section --}}
    @if($idCardPath)
    <div id="officialSection" class="card-section hidden">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Official ID Card</h2>
                    <p class="text-sm text-gray-500">Your officially generated ID card by EX-SGHS</p>
                </div>
                <div class="flex flex-wrap gap-2 no-print">
                    <a href="{{ asset($idCardPath) }}" download="EX-SGHS-Official-ID-{{ $loginginfo->UserId }}.jpg" 
                       class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-emerald-600 to-green-600 rounded-lg hover:from-emerald-700 hover:to-green-700 shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download Official ID Card
                    </a>
                </div>
            </div>

            {{-- Official ID Card Image --}}
            <div class="flex justify-center">
                <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                    <img src="{{ asset($idCardPath) }}" alt="Official ID Card" 
                         class="max-w-full h-auto rounded-lg shadow-lg" 
                         style="max-height: 600px;"
                         onerror="this.parentElement.innerHTML='<p class=\'text-gray-500 text-center py-8\'>ID Card not found</p>'">
                </div>
            </div>

            {{-- Info Box --}}
            <div class="mt-6 bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-emerald-800">Official ID Card</h3>
                        <p class="text-sm text-emerald-700 mt-1">This is your officially generated ID card from EX-SGHS. You can download and print it for official use at EX-SGHS events and gatherings.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    {{-- No Official ID Card Message --}}
    <div class="mt-6 bg-amber-50 border border-amber-200 rounded-xl p-4 no-print">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-amber-800">Official ID Card Not Yet Generated</h3>
                <p class="text-sm text-amber-700 mt-1">Your official ID card for Batch {{ $loginginfo->Batch }} has not been generated yet. Please contact the EX-SGHS admin or wait for the batch ID cards to be generated. You can use the digital card above in the meantime.</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Loading indicator --}}
    <div id="loadingIndicator" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 no-print">
        <div class="bg-white rounded-xl p-6 flex items-center gap-3 shadow-xl">
            <svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-gray-700 font-medium">Generating...</span>
        </div>
    </div>
</div>

@push('footer')
<style>
    .tab-btn {
        background: #f1f5f9;
        color: #64748b;
    }
    .tab-btn:hover {
        background: #e2e8f0;
    }
    .tab-btn.active {
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
        color: white;
    }
</style>
<script>
function showTab(tab) {
    document.querySelectorAll('.card-section').forEach(s => s.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    
    if (tab === 'digital') {
        document.getElementById('digitalSection').classList.remove('hidden');
        document.getElementById('tabDigital').classList.add('active');
    } else if (tab === 'official') {
        document.getElementById('officialSection').classList.remove('hidden');
        document.getElementById('tabOfficial').classList.add('active');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const card = document.getElementById('card');
    const preview = document.getElementById('preview');
    const loading = document.getElementById('loadingIndicator');

    // Preview button
    document.getElementById('previewBtn').addEventListener('click', function() {
        loading.classList.remove('hidden');
        html2canvas(card, {
            scale: 2,
            useCORS: true,
            allowTaint: true,
            backgroundColor: null
        }).then(function(canvas) {
            preview.innerHTML = '';
            canvas.style.maxWidth = '100%';
            canvas.style.height = 'auto';
            canvas.style.borderRadius = '12px';
            canvas.style.boxShadow = '0 10px 25px -5px rgba(0,0,0,0.1)';
            preview.appendChild(canvas);
            loading.classList.add('hidden');
        }).catch(function(err) {
            loading.classList.add('hidden');
            alert('Error generating preview. Please try again.');
        });
    });

    // Download button
    document.getElementById('downloadBtn').addEventListener('click', function() {
        loading.classList.remove('hidden');
        html2canvas(card, {
            scale: 2,
            useCORS: true,
            allowTaint: true,
            backgroundColor: null
        }).then(function(canvas) {
            const link = document.createElement('a');
            link.download = 'EX-SGHS-Member-Card-{{ $loginginfo->UserId }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            loading.classList.add('hidden');
        }).catch(function(err) {
            loading.classList.add('hidden');
            alert('Error generating image. Please try again.');
        });
    });
});
</script>
@endpush
@endsection
