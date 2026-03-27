
<div class="row justify-content-center my-5">

  <div class="col-md-5">

  <div class="box card form-customer-container"><!-- box Starts -->
    <div class="box-header card-header"><!-- box-header Starts -->
      <h2 class="text-center"><?php echo strtoupper("Customer Login"); ?></h2>
      <!-- <p class="lead">Already our Customer</p>
      <p class="text-muted">
      Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Vestibulum tortor quam, feugiat vitae, ultricies eget, tempor sit amet, ante. Donec eu libero sit amet quam egestas semper. Aenean ultricies mi vitae est. Mauris placerat eleifend leo.
      </p> -->
    </div><!-- box-header Ends -->

    <div class="card-body p-5">
      <form action="checkout.php" method="post"><!--form Starts -->
        <div class="mb-3"><!-- form-group Starts -->
          <label for="c_email" class="form-label">Email</label>
          <input type="text" class="form-control" id="c_email" name="c_email" required>
        </div><!-- form-group Ends -->

        <div class="form-group mb-3"><!-- form-group Starts -->
          <label for="c_email" class="form-label">Password</label>
          <input type="password" class="form-control" id="c_pass" name="c_pass" required>
          <div class="form-text d-flex justify-content-end"><a href="forgot_pass.php">Forgot Password?</a></div>
        </div><!-- form-group Ends -->

        <div class="d-grid">
          <button type="submit" name="login" value="Login" class="btn btn-custom">
            <i class="fa fa-sign-in"></i> Submit
          </button>
        </div>
      </form><!--form Ends -->
      <div class="mt-5 text-center">
        <a href="customer_register.php">New Customer? Register Here</a>
      </div>
    </div>

  </div><!-- box Ends -->

  </div>

</div>

<?php
  if(isset($_POST['login'])){

    $customer_email = $_POST['c_email'];
    $customer_pass = $_POST['c_pass'];
    $select_customer = "select * from customers where customer_email='$customer_email' AND customer_pass='$customer_pass'";

    $run_customer = mysqli_query($con,$select_customer);
    $get_ip = getRealUserIp();
    $check_customer = mysqli_num_rows($run_customer);

    $select_cart = "select * from cart where ip_add='$get_ip'";
    $run_cart = mysqli_query($con,$select_cart);
    $check_cart = mysqli_num_rows($run_cart);

    if($check_customer==0){
      echo "<script>alert('password or email is wrong')</script>";
      exit();
    }

    if($check_customer==1 AND $check_cart==0){

      $_SESSION['customer_email']=$customer_email;
      echo "<script>alert('You are Logged In')</script>";
      echo "<script>window.open('customer/my_account.php?my_orders','_self')</script>";
    
    } else {

      $_SESSION['customer_email']=$customer_email;
      echo "<script>alert('You are Logged In')</script>";
      echo "<script>window.open('checkout.php','_self')</script>";
    } 
  }
?>