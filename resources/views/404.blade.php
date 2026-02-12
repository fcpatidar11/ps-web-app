<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>In maintenance Mode</title>
    <style>
        .main-div{
            width: 50%;
            margin: 100px auto;
        }
        .main-div .box{
            display: inline-block;
            padding: 10px;
            text-align: center;
            min-height: 200px;
            overflow: hidden;
        }
        .main-div .box h4{
            font-size: 30px;
            text-align: center;
            font-weight: 600;
            font-family: serif;
            margin: 20px;
            color: #ff6027;
        }
        .main-div .box p{
            text-align: center;
            color: #ff6027;
            margin-bottom: 25px;
        }
        .main-div .box a{
            padding: 10px 20px;
            background: #ff6027;
            border: 1px solid #ff6027;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
        }
        @media only screen and (max-width: 1145px) {
            .main-div {
                width: 52%;
            }
        }
        @media only screen and (max-width: 1065px) {
            .main-div {
                width: 64%;
            }
        }
        @media only screen and (max-width: 875px) {
            .main-div {
                width: 94%;
            }
        }
        @media only screen and (max-width: 605px) {
            .main-div {
                width: 100%;
            }
            .main-div .box-one{
                width: 97%!important;
            }
            .main-div .box-one h4{
                font-size: 22px;
            }
            .main-div .box-one p{
                font-size: 14px;
            }
            .main-div .box-two{
                width: 100% !important;
                text-align: center !important;
            }
            .main-div .box{
                max-height: 135px;
            }
        }
    </style>
</head>
<body>
<div class="main-div">
    <div class="box box-one" style="width: 65%;">
        <div>
            <h4>Something's wrong here</h4>
            <p>We can't find the page you are looking for.Back to home</p>
            <a href="{{route('home')}}">Home</a>
        </div>
    </div>
    <div class="box box-two" style="text-align: left;width: 25%">
        <img src="{{url('/assets/img/error-image.png')}}">
    </div>
</div>
</body>
</html>