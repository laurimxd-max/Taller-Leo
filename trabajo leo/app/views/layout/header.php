<?php
// header simple con Tailwind CDN
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reservaciones Aéreas</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<nav class="bg-white shadow p-4">
  <div class="container mx-auto flex justify-between items-center">
    <a href="index.php" class="font-bold">AeroReservas</a>
    <div>
      <?php if(isset(\$_SESSION['user'])): ?>
        <span class="mr-4">Hola, <?=htmlspecialchars(\$_SESSION['user']['nombre'])?> (<?=htmlspecialchars(\$_SESSION['user']['rol'])?>)</span>
        <a href="index.php?r=logout" class="px-3 py-1 bg-red-500 text-white rounded">Salir</a>
      <?php else: ?>
        <a href="index.php?r=login" class="px-3 py-1 bg-blue-600 text-white rounded">Iniciar sesión</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container mx-auto mt-6">
