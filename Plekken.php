<?php
$host     = "mysql_db";
$user     = "root";
$password = "root";
$database = "MaastrichtGo";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Verbinding mislukt: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM bezienswaardigheden");
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaastrichtGo — jouw stadsgids</title>
    <link rel="stylesheet" href="style.css">
</head>

    <body>
    <div class="screen active" id="screen-plekken">

      <header class="subheader">
        <a class="back-btn" href="index.php">←</a>
        <h1>📌 Plekken</h1>
      </header>

      <main>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <section class="card place">
          <img class="place-photo"
               src="<?php echo htmlspecialchars($row['foto']); ?>"
               alt="<?php echo htmlspecialchars($row['naam']); ?>">
          <h2><?php echo htmlspecialchars($row['naam']); ?></h2>
          <p><?php echo htmlspecialchars($row['beschrijving']); ?></p>
        </section>
        <?php } ?>
      </main>

    </div>
    </body>

</html>
<?php mysqli_close($conn); ?>
