<!DOCTYPE html>
<html>
    <title>Registration End</title>
<style>
body, html {
  height: 100%;
  margin: 0;
}

.bgimg {
  background-image: url('https://t4.ftcdn.net/jpg/05/20/06/15/360_F_520061593_ukrjpBJmXxRHy3GWjErO7joryhmYearx.jpg');
  /*background-color: #008000;*/
  height: 100%;
  background-position: center;
  background-size: cover;
  position: relative;
  color: white;
  font-family: "Courier New", Courier, monospace;
  font-size: 25px;
}

.topleft {
  position: absolute;
  top: 0;
  left: 16px;
}

.bottomleft {
  position: absolute;
  bottom: 0;
  left: 16px;
}

.middle {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
}

hr {
  margin: auto;
  width: 40%;
}
</style>
<body>

<div class="bgimg">
 <!-- <div class="topleft">
    <p><img width="180" height= "60" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/logo-png1667227905.png" alt="EX-SGHS"></p>
  </div>-->
  
  <div class="middle">
      <img width="150" height= "100" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/308615398-850229229314696-8143350439015083360-n1665238236.jpg" alt="EX-SGHS">
    <h1>REGISTRATION END</h1>
    <hr>
     <p>Event Date: 17 February, 2023</p>
     <h2>REUNION-2023 COUNTDOWN</h2>
    <p id="demo" style="font-size:50px"></p>
     <p><img width="180" height= "60" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/logo-png1667227905.png" alt="EX-SGHS"></p>
     
  </div>
 <!-- <div class="bottomleft">
    <p>Event Date: 17 February, 2023</p>
  </div>-->
</div>

<script>
// Set the date we're counting down to
var countDownDate = new Date("Feb 17, 2023 8:00:00").getTime();

// Update the count down every 1 second
var countdownfunction = setInterval(function() {

  // Get todays date and time
  var now = new Date().getTime();
  
  // Find the distance between now an the count down date
  var distance = countDownDate - now;
  
  // Time calculations for days, hours, minutes and seconds
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
  
  // Output the result in an element with id="demo"
  document.getElementById("demo").innerHTML = days + "d " + hours + "h "
  + minutes + "m " + seconds + "s ";
  
  // If the count down is over, write some text 
  if (distance < 0) {
    clearInterval(countdownfunction);
    document.getElementById("demo").innerHTML = "REGISTRATION OPEN NOW";
  }
}, 1000);
</script>

</body>
</html>
