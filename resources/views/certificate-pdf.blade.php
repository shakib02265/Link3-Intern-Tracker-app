<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>LINK3 Certificate</title>

    <style>

        @page {
            margin: 0;
        }

        body {

            margin: 0;
            padding: 0;
            background: #07122b;
            font-family: DejaVu Sans, sans-serif;

        }








        .page {

            width: 100%;
            padding: 20px;
            box-sizing: border-box;

        }








        .certificate {

            border: 8px solid #facc15;
            padding: 8px;
            box-sizing: border-box;

        }








        .inner {

            border: 2px solid rgba(250,204,21,0.4);
            text-align: center;
            padding: 35px 35px 25px 35px;
            position: relative;
            overflow: hidden;
            min-height: 700px;
            box-sizing: border-box;

        }








        .watermark {

            position: absolute;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 100px;
            font-weight: bold;
            color: rgba(255,255,255,0.03);
            letter-spacing: 8px;

        }








        .logo {

            color: #facc15;
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 5px;
            margin-top: 5px;

        }








        .logo-sub {

            color: #cbd5e1;
            font-size: 11px;
            letter-spacing: 3px;
            margin-top: 4px;

        }








        .title {

            color: white;
            font-size: 38px;
            font-weight: bold;
            letter-spacing: 5px;
            margin-top: 30px;

        }








        .subtitle {

            color: #facc15;
            font-size: 16px;
            letter-spacing: 3px;
            margin-top: 8px;

        }








        .text {

            margin-top: 35px;
            color: #cbd5e1;
            font-size: 15px;
            line-height: 1.8;

        }








        .name {

            margin-top: 18px;
            color: white;
            font-size: 42px;
            font-weight: bold;
            border-bottom: 3px solid #facc15;
            display: inline-block;
            padding-bottom: 8px;
            min-width: 320px;

        }








        .description {

            width: 80%;
            margin: 25px auto 0;
            color: #e2e8f0;
            font-size: 15px;
            line-height: 2;

        }








        .info {

            margin-top: 25px;
            color: #cbd5e1;
            font-size: 12px;
            line-height: 2;

        }








        .bottom {

            margin-top: 40px;

        }








        .seal {

            width: 70px;
            height: 70px;
            border: 4px solid #facc15;
            border-radius: 50%;
            color: #facc15;
            text-align: center;
            line-height: 62px;
            font-weight: bold;
            margin: 0 auto 15px auto;
            font-size: 16px;

        }








        .signature-section {

            width: 100%;
            text-align: center;

        }








        .signature-box {

            width: 180px;
            display: inline-block;
            color: white;
            text-align: center;
            margin: 0 20px;
            font-size: 12px;

        }








        .line {

            border-top: 2px solid #facc15;
            margin-bottom: 8px;

        }

    </style>

</head>

<body>

<div class="page">




    <div class="certificate">




        <div class="inner">




            <div class="watermark">

                LINK3

            </div>








            <div class="logo">

                LINK3

            </div>








            <div class="logo-sub">

                TECHNOLOGIES LTD.

            </div>








            <div class="title">

                CERTIFICATE

            </div>








            <div class="subtitle">

                OF INTERNSHIP COMPLETION

            </div>








            <div class="text">

                THIS CERTIFICATE IS PROUDLY PRESENTED TO

            </div>








            <div class="name">

                {{ $user->name }}

            </div>








            <div class="description">

                For successfully completing the internship program at

                <strong>LINK3 Technologies Ltd.</strong>

                with dedication, professionalism, and outstanding contribution.

            </div>








            <div class="info">

                Email: {{ $user->email }}

                <br>

                Date: {{ now()->format('d F Y') }}

            </div>








            <div class="bottom">




                <div class="seal">

                    LINK3

                </div>








                <div class="signature-section">




                    <div class="signature-box">

                        <div class="line"></div>

                        Supervisor

                    </div>








                    <div class="signature-box">

                        <div class="line"></div>

                        Director

                    </div>




                </div>




            </div>




        </div>




    </div>




</div>

</body>

</html>