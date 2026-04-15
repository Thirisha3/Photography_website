<?php
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$path = rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . '/';
$basePath = "$protocol://$host$path";
?>

<base href="<?php echo $basePath; ?>">

<?php include 'header.php'; ?>

<?php
$clients = [
    'anjali-karthik' => ['name' => 'Anjali & Karthik', 'folder' => 'client1'],
    'muthukrish'    => ['name' => 'muthukrish', 'folder' => 'client2'],
    'vetri'    => ['name' => 'vetri', 'folder' => 'client3'],
    'selva'    => ['name' => 'selva', 'folder' => 'client8'],
    'aswin-shalini'    => ['name' => 'aswin-shalini', 'folder' => 'client4'],
    'candid-shoots'    => ['name' => 'candid-shoots', 'folder' => 'client5'],
    'saranya'    => ['name' => 'saranya', 'folder' => 'client6'],
    'raj'    => ['name' => 'raj', 'folder' => 'client7'],
    'kali'    => ['name' => 'kali', 'folder' => 'client9'],
];

$slug = $_GET['slug'] ?? null;

if (!$slug || !isset($clients[$slug])) {
    echo "<section class='about-banner'><div class='container text-center text-white'><h1>Client not found!</h1></div></section>";
    include 'footer.php';
    exit;
}

$client = $clients[$slug];
$client_folder = 'images/' . $client['folder'];
$images = glob($client_folder . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
?>

<section class="about-banner">
  <div class="container text-center text-white">
    <h2 class="client-name-title"><?php echo htmlspecialchars($client['name']); ?></h2>
  </div>
</section>

<div class="client-gallery">
  <?php if (!empty($images)): ?>
      <?php foreach ($images as $img): ?>
        <div class="gallery-item">
          <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($client['name']); ?>" loading="lazy">
        </div>
      <?php endforeach; ?>
  <?php else: ?>
      <p style="text-align:center;">No images found for this client.</p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<style>

.about-banner {
  position: relative;
  height: 55vh;
  background: url('images/banner/girl-outdoor-shooot.jpg') center/cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: #fff;
  overflow: hidden;
  border-bottom: 4px solid #fff;
}

.about-banner::after {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.45);
  z-index: 1;
}

.about-banner .container {
  position: relative;
  z-index: 2;
}

.client-name-title {
  font-size: 42px;
  font-weight: 700;
  color: #fff;
  text-transform: capitalize;
  letter-spacing: 1px;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
}


.client-gallery {
  column-count: 3;
  column-gap: 18px;
  padding: 40px 60px;
  background: #fafafa;
  transition: all 0.3s ease;
}

.client-gallery .gallery-item {
  break-inside: avoid;
  margin-bottom: 18px;
  overflow: hidden;
  border-radius: 8px;
  box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.client-gallery .gallery-item img {
  width: 100%;
  height: auto;
  display: block;
  transition: transform 0.4s ease;
}


.client-gallery .gallery-item:hover img {
  transform: scale(1.05);
}
.client-gallery .gallery-item:hover {
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.15);
}


@media (max-width: 1024px) {
  .client-gallery {
    column-count: 2;
    padding: 25px 30px;
  }
  .client-name-title {
    font-size: 32px;
  }
}

@media (max-width: 600px) {
  .client-gallery {
    column-count: 1;
    padding: 15px;
  }
  .client-name-title {
    font-size: 26px;
  }
}
</style>
