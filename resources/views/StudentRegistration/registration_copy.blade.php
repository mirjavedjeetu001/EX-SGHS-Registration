@extends('Home.app')
@section('title') Member Card @endsection
@section('content')
@push('header')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.js"></script>
<style>
@media print { body * { visibility:hidden; } #card, #card * { visibility:visible; } #card { position:absolute; left:0; top:0; } }
</style>
@endpush

@include('StudentRegistration._member_nav')

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="page-title">Member Card</h1>
            <p class="page-subtitle">Your EX-SGHS membership card</p>
        </div>
        <div class="flex gap-3">
            <button id="View" class="btn-secondary">Preview Card</button>
            <a id="button" href="#" class="btn-primary">Download PNG</a>
            <button onclick="window.print()" class="btn-secondary">Print</button>
        </div>
    </div>

    {{-- Card Preview --}}
    <div id="card" class="flex justify-center mb-8">
        <div class="relative bg-gradient-to-b from-indigo-900 via-indigo-800 to-indigo-700 rounded-2xl shadow-2xl overflow-hidden"
             style="width:320px; height:520px;">
            {{-- Header band --}}
            <div class="absolute top-0 left-0 right-0 h-20 bg-white/10 backdrop-blur-sm flex items-center justify-center">
                <div class="text-center">
                    <p class="text-white font-bold text-lg tracking-widest">EX-SGHS</p>
                    <p class="text-indigo-200 text-xs font-medium tracking-wider">MEMBERSHIP CARD</p>
                </div>
            </div>

            {{-- Photo --}}
            <div class="absolute top-24 left-1/2 -translate-x-1/2">
                <img src="{{ asset('Uploads/'.$loginginfo->FilePath) }}"
                     class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-xl" alt="Photo">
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
                <img src="/Uploads/registrationcopy/Logo PNG (1).png" class="h-10 opacity-80" alt="Logo">
            </div>
        </div>
    </div>

    {{-- html2canvas preview area --}}
    <div id="preview" class="flex justify-center mt-4"></div>
</div>

@push('footer')
<script>
$(document).ready(function(){
    var element = $("#card");
    var getCanvas;
    $("#View").on('click', function(){
        html2canvas(element, {
            onrendered: function(canvas){
                $("#preview").empty().append(canvas);
                getCanvas = canvas;
            }
        });
    });
    $("#button").on('click', function(){
        if(!getCanvas) return;
        var imgData = getCanvas.toDataURL("image/png");
        var newData = imgData.replace(/^data:image\/png/,"data:application/octet-stream");
        $("#button").attr("download","registration_copy.png").attr("href",newData);
    });
});
</script>
@endpush
@endsection
