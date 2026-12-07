<?php
Auth::requireRole('admin');
$user = Auth::user();
?>
<h2>Kelola (Khusus Admin)</h2>
<p>Halo admin, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>