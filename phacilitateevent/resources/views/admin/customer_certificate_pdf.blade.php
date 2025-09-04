<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Certificate</title>
    <style>
        body {
            font-family: 'Crimson Text', serif;
            background: linear-gradient(to bottom, #fffbeb, #fff7ed);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .certificate {
            width: 900px;
            height: 500px;
            background: linear-gradient(to bottom, #fff8dc, #ffffff);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 8px solid #92400e;
            padding: 48px;
            position: relative;
        }

        .ornate-border {
            position: absolute;
            top: 16px;
            left: 16px;
            right: 16px;
            bottom: 16px;
            border: 4px solid #92400e;
            opacity: 0.2;
            background-image:
                linear-gradient(45deg, #8B4513 25%, transparent 25%),
                linear-gradient(-45deg, #8B4513 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #8B4513 75%),
                linear-gradient(-45deg, transparent 75%, #8B4513 75%);
            background-size: 8px 8px;
            background-position: 0 0, 0 4px, 4px -4px, -4px 0px;
        }

        .classic-flourish {
            position: absolute;
            font-size: 3rem;
            color: #8B4513;
            opacity: 0.3;
            font-family: 'Playfair Display', serif;
        }

        .top-left {
            top: 20px;
            left: 20px;
        }

        .top-right {
            top: 20px;
            right: 20px;
        }

        .bottom-left {
            bottom: 20px;
            left: 20px;
        }

        .bottom-right {
            bottom: 20px;
            right: 20px;
        }

        .ribbon {
            background: linear-gradient(45deg, #8B4513, #A0522D);
            color: white;
            padding: 8px 24px;
            display: inline-block;
            font-family: 'Playfair Display', serif;
            font-weight: bold;
            letter-spacing: 2px;
            position: relative;
        }

        .ribbon::before,
        .ribbon::after {
            content: '';
            position: absolute;
            top: 100%;
            width: 0;
            height: 0;
            border-style: solid;
        }

        .ribbon::before {
            left: 0;
            border-width: 8px 0 0 12px;
            border-color: transparent transparent transparent #654321;
        }

        .ribbon::after {
            right: 0;
            border-width: 8px 12px 0 0;
            border-color: transparent #654321 transparent transparent;
        }

        .vintage-line {
            height: 1px;
            background: linear-gradient(to right, transparent, #8B4513, transparent);
            margin: 20px 0;
        }

        .body-text {
            font-family: 'Crimson Text', serif;
            color: #92400e;
        }

        .signature {
            font-family: 'Great Vibes', cursive;
            color: #78350f;
        }

        .text-center {
            text-align: center;
        }

        .text-lg {
            font-size: 1.125rem;
        }

        .text-xl {
            font-size: 1.25rem;
        }

        .text-4xl {
            font-size: 2.25rem;
        }

        .seal {
            position: absolute;
            bottom: 80px;
            left: 64px;
            width: 144px;
            height: 144px;
        }

        .sign-date {
            position: absolute;
            bottom: 64px;
            right: 64px;
            display: flex;
            gap: 62px;
            color: #92400e;
        }

        .sign-box {
            text-align: center;
        }

        .sign-box .line {
            border-bottom: 1px solid #92400e;
            margin-bottom: 8px;
            width: 128px;
            padding-bottom: 4px;
        }

        .assign-btn {
            display: inline-block;
            margin: 32px auto;
            padding: 12px 24px;
            background: linear-gradient(to bottom right, #facc15, #f97316);
            color: white;
            font-size: 1.125rem;
            font-weight: 600;
            border-radius: 9999px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .assign-btn:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
        }
    </style>
</head>

<body>
    <div class="certificate">
        <div class="ornate-border"></div>
        <div class="classic-flourish top-left">❦</div>
        <div class="classic-flourish top-right">❦</div>
        <div class="classic-flourish bottom-left">❦</div>
        <div class="classic-flourish bottom-right">❦</div>

        <div class="text-center">
            <div class="ribbon">CERTIFICATE OF ACHIEVEMENT</div>
        </div>

        <div class="vintage-line"></div>

        <div class="text-center">
            <p class="text-lg body-text">This is to certify that</p>
        </div>

        <div class="text-center">
            <div
                style="border-bottom: 2px solid #78350f; padding-bottom: 8px; display: inline-block; padding-left: 32px; padding-right: 32px;">
                <h2 class="signature text-4xl">Your Name Here</h2>
            </div>
        </div>

        <div class="text-center">
            <p class="body-text" style="max-width: 640px; margin: 0 auto; line-height: 1.6;">
                has successfully completed the requirements and demonstrated exceptional dedication,
                skill, and commitment in their chosen field of study. This certificate acknowledges
                their outstanding achievement and serves as recognition of their hard work and perseverance.
            </p>
        </div>

        <div class="vintage-line"></div>

        <!-- <div class="seal">
            <img src="{{ url('/public/assets/images/medal.png') }}" alt="Seal" style="width: 100%; height: 100%; object-fit: contain;">
        </div> -->

        <div class="sign-date">
            <div class="sign-box">
                <div class="line">
                    <p class="signature text-xl">Signature</p>
                </div>
                <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Director</p>
            </div>
            <div class="sign-box" style="margin-top: 15px;">
                <div class="line">
                    <p class="body-text">July 4, 2025</p>
                </div>
                <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Date</p>
            </div>
        </div>
    </div>

    <a href="#" class="assign-btn">🎓 Assign Certificate</a>
</body>

</html>