<!DOCTYPE html>
<html lang="en">
<head>
  <title>Japan Cities</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      line-height: 1.6;
      background-color: #fafafa;
      color: #333;
    }

    /* Style the header */
    header {
      background: linear-gradient(135deg, #e63946, #a4161a);
      padding: 40px;
      text-align: center;
      font-size: 36px;
      font-weight: bold;
      color: white;
      letter-spacing: 2px;
    }

    /* Container for flexboxes */
    section {
      display: flex;
      gap: 20px;
      margin: 20px;
    }

    /* Style the navigation menu */
    nav {
      flex: 1;
      background: #f0f0f0;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    nav ul {
      list-style-type: none;
    }

    nav ul li {
      margin: 15px 0;
    }

    nav ul li a {
      text-decoration: none;
      color: #a4161a;
      font-weight: bold;
      transition: color 0.3s;
    }

    nav ul li a:hover {
      color: #e63946;
    }

    /* Style the content */
    article {
      flex: 3;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    /* Style the footer */
    footer {
      background-color: #a4161a;
      padding: 15px;
      text-align: center;
      color: white;
      margin-top: 20px;
      font-size: 14px;
    }

    /* Responsive layout */
    @media (max-width: 600px) {
      section {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

<header>
  <h2>Japan Cities</h2>
</header>

<section>
  <nav>
    <ul>
      <li><a href="homepage.php?page=kyoto">Kyoto</a></li>
      <li><a href="homepage.php?page=nagasaki">Nagasaki</a></li>
      <li><a href="homepage.php?page=hiroshima">Hiroshima</a></li>
    </ul>
  </nav>
  
  <article>
    <?php
    if (isset($_GET['page'])){
        $page=$_GET['page'];
        switch ($page){
            case 'kyoto':
                include 'modular/kyoto.php';
                break;
            case 'nagasaki':
                include 'modular/nagasaki.php';
                break;
            case 'hiroshima':
                include 'modular/hiroshima.php';
                break;
        }
    }
    ?>
  </article>
</section>

<footer>
  <p>&copy; 2025 Japan Explorer. All rights reserved.</p>
</footer>

</body>
</html>
