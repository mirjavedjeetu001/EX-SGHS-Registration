@extends('Home.app')

@section('title')
    Registration Copy 
@endsection
@section('content')

<style> 



        .containercard
        {
            height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-around;
            flex-wrap: wrap;
            box-sizing: border-box;
            flex-direction: row;

            

        }
        .fontcard
        {
            
            height: 400px;
            width:225px;
            position: relative;
            border-radius:10px;
            background-image:url('/Uploads/registrationcopy/Blue\ And\ Orange\ Modern\ Industries\ ID\ Card\ \(1\).png');
            background-size: 225px 400px;
            background-repeat: no-repeat;
        }
        
        .companyname{
            color:rgb(0, 0, 0);
            
            padding: 10px;
            font-size:20px;
        }

        .tab {padding-right:30px;}

        .top img
        {
            height: 90px;
            width:90px;
            background-color:#000000;
            border-radius:57px;
            position: absolute;
            top: 65px;
            left: 65px;
            object-fit: content;
            border:3px solid rgba(255 , 255 , 255 , .2);
            
        }
        .ename{
            position: absolute;
            top: 160px;
            left: 18px;
            color:rgb(0, 0, 0);
            font-size:15px;
            text-align: left;
        }
        .edetails
        {
            position: absolute;
            color:rgb(253, 253, 253);
            top: 240px;
            display: inline-block;
            font-family: 'Times New Roman';
            line-height: 0px;
            font-size: 12px;
            text-emphasis: spacing;
            margin-left: 5px;
            margin-top: 25px;
            text-align: justify;
           
        }
        .signature{
            position: absolute;
            top: 80%;
            height: 80px;
            width: 160px;
            color:rgb(253, 253, 253);
            margin-left: 5px;
        }
        
        .signature img{

            height: 40px;
            width: 100px;
            margin: 15px 00px 00px 5px;
            border-radius: 7px;
          
        }

        


        .barcode img
        {
            height: 50px;
            width: 50px;
            text-align: center;
            margin-left:30px;
            margin-top: 55px;
            
        }
        .barcode
        {
            text-align: center;
            position: absolute;
            top:62.5%;
            left: 135px;
        }
        
        

        .qr img
        {
            position: absolute;
            top: 83%;
            left: 32%;
            height: 40px;
            width:120px;
            margin:22px;
           
            
        }
        .edetails .Address
        {
           
            width: 60%;
            text-align: justify;
        }
     

</style>


 <div class="container-fluid">
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('user_dashboard') }}">Profile</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('admin_list') }}">Admin List</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('br_list') }}">BR List</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('batchmates') }}">My Batchmates</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-100 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('member_list') }}">All Members</a>&nbsp;&nbsp;&nbsp;
                        <a class="w-100 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('registration_copy') }}">Member Card</a>&nbsp;&nbsp;&nbsp;
                        @if($loginginfo->br_status != NULL or 0)
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('br_panel') }}">BR Dashboard</a>&nbsp;&nbsp;&nbsp;
                        @endif
                         @if($loginginfo->br_status == 2)
                        <a class="w-25 tx-11 font-weight-bold mg-b- mg-t-0 text-dark" href="{{ route('manage_member_view') }}">Admin Dashboard</a>
                         @endif
                           
                    </div>
                    
                    <br>
                    <br>
                    <br>
  <input id="View" type="button" value="Preview"/>
    <a id="button" href="#">Download</a>
    <br/>
    <h3>Preview :</h3>
    <div id="preview">
    </div>
    
 
<div id="card">  

    <div class="containercard">
        <div class="padding">
        <div class="fontcard">
            <div class="companyname">EX-SGHS<br><span class="tab">Membership Card</span></div>
            <div class="top">
                <img  src="{{asset('Uploads/'.$loginginfo->FilePath)}}" alt="">
            </div>
            <div class="">
                <div class="ename">
                <p class="p1"><b>{{$loginginfo->FullName}}</b></p>
                <p>Batch: {{$loginginfo->Batch}}</p>
                </div>
              
                <div class="edetails">
                    <P><b>Mobile No :</b> {{$loginginfo->PhoneNumber}}</P>
                    <p><b>Member ID :</b> {{$loginginfo->UserId}}</p>
                    <p><b>Profession:</b> {{$loginginfo->Profession}}</p>
                 
                   
                    
                </div>

                

               <!-- <div class="barcode">
                    <img src="/Uploads/registrationcopy/output-onlinepngtools.png" alt="">
                </div>-->
                <div class="qr">
                    <img src="/Uploads/registrationcopy/Logo PNG (1).png" alt="">
                </div>

          
            </div>
        </div>
    </div>
       
    </div>
     </div>
      </div>
      </div>
      </div>




 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.js"></script>

  
    <script>
$(document).ready(function(){
var element = $("#card"); // global variable
var getCanvas; // global variable
    $("#View").on('click', function () {
         html2canvas(element, {
         onrendered: function (canvas) {
                $("#preview").append(canvas);
                getCanvas = canvas;
             }         });    });

	$("#button").on('click', function () {
    var imgageData = getCanvas.toDataURL("image/png");
    var newData = imgageData.replace(/^data:image\/png/, "data:application/octet-stream");
    $("#button").attr("download", "registration_copy.png").attr("href", newData);
	});
});
</script>
@endsection