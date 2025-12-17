<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>E-Vehicle Charging Station</title>
  <link rel="stylesheet" href="styleindex.css" />

  <!-- FontAwesome for icons (optional) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      /* color: #333; */
      line-height: 1.6;
    }

    .features {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 60px 20px;
      background: linear-gradient(135deg, #e0f7fa, #e8f5e9);
      text-align: center;
    }

    .feature {
      flex: 1 1 300px;
      margin: 15px;
      padding: 30px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      transition: transform 0.3s ease;
    }

    .feature:hover {
      transform: translateY(-10px);
    }

    .feature i {
      font-size: 40px;
      margin-bottom: 10px;
    }

    .about1 {
      /* background-color: #ffffff; */
      padding: 60px 20px;
      text-align: center;
    }

    .about1 h2 {
      color: #2e7d32;
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .aboutpara {
      max-width: 900px;
      margin: 0 auto 30px;
      text-align: justify;
    }

    .aboutcv ul {
      list-style-type: none;
      padding: 0;
      max-width: 900px;
      margin: 0 auto;
      text-align: left;
    }

    .aboutcv ul li {
      background: #e8f5e9;
      border-left: 5px solid #2e7d32;
      margin-bottom: 15px;
      padding: 15px 20px;
      border-radius: 8px;
    }

    .footer {
      padding: 20px;
      background-color: #2e7d32;
      color: white;
      text-align: center;
    }

    a {
      text-decoration: none;
      color: #2e7d32;
    }

    a:hover {
      color:rgb(255, 4, 4);
    }
  </style>
</head>
<body>
  <?php include("header.php"); ?>

  <section class="features">
    <div class="feature">
      <i class="fas fa-bolt"></i>
      <h3>Fast Charging</h3>
      <p>Get back on the road quickly with our rapid chargers.</p>
    </div>
    <div class="feature">
      <i class="fas fa-dollar-sign"></i>
      <h3>Affordable Rates</h3>
      <p>Charge your EV at the most competitive prices.</p>
    </div>
    <div class="feature">
      <i class="fas fa-clock"></i>
      <h3>24/7 Availability</h3>
      <p>Our charging stations are available round the clock.</p>
    </div>
  </section>

  <div class="about1" id="about">
    <h2>About Us</h2>
    <p class="aboutpara">
      At E-Vehicle Charging Station, we are committed to creating a sustainable future by providing reliable, efficient, and accessible charging solutions for electric vehicles.
      Our network of charging stations is designed to meet the needs of EV drivers everywhere, ensuring a seamless and eco-friendly driving experience.
    </p>

    <p class="aboutpara">
      Our mission is to empower individuals and businesses to adopt electric mobility by offering cutting-edge charging technology that is both user-friendly and future-ready.
      We believe that transitioning to electric vehicles is not just about convenience; it’s about making a conscious choice to reduce our environmental impact and promote cleaner air for future generations.
    </p>

    <div class="aboutcv">
      <ul>
        <li><strong>Cutting-Edge Technology:</strong> We use state-of-the-art charging infrastructure to ensure fast, safe, and efficient power delivery.</li>
        <li><strong>Wide Network Coverage:</strong> Strategically located charging stations across urban and rural areas.</li>
        <li><strong>User-Friendly Interface:</strong> Simple payment options and real-time status updates.</li>
        <li><strong>Eco-Friendly Initiatives:</strong> Promoting electric mobility to reduce carbon emissions.</li>
        <li><strong>Dedicated Support:</strong> 24/7 customer support for your peace of mind.</li>
        <li><strong>Future-Ready:</strong> Always evolving to meet the demands of tomorrow’s EV drivers.</li>
      </ul>
    </div>
  </div>

  <footer class="footer">
    &copy; <?php echo date("Y"); ?> E-Vehicle Charging Station. All rights reserved.
  </footer>
</body>
</html>
