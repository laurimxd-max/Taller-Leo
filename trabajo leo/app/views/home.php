<?php require __DIR__.'/layout/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Vuelos disponibles</h1>
<?php if(!empty(\$msg)): ?><div class="p-3 bg-green-100 text-green-800 rounded mb-4"><?=htmlspecialchars(\$msg)?></div><?php endif; ?>
<?php if(!empty(\$err)): ?><div class="p-3 bg-red-100 text-red-800 rounded mb-4"><?=htmlspecialchars(\$err)?></div><?php endif; ?>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<?php foreach(\$travels as \$t): ?>
  <div class="bg-white p-4 rounded shadow">
    <h2 class="font-semibold"><?=htmlspecialchars(\$t['codigo'])?> — <?=htmlspecialchars(\$t['origen'])?> → <?=htmlspecialchars(\$t['destino'])?></h2>
    <p>Salida: <?=htmlspecialchars(\$t['fecha_salida'])?> · Llegada: <?=htmlspecialchars(\$t['fecha_llegada'])?></p>
    <p>Precio: $<?=number_format(\$t['precio'],0,',','.')?> · Asientos disponibles: <?=intval(\$t['asientos_disponibles'])?></p>
    <?php if(isset(\$_SESSION['user']) && \$_SESSION['user']['rol']==='CLIENTE'): ?>
      <form action="index.php?r=reserve" method="POST" class="mt-3">
        <input type="hidden" name="viaje_id" value="<?=intval(\$t['id'])?>">
        <input type="number" name="asientos" min="1" max="<?=intval(\$t['asientos_disponibles'])?>" value="1" class="border p-1 rounded">
        <button class="px-3 py-1 bg-green-600 text-white rounded">Reservar</button>
      </form>
    <?php elseif(!isset(\$_SESSION['user'])): ?>
      <div class="mt-3"><a href="index.php?r=login" class="text-blue-600">Inicia sesión para reservar</a></div>
    <?php else: ?>
      <div class="mt-3 text-sm text-gray-600">Rol: <?=htmlspecialchars(\$_SESSION['user']['rol'])?> — no disponible acción de reserva aquí</div>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
</div>
<?php require __DIR__.'/layout/footer.php'; ?>
