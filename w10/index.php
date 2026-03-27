<?php
  require 'config.php';
  
  session_start();

  if (!isset($_SESSION["login_data"]))
  {
    session_destroy();
    header('Location: login.php');
    exit();
  } 

  $user_data = $_SESSION["login_data"];

  $userid = $user_data["id"];

  try{
    
    require 'db/action/dbconfig.php';

    $stmt = "SELECT * FROM login WHERE id='$userid'";
    
    $query = $conn->query($stmt);
    $result = $query->fetchAll(PDO::FETCH_ASSOC);

    // var_dump($result);

    $user_data = array_shift($result);

    $conn = null;

  } catch(PDOException $e) {

  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="css/styles.css">

  <script>
    window.onload = function() {
      // document.getElementById('heroheader').textContent = `Welcome, ${sessionStorage.getItem('username')}!`;
      // document.getElementById('heroheader').textContent = `Welcome, ${localStorage.getItem('loggedInUser')}!`;
    }
  </script>
</head>
<body>
  <style>
    .sale .tag {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background-color: red;
      display: inline-block;
      position: absolute;
      z-index: 2;
      text-align: center;
      padding-top: 15px;
      color: #fff;
      margin-left: -20px;
      margin-top: -20px;
    }
  </style>


  <!-- HEADER -->
  <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Link</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Dropdown
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="#">Action</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Something else here</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
            </li>
            <li class="nav-item">
              <a class="nav-link " href="<?php echo $url; ?>/update.php?id=<?php echo $userid; ?>" tabindex="-1" aria-disabled="true">Update User</a>
            </li>
          </ul>
          <form class="d-flex">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
          <button class="btn btn-outline-primary my-2 my-sm-0" type="button" id="logout">Logout</button>
        </div>
        <div class="user-avatar ms-2">
          <a href="#"
            class="d-block"
            data-bs-toggle="popover"
            data-bs-placement="right"
            data-bs-title="User Profile"
            data-bs-content="Some additional user information can go here."
            data-bs-trigger="focus">
            <img src="<?php echo "$url/images/avatar.png"; ?>" alt="User Avatar" class="rounded-circle">
          </a>
        </div>
      </div>
    </nav>
  </header>


  <div class="container-fluid">
    <div class="row">
      <section class="carousel">
        <div id="carouselExampleCaptions" class="carousel slide">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
          </div>
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?php echo "$url/images/img1.png" ?>" class="d-block w-100" alt="...">
              <div class="carousel-caption d-md-block">
                <h5>Slide 1</h5>
                <p>Some representative placeholder content for the first slide.</p>
              </div>
            </div>
            <div class="carousel-item">
              <img src="<?php echo "$url/images/img2.jpg" ?>" class="d-block w-100" alt="...">
              <div class="carousel-caption d-md-block">
                <h5>Second slide label</h5>
                <p>Some representative placeholder content for the second slide.</p>
              </div>
            </div>
            <div class="carousel-item">
              <img src="<?php echo "$url/images/img3.png" ?>" class="d-block w-100" alt="...">
              <div class="carousel-caption d-md-block">
                <h5>Third slide label</h5>
                <p>Some representative placeholder content for the third slide.</p>
              </div>
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </section>
    </div>
  </div>
  

  <main class="my-5">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 id="heroheader">Hi, <?php echo $user_data["first_name"]; ?></h1>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
        </div>
      </div>
      <div class="row">
        <?php 
          $product_data = array(
            [
              'imgurl'  => 'https://picsum.photos/id/237/200/300',
              'title'   => 'Product Title',
              'excerpt' => "Some quick example text to build on the card title and make up the bulk of the card's content.",
              'sale'    => true,
            ],
            [
              'imgurl'  => 'https://placehold.co/600x600@2x.png',
              'title'   => 'New Product Title',
              'excerpt' => "Some quick example text to build on the card title and make up the bulk of the card's content.",
              'sale'    => true,
            ],
            [
              'imgurl'  => 'https://placehold.co/600x600@2x.png',
              'title'   => 'New Product Title',
              'excerpt' => "Some quick example text to build on the card title and make up the bulk of the card's content.",
              'sale'    => false,
            ],
            [
              'imgurl'  => 'https://placehold.co/600x600@2x.png',
              'title'   => 'New Product Title',
              'excerpt' => "Some quick example text to build on the card title and make up the bulk of the card's content.",
              'sale'    => false,
            ],
          );

          // for($ctr=0; $ctr<=4; $ctr++) {
          foreach($product_data as $key => $product){
        ?>

          <div class="col<?php echo $product['sale'] ? " sale" : ""; ?>" id="product-data-<?php echo $key+1; ?>">
            <!-- <?php //echo $product['sale'] ? "<p>Sale</p>" : ""; ?> -->
            <div class="card" style="width: 18rem;">
              <!-- <img src="<?php //echo $product['imgurl']; ?>" class="card-img-top" alt="..."> -->
              <img src="<?php echo "https://picsum.photos/id/67". $key+1 ."/200/300" ?>" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title"><?php echo $product['title']." ".$key+1; ?></h5>
                <p class="card-text"><?php echo $product['excerpt']; ?></p>
                <a href="#" class="btn btn-primary">Go somewhere</a>
              </div>
            </div>
          </div>

        <?php } ?>
        
      </div>
    </div>
  </main>

  
  <!-- FOOTER -->
  <footer>
    <div class="py-5 bg-dark text-white text-center">
    <p class="my-0">&copy; 2023-2024 IT 304 Web Systems and Technologies 1</p>
    </div>
  </footer>

  <script src="js/jquery-4.0.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
  <script>
    $(document).ready(function() {
      // Your jQuery methods go here...
      // alert('test');

      var $sale = $(".sale");
      $sale.prepend('<p class="tag">50% Off</p>');
    });
  </script>


  <!-- <script src="js/main.js"></script> -->
</body>
</html>