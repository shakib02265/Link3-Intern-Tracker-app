<!DOCTYPE html>
<html>

<head>

    <title>

        Certificate

    </title>

    <style>

        body{

            font-family: DejaVu Sans;

            text-align:center;

            margin-top:120px;

            color:#111827;

        }








        .container{

            border:12px solid #0f172a;

            padding:80px;

            width:85%;

            margin:auto;

        }








        .logo{

            width:100px;

            margin-bottom:30px;

        }








        .title{

            font-size:48px;

            font-weight:bold;

            color:#0891b2;

            margin-bottom:20px;

        }








        .subtitle{

            font-size:24px;

            margin-bottom:40px;

        }








        .name{

            font-size:42px;

            font-weight:bold;

            color:#1e40af;

            margin:30px 0;

        }








        .text{

            font-size:20px;

            line-height:2;

        }








        .footer{

            margin-top:100px;

            display:flex;

            justify-content:space-between;

        }








        .signature{

            font-size:18px;

        }

    </style>

</head>

<body>


<div class="container">


    <img
        src="{{ public_path('images/logo.png') }}"
        class="logo">







    <div class="title">

        CERTIFICATE

    </div>








    <div class="subtitle">

        OF INTERNSHIP COMPLETION

    </div>








    <div class="text">

        This certificate is proudly presented to

    </div>








    <div class="name">

        {{ $intern->name }}

    </div>








    <div class="text">

        for successfully completing internship at

        <b>LINK3 Technologies Ltd.</b>

        with dedication, professionalism and commitment.


        <br><br>

        Email:

        {{ $intern->email }}

    </div>








    <div class="footer">


        <div class="signature">

            ___________________

            <br>

            Supervisor

        </div>








        <div class="signature">

            ___________________

            <br>

            Admin

        </div>


    </div>


</div>


</body>
</html>