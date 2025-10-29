<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tality Gallery</title>
    <style>
        body { margin: 0; background: #f6f7fa; }
        .gallery { max-width: 950px; margin: 38px auto; background: #fff; border-radius: 18px; box-shadow: 0 6px 18px #e0e9f8; padding: 38px;}
        h1 { text-align: center; color: #1e4b77; margin-bottom: 32px;}
        .photos { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 20px;}
        .photos img { width:100%; height:132px; object-fit:cover; border-radius:10px; border:2px solid #cde;}
        .nav { text-align:center; margin-bottom:28px;}
        .nav a { text-decoration:none; color:#1e4b77; font-weight:500; margin:0 14px;}
    </style>
</head>
<body>
    <div class="gallery">
        <div class="nav">
            <a href="/">Home</a> |
            <a href="/about">About</a> |
            <a href="/gallery">Gallery</a>
        </div>
        <h1>Gallery</h1>
        <div class="photos">
            @for ($i = 1; $i <= 15; $i++)
                <img src="{{ asset('images/Photo'.$i.'.jpg') }}" alt="Photo{{ $i }}">
            @endfor
        </div>
    </div>
</body>
</html>