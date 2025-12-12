<?php
$fields = [
    "fullName" => "Full Name",
    "email" => "Email",
    "phone" => "Phone",
    "program" => "Program",
    "startDate" => "Preferred Start Date",
    "comments" => "Comments"
];

function clean(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$submitted = [];
foreach ($fields as $key => $label) {
    $submitted[$label] = isset($_POST[$key]) ? clean($_POST[$key]) : "Not provided";
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Application Received</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <main class="page">
      <section class="card">
        <div class="card-head">
          <span class="tag">Application Summary</span>
          <h1>Thank you!</h1>
          <p class="intro">We received your application. Here is what you sent:</p>
        </div>
        <div class="summary">
          <?php foreach ($submitted as $label => $value): ?>
          <div class="summary-row">
            <span class="summary-label"><?php echo $label; ?></span>
            <span class="summary-value">
              <?php echo $value !== "" ? nl2br($value) : "Not provided"; ?>
            </span>
          </div>
          <?php endforeach; ?>
        </div>
        <a class="back-link" href="index.html">Submit another response</a>
      </section>
    </main>
  </body>
</html>

