<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Event Report</title>
    <style>
        body {
            font-family: serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .top td {
            border: none;
            vertical-align: middle;
            text-align: left;
            padding: 5px;
        }

        .content {
            margin-top: 30px;
        }

        .content th,
        td {
            border: 1px solid #000000;
            vertical-align: middle;
            text-align: center;
            padding: 5px;
        }
    </style>
</head>

<body onload="window.print()">
    <table class="top">
        <tbody>
            <tr>
                <td width="25%"></td>
                <td width="50%" valign="top" style="text-align: center">
                    <h3 style="margin: 0">EX-SGHS</h3>
                    <p style="margin: 0"><b>Mobile:</b> 01811480222</p>
                    <p style="margin: 0"><b>Email:</b> info@ex-students-sghs.org</p>
                </td>
                <td width="25%" style="text-align: center;">
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <h3 style="text-align: center">Event Report</h3>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- content table start-->
    <table class="content">
        <thead>
            <tr>
                <th scope="col" width="5%">#</th>
                <th scope="col" width="25%">Name</th>
                <th scope="col" width="10%">Batch</th>
                <th scope="col" width="10%">Size</th>
                <th scope="col" width="10%">Children reg quantity</th>
                <th scope="col" width="10%">Member ID</th>
                <th scope="col" width="20%">Event Name</th>
                <th scope="col" width="15%">Phone Number</th>
                <th scope="col" width="15%">Registration Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($events as $key => $event)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $event->FullName }}</td>
                    <td>{{ $event->Batch }}</td>
                    <td>{{ $event->size }}</td>
                    <td>{{ $event->remark }}</td>
                    <td>{{ $event->UserId }}</td>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->PhoneNumber }}</td>
                    <td>{{ date('M d, Y h:ia', strtotime($event->created_at)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-primary fw-bold">
                        Sorry! No data found...
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <!-- content table end-->
</body>

</html>
