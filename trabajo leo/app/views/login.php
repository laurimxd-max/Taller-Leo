<?php require __DIR__.'/layout/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Iniciar sesión</h1>
<?php if(!empty(\$error)): ?><div class="p-3 bg-red-100 text-red-800 rounded mb-4"><?=htmlspecialchars(\$error)?></div><?php endif; ?>
<form action="index.php?r=login" method="POST" class="bg-white p-6 rounded shadow w-full md:w-1/3">
  <label class="block mb-2">Email <input name="email" type="email" required class="w-full border p-2 rounded"></label>
  <label class="block mb-2">Contraseña <input name="password" type="password" required class="w-full border p-2 rounded"></label>
  <button class="px-4 py-2 bg-blue-600 text-white rounded">Ingresar</button>
</form>
<?php require __DIR__.'/layout/footer.php'; ?>
