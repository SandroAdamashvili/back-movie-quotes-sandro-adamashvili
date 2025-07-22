<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        @font-face {
            font-family: 'Helvetica Neue';
            src: url('/fonts/HelveticaNeueRoman.otf') format('opentype');
            font-weight: 400;
        }

        body {
            font-family: "Helvetica Neue", sans-serif;
        }

        @media only screen and (max-width: 480px) {
            .container {
                width: 90% !important;
                padding: 40px 10px !important;
            }

            .btn {
                padding: 12px 20px !important;
                font-size: 16px !important;
            }

            h2 {
                font-size: 24px !important;
            }

            p {
                font-size: 14px !important;
            }
        }
    </style>
</head>

<body style="background-color: #191725; color: #fff; margin: 0; padding: 0; text-align: center;">
    <div class="container" style="margin: 0 194px; padding: 82px 0 78px 0; overflow-wrap: break-word">
        <img src="{{ asset('/assets/logo.png') }}" alt="movie quotes logo"
            style="max-width: 91px; margin: 0 auto 74px; text-align: center">
        <p style="text-align: left; margin: 0; margin-bottom: 24px">
            Hola {{ $user }},
        </p>
        <p style="margin: 0; text-align: left; margin-bottom: 32px">
            Thanks for joining Movie quotes! We really appreciate it. Please click the button below to verify your
            account:
        </p>
        <table cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 40px;">
            <tr>
                <td style="background-color: #E31221; border-radius: 4px;">
                    <a href="{{ $url }}" class="btn"
                        style="display: inline-block; color: #fff; text-decoration: none; padding: 7px 13px;">
                        Verify account
                    </a>
                </td>
            </tr>
        </table>
        <p style="margin: 0; text-align: left; margin-bottom: 24px">
            If clicking doesn't work, you can try copying and pasting it to your browser:
        </p>
        <p style="color: #DDCCAA; margin: 0; text-align: left; margin-bottom: 40px;">
            {{ $url }}
        </p>
        <p style="margin: 0; text-align: left; margin-bottom: 40px">
            If you have any problems, please contact us: support@moviequotes.ge
        </p>
        <p style="margin: 0; text-align: left; margin-bottom: 40px">
            MovieQuotes Crew
        </p>
    </div>
</body>

</html>
