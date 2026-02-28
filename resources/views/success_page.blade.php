<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Successful — EX-SGHS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 via-white to-emerald-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full text-center">
        <div class="bg-white rounded-2xl shadow-2xl p-10">
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
            <p class="text-green-600 font-semibold text-lg mb-4">Payment Status: Success</p>
            <p class="text-gray-600 mb-6">Your payment has been processed successfully. You will be redirected to the member login page in <span id="countdown" class="font-bold text-indigo-700">5</span> seconds.</p>
            <a href="https://reg.ex-students-sghs.org/Member-login" class="inline-block bg-indigo-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-indigo-700 transition-colors">
                Go to Login Now
            </a>
        </div>
    </div>
    <script>
        var seconds = 5;
        var el = document.getElementById('countdown');
        var timer = setInterval(function(){
            seconds--;
            el.textContent = seconds;
            if(seconds <= 0){
                clearInterval(timer);
                window.location.href = "https://reg.ex-students-sghs.org/Member-login";
            }
        }, 1000);
    </script>
</body>
</html>
