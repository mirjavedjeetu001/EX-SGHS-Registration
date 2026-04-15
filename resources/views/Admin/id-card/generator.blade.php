<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Generator</title>
    <style>
        body {
            margin: 0px;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        .main {
            width: 1280px;
            height: 2008px;
            margin: 0 auto;
        }

        .bg {
            background: url("{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('idcard/bg.png'))) }}");
            background-size: cover;
            width: 100%;
            height: 100%;
        }

        .profile-photo {
            text-align: center;
            padding-top: 200px;
        }

        .profile-photo img {
            width: 600px;
            height: 600px;
            border-radius: 50%;
        }

        .batch {
            position: absolute;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 200px;
            color: red;
            -moz-transform: rotate(-90deg);
            -o-transform: rotate(-90deg);
            -webkit-transform: rotate(-90deg);
            margin-top: 200px;
            margin-left: -20px;
        }

        .title {
            text-align: center;
            margin-top: 240px;
            margin-bottom: 60px;
        }

        .name {
            margin: 0;
            text-align: center;
            font-size: 66px;
            text-transform: uppercase;
            font-family: Arial, Helvetica, sans-serif;
        }

        .qr {
            text-align: center;
            margin: 0 auto;
        }

        .qr img {
            width: 200px;
            height: 200px;
            border-radius: 2%;
        }

        .member-info {
            margin-top: 60px;
            margin-left: 800px;
        }

        .member-info p {
            text-align: left;
            margin: 0;
            padding: 12px 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 42px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="main">
        <div class="bg">
            <div class="profile-photo">
                <div class="batch">
                    {{ $student->Batch ?? '' }}
                </div>
                @if ($student->FilePath)
                    <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(asset('Uploads/' . $student->FilePath))) }}" />
                @else
                    <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('idcard/no-image.png'))) }}" />
                @endif
            </div>
            <div class="title">
                <h1 class="name">{{ $student->FullName ?? '' }}</h1>
            </div>
            <div class="qr">
                {{-- <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('idcard/qr.png'))) }}" /> --}}
                @php
                    $FullName = $student->FullName ?? '';
                    $Batch = $student->Batch ?? '';
                    $PhoneNumber = $student->PhoneNumber ?? '';
                    $BloodGroup = $student->BloodGroup ?? '';
                    $Profession = $student->Profession ?? '';
                    $UserId = $student->UserId ?? '';
                    $qr = 'Name: ' . $FullName . ', ' . 'Batch: ' . $Batch . ', ' . 'Phone: ' . $PhoneNumber . ', ' . 'BloodGroup: ' . $BloodGroup . ', ' . 'Profession: ' . $Profession . ', ' . 'UserId: ' . $UserId;
                @endphp
                <img src="data:image/png;base64,{!! base64_encode(QrCode::format('png')->size(240)->generate($qr)) !!}" alt="QR">
            </div>
            <div class="member-info">
                <p>{{ $student->UserId ?? '' }}</p>
                <p>{{ $student->PhoneNumber ?? '' }}</p>
                <p>{{ $student->BloodGroup ?? '' }}</p>
                <p>{{ $student->Profession ?? '' }}</p>
            </div>
        </div>
    </div>
</body>

</html>
