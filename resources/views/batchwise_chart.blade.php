<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batchwise Chart — EX-SGHS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; padding: 24px; }
        h1 { text-align: center; font-size: 1.5rem; font-weight: 700; color: #1e40af; margin-bottom: 4px; }
        p.sub { text-align: center; color: #6b7280; font-size: 0.875rem; margin-bottom: 24px; }
        #chartContainer { height: 1800px; width: 100%; border-radius: 12px; overflow: hidden; }
        .wrapper { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,.08); padding: 24px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h1>Batchwise Membership Chart</h1>
        <p class="sub">Total registered members by batch — EX-Students' Association of SGHS</p>
        <div id="chartContainer"></div>
    </div>

    <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
    <script>
    window.onload = function () {
        var chart = new CanvasJS.Chart("chartContainer", {
            theme: "light2",
            animationEnabled: true,
            title: { text: "" },
            axisX: {
                labelFontFamily: "Segoe UI, sans-serif",
                labelFontSize: 12,
                gridThickness: 0
            },
            axisY: {
                labelFontFamily: "Segoe UI, sans-serif",
                labelFontSize: 12,
                gridColor: "#f1f5f9"
            },
            toolTip: { cornerRadius: 4 },
            data: [{
                type: "bar",
                color: "#3b82f6",
                dataPoints: [
                    @foreach($result as $res)
                    { label: "{{ $res->Batch }}", y: {{ $res->Total }} },
                    @endforeach
                ]
            }]
        });
        chart.render();
    };
    </script>
</body>
</html>
