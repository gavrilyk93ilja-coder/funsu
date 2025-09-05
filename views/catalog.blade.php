<?php require __DIR__ . '/partials/head.blade.php'; ?>
<main class="container">
  <div class="card"><h2>Catalog</h2>
    <?php 
      $rows = db()->query("SELECT l.id,l.title,l.price,l.currency,u.name as seller FROM listings l JOIN users u ON u.id=l.seller_id WHERE l.status='active' ORDER BY l.id DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
      if (!$rows) echo '<p>No listings yet.</p>';
      else {
        echo '<table style="width:100%"><tr><th>Title</th><th>Price</th><th>Seller</th></tr>';
        foreach($rows as $r){ echo '<tr><td>'.htmlspecialchars($r['title']).'</td><td>'.htmlspecialchars($r['price'].' '.$r['currency']).'</td><td>'.htmlspecialchars($r['seller']).'</td></tr>'; }
        echo '</table>';
      }
    ?>
  </div>
</main>
<?php require __DIR__ . '/partials/foot.blade.php'; ?>
