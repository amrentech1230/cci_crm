<?php

include('component/header.php');?>
<style>
  a.btn.btn-primary.mt-3:hover {
    color: #000;                     /* Text color changes to black */
    background-color: #a6ce3a;       /* Background becomes light green */
    border-color: #a6ce3a;           /* Border becomes light green */
}

  a.btn.btn-primary.mt-3 {
    color: #fff;                     /* Text color changes to black */
    background-color: #a6ce3a;       /* Background becomes light green */
    border-color: #a6ce3a;           /* Border becomes light green */
}
</style>
<div class="container text-center" style="padding: 100px 0;">
    <h1 style="font-size: 72px; color: #a6ce3a;">404</h1>
    <h2>Oops! Page Not Found</h2>
    <p>The page you're looking for doesn't exist or has been moved.</p>
    <a href="<?php echo home_url(); ?>" class="btn btn-primary mt-3">Go to Homepage</a>
</div>


<?php
include('component/footer.php');?>
