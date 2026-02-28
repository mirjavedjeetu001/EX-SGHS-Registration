<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Closed — EX-SGHS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-900 via-indigo-800 to-blue-900 flex items-center justify-center px-4">
    <div class="text-center">
        <div class="flex justify-center mb-6">
            <img width="150" height="100" class="rounded-lg shadow-2xl object-cover"
                 src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/308615398-850229229314696-8143350439015083360-n1665238236.jpg"
                 alt="EX-SGHS">
        </div>
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-10 max-w-xl mx-auto text-white">
            <h1 class="text-4xl font-extrabold mb-3 tracking-tight">REGISTRATION CLOSED</h1>
            <div class="w-24 h-1 bg-indigo-300 mx-auto rounded mb-6"></div>
            <p class="text-indigo-200 text-lg mb-6">Event Date: <span class="font-semibold text-white">17 February, 2023</span></p>
            <h2 class="text-xl font-semibold mb-3 text-indigo-200">REUNION-2023 COUNTDOWN</h2>
            <p id="demo" class="text-5xl font-black text-yellow-300 mb-8 tracking-wider"></p>
            <img width="180" height="60" class="mx-auto rounded"
                 src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/logo-png1667227905.png"
                 alt="EX-SGHS Logo">
        </div>
    </div>

    <script>
    var countDownDate = new Date("Feb 17, 2023 8:00:00").getTime();
    var ct = setInterval(function(){
        var distance = countDownDate - new Date().getTime();
        if(distance < 0){
            clearInterval(ct);
            document.getElementById("demo").innerHTML = "REUNION IS HERE!";
            return;
        }
        document.getElementById("demo").innerHTML =
            Math.floor(distance/(1000*60*60*24))+"d "+
            Math.floor((distance%(1000*60*60*24))/(1000*60*60))+"h "+
            Math.floor((distance%(1000*60*60))/(1000*60))+"m "+
            Math.floor((distance%(1000*60))/1000)+"s";
    }, 1000);
    </script>
</body>
</html>
