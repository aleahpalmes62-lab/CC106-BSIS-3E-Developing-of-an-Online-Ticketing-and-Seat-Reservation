<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Overview | Cat Island Express</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F4F5F8;
            color: #172B4D;
        }

        .app {
            width: 100%;
            max-width: 850px;
            min-height: 100vh;
            margin: auto;
            background: white;
            padding-bottom: 85px;
        }

        header {
            background: #092866;
            color: white;
            height: 65px;
            padding: 10px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .menu {
            font-size: 24px;
        }

        .brand {
            color: #FFCC00;
            background: #071B56;
            font-weight: bold;
            font-size: 21px;
            letter-spacing: 1px;
            padding: 3px 9px;
        }

        .brand small {
            display: block;
            color: white;
            font-size: 8px;
            text-align: center;
            letter-spacing: 5px;
        }

        .profile {
            background: #DCEBFF;
            color: #07549B;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
        }

        .hero {
            position: relative;
            min-height: 220px;
            background: #07549B;
            overflow: hidden;
        }

        .hero img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .hero-text {
            position: absolute;
            top: 25px;
            left: 25px;
            color: white;
            text-shadow: 1px 2px 4px #18345B;
        }

        .hero-text h2 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .hero-text p {
            font-size: 13px;
        }

        .search-section {
            padding: 25px 24px;
        }

        .section-title {
            text-align: center;
            font-size: 17px;
            margin-bottom: 20px;
            color: #183B70;
        }

        .search-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .field {
            background: white;
            padding: 12px;
            border-radius: 12px;
            box-shadow: 0 3px 9px rgba(0,0,0,.12);
            border: 1px solid #EEEEEE;
        }

        .field label {
            display: block;
            font-size: 11px;
            color: #777;
            margin-bottom: 7px;
        }

        .field input,
        .field select {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #183B70;
            font-weight: bold;
            font-size: 13px;
        }

        .search-button {
            display: block;
            width: 75%;
            margin: 28px auto 0;
            padding: 13px;
            background: #0872C9;
            border: none;
            border-radius: 25px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 3px 7px rgba(0,0,0,.2);
        }

        .destinations {
            padding: 5px 24px 25px;
        }

        .destinations h3 {
            font-size: 17px;
            font-weight: normal;
            margin-bottom: 15px;
            color: #183B70;
        }

        .destination-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            background: #F7F7F7;
            border-radius: 22px;
            padding: 15px;
        }

        .destination {
            text-align: center;
            color: #183B70;
            font-size: 14px;
            font-weight: bold;
        }

        .destination-image {
            height: 115px;
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 20px;
            font-weight: bold;
            text-shadow: 1px 2px 4px #333;
            background: linear-gradient(135deg, #07549B, #4EA6D8);
            margin-bottom: 7px;
        }

        .destination:nth-child(2) .destination-image {
            background: linear-gradient(135deg, #D8A72B, #497C39);
        }

        .destination:nth-child(3) .destination-image {
            background: linear-gradient(135deg, #3A8DCA, #173D77);
        }

        .destination:nth-child(4) .destination-image {
            background: linear-gradient(135deg, #B47742, #61402C);
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 850px;
            height: 70px;
            background: #FAF8F8;
            border-top: 1px solid #E5E5E5;
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 10;
        }

        footer a {
            text-decoration: none;
            color: #555;
            text-align: center;
            font-size: 12px;
        }

        footer a span {
            display: block;
            font-size: 23px;
            margin-bottom: 4px;
        }

        footer a.active {
            color: #1686DF;
            font-weight: bold;
        }

        @media (max-width: 480px) {
            .hero, .hero img {
                min-height: 180px;
                height: 180px;
            }

            .hero-text h2 {
                font-size: 21px;
            }

            .destination-image {
                height: 95px;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <header>
        <div class="menu">☰</div>

        <div class="brand">
            CAT ISLAND
            <small>EXPRESS</small>
        </div>

        <div class="profile">●</div>
    </header>

    <section class="hero">
        <img src="{{ asset('images/cat-island-bus-final.png') }}"
             alt="Cat Island Express Bus">

        <div class="hero-text">
            <h2>Travel Made Easy<br>on Cat Island</h2>
            <p>Book. Reserve. Ride.</p>
        </div>
    </section>

    <section class="search-section">

        
<section class="search-section">

    <h3 class="section-title">Find Your Trip</h3>

    <form action="{{ route('trips.search') }}" method="GET">

        <div class="search-grid">

            <div class="field">
                <label>📍 From</label>
                <select name="from" required>
                    <option value="Pandan">Pandan</option>
                    <option value="Caramoran">Caramoran</option>
                    <option value="Virac">Virac</option>
                    <option value="Viga">Viga</option>
                </select>
            </div>

            <div class="field">
                <label>📍 To</label>
                <select name="to" required>
                    <option value="Virac">Virac</option>
                    <option value="Pandan">Pandan</option>
                    <option value="Caramoran">Caramoran</option>
                    <option value="Viga">Viga</option>
                </select>
            </div>

            <div class="field">
                <label>📅 Travel Date</label>
                <input type="date"
                       name="travel_date"
                       id="travelDate"
                       required>
            </div>

            <div class="field">
                <label>👥 Passengers</label>
                <select name="passengers" required>
                    <option value="1">1 Passenger</option>
                    <option value="2">2 Passengers</option>
                    <option value="3">3 Passengers</option>
                    <option value="4">4 Passengers</option>
                </select>
            </div>

        </div>

        <button type="submit" class="search-button">
            🔍 Search Trips
        </button>

    </form>

</section>
