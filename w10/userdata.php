<?php
require "config.php";

require "db/action/dbconfig.php";

  try {
    // Create five users in the users table
    $sql = "SELECT * FROM `login`";
    // Prepare the SQL query to add the five users
    $statement = $conn->prepare($sql);
    // Execute the SQL query to add the five users
    $statement->execute();
    // Save the result in a variable named $users
    $users = $statement->fetchAll(PDO::FETCH_ASSOC);
    // Close the database connection
    $db = null;
  } catch (PDOException $e) {
    // Handle any PDO exceptions and display an error message if necessary
    echo $e->getMessage();
  }

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Data</title>

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-10 my-5">
        <h1>User Data</h1>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">First Name</th>
                    <th scope="col">Last name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Username</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td scope="row"><?= $user["first_name"] ?></td>
                        <td><?= $user["last_name"] ?></td>  
                        <td><?= $user["email"] ?></td> 
                        <td><?= $user["username"] ?></td> 
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <hr class="mt-5 mb-3">

        <div class="d-grid">
          <form action="<?php echo "$url/db/action/exportcsv.php"; ?>">
            <button type="submit" class="btn btn-primary" name="export" value="CSV Export">Export</button>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>