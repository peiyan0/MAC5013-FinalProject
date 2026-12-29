<?php
if (function_exists('apcu_fetch') && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['selection'])) {
  $cacheKey = 'q2_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['selection']);
  $cached = apcu_fetch($cacheKey, $hit);
  if ($hit) {
    echo $cached;
    exit;
  }
  ob_start(function ($buf) use ($cacheKey) {
    if (strlen($buf) > 1000) {
      apcu_store($cacheKey, $buf, 300);
    }
    return $buf;
  });
}
?>
<html>
     <body>
          <?php
               include 'get-parameters.php';
               $_SESSION = ['ep' => $ep, 'un' => $un, 'pw' => $pw, 'db' => $db];
               $_pick = $_POST['selection'];

               switch ($_pick) {
                    case "Q1":

                         include 'mobile.php';
                         break;

                    case "Q2":
                         include 'population.php';
                         break;

                    case "Q3":
                         include 'lifeexpectancy.php';
                         break;

                    case "Q4":
                         include 'gdp.php';
                         break;

                    case "Q5":
                         include 'mortality.php';
                         break;
               }
          ?>

          <div id="Copyright" class="center">
               <h5>&copy; 2020, Amazon Web Services, Inc. or its Affiliates. All rights reserved.</h5>
          </div>
     </body>
</html>
