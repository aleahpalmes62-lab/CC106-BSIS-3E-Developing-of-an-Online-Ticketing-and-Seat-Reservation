<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cat Island Express')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
      *{box-sizing:border-box}body{margin:0;background:#f4f7fb;color:#17243a;font-family:Poppins,Arial,sans-serif}
      header{background:#102b70;color:white;padding:16px max(5%,calc((100% - 1100px)/2));display:flex;justify-content:space-between;align-items:center}
      .brand{font-weight:700;letter-spacing:1px}.brand small{display:block;font-size:10px;letter-spacing:3px;color:#ffd900}
      nav a{color:white;text-decoration:none;margin-left:18px;font-size:13px}
      main{max-width:1050px;margin:28px auto;padding:0 18px}.hero{background:linear-gradient(120deg,#123477,#0878c9);color:white;border-radius:18px;padding:34px;overflow:hidden}
      h1,h2,h3{margin-top:0}.hero p{max-width:550px}.btn{display:inline-block;background:#126fc4;color:white;border:0;border-radius:25px;padding:11px 20px;text-decoration:none;cursor:pointer;font:inherit}
      .btn.yellow{background:#ffd600;color:#102b70}.btn.dark{background:#102b70}.card{background:white;border-radius:14px;padding:20px;margin:16px 0;box-shadow:0 3px 12px #102b7012}
      .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px}.field{display:block;margin:12px 0;font-size:13px}
      input,select{width:100%;padding:12px;border:1px solid #d3dbe8;border-radius:10px;margin-top:6px;font:inherit}
      .muted{color:#66758c;font-size:13px}.seat{border:0;border-radius:10px;padding:13px;background:#3978d4;color:white;cursor:pointer;margin:5px;min-width:55px}
      .seat.taken{background:#cbd0d8;color:#555;cursor:not-allowed}.seat input{display:none}.seat:has(input:checked){background:#ffd600;color:#102b70}
      table{width:100%;border-collapse:collapse;font-size:13px}td,th{text-align:left;padding:11px;border-bottom:1px solid #e6ebf2}
      .pill{padding:5px 10px;border-radius:20px;background:#dcfce7;color:#15803d;font-size:11px}
      .notice{padding:12px;border-radius:10px;background:#e8f7ee;color:#166534;margin:12px 0}.error{color:#b91c1c;font-size:12px}
      footer{text-align:center;color:#77849a;padding:30px;font-size:12px}
      @media(max-width:600px){header{padding:14px 18px}nav a{margin-left:8px;font-size:11px}.hero{padding:24px}}
      @media print{header,footer,.no-print{display:none!important}body{background:white}.card{box-shadow:none;border:1px solid #ddd}}
    </style>
</head>
<body>
<header><div class="brand">CAT ISLAND <small>EXPRESS</small></div><nav><a href="{{ route('home') }}">Home</a><a href="{{ route('trips') }}">Book a Trip</a><a href="{{ route('admin.dashboard') }}">Admin</a></nav></header>
<main>
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
@if($errors->any())<div class="card error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
@yield('content')
</main>
<footer>Cat Island Express · Online Ticketing and Seat Reservation System</footer>
</body></html>
