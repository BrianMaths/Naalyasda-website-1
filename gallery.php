<?php
$galleryImages = [
    ['src' => 'images/image1.jpg', 'alt' => 'Gallery Image 1', 'title' => 'Image 1'],
    ['src' => 'images/image2.jpg', 'alt' => 'Gallery Image 2', 'title' => 'Image 2'],
    ['src' => 'images/image3.jpg', 'alt' => 'Gallery Image 3', 'title' => 'Image 3'],
    ['src' => 'images/image4.jpg', 'alt' => 'Gallery Image 4', 'title' => 'Image 4'],
    ['src' => 'images/image5.jpg', 'alt' => 'Gallery Image 5', 'title' => 'Image 5'],
    ['src' => 'images/image6.jpg', 'alt' => 'Gallery Image 6', 'title' => 'Image 6'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Naaliyas da Church</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .gallery-container { max-width: 1200px; margin: 0 auto; }
        h1 { text-align: center; margin-bottom: 30px; color: #333; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .gallery-item { position: relative; overflow: hidden; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .gallery-item img { width: 100%; height: 250px; object-fit: cover; transition: transform 0.3s ease; }
        .gallery-item:hover img { transform: scale(1.1); }
        .gallery-item-title { position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.7); color: white; padding: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="gallery-container">
        <h1>Gallery</h1>
        <div class="gallery">
            <?php foreach ($galleryImages as $image): ?>
                <div class="gallery-item">
                    <img src="<?php echo htmlspecialchars($image['src']); ?>" alt="<?php echo htmlspecialchars($image['alt']); ?>">
                    <div class="gallery-item-title"><?php echo htmlspecialchars($image['title']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>