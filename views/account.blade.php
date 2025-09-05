<?php require __DIR__ . '/partials/head.blade.php'; ?>
<?php if (!isset($_SESSION['uid'])) { header('Location:/register'); exit; } ?>
<main class="container"><div class="card"><h2>Account: <?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?></h2>
  <section><h3>Wallet</h3>
    <?php $w = db()->prepare("SELECT balance_available,balance_escrow,currency FROM wallets WHERE user_id=?"); $w->execute([$_SESSION['uid']]); $w = $w->fetch(PDO::FETCH_ASSOC); ?>
    <p>Available: <?php echo htmlspecialchars($w['balance_available'] ?? '0'); ?> <?php echo htmlspecialchars($w['currency'] ?? 'USD'); ?></p>
    <form method="post" action="/api/wallet/deposit"><input name="amount" placeholder="Amount" value="50"><button style="margin-left:.5rem">Mock Deposit</button></form>
  </section>
  <section style="margin-top:1rem"><h3>Payout details</h3>
    <?php $p = db()->prepare("SELECT provider,details,updated_at FROM payout_info WHERE user_id=?"); $p->execute([$_SESSION['uid']]); $p = $p->fetch(PDO::FETCH_ASSOC); ?>
    <?php if ($p): ?><p>Provider: <?php echo htmlspecialchars($p['provider']); ?></p><p>Details: <?php echo htmlspecialchars($p['details']); ?></p><?php else: ?><p>No payout info set.</p><?php endif; ?>
    <form method="post" action="/api/payout" style="margin-top:.5rem">
      <div><input name="provider" placeholder="e.g. bank, paypal, crypto" value="<?php echo htmlspecialchars($p['provider'] ?? ''); ?>"></div>
      <div style="margin-top:.5rem"><textarea name="details" placeholder='Requisites or address'><?php echo htmlspecialchars($p['details'] ?? ''); ?></textarea></div>
      <div style="margin-top:.5rem"><button>Save Payout Info</button></div>
    </form>
  </section>
  <section style="margin-top:1rem"><h3>Withdraw</h3>
    <form method="post" action="/api/wallet/withdraw"><input name="amount" placeholder="Amount"><button style="margin-left:.5rem">Request Withdraw</button></form>
    <p class="small">Withdrawals are mocked: requests become pending and logged to server `storage/payouts.log` for admin processing.</p>
  </section>
  <section style="margin-top:1rem"><h3>Your listings</h3>
    <?php $ls = db()->prepare("SELECT id,title,price,currency,created_at FROM listings WHERE seller_id=? ORDER BY id DESC"); $ls->execute([$_SESSION['uid']]); $ls = $ls->fetchAll(PDO::FETCH_ASSOC); if (!$ls) echo '<p>No listings</p>'; else { echo '<ul>'; foreach($ls as $li) echo '<li>'.htmlspecialchars($li['title']).' — '.htmlspecialchars($li['price'].' '.$li['currency']).'</li>'; echo '</ul>'; } ?>
    <form method="post" action="/api/listings" style="margin-top:1rem">
      <div><input name="title" placeholder="Title"></div>
      <div style="margin-top:.5rem"><input name="price" placeholder="Price"></div>
      <div style="margin-top:.5rem"><select name="currency"><option>USD</option><option>EUR</option><option>UAH</option></select></div>
      <div style="margin-top:.5rem"><textarea name="description" placeholder="Description"></textarea></div>
      <div style="margin-top:.5rem"><button>Create listing</button></div>
    </form>
  </section>
</div></main><?php require __DIR__ . '/partials/foot.blade.php'; ?>
