<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peluquería </title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
    body{background:#000;color:#fff}
    header{position:fixed;top:0;width:100%;background:rgba(0,0,0,.95);padding:20px 50px;display:flex;justify-content:space-between;align-items:center;z-index:1000}
    .logo{font-size:2rem;font-weight:bold;color:#fff}.logo span{color:#d71920}
    nav a{color:#fff;text-decoration:none;margin:0 15px;font-weight:bold}
    nav a:hover{color:#d71920}
    .btn{background:#d71920;padding:14px 24px;border-radius:6px;color:#fff;text-decoration:none;font-weight:bold}
    .hero{height:100vh;background:linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),url('https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80') center/cover;display:flex;align-items:center;padding:0 80px}
    .hero-text h1{font-size:4rem;margin-bottom:20px}.hero-text h1 span{color:#d71920}
    .hero-text p{font-size:1.3rem;max-width:500px;margin-bottom:30px}
    .section{padding:100px 50px;text-align:center}
    .section h2{font-size:3rem;margin-bottom:40px}.section h2 span{color:#d71920}
    .cards{display:flex;flex-wrap:wrap;justify-content:center;gap:30px}
    .card{background:#111;width:260px;border-radius:15px;overflow:hidden;transition:.3s}
    .card:hover{transform:translateY(-10px)}
    .card img{width:100%;height:220px;object-fit:cover}
    .card h3{padding:20px;color:#d71920}
    .about{display:flex;align-items:center;justify-content:center;gap:60px;flex-wrap:wrap;background:#111;padding:80px 40px}
    .about img{width:320px;border-radius:10px}
    .about-text{max-width:500px;text-align:left}.about-text h2{font-size:3rem}.about-text h2 span{color:#d71920}
    footer{background:#000;border-top:1px solid #222;text-align:center;padding:30px}
  </style>
</head>
<body>
  <header>
    <div class="logo">Peluquería <span>Matrix</span></div>
    <nav>
      <a href="#inicio">Inicio</a>
      <a href="#servicios">Servicios</a>
      <a href="#nosotros">Nosotros</a>
      <a href="#contacto">Contacto</a>
    </nav>
    <a href="turnos.php" class="btn">Reservar turno</a>
  </header>

  <section class="hero" id="inicio">
    <div class="hero-text">
      <h1>Tu estilo, <span>nuestra pasión</span></h1>
      <p>En Peluquería Elegance realizamos tu belleza con estilo, profesionalismo y dedicación.</p>
     
    </div>
  </section>

  <section class="section" id="servicios">
    <h2>Nuestros <span>Servicios</span></h2>
    <div class="cards">
      <div class="card"><img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=500&q=80"><h3>Cortes</h3></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=500&q=80"><h3>Coloración</h3></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=500&q=80"><h3>Peinados</h3></div>
      <div class="card"><img src="https://images.unsplash.com/photo-1620331311520-246422fd82f9?auto=format&fit=crop&w=500&q=80"><h3>Tratamientos</h3></div>
    </div>
  </section>

  <section class="about" id="nosotros">
    <img src="matrix.png" alt="Matrix">
    <div class="about-text">
      <h2>Belleza que <span>te representa</span></h2>
      <p>Trabajamos con productos profesionales MATRIX, líderes en innovación para el cuidado del cabello y resultados de alta calidad.</p>
    </div>
  </section>

  <footer id="contacto">
    <h3>Peluquería</h3>
    <p>📍 Bahía Blanca | 📞 +54 291 123-4567</p>
    
  </footer>
</body>
</html>
