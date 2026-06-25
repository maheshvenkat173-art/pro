<!DOCTYPE html>
<html>
<head>
    <title>Star Cinema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:linear-gradient(135deg,#0a0502,#2d1408);font-family:Georgia,serif}
        .hero{background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.7)),url('https://images.unsplash.com/photo-1507924538820-ede94a04019d?q=80&w=1200');background-size:cover;background-position:center;border-radius:30px;padding:60px 20px;text-align:center;border:2px solid #ffd700;margin-top:20px;position:relative;overflow:hidden}
        .hero::before{content:"⭐";position:absolute;font-size:70px;top:10px;left:20px;opacity:0.3;animation:spin 4s infinite}
        .hero::after{content:"🎭";position:absolute;font-size:70px;bottom:10px;right:20px;opacity:0.3;animation:spin 4s infinite reverse}
        @keyframes spin{0%,100%{opacity:0.2;transform:scale(1)}50%{opacity:0.6;transform:scale(1.1)}}
        .hero h1{font-size:3.5rem;background:linear-gradient(135deg,#ffd700,#ff8c00);-webkit-background-clip:text;background-clip:text;color:transparent}
        .curtain{width:100%;height:8px;background:linear-gradient(90deg,#8b0000,#ff0000,#8b0000);border-radius:5px;margin:15px 0}
        .tagline{color:#ffd700;font-style:italic;font-size:1.2rem}
        .card{background:rgba(0,0,0,0.7);backdrop-filter:blur(12px);border-radius:20px;padding:20px;margin:25px 0;border:1px solid #ffd700;color:#f5e6d3;text-align:center}
        .features{display:flex;justify-content:center;gap:20px;flex-wrap:wrap;margin-top:12px}
        .feature{background:rgba(255,215,0,0.15);padding:6px 15px;border-radius:50px;border:1px solid #ffd700;color:#ffd700}
        .btn{background:linear-gradient(135deg,#8b0000,#c0392b);color:#ffd700;padding:12px 35px;border-radius:50px;font-size:1.1rem;margin:8px;border:2px solid #ffd700;cursor:pointer;display:inline-block;text-decoration:none;font-weight:bold;transition:0.3s}
        .btn:hover{transform:scale(1.03);background:#a01020}
        .btn-about{background:linear-gradient(135deg,#7b2d26,#a04030)}
        .btn-location{background:linear-gradient(135deg,#1a4d6b,#236b8e)}
        .btn-book{background:linear-gradient(135deg,#2d6b3a,#3e8e50)}
        .panel{background:rgba(0,0,0,0.85);backdrop-filter:blur(12px);border-radius:20px;padding:25px;margin-top:25px;border-left:6px solid #ffd700;display:none;animation:fade 0.4s}
        .panel.active{display:block}
        @keyframes fade{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
        .panel h3{color:#ffd700;border-bottom:2px solid #ffd700;display:inline-block;margin-bottom:20px}
        .panel p{color:#f5e6d3;line-height:1.6}
        .panel ul li{color:#ffaa66;margin:8px 0}
        .panel strong{color:#ffd700}
        .highlight{color:#ffaa66}
        .gold-text{color:#ffd700;font-weight:bold}
        footer{text-align:center;margin-top:40px;padding:20px;color:#ffd700;border-top:1px solid rgba(255,215,0,0.3)}
    </style>
</head>
<body>
<div class="container">
    <!-- Hero Section -->
    <div class="hero">
        <div class="curtain"></div>
        <h1>🎭 STAR CINEMA 🎭</h1>
        <div class="curtain"></div>
        <p class="tagline">"Where Stories Light Up the Silver Screen"</p>
        <p class="gold-text">⭐ EST. 1995 | SALEM'S PREMIER CINEMA ⭐</p>
    </div>
    
    <!-- Description Card -->
    <div class="card">
        <p>🎬 <strong class="gold-text">Star Cinema Theater</strong> - <span class="gold-text">4K Laser</span> | <span class="gold-text">Dolby Atmos</span> | <span class="gold-text">Recliners</span> | <span class="gold-text">In-Seat Service</span></p>
        <div class="features">
            <span class="feature">🎥 4K Projection</span>
            <span class="feature">🔊 Dolby Atmos</span>
            <span class="feature">🛋️ Recliners</span>
            <span class="feature">🍿 In-Seat Service</span>
        </div>
    </div>
    
    <!-- Buttons -->
    <div class="text-center">
        <button class="btn btn-about" id="aboutBtn">📖 ABOUT</button>
        <button class="btn btn-location" id="locationBtn">📍 LOCATION</button>
        <a href="home.php" class="btn btn-book">🎟️ BOOKING</a>
    </div>
    
    <!-- About Panel with Colored Text -->
    <div id="aboutPanel" class="panel">
        <h3>🎪 <span class="gold-text">About Star Cinema</span></h3>
        <p>✨ Since <strong class="gold-text">1995</strong>, Star Cinema has been <span class="highlight">Salem's favorite destination</span> for movie lovers. We offer premium entertainment with cutting-edge technology.</p>
        <p><strong class="gold-text">🎯 Our Legacy:</strong> <span class="highlight">28+ years</span> of excellence | <span class="highlight">2 Million+</span> happy movie lovers</p>
        <ul>
            <li>🎥 <strong class="gold-text">4K Laser Projection</strong> - <span class="highlight">Crystal clear visuals</span></li>
            <li>🎵 <strong class="gold-text">Dolby Atmos 3D Sound</strong> - <span class="highlight">64-channel surround</span></li>
            <li>🛋️ <strong class="gold-text">Premium Recliners</strong> - <span class="highlight">With heating option</span></li>
            <li>🍿 <strong class="gold-text">Gourmet Snacks</strong> - <span class="highlight">Delivered to seat</span></li>
            <li>🎟️ <strong class="gold-text">Smart Booking</strong> - <span class="highlight">Instant seat selection</span></li>
        </ul>
        <p>🌟 <strong class="gold-text">Our Vision:</strong> <span class="highlight">Creating magical cinematic memories</span> with world-class hospitality.</p>
    </div>
    
    <!-- Location Panel with Colored Text -->
    <div id="locationPanel" class="panel">
        <h3>📍 <span class="gold-text">Find Star Cinema</span></h3>
        <p><strong class="gold-text">🏢 Main Complex:</strong><br>
        <span class="highlight">Star Cinema Theater Complex</span><br>
        <span class="highlight">Main Road (Opposite Salem Junction Railway Station)</span><br>
        <span class="highlight">Salem - 636001, Tamil Nadu, India</span></p>
        
        <p><strong class="gold-text">📞 Contact Info:</strong><br>
        <span class="highlight">📱 Box Office: +91 98765 43210</span><br>
        <span class="highlight">✉️ Email: hello@starcinema.com</span></p>
        
        <p><strong class="gold-text">⏰ Show Timings:</strong><br>
        <span class="highlight">🌅 Morning: 10:00 AM</span><br>
        <span class="highlight">🌞 Matinee: 1:30 PM</span><br>
        <span class="highlight">🌆 Evening: 5:00 PM</span><br>
        <span class="highlight">🌙 Night: 8:30 PM</span></p>
        
        <p><strong class="gold-text">🚗 Amenities:</strong><br>
        <span class="highlight">✅ Free Parking (200+ cars & 500+ bikes)</span><br>
        <span class="highlight">✅ Wheelchair Accessible</span><br>
        <span class="highlight">✅ Online Food Ordering</span></p>
        
        <p>📍 <strong class="gold-text">Landmark:</strong> <span class="highlight">5 min walk from Salem Junction Railway Station</span></p>
    </div>
    
    <footer>🎭 Star Cinema - Every Show Feels Like a Premiere 🎭</footer>
</div>

<script>
    const aboutBtn=document.getElementById('aboutBtn'),locationBtn=document.getElementById('locationBtn');
    const aboutP=document.getElementById('aboutPanel'),locationP=document.getElementById('locationPanel');
    function hideAll(){aboutP.classList.remove('active');locationP.classList.remove('active');}
    aboutBtn.onclick=()=>{hideAll();aboutP.classList.add('active');aboutP.scrollIntoView({behavior:'smooth'});}
    locationBtn.onclick=()=>{hideAll();locationP.classList.add('active');locationP.scrollIntoView({behavior:'smooth'});}
</script>
</body>
</html>