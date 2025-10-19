
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Batchwise Chart</title>
</head>
<body>
  

   
                    <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
                    <script type="text/javascript">
                    
                    window.onload = function () {
                    	var chart = new CanvasJS.Chart("chartContainer", {
                    		title:{
                    			text: ""              
                    		},
                    		data: [              
                    		{
                    			// Change type to "doughnut", "line", "splineArea", etc.
                    			type: "bar",
                    			dataPoints: [
                    			    @foreach($result as $res)
                    				{ label: {{ $res->Batch }},  y: {{ $res->Total }}  },
                    				@endforeach
                    			]
                    		}
                    		]
                    	});
                    	chart.render();
                    }
                    </script>
                    <div id="chartContainer" style="height: 2000px; width: 100%;"></div>
</body>
</html>
                
            